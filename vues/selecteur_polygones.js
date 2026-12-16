// Sélecteur de polygones multiples avec recherche au fil de la frappe
// Les données et les libellés traduits sont fournis par preparer_selecteur_polygones() (modeles/polygone.php)
// dans le <script type="application/json"> de chaque sélecteur (vues/_selecteur_polygones.html)
(function () {
  const resultats_maximum = 40;
  // Au delà de ce nombre de polygones choisis dans une zone incomplète, on résume la zone en une seule pilule
  const pilules_maximum_par_zone = 8;

  function normaliser(texte) {
    return texte.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase()
      .replace(/œ/g, 'oe').replace(/æ/g, 'ae').replace(/[^\p{L}\p{N}]+/gu, ' ').trim();
  }

  function remplacer(modele, ...valeurs) {
    return valeurs.reduce(function (texte, valeur, position) {
      return texte.replace('%' + (position + 1) + '$s', valeur).replace('%s', valeur);
    }, modele);
  }

  // Plus le rang est petit, meilleur est le résultat. null si ça ne correspond pas
  function rang_de_correspondance(option, recherche, mots) {
    if (!mots.every(function (mot) { return option.texte_de_recherche.includes(mot); }))
      return null;
    if (option.texte_de_recherche.startsWith(recherche))
      return 0;
    if ((' ' + option.texte_de_recherche).includes(' ' + recherche))
      return 1;
    return 2;
  }

  function installer(racine) {
    const donnees = JSON.parse(racine.querySelector('script[type="application/json"]').textContent);
    const textes = donnees.textes;
    const boite = racine.querySelector('.selecteur_polygones_boite');
    const champ = racine.querySelector('input[type="text"]');
    const zone_choix = racine.querySelector('.selecteur_polygones_choix');
    const liste = racine.querySelector('.selecteur_polygones_liste');

    const polygones = new Map();
    const zones = new Map();
    const ids_massifs = [];
    donnees.polygones.forEach(function ([id, nom, detail, autre_nom, zones_du_polygone, est_un_massif]) {
      if (est_un_massif)
        ids_massifs.push(id);
      polygones.set(id, {
        ids: [id], nom: nom, detail: detail,
        texte_de_recherche: normaliser(nom + ' ' + (autre_nom || ''))
      });
      (zones_du_polygone || []).forEach(function (nom_zone) {
        if (!zones.has(nom_zone))
          zones.set(nom_zone, { ids: [], nom: nom_zone, groupe: true, texte_de_recherche: normaliser(nom_zone) });
        zones.get(nom_zone).ids.push(id);
      });
    });

    const groupes = [...zones.values()].sort(function (a, b) { return a.nom.localeCompare(b.nom); });
    groupes.forEach(function (zone) { zone.detail = remplacer(textes.nombre, zone.ids.length); });
    if (donnees.texte_tous)
      groupes.unshift({
        ids: ids_massifs, nom: donnees.texte_tous, groupe: true, tous: true,
        detail: remplacer(textes.nombre, ids_massifs.length),
        texte_de_recherche: normaliser(donnees.texte_tous)
      });

    const choisis = new Set(donnees.ids_selectionnes.filter(function (id) { return polygones.has(id); }));
    let options_affichees = [];
    let position_active = -1;

    function est_choisie(option) {
      return option.ids.every(function (id) { return choisis.has(id); });
    }

    function ajouter_pilule(libelle, ids) {
      const pilule = document.createElement('span');
      pilule.className = 'selecteur_polygones_pilule';
      pilule.append(libelle);
      const bouton = document.createElement('button');
      bouton.type = 'button';
      bouton.textContent = '×';
      bouton.title = textes.retirer;
      bouton.setAttribute('aria-label', textes.retirer + ' ' + libelle);
      bouton.addEventListener('click', function () {
        ids.forEach(function (id) { choisis.delete(id); });
        afficher_choix();
        champ.focus();
        fermer();
      });
      pilule.append(bouton);
      zone_choix.append(pilule);
    }

    function afficher_choix() {
      zone_choix.replaceChildren();
      const tous = groupes.find(function (groupe) { return groupe.tous; });
      const restants = new Set(choisis);
      if (tous && tous.ids.length && est_choisie(tous)) {
        ajouter_pilule(tous.nom, tous.ids);
        tous.ids.forEach(function (id) { restants.delete(id); });
      } else {
        const zones_reelles = groupes.filter(function (groupe) { return !groupe.tous; });
        // Les zones se chevauchent (Pyrénées et Péninsule Ibérique) : d'abord les zones entièrement choisies,
        // de la plus grande à la plus petite, puis seulement le résumé des zones incomplètes
        zones_reelles
          .filter(function (zone) { return zone.ids.length > 1 && est_choisie(zone); })
          .sort(function (a, b) { return b.ids.length - a.ids.length; })
          .forEach(function (zone) {
            if (!zone.ids.some(function (id) { return restants.has(id); }))
              return;
            ajouter_pilule(remplacer(textes.zone_complete, zone.nom), zone.ids);
            zone.ids.forEach(function (id) { restants.delete(id); });
          });
        zones_reelles.forEach(function (zone) {
          const ids_choisis = zone.ids.filter(function (id) { return restants.has(id); });
          if (ids_choisis.length <= pilules_maximum_par_zone)
            return;
          ajouter_pilule(remplacer(textes.zone_partielle, zone.nom, ids_choisis.length, zone.ids.length), ids_choisis);
          ids_choisis.forEach(function (id) { restants.delete(id); });
        });
      }
      restants.forEach(function (id) { ajouter_pilule(polygones.get(id).nom, [id]); });

      // Ce sont ces champs cachés qui sont envoyés avec le formulaire
      choisis.forEach(function (id) {
        const cache = document.createElement('input');
        cache.type = 'hidden';
        cache.name = donnees.nom_champ + '[]';
        cache.value = id;
        zone_choix.append(cache);
      });
    }

    function chercher() {
      const recherche = normaliser(champ.value);
      if (!recherche)
        return groupes;
      const mots = recherche.split(' ');
      const trouves = [];
      groupes.concat([...polygones.values()]).forEach(function (option) {
        const rang = rang_de_correspondance(option, recherche, mots);
        if (rang !== null)
          trouves.push({ option: option, rang: rang });
      });
      trouves.sort(function (a, b) {
        return a.rang - b.rang || a.option.nom.localeCompare(b.option.nom);
      });
      return trouves.map(function (trouve) { return trouve.option; });
    }

    function ajouter_message(texte) {
      const message = document.createElement('div');
      message.className = 'selecteur_polygones_message';
      message.textContent = texte;
      liste.append(message);
    }

    function ouvrir() {
      const resultats = chercher();
      options_affichees = resultats.slice(0, resultats_maximum);
      liste.replaceChildren();
      options_affichees.forEach(function (option, position) {
        const ligne = document.createElement('div');
        ligne.className = 'selecteur_polygones_option' + (option.groupe ? ' groupe' : '');
        ligne.setAttribute('role', 'option');
        ligne.setAttribute('aria-selected', est_choisie(option));
        ligne.append(option.nom);
        if (option.detail) {
          const detail = document.createElement('small');
          detail.textContent = option.detail;
          ligne.append(detail);
        }
        // mousedown plutôt que click : le champ ne doit pas perdre le focus
        ligne.addEventListener('mousedown', function (evenement) {
          evenement.preventDefault();
          basculer(option);
        });
        ligne.addEventListener('mousemove', function () { activer(position, false); });
        liste.append(ligne);
      });
      if (resultats.length > resultats_maximum)
        ajouter_message(remplacer(textes.affiner, resultats.length - resultats_maximum));
      if (!resultats.length && champ.value.trim())
        ajouter_message(textes.aucun);
      liste.hidden = !liste.childElementCount;
      champ.setAttribute('aria-expanded', !liste.hidden);
      liste.scrollTop = 0;
      position_active = -1;
      if (champ.value.trim() && options_affichees.length)
        activer(0, false);
    }

    function fermer() {
      liste.hidden = true;
      champ.setAttribute('aria-expanded', false);
      position_active = -1;
    }

    function activer(position, defiler) {
      const lignes = liste.querySelectorAll('.selecteur_polygones_option');
      if (!lignes.length)
        return;
      position_active = (position + lignes.length) % lignes.length;
      lignes.forEach(function (ligne, rang) { ligne.classList.toggle('active', rang == position_active); });
      if (defiler)
        lignes[position_active].scrollIntoView({ block: 'nearest' });
    }

    function basculer(option) {
      const retirer = est_choisie(option);
      option.ids.forEach(function (id) {
        if (retirer)
          choisis.delete(id);
        else
          choisis.add(id);
      });
      champ.value = '';
      afficher_choix();
      fermer();
    }

    champ.addEventListener('input', ouvrir);
    champ.addEventListener('focus', ouvrir);
    champ.addEventListener('click', function () { if (liste.hidden) ouvrir(); });
    champ.addEventListener('blur', fermer);
    champ.addEventListener('keydown', function (evenement) {
      if (evenement.key == 'ArrowDown' || evenement.key == 'ArrowUp') {
        evenement.preventDefault();
        if (liste.hidden)
          ouvrir();
        else
          activer(position_active + (evenement.key == 'ArrowDown' ? 1 : (position_active < 0 ? 0 : -1)), true);
      } else if (evenement.key == 'Enter') {
        // Entrée choisit dans la liste, elle ne valide le formulaire que si la liste est fermée et le champ vide
        if (!liste.hidden && position_active >= 0) {
          evenement.preventDefault();
          basculer(options_affichees[position_active]);
        } else if (champ.value.trim())
          evenement.preventDefault();
      } else if (evenement.key == 'Escape')
        fermer();
      else if (evenement.key == 'Backspace' && !champ.value) {
        const boutons = zone_choix.querySelectorAll('button');
        if (boutons.length)
          boutons[boutons.length - 1].click();
      }
    });
    boite.addEventListener('click', function (evenement) {
      if (evenement.target == boite)
        champ.focus();
    });

    afficher_choix();
  }

  document.querySelectorAll('.selecteur_polygones').forEach(installer);
})();

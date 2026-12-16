// Sélecteur de polygones multiples avec recherche au fil de la frappe
// Les données et les libellés traduits sont fournis par preparer_selecteur_polygones() (modeles/polygone.php)
// dans le <script type="application/json"> de chaque sélecteur (vues/_selecteur_polygones.html)
(function () {
  const resultats_maximum = 40;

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
    donnees.polygones.forEach(function ([id, nom, detail, autre_nom]) {
      polygones.set(id, {
        id: id, nom: nom, detail: detail,
        texte_de_recherche: normaliser(nom + ' ' + (autre_nom || ''))
      });
    });

    const choisis = new Set(donnees.ids_selectionnes.filter(function (id) { return polygones.has(id); }));
    let options_affichees = [];
    let position_active = -1;

    function ajouter_pilule(libelle, id) {
      const pilule = document.createElement('span');
      pilule.className = 'selecteur_polygones_pilule';
      pilule.append(libelle);
      const bouton = document.createElement('button');
      bouton.type = 'button';
      bouton.textContent = '×';
      bouton.title = textes.retirer;
      bouton.setAttribute('aria-label', textes.retirer + ' ' + libelle);
      bouton.addEventListener('click', function () {
        choisis.delete(id);
        afficher_choix();
        champ.focus();
        fermer();
      });
      pilule.append(bouton);
      zone_choix.append(pilule);
    }

    function afficher_choix() {
      zone_choix.replaceChildren();
      choisis.forEach(function (id) { ajouter_pilule(polygones.get(id).nom, id); });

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
        return [];
      const mots = recherche.split(' ');
      const trouves = [];
      polygones.forEach(function (option) {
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
        ligne.className = 'selecteur_polygones_option';
        ligne.setAttribute('role', 'option');
        ligne.setAttribute('aria-selected', choisis.has(option.id));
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
      if (!choisis.delete(option.id))
        choisis.add(option.id);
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

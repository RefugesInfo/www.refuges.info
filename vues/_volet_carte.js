// Carte avec volet de filtres, commune à l'accueil, aux cartes des polygones (/nav) et aux fiches des points.
// Ce fichier est inclus dans le script de la page : il a besoin de vues/_volet_carte.html et includes/volet_carte.php
//
// options :
//   placer_vue(map) : place la carte et ajoute ce qui est propre à la page
//   polygone : massif ou région affiché (/nav)
//   fiche : {id, position} du point consulté (/point)
//   volet_toujours_rabattu : volet fermé à chaque chargement
function carte_avec_volet(id_carte, options) {
  /**********************
   * CARTE ET CONTROLES *
   **********************/
  const map = L.map(id_carte, {zoomControl: false}),
    polygoneAAfficher = options.polygone ?? null;

  /*******************
   * COUCHES DE FOND *
   *******************/
  const tileLayers = couchesDeFond(<?=json_encode($config_wri['mapKeys'])?>),
    fondDecarteActif = tileLayers[decodeURI(positionStorageArray[3])] || // Dernière couche affichée
    Object.values(tileLayers)[0]; // Par défaut, première couche déclarée

  fondDecarteActif.addTo(map);

  // Sélecteur de couches de fond
  new ControlLayersPermanent(tileLayers).addTo(map);

  // Tous les contrôles sont à droite, sous le sélecteur de fonds : la gauche est au volet
  L.control.zoom({position: 'topright'}).addTo(map);
  controlesComuns(map).forEach((control) => {
    control.setPosition(control.getPosition().replace('left', 'right'));
    control.addTo(map);
  });

  // Le volet est placé dans la carte pour rester visible en plein écran, sans lui transmettre ses événements
  const volet = document.getElementById('volet-carte');

  map.getContainer().appendChild(volet);

  // Sur petit écran, emplacement de la présentation quand le volet est rabattu
  const presentation_flottante = L.DomUtil.create('div', '', map.getContainer()),
    petit_ecran = window.matchMedia('(max-width: 799px)');

  presentation_flottante.id = 'presentation-flottante';

  for (const element of [volet, presentation_flottante]) {
    L.DomEvent.disableClickPropagation(element);
    L.DomEvent.disableScrollPropagation(element);
    ['mousedown', 'touchstart', 'pointerdown', 'dblclick', 'contextmenu', 'keydown'].forEach((evenement) =>
      element.addEventListener(evenement, (e) => e.stopPropagation()));
  }

  // Volet rabattable et présentation réductible, mémorisés dans le navigateur
  const rabat_volet = document.getElementById('rabat-volet'),
    presentation = document.getElementById('panneau-presentation'); // absente sur la page d'un polygone

  function rabattre_volet(rabattu) {
    volet.classList.toggle('rabattu', rabattu);
    document.getElementById('contenu-volet').inert = rabattu; // les champs cachés ne reçoivent plus le clavier
    rabat_volet.setAttribute('aria-expanded', !rabattu);
    placer_presentation();
  }

  // Sur petit écran, où le volet est le plus souvent rabattu, la présentation est un message d'accueil :
  // posée sur la carte à la première visite seulement, elle disparaît dès qu'on la réduit
  let message_a_montrer = presentation && !localStorage.presentation_vue && localStorage.presentation_reduite !== 'oui';

  if (presentation)
    localStorage.presentation_vue = 'oui';

  function placer_presentation() {
    if (!presentation)
      return;

    if (message_a_montrer && petit_ecran.matches && volet.classList.contains('rabattu'))
      presentation_flottante.appendChild(presentation);
    else
      document.getElementById('contenu-volet').prepend(presentation);
  }
  petit_ecran.addEventListener('change', placer_presentation); // rotation de l'écran

  // Sur petit écran, le volet est rabattu à la première visite pour laisser voir la carte.
  // Les petites cartes l'ont toujours rabattu au départ, sans toucher au choix mémorisé
  rabattre_volet(options.volet_toujours_rabattu ||
    (localStorage.volet_rabattu ? localStorage.volet_rabattu === 'oui' : window.innerWidth < 800));
  rabat_volet.addEventListener('click', () => {
    rabattre_volet(!volet.classList.contains('rabattu'));
    if (!options.volet_toujours_rabattu)
      localStorage.volet_rabattu = volet.classList.contains('rabattu') ? 'oui' : 'non';
  });

  if (presentation) {
    presentation.open = localStorage.presentation_reduite !== 'oui';
    presentation.addEventListener('toggle', () => {
      localStorage.presentation_reduite = presentation.open ? 'non' : 'oui';

      if (!presentation.open) {
        message_a_montrer = false;
        placer_presentation();
      }
    });
  }

  // Enregistre la position et la couche de base courantes
  positionStorageControl(map);

  // Chaque page place la carte à sa façon : position, contour, marqueur
  options.placer_vue(map);

  /***********************
   * FILTRES SUR POINTS  *
   ***********************/
  const textes = <?=json_encode(array(
      'intervalle' => _('%1$s à %2$s'),
      'indifferent' => _("indifférent"),
      'et_plus' => _("%s et plus"),
      'jusqu_a' => _("jusqu'à %s"),
      'un_point_affiche' => ngettext("%s point affiché", "%s points affichés", 1),
      'points_affiches' => ngettext("%s point affiché", "%s points affichés", 2),
    ))?>,
    id_point_d_eau = <?=(int)$config_wri['id_point_d_eau']?>,
    compteur_points = document.getElementById('compteur-points'), // absent, comme les filtres, sur la carte d'une zone
    cases_criteres = [...document.querySelectorAll('input[name="critere"]')],
    doubles_curseurs = [...document.querySelectorAll('.double-curseur')];

  function bornes(double_curseur) {
    const curseur_minimum = double_curseur.querySelector('.curseur-minimum'),
      curseur_maximum = double_curseur.querySelector('.curseur-maximum'),
      minimum = Number(curseur_minimum.value),
      maximum = Number(curseur_maximum.value);

    return {
      minimum,
      maximum,
      // Poignée en butée = pas de limite de ce côté
      sans_minimum: minimum === Number(curseur_minimum.min),
      sans_maximum: maximum === Number(curseur_maximum.max),
    };
  }

  function dans_les_bornes(valeur, limites) {
    if (limites.sans_minimum && limites.sans_maximum)
      return true;

    return valeur !== null && // valeur inconnue : écartée dès qu'on filtre
      (limites.sans_minimum || valeur >= limites.minimum) &&
      (limites.sans_maximum || valeur <= limites.maximum);
  }

  // Les types sont filtrés par l'API, les autres critères ici, sur sa réponse
  function point_retenu(element) {
    const point = element.properties,
      complements = point.info_comp || {},
      limites = Object.fromEntries(doubles_curseurs.map((d) => [d.dataset.critere, bornes(d)])),
      exige = Object.fromEntries(cases_criteres.map((c) => [c.value, c.checked])),
      // false = ce type de point n'a pas de places (point d'eau, passage…) ; null = nombre inconnu
      places = point.places?.nom ? point.places.valeur ?? null : false,
      // undefined = ce type de point n'a pas ce critère : il n'est pas filtré
      cheminee = complements.cheminee?.valeur,
      poele = complements.poele?.valeur,
      couvertures = complements.couvertures?.valeur,
      mur = complements.manque_un_mur?.valeur;

    // Les regroupements du serveur ne portent pas les critères : en vue large, les bulles sont indicatives
    // Le point de la fiche consultée est dessiné à part, toujours visible
    if (!point.cluster && element.id == options.fiche?.id)
      return false;

    if (!cases_criteres.length || point.cluster)
      return true;

    return dans_les_bornes(point.coord?.alt ?? null, limites.altitude) &&
      (places === false || dans_les_bornes(places, limites.places)) &&
      (!exige.eau || Number(point.type.id) === id_point_d_eau || complements.eau?.valeur === 'Oui') &&
      (!exige.chauffage || (cheminee === undefined && poele === undefined) || cheminee === 'Oui' || poele === 'Oui') &&
      (!exige.couvertures || couvertures === undefined || couvertures === 'Oui') &&
      (!exige.isole || mur === undefined || mur === 'Non') &&
      // La croix de l'icône marque tout ce qui est fermé ou détruit, quels que soient le type et la langue
      (!exige.utilisable || !/_x(_|$)/.test(point.type.icone));
  }

  function afficher_valeurs_curseurs() {
    for (const double_curseur of doubles_curseurs) {
      const limites = bornes(double_curseur),
        unite = double_curseur.dataset.unite;
      let texte = textes.intervalle.replace('%1$s', limites.minimum + unite).replace('%2$s', limites.maximum + unite);

      if (limites.sans_minimum && limites.sans_maximum)
        texte = textes.indifferent;
      else if (limites.sans_maximum)
        texte = textes.et_plus.replace('%s', limites.minimum + unite);
      else if (limites.sans_minimum)
        texte = textes.jusqu_a.replace('%s', limites.maximum + unite);

      double_curseur.querySelector('output').textContent = texte;
    }
  }

  // Le compteur ne porte que sur ce qui est à l'écran
  function compter_points(couche) {
    if (!compteur_points)
      return;

    const vue = map.getBounds(),
      nombre = couche.getLayers().filter((marqueur) => vue.contains(marqueur.getLatLng()))
        .reduce((total, marqueur) => total + (marqueur.options.pointsCount || 1), 0) +
        // Le point de la fiche, hors des regroupements du serveur qui le comptent déjà
        (options.fiche && map.getZoom() > ClusterPointsWri.zoomServerClusters && vue.contains(options.fiche.position) ? 1 : 0);

    compteur_points.textContent = (nombre > 1 ? textes.points_affiches : textes.un_point_affiche).replace('%s', nombre);
  }

  // Mémorisation des critères dans le navigateur
  function memoriser_criteres() {
    localStorage.criteres_points = JSON.stringify({
      criteres: cases_criteres.filter((c) => c.checked).map((c) => c.value),
      bornes: Object.fromEntries(doubles_curseurs.map((d) => [d.dataset.critere, [...d.querySelectorAll('input')].map((c) => c.value)])),
    });
  }

  if (localStorage.criteres_points) {
    const choix = JSON.parse(localStorage.criteres_points);

    cases_criteres.forEach((c) => c.checked = choix.criteres.includes(c.value));
    for (const double_curseur of doubles_curseurs)
      double_curseur.querySelectorAll('input').forEach((c, rang) => c.value = choix.bornes[double_curseur.dataset.critere]?.[rang] ?? c.value);
  }
  afficher_valeurs_curseurs();

  /************************
   * COUCHES VECTORIELLES *
   ************************/
  // CAS DE LA CARTE D'UNE REGION (/nav/id_zone)
  if (polygoneAAfficher && polygoneAAfficher.id_polygone_type === 11) {
    new CouchePolygonesWri(
      'https://<?=$_SERVER["SERVER_NAME"]?>', {
        'type_polygon': 1, // Les polygones de massifs
        intersection: polygoneAAfficher.id_polygone, // Les massifs concernés
        version: <?=$vue->version_features?>,
      }, { // On affiche les massifs
        labels: true,
        clic: true,
        featureStyle: {
          fillOpacity: 0.5, // Un peu plus visibles que sur les autres cartes car il n'y a que ça
        },
      }).addTo(map);

    addSelecteurVolet(map, 'calques', {'<?=_("Itinéraires")?>': coucheItineraires}, {...sessionStorage});
  }

  // CARTE NORMALE (/) OU PAGE D'UN MASSIF (/nav/id_de_massif)
  else {
    // Restaure l'affichage minimum des points du massif
    if (polygoneAAfficher && polygoneAAfficher.id_polygone_type === 1)
      sessionStorage.points = defautSelection.points;

    const typesPoints = <?=json_encode($vue->types_points)?>,
      // Un sélecteur par groupe du volet, dans l'ordre d'affichage
      groupes = {'types-hebergements': {}, 'types-autres': {}, calques: {}, 'services-osm': {}};

    typesPoints.forEach((definitionPoint) => {
      const titre =
        '<img src="/images/icones/' + definitionPoint.icone + '.svg"> ' +
        definitionPoint.nom_traduit;

      // Couche invisible sélectionnable permettant de récupérer l'état de la sélection
      groupes[definitionPoint.hebergement ? 'types-hebergements' : 'types-autres'][titre] = L.circle([0, 0], {
        stroke: false,
        storage: ['points', definitionPoint.id], // Mémorisation de la sélection
      });
    });

    if (!polygoneAAfficher) {
      // Couches polygones
      const definitionCouchesPolygones = {
        '<?=_("Massifs")?>': 1,
        '<?=_("Régions")?>': 11,
      };

      for (const [name, id] of Object.entries(definitionCouchesPolygones))
        groupes.calques[name] = new CouchePolygonesWri(
          'https://<?=$_SERVER["SERVER_NAME"]?>', {
            'type_polygon': id,
            version: <?=$vue->version_features?>,
          }, {
            labels: true,
            clic: true,
            storage: ['polygones', id],
          });

      // Couches OSM OverPass
      const definitionCouchesOverpass = {
        [<?=json_encode(_("hôtel"))?>]: {icon: 'hotel', selectors: ['["tourism"~"hotel|guest_house|chalet|hostel|apartment"]'], tags: ['name', 'website', 'phone', 'ele']},
        [<?=json_encode(_("camping"))?>]: {icon: 'camping', selectors: ['["tourism"="camp_site"]'], tags: ['name', 'website', 'phone', 'ele']},
        [<?=json_encode(_("point d'eau"))?>]: {icon: 'pointdeau', selectors: ['["natural"="spring"]["drinking_water"!="no"]', '["amenity"="drinking_water"]["drinking_water"!="no"]'], tags: ['name', 'drinking_water', 'ele']},
        [<?=json_encode(_("ravitaillement"))?>]: {icon: 'ravitaillement', selectors: ['["shop"~"supermarket|convenience"]'], tags: ['name', 'website', 'phone', 'ele']},
        [<?=json_encode(_("parking"))?>]: {icon: 'parking', selectors: ['["amenity"="parking"]["access"!="private"]'], tags: ['name', 'fee', 'ele']},
        [<?=json_encode(_("bus"))?>]: {icon: 'bus', selectors: ['["highway"="bus_stop"]'], tags: ['name', 'ele']},
      };

      // Une seule requête à Overpass pour tous les services cochés. Leur état n'est pas mémorisé
      Object.assign(groupes['services-osm'], overPassLayers(definitionCouchesOverpass, {
        overpassApi: '<?=$config_wri["mapKeys"]["overpass"]??""?>',
        iconApi: 'https://<?=$_SERVER["SERVER_NAME"]?>/images/icones/',
        labels: {
          drinkable: <?=json_encode(_("eau potable"))?>,
          fee: <?=json_encode(_("payant"))?>,
          free: <?=json_encode(_("gratuit"))?>,
        },
      }));
    }

    groupes.calques['<?=_("Itinéraires")?>'] = coucheItineraires;

    // Sélecteur de couches overlays
    const couche_points = addControlOverlays(map, groupes, {
      filtrePoints: point_retenu,
      vueLarge: true,
      serveurAPI: 'https://<?=$_SERVER["SERVER_NAME"]?>',
      version: <?=$vue->version_features?>,
      labels: true,
      clic: true,
      idPolygoneFiltre: polygoneAAfficher ? polygoneAAfficher.id_polygone : 0,
    });

    couche_points.on('redraw', () => compter_points(couche_points));
    map.on('moveend', () => compter_points(couche_points));

    const appliquer_criteres = () => {
      afficher_valeurs_curseurs();
      couche_points.redraw();
      memoriser_criteres();
    };

    // Les deux poignées d'un même curseur ne se croisent pas
    for (const double_curseur of doubles_curseurs) {
      const curseur_minimum = double_curseur.querySelector('.curseur-minimum'),
        curseur_maximum = double_curseur.querySelector('.curseur-maximum');

      curseur_minimum.addEventListener('input', () => {
        if (Number(curseur_minimum.value) > Number(curseur_maximum.value))
          curseur_minimum.value = curseur_maximum.value;
        // Poignées confondues tout à droite : celle du minimum doit rester saisissable
        curseur_minimum.style.zIndex = Number(curseur_minimum.value) > Number(curseur_minimum.max) / 2 ? 1 : 0;
      });
      curseur_maximum.addEventListener('input', () => {
        if (Number(curseur_maximum.value) < Number(curseur_minimum.value))
          curseur_maximum.value = curseur_minimum.value;
        curseur_minimum.style.zIndex = 0;
      });
    }

    document.getElementById('filtres-points')?.addEventListener('input', (evenement) => {
      if (evenement.target.name === 'critere' || evenement.target.type === 'range')
        appliquer_criteres();
    });
    document.getElementById('reinitialiser-filtres')?.addEventListener('click', () => {
      cases_criteres.forEach((c) => c.checked = c.defaultChecked);
      document.querySelectorAll('#filtres-points input[type="range"]').forEach((c) => c.value = c.defaultValue);
      // Les types de points, reconnaissables à leur icône, sont tous recochés
      document.querySelectorAll('#types-hebergements input:not(:checked), #types-autres input:not(:checked)')
        .forEach((c) => c.click());
      // Massifs, régions, itinéraires et services OpenStreetMap sont tous décochés
      document.querySelectorAll('#calques input:checked, #services-osm input:checked').forEach((c) => {
        const desactivee = c.disabled; // service coché puis carte dézoomée : la case ne répond plus au clic

        c.disabled = false;
        c.click();
        c.disabled = desactivee;
      });
      appliquer_criteres();
    });
  }

  /******************
   * LIENS D'EXPORT *
   ******************/
  // Les types cochés dans la zone visible (et le polygone affiché), par l'API
  function actualiser_liens_export() {
    const types = sessionStorage.points,
      liens = document.getElementById('liens-export');

    if (!liens) // carte d'une zone : pas de points
      return;

    liens.hidden = !types;
    document.getElementById('export-impossible').hidden = !!types; // sans type, l'API exporterait tout

    for (const lien of liens.querySelectorAll('a')) {
      const parametres = new URLSearchParams({
        bbox: roundBounds(map.getBounds(), 4).toBBoxString(),
        type_points: types,
        nb_points: 'all',
        format: lien.dataset.format,
      });

      if (polygoneAAfficher)
        parametres.set('massif', polygoneAAfficher.id_polygone);
      if (document.documentElement.lang !== 'fr')
        parametres.set('langue', document.documentElement.lang);

      lien.href = (polygoneAAfficher ? '/api/massif?' : '/api/bbox?') + parametres.toString().replaceAll('%2C', ',');
    }
  }
  map.on('layeradd layerremove moveend', actualiser_liens_export);
  actualiser_liens_export(); // La vue est déjà placée
}

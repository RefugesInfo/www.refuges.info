/**********************
 * CARTE ET CONTROLES *
 **********************/
const map = L.map('carte-accueil', {zoomControl: false});

/*******************
 * COUCHES DE FOND *
 *******************/
const tileLayers = couchesDeFond(<?=json_encode($config_wri['mapKeys'])?>),
  fondDecarteActif = tileLayers[decodeURI(positionStorageArray[3])] || // Dernière couche affichée
  Object.values(tileLayers)[0]; // Par défaut, première couche déclarée

fondDecarteActif.addTo(map);

// Sélecteur de couches de fond
new ControlLayersPermanent(
  tileLayers, {
    '<?=_("Itinéraires")?>': coucheItineraires,
  },
).addTo(map);

// Tous les contrôles sont à droite, sous le sélecteur de fonds : la gauche est au volet
L.control.zoom({position: 'topright'}).addTo(map);
controlesComuns(map).forEach((control) => {
  control.setPosition(control.getPosition().replace('left', 'right'));
  control.addTo(map);
});

// Le volet est placé dans la carte pour rester visible en plein écran, sans lui transmettre ses événements
const volet = document.getElementById('volet-carte');

map.getContainer().appendChild(volet);
L.DomEvent.disableClickPropagation(volet);
L.DomEvent.disableScrollPropagation(volet);
['mousedown', 'touchstart', 'pointerdown', 'dblclick', 'contextmenu', 'keydown'].forEach((evenement) =>
  volet.addEventListener(evenement, (e) => e.stopPropagation()));

// Volet rabattable et présentation réductible, mémorisés dans le navigateur
const rabat_volet = document.getElementById('rabat-volet'),
  presentation = document.getElementById('panneau-presentation'); // absente sur la page d'un polygone

function rabattre_volet(rabattu) {
  volet.classList.toggle('rabattu', rabattu);
  document.getElementById('contenu-volet').inert = rabattu; // les champs cachés ne reçoivent plus le clavier
  rabat_volet.setAttribute('aria-expanded', !rabattu);
}

// Sur petit écran, le volet est rabattu à la première visite pour laisser voir la carte
rabattre_volet(localStorage.volet_rabattu ? localStorage.volet_rabattu === 'oui' : window.innerWidth < 800);
rabat_volet.addEventListener('click', () => {
  rabattre_volet(!volet.classList.contains('rabattu'));
  localStorage.volet_rabattu = volet.classList.contains('rabattu') ? 'oui' : 'non';
});

if (presentation) {
  presentation.open = localStorage.presentation_reduite !== 'oui';
  presentation.addEventListener('toggle', () => localStorage.presentation_reduite = presentation.open ? 'non' : 'oui');
}

// Enregistre la position et la couche de base courantes
positionStorageControl(map);

/********************************************
 * POSITION DE LA CARTE ET POLYGONE AFFICHÉ *
 ********************************************/
const polygoneAAfficher = <?=json_encode($vue->polygone ?? null)?>;

if (polygoneAAfficher) {
  // Dessine le contour du polygone et centre la carte dessus
  const polygonLayer = JSON.parse(polygoneAAfficher.geometrie_geojson),
    massifLayer = L.polygon(
      flipLonLatRecursive(polygonLayer.coordinates), {
        fill: false,
      });

  massifLayer.addTo(map);
  map.fitBounds(massifLayer.getBounds());
} else
  // Place la carte au dernier emplacement visualisé
  map.setView(
    [positionStorageArray[1], positionStorageArray[2]],
    positionStorageArray[0],
  );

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
}

// CARTE NORMALE (/) OU PAGE D'UN MASSIF (/nav/id_de_massif)
else {
  // Restaure l'affichage minimum des points du massif
  if (polygoneAAfficher && polygoneAAfficher.id_polygone_type === 1)
    sessionStorage.points = defautSelection.points;

  const typesPoints = <?=json_encode($types_points)?>,
    overlays = {};

  typesPoints.forEach((definitionPoint) => {
    const titre =
      '<img src="/images/icones/' + definitionPoint.icone + '.svg"> ' +
      definitionPoint.nom_traduit;

    // Couche invisible sélectionnable permettant de récupérer l'état de la sélection
    overlays[titre] = L.circle([0, 0], {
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
      overlays[name] = new CouchePolygonesWri(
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
      'OSM <?=_("hôtel")?>': 'hotel:["tourism"~"hotel|guest_house|chalet|hostel|apartment"]',
      'OSM <?=_("camping")?>': 'camping:["tourism"="camp_site"]',
      'OSM <?=_("point d\'eau")?>': 'point d\'eau:["natural"="spring"]({{bbox}});nwr["amenity"="drinking_water"]',
      'OSM <?=_("ravitaillement")?>': 'ravitaillement:["shop"~"supermarket|convenience"]',
      'OSM <?=_("parking")?>': 'parking:["amenity"="parking"]["access"!="private"]',
      'OSM <?=_("bus")?>': 'bus:["highway"="bus_stop"]',
    };

    for (const [name, definition] of Object.entries(definitionCouchesOverpass))
      overlays[name] = overPassLayer(definition, {
        overpassApi: '<?=$config_wri["mapKeys"]["overpass"]??""?>',
        iconApi: 'https://<?=$_SERVER["SERVER_NAME"]?>/images/icones/',
        // L'état des couches OverPass n'est pas mémorisé
      });
  }

  // Sélecteur de couches overlays
  addControlOverlays(map, overlays, {
    serveurAPI: 'https://<?=$_SERVER["SERVER_NAME"]?>',
    version: <?=$vue->version_features?>,
    labels: true,
    clic: true,
    idPolygoneFiltre: polygoneAAfficher ? polygoneAAfficher.id_polygone : 0,

    // Externalise le sélecteur
    externalContainer: {
      containerElId: 'conteneur-selecteur-points',
      minWindowWidth: 0, // toujours dans le volet
    },
  }, );
}

/*****************
 * LIEN D'EXPORT *
 *****************/
const exportCarteEl = document.getElementById('export-carte');

// Mise à jour du bouton "exporter" quand la sélection change
map.on('layeradd moveend', (evt) => {
  const map = evt.target,
    bne = map.getBounds()._northEast,
    bsw = map.getBounds()._southWest,
    fc = (coord) => Math.floor(coord * 10000) / 10000,
    cc = (coord) => Math.ceil(coord * 10000) / 10000;

  if (exportCarteEl) {
    exportCarteEl.children[1].href = '/api/bbox' +
      '?type_points=' + sessionStorage.points +
      '&nb_points=all' +
      (polygoneAAfficher ? '&massif=' + polygoneAAfficher.id_polygone : '') +
      '&bbox=' + fc(bsw.lng) + ',' + fc(bsw.lat) + ',' + cc(bne.lng) + ',' + cc(bne.lat) +
      '&format=' + exportCarteEl.firstElementChild.value;

    // Affiche seulement quand il y a quelque chose à exporter
    exportCarteEl.style.display = sessionStorage.points ? 'block' : 'none';
  }
});

// Réponse au bouton "exporter"
function copyExportLink() {
  if (exportCarteEl)
    navigator.clipboard.writeText(exportCarteEl.lastChild.href)
    .then(() => alert('<?=json_encode(_("Lien copié dans le presse-papier"))?> :\n\n' +
      exportCarteEl.lastChild.href));
}
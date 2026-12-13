/*************************************************
 * Ce fichier contient les paramètrages et       *
 * fonctions communes aux cartes de refuges.info *
 *************************************************/

/**********************************
 * POSITION ET COUCHES PAR DÉFAUT *
 **********************************/
const defautSelection = {
  position: '5/46/5', // Zoom/lat/lon/baselayer
  points: '7,9,10,29,23,3,28', // Tous les types de points
  polygones: '', // Massifs, régions : aucun
  tilesOverlays: '', // Itinéraires
};

for (const [nom, defaut] of Object.entries(defautSelection))
  if (typeof sessionStorage[nom] === 'undefined') // Mémoire en cours de session
    // En début de session, on repart de la position de la dernière session
    sessionStorage[nom] = typeof localStorage[nom] === 'string' ? localStorage[nom] :
    // S'il n'y a aucune donnée enregistrée
    defaut;

// Pour usage au cours de la durée de vie de la page.
positionStorageArray = sessionStorage.position.split('/');

/*****************************************
 * CONTRÔLES COMMUNS À TOUTES LES CARTES *
 *****************************************/
function controlesComuns(map) {
  // Prevent Leaflet on Chrome from focusing the map when using a Control
  map.getContainer().focus({
    preventScroll: true,
  });

  map.attributionControl.setPrefix(false); // Attributions comme sur les anciennes cartes, sans la mention « Leaflet »

  // Réponse au contrôle GPS
  map.on('locationfound', (evt) => map.setView(evt.latlng, Math.max(15, map.getZoom()))); // Listener for GPS

  return [
    new L.Control.Fullscreen(),

    L.control.scale({
      imperial: false,
    }),

    L.control.coordinates({
      position: 'bottomleft',
    }),

    new L.Control.Geocoder({
      position: 'topleft',
      placeholder: textes_cartes.recherche, // La recherche porte sur des lieux, pas sur les points du site
      errorMessage: textes_cartes.aucun_resultat,
    }),

    new L.Control.Gps({
      marker: new MarkerCompass(),
    }),
  ];
}

/*******************
 * COUCHES TUILÉES *
 *******************/
function couchesDeFond(layerKeys) {
  const lien = (url, texte) => '<a target="_blank" href="' + url + '">' + texte + '</a>',
    legende = (url) => lien(url, textes_cartes.legende),
    donation = lien('https://openmaps.fr/donate', '❤️ ' + textes_cartes.donation),
    openstreetmap = lien('https://www.openstreetmap.org/copyright', 'OpenStreetMap'),
    ign = '© ' + lien('https://www.geoportail.gouv.fr/', 'IGN');

  return {
    //TODO traduire les titres

    // Cartes libres
    OpenHikingMap: L.tileLayer(
      'https://tile.openmaps.fr/openhikingmap/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: lien('https://wiki.openstreetmap.org/wiki/OpenHikingMap', '© OpenHikingMap') + ' ' +
          donation + ' ' + openstreetmap + ' ' + legende('https://openmaps.fr/map-legend/openhikingmap-legend.html'),
      }),
    'AlpineQuest Topo': L.tileLayer(
      'https://www.refuges.info/proxy/aq-topo/?x={x}&y={y}&z={z}', {
        maxZoom: 16,
        attribution: '©' + lien('https://alpinequest.net', 'AlpineQuest') + ' | ' + openstreetmap + ' | ' +
          legende('https://www.openstreetmap.org/panes/legend')
      }),
    OpenTopoMap: L.tileLayer(
      'https://tile.openmaps.fr/opentopomap/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: lien('https://github.com/sletuffe/OpenTopoMap', '© OTM-R') + ' ' +
          donation + ' ' + openstreetmap + ' ' + legende('https://openmaps.fr/map-legend/opentopomap-legend.html'),
      }),
    'ISO-maps': L.tileLayer(
      'https://api.iso-maps.com/v1/tiles/{z}/{x}/{y}.webp?api_key=' + layerKeys.isomaps, {
        maxZoom: 16,
        attribution: '©' + lien('https://www.iso-maps.com/', 'Isomaps') + ' | ' + openstreetmap,
      }),

    // Thunderforest
    Outdoors: L.tileLayer(
      'https://api.thunderforest.com/outdoors/{z}/{x}/{y}{r}.png?apikey=' + layerKeys.thunderforest, {
        maxZoom: 22,
        attribution: lien('https://www.thunderforest.com/', 'Thunderforest') + ' | ' + openstreetmap,
      }),

    TOP25: new IGNTileLayer(
      'https://data.geopf.fr/private/wmts?', {
        layer: 'GEOGRAPHICALGRIDSYSTEMS.MAPS',
        apikey: 'ign_scan_ws',
      }, {
        attribution: ign + ' | ' + legende('https://geoservices.ign.fr/sites/default/files/2021-07/DC_SCAN25_3-1.pdf'),
      }),
    'IGN plan': new IGNTileLayer(
      'https://data.geopf.fr/wmts?', {
        layer: 'GEOGRAPHICALGRIDSYSTEMS.PLANIGNV2',
        format: 'image/png',
      }, {
        attribution: ign + ' | ' + legende('https://geoservices.ign.fr/sites/default/files/2021-07/DC_Plan_IGN.pdf'),
      }),

    SwissTopo: L.tileLayer.wms(
      'https://wms.geo.admin.ch/?', {
        layers: 'ch.swisstopo.pixelkarte-farbe',
        format: 'image/jpeg',
        attribution: '© ' + lien('https://map.geo.admin.ch/', 'SwissTopo') + ' | ' +
          legende('https://prod-swishop-s3.s3.eu-central-1.amazonaws.com/2022-04/symbols_fr_0.pdf'),
      }),
    Espagne: new IGNTileLayer(
      'https://www.ign.es/wmts/mapa-raster?', {
        layer: 'MTN',
        style: 'default',
        tilematrixset: 'GoogleMapsCompatible',
      }, {
        attribution: '© ' + lien('https://www.ign.es/', 'Instituto Geográfico Nacional') + ' | ' +
          legende('https://www.ign.es/web/resources/docs/IGNCnig/Especificaciones/catalogo_MTN25.pdf')
      }),

    'Photo Maxar': L.tileLayer.wms(
      'https://api.mapbox.com/v4/mapbox.satellite/{z}/{x}/{y}@2x.webp?access_token=' + layerKeys.mapbox, {
        maxZoom: 22,
        attribution: '© ' + lien('https://www.mapbox.com/', 'Mapbox'),
      }),
    'Photo IGN': new IGNTileLayer(
      'https://data.geopf.fr/wmts?', {
        layer: 'ORTHOIMAGERY.ORTHOPHOTOS',
      }, {
        attribution: ign,
      }),
    'Photo ArcGIS': L.tileLayer(
      'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 19,
        attribution: '© ' + lien('https://www.arcgis.com/', 'ArcGIS (Esri)'),
      }),
    'Photo Google': L.tileLayer(
      'https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
        maxZoom: 22,
        attribution: '© ' + lien('https://www.google.com/maps', 'Google'),
      }),
  };
}

// Couches overlays sélectionnables
const coucheItineraires = L.tileLayer(
  'https://tile.waymarkedtrails.org/hiking/{z}/{x}/{y}.png', {
    pane: 'overlayPane', // Permet l'affichage au dessus des baseLayers
    maxZoom: 18,
    storage: ['tilesOverlays', 1], // Pseudo id permettant de mémoriser la sélection
  });

// Sélecteur de couches dont la liste est affichée dans un élément de la page plutôt que sur la carte
function addSelecteurVolet(map, conteneurId, overlays, selection) {
  const conteneur = document.getElementById(conteneurId);

  if (conteneur && Object.keys(overlays).length) {
    const selecteur = new ControlLayersPermanent(null, overlays, {selection});

    selecteur.addTo(map);

    conteneur.appendChild(selecteur.getContainer().querySelector('.leaflet-control-layers-overlays'));
    selecteur.getContainer().style.display = 'none'; // Vide : ne pas laisser son icône sur la carte
  }
}

/**************************************************
 * SÉLECTEUR DE COUCHES OVERLAYS                  *
 * Déclare le sélecteur et le rattache à la carte *
 * Gére la mémorisation des couches sélectionnées *
 **************************************************/
function addControlOverlays(map, groupes, options = {}) {
  // La sélection mémorisée est lue avant de créer les sélecteurs : afficher les couches de l'un la réécrit
  const selection = {...sessionStorage};

  // Un sélecteur par groupe, dont la liste est placée dans le conteneur du même nom
  for (const [conteneurId, overlays] of Object.entries(groupes))
    addSelecteurVolet(map, conteneurId, overlays, selection);

  // Cluster des points sélectionnés
  const clusterPoints = new ClusterPointsWri(
    options.serveurAPI, {
      typePoints: sessionStorage.points, // Paramètre à mofifier dynamiquement
      massif: options.idPolygoneFiltre, // Si /nav/<n° massif>
      version: options.version,
      cache: 7 * 24 * 3600, // Gardé par le navigateur tant que la version des données ne change pas
    }, {
      overview: options.vueLarge,
      hide: !sessionStorage.points, // N'appelle pas ajax s'il n'y a pas de sélection
      labels: true,
      clic: true,
      filter: options.filtrePoints,
    }
  ).addTo(map);

  // Les <inputs> du sélecteur d'overlays
  const inputEls = document.querySelectorAll('.leaflet-control-layers-overlays input[type=checkbox]');

  // Insére un listener dans tous les contrôles du sélecteur d'overlays
  for (const elInput of inputEls) {
    elInput.addEventListener('change', () => {
      // Recharge la couche points
      clusterPoints.fetchData(null, {
        'type_points': sessionStorage.points,
      }, {
        hide: !sessionStorage.points,
      });
    });
  }

  return clusterPoints;
}
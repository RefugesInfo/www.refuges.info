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
  return {
    //TODO traduire les titres

    // Cartes libres
    OpenHikingMap: L.tileLayer(
      'https://tile.openmaps.fr/openhikingmap/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '<a href="https://wiki.openstreetmap.org/wiki/OpenHikingMap"> OpenHikingMap</a> | ' +
          '<a href="https://openmaps.fr/map-legend/openhikingmap-legend.html">Légende</a>',
      }),
    'AlpineQuest Topo': L.tileLayer(
      'https://www.refuges.info/proxy/aq-topo/?x={x}&y={y}&z={z}', {
        maxZoom: 16,
        attribution: '<a href="https://alpinequest.net">AlpineQuest</a> | ' +
          '<a href="https://www.openstreetmap.org/copyright">OSM</a> | ' +
          '<a href="https://www.openstreetmap.org/panes/legend">Légende</a>'
      }),
    OpenTopoMap: L.tileLayer(
      'https://tile.openmaps.fr/opentopomap/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '<a href="https://github.com/sletuffe/OpenTopoMap">OTM-R</a> | ' +
          '<a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> | ' +
          '<a href="https://openmaps.fr/map-legend/opentopomap-legend.html">Légende</a>',
      }),
    'ISO-maps': L.tileLayer(
      'https://api.iso-maps.com/v1/tiles/{z}/{x}/{y}.webp?api_key=' + layerKeys.isomaps, {
        maxZoom: 16,
        attribution: '<a href="https://www.iso-maps.com/">Isomaps</a> | ' +
          '<a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
      }),

    // Thunderforest
    Outdoors: L.tileLayer(
      'https://api.thunderforest.com/outdoors/{z}/{x}/{y}{r}.png?apikey=' + layerKeys.thunderforest, {
        maxZoom: 22,
        attribution: '<a href="https://www.thunderforest.com/">Thunderforest</a> | ' +
          '<a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
      }),

    TOP25: new IGNTileLayer(
      'https://data.geopf.fr/private/wmts?', {
        layer: 'GEOGRAPHICALGRIDSYSTEMS.MAPS',
        apikey: 'ign_scan_ws',
      }),
    'IGN plan': new IGNTileLayer(
      'https://data.geopf.fr/wmts?', {
        layer: 'GEOGRAPHICALGRIDSYSTEMS.PLANIGNV2',
        format: 'image/png',
      }),

    SwissTopo: L.tileLayer.wms(
      'https://wms.geo.admin.ch/?', {
        layers: 'ch.swisstopo.pixelkarte-farbe',
        format: 'image/jpeg',
        attribution: '<a href="https://map.geo.admin.ch/">SwissTopo</a> | ' +
          '<a href="https://prod-swishop-s3.s3.eu-central-1.amazonaws.com/2022-04/symbols_fr_0.pdf">Légende</a>',
        maxZoom: 18,
      }),
    Espagne: new IGNTileLayer(
      'https://www.ign.es/wmts/mapa-raster?', {
        layer: 'MTN',
        style: 'default',
        tilematrixset: 'GoogleMapsCompatible',
      }, {
        attribution: '<a href="https://www.ign.es/">Instituto Geográfico Nacional</a>'
      }),

    'Photo Maxar': L.tileLayer.wms(
      'https://api.mapbox.com/v4/mapbox.satellite/{z}/{x}/{y}@2x.webp?access_token=' + layerKeys.mapbox, {
        maxZoom: 22,
        attribution: '<a href="https://www.mapbox.com/"> Mapbox</a>',
      }),
    'Photo IGN': new IGNTileLayer(
      'https://data.geopf.fr/wmts?', {
        layer: 'ORTHOIMAGERY.ORTHOPHOTOS',
      }),
    'Photo ArcGIS': L.tileLayer(
      'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 19,
        attribution: '<a href="https://www.arcgis.com/"> ArcGIS (Esri)</a>',
      }),
    'Photo Google': L.tileLayer(
      'https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
        maxZoom: 22,
        attribution: '<a href="https://www.google.com/maps"> Google</a>',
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

/**************************************************
 * SÉLECTEUR DE COUCHES OVERLAYS                  *
 * Déclare le sélecteur et le rattache à la carte *
 * Gére la mémorisation des couches sélectionnées *
 **************************************************/
function addControlOverlays(map, overlays, options = {}) {
  // Sélecteur de couche
  new ControlLayersPermanent(null, overlays).addTo(map);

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

  // Externalise le sélecteur de points pour les grandes largeurs de fenêtre
  if (options.externalContainer) {
    const conteneurSelecteurExterneEl = document.getElementById(options.externalContainer.containerElId),
      conteneurDeuxiemeSelecteurEl = document.querySelector(':has(>.leaflet-control-layers)')
      .lastChild.lastChild,
      selecteursPointsEl = document.querySelector('.leaflet-control-layers-overlays:has(img)');

    if (conteneurSelecteurExterneEl && selecteursPointsEl)
      ['load', 'resize'].forEach(evtName =>
        window.addEventListener(evtName, () => {
          if (window.innerWidth < options.externalContainer.minWindowWidth)
            conteneurDeuxiemeSelecteurEl.appendChild(selecteursPointsEl);
          else
            conteneurSelecteurExterneEl.insertBefore(
              selecteursPointsEl,
              conteneurSelecteurExterneEl.firstElementChild
            );
        }));
  }

  return clusterPoints;
}
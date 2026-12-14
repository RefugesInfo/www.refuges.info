/*************************************************
 * Personnal adaptations & addOns for leaflet    *
 * This file contains all the generic comon code *
 * related to leaflet functions                  *
 * © Dominique Cavailhez 2026                    *
 *************************************************/

/***********
 * Helpers *
 ***********/
// Remove empty attributes from object
// Source - https://stackoverflow.com/a/38340730
function removeEmpty(obj) {
  return Object.keys(obj)
    .filter((k) => obj[k]) // Filter empty properties
    .reduce((acc, k) => {
        acc[k] = obj[k]; // Add property
        return acc;
      }, {} // Start with empty object
    );
}

function roundBounds(bounds, decimals) {
  const round = (num) => Number(num.toFixed(decimals)),
    sw = bounds.getSouthWest(),
    ne = bounds.getNorthEast();

  return L.latLngBounds(
    [round(sw.lat), round(sw.lng)],
    [round(ne.lat), round(ne.lng)],
  );
}

/**
 * Follows the link of a clicked feature:
 * Ctrl (or Cmd) + click opens a new tab, Shift + click a new window
 */
function openLink(url, evt) {
  if (evt.originalEvent.ctrlKey || evt.originalEvent.metaKey)
    window.open(url);
  else if (evt.originalEvent.shiftKey)
    window.open(url, '_blank', 'popup');
  else
    location.href = url;
}

/*************************************************
 * GeoJson layer from url with bbox & cluster    *
 * Cluster points, not polygons                  *
 * params : {name:'value', ...}                  *
 * options :                                     *
 *   hide: don't get the data & hide the layer   *
 *   filter: (feature) => boolean, see redraw()  *
 *   ...L.geoJson options                        *
 *************************************************/
class GeoJsonAjaxBboxLayer extends L.MarkerClusterGroup {
  constructor(url, params = {}, options = {}) {
    super({
      spiderfyOnMaxZoom: true, // Overlapping markers will spiderfy when clicked
      showCoverageOnHover: false, // Hides the cluster bounds polygon
      maxClusterRadius: 30, // Adjust the number of points versus clusters
      ...options,
    });

    this._url = url;
    this._par = params;
    this._opt = options;
  }

  // Load or refresh the display
  fetchData(url, params = {}, options = {}) {
    // Update arguments
    this._url = url || this._url;
    this._par = removeEmpty({
      ...this._par,
      ...params,
      bbox: roundBounds(this._map.getBounds(), 5).toBBoxString(),
    });
    const viewParams = this._viewParams?.(this._map.getZoom()) || {}; // Not kept for the next call
    this._opt = {
      ...this._opt,
      ...options,
    };
    const uri = this._url + '?' + new URLSearchParams({
      ...this._par,
      ...viewParams,
    }).toString();

    this._abort?.abort(); // A pending request is obsolete
    this._abort = new AbortController();

    if (this._opt.hide) {
      this._json = null;
      this.redraw();
    } else
      fetch(uri, {
        signal: this._abort.signal,
      })
      .then((response) => response.json())
      .then((json) => {
        this._json = json;
        this.redraw();
      })
      .catch((error) => {
        if (error.name !== 'AbortError')
          console.error(error);
      });
  }

  // Display the last received data, according to the filter option
  redraw() {
    this.clearLayers(); // Clear existing content

    if (this._json) {
      // Add new vector layer with new geoJson features
      const vectorLayer = new L.GeoJSON(null, this._opt);

      vectorLayer.addData(this._json);
      this._arrange?.(vectorLayer.getLayers()); // Before adding: moving them is then free
      this.addLayer(vectorLayer);
    }
    this.fire('redraw');
  }

  // Overrides MarkerClusterGroup.onAdd to get the map
  onAdd(map) {
    super.onAdd(map);

    this._map = map;
    this.fetchData(); // Do it once at init

    map.on('moveend', () => this.fetchData()); // Refresh the layer for each map movement, including setView
  }
}

/********************************************************
 * Vector layer for refuges.info points                 *
 * sourced from the API, using BBOX mode and clustering *
 *   Host serving the API (https://www.refuges.info)    *
 *   API parameters: typePoints, massif, version        *
 *   Layer options:                                     *
 *     labels (boolean): displays the point name        *
 *     clic (boolean): redirects to the point's page    *
 *     overview (boolean): server side clusters at low  *
 *       zooms, overlapping icons moved apart at high   *
 *   ...options for GeoJsonAjaxBboxLayer                *
 ********************************************************/
class ClusterPointsWri extends GeoJsonAjaxBboxLayer {
  constructor(host, params = {}, options = {}) {
    super(host + (params.massif ? '/api/massif' : '/api/bbox'), {
      'nb_points': 'all',
      'type_points': params.typePoints,
      massif: params.massif,
      version: params.version,
      cache: params.cache,
      langue: document.documentElement.lang === 'fr' ? '' : document.documentElement.lang,
    }, {
      ...(options.overview ? {
        disableClusteringAtZoom: ClusterPointsWri.zoomIcons,
        // A marker may already stand for many points (server cluster): add them up
        iconCreateFunction: (cluster) => ClusterPointsWri.bubble(
          cluster.getAllChildMarkers().reduce((total, marker) => total + (marker.options.pointsCount || 1), 0)),
      } : {}),

      onEachFeature: (feature, layer) => {
        if (feature.properties.cluster) {
          layer.on('click', (evt) => layer._map.setView(evt.latlng, layer._map.getZoom() + 2));
          return;
        }

        // Labels
        if (options.labels)
          layer.bindTooltip(
            feature.properties.nom, {
              permanent: true,
              direction: 'center',
            }).openTooltip();

        // Clicks and cursor
        if (options.clic)
          layer.on('click', (evt) => openLink(feature.properties.lien || '/point/' + feature.id, evt));
        else
          // Removes the mouse pointer on hover
          layer.on('mouseover', (evt) => {
            evt.target.getElement().style.cursor = 'grab';
          });
      },

      // Icons
      pointToLayer: (feature, latlng) =>
        feature.properties.cluster ?
        L.marker(latlng, {
          icon: ClusterPointsWri.bubble(Number(feature.properties.cluster)),
          pointsCount: Number(feature.properties.cluster),
        }) :
        L.marker(latlng, {
          icon: L.icon({
            iconUrl: host + '/images/icones/' + feature.properties.type.icone + '.svg',
            iconSize: [24, 24],
            iconAnchor: [12, 12],
          }),
        }),

      ...options,
    });
  }

  // Same look as the clusters made by the browser
  static bubble(count) {
    return L.divIcon({
      html: '<div><span>' + count + '</span></div>',
      className: 'marker-cluster marker-cluster-' + (count < 10 ? 'small' : count < 100 ? 'medium' : 'large'),
      iconSize: [40, 40],
    });
  }

  // Server side clusters, in 40 pixel squares
  _viewParams(zoom) {
    if (this._opt.overview && zoom <= ClusterPointsWri.zoomServerClusters)
      return {
        cluster: (360 / 2 ** Math.round(zoom) * 40 / 256).toFixed(3),
      };
  }

  // Overlapping icons push each other by a few pixels, without going too far from their real position
  _arrange(markers) {
    const zoom = this._map.getZoom(),
      spacing = 20, // pixels: closer icons are moved apart
      maxShift = 40; // pixels, from the real position

    if (!this._opt.overview || zoom < ClusterPointsWri.zoomIcons)
      return;

    const icons = markers.map((marker) => ({
      marker,
      origin: this._map.project(marker.getLatLng(), zoom),
    }));
    icons.sort((a, b) => a.origin.y - b.origin.y || a.origin.x - b.origin.x);
    icons.forEach((icon) => icon.position = icon.origin.clone());

    for (let pass = 0, moved = true; pass < 30 && moved; pass++) {
      const grid = new Map(); // To only compare the icons of neighbouring cells
      moved = false;

      icons.forEach((icon, rank) => {
        const column = Math.floor(icon.position.x / spacing),
          row = Math.floor(icon.position.y / spacing);

        for (let x = column - 1; x <= column + 1; x++)
          for (let y = row - 1; y <= row + 1; y++)
            for (const neighbour of grid.get(x + ':' + y) || []) {
              let gap = icon.position.subtract(neighbour.position),
                distance = Math.hypot(gap.x, gap.y);

              if (distance >= spacing - 0.5)
                continue;

              if (distance < 0.01) { // Same place: arbitrary but reproducible direction
                gap = L.point(Math.cos(rank * 2.4), Math.sin(rank * 2.4));
                distance = 1;
              }
              const push = gap.multiplyBy((spacing - Math.min(distance, spacing)) / 2 / distance);
              icon.position = icon.position.add(push);
              neighbour.position = neighbour.position.subtract(push);
              moved = true;
            }

        const key = column + ':' + row;
        grid.has(key) ? grid.get(key).push(icon) : grid.set(key, [icon]);
      });

      for (const icon of icons) {
        const shift = icon.position.subtract(icon.origin),
          distance = Math.hypot(shift.x, shift.y);

        if (distance > maxShift)
          icon.position = icon.origin.add(shift.multiplyBy(maxShift / distance));
      }
    }

    icons.forEach(({marker, position}) => marker.setLatLng(this._map.unproject(position, zoom)));
  }
}
ClusterPointsWri.zoomServerClusters = 8; // Up to this zoom, the API sends clusters instead of points
ClusterPointsWri.zoomIcons = 13; // From this zoom, every point has its own icon

/*************************************************************
 * refuges.info polygon vector layer (mountain ranges, areas) *
 * based on the API and using BBOX mode                       *
 * API parameters:                                            *
 *   host: https://www.refuges.info                           *
 *   typePolygon: 1 (mountain ranges), 11 (regions)           *
 *   intersection (id): Polygons within a region              *
 * Layer options:                                             *
 *   labels: (boolean) displays the name of the feature       *
 *   clic: (boolean) redirection URL                          *
 *   featureStyle: {polygon display style options}            *
 *   layer: {GeoJsonAjaxBboxLayer options}                    *
 *************************************************************/
class CouchePolygonesWri extends GeoJsonAjaxBboxLayer {
  constructor(host, params = {}, options = {}) {
    super(host + '/api/polygones', params, {
      ...options,
      onEachFeature: (feature, layer) => {
        // Labels
        //TODO label on hover
        if (options.labels)
          layer.bindTooltip(
            feature.properties.nom
            .replaceAll(/ ([a-z]?[a-z]?[a-z]) /gui, ' $1&nbsp;')
            .replaceAll(/ /gu, '<br/>'), {
              permanent: true,
              direction: 'center',
            }).openTooltip();

        if (options.clic) {
          layer.on('mouseover mouseout', (evt) => {
            // Expands the outline on hover
            evt.target.setStyle({
              stroke: evt.type === 'mouseover',
            });
          });

          layer.on('click', (evt) => openLink('/nav/' + evt.sourceTarget.feature.id, evt));
        } else
          // Remove cursor pointer on hover
          layer.on('mouseover', (evt) => {
            evt.target.getElement().style.cursor = 'grab';
          });
      },

      style: (feature) => ({
        stroke: false,
        color: feature.properties.couleur,
        ...options.featureStyle,
      }),

      ...options,
    });
  }
}

/**************************
 * Couches OSM - OverPass *
 **************************/
/**
 * One layer per OSM service, all of them filled by a single Overpass request,
 * as the server only accepts one request at a time.
 * definitions: {label: {icon, selectors: [Overpass tag filters], tags}}
 * tags: the only OSM tags to download
 * options.labels: texts of the popups {drinkable, fee, free}
 * Returns {label: layer}
 */
function overPassLayers(definitions, options = {}) {
  const services = Object.entries(definitions).map(([label, definition]) => ({
    ...definition,
    label,
    layer: L.layerGroup([], {minZoom: overPassLayers.minZoom}),
    areas: [], // Already loaded
    ids: new Set(),
  }));
  let map = null,
    timer = null,
    busy = false,
    failures = 0;

  // Output statement of a service
  function output(service) {
    // Some tags have a "contact:" variant in OSM
    const values = service.tags.map((key) => ['website', 'phone'].includes(key) ?
      `${key}=t["${key}"]?t["${key}"]:t["contact:${key}"]` :
      `${key}=t["${key}"]`);

    // "convert" builds reduced elements. osm_type keeps the ids unique
    return `convert item ::id=id(),osm_type=type(),${values},::geom=center(geom());out geom;`;
  }

  // Waits for the end of the clicks and moves before asking the server
  function schedule(delay = 1000) {
    clearTimeout(timer);
    timer = setTimeout(update, delay);
  }

  function userAction() {
    failures = 0;
    schedule();
  }

  async function update() {
    if (busy || map.getZoom() < overPassLayers.minZoom)
      return; // The end of the current request will call us again

    const view = map.getBounds(),
      // Checked services which don't have this view yet
      wanted = services.filter((service) => map.hasLayer(service.layer) &&
        !service.areas.some((area) => area.contains(view)));

    if (!wanted.length)
      return;

    const area = view.pad(0.2), // A bit larger to allow small moves
      bbox = [area.getSouth(), area.getWest(), area.getNorth(), area.getEast()]
      .map((value) => value.toFixed(5)).join(),
      // One output by service, each one followed by a count which marks its end
      query = '[out:json][timeout:25];' + wanted.map((service) =>
        '(' + service.selectors.map((selector) => 'nwr' + selector + '(' + bbox + ');').join('') + ');' +
        output(service) + 'out count;').join('');

    busy = true;

    try {
      const response = await fetch(
        (options.overpassApi || 'https://overpass-api.de/api/') + 'interpreter?data=' + encodeURIComponent(query), {
          signal: AbortSignal.timeout(40000),
        });

      if (!response.ok)
        throw new Error('Overpass: HTTP ' + response.status);

      const data = await response.json();

      if (data.remark) // Server error or timeout: the result is incomplete
        throw new Error('Overpass: ' + data.remark);

      let rank = 0;

      for (const element of data.elements)
        if (element.type === 'count')
          rank++;
        else
          addMarker(wanted[rank], element);

      wanted.forEach((service) => service.areas.push(area));
      failures = 0;
      busy = false;
      schedule(); // The view or the selection may have changed meanwhile
    } catch (error) {
      console.warn(error);
      busy = false;

      // The server may be busy with another visitor: try again, but not endlessly
      if (++failures <= 3)
        schedule(5000);
    }
  }

  // Title (the name), then website, phone, details and elevation
  function popupContent(tags, title) {
    const popup = document.createElement('div');

    // A link must be in its own line: a CSS rule hides the direct child links
    function addLine(text, href) {
      const line = document.createElement('div');

      if (href) {
        const link = document.createElement('a');

        link.href = href;
        link.textContent = text;
        if (href.startsWith('http')) {
          link.target = '_blank';
          link.rel = 'noopener';
        }
        line.append(link);
      } else
        line.textContent = text;

      popup.append(line);
      return line;
    }

    // Several values are separated by ";" in OSM
    const values = (key) => (tags[key] || '').split(';').map((value) => value.trim()).filter(Boolean),
      labels = options.labels || {},
      elevation = parseFloat(tags.ele);

    Object.assign(addLine(tags.name || title).style, {
      fontWeight: 'bold',
      paddingRight: '20px', // Room for the close button of the popup
    });

    for (const url of values('website')) {
      // OSM data is free text: only build http(s) links
      const href = /^https?:\/\//iu.test(url) ? url : 'https://' + url;

      addLine(href.replace(/^https?:\/\/(www\.)?/iu, '').split('/')[0], href);
    }
    for (const phone of values('phone'))
      addLine(phone, 'tel:' + phone.replace(/[^+\d]/gu, ''));

    if (tags.drinking_water === 'yes')
      addLine(labels.drinkable);
    if (tags.fee === 'yes')
      addLine(labels.fee);
    if (tags.fee === 'no')
      addLine(labels.free);
    if (Number.isFinite(elevation))
      addLine(Math.round(elevation) + 'm');

    return popup;
  }

  function addMarker(service, element) {
    const id = element.tags.osm_type + element.id,
      [lon, lat] = element.geometry.coordinates;

    if (service.ids.has(id))
      return;
    service.ids.add(id);

    L.marker({lat, lon}, {
        icon: L.icon({
          iconUrl: options.iconApi + service.icon + '.svg',
          iconSize: [24, 24],
          iconAnchor: [12, 12],
        }),
      })
      .bindPopup(popupContent(element.tags, service.label))
      .addTo(service.layer);
    //TODO label on hover
  }

  for (const service of services)
    service.layer.on('add', () => {
      map = service.layer._map;
      map.off('moveend', userAction).on('moveend', userAction);
      userAction();
    });

  return Object.fromEntries(Object.keys(definitions).map((label, rank) => [label, services[rank].layer]));
}

overPassLayers.minZoom = 12;

/**********************
 * File upload button *
 **********************/
const ControlPolygonsUpload = L.Control.extend({
  options: {
    position: 'topleft',
    title: 'Import geometry file',
  },

  onAdd(map) {
    const buttonDiv = L.DomUtil.create('div', 'button-wrapper leaflet-control-upload'),
      validExtensions = '.geojson,.json,.gpx,.gml';

    buttonDiv.innerHTML = '<button title="' + this.options.title + validExtensions + '">' +
      '<span>📁</span>' +
      '<input type="file" accept="' + validExtensions + '" />' +
      '</button>';

    // Display the input
    buttonDiv.addEventListener('click', () => buttonDiv.classList.add('buttonSelected'));

    // A file has been selected
    buttonDiv.lastChild.addEventListener('change', (evt) => {
      const reader = new FileReader();

      reader.readAsText(evt.target.files[0]);
      reader.onload = () => {
        // We cannot use libraries because we want to convert lines into polygons
        const fileText = reader.result
          .replaceAll(/[\n\r\t]/gu, ' ') // Remove CR LF & tabs
          .replaceAll(/ +/gu, ' '), // Remove multiple spaces
          polygonsLatLngs = [];

        // Json, GeoJson
        for (const match of fileText.matchAll(/"coordinates":([^}]*)/gu)) {
          const coords = JSON.parse(match[1]);

          switch (typeof coords[0][0][0]) {
            case 'number': // Polygon or polyLine
              // Add this polygon to the list
              polygonsLatLngs.push(L.GeoJSON.coordsToLatLngs(coords, 1));
              break;

            case 'object': // MultiPolygon or MultipolyLine
              // Add each polygon to the list
              polygonsLatLngs.push(...L.GeoJSON.coordsToLatLngs(coords, 2));
              break;

              // Avoid points
          }
        }

        // XML, KML, GML
        for (const match of fileText.matchAll(/coordinates>([0-9,. ]+)/gu))
          if (match[1].trim()) // Avoid </gml:coordinates>
            polygonsLatLngs.push(L.GeoJSON.coordsToLatLngs(
              JSON.parse('[[' + match[1].trim().replaceAll(' ', '],[') + ']]'), 0
            ));

        // GPX
        // Will join the end of the line to make a polygon
        const vertices = [...fileText
          .matchAll(/trkpt[ lat="']+([0-9.]+)[ lon="']+([0-9.]+)/gu)
          .map((match) => [match[1], match[2]])
        ];
        if (vertices.length)
          polygonsLatLngs.push([vertices]);


        if (polygonsLatLngs.length) {
          const polygons = L.polygon(polygonsLatLngs).addTo(map);
          map.fitBounds(polygons.getBounds());
          map.pm.enableGlobalEditMode();
          //TODO BUG imported polygons cannot be deleted
        } else
          alert('Type de fichier non géré ou ne comportant pas de polygones ni de trace');

        buttonDiv.classList.remove('buttonSelected');
      };
    });

    return buttonDiv;
  }
});

/*********************************************************
 * Rotating marker to be used in L.Control.Gps           *
 * which indicates the direction in which we are looking *
 *********************************************************/
class MarkerCompass extends L.Marker {
  constructor(options) {
    // Fix icon
    const iconMarker = L.divIcon({
        iconSize: [16, 16],
        iconAnchor: [8, 8],
        className: '', // To clean default class
        html: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" height="16" width="16">\
          <circle cx="8" cy="8" r="6" fill="#ff0" stroke="#f00" stroke-width="2" />\
        </svg>',
      }),

      // Direction icon
      iconCompas = L.divIcon({
        ...options,
        iconSize: [16, 16],
        iconAnchor: [8, 8],
        className: '',
        html: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" height="16" width="16">\
          <circle cx="8" cy="8" r="6" fill="#ff0" stroke="#f00" stroke-width="2" />\
          <path d="M0,0 8,1 8,8 1,8" fill="#f00" />\
        </svg>',
      });

    super([0, 0], {
      icon: iconMarker,
    });

    // Rotate the marker following the orientation sensors
    window.addEventListener('deviceorientationabsolute', (evt) => {
      this.heading = evt.alpha || evt.webkitCompassHeading; // Android || iOS

      if (this._icon && this.heading) { // If gps enabled
        // Add the direction to the icon if it is not already done.
        this.setIcon(iconCompas);
        this._icon.style.transformOrigin = 'center';
        this._rotateIcon();
      }
    });
  }

  // Prevents zoom from affecting the marker's direction.
  _setPos(pos) {
    super._setPos(pos);

    if (this.heading)
      this._rotateIcon();
  }

  // Add or replace the icon rotation style
  _rotateIcon() {
    this._icon.style.transform =
      this._icon.style.transform.replaceAll(/rotateZ\([^)]+\)/gu, '') +
      ' rotateZ(' + (45 - parseInt(this.heading, 10)) + 'deg)';
  }
}

/*****************************
 * Saving the map position   *
 * Lon, lat, zoom, baselayer *
 *****************************/
let positionStorageArray = []; // For use during the page lifetime.

function positionStorageControl(map) {
  //TODO pourquoi doit elle être placée avant map.setView ?
  ['baselayerchange', 'zoom', 'moveend'].forEach((eventName) =>
    map.on(eventName, () => {
      const baselayerSelector = document.querySelectorAll('.leaflet-control-layers-base input'),
        pos = map.getCenter();
      let baseLayerName = null;

      for (const lsInputEl of baselayerSelector)
        if (lsInputEl.checked || !baseLayerName)
          baseLayerName = lsInputEl.parentElement.lastChild.innerText.trim();

      // Store the values to resume from the last position at the start of the next session (page, tab)
      positionStorageArray = [
        map.getZoom().toFixed(0),
        pos.lat.toFixed(5),
        pos.lng.toFixed(5),
        encodeURI(baseLayerName),
      ];
      sessionStorage.position = positionStorageArray.join('/'); // Store for the session
      localStorage.position = sessionStorage.position; // Store for next sessions

      // Store the values to restart from this position at the next map change
      positionStorageArray[0] = Math.max(5, Math.min(10, map.getZoom())).toFixed(0); // In zoom limits
      localStorage.position = positionStorageArray.join('/');

      // Hides labels for large scales
      map.getContainer().classList[map.getZoom() < 8 ? 'add' : 'remove']('hide-tooltips');
    }));
}

/**********************************
 * IGN LAYERS                     *
 * Replace the 663 KB IGN library *
 **********************************/
class IGNTileLayer extends L.tileLayer {
  constructor(url, ignQueries, options) {
    const queries = {
      request: 'GetTile',
      service: 'WMTS',
      version: '1.0.0',
      tilematrixset: 'PM',
      style: 'normal',
      format: 'image/jpeg',
      tilematrix: '{z}',
      tilerow: '{y}',
      tilecol: '{x}',
      ...ignQueries,
    };

    super(url + Object.entries(queries).map(e => e.join('=')).join('&'), {
      bounds: [
        [-75, -180],
        [81, 180],
      ],
      attribution: '<a href="https://www.geoportail.gouv.fr/">IGN Geoportail</a>',

      ...options,
    });
  }
}

/************************************************
 * Control.Layers with diplayed overlays saving *
 ************************************************/
const ControlLayersPermanent = L.Control.Layers.extend({
  initialize: function(baseLayers = {}, overlays = {}, options = {}) {
    L.Control.Layers.prototype.initialize.call(this, baseLayers, overlays, options);

    this._overlays = overlays;
  },

  addTo: function(map) {
    L.Control.Layers.prototype.addTo.call(this, map);

    this.savedcategories = {}; // Prepare the list of the categories to be saved

    for (const [name, layer] of Object.entries(this._overlays))
      if (layer.options.storage) {
        // Display the saved layers at the map init
        if ((this.options.selection || sessionStorage)[layer.options.storage[0]]?.split(',')
          .includes(layer.options.storage[1].toString()))
          layer.addTo(map);

        this.savedcategories[layer.options.storage[0]] = [];
      }

    // Save overlays state
    ['overlayadd', 'overlayremove'] // Map init & overlays changes
    .forEach((eventName) => map.on(eventName, () => {
      const res = this.savedcategories;

      for (const [name, layer] of Object.entries(this._overlays))
        if (layer.options.storage)
          res[layer.options.storage[0]] = []; // Init the category

      map.eachLayer((layer) => { // Each displayed overlay
        if (layer.options.storage && // That must be saved
          res[layer.options.storage[0]])
          res[layer.options.storage[0]].push(layer.options.storage[1]); // Add the id to the category
      });

      // Save the displayed categories
      for (const [name, layerIds] of Object.entries(res))
        sessionStorage[name] = localStorage[name] = layerIds.join(',');
    }));
  },
});
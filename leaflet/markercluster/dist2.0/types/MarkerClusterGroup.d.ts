import * as L from 'leaflet';
import { DistanceGrid } from './DistanceGrid.js';
import { MarkerCluster } from './MarkerCluster.js';
import './MarkerPatches.js';
import type { CRS, DivIcon, FeatureGroupEventMap, Icon, InteractiveLayerOptions, LatLng, LatLngBounds, Layer, LayerGroup, LeafletEvent, LeafletMap, LeafletPointerEvent, Marker, Point, Polygon, Polyline, PolylineOptions, PopupEvent } from 'leaflet';
import type { ClusterChild } from './MarkerCluster.js';
export type MarkerClusterGroupProps<M extends Layer = Marker> = {
    /**
     * The maximum distance in pixels from a cluster's
     * center to its markers, or a function that returns it for a zoom. Smaller makes more, smaller clusters.
     */
    maxClusterRadius: number | ((zoom: number) => number);
    /**
     * Creates the icon of a cluster. The
     * default shows the marker count, styled by `MarkerCluster.Default.css`.
     */
    iconCreateFunction: (cluster: MarkerCluster<M>) => Icon | DivIcon;
    /**
     * The accessible name of a cluster's icon,
     * read out by screen readers, e.g. to translate it; "N markers" by default.
     */
    clusterLabel: (cluster: MarkerCluster<M>) => string;
    /**
     * The map pane for clusters; the marker pane if not set.
     */
    clusterPane: string;
    /**
     * Spiderfy a cluster when clicked at any zoom.
     */
    spiderfyOnEveryZoom: boolean;
    /**
     * Spiderfy a cluster when clicked at the bottom zoom, where it can't split.
     */
    spiderfyOnMaxZoom: boolean;
    /**
     * Show the bounds of a cluster's markers on hover.
     */
    showCoverageOnHover: boolean;
    /**
     * Zoom to a cluster's bounds when it's clicked.
     */
    zoomToBoundsOnClick: boolean;
    /**
     * Give single markers the cluster icon too, as clusters of 1.
     */
    singleMarkerMode: boolean;
    /**
     * Don't cluster markers at this zoom and above.
     */
    disableClusteringAtZoom: number | null;
    /**
     * Remove clusters and markers far from the view from the map, for
     * performance.
     */
    removeOutsideVisibleBounds: boolean;
    /**
     * Animate clusters splitting and merging on zoom, and spiderfying.
     */
    animate: boolean;
    /**
     * How long those animations take, in milliseconds.
     */
    animationDuration: number;
    /**
     * Animate markers added with `addLayer` into their clusters, once the group
     * is on the map. Slow for many markers; `addLayers` never animates.
     */
    animateAddingMarkers: boolean;
    /**
     * Places spiderfied
     * markers: gets their count and the cluster's position in layer pixels, returns their positions.
     */
    spiderfyShapePositions: ((count: number, centerPoint: Point) => Point[]) | null;
    /**
     * Scales the distance of spiderfied markers from the center, e.g. for
     * big icons.
     */
    spiderfyDistanceMultiplier: number;
    /**
     * Style of spider legs.
     */
    spiderLegPolylineOptions: PolylineOptions;
    /**
     * Opacity of a cluster while it's spiderfied.
     */
    spiderfiedClusterOpacity: number;
    /**
     * Split `addLayers` into chunks with breaks in between, so that the page doesn't
     * freeze.
     */
    chunkedLoading: boolean;
    /**
     * Milliseconds of processing per chunk.
     */
    chunkInterval: number;
    /**
     * Milliseconds between chunks.
     */
    chunkDelay: number;
    /**
     * Called after each
     * chunk with the number of markers processed and total, and the milliseconds since the start, e.g. for a
     * progress bar.
     */
    chunkProgress: ((processed: number, total: number, elapsed: number) => void) | null;
    /**
     * Style of the
     * coverage polygon shown on hover, or a function that returns it for a cluster.
     */
    polygonOptions: PolylineOptions | ((cluster: MarkerCluster<M>) => PolylineOptions);
};
export type MarkerClusterGroupOptions<M extends Layer = Marker> = InteractiveLayerOptions & Partial<MarkerClusterGroupProps<M>>;
export type ClusterPointerEvent<M extends Layer = Marker> = LeafletPointerEvent & {
    layer: MarkerCluster<M>;
};
export type SpiderfyEvent<M extends Layer = Marker> = LeafletEvent & {
    cluster: MarkerCluster<M>;
    markers: M[];
};
export type MarkerClusterGroupEvents<M extends Layer = Marker> = {
    /**
     * Fired when a cluster is clicked, or activated with the keyboard.
     */
    clusterclick: ClusterPointerEvent<M>;
    clusterdblclick: ClusterPointerEvent<M>;
    clustercontextmenu: ClusterPointerEvent<M>;
    /**
     * Fired when the pointer enters a cluster.
     */
    clustermouseover: ClusterPointerEvent<M>;
    /**
     * Fired when the pointer leaves a cluster.
     */
    clustermouseout: ClusterPointerEvent<M>;
    /**
     * Fired when a cluster has spread out its markers.
     */
    spiderfied: SpiderfyEvent<M>;
    /**
     * Fired when a cluster has brought its markers back in.
     */
    unspiderfied: SpiderfyEvent<M>;
    /**
     * Fired when clusters have finished splitting or merging after a zoom.
     */
    animationend: LeafletEvent;
};
export type MarkerClusterGroupEventMap<M extends Layer = Marker> = FeatureGroupEventMap & MarkerClusterGroupEvents<M>;
/**
 * A `FeatureGroup` that clusters the markers in it. Layers that aren't points, like polylines, are kept as they are.
 * @template {Layer} [M=Marker] The layers in the group.
 * @extends {L.FeatureGroup<M, MarkerClusterGroupOptions<M> & MarkerClusterGroupProps<M>, MarkerClusterGroupEventMap<M>>}
 */
export declare class MarkerClusterGroup<M extends Layer = Marker> extends L.FeatureGroup<M, MarkerClusterGroupOptions<M> & MarkerClusterGroupProps<M>, MarkerClusterGroupEventMap<M>> {
    /** @type {L.FeatureGroup} */
    _featureGroup: L.FeatureGroup;
    /** @type {L.FeatureGroup<M>} */
    _nonPointGroup: L.FeatureGroup<M>;
    /** @type {number} */
    _inZoomAnimation: number;
    /** @type {boolean} */
    _ignoreMove: boolean;
    /** Markers not in the clusters: added while we aren't on the map, or being dragged. @type {Set<ClusterChild<M>>} */
    _needsClustering: Set<ClusterChild<M>>;
    /** @type {Array<() => void>} */
    _queue: Array<() => void>;
    /** @type {number | null} */
    _queueTimeout: number | null;
    /** The cluster currently spiderfied, if any. @type {MarkerCluster<M> | null} */
    _spiderfied: MarkerCluster<M> | null;
    /**
     * Spiderfied markers with their legs and real latlngs, until they're back in the cluster (the latlng is restored
     * as soon as the unspiderfy animation starts, the leg is removed when it ends).
     * @type {Map<ClusterChild<M>, {leg: Polyline, latlng: LatLng | null}>}
     */
    _spiders: Map<ClusterChild<M>, {
        leg: Polyline;
        latlng: LatLng | null;
    }>;
    /** @type {Polygon | null} */
    _shownPolygon: Polygon | null;
    /**
     * Markers being dragged, which wait in _needsClustering and are shown as they are until dragend. Markers get
     * a listener for move only, since each costs ~100 bytes per marker: drags are told apart by the pointer or
     * key event of their moves, and dragend is listened to only during one.
     * @type {Set<ClusterChild<M>>}
     */
    _dragging: Set<ClusterChild<M>>;
    /** The marker being reclustered after a move, which stays on the map meanwhile. @type {ClusterChild<M> | null} */
    _moving: ClusterChild<M> | null;
    /** Markers and clusters panned out of view but kept on the map for their open popup. @type {Set<ClusterChild<M> | MarkerCluster<M>>} */
    _keptForPopup: Set<ClusterChild<M> | MarkerCluster<M>>;
    /** Bumped by clearLayers, which stops the chunked addLayers calls started before it. @type {number} */
    _generation: number;
    /** The cluster class to create, animated or not. @type {typeof MarkerCluster<M>} */
    _markerCluster: typeof MarkerCluster<M>;
    /** @type {number | undefined} */
    _maxLat: number | undefined;
    /** @type {number} */
    _zoom: number;
    /** The bounds of the currently shown area, from _getExpandedVisibleBounds. @type {LatLngBounds} */
    _currentShownBounds: LatLngBounds;
    /** The lowest zoom with clusters. @type {number} */
    _minZoom: number;
    /** The highest zoom with clusters. @type {number} */
    _maxZoom: number;
    /** @type {typeof CRS} */
    _crs: typeof CRS;
    /** @type {{[zoom: number]: DistanceGrid<MarkerCluster<M>>}} */
    _gridClusters: {
        [zoom: number]: DistanceGrid<MarkerCluster<M>>;
    };
    /** @type {{[zoom: number]: DistanceGrid<ClusterChild<M>>}} */
    _gridUnclustered: {
        [zoom: number]: DistanceGrid<ClusterChild<M>>;
    };
    /**
     * The points of the markers in the distance grids, projected once at _maxZoom, where every grid works
     * with its radius scaled to match. Clusters keep theirs in _gridPoint.
     * @type {Map<ClusterChild<M>, Point>}
     */
    _points: Map<ClusterChild<M>, Point>;
    /** @type {MarkerCluster<M>} */
    _topClusterLevel: MarkerCluster<M>;
    static initHooks: boolean;
    /** @param {MarkerClusterGroupOptions<M>} [options] */
    constructor(options?: MarkerClusterGroupOptions<M>);
    /** @param {MarkerClusterGroupOptions<M>} [options] */
    _initGroup(options?: MarkerClusterGroupOptions<M>): void;
    /**
     * Adds a marker, or a layer group's layers, to be clustered. Layers that aren't points are added as they are.
     * @param {M | LayerGroup<M>} layerOrGroup
     * @returns {this}
     */
    addLayer(layerOrGroup: M | LayerGroup<M>): this;
    /**
     * Removes a marker, or a layer group's layers.
     * @param {M | LayerGroup<M> | number} layerOrGroup A layer, a layer group, or a layer's id.
     * @returns {this}
     */
    removeLayer(layerOrGroup: M | LayerGroup<M> | number): this;
    /**
     * Adds markers and layer groups in bulk, much faster than one by one. With `chunkedLoading`, the rest of them
     * are added in chunks after this returns.
     * @param {Array<M | LayerGroup<M>> | M | LayerGroup<M>} layersArray
     * @param {boolean} [skipLayerAddEvent] Don't fire `layeradd` for each layer.
     * @returns {this}
     */
    addLayers(layersArray: Array<M | LayerGroup<M>> | M | LayerGroup<M>, skipLayerAddEvent?: boolean): this;
    /**
     * Removes markers and layer groups in bulk, much faster than one by one.
     * @param {Array<M | LayerGroup<M>> | M | LayerGroup<M>} layersArray
     * @returns {this}
     */
    removeLayers(layersArray: Array<M | LayerGroup<M>> | M | LayerGroup<M>): this;
    /** Removes all layers from the group. */
    clearLayers(): this;
    /** The bounds of all layers in the group. */
    getBounds(): LatLngBounds;
    /**
     * Calls `method` on each layer in the group, including the markers in clusters.
     * @param {(layer: M) => void} method
     * @param {unknown} [context]
     */
    eachLayer(method: (layer: M) => void, context?: unknown): this;
    /**
     * All layers in the group, including the markers in clusters.
     * @returns {M[]}
     */
    getLayers(): M[];
    /**
     * The layer with the given id (see `L.Util.stamp`). Goes through all layers, so it's slow for many.
     * @param {number} id
     * @returns {M | undefined}
     */
    getLayer(id: number): M | undefined;
    /**
     * Whether the layer is in the group, either in a cluster or not. For a layer group, whether all its layers are.
     * @param {M | LayerGroup<M> | number} layer A layer, a layer group, or a layer's id.
     * @returns {boolean}
     */
    hasLayer(layer: M | LayerGroup<M> | number): boolean;
    /**
     * Zooms in to show the marker, spiderfying its cluster if needed, then calls the callback. Does nothing if the group
     * isn't on the map or doesn't have the marker, and stops without calling the callback if either changes on the way.
     * @param {M} marker
     * @param {() => void} [callback]
     */
    zoomToShowLayer(marker: M, callback?: () => void): void;
    /** @param {LeafletMap} map */
    onAdd(map: LeafletMap): void;
    /** @param {LeafletMap} map */
    onRemove(map: LeafletMap): void;
    /**
     * The marker if it's shown on the map, or the cluster it's shown in, or null if neither is (e.g. out of view).
     * @param {M} marker
     * @returns {M | MarkerCluster<M> | null}
     */
    getVisibleParent(marker: M): M | MarkerCluster<M> | null;
    /**
     * The cluster a marker or cluster is directly in, whether shown or not, so calling it again walks up to the
     * lowest zoom. Null if there's none: the marker never clusters, isn't in the group, or waits to be clustered.
     * @param {M | MarkerCluster<M>} layer
     * @returns {MarkerCluster<M> | null}
     */
    getParent(layer: M | MarkerCluster<M>): MarkerCluster<M> | null;
    /**
     * Takes the markers and clusters collected by a bulk function out of the top level at once, since there can be
     * many of them (with a high map minZoom, every marker that never clusters is there, and every cluster at minZoom).
     * @param {Set<ClusterChild<M> | MarkerCluster<M>>} removed
     */
    _removeFromTop(removed: Set<ClusterChild<M> | MarkerCluster<M>>): void;
    /**
     * Removes the object from the array, returning true if it was there.
     * @template T
     * @param {T[]} anArray
     * @param {T} obj
     */
    _arraySplice<T>(anArray: T[], obj: T): boolean;
    /**
     * Removes a marker from all _gridUnclustered zoom levels, starting at the supplied zoom.
     * @param {ClusterChild<M>} marker
     * @param {number} z Bottom start zoom level (included).
     */
    _removeFromGridUnclustered(marker: ClusterChild<M>, z: number): void;
    /** @param {ClusterChild<M>} layer */
    _unbindChild(layer: ClusterChild<M>): void;
    /** @param {LeafletEvent & {originalEvent?: Event}} e */
    _childMarkerMoved(e: LeafletEvent & {
        originalEvent?: Event;
    }): void;
    /**
     * The group keeps the projected point each marker was clustered at, so the old latlng isn't needed.
     * @param {ClusterChild<M>} layer
     */
    _moveChild(layer: ClusterChild<M>): void;
    /**
     * Takes the marker out of its clusters until dragend, so that it stays shown where it's dragged: zooming would
     * otherwise cluster it, and unspiderfying would put it back at its real latlng.
     * @param {ClusterChild<M>} marker
     */
    _startDrag(marker: ClusterChild<M>): void;
    /** @param {LeafletEvent} e */
    _childMarkerDragEnd(e: LeafletEvent): void;
    /**
     * Removes a marker from everything. Works off the map too.
     * @param {ClusterChild<M>} marker
     * @param {boolean} removeFromDistanceGrid
     * @param {Set<ClusterChild<M> | MarkerCluster<M>>} [removedFromTop] Given by bulk functions, which update the map
     *   themselves and filter the markers and clusters collected in it out of the top level at once.
     * @param {MarkerCluster<M>} [cluster] The marker's cluster, if the caller has it already.
     */
    _removeLayer(marker: ClusterChild<M>, removeFromDistanceGrid: boolean, removedFromTop?: Set<ClusterChild<M> | MarkerCluster<M>>, cluster?: MarkerCluster<M>): void;
    /**
     * Events from clusters are fired as clusterclick, clustermouseover, etc.
     * @param {string} type
     * @param {{[key: string]: any}} [data]
     * @param {boolean} [propagate]
     */
    fire(type: string, data?: {
        [key: string]: any;
    }, propagate?: boolean): this;
    /**
     * @param {string} type
     * @param {...any} args
     * @returns {boolean}
     */
    listens(type: string, ...args: any[]): boolean;
    /**
     * The default iconCreateFunction.
     * @param {MarkerCluster<M>} cluster
     */
    _defaultIconCreateFunction(cluster: MarkerCluster<M>): DivIcon<L.DivIconOptions>;
    _bindEvents(): void;
    /** @param {LeafletEvent & {[key: string]: any}} e clusterclick, or clusterkeypress on 1.x */
    _zoomOrSpiderfy(e: LeafletEvent & {
        [key: string]: any;
    }): void;
    /**
     * Whether all the cluster's markers stay in one cluster down to the bottom zoom.
     * @param {MarkerCluster<M>} cluster
     */
    _neverSplits(cluster: MarkerCluster<M>): boolean;
    /** @param {MarkerCluster<M>} cluster */
    _spiderfiesOnClick(cluster: MarkerCluster<M>): boolean;
    /** @param {{layer: MarkerCluster<M>}} e clustermouseover, or the cluster's icon getting focus */
    _showCoverage(e: {
        layer: MarkerCluster<M>;
    }): void;
    _hideCoverage(): void;
    _unbindEvents(): void;
    _stopAnimations(): void;
    _zoomEnd(): void;
    _moveEnd(): void;
    /** @param {number} zoom */
    _updateShownLayers(zoom: number): void;
    /**
     * Whether a layer has an open popup, its own or the group's, and so stays on the map out of view; removing it
     * would close the popup. Called during autopan too, which runs before popupopen fires.
     * @param {ClusterChild<M> | MarkerCluster<M>} layer
     */
    _keepForPopup(layer: ClusterChild<M> | MarkerCluster<M>): boolean;
    /** @param {PopupEvent} e */
    _popupClose(e: PopupEvent): void;
    /**
     * Removes a layer kept for its popup if it's still out of view, where the recursive removals don't reach it.
     * @param {ClusterChild<M> | MarkerCluster<M>} layer
     */
    _removeKeptForPopup(layer: ClusterChild<M> | MarkerCluster<M>): void;
    /** The lowest and highest zoom with clusters for the map's zoom range. */
    _zoomRange(): number[];
    _zoomRangeChanged(): boolean;
    _zoomLevelsChange(): void;
    _generateInitialClusters(): void;
    /**
     * @param {ClusterChild<M>} layer
     * @param {Set<ClusterChild<M> | MarkerCluster<M>>} [removedFromTop] Given by bulk functions, see _removeLayer.
     * @returns {MarkerCluster<M>} The cluster the layer went into.
     */
    _addLayer(layer: ClusterChild<M>, removedFromTop?: Set<ClusterChild<M> | MarkerCluster<M>>): MarkerCluster<M>;
    /**
     * Refreshes the icon of all "dirty" visible clusters.
     * Non-visible "dirty" clusters will be updated when they are added to the map.
     */
    _refreshClustersIcons(): void;
    /**
     * Enqueue code to fire after the marker expand/contract has happened.
     * @param {() => void} fn
     */
    _enqueue(fn: () => void): void;
    _processQueue(): void;
    _mergeSplitClusters(): void;
    _getExpandedVisibleBounds(): LatLngBounds;
    /**
     * Expands the latitude to Infinity (or -Infinity) if the input bounds reach the map projection maximum defined latitude
     * (in the case of Web/Spherical Mercator, it is 85.0511287798 / see https://en.wikipedia.org/wiki/Web_Mercator#Formulas).
     * Otherwise, the removeOutsideVisibleBounds option will remove markers beyond that limit, whereas the same markers without
     * this option (or outside MCG) will have their position floored (ceiled) by the projection and rendered at that limit,
     * making the user think that MCG "eats" them and never displays them again.
     * @param {LatLngBounds} bounds
     * @returns {LatLngBounds}
     */
    _checkBoundsMaxLat(bounds: LatLngBounds): LatLngBounds;
    /**
     * Shared animation code.
     * @param {ClusterChild<M>} layer
     * @param {ClusterChild<M> | MarkerCluster<M>} newCluster The layer, or the cluster it's shown in.
     */
    _animationAddLayerNonAnimated(layer: ClusterChild<M>, newCluster: ClusterChild<M> | MarkerCluster<M>): void;
    /**
     * Implements the singleMarkerMode option.
     * @param {ClusterChild<M>} layer Marker to re-style using the Clusters iconCreateFunction.
     * @returns {Icon} The newly created icon.
     */
    _overrideMarkerIcon(layer: ClusterChild<M>): Icon;
    /**
     * Updates the icons of the clusters of the given markers, e.g. after changing data that `iconCreateFunction`
     * uses. In `singleMarkerMode`, also updates the icons of the markers.
     * @param {MarkerClusterGroup<M> | LayerGroup<M> | MarkerCluster<M> | M | M[] | {[id: string]: M}} [layers] The
     *   markers, or a group or cluster of them; all markers in this group if not given.
     * @returns {this}
     */
    refreshClusters(layers?: MarkerClusterGroup<M> | LayerGroup<M> | MarkerCluster<M> | M | M[] | {
        [id: string]: M;
    }): this;
    /**
     * Simply flags all parent clusters of the given markers as having a "dirty" icon.
     * @param {ClusterChild<M>[] | {[id: string]: ClusterChild<M>}} layers
     */
    _flagParentsIconsNeedUpdate(layers: ClusterChild<M>[] | {
        [id: string]: ClusterChild<M>;
    }): void;
    /**
     * Re-draws the icon of the supplied markers.
     * To be used in singleMarkerMode only.
     * @param {ClusterChild<M>[] | {[id: string]: ClusterChild<M>}} layers
     */
    _refreshSingleMarkerModeMarkers(layers: ClusterChild<M>[] | {
        [id: string]: ClusterChild<M>;
    }): void;
    /** Unspiderfies the spiderfied cluster, if any. */
    unspiderfy(): void;
    _spiderfierOnAdd(): void;
    _spiderfierOnRemove(): void;
    /**
     * Escape closes the spiderfied markers like it closes a popup, after Leaflet's own handler, so that it closes an
     * open popup first; and like there, not from a control, e.g. a geocoder input.
     * @param {KeyboardEvent} e
     */
    _onKeyDown(e: KeyboardEvent): void;
    _unspiderfyZoomStart(): void;
    _unspiderfyZoomOff(): void;
    _unspiderfyZoomAnim(): void;
    _unspiderfyZoom(): void;
    /** @param {boolean} [withZoom] */
    _unspiderfy(withZoom?: boolean): void;
    _noanimationUnspiderfy(): void;
    /**
     * Unspiderfies if the cluster that a marker was added to is the spiderfied one or inside it.
     * @param {MarkerCluster<M> | undefined} cluster
     */
    _unspiderfyIfIn(cluster: MarkerCluster<M> | undefined): void;
    /**
     * Takes the layer out of the spider if it's in one, unspiderfying the rest of its cluster.
     * @param {ClusterChild<M>} layer
     */
    _unspiderfyLayer(layer: ClusterChild<M>): void;
    /**
     * @param {MarkerCluster<M>} cluster
     * @param {number} previousZoomLevel
     * @param {number} newZoomLevel
     */
    _animationZoomOutSingle(cluster: MarkerCluster<M>, previousZoomLevel: number, newZoomLevel: number): void;
    _animationStart(): void;
    /**
     * @param {number} previousZoomLevel
     * @param {number} newZoomLevel
     */
    _animationZoomIn(previousZoomLevel: number, newZoomLevel: number): void;
    /**
     * @param {number} previousZoomLevel
     * @param {number} newZoomLevel
     */
    _animationZoomOut(previousZoomLevel: number, newZoomLevel: number): void;
    /**
     * @param {ClusterChild<M>} layer
     * @param {ClusterChild<M> | MarkerCluster<M>} newCluster The layer, or the cluster it's shown in.
     */
    _animationAddLayer(layer: ClusterChild<M>, newCluster: ClusterChild<M> | MarkerCluster<M>): void;
    _animationEnd(): void;
}

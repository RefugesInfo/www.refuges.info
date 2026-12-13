<?php include(fichier_vue('_volet_carte.js')); ?>

const polygoneAAfficher = <?=json_encode($vue->polygone ?? null)?>;

carte_avec_volet('carte-accueil', {
  polygone: polygoneAAfficher,
  placer_vue: (map) => {
    /* Lien permanent : l'adresse de la page suit la carte (#map=zoom/longitude/latitude) */
    function position_de_l_adresse() {
      const trouve = location.hash.match(/map=([0-9.]+)\/(-?[0-9.]+)\/(-?[0-9.]+)/u);

      return trouve && {zoom: Number(trouve[1]), centre: [Number(trouve[3]), Number(trouve[2])]};
    }

    map.on('moveend', () => {
      const centre = map.getCenter().wrap();

      // replaceState : chaque déplacement n'ajoute pas une page à l'historique du navigateur
      history.replaceState(history.state, '', location.pathname + location.search +
        '#map=' + Math.round(map.getZoom()) + '/' + centre.lng.toFixed(5) + '/' + centre.lat.toFixed(5));
    });
    // Un lien collé dans le même onglet ne recharge pas la page
    window.addEventListener('hashchange', () => {
      const position = position_de_l_adresse();

      if (position)
        map.setView(position.centre, position.zoom);
    });

    const position_initiale = position_de_l_adresse();

    if (polygoneAAfficher) {
      // Dessine le contour du polygone et centre la carte dessus
      const polygonLayer = JSON.parse(polygoneAAfficher.geometrie_geojson),
        massifLayer = L.polygon(
          L.GeoJSON.coordsToLatLngs(polygonLayer.coordinates, 2), {
            fill: false,
          });

      massifLayer.addTo(map);
      if (position_initiale)
        map.setView(position_initiale.centre, position_initiale.zoom);
      else
        map.fitBounds(massifLayer.getBounds());
    } else if (position_initiale)
      map.setView(position_initiale.centre, position_initiale.zoom);
    else
      // Sans position dans l'adresse, vue large de l'Europe (un cran de moins sur petit écran)
      map.setView([48, 8], window.innerWidth < 800 ? 4 : 5);
  },
});

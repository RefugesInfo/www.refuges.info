<?php if (!empty($vue->carte)) {
  include(fichier_vue('_volet_carte.js')); ?>

const position_fiche = [<?=(float)$vue->point->latitude?>, <?=(float)$vue->point->longitude?>];

carte_avec_volet('carte-point', {
  volet_toujours_rabattu: true,
  fiche: {id: <?=(int)$vue->point->id_point?>, position: position_fiche},
  placer_vue: (map) => {
    // Le point consulté : son icône et son nom, entourés d'un cadre
    L.marker(position_fiche, {
      icon: L.icon({
        iconUrl: <?=json_encode($config_wri['url_chemin_icones'].$vue->icone_point.'.svg')?>,
        iconSize: [24, 24],
        iconAnchor: [12, 12],
      }),
      interactive: false,
      zIndexOffset: 1000,
    }).bindTooltip(<?=json_encode($vue->nom_debut_majuscule)?>, {permanent: true, direction: 'center'}).addTo(map);

    L.marker(position_fiche, {
      icon: L.icon({
        iconUrl: '/images/cadre.svg',
        iconSize: [32, 44],
        iconAnchor: [16, 22],
      }),
      interactive: false,
    }).addTo(map);

    map.setView(position_fiche, 15);
  },
});
<?php } ?>

<?php
/*******************************************************************************
Ecran d'accueil

Contient le code PHP de la page
Le code html est dans /vues/*.html
Le code javascript est dans /vues/*.js
Les variables sont passées dans l'objet $vue->...
*******************************************************************************/

require_once ("point.php");
require_once ("wiki.php");
require_once ("polygone.php");
require_once ("meta_donnee.php");
require_once ("leaflet_libs.php");
add_lib('overpass/dist/OverPassLayer.bundle.js', 'chemin_leaflet');
add_lib('overpass/dist/OverPassLayer.css', 'chemin_leaflet');
add_lib('index.css');

// Tables servant à la construction du sélecteur de couches
$types_points = [];
foreach (types_point_affichables() as $pt) {
  $types_points[] = [
    'id' => $pt->id_point_type,
    'hebergement' => in_array($pt->id_point_type, $config_wri['tout_type_refuge']),
    'nom_traduit' => _($pt->nom_type),
    'icone' => $config_wri['correspondance_type_icone'][replace_url($pt->nom_type)] ?? 'a63',
  ];
}

$types_polygones = [[
  'id' => 1,
  'nom_traduit' => _('massifs'),
], [
  'id' => 11,
  'nom_traduit' => _('régions'),
]];

$vue->titre = _('Carte et informations sur les refuges, cabanes et abris de montagne');
$vue->type="index";

// Cas de la visualisation d'un polygone (/nav)
if ($controlleur->url_decoupee[0] == 'nav' && !empty($controlleur->url_decoupee[1])) {
  $id_polygone = $controlleur->url_decoupee[1]; // Id du polygone contenant
  $params = new stdClass();
  $params->ids_polygones = $id_polygone;
  $params->avec_geometrie = 'geojson';
  $params->intersection = NULL;
  $polygones_bruts=infos_polygones($params);
  if(count($polygones_bruts))
    $vue->polygone = $polygones_bruts[0];
}

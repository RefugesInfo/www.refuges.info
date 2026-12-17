<?php
// Cartes avec volet de filtres (vues/_volet_carte.*) : bibliothèques, styles et liste des types de points

require_once ("meta_donnee.php");
require_once ("leaflet_libs.php");
add_lib('_volet_carte.css');
add_lib('_double_curseur.css');

// Tables servant à la construction du sélecteur de couches
$vue->types_points = [];
foreach (infos_base()->types_point as $pt) {
  $vue->types_points[] = [
    'id' => $pt->id_point_type,
    'hebergement' => in_array($pt->id_point_type, $config_wri['tout_type_refuge']),
    'nom_traduit' => _($pt->nom_type),
    'icone' => $config_wri['correspondance_type_icone'][replace_url($pt->nom_type)] ?? 'a63',
  ];
}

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
require_once ("volet_carte.php");
add_lib('index.css');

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

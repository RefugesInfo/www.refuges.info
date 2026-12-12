<?php
// Editeur de massifs
/* TODO BUG
Ne réaffiche pas le nouveau polygone quand on clique « Enregistrer et rester »
La modif est enregistrée mais l'extraction du polygone à afficher
à lieu avant le traitement des données post contenant le nouveau polygone.
*/

if (!est_moderateur()) {
  $vue->type="page_simple";
  $vue->titre=_("Permissions insuffisantes");
  $vue->contenu=_("Désolé, mais pour cette opération vous devez être modérateur et être connecté au forum :");
  return "";
}

require_once ("polygone.php");
require_once ("leaflet_libs.php");
add_lib('geoman/leaflet-geoman.js', 'chemin_leaflet');
add_lib('geoman/leaflet-geoman.css', 'chemin_leaflet');

// Récupération des informations du polygone à éditer
if(!empty($controlleur->url_decoupee[1])) {
  $params = new stdClass();
  $params->ids_polygones = $controlleur->url_decoupee[1];
  $params->avec_geometrie = 'geojson';
  $polygones_bruts = infos_polygones($params);

  if(count($polygones_bruts)) {
    $vue->polygone = $polygones_bruts[0];
    $vue->titre = implode(' ', [
      _('Modifier'),
      _($vue->polygone->art_def_poly),
      _($vue->polygone->type_polygone),
      _($vue->polygone->article_partitif),
      $vue->polygone->nom_polygone,
    ]);
  }
}

// Récupère les soumissions du formulaire de modification de paramètres de massifs
if (est_moderateur() and !empty($_POST))
  edit_info_polygone();

$vue->liste_type_polygone = liste_type_polygone();

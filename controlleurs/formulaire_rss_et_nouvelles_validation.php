<?php
/**********************************************************************************************
Préparer un lien d'exportation direct de nos données vers plein de formats pour êtreré-utiliser.
Le traitement proprement dit est dans exportations.php
**********************************************************************************************/

require_once ("wiki.php");
require_once ("bdd.php");
require_once ("meta_donnee.php");

$vue->titre=_("flux RSS ou de la page des nouvelles du site Refuges.info");
$vue->lien_licence = lien_wiki("licence");

// Pour que ça marche, il faut au moins 1 type de nouvelles et 1 type de point de cochés. Aucun polygone choisi : pas de restriction géographique
if (!empty($_REQUEST['types_de_nouvelles']) and !empty($_REQUEST['id_point_type']))
{
  // Tous les types de points cochés : pas de restriction, on ne l'écrit pas dans le lien (et un futur type sera inclus)
  $ids_types_point = array_map('intval', (array) $_REQUEST['id_point_type']);
  $tous_les_ids_types_point = array_column(infos_base()->types_point, 'id_point_type');
  $parametre_types_points = array_diff($tous_les_ids_types_point, $ids_types_point) ? "&amp;types_points=".implode(',', $ids_types_point) : "";
  $types_de_nouvelles = implode(',',$_REQUEST['types_de_nouvelles']);
  $liste_id_massif = implode(',',$_REQUEST['id_massif'] ?? []);

  if (!empty($_REQUEST['choix']) and in_array($_REQUEST['choix'], array('flux_rss','Obtenir le lien vers le flux RSS')))
  {
    $schema = $_SERVER['HTTPS'] ? "https" : "http";
    $vue->url=$schema."://".$config_wri['nom_hote']."/api/contributions?format=rss&amp;format_texte=html&amp;type=$types_de_nouvelles".($liste_id_massif!=='' ? "&amp;massif=$liste_id_massif" : "").$parametre_types_points;
    $vue->titre_lien=_("Voici le lien vers le Flux RSS demandé, vous pouvez l'ajouter à votre agrégateur de flux RSS favoris (Clic-droit puis enregistrer sous)");
  }
  else
  {
    $vue->url=url_langue("/nouvelles/")."?quoi=$types_de_nouvelles".($liste_id_massif!=='' ? "&amp;ids_polygones=$liste_id_massif" : "").$parametre_types_points;
    $vue->titre_lien=_("Lien vers les nouvelles personnalisées (vous pouvez la placer en marque page)");
  }
}

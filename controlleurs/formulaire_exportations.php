<?php
/**********************************************************************************************
Préparer un lien d'exportation direct de nos données vers plein de formats pour être ré-utilisé.
Le traitement proprement dit est dans exportations.php
**********************************************************************************************/

require_once ("bdd.php");
require_once ("meta_donnee.php");
require_once ("polygone.php");

add_lib('style_formulaire.css');

$vue->titre=_("Téléchargement et exportation de la base refuges.info");

// FIXME sly: à découper en deux fichiers pour plus de lisibilité comme on se "post" les informations à soit même, on vérifie dans quel cas on est
if (!isset($_REQUEST['validation'])) // rien de valider, formulaire vierge
{
  $vue->points = new stdClass; // objet contenant les type de points (en tant quobjets eux memes)

  // LES TYPES DE POINTS ====================================
  $types_de_point = infos_base()->types_point ;
  $vue->types_de_point=new stdClass;
  foreach ( $types_de_point AS $index => $type_de_point )
  {
    $vue->types_de_point->$index = new stdClass;
    $vue->types_de_point->$index->nom_type = $type_de_point->nom_type;
    $vue->types_de_point->$index->id_point_type = $type_de_point->id_point_type;
    $vue->types_de_point->$index->icone = $config_wri['correspondance_type_icone'][replace_url($type_de_point->nom_type)] ?? null;
    if ( in_array($type_de_point->id_point_type, $config_wri['tout_type_d_abri']) )
      $vue->types_de_point->$index->checked = true;
  }

  // LES MASSIFS/ZONES ======================================
  $options_selecteur = new stdClass;
  $options_selecteur->ids_polygone_type=implode(',', [$config_wri['id_massif'], $config_wri['id_zone'], $config_wri['id_pays'], $config_wri['id_region'], $config_wri['id_departement']]);
  $options_selecteur->nom_champ='id_massif';
  $options_selecteur->invite=_("Massif, pays, département, région…");
  $options_selecteur->ids_selectionnes=(array) ($_GET['id_massif'] ?? []);
  $vue->selecteur_polygones=preparer_selecteur_polygones($options_selecteur);
}
else // formulaire validé, affichage du lien et d'un blabla
{
  $vue->lien_export = new stdClass; // contiendra: URL, description ...
  $vue->lien_licence = lien_wiki("licence");
  $vue->format=$_REQUEST['format'];

  if ( empty($_REQUEST['id_point_type']) ) // Pas de type de point choisi : on l'indique par une erreur vu que le résultat sera forcément vide.
    $vue->lien_export->url="";
  else
  {
    $liste_id_point_type = implode(',',$_REQUEST['id_point_type']);
    $options_lien="nb_points=all&amp;format=$vue->format&amp;type_points=$liste_id_point_type";
    // Aucun polygone choisi : pas de restriction géographique, on exporte tout
    if (empty($_REQUEST['id_massif']))
      $vue->lien_export->url = "/api/bbox?bbox=world&amp;$options_lien";
    else
      $vue->lien_export->url = "/api/massif?$options_lien&amp;massif=".implode(',',$_REQUEST['id_massif']);
  }

  $vue->type="formulaire_exportations_validation";
} // fin du else affichage lien


<?php
/***
Formulaire de recherche
***/

require_once ("polygone.php");
require_once ("meta_donnee.php");
require_once ("utilisateur.php");

$vue->infos_base = infos_base ();
$vue->titre = _("Recherche de points sur refuges.info");

$vue->utilisateurs=infos_utilisateurs();

add_lib('style_formulaire.css');
add_lib('_double_curseur.css');

foreach ($vue->infos_base->types_point as $type_de_point)
  $type_de_point->icone = $config_wri['correspondance_type_icone'][replace_url($type_de_point->nom_type)] ?? null;

// Pour le champ de recherche "polygone" on peut chercher dans tous ces polygones qui nous intéressent :
$options_selecteur = new stdClass;
$options_selecteur->ids_polygone_type=$config_wri['id_zone'].",".$config_wri['id_massif'].",".$config_wri['id_zone_reglementee'].",".$config_wri['id_departement'].",".$config_wri['id_region_naturelle'].",".$config_wri['id_pays'].",".$config_wri['id_region'];
$options_selecteur->nom_champ='id_polygone';
$options_selecteur->invite=_("Massif, pays, département, région…");
$vue->selecteur_polygones=preparer_selecteur_polygones($options_selecteur);

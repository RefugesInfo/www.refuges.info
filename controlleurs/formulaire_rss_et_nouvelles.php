<?php
/********************************************************************************************************
Préparer des liens d'accès direct de nos nouvelles sous différents formats.
Paramétrer son flux RSS ou paramétrer sa page des nouvelles sont tellement proches comme fonctionnalités
que j'ai un seul contrôleur et une seule vue pour les deux avec un switch.
J'aurais aussi pû n'avoir qu'un seul contrôleur et 2 vues
que plutôt que faire 2 controlleurs identiques
Depuis 2008 : un flux RSS
Depuis 2025 : la page des nouvelles "customisable"

NOTE : Ce formulaire est proche de l'exportation des points, peut-être qu'on pourrait factoriser un peu ?

********************************************************************************************************/

require_once ("wiki.php");
require_once ("bdd.php");
require_once ("polygone.php");

if (empty($_GET['choix']) or $_GET['choix'] == 'flux_rss' )
{
  $vue->titre=_("Paramétrez votre flux RSS");
  $vue->titre_bouton=_("Obtenir le lien vers le flux RSS");
  $vue->code_bouton="flux_rss"; // valeur testée par formulaire_rss_et_nouvelles_validation.php, le libellé est traduit
}
else
{
 $vue->titre=_("Choisissez ce que vous souhaitez afficher pour votre page des nouvelles");
 $vue->titre_bouton=_("Obtenir un lien vers les nouvelles demandées");
 $vue->code_bouton="nouvelles";
}

// LES MASSIFS/ZONES ======================================
$options_selecteur = new stdClass;
$options_selecteur->ids_polygone_type=implode(',', [$config_wri['id_massif'], $config_wri['id_pays'], $config_wri['id_region'], $config_wri['id_departement']]);
$options_selecteur->nom_champ='id_massif';
$options_selecteur->invite=_("Massif, pays, département, région…");
$options_selecteur->groupes_par_zone=True;
$options_selecteur->texte_tous=_("Tous les massifs");
$vue->selecteur_polygones=preparer_selecteur_polygones($options_selecteur);

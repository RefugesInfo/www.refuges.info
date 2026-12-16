<?php

/********************************************
 * Ici on traite l'URL de l'api
 * exemple pour le test :
 * https://www.refuges.info/api/bbox?bbox=world : Tout
 * https://www.refuges.info/api/bbox?bbox=5.5,45.1,6.5,45.6 : Un bout d'alpes
********************************************/
include_once("nouvelle.php");
include_once("mise_en_forme_texte.php");
include_once("entetes_http.php");

/****************************************/

// Dans un premier temps on met en place l'objet contenant la requête
$req = new stdClass();
$req->page = $cible; // Ici on récupère la page (point, bbox, massif, contribution...)
$req->type = $_REQUEST['type'] ?? '';
$req->format = $_REQUEST['format'] ?? '';
$req->format_texte = $_REQUEST['format_texte'] ?? '';
$req->nombre = $_REQUEST['nombre'] ?? '';
$req->massif = $_REQUEST['massif'] ?? '';
$req->types_points = $_REQUEST['types_points'] ?? '';
$req->ids_forum = $_REQUEST['ids_forum'] ?? '';
$req->avec_texte = $_REQUEST['avec_texte'] ?? '';
$req->avec_photo = $_REQUEST['avec_photo'] ?? '';

// Ici c'est les valeurs possibles
$val = new stdClass();
$val->format = array("json", "csv", "xml", "rss");
$val->format_texte = array("bbcode", "texte", "markdown", "html");
$val->type = array("commentaires", "points", "refuges", "forums");


/****************************** VALEURS PAR DÉFAUT - PARAMS FACULTATIFS ******************************/


// On teste chaque champ pour voir si la valeur est correcte, sinon valeur par défaut
if(!in_array($req->format,$val->format))
  $req->format = "json";
if(!in_array($req->format_texte,$val->format_texte))
  $req->format_texte = "bbcode";
// On vérifie que les types sont ok
$temp = explode(",", $req->type);
foreach ($temp as $type) {
  if(!in_array($type,$val->type)) { $req->type = "points,commentaires"; break; }
}
// Par défaut, on exporte 100 nouvelles
if(!is_numeric($req->nombre))
  $req->nombre = 100;
// On vérifie que la liste de massif est correcte
$temp = explode(",", $req->massif);
foreach ($temp as $massif) {
  if(!is_numeric($massif)) { $req->massif = ""; }
}

// Liste d'ids de types de points, vide ou incorrecte : tous les types
if (!is_string($req->types_points) or !preg_match('/^[0-9]+(,[0-9]+)*$/', $req->types_points))
  $req->types_points = "";

/****************************** REQUÊTE RÉCUPÉRATION NOUVELLES ******************************/

$news = nouvelles($req->nombre,$req->type,$req->massif,False,$req,$req->types_points);
foreach ($news as $id => $nouvelle)
{
  $news[$id]['date_formatee']=date("Y-m-d", (int) $nouvelle['date']);
}

/****************************** FORMATAGE DU TEXTE ******************************/

mise_en_forme_texte($news, $req->format_texte);

/****************************** FORMAT VUE ******************************/

switch ($req->format) {
  case 'json':
    include($config_wri['chemin_vues'].'api/contributions.vue.json');
    break;
  case 'xml':
    include($config_wri['chemin_vues'].'api/contributions.vue.xml');
    break;
  case 'csv':
    include($config_wri['chemin_vues'].'api/contributions.vue.csv');
    break;
  case 'rss':
    include($config_wri['chemin_vues'].'api/contributions.vue.rss');
    break;
  default:
    include($config_wri['chemin_vues'].'api/contributions.vue.json');
    break;
}



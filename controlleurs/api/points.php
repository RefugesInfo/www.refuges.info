<?php

/********************************************
 * Ici on traite l'URL de l'api
 * exemple pour le test :
 * https://www.refuges.info/api/bbox?bbox=world : Tout
 * https://www.refuges.info/api/bbox?bbox=5.5,45.1,6.5,45.6 : Un bout d'alpes
********************************************/
include_once("point.php");
include_once("mise_en_forme_texte.php");
include_once("utilisateur.php");
include_once("identification.php");
include_once("entetes_http.php");

// FIXME: Il doit moyen de faire mieux, mais préparer l'export en mettant tout dans un énorme tableau n'est en fait pas la meilleure idée,
// en 2025 nous touchons la limite en RAM de 128Mo, alors, spécifiquement pour l'export, et car j'ai la flemme de tout reprendre, je boost à 256Mo et ça ira bien
ini_set('memory_limit','256M');

/****************************************/

$vue = new stdClass();
// Dans un premier temps on met en place l'objet contenant la requête
$req = new stdClass();
$req->page = $cible; // Ici on récupère la page (point, bbox, massif, contribution...)
$req->bbox = $_REQUEST['bbox'] ?? '';
$req->massif = $_REQUEST['massif'] ?? '';
$req->id = $_REQUEST['id'] ?? '';
$req->format = $_REQUEST['format'] ?? '';
$req->detail = $_REQUEST['detail'] ?? '';
$req->format_texte = $_REQUEST['format_texte'] ?? '';
$req->nb_points = $_REQUEST['nb_points'] ?? '';
$req->cluster = $_REQUEST['cluster'] ?? '';
$req->type_points = $_REQUEST['type_points'] ?? '';
$req->depuis = $_REQUEST['depuis'] ?? '';

// Ici c'est les valeurs possibles
$val = new stdClass();
$val->format_texte = array("bbcode", "texte", "markdown", "html");
// FIXME sly 2019 : tout ça devrait être récupéré de la base de donnée, ça exite déjà dans point_type, quel dommage de maintenir 2 duplicats ;-(
$val->type_points = array("cabane", "refuge", "gite", "abri_naturel", "grotte", "pt_eau", "pt_passage", "batiment_a_explorer");
$val->type_points_id = array(7, 10, 9, 29, 29, 23, 3, 28);
// "grotte" est l'ancien nom de "abri_naturel", il reste accepté pour ne pas casser les réutilisateurs de l'API

/****************************** VALEURS PAR DÉFAUT - PARAMS FACULTATIFS ******************************/


// On teste chaque champ pour voir si la valeur est dans liste des formats accepté, sinon on choisir le format geojson
if(!array_key_exists($req->format,$config_wri['api_format_points']))
  $req->format = "geojson";

if(!in_array($req->format_texte,$val->format_texte)) {
  switch ($req->page) {
    case 'bbox':
    case 'massif':
    case 'point':
      $req->format_texte = "bbcode";
      break;
    case 'contributions':
      $req->format_texte = "rss";
      break;
    default:
      $req->format_texte = "texte";
      break;
    }
}

if(!is_numeric($req->nb_points) && $req->nb_points!="all") {
  switch ($req->page) {
    case 'bbox':
    case 'massif':
      $req->nb_points = $config_wri['defaut_max_nombre_point'];
      break;
    case 'point':
      $req->nb_points = 1;
      break;
    default:
      $req->nb_points = "all";
      break;
  }
}

if(!array_key_exists($req->detail,$config_wri['api_format_detail']))
  $req->detail = "simple";

// Conversion du paramètre depuis en epoch time
if(intval($req->depuis) < 0)
  // Valeur négative = secondes avant maintenant
  $req->depuis = time() + $req->depuis;
else
  // Date format US
  $req->depuis = strtotime($req->depuis) ?:
    // Date au format FR
    new IntlDateFormatter('fr_FR', IntlDateFormatter::LONG, IntlDateFormatter::NONE)->parse($req->depuis) ?:
    // Secondes depuis 1/1/1970
    intval($req->depuis);

// On vérifie que les types de points sont ok — les types inconnus sont ignorés silencieusement
if($req->page!="point" && !empty($req->type_points)) {
  $temp = explode(",", $req->type_points);
  $types_valides = [];
  foreach ($temp as $type_point) {
    if (in_array($type_point,$val->type_points) ||
      in_array($type_point,$val->type_points_id)) {
      $types_valides[] = $type_point;
    }
  }
  $req->type_points = empty($types_valides) ? "all" : implode(",", $types_valides);
}
else {
  $req->type_points = "all";
}

// On vérifie que la bbox est correcte
$temp = explode(",", $req->bbox);
if($req->bbox=="") {
  $req->bbox="world";
}
else if(!((count($temp)==4 &&
  is_numeric($temp[0]) &&
  is_numeric($temp[1]) &&
  is_numeric($temp[2]) &&
  is_numeric($temp[3])) ||
  $req->bbox == "world")) {
  exit (_("Erreur : paramètre bbox incorrect"));
}

// On vérifie que la liste de massif est correcte
$temp = explode(",", $req->massif);
foreach ($temp as $massif) {
  if($req->page == "massif" && !is_numeric($massif)) { exit (_("Erreur : identifiant de massif incorrect")); }
}

/****************************** REQUÊTE RÉCUPÉRATION PTS ******************************/

$params = new stdClass();

if($req->bbox != "world") { // Si on a world, on ne passe pas de paramètre à postgis
  list($ouest,$sud,$est,$nord) = explode(",", $req->bbox);
  $params->geometrie = "ST_SetSRID(ST_MakeBox2D(ST_Point($ouest, $sud), ST_Point($est ,$nord)),4326)";
}
unset($ouest,$sud,$est,$nord);

switch ($req->page) {
  case 'bbox':
    $params->pas_les_points_caches=1;
    $params->ordre="point_type.importance DESC";
    break;
  case 'massif':
    if (!empty($req->massif))
      $params->ids_polygones = $req->massif;
    $params->pas_les_points_caches=1;
    $params->ordre="point_type.importance DESC";
    break;
  case 'point':
    $params->ids_points = intval($req->id);
    break;
  default:
    break;
}

if($req->nb_points != "all") {
  $params->limite = $req->nb_points;
}
if(is_numeric($req->cluster)) {
  $params->cluster = $req->cluster;
}
if($req->type_points != "all") {
  $params->ids_types_point = str_replace($val->type_points, $val->type_points_id, $req->type_points);
}
if (!empty($req->depuis)) {
  $params->depuis = $req->depuis;
  $params->ordre = "points.date_modification_fiche DESC";
}

/****************************** FILTRE DES DÉTAILS ******************************/
// Dom 01/2026 : On paramètre, pour chaque niveau de détail
// les champs qu'on veut voir figurer dans la réponse de l'API

switch ($req->detail) {
  case 'fiche':
    $params->fiche = true;
  case 'complet':
    $params->avec_infos_creation = true;
    $params->avec_infos_complementaires = true;
  case 'simple':
    // Eau, chauffage, couvertures et mur manquant font partie du détail "simple" en geojson (filtres des cartes) ;
    // les autres formats, qui ne sont pas filtrés par niveau de détail, restent inchangés
    if ($req->format == "geojson")
      $params->avec_infos_complementaires = true;
  case 'icone':
    $params->avec_infos_fiche = true;
};

/* Définition des informations transmises pour chaque option "detail" */

// Uniquement affichage d'une icône cliquable avec son nom
$filtre = ['icone' => [
  'nom' => true,
  'type' => ['icone' => true, 'id' => true],
]];

// Utilisé par la carte actuelle WRI
$filtre['simple'] = array_merge($filtre['icone'], [
  // Ecrase les précédents
  'nom' => true,
  'type' => true,
  // Nouveaux
  'id' => true,
  'coord' => ['alt' => true],
  'sym' => true,
  'etat' => ['valeur' => true],
  'places' => true,
  'lien' => true,
  'info_comp' => [
    'eau_a_proximite' => 'eau', // On renomme
    'cheminee' => true,
    'poele' => true,
    'couvertures' => true,
    'manque_un_mur' => true,
  ],
]);

$filtre['complet'] = array_merge($filtre['simple'], [
  // Complète avec les autres valeurs
  'coord' => true,
  'etat' => true,
  // Nouveaux
  'date' => true,
  'proprio' => true,
  'acces' => true,
  'remarque' => true,
  'info_comp' => [
    'bois_a_proximite' => 'bois', // On renomme
    'cheminee' => true,
    'couvertures' => true,
    'eau_a_proximite' => 'eau',
    'latrines' => true,
    'manque_un_mur' => true,
    'places' => true,
    'places_matelas' => true,
    'poele' => true,
  ],
  'description' => true,
  'article' => true,
]);

// Pour les applications
$filtre['fiche'] = array_merge($filtre['complet'], [
  // Ecrase les précédents
  'type' => ['valeur' => true],
  'coord' => ['alt' => true],
  'etat' => ['valeur' => true],
  'date' => ['creation' => true], // On enlève derniere_modif
  // On supprime
  'id' => false, // Déjà dans les features
  'alt' => false, // Déjà dans geometry->coordinates
  'places' => false, // Déplacé dans info_comp
  'description' => false, // Doublon avec info_comp
  'lien' => false, // Peut le recomposer à partir de id_point
  'article' => false, // Pas besoin dans l'appli
]);

$filtre_commentaires = [
  'id_commentaire' => 'id',
  'id_point' => true,
  'texte' => true,
  'auteur_commentaire' => 'auteur',
  'date_commentaire' => 'date',
  'lien_photo_reduite' => 'photo',
  'date_photo' => true,
];

/* Petite fonction qui réalise le filtrage en fonction des définitions ci-dessus */
function filtre_recursif($properties, $filtre) {
  // On est arrivé à la fin des règles
  if (is_scalar($properties) || is_scalar($filtre) || is_object($filtre))
    return $properties;

  $props = (array)$properties; // On transforme toutes les entrées en array car elle sont parfois object
  $obj = [];

  foreach ($filtre as $cle_filtre => $sous_filtre)
    if (isset($props[$cle_filtre]) && // Si la valeur existe
      !empty($sous_filtre)) // Sauf si 'id' => false
    {
      // Renommage de la variable
      $cle = is_string($sous_filtre) ? $sous_filtre : $cle_filtre;
      $obj[$cle] = filtre_recursif($props[$cle_filtre], $sous_filtre);
    }

  return $obj;
}

/****************************** RÉCUPÉRATION DES POINTS ******************************/

$points_bruts = new stdClass();
$points = new stdClass();

$points_bruts = infos_points($params);

/****************************** INFOS GÉNÉRALES ******************************/
/*
L'idée est de générer une grosse collection de points avec presque toutes leurs propriétés, la vue ne se servant que ce dont elle a besoin
selon qu'elle est csv, gpx, etc.ça consome plus de RAM bien sûr et plus de CPU, mais ça simplifie vachement le code en ayant le même traitement quel que soit la vue
Seule exception à ça, le cas du format "geojson" :
Car c'est celui utilisé par la carte et que le fichier est généré par un json_encode($point) qui deviendrait trop gros pour les usages en mobilité et débit pourri.
*/

foreach ($points_bruts as $i=>$point) {
  if(isset ($point->nb_points)) // cas des clusters
  {
    $point_final = new stdClass();
    $point_final->cluster = $point->nb_points;
    $point_final->id = $point->id_point;
    $point_final->nom = mb_ucfirst($point->nom);
    $point_final->type['icone'] = 'cluster_n'.$point->nb_points;
    $points_geojson[$point->id_point]['geojson'] = $point->geojson;
    $points->$i = $point_final;
  }
  // Les cabanes cachées ne sont pas exportées. Les coordonnées étant volontairement stockées fausses, les sortir ne fera que créer de la confusion
  elseif(($point->id_type_precision_gps??'') != $config_wri['id_coordonees_gps_fausses'])
  {
    $points_geojson[$point->id_point]['geojson'] = $point->geojson;
    // FIXME: comme l'array $points est converti en intégralité en xml ou json, je planque dans une autre variable ce que je veux séparément

    $point_final = $point->properties;

    // Dom 01/2026 : transfert du formattage dans le /modele/point.php
    if (!empty($point->infos_complementaires))
      $point_final->info_comp = $point->infos_complementaires;

    // En geojson, utilisé par la carte, on a pas besoin de tout ça, autant simplifier pour réduire le temps de chargement,
    // sauf si on appel explicitement le mode complet avec &detail=complet
    if ($req->format!="geojson" or $req->detail=="complet")
    {
      /*
      sly 09/12/2019 : Construction d'un grand texte contenant ce qui me semble le plus pertinent concernant un point,
      afin de l'inclure dans la description des gpx et du kml
      */
      $description="";

      if (!empty($point->equivalent_places) and !empty($point->places))
        $description=$point->equivalent_places. ": ".$point->places."\n";

      if (!empty($point->equivalent_places_matelas) and !empty($point->places_matelas))
        $description.=$point->equivalent_places_matelas.": ".$point->places_matelas."\n";

      $description.=$point->remarques."\n";
      $description.=$point->acces."\n";
      $description.=$point->proprietaires."\n";
      $point_final->description['valeur']=$description;
    }

    // Filtre des détails
    if(in_array($req->format, ['geojson','rss']))
      $point_final = filtre_recursif($point_final, $filtre[$req->detail]);

    // Formatage du texte
    mise_en_forme_texte($point_final, $req->format_texte);

    $points->$i = $point_final;
  }
}

// Dom 01/2026 : ajout des commentaires si demandés
if($req->detail == 'fiche')
{
  // Extrait les commentaires de tous les points exportés
  $points_exportés = array_keys(get_object_vars($points));

  // Découpe la liste en fragments pour y rechercher les commentaires
  $chunk = array_chunk($points_exportés, 256);
  foreach ($chunk as $fragment) {
    $conditions_commentaires = new stdClass();
    $conditions_commentaires->ids_points = implode(',', $fragment);
    $commentaires_bruts = infos_commentaires($conditions_commentaires);
    foreach ($commentaires_bruts as $c) {
      $i = $c->id_point;
      $commentaire = filtre_recursif($c, $filtre_commentaires);

      mise_en_forme_texte($commentaire, $req->format_texte);

      if(isset($points->$i['commentaires']))
        $points->$i['commentaires'][] = $commentaire;
      else
        $points->$i['commentaires'] = [$commentaire];
    }
  }
}

// Le nom de fichier proposé dépend de ce qui est demandé, pas du nombre de points renvoyés :
// un massif qui n'a qu'un seul point reste "les points du massif"
if ($req->page == 'point' && count($points_bruts) == 1)
{
  // Un point demandé : son nom
  $point = reset($points_bruts);
  $filename = trim(replace_url($point->nom), '-');
}
elseif ($req->page == 'massif' && ctype_digit($req->massif))
{
  // Un seul polygone demandé : son nom en préfixe
  $polygone = infos_polygone($req->massif);
  $nom_fichier_polygone = empty($polygone->erreur) ? trim(replace_url($polygone->nom_affiche), '-') : '';
  if ($nom_fichier_polygone !== '')
    $filename = mb_strtolower($nom_fichier_polygone).'-points-refuges-info';
}

/****************************** FORMAT VUE ******************************/

include($config_wri['chemin_vues'].'api/points.vue.'.$req->format.".php");
?>

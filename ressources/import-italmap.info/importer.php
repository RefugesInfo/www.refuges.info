<?php
/**********************************************************************************************
Import d'un lot de points préparé par simulation.py, avec la fonction du site modification_ajout_point
(qui crée aussi le sujet du forum ; la traduction suit par les triggers là où le service tourne).

Usage (avec le compte qui fait tourner l'instance) :
  php importer.php --site=/chemin/du/site --base=testsly lot_20.json          simulation, n'écrit rien
  php importer.php --site=/chemin/du/site --base=testsly lot_20.json --creer  création réelle

--base doit correspondre à la base configurée dans le site, pour ne pas se tromper de cible.
Journal : journal_import_<base>.csv, à côté du lot. Une ligne source déjà créée n'est jamais recréée.
**********************************************************************************************/

if (PHP_SAPI !== 'cli')
  exit(1);

$options = array('site' => '', 'base' => '', 'lot' => '', 'creer' => false);
foreach (array_slice($argv, 1) as $argument)
  if (preg_match('/^--(site|base)=(.+)$/', $argument, $m))
    $options[$m[1]] = $m[2];
  elseif ($argument == '--creer')
    $options['creer'] = true;
  else
    $options['lot'] = $argument;

$lot = json_decode((string)@file_get_contents($options['lot']));
if (!is_array($lot) or !$options['site'] or !$options['base'])
  exit("Usage : php importer.php --site=DOSSIER --base=BASE lot.json [--creer]\n");
$fichier_journal = dirname(realpath($options['lot']))."/journal_import_".basename($options['base']).".csv";

// Environnement du site puis du forum, au niveau global comme le fait modeles/identification.php
chdir($options['site']);
$_SERVER += array('HTTP_HOST' => 'localhost', 'SERVER_NAME' => 'localhost', 'REMOTE_ADDR' => '127.0.0.1', 'REQUEST_URI' => '/', 'HTTP_USER_AGENT' => 'import');
require_once ($options['site'].'/includes/config.php');
if ($config_wri['base_pgsql'] !== $options['base'])
  exit("Arrêt : le site est configuré sur la base « {$config_wri['base_pgsql']} », pas « {$options['base']} ».\n");
require_once ('gestion_erreur.php');

define('IN_PHPBB', true);
$phpbb_root_path = $config_wri['rep_forum'];
$phpEx = 'php';
include($phpbb_root_path.'common.php');
$user->session_begin();
$user->setup();
$auth->acl($user->data);
restore_error_handler();
$request->enable_super_globals();

require_once ('bdd.php');
require_once ('point.php');
require_once ('forum.php');
require_once ('utilisateur.php');

$deja_crees = array();
if (is_file($fichier_journal))
  foreach (array_map('str_getcsv', file($fichier_journal)) as $ligne)
    if (($ligne[2] ?? '') == 'créé')
      $deja_crees[$ligne[1]] = $ligne[3];

function journal($id_source, $statut, $id_point = '', $nom = '', $detail = '')
{
  global $fichier_journal, $options;
  echo sprintf("%-6s %-10s %-6s %s %s\n", $id_source, $statut, $id_point, $nom, $detail);
  if (!$options['creer'])
    return;
  $f = fopen($fichier_journal, 'a');
  if (ftell($f) == 0 and !filesize($fichier_journal))
    fputcsv($f, array('date', 'id_source', 'statut', 'id_refuges', 'nom', 'detail'), ',', '"', '');
  fputcsv($f, array(date('c'), $id_source, $statut, $id_point, $nom, $detail), ',', '"', '');
  fclose($f);
}

$types_hebergement = array($config_wri['id_cabane_non_gardee'], $config_wri['id_gite_etape'], $config_wri['id_refuge_garde'],
  $config_wri['id_batiment_a_investiguer'], $config_wri['id_abri_naturel']);

echo ($options['creer'] ? "CRÉATION" : "SIMULATION")." sur la base {$options['base']}, ".count($lot)." fiches\n";
foreach ($lot as $entree)
{
  $point = clone $entree->point;
  $id_source = $entree->id_source;

  if (isset($deja_crees[$id_source]))
  {
    journal($id_source, 'ignoré', $deja_crees[$id_source], $point->nom, 'déjà créé par un passage précédent');
    continue;
  }

  // Le refuge existe déjà dans la base visée : on n'importe rien (contrôle refait au moment de l'import)
  $existant = $pdo->query("SELECT id_point, nom FROM points
    WHERE modele<>1 AND id_point_type IN (".implode(',', $types_hebergement).")
      AND ST_DWithin(geom::geography, ST_SetSRID(ST_GeomFromGeoJSON(".$pdo->quote($point->geojson)."),4326)::geography, 100)
    LIMIT 1", PDO::FETCH_OBJ)->fetch();
  if ($existant)
  {
    journal($id_source, 'ignoré', $existant->id_point, $point->nom, "existe déjà : {$existant->nom}");
    continue;
  }

  // Une base de dev peut ne pas connaître le compte du modérateur : fiche sans modérateur
  $detail = '';
  if (!$pdo->query("SELECT 1 FROM phpbb3_users WHERE user_id=".(int)$point->id_moderateur)->fetchColumn())
  {
    $detail = "compte {$point->id_moderateur} absent de cette base : sans modérateur";
    $point->id_moderateur = 0;
  }

  if (!$options['creer'])
  {
    journal($id_source, 'à créer', '', $point->nom, $detail);
    continue;
  }

  $moderateur = $point->id_moderateur;
  $retour = modification_ajout_point($point, $moderateur);
  if (is_object($retour) and !empty($retour->erreur))
    journal($id_source, 'erreur', '', $point->nom, strip_tags($retour->message));
  else
    journal($id_source, 'créé', $retour, $point->nom, $detail);
}

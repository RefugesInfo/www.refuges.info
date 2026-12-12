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
if ($controlleur->url_decoupee[0] == 'nav' && ($controlleur->url_decoupee[1] ?? '') !== '') {
  $polygone = infos_polygone($controlleur->url_decoupee[1], 'geojson'); // Id du polygone contenant

  // Comme pour un point introuvable : le message du modèle, et un code 404 pour ne pas référencer l'adresse
  if (!empty($polygone->erreur)) {
    $vue->type="page_simple";
    // Le message peut reprendre un morceau de l'adresse demandée
    $vue->contenu = $vue->titre = htmlspecialchars($polygone->message, ENT_NOQUOTES);
    $vue->http_status_code=404;
    return;
  }
  $vue->polygone = $polygone;
}

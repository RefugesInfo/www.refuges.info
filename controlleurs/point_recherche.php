<?php
/********************************************************************************************************
Les resultats de la recherche. Ce fichier recupere les criteres du formulaire
( une suite de fiche refuges, mais sans tous les détails )
********************************************************************************************************/

require_once ("point.php");
require_once ("polygone.php");


/************ Préparation des conditions de la recherche *******************/
// tous ceux dont le name du formulaire correspondent à la condition sur le champs en base du même nom
$conditions = new stdClass;
$conditions->trinaire = new stdClass;
$conditions->avec_liste_polygones=True;

// Le formulaire nous envoi les données en GET, mais j'accepte aussi en POST en provenance possible d'un tiers ($_REQUEST combinant GET et POST)
if (!empty($_REQUEST))
{
  // id_polygone[]=2&id_polygone[]=5 depuis le sélecteur de polygones, id_polygone=2 ou 2,5 reste accepté (liens existants)
  $conditions->ids_polygones = implode(',', (array) ($_REQUEST['id_polygone'] ?? []));
  // id_point_type[]=7&id_point_type[]=10 depuis le formulaire, id_point_type=7 ou 7,10 reste accepté (liens existants)
  $conditions->ids_types_point = implode(',', (array) ($_REQUEST['id_point_type'] ?? []));
  $conditions->nom = $_REQUEST['nom'] ?? '';
  $conditions->description = $_REQUEST['description'] ?? '';
  $conditions->places_minimum = $_REQUEST['places_minimum'] ?? '';
  $conditions->places_maximum = $_REQUEST['places_maximum'] ?? '';
  $conditions->places_matelas_minimum = $_REQUEST['places_matelas_minimum'] ?? '';
  $conditions->altitude_minimum = $_REQUEST['altitude_minimum'] ?? '';
  $conditions->altitude_maximum = $_REQUEST['altitude_maximum'] ?? '';
  $conditions->chauffage = $_REQUEST['chauffage'] ?? '';
  $conditions->precision_gps = $_REQUEST['precision_gps'] ?? '';
  $conditions->id_moderateur = $_REQUEST['id_moderateur'] ?? '';
  $conditions->ouvert = $_REQUEST['ouvert'] ?? '';
  $conditions->conditions_utilisation = $_REQUEST['conditions_utilisation'] ?? '';
  $conditions->limite = $_REQUEST['limite'] ?? $config_wri['points_maximum_recherche']; // Par défaut, on compte sur le formulaire pour être raisonnable et passer le paramètre du nombre max, mais si jamais il n'y est pas, voici la limite haute de sécurité
  $conditions->uniquement_points_caches = $_REQUEST['uniquement_points_caches'] ?? False;

  // les cases à cocher qui peuvent être soit "cochée" = true, pas cochée = (vide)
  if (!empty($_REQUEST['champs_trinaires']))
    foreach ( $_REQUEST['champs_trinaires'] as $c )
      $conditions->trinaire->$c = true ;

  //  ou la case rouge ajoutée en javascript "cochées spécialement" avec l'option "état inconnu" qui ne sert qu'aux modérateurs pour l'entretient des fiches
  if (!empty($_REQUEST['champs_null']))
    foreach ( $_REQUEST['champs_null'] as $c )
      $conditions->trinaire->$c = NULL;

  // Un peu spécial pour cette option, personne ne souhaite chercher les cabanes dont il manque des murs, par contre, on cherche celle qui sont bien isolées.
  if (isset($_REQUEST['ne_manque_pas_un_mur']))
    $conditions->trinaire->manque_un_mur=false;

  // Le rangement par pays/département (administrative) ou massif/réserves naturelle (montagnarde) n'est plus une condition de la recherche, car tout est toujours renvoyé, mais lors de l'affichage par la vue, on peut inclure juste l'une des deux catégories souhaités, Par défaut, on veut afficher zones, massifs, régions, réserves naturelles :
  $vue->condition_categorie_polygone = $_REQUEST['condition_categorie_polygone'] ?? 'montagnarde';


  //======================================
  // C'est LA que ca cherche
  $points = infos_points ($conditions);
  if (!empty($points->erreur))
  {
    $vue->contenu=$points->message."<br>"._("(Vous pouvez revenir en arrière avec votre navigateur pour corriger le problème)");
    $vue->type="page_simple";
    $vue->titre=_("Recherche sur refuges.info en erreur");

  }
  else
  {
    $vue->nombre_points=sizeof($points);

    if (isset($points))
      foreach ($points as $point)
      {
        $point->lien=lien_point($point,true);
        $vue->points[]=$point;
      }

    //en PG, pas moyen de savoir si on a tapé la limite. Je dis que si on a pile poile le nombre de points, c'est qu'on l'a atteinte
    if (!empty($conditions->limite) && $vue->nombre_points == $conditions->limite)
      $vue->limite_atteinte = $conditions->limite;

    $vue->titre=sprintf(_("Recherche sur refuges.info (%s points affichés)"), $vue->nombre_points).(isset($vue->limite_atteinte) ? " ".sprintf(_("(%s points affichés et la limite du nombre de points a été atteinte)"), $vue->nombre_points) : "");
  }
}
else
{
  $vue->contenu=_("Votre recherche ne contient aucun critère, il devrait au moins y avoir le nom (même vide)");
  $vue->http_status_code = 404;
  $vue->type="page_simple";
}


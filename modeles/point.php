<?php
/**********************************************************************************************
On trouve les fonctions liées aux points
( affichage, création forum, modifications, etc.)

Depuis la plus grande complexistée du stockage des points
GPS (voir fichier /ressources/a_lire.txt sur la structure de la base)
il est fortement recommandé de n'utiliser plus que les fonctions
ci-après pour récupérer les infos des points, en ajouter
ou en modifier

/**********************************************************************************************/

require_once ("bdd.php");
require_once ("commentaire.php");
require_once ("polygone.php");
require_once ("historique.php");
require_once ("traduction.php");
require_once ("mise_en_forme_texte.php");
require_once ("gestion_erreur.php");


/*****************************************************
Cette fonction récupère sous la forme de plusieurs objets des points de la base qui satisfont des conditions.
En gros, c'est la fonction qui construit la requête SQL de plusieurs bras de long, va chercher, et renvoi le résultat.

retourne un tableau de points:
on accède sous la forme
foreach ($points as $point)
  print($point->nom);

c'est une fonction de centralisation est utilisée pour l'instant par
l'exportation, la recherche, les nouvelles et le flux RSS
d'autre pourrons venir ensuite.

plutôt que de lui passer 50 champs, on ne lui passe qu'un seul, un object contenant les critères
de conditions et donc plus facilement extensible
voici les paramètres attendus de recherche :
(tous facultatifs, ces conditions seront toutes vérifiées par un AND entre elles)
$conditions->nom : mots à trouver dans le nom (séparés par espace, tiret, apostrophe...), chacun doit commencer un mot du nom, sans tenir compte de la casse ni des accents
$conditions->ids_types_point : liste d'id dans notre base des points type ex: 12 ou 12,13,14
$conditions->places_maximum
$conditions->places_minimum

$conditions->altitude_maximum
$conditions->altitude_minimum

$conditions->avec_geometrie=gml ou geojson ou kml (ou not set si on la veut pas)
  La valeur choisie c'est le st_as$valeur de postgis voir : https://www.postgis.net/workshops/postgis-intro/geometries.html
  la géométrie retournée sera sous $retour->geometrie_<paramètre en entrée> comme : $retour->geometrie_gml

$conditions->ids_polygones : points appartenant à ce ou ces polygones
$conditions->ids_points : liste restreinte à ces id_point là, attention, si d'autres condition les intérdisent, ils ne sortiront pas
$conditions->precision_gps : liste des qualités GPS souhaitées, 1 ou 2,4,5, par défaut : toutes
$conditions->pas_les_points_caches : TRUE : on ne les veut pas, FALSE on les veut quand même, par défaut : FALSE
$conditions->chauffage : soit "chauffage" pour demander poële ou cheminée ou "poele" ou "cheminee"
$conditions->places_matelas_minimum : (int) veut dire avec places_matelas >= places_matelas_minimum

$conditions->trinaire->couvertures : 1 (avec) ou 0 (sans) ou NULL (on ne sait pas)
$conditions->trinaire->eau_a_proximite : 1 (avec) ou 0 (sans) ou NULL (on ne sait pas)
$conditions->trinaire->bois_a_proximite : 1 (avec) ou 0 (sans) ou NULL (on ne sait pas)
$conditions->trinaire->latrines : 1 (avec) ou 0 (sans) ou NULL (on ne sait pas)
$conditions->trinaire->manque_un_mur : 1 (avec) ou 0 (sans) ou NULL (on ne sait pas)
$conditions->trinaire->poele : 1 (avec) ou 0 (sans) ou NULL (on ne sait pas)
$conditions->trinaire->cheminee : 1 (avec) ou 0 (sans) ou NULL (on ne sait pas)
(pour augmenter la liste, voir $config_wri['champs_trinaires_points'])

$conditions->conditions_utilisation : ouverture, fermeture, cle_a_recuperer, detruit (qui sont les valeurs possibles pour ce champs)
$conditions->ouvert : si 'oui', on ne veut que les points utilisables, si 'non' alors non utilisables

$conditions->modele='uniquement' si on ne veut QUE les modèles (voir ce qu'est un modèle dans /ressources/a_lire.txt), 'avec' si on veut les points et les modèles, si empty() on ne les veux pas.
$conditions->avec_points_caches=True : Par défaut, False : les points cachés ne sont pas retournés
$conditions->uniquement_points_cachés=True : ne retourner que les points cachés (utiles pour les modérateurs par exemple)

$conditions->limite : nombre maximum d'enregistrement à aller chercher, par défaut sans limite
$conditions->ordre (champ sur lequel on ordonne clause SQL : ORDER BY, sans le "ORDER BY" example 'date_derniere_modification DESC')
$conditions->ordre_polygone (Uniquement si les polygone d'appartenance du point ont été demandé, alors les lister par cet ordre)

$conditions->geometrie : Ne renvoi que les points se trouvant dans cette géométrie (qui doit être de type (MULTI-)POLY au format WKB

Ces 2 conditions vont ensemble et les deux doivent être fournies, elle définisse un cercle dans lequel on veut les points
$conditions->rayon_du_cercle : renvoi les points situés à une distance inférieure (en mètre) de ...
$conditions->centre_du_cercle : la géométrie d'un point au format WKB (en 2025 uniquement utilisé pour renvoyer les points à une distance d'un point, mais en on peut passer n'importe quelle géométrie, un segment, un polygone)

$conditions->avec_liste_polygones=True : l'objet retourné dispose d'une propriété polygones, un array de tous les polygones auquels le point appartient.

$conditions->depuis : fiches (point & commentaire) modifiés depuis la date epoch
$conditions->avec_infos_fiche=True : Rend les informations liées à la fiche (proprietaires, accés, remarques, état, ...)
$conditions->avec_infos_complementaires=True : Rend les informations complémentaires
$conditions->avec_infos_creation=True : Rend les dates de création et de modification (le modérateur de la fiche reste une donnée interne, non exposée).

$conditions->id_moderateur : Dont le modérateur actuel de fiche et l'utilisation d'id id_moderateur
$conditions->topic_id : Dont le topic du forum est celui-ci (permet d'avoir un lien retour du forum du point vers la fiche)

Cette fonction contrôle du mieux qu'elle peut les paramètres qu'elle reçoit, certains viennent directement d'une URL !
Elle retourne un texte d'erreur avec $objet->erreur=True et $objet->message="un texte", sinon. (Oui, je sais, les exceptions c'est fait pour ça)
*****************************************************/

function infos_points($conditions)
{
  global $config_wri,$pdo;
  $champs_en_plus=$select_distance=$conditions_sql=$tables_en_plus=$ordre=$limite=$champs_polygones="";
  $points = array ();
  // On aurait pu prendre tout, mais la geom des polygones est énorme, et tout ne sert pas.
  $proprietes_interessantes_polygones = [
    'id_polygone',
    'id_polygone_type',
    'article_partitif',
    'nom_polygone',
    'message_information_polygone',
    'url_exterieure',
    'site_web'
  ];
  $proprietes_interessantes_type_polygones = [
        'type_polygone',
        'categorie_polygone_type'
  ];

  // condition de limite en nombre
  if (!empty($conditions->limite))
    if (!est_entier_positif ($conditions->limite))
      return erreur(sprintf(_("Le paramètre de limite \$conditions->limite est mal formé, reçu : %s"), $conditions->limite));
    else
      $limite="\n\tLIMIT $conditions->limite";

  /******** Liste des conditions de type WHERE *******/
  if (!empty($conditions->ids_points))
    if (!verif_multiples_entiers($conditions->ids_points))
      return erreur(sprintf(_("Le paramètre donnée pour les ids des points n'est pas valide, reçu : %s"), $conditions->ids_points));
    else
      $conditions_sql.="\n\tAND points.id_point IN ($conditions->ids_points)";

  // conditions sur le nom du point : chaque mot saisi doit commencer un mot du nom (\m = début de mot), sans tenir compte de la casse ni des accents
  // on ne garde que des lettres/chiffres : aucun caractère spécial de regex à échapper
  if( !empty($conditions->nom) )
  {
    preg_match_all('/[\p{L}\p{N}]+/u', $conditions->nom, $mots_recherches);
    foreach ($mots_recherches[0] as $mot_recherche)
      $conditions_sql .= "\n\tAND unaccent(points.nom) ~* unaccent(".$pdo->quote('\m'.$mot_recherche).")";
  }

  // condition sur l'appartenance à un polygone
  if( !empty($conditions->ids_polygones) )
  {
    if (!verif_multiples_entiers($conditions->ids_polygones))
      return erreur(sprintf(_("Le paramètre donné pour les ids des polygones n'est pas valide, reçu : %s"), $conditions->ids_polygones));
    else
    {
      // Plusieurs polygones = un OU. Ils peuvent se chevaucher (France et Isère) : on ne joint alors que le premier qui contient
      // le point, sinon le point sortirait une fois par polygone et compterait plusieurs fois dans $conditions->limite
      if (str_contains((string) $conditions->ids_polygones, ','))
        $tables_en_plus.=" INNER JOIN LATERAL (
          SELECT ".$config_wri['champs_table_polygones']." FROM polygones
          WHERE ST_Within(points.geom,polygones.geom) AND polygones.id_polygone IN ($conditions->ids_polygones)
          LIMIT 1
        ) polygones ON true ";
      else
        $tables_en_plus.=" INNER JOIN polygones ON ( ST_Within(points.geom,polygones.geom) AND polygones.id_polygone IN ($conditions->ids_polygones)   ) ";
      // 2026-09 sly : si avec_liste_polygones est aussi demandé, la 2ème requête (voir plus bas) remplace de toute
      // façon $tables_en_plus par une jointure sur polygones2 et se sert de $champs_polygones à ce moment-là ;
      // l'alias "polygones" (singulier) n'existe alors plus, ces colonnes ne seraient plus valides en SQL.
      // (dans l'ancien code à requête unique, les 2 étaient déjà présents en même temps, mais polygones2 écrasait
      // simplement polygones dans le résultat PHP final, ces colonnes étaient donc déjà redondantes dans ce cas)
      if (empty($conditions->avec_liste_polygones))
        $champs_polygones=",".$config_wri['champs_table_polygones'];
    }
  }

    // On souhaite sortir tous les polygones de la base auquel chaque point appartient
    // 2026-09 sly : le calcul se fait maintenant en 2 requêtes séparées (voir juste avant l'exécution, plus bas),
    // pour ne plus tronquer sur les lignes brutes dupliquées par la jointure polygones (chaque point ressort une fois
    // par polygone d'appartenance) au lieu du nombre de points réellement voulu. Voir mémoire "bug troncature
    // recherche par nom" pour l'historique du problème (l'ancien ×7 empirique sous-estimait de plus en plus la
    // multiplication réelle, à mesure que le nombre de polygones par point augmentait).
    // $conditions->ordre ne doit donc plus jamais référencer polygone_type (pas encore joint dans la 1ère des 2
    // requêtes) : un appelant qui veut départager l'ordre des polygones d'un même point passe $conditions->ordre_polygone
    // à la place, qui n'est utilisé que dans la 2ème requête, une fois la jointure polygones en place (voir plus bas).
  if (!empty($conditions->avec_liste_polygones) )
  {
    foreach ($proprietes_interessantes_polygones as $propriete)
      $champs_polygones.=",polygones2.$propriete";
    $champs_polygones.=",".sql_nom_polygone_affiche("polygones2")." AS nom_affiche";
    foreach ($proprietes_interessantes_type_polygones as $propriete)
      $champs_polygones.=",polygone_type.$propriete";

    if (empty($conditions->ordre))
      $ordre="ORDER BY points.nom";
    if (empty($conditions->ordre_polygone))
      $conditions->ordre_polygone="polygone_type.ordre_taille DESC";
  }

  // on restreint les points qui appartiennent à cette geometrie (utile pour les points dans une bbox donnée)
  if( !empty($conditions->geometrie) )
    $conditions_sql .= "\n\tAND ST_Within(points.geom,".$conditions->geometrie .") ";

  if (!empty($conditions->rayon_du_cercle) and !empty($conditions->centre_du_cercle))
  {
    $formule_distance="ST_DistanceSphere(points.geom , '$conditions->centre_du_cercle')";
    $select_distance = ", $formule_distance AS distance";
    $conditions_sql .= "\n\tAND $formule_distance < ".$conditions->rayon_du_cercle;
    $ordre = "ORDER BY distance";
  }

  // condition sur le type de point (on s'attend à 14 ou 14,15,16 )
  if( !empty($conditions->ids_types_point) )
    if (!verif_multiples_entiers($conditions->ids_types_point))
      return erreur(sprintf(_("Le paramètre donné pour les ids des types de points n'est pas valide, reçu : %s"), $conditions->ids_types_point));
    else
      $conditions_sql .="\n\tAND points.id_point_type IN ($conditions->ids_types_point) \n";

  if( !empty($conditions->places_minimum) )
    if( est_entier_positif($conditions->places_minimum) )
      $conditions_sql .= "\n\tAND points.places >= $conditions->places_minimum";
    else
        return erreur(sprintf(_("Le nombre de place minimum doit être un nombre entier, reçu : %s"), $conditions->places_minimum));
  if( !empty($conditions->places_maximum) )
    if( est_entier_positif($conditions->places_maximum) )
      $conditions_sql .= "\n\tAND points.places <= $conditions->places_maximum";
    else
        return erreur(sprintf(_("Le nombre de place maximum doit être un nombre entier, reçu : %s"), $conditions->places_maximum));
  // le -1 est lié au fait que nous avons choisi (très curieusement !) que 0 veut dire "il y a des places sur matelas, mais en nombre inconnu", soit une ou plus)
  if( !empty($conditions->places_matelas_minimum) )
    if ( est_entier_positif($conditions->places_matelas_minimum ))
      $conditions_sql .= "\n\tAND points.places_matelas >= $conditions->places_matelas_minimum";
    else
      return erreur(sprintf(_("Le nombre de place minimum sur matelas doit être un nombre entier supérieur à 0, reçu : '%s'"), $conditions->places_matelas_minimum));

  // conditions sur l'altitude
  if( !empty($conditions->altitude_minimum) )
    if( est_entier_positif($conditions->altitude_minimum) )
      $conditions_sql .= "\n\tAND points.altitude >= $conditions->altitude_minimum";
    else
      return erreur(sprintf(_("L'altitude minimum doit être un nombre entier positif, reçu : %s"), $conditions->altitude_minimum));
  if( !empty($conditions->altitude_maximum) )
    if( est_entier_positif($conditions->altitude_maximum) )
      $conditions_sql .= "\n\tAND points.altitude <= $conditions->altitude_maximum";
    else
      return erreur(sprintf(_("L'altitude maximum doit être un nombre entier positif, reçu : %s"), $conditions->altitude_maximum));


  //veut-on les points dont les coordonnées sont cachées ?
  if(!empty($conditions->pas_les_points_caches))
    $conditions_sql .= "\n\tAND points.id_type_precision_gps != ".$config_wri['id_coordonees_gps_fausses'];

  //quelle condition sur la qualité supposée des GPS
  if( !empty($conditions->precision_gps) )
    if (est_entier_positif($conditions->precision_gps))
      $conditions_sql .= "\n\tAND points.id_type_precision_gps IN ($conditions->precision_gps)";
    else
      return erreur(sprintf(_("Vous avez demandé une précision pour les coordonnées gps, qui est invalide : %s"), $conditions->precision_gps));

  //quel(s) modérateur(s) de fiche ?
  if( !empty($conditions->id_moderateur) )
    if (!verif_multiples_entiers($conditions->id_moderateur))
      return erreur(sprintf(_("Le paramètre donné pour les ids de modérateurs de fiche n'est pas valide, reçu : %s"), $conditions->id_moderateur));
    else
      $conditions_sql .= "\n\tAND points.id_moderateur IN ($conditions->id_moderateur)";

  //conditions sur la description (champ remarques)
  if( !empty($conditions->description) )
    $conditions_sql.="\n\tAND points.remarques ILIKE ".$pdo->quote('%'.$conditions->description.'%');

  if (!empty($conditions->uniquement_points_caches))
  {
    $conditions_sql.="\n\tAND points.cache=True";
    $conditions->avec_points_caches=True;
  }

  // 2026-09 sly : on exclut les points cachés dès le SQL plutôt que de les filtrer seulement après coup (voir plus bas) :
  // sinon un point caché consomme quand même une place sur $conditions->limite, ce qui rend le nombre de résultats
  // affichés incohérent avec la limite demandée (et empêche le message de limite atteinte de se déclencher alors
  // qu'il le faudrait). Exception : la recherche d'un point précis par id (infos_point()) doit encore pouvoir le
  // trouver caché, pour renvoyer le message "ce point a existé mais est caché" (cf. plus bas) plutôt que "inexistant".
  if (empty($conditions->avec_points_caches) and !(!empty($conditions->ids_points) and is_numeric($conditions->ids_points)))
    $conditions_sql.="\n\tAND NOT points.cache";

  // cas spécial sur les modèles (ils sont dans la table point, ont modele=1 et servent à pré-remplir les champs d'une saisie d'un type particulier)
  // par défaut on ne les veut pas
  if (!empty($conditions->modele))
  {
    if ($conditions->modele=='uniquement')
      $conditions_sql.="\n\tAND points.modele=1";
  }
    else
      $conditions_sql.="\n\tAND points.modele!=1";

  //prise en compte des conditions trinaires couverture, eau à proximité, etc. (1, 0 ou NULL = ne sait pas)
  if (!empty($conditions->trinaire))
    foreach ($conditions->trinaire as $champ => $valeur)
      if (in_array($champ,$config_wri['champs_trinaires_points']) and in_array($valeur,array(1,0,Null)) ) // A priori, rien ne vient d'un formulaire (mais soyons safe), et on peut nous même nous tromper en passant cette condition
        $conditions_sql.="\n\tAND points.$champ IS ".var_export($valeur,true) ; // var_export renvoie la valeur d'un bool et null aussi
      else
        return erreur(sprintf(_("La demande ne peut aboutir car la condition de %s=%s est incorrecte"), $champ, $valeur));

  if (!empty($conditions->avec_geometrie))
    if (in_array($conditions->avec_geometrie,array('gml','geojson','kml')))
      $champs_en_plus.=",st_as$conditions->avec_geometrie(geom) AS geometrie_$conditions->avec_geometrie";
    else
      return erreur(sprintf(_("le format demandé '%s' pour la géométrie du point n'est pas dans la liste autorisée suivante : gml geojson ou kml"), $conditions->avec_geometrie));

  //prise en compte de la recherche sur le chauffage
  if (!empty($conditions->chauffage))
  {
    switch ($conditions->chauffage)
    {
      case 'chauffage':$conditions_sql.="\n\tAND (points.cheminee OR points.poele)";break;
      case 'cheminee':$conditions_sql.="\n\tAND points.cheminee IS TRUE";break;
      case 'poele':$conditions_sql.="\n\tAND points.poele IS TRUE ";break;
    }
  }

  // Je pige pas, en pg on ne peut pas faire not in (Null,...) !
  if (!empty($conditions->ouvert))
  {
    if ($conditions->ouvert=='non')
      $conditions_sql.="\n\tAND points.conditions_utilisation in ('fermeture','detruit') ";
    if ($conditions->ouvert=='oui')
      $conditions_sql.="\n\tAND (points.conditions_utilisation is null or points.conditions_utilisation in ( 'ouverture','cle_a_recuperer') )  ";
  }
  if (!empty($conditions->topic_id))
    if (est_entier_positif($conditions->topic_id))
      $conditions_sql.="\n\tAND points.topic_id =".$conditions->topic_id;
    else
      return erreur(_("Le champ fourni pour le topic_id n'est pas un entier positif"));


  if (!empty($conditions->ordre))
      $ordre="\nORDER BY $conditions->ordre";

  if ( !empty($conditions->conditions_utilisation) )
    if (in_array($conditions->conditions_utilisation, array('ouverture', 'fermeture', 'cle_a_recuperer', 'detruit')))
      $conditions_sql.="\n\tAND points.conditions_utilisation = '$conditions->conditions_utilisation'";
    else
      return erreur(sprintf(_("On nous a demandé les points avec '%s' ce qui est inexistant ou signe d'un bug"), htmlspecialchars($conditions->conditions_utilisation)));

  if (!empty($conditions->depuis))
    $conditions_sql.="\n\tAND points.date_modification_fiche > to_timestamp($conditions->depuis)";

  // CLUSTERISATION AU NIVEAU DU SERVEUR
  if (!empty($conditions->cluster))
    if ( $conditions->cluster &&
      !$tables_en_plus && empty($conditions->avec_liste_polygones) ) // Si on croise avec un polygone ou autre, on ne clusterise pas car il y aura moins de points et ça évite une requete compliquée :)
    {
    // Groupage des points dans des carrés de <cluster> degrés de latitude et longitude
    $query_clusters="
      SELECT count(*) AS nb_points, min(id_point) AS id_point, min(ST_AsGeoJSON(geom)) AS geojson,
        round(ST_X(geom)/{$conditions->cluster}) AS cluster_lon, round(ST_Y(geom)/{$conditions->cluster}) AS cluster_lat
      FROM points
      WHERE true $conditions_sql
      GROUP BY cluster_lon, cluster_lat
      $limite
    ";
    if ( ! ($res_clusters = $pdo->query($query_clusters)) )
      return erreur(_("Une erreur sur la requête est survenue"),$query_clusters);
    $points_isoles = [];

    while ( $raw = $res_clusters->fetch() )
      if ( $raw->nb_points > 1 ) // S'il y a plusieurs points dans le carré
      {
        // On fabrique un "point" de type "cluster" (cercle bleu avec un nombre dedans)
        $raw->nom = $raw->nb_points.' points';

        // Comme openlayers réclame un id pour gérer son affichage,
        // on calcule un id virtuel à partir des limites du cluster
        $raw->id_point = intval($raw->cluster_lon + ($raw->cluster_lat + 1000) * 2000);

        // Et on l'enregistre dans la liste des points
        $points[$raw->id_point] = $raw;
      }
      elseif ( $raw->nb_points == 1 ) // S'il n'y a qu'un point dans le carré
      {
        // On n'en fait pas un cluster et on le traitera plus tard comme un point normal
        $points_isoles[] = $raw->id_point;
      }

    if ( !count($points_isoles) ) // S'il n'y a pas de points isolés, c'est tout !
      return $points;

    // Sinon, on change le scope des points qu'il reste à traiter
    $conditions_sql.="\n\tAND id_point IN (".implode(',',$points_isoles).")";
  }

  // Si on veut la liste des polygones de chaque point (avec_liste_polygones), on calcule d'abord ici la liste des
  // ids des points concernés par tous les critères ci-dessus (petite requête, sans la coûteuse jointure polygones),
  // puis on ne fait cette jointure que sur ces ids précis juste après. Voir le commentaire plus haut, à l'endroit
  // où $conditions->avec_liste_polygones est testé pour la première fois, pour le contexte de ce changement.
  if (!empty($conditions->avec_liste_polygones))
  {
    $query_ids="
      SELECT points.id_point
      FROM
        type_precision_gps,point_type, points LEFT join phpbb3_users on points.id_moderateur = phpbb3_users.user_id $tables_en_plus
      WHERE
        points.id_type_precision_gps=type_precision_gps.id_type_precision_gps
        AND points.id_point_type=point_type.id_point_type
        $conditions_sql
      $ordre
      $limite
    ";
    if ( ! ($res_ids = $pdo->query($query_ids)))
      return erreur(_("Une erreur sur la requête est survenue"),$query_ids);

    $ids_points_trouves=[];
    while ($raw=$res_ids->fetch())
      $ids_points_trouves[]=$raw->id_point;

    if (!count($ids_points_trouves)) // Rien ne correspond aux critères, inutile d'aller plus loin
      return $points;

    // On restreint la suite à ces points précis, et c'est seulement maintenant qu'on fait la jointure polygones,
    // sur cette liste déjà bornée par $limite (donc plus besoin d'une LIMIT ni d'un multiplicateur empirique dessus)
    $conditions_sql="\n\tAND points.id_point IN (".implode(',',$ids_points_trouves).")";
    $tables_en_plus=" LEFT JOIN polygones polygones2 ON ST_Within(points.geom,polygones2.geom) LEFT JOIN polygone_type ON polygones2.id_polygone_type=polygone_type.id_polygone_type";
    // 2026-09 sly : points.id_point en départage systématique, sinon 2 points de même nom (ou même date, etc. selon
    // le tri demandé) voient leurs lignes de polygones s'entrelacer au lieu de rester groupées par point - la boucle
    // PHP plus bas suppose que toutes les lignes d'un même point se suivent, et compte alors à tort plusieurs
    // "nouveaux points" pour un seul, ce qui consomme des crédits en trop sur $conditions->limite (bug trouvé en
    // testant "bel" sur la prod : "abri du Belvédère" existe 2 fois, leurs lignes entrelacées coûtaient 10 crédits
    // au lieu de 2)
    $ordre.=",points.id_point";
    if (!empty($conditions->ordre_polygone)) // départage de l'ordre des polygones d'un même point, pertinent seulement maintenant que la jointure existe
      $ordre.=",".$conditions->ordre_polygone;
    $limite="";
  }

  $query_points="
    SELECT points.*,
      ST_AsGeoJSON(points.geom,5) AS geojson,
      type_precision_gps.*,
      point_type.*,COALESCE(phpbb3_users.username,points.nom_createur) as nom_createur,
      ST_X(points.geom) as longitude,ST_Y(points.geom) as latitude,
      extract('epoch' from points.date_derniere_modification) as date_modif_timestamp,
      extract('epoch' from points.date_creation) as date_creation_timestamp
      $select_distance
      $champs_polygones
      $champs_en_plus
    FROM
      type_precision_gps,point_type, points LEFT join phpbb3_users on points.id_moderateur = phpbb3_users.user_id $tables_en_plus
    WHERE
      points.id_type_precision_gps=type_precision_gps.id_type_precision_gps
      AND points.id_point_type=point_type.id_point_type
      $conditions_sql
    $ordre
    $limite
  ";
  if ( ! ($res = $pdo->query($query_points)))
    return erreur(_("Une erreur sur la requête est survenue"),$query_points);

  // Constuisons maintenant la liste des points demandés avec toutes les informations sur chacun d'eux
  // Depuis 12/2024 On sort maintenant tous les polygones auxquels les points appartiennent chaque point peut sortir plusieurs fois, il faut en tenir compte.
  $id_point_deja_fait=0;
  $nouveau_point=true;
  $nombre_point_deja_recuperes=0;
  while ($point = $res->fetch())
  {
    // on attaque un nouveau point
    if ($id_point_deja_fait != $point->id_point)
    {
      $point_final=$point;
      $nombre_point_deja_recuperes++;
      if (!empty($conditions->limite))
        if ($nombre_point_deja_recuperes > $conditions->limite) // On dépasse le nombre de point qu'on avait demandé, on s'arrête là
          break;

      $polygone = new stdClass;
      // On enlève les propriétés du polygone (si elle existe), car on les veut dans un sous array
      if (!empty($conditions->avec_liste_polygones))
      {
        foreach (array_merge($proprietes_interessantes_polygones,$proprietes_interessantes_type_polygones,['nom_affiche']) as $propriete)
        {
          $polygone->$propriete = $point->$propriete;
          unset($point_final->$propriete);
        }
        $point_final->polygones[]=$polygone;
      }

      // Dom 01/2026 : factorisation de controlleurs/point.php & controlleurs/api/point.php
      // Formatage des propriétés d'un point
      $properties = new stdClass();

      $properties->id = $point->id_point;
      $properties->nom = mb_ucfirst($point->nom);
      $properties->lien = lien_point($point);

      $properties->type = [
        'id' => $point->id_point_type,
        'valeur' => $point->nom_type,
        'icone' => choix_icone($point),
      ];
      $properties->article = [
        'demonstratif' => $point->article_demonstratif,
        'defini' => $point->article_defini,
        'partitif' => $point->article_partitif_point_type,
      ];
      $properties->coord = [
        'alt' => $point->altitude,
        'long' => $point->longitude,
        'lat' => $point->latitude,
        'precision' => [
          'nom' => $point->nom_precision_gps,
          'type' => $point->id_type_precision_gps,
        ],
      ];

      // Symbole Garmin
      switch ($point->conditions_utilisation)
      {
        case 'fermeture':
        case 'detruit':
          $properties->sym = "Crossing";
          break;
        case 'cle_a_recuperer': // TODO : trouver un symbole
        default:
          $properties->sym = $point->symbole;
      }

      if (!empty($conditions->avec_infos_creation)) // Conditionnel car couteux en temps
      {
        $properties->date = [
          'creation' => $point->date_creation,
          'derniere_modif' => $point->date_derniere_modification,
        ];
      }

      if (!empty($conditions->avec_infos_fiche))
      {
        $properties->etat = [
          'nom' => 'Etat', //TODO : $point->equivalent_etat ???
          'valeur' => texte_non_ouverte($point),
          'id' => $point->conditions_utilisation,
        ];
        $properties->proprio = [
          'nom' => $point->equivalent_proprio,
          'valeur' => $point->proprietaires,
        ];
        $properties->places = [
          'nom' => $point->equivalent_places,
          'valeur' => $point->places,
        ];
        $properties->remarque = [
          'nom' => 'Remarque',
          'valeur' => $point->remarques,
        ];
        $properties->acces = [
          'nom' => 'Accès',
          'valeur' => $point->acces,
        ];
      }

      $point_final->properties = $properties; // Pour optimiser le temps du calcul

      // Dom 01/2026 : simplifié et transféré depuis controlleurs/point.php pour pouvoir être utilisé dans l'API
      // Formatage des informations complèmentaires
      if (!empty($conditions->avec_infos_complementaires))
      {
        $champs=array_merge($config_wri['champs_entier_ou_sait_pas_points'],$config_wri['champs_trinaires_points']);
        $point_final->infos_complementaires = [];

        foreach ($champs as $champ)
        {
          $champ_equivalent = "equivalent_$champ";
          // Si ce champs est vide, c'est que cet élément ne s'applique pas à ce type de point (exemple: une cheminée pour un abri naturel)
          if ($point->$champ_equivalent!="")
          {
            $val = [
              'nom' => $point->$champ_equivalent,
            ];
            switch ($champ)
            {
              case 'places_matelas' : case 'places' :
                if($point->$champ === NULL )
                  $val['valeur'] = 'Inconnu';
                else
                  $val['valeur'] = $val['nb'] = $point->$champ;
                break;

              default: // Pour tous les boolééns restant
                if($point->$champ === TRUE)
                  $val['valeur'] = 'Oui';
                if($point->$champ === FALSE)
                  $val['valeur'] = 'Non';
                if($point->$champ === NULL)
                  $val['valeur'] = 'Inconnu';
                break;
            }
            if(count($val) > 1)
              $point_final->infos_complementaires[$champ]=$val;
          }
          unset($val);
        }
      }

      //  phpBB intègre un nom d'utilisateur dans sa base après avoir passé un htmlentities pour les users connectés, je réalise l'opération inverse
      if (!empty($point->id_moderateur) and !empty($point->nom_createur) )
        $point->nom_createur=html_entity_decode($point->nom_createur);
    }
    elseif (est_entier_positif($point->id_polygone))
    {
      // si c'est toujours le même id_point, alors c'est toujours le même point, on ne fait qu'ajouter le polygone à l'array
      $polygone = new stdClass;
      foreach (array_merge($proprietes_interessantes_polygones,$proprietes_interessantes_type_polygones,['nom_affiche']) as $propriete)
        $polygone->$propriete = $point->$propriete;
      $point_final->polygones[]=$polygone;
    }

    // Ici, petite particularité sur les points cachés, par défaut, on ne veut pas les renvoyer, mais on veut quand
    // même, si un seul a été demandé, pouvoir dire qu'il est caché (du public) ce qui est différent d'inexistant dans la base. On va donc le chercher en base mais on renvoi un message erreur s'il est en caché
    // 2026-09 sly : $id_point_deja_fait doit être mis à jour même si ce point est cache et donc pas ajouté à $points,
    // sinon (bug trouvé en testant le correctif de recherche par nom sur la prod) chacune de ses lignes suivantes
    // (une par polygone d'appartenance) est reprise à tort pour un nouveau point, et consomme un crédit sur la
    // limite demandée à chaque fois au lieu d'une seule (un point caché appartenant à N polygones coûtait N crédits)
    if (!$point->cache or !empty($conditions->avec_points_caches)) // On renvoi ce point, soit il n'est pas caché, soit on a demandé aussi les points cachés
      $points[$point->id_point]=$point_final;
    elseif ( !empty($conditions->ids_points) and is_numeric($conditions->ids_points)) // on avait spécifiquement demandé un point mais il est caché on retourne un message d'erreur
      return erreur(sprintf(_("Ce point d'id %s a existé par le passé sur ce site, mais seul un modérateur peut retrouver son historique"), $conditions->ids_points));
    $id_point_deja_fait=$point->id_point;
  }
  return $points;
}

/*****************************************************
Cette fonction retourne sous la forme d'un object
toutes les caractéristiques d'un point
Voir a_lire.txt annexe 1 dans ressources pour voir un example d'élément

on accède sous la forme :
$infos_point->champ
un array est disponible sous la forme
$infos_point->polygones[$i]->champ
( polygones triés par importance pays>département>massif>carte>parc
pour obtenir la liste des polygones auquels ce point appartient

FIXME: je pense que presque rien ne justifie l'existence de cette fonction qui fait la même chose que celle avant. C'est juste pour l'historique.

FIXME: 2022 Et en plus, j'arrête pas d'ajouter des paramètres, on va finir par passer un tableau d'options ! ce que je voulais éviter en faisant la fonction précédente

*****************************************************/
function infos_point($id_point,$meme_si_cache=False,$avec_polygones=True, $meme_si_modele=False)
{
  // inutile de faire tout deux fois, j'utilise la fonction plus haut pour n'en récupérer qu'un
  global $config_wri,$pdo;

  // Sans id, infos_points() ne filtrerait rien et renverrait tous les points
  if (!est_entier_positif($id_point))
    return erreur(_("Identifiant de point invalide"));

  $conditions = new stdClass;
  $conditions->ids_points=$id_point;

  if ($avec_polygones)
    $conditions->avec_liste_polygones=True;

  if ($meme_si_modele)
    $conditions->modele='avec';

  if ($meme_si_cache)
    $conditions->avec_points_caches=True;

  $conditions->avec_infos_complementaires=True;
  $conditions->avec_infos_fiche=True;

  // récupération des infos du point
  $points=infos_points($conditions);

  // Requête impossible à executer
  if (!empty($points->erreur))
    return erreur($points->message);

  if (count($points)==0)
    return erreur(sprintf(_("Le numéro de point demandé %s est introuvable dans notre base"), $id_point));

  if (count($points)>1)
    return erreur(_("Ben ça alors ? on a récupéré plus que 1 point, pas prévu..."));

  // Comme il n'y a qu'un élément, on le prend
  $point=reset($points);

  return $point;
}
/******************************************************************************************************************************
Lien plus simple à utiliser maintenant ! sur la base de l'objet point "habituel" et plus rapide que celui du dessous
car requête de moins
*******************************************************************************************************************************/
// "ce refuge gardé", "cette cabane non gardée" : le français accorde le démonstratif, l'anglais dit "this alpine hut"
function ce_type_de_point($point)
{
  global $config_wri;
  if ($config_wri['langue_courante']=='fr')
    return $point->article_demonstratif.' '.$point->nom_type;
  return sprintf(_("ce %s"), _($point->nom_type));
}

function lien_point($point,$lien_local=false,$langue=null)
{
  global $config_wri;
  // $langue : null = langue de la page courante ; 'fr' ou 'en' pour faire le lien vers l'autre version
  $suffixe_langue = ($langue===null) ? $config_wri['url_suffixe_langue'] : (($langue==='fr') ? '' : $langue.'/');

  if (isset($_SERVER['HTTPS']))
      $schema="https";
  else
      $schema="http";

  if ($lien_local)
      $url_complete="/";
  else
      $url_complete="$schema://".$config_wri['nom_hote']."/";

   return $url_complete."point/$point->id_point/".replace_url($point->nom_type)."/".replace_url($point->nom)."/".$suffixe_langue;
}


// Par choix, la notion d'utilisabilité dans la base est enregistrée en un seul champ pour tous les cas
// (détruite, fermée, ouverte, besoin de récupérer la clé) car ces états sont exclusifs. Moralité, je ne peux utilise le système qui détermine tout seul
// le texte en utilisant la table point_type, donc en dur dans le code
// Pour les points d'eau, on va aussi gérer le cas intermitent
function texte_non_ouverte($point)
{
    global $config_wri;
  //Si elle/il est fermé, on l'indique directement en haut en rouge
  switch ($point->conditions_utilisation)
  {
    case 'cle_a_recuperer':
      return $point->equivalent_ouverture_contact_prealable;
    case 'intermittent':
      return "Débit intermittent"; // avec un peu moins de flemme, je pourrait mettre ce texte dans la table point_type comme les autres
    case 'detruit':
      if ($point->id_point_type==$config_wri['id_cabane_non_gardee'])
        return "Détruite"; // avec un peu moins de flemme, je pourrait mettre ce texte dans la table point_type comme les autres
      else
        return "Détruit"; // avec un peu moins de flemme, je pourrait mettre ce texte dans la table point_type comme les autres
    case 'fermeture':
      return $point->equivalent_conditions_utilisation;

    default:
      return ""; // tous les autres cas, normalement on arrive pas la
  }
}

//**********************************************************************************************
// Récupère le dernier post sur un forum d'un point
// JMB : je rajoute les first et last topic, apparement, si egaux, alors le topicest vide
// on affiche les commentaires+photos en plus
function infos_point_forum ($point)
{
  global $config_wri,$pdo;
  $result = array();

  if (!est_entier_positif($point->topic_id))
    return erreur(sprintf(_("Le point passé n'a pas d'id valide ou existant sur le forum, reçu : %s"), $point->topic_id ?? ''));
  // Multi-langue : traduction du message dans la langue de la page, seulement si elle correspond au texte actuel
  $q="SELECT p.*,t.texte AS texte_traduit
    FROM phpbb3_posts p
    LEFT JOIN traductions t ON t.type_objet='post_forum' AND t.id_objet=p.post_id AND t.cle_objet='' AND t.champ='texte'
      AND t.langue=".$pdo->quote($config_wri['langue_courante'])." AND t.hash_source=md5(p.post_text)
    WHERE p.topic_id = $point->topic_id
      AND p.post_visibility = 1
    ORDER BY p.post_time DESC";
  $r = $pdo->query($q);
  if (!$r) return erreur(_("Erreur sur la requête SQL"),"$q en erreur");

  while ( $res = $r->fetch() )
  {
    $res->post_text = purge_phpbb_post_text($res->texte_traduit ?? $res->post_text);

    // Limite la longueur du texte
    if (strlen ($res->post_text) > $config_wri['point_posts_lon_max_text'])
      $res->post_text = substr ($res->post_text,0,$config_wri['point_posts_lon_max_text']).'&nbsp;<b> . . .</b>';

    $res->date_humaine=date_format_francais($res->post_time);

    if (strlen($res->post_text)) { // Elimine le premier post généré automatiquement lors de la création du point
      if (count($result) == $config_wri['point_posts_nb_max_post']) {
        $res->date_humaine = _('. . . voir les autres.');
        $res->post_text = '';
      }
      if (count($result) <= $config_wri['point_posts_nb_max_post']) // Elimine le premier post généré automatiquement lors de la création du point
        $result[] = $res;
    }
  }

  return $result;
}

/********************************************************
Fonction qui permet, en fonction de l'object $point passé en paramêtre la mise à jour OU la création si :
$point->id_point=="" ou not set
Les autres champ, classiques, comme la sortie de la fonction infos_point($id_point) servirons pour la création ou la mise à jour.
Le minimum vital est que $point->nom ne soit pas vide et que les coordonées latitude et longitude soient données
tout est facultatif (ou presque) mais si :
$point->champ est vide ("") il sera remis à zéro
si
$point->champ n'existe pas (isset()=FALSE on y touche pas)
sly 02/11/2008
jmb 17/02/13 PDO + ca deconne
Le retour de cette fonction et l'id du point (qu'il soit créé ou modifié)
Si une erreur grave survient, rien n'est fait et un retour par la fonction erreur() est fait.

********************************************************/

function modification_ajout_point($point,$id_utilisateur_qui_modifie=0)
{
  global $config_wri,$pdo;

  // Le formulaire ne transmet pas le flag modele : pour une modification on le lit dans la fiche actuelle (réutilisée plus bas)
  if ( !empty($point->id_point) )
  {
    $point_avant = infos_point($point->id_point,true,false,true);
    if (isset($point_avant->erreur) and $point_avant->erreur) // oulla on nous demande une modif mais il n'existe pas ?
      return erreur(sprintf(_("Erreur de modification du point : %s"), $point_avant->message));
  }

  $est_modele = !empty($point->modele) || !empty($point_avant->modele);
  
  // désolé, le nom du point ne peut être vide, unset ou juste des espaces (sauf s'il s'agit d'un modèle)
  if ( empty(trim($point->nom ?? "")) and !$est_modele )
    return erreur(_("Le nom ne peut être vide"));
  if ( preg_match("/[\<\>\]\[\;]/",$point->nom) )
    return erreur(_("Le nom contient un des caractères non autorisé suivant : [ ] < > ;"));

  // On met à jour la date de dernière modification. PGSQL peut le faire, avec un trigger..
  $champs_sql['date_derniere_modification'] = 'NOW()';
  $champs_sql['date_modification_fiche'] = 'NOW()';

  /********* On ne peut plus créer de cabane autour d'une cabane cachée *************/
  if (in_array($point->id_point_type,array($config_wri['id_cabane_non_gardee'],$config_wri['id_batiment_a_investiguer'])))
  {
    $distance = $config_wri['defaut_max_distance_cabane_cachee'] * 3;
    $q="SELECT id_point, nom
      FROM points
      WHERE cache = true AND
        id_point <> ".(int)($point->id_point??0)." AND
        ST_DWithin(geom, ST_GeomFromGeoJSON(".$pdo->quote($point->geojson)."), $distance, false)
      LIMIT 1";

    $r = $pdo->query($q);
    if (!$r)
      return erreur(_("Erreur sur la requête SQL"),"$q en erreur");

    if ( $res = $r->fetch() )
      return erreur(sprintf(_("L'emplacement de <a href='/point/%s'>\"%s\"</a> et ses alentours sont privés.<br/> On ne peut pas y référencer de cabane.<br/> Voir : <a href=\"%s\">Définition d'une cabane non gardée</a>.<br/> Laissez-nous un message sur le forum si vous souhaitez en discuter.<br/>"),
        $res->id_point, $res->nom, (function_exists('lien_wiki') ? lien_wiki('fiche-cabane-non-gardee') : $config_wri['base_wiki'].'fiche-cabane-non-gardee')));
  }

  /********* les coordonnées du point *************/
  if (empty($point->geojson)) { // Plus besoin de faire ces vérifs avec le nouveau format geojson
  // désolé, les coordonnées ne peuvent être vide ou non numérique
  if (empty($point->latitude) or !is_numeric($point->latitude))
    return erreur(sprintf(_("La latitude du point doit être au format degré décimaux, par exemple : 45.789, la valeur reçue est : %s"), $point->latitude));
  if (empty($point->latitude) or !is_numeric($point->longitude))
    return erreur(sprintf(_("La longitude du point doit être au format degré décimaux, par exemple : 45.789, la valeur reçue est : %s"), $point->longitude));

  if ($point->latitude>90 or $point->latitude<-90)
    return erreur(_("La latitude du point doit être comprise entre -90 et 90 (degrés)"));
  if ($point->longitude>180 or $point->longitude<-180)
    return erreur(_("La longitude du point doit être comprise entre -180 et 180 (degrés)"));
  }
  // si aucune précision gps, on les suppose approximatives
  if (empty($point->id_type_precision_gps))
    $point->id_type_precision_gps=$config_wri['id_coordonees_gps_approximative'];

  // si aucune altitude, on la suppose à 0
  if (!isset($point->altitude))
    $point->altitude=0;
  // On a bien reçu une altitude, mais ça n'est pas un entier positif ou nul (les cabanes sous marines ne sont pas encore acceptées !)
  // On accepte spécifiquement 0 (non car cela est possible au raz de mer, quoi que ? mais car c'est la valeur par défaut des modèles, permettant de détecter un oubli de changement)
  if (!(est_entier_positif($point->altitude) or $point->altitude==0))
    return erreur(sprintf(_("L'altitude du point doit être un nombre entier positif ou nul, reçu : %s"), $point->altitude));

  //On a bien reçu une altitude, mais c'est une valeur vraiment improbable
  if ($point->altitude>8848)
    return erreur(sprintf(_("%sm comme altitude du point, c'est plus que l'Everest, vous avez dû vous tromper ?"), $point->altitude));

  if (!empty($point->geojson))
    $champs_sql['geom']="ST_SetSRID(ST_GeomFromGeoJSON(".$pdo->quote($point->geojson)."), 4326)";

  foreach ($config_wri['champs_entier_ou_sait_pas_points'] as $a_tester)
    if (!empty($point->$a_tester))
      if ( !(est_entier_positif($point->$a_tester) or $point->$a_tester=="ne_sait_pas") )
        return erreur(sprintf(_("Le nombre de %s doit être un entier supérieur ou égal à 0, reçu : '%s'"), $a_tester, $point->$a_tester));
  //d($point->places_matelas);
  if (isset($point->places_matelas) and empty($point->places_matelas)) // La valeur a été mise à vide, ça veut dire qu'on veut l'annuler, pas l'ignorer, bon, il pourrait pas mettre 0 dans la case non ?
    $point->places_matelas=0;
  if (isset($point->places) and empty($point->places)) // La valeur a été mise à vide, ça veut dire qu'on veut l'annuler, pas l'ignorer, bon, il pourrait pas mettre 0 dans la case non ?
    $point->places=0;
/********* Préparation des champs à mettre à jour, tous ceux qui sont dans $point->xx ET dans $config_wri['champs_simples_points'] *************/
// champ ou il faut juste un set=nouvelle_valeur

  foreach ($config_wri['champs_simples_points'] as $champ)
    if (isset($point->$champ))
      if($point->$champ  === "ne_sait_pas") // cas spécial qui vient directement du formulaire avec la coche "Ne sait pas"
        $champs_sql[$champ]= "NULL";
      elseif (is_string($point->$champ))
        $champs_sql[$champ]=$pdo->quote($point->$champ);
      elseif ($point->$champ === false)
        $champs_sql[$champ]="'f'";
      elseif ($point->$champ === true)
        $champs_sql[$champ]="'t'";
      else
        $champs_sql[$champ]=$point->$champ;

  if ( !empty($point->id_point) )  // update
  {
    $query_finale=requete_modification_ou_ajout_generique('points',$champs_sql,'update','id_point',$point->id_point);

    if (!$pdo->exec($query_finale))
      return erreur(_("La requête SQL est en erreur, mais nous ne savons pas pourquoi, prévenez nous sur le forum, vous avez trouvé un bug !"),$query_finale);

    /********* Renommage du titre "topic point" dans le forum refuges si le nom de la fiche change, sauf s'il s'agit d'un modèle, qui n'a pas de sujet dans le forum, en réalité, on pourrait uniformiser et leur laisser un forum, ça ne poserait aucun problème, mais des modérateurs s'en sont trouvé étonné et on voulu bien faire, et on supprimé les forum en question, créant finalement un bug, alors, en 2020 j'ai décidé de ne plus avoir de forum pour les modèles *************/
    if (!$point_avant->modele and $point_avant->nom!=$point->nom)
      forum_submit_post ([
        'action' => 'edit',
        'post_edit_reason' => 'Le nom de la fiche a été changée, le titre du forum change aussi. Il était '.mb_ucfirst($point_avant->nom),
        'post_edit_user' => $id_utilisateur_qui_modifie, // En cas de modification, cet id servira dans le log de modération pour dire qui a modifié la fiche, ça rassure Pascal 74
        'user_id' => $id_utilisateur_qui_modifie, // En cas de modification, cet id servira dans le log de modération pour dire qui a modifié la fiche, ça rassure Pascal 74
        'topic_id' => $point->topic_id,
        'topic_title' => mb_ucfirst($point->nom),
        'post_time' => '', // sly : ça ressemble à une magouille, mais si post_time est vide, alors lors d'une modif du post le code de phpBB va prendre la date actuelle comme date de modification. Oui, moi non plus je n'ai pas compris, mais c'est ce que fait le code de submit_post. Si on ne l'avait pas passé, alors il aurait pris la date actuelle du post comme date de modif.
      ]);
    historisation_modification($point_avant,$point,'modification point',$id_utilisateur_qui_modifie);
  }
  else  // INSERT
  {
    $id_moderateur = $point->id_moderateur ?? 0;
    // On appelle la fonction du forum qui crée un topic dans le forum refuges
    $r = forum_submit_post ([
      'action' => 'post',
      'forum_id' => $config_wri['forum_refuges'],
      'topic_title' => mb_ucfirst($point->nom),
      'topic_poster' => $id_moderateur, // Vaut 0 si c'est un anonyme, sinon l'id de la personne connectée
    ]);
    if (!$r['topic_id'])
      return erreur(_("Erreur création forum point")."<br/>".var_export($r,true));

    $champs_sql['topic_id'] = $r['topic_id']; // On note le topic_id dans la table point pour faire le lien
    $query_finale=requete_modification_ou_ajout_generique('points',$champs_sql,'insert');
    if (!$pdo->exec($query_finale))
      return erreur(_("Requête en erreur (développeurs: activer le mode debug pour comprendre pourquoi)"),$query_finale);

    $point->id_point = $pdo->lastInsertId();

    // Hook ext/RefugesInfo/trace pour metre à jour la trace du forum avec id_point
    global $phpbb_dispatcher;
    $mode = 'Ajout point';
    $data = [
      'id_point' => $point->id_point,
      'topic_id' => $r['topic_id'],
    ];
    $vars = [
      'data',
    ];
    extract($phpbb_dispatcher->trigger_event('refugesinfo.ajout_point', compact($vars)));

    historisation_modification(null,$point,'creation point',$id_moderateur);
  }

  // on retourne l'id du point (surtout utile si création)
  return $point->id_point;
}
/*******************************************************
* on lui passe un objet $point et ça supprime tout proprement
* commentaires, photos, forum, messages du forum?, point
*******************************************************/
function suppression_point($point,$id_utilisateur_qui_supprime=0)
{
  global $config_wri,$pdo;
  $conditions = new stdClass;
  // On vérifie que le $point passé existe bien dans notre base, qu'il a donc un id et que cela correspond bien à un seul point
  // toujours présent, sinon, on ne tente rien
  $point_test=infos_point($point->id_point??0,True);
  if (!empty($point_test->erreur))
    return erreur($point_test->message);

  $conditions->ids_points=$point->id_point;
  $commentaires_a_supprimer=infos_commentaires($conditions);
  if (isset($commentaires_a_supprimer))
    foreach ($commentaires_a_supprimer as  $commentaire_a_supprimer)
      suppression_commentaire($commentaire_a_supprimer);

  // On appelle la fonction du forum qui supprime un topic
  // FIXME: on pourrait analyser le retour d'erreur et afficher un message du genre "Note: le forum était inexistant, suppression comme demandé de la fiche"
  forum_delete_topic ($point->topic_id);

  // supp le point de toute façon, même si le forum n'avait pas de topic par exemple
  $pdo->exec("DELETE FROM points WHERE id_point=$point->id_point");
  // Les traductions automatiques des champs de la fiche n'ont plus de source
  supprime_traductions_point($point);

  historisation_modification($point_test,null,'suppression point',$id_utilisateur_qui_supprime);

  return ok(_("La fiche du point, les commentaires, les photos et la zone forum ont bien été supprimés"));
}

/*******************************************************
Cette fonction change la date_modification_fiche créées,
modifiées ou dont un commentaire à évolué
*******************************************************/
function touch_fiches($commentaire, $commentaire_avant_modification=null)
{
  global $pdo;

  if (empty($commentaire_avant_modification) || $commentaire->id_point == $commentaire_avant_modification->id_point)
    $condition = "= $commentaire->id_point";
  else
    $condition = "IN ($commentaire->id_point, $commentaire_avant_modification->id_point)";

  $query_modif_fiche = "UPDATE points SET date_modification_fiche=NOW() WHERE id_point $condition";

  if (!$pdo->exec($query_modif_fiche))
    return erreur(_("Erreur sur la requête SQL"), $query_modif_fiche);
}

/*******************************************************
Cette fonction retourne le nom de l'icone (sans le chemin ni l'extention)
de l'icone à utiliser sur une carte de refuges.info

Attention !! L'ordre des if est important, une cabane non utilisable  même si elle a un moyen de chauffage ben il faut bien
indiquer d'abord qu'elle est inutilisable
La nouvelle syntaxe du nom peut être visible dans /images/icones/index.php elle permet d'être dynamique pour générer un grand nombre d'icônes semblables

*******************************************************/
function choix_icone($point)
{
  global $config_wri;

  // conversion de nos types de points vers une icône de base
  $nom_icone=$config_wri['correspondance_type_icone'][replace_url($point->nom_type)] ?? '';

  // Une icone de base dédiée pour les cabanes dont il manque un mur
  if ( $point->manque_un_mur and $point->id_point_type==$config_wri['id_cabane_non_gardee'] )
    $nom_icone="cabane_manqueunmur";

  // Bâtiment à investiguer fermé : icône de base dédiée sans le "?" et on peut lui ajouter les attributs ensuite, dont la croix
  if ( $point->id_point_type==$config_wri['id_batiment_a_investiguer'] and $point->conditions_utilisation=="fermeture" )
    $nom_icone="cabane_white_black";
  
  /* options qui s'ajoutent */
  if ( $point->id_point_type==$config_wri['id_cabane_non_gardee'] and isset($point->places) and $point->places==0 ) // places NULL = inconnu, pas zéro
    $nom_icone.="_a48";

  if ( ($point->cheminee or $point->poele) and $point->id_point_type==$config_wri['id_cabane_non_gardee'] )
    $nom_icone.="_feu";

  if ( $point->eau_a_proximite )
    $nom_icone.="_eau";

  // il faut une clé pour rentrer dans cette cabane
  if ( $point->conditions_utilisation=='cle_a_recuperer' and in_array($point->id_point_type,$config_wri['tout_type_refuge']) )
    $nom_icone.="_cle";

  // N'importe quoi d'inutilisable, on ajoute la croix noire
  elseif ( $point->conditions_utilisation=="fermeture" or $point->conditions_utilisation=="detruit" )
    $nom_icone.="_x";

  // Pour les points d'eau intermittents
  if ( $point->conditions_utilisation=="intermittent" and $point->id_point_type==$config_wri['id_point_d_eau'] )
    $nom_icone.="_a63.8.21";

  return $nom_icone;
}

/********************************************************
Fonction qui calcul la distance entre deux points gps
Retourne la distance en metres entre deux points gps dont les coordonnées sont données
( earth's circumference is 40030 Km long, divided in 360 degrees, that's 111190 )
********************************************************/
function calcul_distance_gps($lat1,$lon1,$lat2,$lon2)
{
  if ($lat1==$lat2 && $lon1==$lon2) return 0;
  $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($lon1-$lon2));
  $dist = acos($dist);
  $dist = rad2deg($dist);
  //debug("dist($lat1,$lon1,$lat2,$lon2)=$dist");
  if ($dist>0) return $dist * 111190;
  return 0;
}
/********************************************************
Fonction qui calcul la distance entre deux points GPS de notre base
********************************************************/
function calcul_distance_points($point1,$point2)
{
  return calcul_distance_gps($point1->latitude,$point1->longitude,$point2->latitude,$point2->longitude);
}

# Import des refuges italiens d'italmap.info

## Origine

Liste de refuges du Piémont fournie par Franc_italie, auteur du site https://italmap.info, qui l'a constituée
en recoupant des sources publiques et en vérifiant positions et altitudes (il n'a pas visité chaque refuge).
Il a accepté la publication sous licence CC BY-SA 2.0.
Discussion : https://www.refuges.info/forum/viewtopic.php?t=17177

## Où on en est (13/12/2026)

Lot pilote de 20 fiches importé en production (points 12213 à 12232), tirées au sort parmi les lignes
importables (graine 20261213). Le reste de la liste attend la relecture de ce lot.

## Règles de l'import

- Lot pilote de 20 fiches, puis la suite après relecture.
- Écartés à la relecture : accès réservé, local d'hiver d'un refuge listé à part, abri sous roche sans nom propre
  (« Barma », « Riparo naturale »).
- Un refuge déjà présent n'est pas importé : hébergement existant à moins de 100 m. Entre 100 et 600 m,
  ou si un nom proche existe à moins de 2 km, la ligne est à vérifier à la main.
- Les fiches sont créées avec la fonction du site `modification_ajout_point` (sujet du forum compris).
- Modérateur des fiches : Franc_italie. Précision des coordonnées : approximative.
- Les noms et les textes restent en italien ; la traduction automatique fait le reste.
- Catégorie : « refuge gardé » seulement si la liste signale un local accessible hors gardiennage.
  Un refuge gardé sans cette mention reste à qualifier (ce peut être un gîte d'étape).
  « Bivacco », « non gestito » ou « cabane » donnent une cabane non gardée.
- Non importés : fiches annoncées fermées ou détruites, doublons dans la liste, catégorie indéterminée.
- L'altitude et la capacité, qui ont leur champ, sont retirées du texte des remarques.
  La capacité du local d'hiver y reste.
- Le lien fourni est placé après « Per maggiori informazioni: » (ce n'est pas toujours un site officiel),
  le lien Wikipédia à la fin des remarques.

## Fichiers

- `refugesinfo_piemonte.ods` : le fichier source reçu de Franc_italie, tel quel. Attention, `xcord` y est la
  latitude et `ycord` la longitude.
- `liste_complete.csv` : une ligne par lieu de la liste (494). La colonne `cas` vaut :
  - `déjà importé` (20) ;
  - `importable` (116) ;
  - `catégorie à préciser` (226) ;
  - `à vérifier manuellement` (21) ;
  - `doublon de notre base` (103) ;
  - `écarté` (8) : fermé ou détruit, local d'hiver d'un refuge, accès réservé.

  `id_source` est l'identifiant dans la liste de Franc_italie, `id_refuges` le point refuges.info
  importé, ou trouvé à proximité (correspondance par distance ou par nom, donc à confirmer).
  C'est l'état au 13/12/2026.
- `journal_import_refuges.csv` : une ligne par fiche créée, avec
  `id_source` et `id_refuges`. C'est la référence pour mettre à jour ou retrouver les fiches de cet import.
- `simulation.py` : classe la liste et prépare un lot, sans rien écrire sur le site.
  `python3 simulation.py refugesinfo_piemonte.ods points.csv`, où `points.csv` est un export de la base
  (colonnes `id_point, nom, id_point_type, altitude, lat, lon, cache, modele` de la zone). Cet export
  contient des coordonnées cachées : ne pas le mettre dans le dépôt.
- `importer.php` : crée les fiches d'un lot (voir l'aide en tête du fichier), en ligne de commande seulement.

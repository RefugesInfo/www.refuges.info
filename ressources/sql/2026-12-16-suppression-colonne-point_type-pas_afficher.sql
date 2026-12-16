-- Plus aucun type de point n'est masqué (le dernier, bivouac, n'existe plus) : la colonne ne sert plus.
-- À passer après la mise en ligne du code qui ne l'utilise plus.
ALTER TABLE point_type DROP COLUMN pas_afficher;

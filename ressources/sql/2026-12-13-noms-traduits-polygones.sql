-- Noms des polygones dans les autres langues, à passer AVANT la mise à jour du code
-- noms : {"en": "...", "it": "..."}, une langue absente = à traduire, on affiche alors nom_polygone
-- id_osm : objet OSM (r7469149 = relation, w123456 = way), pour que le futur import OSM mette à jour les polygones au lieu de les recréer
ALTER TABLE polygones ADD COLUMN noms jsonb, ADD COLUMN id_osm text;

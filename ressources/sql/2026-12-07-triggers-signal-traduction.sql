-- Signale à la traduction au fil de l'eau qu'un contenu traduisible a été ajouté ou modifié :
-- NOTIFY sur le canal « traduction », reçu par le service ressources/traduction-fil-de-l-eau (au commit).
-- Aucune donnée n'est écrite. Rejouable sans risque.
-- Texte ajouté ou modifié : le signal est « table:identifiant » et le contenu est traduit quel que soit son âge.
-- Autre changement (visibilité, déplacement) : signal « table » seul, la règle d'ancienneté s'applique.
-- À exécuter avec le propriétaire des tables.
-- Retrait : DROP FUNCTION signaler_traduction() CASCADE;

CREATE OR REPLACE FUNCTION signaler_traduction() RETURNS trigger LANGUAGE plpgsql AS $$
BEGIN
  -- TG_ARGV[0] : colonne identifiant le contenu
  PERFORM pg_notify('traduction', concat_ws(':', TG_TABLE_NAME, to_jsonb(NEW) ->> TG_ARGV[0]));
  RETURN NULL;
END $$;

CREATE OR REPLACE TRIGGER signaler_traduction_ajout AFTER INSERT ON commentaires
  FOR EACH ROW EXECUTE FUNCTION signaler_traduction('id_commentaire');
CREATE OR REPLACE TRIGGER signaler_traduction_modification AFTER UPDATE ON commentaires
  FOR EACH ROW WHEN (OLD.texte IS DISTINCT FROM NEW.texte)
  EXECUTE FUNCTION signaler_traduction('id_commentaire');
CREATE OR REPLACE TRIGGER signaler_traduction_statut AFTER UPDATE ON commentaires
  FOR EACH ROW WHEN (OLD.id_point IS DISTINCT FROM NEW.id_point)
  EXECUTE FUNCTION signaler_traduction();

CREATE OR REPLACE TRIGGER signaler_traduction_ajout AFTER INSERT ON points
  FOR EACH ROW EXECUTE FUNCTION signaler_traduction('id_point');
CREATE OR REPLACE TRIGGER signaler_traduction_modification AFTER UPDATE ON points
  FOR EACH ROW WHEN ((OLD.remarques, OLD.acces, OLD.proprietaires)
    IS DISTINCT FROM (NEW.remarques, NEW.acces, NEW.proprietaires))
  EXECUTE FUNCTION signaler_traduction('id_point');
CREATE OR REPLACE TRIGGER signaler_traduction_statut AFTER UPDATE ON points
  FOR EACH ROW WHEN ((OLD.cache, OLD.modele)
    IS DISTINCT FROM (NEW.cache, NEW.modele))
  EXECUTE FUNCTION signaler_traduction();

CREATE OR REPLACE TRIGGER signaler_traduction_ajout AFTER INSERT ON pages_wiki
  FOR EACH ROW EXECUTE FUNCTION signaler_traduction('nom_page');
CREATE OR REPLACE TRIGGER signaler_traduction_modification AFTER UPDATE ON pages_wiki
  FOR EACH ROW WHEN (OLD.contenu IS DISTINCT FROM NEW.contenu)
  EXECUTE FUNCTION signaler_traduction('nom_page');

CREATE OR REPLACE TRIGGER signaler_traduction_ajout AFTER INSERT ON phpbb3_posts
  FOR EACH ROW EXECUTE FUNCTION signaler_traduction('post_id');
CREATE OR REPLACE TRIGGER signaler_traduction_modification AFTER UPDATE ON phpbb3_posts
  FOR EACH ROW WHEN (OLD.post_text IS DISTINCT FROM NEW.post_text)
  EXECUTE FUNCTION signaler_traduction('post_id');
CREATE OR REPLACE TRIGGER signaler_traduction_statut AFTER UPDATE ON phpbb3_posts
  FOR EACH ROW WHEN ((OLD.post_visibility, OLD.forum_id)
    IS DISTINCT FROM (NEW.post_visibility, NEW.forum_id))
  EXECUTE FUNCTION signaler_traduction();

CREATE OR REPLACE TRIGGER signaler_traduction_ajout AFTER INSERT ON phpbb3_topics
  FOR EACH ROW EXECUTE FUNCTION signaler_traduction('topic_id');
CREATE OR REPLACE TRIGGER signaler_traduction_modification AFTER UPDATE ON phpbb3_topics
  FOR EACH ROW WHEN (OLD.topic_title IS DISTINCT FROM NEW.topic_title)
  EXECUTE FUNCTION signaler_traduction('topic_id');
CREATE OR REPLACE TRIGGER signaler_traduction_statut AFTER UPDATE ON phpbb3_topics
  FOR EACH ROW WHEN ((OLD.topic_visibility, OLD.forum_id)
    IS DISTINCT FROM (NEW.topic_visibility, NEW.forum_id))
  EXECUTE FUNCTION signaler_traduction();

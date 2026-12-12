#!/usr/bin/python3 -I
"""Traduction du STOCK de refuges.info (commentaires et champs de fiche en 5 langues, puis forum en en/it/es/de), sur le serveur du site,
lancé par la crontab de l'utilisateur traduction.

Réutilise le moteur du fil de l'eau (fil-eau.py, même dossier : validation déterministe, insertion gardée par hash, accès base,
prompt anti-injection). Une passe = un lot d'au plus --max-car caractères source, traduit par un seul `claude -p` (outils
Read/Write limités à un dossier jetable), validé hors LLM, inséré en base. Le LLM n'a ni shell ni base.

Garde-fou quota (vérifié AVANT chaque passe, jamais dépassé grâce à une marge = coût estimé d'une passe) :
  - quota 5 h  : plafond 40 %, tous les jours
  - quota hebdo : plafond 30 % du mercredi au dimanche, 60 % le lundi, 80 % le mardi
Passe lancée seulement si quota_actuel + marge <= plafond. Sinon : pause (25 min si c'est le 5 h, 4 h si c'est l'hebdo).

Ordre : d'abord les fiches et commentaires (fiche modifiée le plus récemment d'abord, avec ses commentaires), ensuite le forum
(sujet ayant la réponse la plus récente d'abord : son titre puis ses messages dans l'ordre de la discussion). Contenus de moins de 24 h exclus (domaine du fil de l'eau,
et les modérateurs retouchent souvent un texte juste après sa création). Quand il n'y a plus rien : fichier d'état `termine`.

Options : --dry (diagnostic, rien d'écrit ni de traduit), --sans-insertion (traduit + valide, écrit le SQL, ne touche pas la base),
--max-car N, --marge5 N, --marge-hebdo N, --reset (efface pause / échecs / terminé)."""
import argparse, datetime, fcntl, glob, importlib.util, json, os, re, shutil, subprocess, sys, time

RACINE = os.path.dirname(os.path.abspath(__file__))
spec = importlib.util.spec_from_file_location('fil_eau', os.path.join(RACINE, 'fil-eau.py'))
fil = importlib.util.module_from_spec(spec)
spec.loader.exec_module(fil)

LANGUES = ['fr', 'en', 'it', 'es', 'de']
MAX_CAR = 25000          # caractères source par passe (un agent de la méthode manuelle en traitait ~22 000)
SQL_CUM = 100000         # fenêtre de candidats lue en base (on n'en prend que MAX_CAR)
MAX_ECHECS_CONTENU = 3
MAX_ECHECS_CONSECUTIFS = 3
PAUSE_5H = 25 * 60
PAUSE_HEBDO = 4 * 3600
PAUSE_ECHEC = 30 * 60
DELAI_ALERTE = 12 * 3600
PLAFOND_HEBDO_DEFAUT = 30        # mercredi à dimanche
PLAFOND_HEBDO = {0: 60, 1: 80}   # lundi, mardi (weekday() : lundi = 0)

SQL = """
WITH items AS (
 SELECT 'C'::text AS t, 'commentaire'::text AS typ, c.id_commentaire AS id, 'texte'::text AS champ, c.texte AS texte,
        p.id_point AS pid, p.date_derniere_modification AS dm, c.date::timestamptz AS d, 1 AS rang
 FROM commentaires c JOIN points p USING(id_point)
 WHERE NOT p.cache AND p.modele<>1 AND length(trim(c.texte))>1
 UNION ALL
 SELECT 'P', 'point', p.id_point, f.champ, f.v, p.id_point, p.date_derniere_modification, p.date_derniere_modification, 1
 FROM points p, LATERAL (VALUES ('remarques',p.remarques),('acces',p.acces),('proprietaires',p.proprietaires)) f(champ,v)
 WHERE NOT p.cache AND p.modele<>1 AND length(trim(coalesce(f.v,'')))>1
 UNION ALL
 SELECT 'F', 'post_forum', m.post_id, 'texte', m.post_text, s.topic_id, to_timestamp(s.topic_last_post_time),
        to_timestamp(greatest(m.post_time, m.post_edit_time)), 2
 FROM phpbb3_posts m JOIN phpbb3_topics s USING(topic_id)
 WHERE m.post_visibility=1 AND s.topic_visibility=1 AND m.forum_id NOT IN (@@FORUMS_EXCLUS@@) AND length(trim(coalesce(m.post_text,'')))>1
 UNION ALL
 SELECT 'T', 'post_forum', s.topic_id, 'titre_sujet', s.topic_title, s.topic_id, to_timestamp(s.topic_last_post_time), to_timestamp(s.topic_time), 2
 FROM phpbb3_topics s
 WHERE s.topic_visibility=1 AND s.forum_id NOT IN (@@FORUMS_EXCLUS@@, @@FORUM_TITRES_EXCLUS@@) AND length(trim(coalesce(s.topic_title,'')))>1
), st AS (
 SELECT i.*, md5(i.texte) AS h,
  coalesce((SELECT array_agg(x.langue::text) FROM traductions x WHERE x.type_objet=i.typ AND x.id_objet=i.id AND x.cle_objet='' AND x.champ=i.champ AND x.hash_source=md5(i.texte)), '{}'::text[]) AS ok
 FROM items i WHERE i.d < now() - interval '1 day'
), need AS (
 SELECT st.*, ARRAY(SELECT l FROM unnest(CASE WHEN st.t IN ('F','T') THEN ARRAY['en','it','es','de'] ELSE ARRAY['fr','en','it','es','de'] END) AS l
                    WHERE l <> ALL(st.ok)) AS langues FROM st
), cum AS (
 SELECT n.*, count(*) OVER () AS total, sum(length(n.texte)) OVER () AS total_car,
        sum(length(n.texte)+120) OVER (ORDER BY n.rang, n.dm DESC, n.pid, n.t DESC, n.id, n.champ) AS s
 FROM need n WHERE cardinality(n.langues)>0
)
SELECT json_agg(json_build_object('t',t,'id',id,'cle','','champ',champ,'h',h,'texte',texte,'d',d,'langues',langues,'total',total,'total_car',total_car)
                ORDER BY rang, dm DESC, pid, t DESC, id, champ)
FROM cum WHERE s - (length(texte)+120) < @@LIM@@;
""".replace('@@LIM@@', str(SQL_CUM)).replace('@@FORUMS_EXCLUS@@', fil.FORUMS_EXCLUS).replace('@@FORUM_TITRES_EXCLUS@@', str(fil.FORUM_TITRES_EXCLUS))

ANNEXE_PROMPT = """

# ANNEXE — lot volumineux : écriture en plusieurs fichiers (PRIORITAIRE sur « UN SEUL fichier »)
Ce lot est long. Au lieu d'un unique `traductions.txt`, écris plusieurs fichiers `traductions-1.txt`, `traductions-2.txt`, `traductions-3.txt`…
dans le dossier courant (et nulle part ailleurs). Règles : un bloc `@@ …` n'est JAMAIS coupé entre deux fichiers ; chaque fichier contient
environ 12 000 caractères de traductions au plus ; ensemble, les fichiers couvrent TOUS les blocs × TOUTES les langues cibles de `a_traduire.txt`,
sans doublon. Tout le reste (format des blocs, règles, anti-injection) est inchangé. Quand c'est fini, réponds seulement « fait »."""


def lire_etat():
    try:
        return json.load(open(os.path.join(RACINE, 'etat-stock.json')))
    except (OSError, ValueError):
        return {}


def ecrire_etat(etat):
    json.dump(etat, open(os.path.join(RACINE, 'etat-stock.json'), 'w'))


def alerte(nom, message):
    """Alerte par stderr (= mail cron), au plus une fois par DELAI_ALERTE et par nom."""
    f = os.path.join(RACINE, 'alerte-' + nom)
    if os.path.exists(f) and time.time() - os.path.getmtime(f) < DELAI_ALERTE:
        return
    open(f, 'w').close()
    print('ALERTE refuges-traduction-stock : ' + message, file=sys.stderr)


def quotas():
    """-> (5h, hebdo) en %, ou None si indisponible."""
    code, sortie = fil.quota(100)
    m = re.match(r'5h=(\d+) hebdo=(\d+)', sortie)
    if code == 2 or not m:
        return None, sortie
    return (int(m.group(1)), int(m.group(2))), sortie


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument('--dry', action='store_true')
    ap.add_argument('--sans-insertion', action='store_true')
    ap.add_argument('--max-car', type=int, default=MAX_CAR)
    ap.add_argument('--marge5', type=int, default=8, help="points de quota 5 h réservés pour le coût d une passe (~7 mesuré)")
    ap.add_argument('--marge-hebdo', type=int, default=1, help="points de quota hebdo réservés (une passe ~0,5)")
    ap.add_argument('--reset', action='store_true')
    ap.add_argument('--plafond-hebdo', type=int, default=None, help="remplace le plafond hebdo du jour (passe exceptionnelle)")
    a = ap.parse_args()
    plafond5 = 40
    plafond_h = PLAFOND_HEBDO.get(datetime.date.today().weekday(), PLAFOND_HEBDO_DEFAUT)
    if a.plafond_hebdo is not None:
        plafond_h = a.plafond_hebdo

    verrou = open(os.path.join(RACINE, 'verrou-stock'), 'w')
    try:
        fcntl.flock(verrou, fcntl.LOCK_EX | fcntl.LOCK_NB)
    except OSError:
        return 0  # une autre passe du stock tourne
    etat = lire_etat()
    if a.reset:
        etat.update({'pause': 0, 'echecs_consecutifs': 0, 'termine': False})
        ecrire_etat(etat)
    maintenant = time.time()

    def sauter(raison, pause=0):
        if raison != etat.get('derniere_raison'):
            fil.journal('passe sautée : ' + raison)
        etat['derniere_raison'] = raison
        etat['pause'] = maintenant + pause
        ecrire_etat(etat)
        return 0

    if not a.dry:
        if etat.get('termine'):
            return 0
        if etat.get('echecs_consecutifs', 0) >= MAX_ECHECS_CONSECUTIFS:
            alerte('arret', '%d échecs consécutifs, stock à l\'arrêt (corriger puis stock.py --reset)' % MAX_ECHECS_CONSECUTIFS)
            return 1
        if maintenant < etat.get('pause', 0):
            return 0

    q, q_txt = quotas()
    if q is None:
        if a.dry:
            print('quotas indisponibles :', q_txt)
            return 2
        alerte('quotas', 'quotas indisponibles (token expiré ?) : %s' % q_txt)
        return sauter('quotas indisponibles', PAUSE_ECHEC) or 2
    h5, hb = q
    msg_gate = '5h=%d (plafond %d, marge %d) hebdo=%d (plafond %d, marge %d)' % (h5, plafond5, a.marge5, hb, plafond_h, a.marge_hebdo)
    trop5, troph = h5 + a.marge5 > plafond5, hb + a.marge_hebdo > plafond_h
    if not a.dry and (trop5 or troph):
        return sauter(('quota 5 h' if trop5 else 'quota hebdo') + ' : ' + msg_gate, PAUSE_5H if trop5 and not troph else PAUSE_HEBDO)

    debut = time.time()
    brut = fil.psql(SQL).strip()
    cands = json.loads(brut) if brut and brut != 'null' else []
    total = cands[0]['total'] if cands else 0
    total_car = cands[0]['total_car'] if cands else 0
    contenus = etat.setdefault('contenus', {})
    lot, nb_car, bloques = [], 0, 0
    for c in cands:
        k = fil.cle(c)
        e = contenus.get(k)
        if e and e['h'] != c['h']:
            e = None
        if e and e['echecs'] >= MAX_ECHECS_CONTENU or re.search(r'(?m)^@@', c['texte']):
            bloques += 1
            continue
        if lot and nb_car + len(c['texte']) > a.max_car:
            break
        contenus[k] = e or {'h': c['h'], 'echecs': 0}
        lot.append(c)
        nb_car += len(c['texte'])
    if a.dry:
        print('DRY : %s | gate %s' % (q_txt, 'OUVERTE' if not (trop5 or troph) else 'FERMÉE (%s)' % ('5 h' if trop5 else 'hebdo')))
        print('  reste %d contenus (%d car. source), %d bloqués (échecs), lot de %d (%d car.), ≈ %d passes' % (
            total, total_car, bloques, len(lot), nb_car, -(-total_car // a.max_car) if total_car else 0))
        for c in lot[:10]:
            print('  %s %-7s %-14s %5d car. langues=%s' % (c['t'], c['id'], c['champ'], len(c['texte']), ','.join(c['langues'])))
        return 0
    if not lot:
        etat['termine'] = True
        ecrire_etat(etat)
        alerte('termine', 'plus rien à traduire (%d contenus bloqués par échecs répétés) : stock terminé, retirer la ligne cron' % bloques)
        return 0

    for c in lot:
        c['num'] = c['id']
    travail = os.path.join(fil.TRAVAIL, 'stock-' + datetime.datetime.now().strftime('%Y%m%d-%H%M%S'))
    os.makedirs(travail)

    def echec(texte):
        etat['echecs_consecutifs'] = etat.get('echecs_consecutifs', 0) + 1
        etat['derniere_raison'] = 'échec'
        etat['pause'] = time.time() + PAUSE_ECHEC
        ecrire_etat(etat)
        print(texte, file=sys.stderr)
        alerte('echec', texte[:400])
        return 1

    for nom in ['contexte.md'] + ['glossaire-%s.md' % l for l in ('en', 'it', 'es', 'de')]:
        shutil.copyfile(os.path.join(fil.GLOSSAIRES, nom), os.path.join(travail, nom))
    with open(os.path.join(travail, 'a_traduire.txt'), 'w', encoding='utf-8') as f:
        for c in lot:
            f.write('@@ %s %s %s cibles=%s\n%s\n' % (c['t'], c['num'], c['champ'], ','.join(c['langues']), c['texte'].replace('\r\n', '\n').strip('\n')))
    prompt = open(os.path.join(RACINE, 'prompt.md'), encoding='utf-8').read() + ANNEXE_PROMPT

    try:
        r = subprocess.run([fil.CLAUDE, '-p', '--model', fil.MODELE, '--tools', 'Read,Write', '--permission-mode', 'acceptEdits',
                            '--no-session-persistence', '--output-format', 'json'],
                           input=prompt, capture_output=True, text=True, cwd=travail, timeout=2400)
    except subprocess.TimeoutExpired:
        return echec('claude : délai dépassé (dossier %s)' % travail)
    tokens = {}
    try:
        tokens = json.loads(r.stdout).get('usage', {})
    except ValueError:
        pass
    parties = sorted(glob.glob(os.path.join(travail, 'traductions*.txt')), key=lambda p: [int(x) if x.isdigit() else x for x in re.split(r'(\d+)', os.path.basename(p))])
    if r.returncode or not parties:
        return echec('claude a échoué (code %s, dossier %s) : %s' % (r.returncode, travail, (r.stderr or r.stdout)[:300]))
    ensemble = os.path.join(travail, 'ensemble.txt')
    with open(ensemble, 'w', encoding='utf-8') as f:
        for p in parties:
            f.write(open(p, encoding='utf-8').read().rstrip('\n') + '\n')

    blocs = fil.parser_traductions(ensemble)
    lots, ok_items, ko = [], 0, []
    for c in lot:
        k = fil.cle(c)
        lignes, erreurs = [], []
        corps_src = c['texte'].replace('\r\n', '\n').strip('\n')
        for cible in c['langues']:
            b = blocs.get((c['t'], c['num'], c['champ'], cible))
            if b is None:
                erreurs.append('%s manquante' % cible)
                continue
            trad, raison = fil.valider(corps_src, cible, b[1], b[0], c['t'])
            if raison:
                erreurs.append('%s : %s' % (cible, raison))
            else:
                lignes.append((c['t'], c['id'], c['champ'], cible, b[1], c['h'], trad, ''))
        if erreurs:
            ko.append(k)
            contenus[k]['echecs'] += 1
            fil.journal('REFUS %s : %s' % (k, '; '.join(erreurs)))
        lots.extend(lignes)  # les langues valides sont insérées même si une autre est refusée
        ok_items += 0 if erreurs else 1
        if not erreurs:
            contenus.pop(k, None)
    sql = fil.sql_insertion(lots)
    if a.sans_insertion:
        open(os.path.join(travail, 'insertion.sql'), 'w', encoding='utf-8').write(sql)
        fil.journal('SANS INSERTION : %d lignes validées, %d contenus refusés, SQL et dossier conservés dans %s' % (len(lots), len(ko), travail))
        return 0
    if lots:
        try:
            fil.psql(sql)
        except Exception as e:
            return echec('insertion SQL échouée : %s (dossier %s)' % (e, travail))
    etat['echecs_consecutifs'] = 0
    etat['derniere_raison'] = 'ok'
    q2, q2_txt = quotas()
    if q2 and (q2[0] + a.marge5 > plafond5 or q2[1] + a.marge_hebdo > plafond_h):
        etat['pause'] = time.time() + (PAUSE_5H if q2[0] + a.marge5 > plafond5 else PAUSE_HEBDO)
    ecrire_etat(etat)
    entree = {'ts': datetime.datetime.now().isoformat(timespec='seconds'), 'reste_avant': total, 'reste_car_avant': total_car, 'lot': len(lot),
              'contenus_ok': ok_items, 'refus': len(ko), 'lignes': len(lots), 'car_source': nb_car, 'duree_s': round(time.time() - debut),
              'quota_avant': q_txt, 'quota_apres': q2_txt, 'usage': tokens}
    open(os.path.join(RACINE, 'journal-stock.jsonl'), 'a').write(json.dumps(entree, ensure_ascii=False) + '\n')
    fil.journal('OK : %d/%d contenus, %d lignes, %d car., reste ~%d contenus, quota %s -> %s' % (ok_items, len(lot), len(lots), nb_car, total - ok_items, q_txt, q2_txt))
    shutil.rmtree(travail)
    return 0


if __name__ == '__main__':
    sys.exit(main())

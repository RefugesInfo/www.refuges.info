#!/usr/bin/python3 -I
"""Service d'écoute : attend les NOTIFY « traduction » de PostgreSQL (triggers) et lance fil-eau.py.

Repasse à l'échéance indiquée par fil-eau.py (suite.json), au démarrage et toutes les 6 h (rattrapage d'un signal
perdu). Tout ce que fil-eau.py écrit sur stderr part par mail. Si la base coupe, sortie : systemd relance."""
import json, os, select, subprocess, sys, time
from email.message import EmailMessage
import psycopg2

RACINE = os.path.dirname(os.path.abspath(__file__))
RATTRAPAGE = 6 * 3600
EXPEDITEUR = 'noreply@refuges.info'
DESTINATAIRE = os.environ.get('TRADUCTION_MAIL', 'root')  # réglé hors du dépôt, voir README
JETON = os.path.expanduser('~/jeton.env')   # son âge est celui du jeton : il n'est réécrit qu'au renouvellement
RAPPEL_APRES = 335 * 86400                  # jeton valable un an : prévenir un mois avant
RAPPEL_TOUS_LES = 7 * 86400
mails = {}


def mail(sujet, texte):
    # message construit ici : « mail » n'encode pas les accents de l'objet, et le relais rejette alors l'envoi
    message = EmailMessage()
    message['From'], message['To'], message['Subject'] = EXPEDITEUR, DESTINATAIRE, sujet
    message.set_content(texte)
    try:
        subprocess.run(['/usr/sbin/sendmail', '-f', EXPEDITEUR, '-t', '-oi'], input=message.as_bytes(), timeout=60)
    except subprocess.TimeoutExpired:
        print('envoi de mail impossible : ' + sujet, flush=True)


def rappel_jeton(essai=False):
    pose = os.path.getmtime(JETON)
    temoin = os.path.join(RACINE, 'rappel-jeton')
    if not essai:
        if time.time() - pose < RAPPEL_APRES:
            return
        if os.path.exists(temoin) and time.time() - os.path.getmtime(temoin) < RAPPEL_TOUS_LES:
            return
        open(temoin, 'w').close()
    mail(('ESSAI, rien à faire : ' if essai else '') + 'Renouveler le jeton Claude de la traduction refuges.info',
         """Le jeton Claude de la traduction de refuges.info a été posé le %s. Il expire vers le %s.

Sans lui, plus aucune traduction (fil de l'eau et stock). Pour le renouveler :

1. Sur un poste avec un navigateur :  claude setup-token
2. Sur le serveur du site, en root :  nano /home/users/traduction/jeton.env
   une seule ligne : CLAUDE_CODE_OAUTH_TOKEN=<le jeton affiché>
3. Toujours en root :  systemctl restart refuges-traduction

Ce rappel revient chaque semaine tant que le fichier du jeton n'a pas été remplacé.
""" % (time.strftime('%d/%m/%Y', time.localtime(pose)), time.strftime('%d/%m/%Y', time.localtime(pose + 365 * 86400))))


def alerter(texte):
    cle = texte[:80]
    if time.time() - mails.get(cle, 0) > 12 * 3600:  # même alerte au plus toutes les 12 h
        mails[cle] = time.time()
        mail('ALERTE traduction refuges.info', texte)


def passe():
    """-> instant de la prochaine passe demandée par fil-eau.py, ou None."""
    chemin = os.path.join(RACINE, 'suite.json')
    if os.path.exists(chemin):
        os.remove(chemin)
    try:
        r = subprocess.run([sys.executable, '-I', os.path.join(RACINE, 'fil-eau.py')], stderr=subprocess.PIPE, text=True, timeout=1800)
        erreur = r.stderr
    except subprocess.TimeoutExpired:
        erreur = 'fil-eau.py : plus de 30 min, interrompu'
    if erreur.strip():
        print(erreur, flush=True)
        alerter(erreur)
    try:
        secondes = json.load(open(chemin))
    except (OSError, ValueError):
        return None
    return None if secondes is None else time.time() + secondes + 2


def noter(signaux):
    """Mémorise les contenus signalés (« table:identifiant ») jusqu'à ce que fil-eau.py les ait traduits."""
    chemin = os.path.join(RACINE, 'signales.json')
    try:
        connus = json.load(open(chemin))
    except (OSError, ValueError):
        connus = []
    json.dump(sorted(set(connus) | {s for s in signaux if ':' in s}), open(chemin, 'w'))


def main():
    base = psycopg2.connect('host=localhost dbname=refuges user=refuges')
    base.autocommit = True
    base.cursor().execute('LISTEN traduction')
    rappel_jeton()
    echeance, rattrapage = time.time(), time.time() + RATTRAPAGE
    while True:
        attente = max(0, min(echeance or rattrapage, rattrapage) - time.time())
        if select.select([base], [], [], attente)[0]:
            time.sleep(5)  # regroupe les signaux rapprochés
        base.poll()
        signal = bool(base.notifies)
        if signal:
            noter([n.payload for n in base.notifies])
        base.notifies.clear()
        if signal or time.time() >= min(echeance or rattrapage, rattrapage):
            if time.time() >= rattrapage:
                rattrapage = time.time() + RATTRAPAGE
                rappel_jeton()
            echeance = passe()


if __name__ == '__main__':
    main()

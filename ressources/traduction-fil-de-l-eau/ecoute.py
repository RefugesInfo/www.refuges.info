#!/usr/bin/python3 -I
"""Service d'écoute : attend les NOTIFY « traduction » de PostgreSQL (triggers) et lance fil-eau.py.

Repasse à l'échéance indiquée par fil-eau.py (suite.json), au démarrage et toutes les 6 h (rattrapage d'un signal
perdu). Tout ce que fil-eau.py écrit sur stderr part par mail à root. Si la base coupe, sortie : systemd relance."""
import json, os, select, subprocess, sys, time
import psycopg2

RACINE = os.path.dirname(os.path.abspath(__file__))
RATTRAPAGE = 6 * 3600
mails = {}


def alerter(texte):
    cle = texte[:80]
    if time.time() - mails.get(cle, 0) > 12 * 3600:  # même alerte au plus toutes les 12 h
        mails[cle] = time.time()
        subprocess.run(['mail', '-s', 'ALERTE traduction refuges.info', 'root'], input=texte, text=True)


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
            echeance = passe()


if __name__ == '__main__':
    main()

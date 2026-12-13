#!/usr/bin/env python3
"""Phase 1 de l'import Piémont : SIMULATION seule, aucune écriture hors de ce dossier.
Usage : python3 simulation.py ../refugesinfo_piemonte.ods points_prod_2026-12-13.csv
Produit liste_complete.csv (toutes les lignes du fichier) et lot_pilote.json (ce qui serait passé à modification_ajout_point)."""
import csv, json, math, os, random, re, sys, unicodedata, zipfile, collections
import xml.etree.ElementTree as ET

TAILLE_LOT = 20
GRAINE = 20261213
ECARTES = {'47193': 'séjours à la semaine réservés aux membres du CAI', '49559': 'abri sous roche sans nom propre, à vérifier'}
JOURNAL_PROD = 'journal_import_refuges.csv'   # fiches réellement créées : jamais reprises
ID_FRANC = 11015                      # modérateur des fiches créées (Franc_italie)
TYPES = {7: 'cabane non gardée', 10: 'refuge gardé', 29: 'abri naturel'}
TYPES_HEBERGEMENT = {7, 9, 10, 28, 29}  # seuls ces types comptent comme « existe déjà »
NS = {'t': 'urn:oasis:names:tc:opendocument:xmlns:table:1.0', 'x': 'urn:oasis:names:tc:opendocument:xmlns:text:1.0'}

def lire_ods(chemin):
    racine = ET.fromstring(zipfile.ZipFile(chemin).read('content.xml'))
    lignes = []
    for tr in racine.find('.//t:table', NS).iter('{%s}table-row' % NS['t']):
        cellules = []
        for c in tr:
            texte = '\n'.join(''.join(p.itertext()) for p in c.findall('x:p', NS))
            repete = int(c.get('{%s}number-columns-repeated' % NS['t'], 1))
            cellules += [texte.strip()] * min(repete, 50)
        if any(cellules):
            lignes.append(cellules)
    entete = lignes[0]
    return [{k: (l[i] if i < len(l) else '') for i, k in enumerate(entete) if k} for l in lignes[1:]]

def distance(a, b, c, d):
    return 6371000 * math.hypot(math.radians(c - a), math.radians(d - b) * math.cos(math.radians(a)))

def mots(nom):
    n = unicodedata.normalize('NFKD', nom.lower()).encode('ascii', 'ignore').decode()
    vides = set('rifugio refuge bivacco bivouac capanna cabane baita alpe casa de del di della delle dei al la le il les des d l gite abri riparo ricovero posto tappa naturale sconosciuta lago monte col colle pian'.split())
    return set(re.findall(r'[a-z0-9]+', n)) - vides

def sans_altitude(desc):
    """Retire la mention d'altitude : la phrase entière si elle ne dit que ça, sinon seulement le complément."""
    fin_altitude = r'sit\w+ (?:a|in) una altitudine di\s*\d+(?:[.,]\d+)?\s*(?:mt|metri|m\b)'   # sit\w+ : couvre aussi « situtato »
    altitude = r'(?:(?:è|sono) )?' + fin_altitude
    desc = re.sub(r'^[^,.]*?\b(?:è|sono) ' + fin_altitude + r'(?:\.\s*|\s*$)', '', desc.strip())
    desc = re.sub(r',?\s*' + altitude + r'(?=\s*(?:\.|$))', '', desc)
    return re.sub(altitude + r'\s*(?:,|\be\b)\s*', '', desc).strip()

def sans_capacite(texte):
    """-> (nombre de places, texte sans cette mention). La capacité du local d'hiver, qui n'a pas de champ, reste dans le texte.
    En cas de doute (« 6-8 posti », « 8 (+4) brande », deux capacités), le texte reste intact."""
    morceaux = re.split(r'(?i)(?=\bnei periodi di chiusura)', texte, maxsplit=1)
    principal, hiver = morceaux[0], ''.join(morceaux[1:])
    capacite = r'(?:dispone|dispongono|offre) (?:di )?(\d+) (?:posti(?: lett[oe])?|brande)'
    trouve = list(re.finditer(capacite, principal))
    if len(trouve) != 1:
        return None, texte
    m = trouve[0]
    places, suite = int(m.group(1)), principal[m.end():]
    liaison = re.match(r'\s*(?:,|\bed?\b)\s*(?=[^\s\d])', suite)
    if liaison:                                    # « dispose de N places et offre… » : on garde la suite
        principal = principal[:m.start()] + suite[liaison.end():]
    elif re.match(r'\s*(?:\.|$)', suite):          # la phrase se termine là : on la retire si elle ne dit rien d'autre
        debut = principal.rfind('. ', 0, m.start()) + 1
        sujet = principal[debut:m.start()].strip()
        if not re.fullmatch(r'(?:Il|La|Le) [\w ]+?', sujet):
            return places, texte
        principal = principal[:debut] + re.sub(r'^\s*\.', '', suite)
    else:
        return places, texte
    return places, (principal.strip() + ' ' + hiver).strip()

def analyser(x):
    desc, nom = x['desc1'], x['name']
    d = desc.lower()
    m = re.search(r'altitudine di\s*(\d+(?:[.,]\d+)?)', d)
    alt = round(float(m.group(1).replace(',', '.'))) if m else None
    ferme = bool(re.search(r'è chiuso|dismess|distrutt|non è agibile|non è più', d))
    if x['tmp'] == 'ruine':
        ferme = True
    # Règle refuges.info : « refuge gardé » = local accessible hors gardiennage, sinon « gîte d'étape » ; le nom n'y change rien.
    # Une description qui ne parle pas de ce local ne prouve pas son absence : on laisse à qualifier.
    motif_type = 'catégorie à qualifier'
    if x['tmp'] == 'abri naturel':
        type_ = 29
    elif nom.lower().startswith('bivacco') or x['tmp'] == 'bivouac' or re.search(r'non (gestito|custodito)', d):
        type_ = 7
    elif re.search(r'periodi di chiusura', d) or 'hivernal' in x['tmp2']:   # tmp2 : « + lieu ou bivouac hivernal »
        type_ = 10
    elif 'offre vitto' in d or 'offre alloggio' in d:
        type_ = None
        motif_type = 'gardé : refuge ou gîte d\'étape ? (local hors gardiennage non mentionné)'
    elif x['tmp2'] == 'cabane':
        type_ = 7
    else:
        type_ = None
    places, remarques = sans_capacite(sans_altitude(desc))   # altitude et capacité ont leur propre champ
    # Local d'hiver signalé par la liste : le confirmer en remarques, sans répéter une phrase déjà présente
    if 'hivernal' in x['tmp2'] and not re.search(r'invernale', d):
        remarques = (remarques + '\n\n' if remarques else '') + 'È disponibile un locale o bivacco invernale.'
    if x['wikip']:
        remarques = (remarques + '\n\n' if remarques else '') + 'Wikipedia: ' + x['wikip']
    return alt, ferme, type_, motif_type, places, remarques

ORDRE_CAS = ['déjà importé', 'importable', 'catégorie à préciser', 'à vérifier manuellement', 'doublon de notre base', 'écarté']

def cas(ligne):
    motif = ligne['motif']
    if ligne['statut'] == 'IMPORTÉ':
        return 'déjà importé'
    if ligne['statut'].startswith('À IMPORTER') or motif.startswith('importable'):
        return 'importable'
    if motif.startswith(('catégorie', 'gardé')):
        return 'catégorie à préciser'
    if motif == 'existe déjà':
        return 'doublon de notre base'
    if motif.startswith(('annoncé fermé', 'local d', 'séjours', 'accès réservé')):
        return 'écarté'
    return 'à vérifier manuellement'

def main(ods, points_csv):
    source = lire_ods(ods)
    base = [p for p in csv.DictReader(open(points_csv, encoding='utf-8')) if p['modele'] != '1']
    journal, retenues = [], []
    importes = {}
    if os.path.exists(JOURNAL_PROD):
        importes = {l['id_source']: l for l in csv.DictReader(open(JOURNAL_PROD, encoding='utf-8')) if l['statut'] == 'créé'}
    for x in source:
        lat, lon = float(x['xcord']), float(x['ycord'])   # xcord = latitude, ycord = longitude dans ce fichier
        alt, ferme, type_, motif_type, places, remarques = analyser(x)
        voisins = sorted((distance(lat, lon, float(p['lat']), float(p['lon'])), int(p['id_point']), p) for p in base)
        voisins = [v for v in voisins if int(v[2]['id_point_type']) in TYPES_HEBERGEMENT and v[0] < 2000]
        ligne = {'id_source': x['id'], 'nom': x['name'], 'province': x['reg_dist'].split(' - ')[1], 'latitude': lat, 'longitude': lon,
                 'altitude': alt, 'type_propose': TYPES.get(type_, ''), 'statut': 'NON IMPORTÉ', 'motif': '',
                 'id_refuges': '', 'nom_refuges': '', 'distance_m': ''}
        def voisin(v, motif):
            ligne.update(motif=motif, id_refuges=v[1], nom_refuges=v[2]['nom'], distance_m=round(v[0]))
        proche = voisins[0] if voisins else None
        homonyme = next((v for v in voisins if mots(x['name']) & mots(v[2]['nom'])), None)
        cachee = type_ == 7 and next((p for p in base if p['cache'] == 't' and distance(lat, lon, float(p['lat']), float(p['lon'])) <= 300), None)
        if x['id'] in importes:
            ligne.update(statut='IMPORTÉ', id_refuges=importes[x['id']]['id_refuges'], nom_refuges=x['name'])
        elif proche and proche[0] <= 100:
            voisin(proche, 'existe déjà')
        elif proche and proche[0] <= 600:
            voisin(homonyme or proche, 'doublon possible, à vérifier')
        elif homonyme:
            voisin(homonyme, 'nom proche, à vérifier')
        elif cachee:
            ligne['motif'] = 'zone privée (cabane cachée à moins de 300 m)'
        elif any(y is not x and distance(lat, lon, float(y['xcord']), float(y['ycord'])) < 50 for y in source):
            ligne['motif'] = 'doublon à l\'intérieur du fichier'
        elif ferme:
            ligne['motif'] = 'annoncé fermé ou détruit'
        elif alt is None:
            ligne['motif'] = 'altitude absente'
        elif type_ is None:
            ligne['motif'] = motif_type
        else:
            ligne['motif'] = 'importable, hors du premier lot'
            retenues.append((ligne, x, type_, places, remarques))
        journal.append(ligne)

    # Lot pilote : tirage au sort parmi les importables (graine fixe : même tirage si on relance)
    tirage = random.Random(GRAINE)
    lot = tirage.sample(sorted(retenues, key=lambda r: r[1]['id']), min(TAILLE_LOT, len(retenues)))
    # Écartés après relecture : on les retire et on complète au sort, sans changer le reste du tirage
    def ecarte(r):
        x = r[1]
        if x['id'] in ECARTES:
            return ECARTES[x['id']]
        if 'è annesso al' in x['desc1'].lower():
            return 'local d\'hiver d\'un refuge : pas de fiche à part'
        if re.search(r'è riservat|accesso è riservato|uso militare', x['desc1'].lower()):
            return 'accès réservé, pas ouvert au public'
        if re.fullmatch(r'(?i)barma|balma|riparo naturale', x['name']):
            return 'abri sous roche sans nom propre, à vérifier'
        return ''
    for r in retenues:
        if ecarte(r):
            r[0]['motif'] = ecarte(r)
    reste = sorted((r for r in retenues if r not in lot and not ecarte(r)), key=lambda r: r[1]['id'])
    lot = [r for r in lot if not ecarte(r)]
    lot += tirage.sample(reste, min(TAILLE_LOT - len(lot), len(reste)))

    objets = []
    for ligne, x, type_, places, remarques in lot:
        ligne.update(statut='À IMPORTER (simulation)', motif='')
        point = {'nom': x['name'], 'id_point_type': type_, 'altitude': ligne['altitude'],
                 'geojson': json.dumps({'type': 'Point', 'coordinates': [ligne['longitude'], ligne['latitude']]}),
                 'id_type_precision_gps': 4, 'id_moderateur': ID_FRANC, 'nom_createur': 'Franc_italie',
                 'remarques': remarques, 'proprietaires': 'Per maggiori informazioni: ' + x['weblink'] if x['weblink'] else ''}
        point['places'] = places or 'ne_sait_pas'   # sinon la fiche affiche « 0 » au lieu de « Inconnu »
        objets.append({'id_source': x['id'], 'point': point})

    # Liste complète, publiée dans le dépôt : un « cas » par ligne
    par_id = {x['id']: x for x in source}
    caches = {p['id_point'] for p in base if p['cache'] == 't'}
    liste = []
    for l in journal:
        x = par_id[l['id_source']]
        if str(l['id_refuges']) in caches:     # dépôt public : ne rien dire d'un point aux coordonnées cachées
            l.update(id_refuges='', nom_refuges='', distance_m='')
        liste.append({'cas': cas(l), **{k: v for k, v in l.items() if k != 'statut'},
                      'fiche_refuges': 'https://www.refuges.info/point/%s' % l['id_refuges'] if l['id_refuges'] else '',
                      'lien': x['weblink'], 'wikipedia': x['wikip'], 'description': x['desc1']})
    with open('liste_complete.csv', 'w', newline='', encoding='utf-8') as f:
        w = csv.DictWriter(f, fieldnames=liste[0])
        w.writeheader()
        w.writerows(sorted(liste, key=lambda l: (ORDRE_CAS.index(l['cas']), l['motif'], l['province'], l['nom'])))
    for nom_cas in ORDRE_CAS:
        print(f"{sum(l['cas'] == nom_cas for l in liste):4d}  cas : {nom_cas}")
    with open('lot_pilote.json', 'w', encoding='utf-8') as f:
        json.dump(objets, f, ensure_ascii=False, indent=1)

    print(len(source), 'lignes lues,', len(objets), 'à importer')
    for motif, n in collections.Counter(l['motif'] for l in journal if l['motif']).most_common():
        print(f'{n:4d}  {motif}')
    print()
    for o in objets:
        p = o['point']
        print(f"{o['id_source']} | {p['nom']} | {TYPES[p['id_point_type']]} | {p['altitude']} m | {p.get('places', '?')} places")

main(*sys.argv[1:3])

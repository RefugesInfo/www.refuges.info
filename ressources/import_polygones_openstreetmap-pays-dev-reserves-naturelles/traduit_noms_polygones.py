#!/usr/bin/env python3
"""
Traduction partielle des noms de zones réglementées : seuls les mots communs en tête de nom sont traduits,
le nom propre est gardé tel quel. Mode d'emploi : LISEZMOI-noms-traduits.txt

usage : python3 traduit_noms_polygones.py zones.tsv [propositions.csv] > mise_a_jour.sql
"""
import csv
import json
import re
import sys

LANGUES = ('fr', 'en', 'de', 'it', 'es')

# genre de zone -> forme dans chaque langue, {} = nom propre
FORMES = {
    'reserve':             ('Réserve naturelle {}', '{} Nature Reserve', 'Naturschutzgebiet {}', 'Riserva naturale {}', 'Reserva natural {}'),
    'reserve_nationale':   ('Réserve naturelle nationale {}', '{} National Nature Reserve', 'Nationales Naturschutzgebiet {}', 'Riserva naturale nazionale {}', 'Reserva natural nacional {}'),
    'reserve_regionale':   ('Réserve naturelle régionale {}', '{} Regional Nature Reserve', 'Regionales Naturschutzgebiet {}', 'Riserva naturale regionale {}', 'Reserva natural regional {}'),
    'monument':            ('Monument naturel {}', '{} Natural Monument', 'Naturdenkmal {}', 'Monumento naturale {}', 'Monumento natural {}'),
    'monument_national':   ('Monument naturel national {}', '{} National Natural Monument', 'Nationales Naturdenkmal {}', 'Monumento naturale nazionale {}', 'Monumento natural nacional {}'),
    'paysage_protege':     ('Paysage protégé {}', '{} Protected Landscape Area', 'Landschaftsschutzgebiet {}', 'Area paesaggistica protetta {}', 'Paisaje protegido {}'),
    'parc_national':       ('Parc national {}', '{} National Park', 'Nationalpark {}', 'Parco nazionale {}', 'Parque nacional {}'),
    'parc_naturel':        ('Parc naturel {}', '{} Nature Park', 'Naturpark {}', 'Parco naturale {}', 'Parque natural {}'),
    'parc_regional':       ('Parc régional {}', '{} Regional Park', 'Regionalpark {}', 'Parco regionale {}', 'Parque regional {}'),
    'parc_naturel_regional': ('Parc naturel régional {}', '{} Regional Nature Park', 'Regionaler Naturpark {}', 'Parco naturale regionale {}', 'Parque natural regional {}'),
    'reserve_biologique_dirigee': ('Réserve biologique dirigée {}', '{} Managed Biological Reserve', 'Gelenktes biologisches Schutzgebiet {}', 'Riserva biologica guidata {}', 'Reserva biológica dirigida {}'),
    'reserve_biologique_integrale': ('Réserve biologique intégrale {}', '{} Strict Biological Reserve', 'Biologisches Totalreservat {}', 'Riserva biologica integrale {}', 'Reserva biológica integral {}'),
    'biotope':             ('Biotope {}', '{} Biotope', 'Biotop {}', 'Biotopo {}', 'Biotopo {}'),
    'espace_sensible':     ('Espace naturel sensible {}', '{} Sensitive Natural Area', 'Sensibles Naturgebiet {}', 'Area naturale sensibile {}', 'Espacio natural sensible {}'),
}

# début de nom -> (langue d'origine, genre). (?i:...) ignore la casse, les sigles sont pris tels quels.
PREFIXES = [
    (r'(?:NSG|Naturschutzgebiet)', 'de', 'reserve'),
    (r'Nationalpark', 'de', 'parc_national'),
    (r'Naturpark', 'de', 'parc_naturel'),
    (r'Biotop', 'de', 'biotope'),
    (r'NPR|[Nn]árodní přírodní rezervace', 'cs', 'reserve_nationale'),
    (r'NPP|[Nn]árodní přírodní památka', 'cs', 'monument_national'),
    (r'PR|[Pp]řírodní rezervace', 'cs', 'reserve'),
    (r'PP|[Pp]řírodní památka', 'cs', 'monument'),
    (r'CHKO', 'cs', 'paysage_protege'),
    (r'Rezerwat(?: [Pp]rzyrody)?', 'pl', 'reserve'),
    (r'(?i:Réserve naturelle nationale)', 'fr', 'reserve_nationale'),
    (r'(?i:Réserve naturelle régionale)', 'fr', 'reserve_regionale'),
    (r'(?i:Réserve naturelle)', 'fr', 'reserve'),
    (r'(?i:Réserve biologique dirigée)', 'fr', 'reserve_biologique_dirigee'),
    (r'(?i:Réserve biologique intégrale)', 'fr', 'reserve_biologique_integrale'),
    (r'(?i:Parc naturel régional)', 'fr', 'parc_naturel_regional'),
    (r'(?i:Parc naturel)', 'fr', 'parc_naturel'),
    (r'(?i:Parc national)', 'fr', 'parc_national'),
    (r'(?i:Espace naturel sensible)', 'fr', 'espace_sensible'),
    (r'(?i:Riserva naturale(?: statale)?)', 'it', 'reserve'),
    (r'(?i:Riserva naturale(?: regionale)? (?:orientata|integrale))', 'it', 'reserve'),
    (r'(?i:Riserva naturale regionale)', 'it', 'reserve_regionale'),
    (r'(?i:Parco nazionale)', 'it', 'parc_national'),
    (r'(?i:Parco naturale regionale|Parco regionale naturale)', 'it', 'parc_naturel_regional'),
    (r'(?i:Parco naturale)', 'it', 'parc_naturel'),
    (r'(?i:Parco regionale)', 'it', 'parc_regional'),
    (r'(?i:Reserva natural(?: parcial| integral)?)', 'es', 'reserve'),
    (r'(?i:Parque nacional)', 'es', 'parc_national'),
    (r'(?i:Parque natural)', 'es', 'parc_naturel'),
    (r'(?i:Parque regional)', 'es', 'parc_regional'),
]

# "des X" devient "X", sauf quand l'article fait partie du nom
ARTICLE_DU_NOM = ('Contamines-Montjoie', 'Écouges')
# qualificatifs en tête du reste : on ne traduit pas le nom plutôt que de mélanger les langues
A_LAISSER = (r"(?i)^(?:- |e |g[ée]ologique|marine|domaniale|protégé|d'intérêt|orientata|integrale|controllata|speciale|marina"
             r"|provinciale|urbano|costiero|local|marinha|regional|dirigida|parcial|de anfibios|veneto del)\b")
# précisions en fin de nom, traduites elles aussi
SUFFIXES = {
    r' \((?:cœur|coeur)\)$': (' (cœur)', ' (core zone)', ' (Kernzone)', ' (zona centrale)', ' (zona central)'),
    r" \(aire d'adhésion\)$": (" (aire d'adhésion)", ' (buffer zone)', ' (Randzone)', ' (area di adesione)', ' (zona de adhesión)'),
    r' \(coeur terrestre et marin\)$': (' (cœur terrestre et marin)', ' (land and marine core zone)',
                                        ' (terrestrische und marine Kernzone)', ' (zona centrale terrestre e marina)',
                                        ' (zona central terrestre y marina)'),
}


def analyse(nom):
    """(langue, genre, reste du nom) pour le préfixe reconnu le plus long, None sinon"""
    trouve = None
    for motif, langue, genre in PREFIXES:
        resultat = re.match(r'(?:%s)\s+(.+)$' % motif, nom)
        if resultat and (trouve is None or len(resultat[1]) < len(trouve[2])):
            trouve = (langue, genre, resultat[1].strip())
    return trouve


def nom_propre(reste, langue):
    """le reste du nom sans son article de liaison, None s'il vaut mieux ne rien traduire"""
    reste = re.sub(r' - zákaz vstupu.*$', '', reste)  # "accès interdit hors des sentiers"
    if re.search(r'[؀-ۿⴰ-⵿]', reste) or re.match(A_LAISSER, reste):
        return None
    if langue == 'fr':
        resultat = re.match(r"(?:de la |de l['’]|des |du |de |d['’])(.+)$", reste)
        if resultat:
            article = reste.startswith('des ') and resultat[1].startswith(ARTICLE_DU_NOM)
            reste = ('Les ' if article else '') + resultat[1]
    elif langue == 'it':
        reste = re.sub(r"^(?:di|del|della|dello|dei|degli|delle) |^d(?:ell)?['’]", '', reste)
    elif langue == 'es':  # couvre aussi le catalan et le portugais
        reste = re.sub(r"^(?:de la|de los|de las|de les|dels|del|de|das|dos|da|do) ", '', reste)
    elif not (reste[0].isupper() or reste[0].isdigit()):
        return None
    return reste[0].upper() + reste[1:]


def propose(nom, noms_existants):
    """(langue d'origine, {langue: nom}) pour les seules langues absentes, None si rien à ajouter"""
    resultat = analyse(nom)
    if not resultat:
        return None
    langue_origine, genre, reste = resultat
    suffixes = ('',) * len(LANGUES)
    for motif, formes in SUFFIXES.items():
        if re.search(motif, reste):
            reste, suffixes = re.sub(motif, '', reste), formes
    propre = nom_propre(reste, langue_origine)
    if not propre:
        return None
    if langue_origine == 'es' and re.match(r'(?:do|da|das|dos) ', reste):
        langue_origine = 'pt'
    nouveaux = {}
    for langue, forme, suffixe in zip(LANGUES, FORMES[genre], suffixes):
        if langue == langue_origine or langue in noms_existants:
            continue
        valeur = propre
        if langue == 'es':
            valeur = 'del ' + propre[3:] if propre.startswith('El ') else 'de ' + propre
        nouveaux[langue] = forme.format(valeur) + suffixe
    return (langue_origine, nouveaux) if nouveaux else None


def texte_copy(champ):
    """annule les échappements du format texte de COPY"""
    return re.sub(r'\\(.)', lambda r: {'t': '\t', 'n': '\n', 'r': '\r'}.get(r[1], r[1]), champ)


def chaine_sql(texte):
    return "'" + texte.replace("'", "''") + "'"


def main():
    if len(sys.argv) < 2:
        sys.exit(__doc__)
    propositions = []
    with open(sys.argv[1], encoding='utf-8') as export:
        for ligne in export:
            id_polygone, nom, noms = (texte_copy(champ) for champ in ligne.rstrip('\n').split('\t'))
            resultat = propose(nom, json.loads(noms))
            if resultat:
                propositions.append((int(id_polygone), nom) + resultat)

    if len(sys.argv) > 2:
        with open(sys.argv[2], 'w', newline='', encoding='utf-8') as fichier:
            tableur = csv.writer(fichier)
            tableur.writerow(['id_polygone', 'nom_polygone', 'langue_origine'] + list(LANGUES))
            for id_polygone, nom, langue_origine, nouveaux in propositions:
                tableur.writerow([id_polygone, nom, langue_origine] + [nouveaux.get(langue, '') for langue in LANGUES])

    print('\\set ON_ERROR_STOP 1\nBEGIN;')
    print('CREATE TEMP TABLE mise_a_jour (id_polygone int, nom text, noms jsonb) ON COMMIT DROP;')
    for id_polygone, nom, _, nouveaux in propositions:
        print('INSERT INTO mise_a_jour VALUES (%d,%s,%s);'
              % (id_polygone, chaine_sql(nom), chaine_sql(json.dumps(nouveaux, ensure_ascii=False))))
    # à droite de || : les noms déjà présents (OSM) l'emportent toujours
    print("UPDATE polygones SET noms = mise_a_jour.noms || COALESCE(polygones.noms,'{}'::jsonb) FROM mise_a_jour\n"
          "  WHERE polygones.id_polygone = mise_a_jour.id_polygone AND polygones.nom_polygone = mise_a_jour.nom;")
    print('COMMIT;')
    print('%d zones à compléter' % len(propositions), file=sys.stderr)


if __name__ == '__main__':
    main()

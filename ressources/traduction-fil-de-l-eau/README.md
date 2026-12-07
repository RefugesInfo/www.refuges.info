# Traduction « au fil de l'eau » de refuges.info

Les contenus ajoutés ou modifiés sur le site sont traduits automatiquement par Claude (Claude Code en mode `-p`),
en quelques minutes, et rangés dans la table `traductions`. En attendant, le site affiche le texte original.

## Priorités du projet de traduction

1. **Nouveaux contenus et contenus modifiés** (commentaires, fiches, pages wiki, forum) : ce dossier.
2. **Stock ancien des commentaires et des fiches** : `stock.py`, en cours.
3. **Vieux messages du forum** : non prioritaire (voir en fin de page).

La priorité se traduit par les seuils de quota : le fil de l'eau passe jusqu'à 90 %, le stock s'arrête avant
(60 % sur 5 h ; sur la semaine 40 % du mercredi au dimanche, 60 % le lundi, 80 % le mardi).

## Fonctionnement

    ajout ou modification (site, forum, modération, SQL à la main)
      -> trigger PostgreSQL : NOTIFY « traduction »
      -> ecoute.py (service systemd refuges-traduction) : mémorise le contenu signalé
      -> fil-eau.py : détection, attente, appel à claude, contrôle, insertion

Tout tourne sur le serveur du site, sous un utilisateur dédié `traduction`. Aucun code PHP ni phpBB n'est modifié.

## Ce qui est traduit

| Contenu | Langues |
|---|---|
| Commentaires | fr, en, it, es, de |
| Fiches (remarques, accès, propriétaires) | fr, en, it, es, de |
| Pages wiki (sauf `bandeau`, `bbcode_tests`) | en, it, es, de |
| Messages du forum et titres de sujets | en, it, es, de |

- **Texte ajouté ou modifié** : traduit quel que soit son âge, dans toutes les langues pas à jour.
- **Autre changement** (visibilité, déplacement d'un sujet ou d'un commentaire, fiche cachée ou réaffichée) :
  traduit seulement s'il a moins d'un mois et n'a aucune traduction. Un grand ménage de modération ne consomme
  donc pas le quota.
- **Traduction périmée** (le texte source a changé, détecté par son empreinte) : refaite.
- Exclus : fiches cachées ou modèles, forums des modérateurs et des contacts, messages avec pièce jointe, titres
  de sujets du forum créé automatiquement depuis les fiches.

## Garde-fous

- Attente de **3 minutes** sans modification avant de traduire, et au moins 3 minutes entre deux appels à Claude.
- Au plus **30 contenus par heure** et 40 000 caractères par appel (protection contre un flot de messages indésirables).
- Passe sautée si le quota Claude (sur 5 h ou sur la semaine) atteint **90 %**, nouvel essai 30 minutes après.
- Les textes sont écrits par des inconnus : Claude n'a que la lecture et l'écriture de fichiers, limitées à un
  dossier de travail jetable. Ni shell, ni accès à la base. La détection, le contrôle (URL, e-mails, balises,
  liens internes, longueur) et l'insertion sont faits par le script.
- Un contenu refusé 3 fois par le contrôle est abandonné (jusqu'à ce que son texte change).
- Les erreurs et un arriéré de plus de 50 contenus sont signalés par mail, de la part de `noreply@refuges.info`.
  Le destinataire n'est pas dans le dépôt : `Environment=TRADUCTION_MAIL=<adresse>` dans
  `/etc/systemd/system/refuges-traduction.service.d/mail.conf` (sinon `root`), et `MAILTO` dans la crontab.

## Fichiers

| Fichier | Emplacement sur le serveur |
|---|---|
| `fil-eau.py`, `ecoute.py`, `stock.py`, `prompt.md`, `quotas.sh` | `/home/users/traduction/fil-eau/` |
| `claude-settings.json` | `/home/users/traduction/.claude/settings.json` |
| `refuges-traduction.service` | `/etc/systemd/system/` |
| `../sql/2026-12-07-triggers-signal-traduction.sql` | à exécuter dans la base |
| `../traduction/contexte.md` et glossaires | lus directement dans le site en production |

Ce dossier est la copie de référence : une modification ici doit être recopiée à la main sur le serveur
(`systemctl restart refuges-traduction` après un changement de `ecoute.py`).

## Installation

1. Créer l'utilisateur `traduction` (dossier personnel en 0700), avec un `~/.pgpass` (0600) pour le rôle PostgreSQL
   propriétaire des tables.
2. Y installer Claude Code (installeur natif). Il faut un processeur avec SSE4.2 : sur une machine virtuelle
   KVM / Proxmox, choisir le type de processeur `host`.
3. Générer un jeton avec `claude setup-token` (possible depuis n'importe quel poste avec un navigateur) et le placer
   dans `/home/users/traduction/jeton.env` (0600) : `CLAUDE_CODE_OAUTH_TOKEN=...`
   **Le jeton est valable un an** (le premier : jusqu'en décembre 2027). Le service envoie un mail chaque
   semaine à partir du onzième mois, d'après la date du fichier `jeton.env`, avec la marche à suivre.
4. Copier les fichiers selon le tableau ci-dessus, exécuter le SQL des triggers, puis
   `systemctl enable --now refuges-traduction`.

## Traduction du stock

`stock.py` traduit les commentaires et fiches anciens, fiches modifiées le plus récemment d'abord. Crontab de
l'utilisateur `traduction` :

    MAILTO=<adresse des alertes>
    MAILFROM=noreply@refuges.info
    */10 * * * * set -a; . "$HOME/jeton.env"; /usr/bin/python3 -I "$HOME/fil-eau/stock.py" >> "$HOME/fil-eau/stock.log"

Quand il n'y a plus rien à traduire, un mail le signale : retirer alors la ligne cron. Diagnostic sans rien traduire :
`python3 -I stock.py --dry` (avec le jeton dans l'environnement).

## Exploitation

- Suivre en direct : `journalctl -u refuges-traduction -f` (une ligne `OK : …` par passe qui traduit).
- Historique avec consommation : `/home/users/traduction/fil-eau/journal.jsonl`
- Voir ce qui est en attente, sans rien écrire : `python3 -I fil-eau.py --dry` (utilisateur `traduction`)
- Arrêter : `systemctl disable --now refuges-traduction`. Retirer les triggers :
  `DROP FUNCTION signaler_traduction() CASCADE;`

## Limites

- Un signal émis pendant que le service est arrêté est perdu. Une passe a lieu au démarrage et toutes les 6 heures,
  mais elle applique la règle d'ancienneté : un vieux contenu jamais traduit, modifié pendant l'arrêt, est à
  modifier de nouveau.
- La suppression d'un message du forum ne purge pas ses traductions.
- Le contrôle automatique ne juge pas la qualité de la langue.

## Projet non prioritaire : traduire tout le forum

À moyen terme, le but est de traduire absolument tout dans les langues du site. Les fiches et commentaires anciens
font l'objet d'un traitement par lots à part. **Le forum ancien n'est pas couvert** : environ 31 000 messages sans
traduction au 7 décembre 2026 (hors forums exclus et messages avec pièce jointe).
Ce chantier n'est pas prioritaire et ne vient qu'après le stock des fiches et commentaires.

## Historique

Jusqu'au 7 décembre 2026, des crons sur une autre machine faisaient ce travail.

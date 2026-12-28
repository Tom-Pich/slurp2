# SLURP v3 : site jdr.pichegru.net

Site de règles + outils de jeu en ligne pour SLURP, moteur de JdR universel (fork maison de GURPS), avec des wikis de background et mes scénarios. Tout est en français (code commenté, contenu, URLs).

## Cas d’usage

Chaque session porte sur un des cas suivants, que j’annonce au début (l’amélioration continue des consignes, plus bas, s’y ajoute toujours) :

- **Code du site** : PHP, pages, JS, SCSS. Le contexte technique se charge selon les fichiers touchés (`.claude/rules/`). Philosophie : le moins de dépendances possible. Tâches en cours : `todo-site.md`.
- **Règles du jeu** (réflexion sur un point de règle, création ou révision d’un avantage, désavantage, compétence…) : lis `ressources-ia/01-base-systeme.md` et `ressources-ia/02-creation-personnage.md`. Le reste du contexte sera fourni au cas par cas.
- **Wiki** (`content/wikis/`) : lis `content/wikis/AGENTS.md` avant de commencer.
- **Scénario** (`scenarii/`) : lis `scenarii/CLAUDE.md`, puis le `0-contexte.md` du scénario concerné.
- **Projet V4** (`projet-v4/`, refonte progressive des règles et du site) : lis `projet-v4/AGENTS.md`, puis `projet-v4/journal.md`, avant de commencer.
- **Autre** : une demande liée à une activité de JdR, mais qui n’entre dans aucune des catégories précédentes (des infos sur une ressource externe, des outils, la création ou l’amélioration d’un skill IA, etc). Inutile de charger des ressources dans ce cas. Je t’indiquerai mon besoin clairement.

Les listes de `ressources-ia/` (compétences, avantages/désavantages, sorts) sont volumineuses : y chercher au besoin, ne pas les lire en entier, sauf si un skill le prévoit. Elles sont **générées depuis la base de données** : ne jamais les modifier à la main. Pour changer un avantage, une compétence ou un sort, propose-moi le texte : je le saisis sur le site, puis je régénère la liste.

## Accès en ligne à `scenarii/`

Les fichiers des dossiers de `scenarii/` (HTML, Markdown, images) sont accessibles en ligne par leur adresse : **c’est voulu**. Ne pas le signaler, ni proposer de filtrage. En prod, la racine d’un dossier de scénario renvoie un 403, ce qui suffit à éviter un accès par erreur.

## Amélioration continue des consignes

Quel que soit le cas d’usage, si une consigne (`AGENTS.md`, `CLAUDE.md`, skills, `.claude/rules/`) se révèle peu claire, inadaptée, manquante ou contradictoire pendant le travail, **signale-le de toi-même** : le fichier, le problème constaté, la correction proposée, en quelques lignes et en fin de réponse. Ne modifie le fichier qu’après mon accord. Pas de remarque de principe : seulement ce qui a gêné, ou aurait pu gêner, le travail en cours.

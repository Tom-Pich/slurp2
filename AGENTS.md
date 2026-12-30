# SLURP v3 : site jdr.pichegru.net

Site de règles + outils de jeu en ligne pour SLURP, moteur de JdR universel (fork maison de GURPS), avec des wikis de background et mes scénarios. Tout est en français (code commenté, contenu, URLs).

## Cas d’usage

Chaque session porte sur un des cas suivants, que j’annonce au début (l’amélioration continue des consignes, plus bas, s’y ajoute toujours) :

- **Code du site** : PHP, pages, JS, SCSS. Le contexte technique se charge selon les fichiers touchés (`.claude/rules/`). Philosophie : le moins de dépendances possible. Tâches en cours : `todo-site.md`.
- **Règles du jeu** (réflexion sur un point de règle, création ou révision d’un avantage, désavantage, compétence…) : lis `ressources-ia/01-base-systeme.md` et `ressources-ia/02-creation-personnage.md`. Le reste du contexte sera fourni au cas par cas.
- **Wiki** (`content/wikis/`) : lis `content/wikis/AGENTS.md` avant de commencer.
- **Scénario** (`scenarii/`) : lis `scenarii/CLAUDE.md`, puis le `0-contexte.md` du scénario concerné.
- **Autre** : une demande liée à une activité de JdR, mais qui n’entre dans aucune des catégories précédentes (des infos sur une ressource externe, des outils, la création ou l’amélioration d’un skill IA, etc). Inutile de charger des ressources dans ce cas. Je t’indiquerai mon besoin clairement.

Les listes de `ressources-ia/` (compétences, avantages/désavantages, sorts) sont volumineuses : y chercher au besoin, ne pas les lire en entier, sauf si un skill le prévoit. Elles sont **générées depuis la base de données** : ne jamais les modifier à la main. Pour changer un avantage, une compétence ou un sort, propose-moi le texte : je le saisis sur le site, puis je régénère la liste.

## Suivi des tâches

`todo-site.md` est notre suivi commun, à lire avant de travailler sur le code, les règles ou les wikis, et à tenir à jour dès qu’un point évolue. Trois rubriques (Code, Règles, Wikis), chacune divisée en « Décidé » et « Réflexion ».

- Un item n’est « Décidé » qu’avec mon accord explicite. Tes propositions restent en « Réflexion ».
- Un item terminé est retiré. S’il se voit côté joueurs, ajoute-le au même moment à `newsletters/nouveautés.md`.
- Un item à cheval entre Règles et Code est rangé selon ce qu’il reste à faire : concevoir ou implémenter.
- Les scénarios n’y figurent que pour leur rendu et leur arborescence (rubrique Code), jamais pour leur contenu.
- Chaque item tient en quelques lignes. Un item abandonné est supprimé ; s’il risque d’être reproposé, garde une ligne « Écarté » avec la raison.

`newsletters/nouveautés.md` rassemble les nouveautés à annoncer aux joueurs ; il est vidé (titre conservé) après chaque envoi.

## Principes

- **Aucun fichier de code modifié sans mon accord explicite.** Lire et exécuter du code en local est permis ; les scripts d’essai vont dans le dossier temporaire, pas dans le dépôt.
- **Évolution par couches successives**, pas de refonte totale : le site reste utilisable en permanence.
- **L’IA est facultative** : tout ce qu’elle permet de résoudre en partie doit pouvoir l’être par le site. Le MJ reste humain, les dés (virtuels ou non) restent.
- **PHP gère les règles et les jets de dés, JS l’affichage.** C’est l’objectif : beaucoup de jets sont encore faits en JS.
- **Règles** : personnages riches, mais création et évolution simples ; calculs éventuellement complexes, puisque faits par ordinateur ; personnages existants compatibles, nativement ou par conversion. Seuls comptent les jets et saisies demandés aux humains. Le code calcule la gravité, les tables apportent la variété.

## Accès en ligne à `scenarii/`

Les fichiers des dossiers de `scenarii/` (HTML, Markdown, images) sont accessibles en ligne par leur adresse : **c’est voulu**. Ne pas le signaler, ni proposer de filtrage. En prod, la racine d’un dossier de scénario renvoie un 403, ce qui suffit à éviter un accès par erreur.

## Amélioration continue des consignes

Quel que soit le cas d’usage, si une consigne (`AGENTS.md`, `CLAUDE.md`, skills, `.claude/rules/`) se révèle peu claire, inadaptée, manquante ou contradictoire pendant le travail, **signale-le de toi-même** : le fichier, le problème constaté, la correction proposée, en quelques lignes et en fin de réponse. Ne modifie le fichier qu’après mon accord. Pas de remarque de principe : seulement ce qui a gêné, ou aurait pu gêner, le travail en cours.

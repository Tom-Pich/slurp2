---
name: audit-consignes
description: Audit des consignes données à Claude dans ce dépôt (AGENTS.md, CLAUDE.md, .claude/rules/, .claude/skills/) — contradictions, points flous, renvois cassés, décalages avec le code et les fichiers réels, manques, doublons à factoriser — puis corrections après accord. À utiliser quand je demande de vérifier, relire ou optimiser les consignes, les rules ou les skills, en général après la création ou la modification d’un skill.
---

# Audit des consignes

Objectif : des consignes **cohérentes entre elles, conformes à la réalité du dépôt, et sans texte inutile**. Deux temps : un audit en lecture seule, puis les corrections que j’ai validées.

« Je » me désigne, « tu » te désigne.

## 1. Tout lire

- Tous les `AGENTS.md` et `CLAUDE.md` du dépôt (hors `vendor/`, `node_modules/`, `newsletters/`), tous les fichiers de `.claude/rules/` et de `.claude/skills/`, **en entier**. Les inventorier par une recherche, pas de mémoire.
- `git diff` et `git log` sur ces fichiers : ce qui vient de changer est la première source de décalages. Pour chaque changement, chercher ce qui en dépend ailleurs.
- Mes consignes globales (`~/.claude/CLAUDE.md`) et ta mémoire du projet, pour repérer les contradictions.

## 2. Confronter à la réalité

Une consigne peut être claire et fausse. Vérifier, sans rien supposer :

- **Fichiers et dossiers cités** : ils existent, au bon endroit, sous ce nom.
- **Renvois** : numéros de section (§) entre skills, numéros de ligne de `ressources-ia/guide-ecriture-scenario.md`, titres cités.
- **Code** : routes, classes, constantes, commandes npm, formats JSON documentés en tête des contrôleurs.
- **Formats** : gabarit `scenarii/template-scenario.html`, classes de `scenarii/scenario.css` (format actuel) et de `scenarii/scenarii.css` (ancien format, livrets), noms exacts des listes de règles.
- **Usage réel** : comparer aux scénarios existants (`0-contexte.md`, fichiers présents, titres). Un écart se corrige d’un côté ou de l’autre : c’est à moi de choisir.
- **Fonctionnement de Claude Code** (champs d’en-tête, chargement des rules…) : en cas de doute, consulter la documentation officielle (`https://code.claude.com/docs/en/skills.md`, `memory.md`).

## 3. Ce qu’il faut chercher

- **Contradictions** : entre deux fichiers, ou entre une règle générale et un skill qui y déroge sans que l’exception soit prévue.
- **Portée** : une règle importante rangée dans un fichier qui ne se charge pas au moment où elle sert (une rule ne se charge que pour ses `paths`, un skill que s’il est appelé).
- **Enchaînements** : suivre un travail complet d’un skill à l’autre (brainstorming ou yolo → développement → création de PJ → séance → entre deux séances → épisode suivant). Ce qu’un skill produit est-il connu et lu par le suivant ? Une étape n’est-elle prise en charge par personne ?
- **Impasses** : un cas annoncé, mais dont la marche à suivre manque.
- **Flou** : une consigne que tu pourrais interpréter de deux façons. Dire lesquelles.
- **Retards** : résumés de `scenarii/AGENTS.md`, `description` d’un skill ou nombre d’étapes qui ne suivent plus le contenu.
- **Doublons** : un même texte à deux endroits. Le garder là où il est toujours chargé au bon moment, et renvoyer ailleurs. Ne pas factoriser si les deux fichiers ne se chargent pas ensemble.
- **Texte inutile** : ce que tu ferais de toute façon, ou ce qui se déduit du code.
- **Convention** : « je » pour moi, « tu » pour toi ; dans les skills, « le MJ » me désigne aussi.

## 4. Rapport

Dans la conversation, sans rien modifier et sans créer de fichier :

- une phrase de bilan, puis une liste **numérotée en continu**, groupée : *important* (fait échouer ou fausse un travail), *contradictions et points flous*, *factorisations* ;
- pour chaque point : le fichier, le problème, sa conséquence concrète, la correction proposée, en deux ou trois lignes ;
- seulement ce que tu as vérifié ; signaler comme tel ce qui reste une hypothèse ;
- dire aussi ce qu’il vaut mieux laisser en l’état. Pas de remarque de principe, pas de remplissage : si tout va bien, le dire ;
- finir par les seules décisions qui me reviennent, avec ton choix par défaut.

**Arrêt** : attendre ma réponse.

## 5. Corrections

- Appliquer ce que j’ai validé, et rien d’autre. Changements minimaux, dans le ton du fichier.
- Si un point me paraît obscur, ou si ma réponse te laisse un doute : **une question à la fois**, avec un exemple concret, en attendant ma réponse avant la suivante.
- Après coup, vérifier les renvois touchés (sections renumérotées, titres modifiés) et les fichiers qui résument ceux que tu as changés.
- Terminer par ce qui a été fait, et les choix que tu as dû faire seul.

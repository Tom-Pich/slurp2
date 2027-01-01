---
paths:
  - "index.php"
  - "config.php"
  - "composer.json"
  - ".htaccess"
  - "src/**"
  - "content/tests/**"
---

# Back-end PHP

Production : https://jdr.pichegru.net ; en local, vhost Apache `site-jdr`.

## Routage

**`index.php` = front controller unique** (tout est réécrit vers lui par `.htaccess`). Il dispatche selon le 1er segment d’URL :
- `/api/*` → méthodes de `ApiController` (calculs de règles renvoyés en JSON/HTML pour les widgets JS).
- `/submit/*` → traitements de formulaires, généralement des méthodes statiques `process*Submit` / `create*` / `update*` sur les entités.
- `/generate-md/{magie|avdesav|competences|guide-scenario}` → génération Markdown (`Generate*Controller`), écrite dans `ressources-ia/`. Ne jamais éditer ces fichiers à la main : modifier la source, puis régénérer. Les entrées viennent de la base de données, les généralités par catégorie, des constantes `AvDesav::CATEGORIES_INTRO` et `Skill::CATEGORIES_INTRO`. `guide-ecriture-scenario.md` vient de la page `content/pages/s01-scenario.php` (`GenerateGuideController`, extension DOM, PHP ≥ 8.4) : sans l’intro ni le dernier `<article>`.
- `/personnage-fiche` et `/personnage-gestion` (`?perso=ID`) → pages personnage avec `Character::checkClearance()`.
- `/wiki/{wiki}/{article}` → articles de `content/wikis/{wiki}/`, déclarés dans `_data.php` (voir `content/wikis/readme.md`).
- `/questionnaire-pj/{nom}` → questionnaire de PJ, sans compte (`QuestionnaireController`, format du JSON documenté en tête). Les questions (`{nom}.json`) et les réponses (`{nom}-reponses.md`) sont dans `scenarii/{scénario}/pj/`. Envoi : `/submit/questionnaire-pj`.
- `/submit/import-character` → import d’un personnage en JSON depuis `personnage-gestion` (`CharacterImportController`, format documenté en tête). MJ seulement, personnage au statut « Création », tout ou rien.
- `/submit/export-group?groupe=ID` (GET) → fiches des PJ d’un groupe en Markdown, téléchargées (`GroupExportController`). MJ du groupe ou admin. La colonne `Résumé` de `persos` est réservée au MJ : ne jamais l’ajouter à l’entité `Character`, que `/api/get-character` renvoie en entier au joueur.
- `/submit/update-character-state` → mise à jour partielle de l’état d’un personnage (clé absente = inchangée, vide = valeur par défaut), réservée au MJ (`Character::isGameMaster()`, et non `checkClearance()`), avec jeton CSRF. Appelée par le gestionnaire MJ et la table de jeu.
- sinon page standard, déclarée dans `content/pages/_pages-data.php`.

Ajouter une route = ajouter un `case` dans `index.php`.

## Sécurité / droits

- `Firewall::check(bool)` (sinon 404), `Firewall::filter(int)` compare à `$_SESSION["Statut"]` (0 anonyme, 1 joueur, 2 MJ, 3 admin), `Firewall::checkToken()` pour le CSRF.
- Toute erreur d’accès renvoie volontairement une 404.
- Session d’un joueur expirée (`SESSION_DURATION`) ou empreinte de navigateur différente : `LogController::checkSessionValidity()` le repasse en invité **sans rediriger**, et la requête continue. `$_SESSION["session-expired"]` sert à le prévenir (alerte de `main.js`, ou message de la 404).
- Les sessions sont stockées dans `/sessions` (interdit d’accès web, hors git sauf son `.htaccess`).

## `src/` (PSR-4 `App\` → `src/`)

- `Entity/` : objets métier, avec logique de règles et traitement des submits ; `Character` est central, `processCharacter()` calcule les scores dérivés.
- `Repository/` : PDO, connexion singleton dans `AbstractRepository`. La base MySQL n’est pas versionnée. Tables : `av_desav`, `competences`, `creatures`, `groupes` (un MJ et ses PJ), `magie_collèges`, `magie_sorts` (rattachés à un ou plusieurs collèges), `objets` (peuvent être sans possesseur), `persos`, `pouvoirs` (encapsule un sort ou un avantage), `psi_disciplines`, `psi_pouvoirs`, `utilisateurs` (statuts 1 à 3).
- `Rules/` : calculs de règles (blessures, critiques, armes, explosions…), appelés par `ApiController`.
- `Generator/` : PNJ, tables aléatoires.
- `Lib/` : DotEnv, Firewall, DiceManager, TextParser…

`composer.json` ne sert qu’à l’autoload PSR-4 ; `vendor/` est versionné. Après ajout d’une classe, l’autoload suffit (pas de `composer dump-autoload` sauf changement de mapping).

## `config.php`

- Constantes globales.
- `VERSION` sert de cache-busting (`?v=`) : l’incrémenter à chaque release (les commits sont nommés `vX.Y.Z …`).
- `PRODUCTION` bascule entre `*.js` et `*.min.js` dans les templates.
- `CHARACTER_SHEET_VERSION` choisit le template `personnage-fiche-vN.php`.
- Secrets dans `.env` (chargé via `App\Lib\DotEnv` dans `$_ENV`).

## Déploiement

Je déploie moi-même avec `xsync` (`rsync --delete`), y compris `scenarii/`, pourtant hors git. Les fichiers écrits par le serveur (portraits, images des créatures, `characters-backup/`, `php-errors.log`, `*-reponses.md`) ne sont jamais envoyés, seulement récupérés par `xsync pull jdr`. `/sessions/` et `/php.ini` sont exclus dans les deux sens. Toujours faire le push avant le pull. Tout nouveau type de fichier écrit par le serveur doit être ajouté à `push_options` dans `xsync` : me le signaler.

Hébergement : Ionos mutualisé, PHP en `cgi-fcgi` (relancé à chaque page, donc aucun cache en mémoire), MySQL sur un autre serveur (environ 0,8 ms par requête : éviter les requêtes en boucle). `php.ini`, présent seulement en prod à la racine du site, active OPcache sur disque ; le cache est dans `.opcache/`, à la racine de l’hébergement, hors du site. Si ce chemin devient invalide, PHP peut refuser de démarrer.

## Tests

Pas de suite de tests automatisée ni de linter. Les « tests » sont des scripts PHP de debug dans `content/tests/`, à inclure manuellement depuis `content/pages/test.php` (page `/test`, réservée au statut 3).

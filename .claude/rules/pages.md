---
paths:
  - "content/pages/**"
  - "content/components/**"
  - "src/Controller/PageController.php"
---

# Pages et templates

- Une page standard = une entrée dans `content/pages/_pages-data.php` + un fichier dans `content/pages/`. Les clés possibles sont documentées dans `PageController`.
- Restriction d’accès d’une page : clé `access-restriction` (statuts : 0 anonyme, 1 joueur, 2 MJ, 3 admin). Toute erreur d’accès renvoie volontairement une 404.
- `PageController::show()` assemble `content/components/header.php` + asides optionnels (`aside-left`/`aside-right` = composants de `content/components/`) + fichier de page + footer.
- Les fichiers de `content/` sont des templates PHP inclus : ils ont accès à `$page` et au `$payload` (ex. `$character`).
- Les templates chargent `*.js` ou `*.min.js` selon la constante `PRODUCTION` de `config.php`, avec `?v=VERSION` pour le cache-busting.
- Fiche personnage : `CHARACTER_SHEET_VERSION` (dans `config.php`) choisit le template `personnage-fiche-vN.php`.
- Table de jeu (`table_jeu.php` + `scripts/game-table.js`) : widgets d’aide au MJ, état persistant en `localStorage` (versionné, reset si la version change).

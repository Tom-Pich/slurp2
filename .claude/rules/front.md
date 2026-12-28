---
paths:
  - "scripts/**"
  - "sass/**"
  - "webpack.config.js"
  - "package.json"
  - "jdr-chat/**"
---

# Front (JS, SCSS, chat)

## Commandes

```bash
npm run sass      # watch SCSS → styles.min.css (compressé)
npm run sass-once # compile une seule fois
npm run webpack   # bundle les entrées JS → scripts/*.min.js
npm run chat      # serveur WebSocket de chat local (jdr-chat/, port 1337)
npm run live      # browser-sync en proxy sur site-jdr (vhost Apache local)
```

## JavaScript

- Modules ES natifs, sans framework. Le moins de dépendances possible : seules libs, Morphdom vendorisé (`scripts/vendor/`), TinyMCE côté admin via CDN et Three.js vendorisé (`scripts/vendor/three.module.min.js`), réservé aux scènes 3D.
- Entrées webpack listées dans `webpack.config.js` (une par page/fonction : `main`, `character-sheet`, `game-table`, `chat-window`…), sorties `scripts/[name].min.js` **versionnées**.
- **Après modification d’un JS source, lancer `npm run webpack`** : en `PRODUCTION = true`, le site charge les `.min.js`.
- Fichiers non bundlés (ex. `magical-items.js`, `scenario-generator.js`) : chargés directement.
- Scènes 3D (`scripts/scene-3d/`, skill `scene-3d`) : moteur commun aux pages `scenarii/*/assets/3d/*.html`, **hors webpack**, chargé directement avec `?v=N` (à incrémenter dans toutes les scènes après modification).
- Modules partagés : `lib/dom-utils.js` (`qs`, `qsa`, `ce`), `utilities.js`, `dice-utilities.js`, `fetch-utilities.js` (appels `/api/*`), `ws-utilities.js` (WebSocket avec reconnexion/heartbeat), `update-dom.js` (Morphdom).
- Table de jeu (`game-table.js`) : état persistant en `localStorage` (versionné, reset si la version change).

## SCSS

- `sass/main.scss` → `styles.min.css` (versionné). **Après modification d’un SCSS, lancer `npm run sass-once`** (`npm run sass` tourne en continu : ne pas le lancer toi-même).
- Thèmes/modes d’affichage (clair/sombre, compact, thème) pilotés par `data-preset`, `data-theme` et la classe `compact`, stockés dans `$_SESSION["user-options"]` et propagés entre onglets via `BroadcastChannel("display-options")`.

## Chat WebSocket (`jdr-chat/`)

- Serveur Node (`server.js`, lib `websocket`) : HTTP local port 1337, HTTPS/WSS sur le VPS (`wss://web-chat.pichegru.net`) ; `env.js` exporte `local`.
- Les messages (`Message` dans `ws-utilities.js`) portent une clé partagée `WS_KEY` définie dans `config.php`.

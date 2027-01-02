---
name: scene-3d
description: Création ou modification d’une scène 3D explorable dans le navigateur (Three.js) pour un scénario de JdR (scenarii/) — un lieu fidèle au scénario, à ses illustrations et à ses plans, que les joueurs parcourent à la première personne (lampe torche, pluie, portes, sons), avec les variantes réservées au MJ notées dans le scénario. À utiliser quand le MJ demande une scène, un décor ou un lieu en 3D, ou veut retoucher une scène existante.
---

# Scènes 3D explorables

Objectif : un lieu **fidèle au scénario**, que les joueurs explorent depuis un simple lien, et qui s’arrête là où la partie reprend à table. À réserver aux lieux forts, où la géographie compte.

## 1. Fichiers

- **Une scène** : `scenarii/<scénario>/assets/3d/<lieu>.html`, page autonome (décor, zones, actions).
- **Moteur commun** : `scripts/scene-3d/scene-3d.js` et `.css` (rendu, textures dessinées, construction, végétation, pluie, lampe, sons, commandes, boucle). Lire son en-tête et la documentation de `lance()` avant de commencer. Ce qui servirait à une autre scène va dans le moteur ; ce qui est propre au lieu reste dans la page. **Toute modification du moteur demande l’accord préalable du MJ**, y compris pendant un premier jet ou une retouche.
- **Three.js** : `scripts/vendor/three.module.min.js`. Pas d’autre dépendance, pas de webpack.
- **Cache** : les pages appellent le moteur avec `?v=N`. Après une modification du moteur, incrémenter N dans **toutes** les scènes et les retester.
- **Adresses** : depuis la racine du site (`/scripts/…`, `/assets/sound-effects/…`), pour marcher à l’identique en local et en prod après synchronisation.

## 2. Cadrage, avant de coder

1. Lire le `0-contexte.md` du scénario, puis dans `2-scenario.html` la scène concernée et tout ce qui touche au lieu (géographie, chronologie, PNJ présents).
2. Regarder les illustrations et plans du lieu dans `assets/`, et `assets/prompts-images.md` (éléments canon).
3. **Signaler les contradictions** entre texte, images et plans (ouvertures, position des portes, porte fermée à clé…) : le MJ tranche.
4. Proposer un cadrage de quelques lignes et **attendre l’accord** :
   - moment, météo, lumière, point de départ ;
   - où l’on peut aller, ce que l’on peut actionner, où la scène s’arrête ;
   - **indices et secrets** : lister ceux qui seraient visibles. N’en montrer aucun sans l’accord du MJ, à chaque fois ;
   - variantes utiles au MJ (porte déverrouillée, autre heure…) ;
   - style : encre et lavis par défaut (celui du moteur), ou adapté à la palette du scénario.

Après l’accord, livrer directement un premier jet, sans autre étape intermédiaire. Pour une simple retouche, pas de cadrage.

## 3. Construction

- **Échelle** : en mètres, d’après le plan (fixer la valeur d’un pixel à partir d’une porte, environ 0,9 m). Regrouper les cotes en constantes nommées.
- **Matériaux intérieurs** : `matInt` (insensible à la lueur du ciel), sinon l’intérieur n’est jamais noir.
- **Collisions** : fonction `libre(x, z)`, faite de rectangles (`dans`) et de cercles. Garder le joueur à 0,45 m au moins des murs, 1 m devant une porte. Vérifier qu’aucun buisson ne bloque un passage.
- **Pas d’invention à conséquence** : un détail ajouté (objet, vêtement, trace) peut être pris pour un indice. S’en tenir au décor banal et signaler ce qui est inventé.
- **Rien de secret dans la page**, même invisible à l’écran, au-delà de ce que le MJ a accepté.
- **Sons** : toujours par `sons` de `lance()` ou par `piste()`, jamais par `new Audio()` : c’est ce qui affiche l’alerte « Fichier son manquant : URL ». Fichiers dans `/assets/sound-effects/` (hors git) ; vérifier d’abord ce qui existe. Les bruits brefs (pas, grincement, serrure) sont synthétisés (`bruit`, `grince`).

## 4. Variantes du MJ

- Une variante s’active par la fin de l’adresse, lue au moment de l’action : `#ouverte`.
- **Toujours l’écrire dans `2-scenario.html`**, à la scène concernée, dans un encadré « Scène 3D (MJ) » (`<aside>` avec `<p class="fw-700">` pour le titre) : lien normal, lien de chaque variante, quand l’envoyer, où la scène s’arrête. Suivre `scenarii/AGENTS.md` pour la modification du fichier (rouge compris). C’est là que le MJ la retrouvera en rejouant le scénario.
- La rappeler dans le commentaire d’en-tête de la page.

## 5. Vérification

Ne rien livrer sans l’avoir vu tourner :

- piloter Chrome (`/usr/bin/google-chrome`) avec `playwright-core`, installé dans le dossier temporaire de la session, jamais dans le dépôt ; options `--use-angle=gl --enable-gpu --ignore-gpu-blocklist` ;
- adresse locale : `http://site-jdr/scenarii/<scénario>/assets/3d/<lieu>.html` ; `window.scene3d.joueur` permet de placer le joueur ;
- faire le parcours **au clavier**, essayer chaque action et chaque variante, puis l’affichage mobile ; aucune erreur dans la console, aucune alerte de son ;
- **regarder les captures** : proportions, zones brûlées ou trop noires, textures couchées, objets qui flottent, vue bouchée à hauteur d’yeux ;
- viser au moins 40 images/s.

Le son et un vrai téléphone ne peuvent pas être vérifiés ainsi : le dire au MJ.

## 6. Livraison

- Lien local, lien de chaque variante, commandes en une ligne.
- Ce qui a été inventé, ce qui n’a pas été vérifié.
- Ajouter la scène dans `assets/prompts-images.md`, sous l’image du lieu, si elle y figure.
- Déploiement : le MJ synchronise tout le site. Une scène a besoin de sa page, de `scripts/scene-3d/`, de `scripts/vendor/three.module.min.js` et de ses sons.

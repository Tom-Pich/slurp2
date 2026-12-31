---
name: illustrations
description: Rédaction de prompts pour générer les illustrations d’un scénario de JdR (scenarii/) — vues d’ambiance des lieux, portraits de PNJ et de PJ, cartes et plans — dans un style graphique cohérent (digital painting semi-réaliste par défaut), pour Nano Banana (Gemini). Tient un fichier assets/prompts-images.md par scénario. À utiliser quand le MJ demande des illustrations, des images, des portraits ou des cartes pour un scénario, ou veut en changer le style, la palette ou l’ambiance.
---

# Prompts d’illustration

Objectif : des prompts **prêts à coller**, fidèles au scénario, qui produisent une série d’images **homogène** (même style, même palette, d’une image à l’autre). Le MJ choisit les images ; tu proposes, il valide ou corrige.

## 1. Démarrage

1. Lire le `0-contexte.md` du scénario, puis les passages du scénario qui décrivent l’image demandée (texte à lire, fiche PNJ, annexe géographie). Pas besoin de relire tout le scénario à chaque image.
2. Lire `assets/prompts-images.md` dans le dossier du scénario, s’il existe : style déjà validé, images déjà faites. Le sous-dossier `assets/` contient aussi les illustrations et plans générés.
3. **Palette et ambiance du scénario** : si `assets/prompts-images.md` n’a pas de section « **Palette et ambiance** », en proposer une (style : socle par défaut du § 4 ou écart au socle, palette de 3-4 couleurs, ambiance en quelques mots, clichés à exclure), tirée du ton et du cadre (et des images déjà présentes dans `assets/`, s’il y en a) ; l’écrire au début du fichier, juste après le titre principal, avec la mention « (à valider) » jusqu’à l’accord du MJ. **La présenter aussi dans la réponse**, avant le premier prompt : style et palette proposés, une ou deux variantes en une ligne chacune, et le rappel que la première image validée fixera le style de toute la série. Donner quand même le prompt, écrit avec la proposition principale.
4. **Créer `assets/prompts-images.md` s’il n’existe pas** (modèle au § 8), dès le premier prompt demandé et **quel que soit le contexte de l’appel** : demande directe du MJ, ou depuis un autre skill (`creation-pj`…). Ne pas attendre de validation ni demander l’accord du MJ pour le créer. Il contient alors la palette et le style ; les prompts n’y entrent qu’une fois leur image validée (§ 8).
5. **Changement de palette ou de style** : mettre à jour les sections « Palette et ambiance » et « Style » de `assets/prompts-images.md`, puis demander au MJ si les images déjà validées sont à refaire ; ne plus les joindre comme référence de style.

## 2. L’outil : Nano Banana (Gemini)

- Prompt en **anglais**, en langage naturel (phrases, pas de liste de mots-clés).
- **Pas de prompt négatif séparé** : les exclusions s’écrivent dans le prompt (« No people, no text »).
- **Format dans le prompt** (« Wide 16:9 landscape illustration ») ; s’il n’est pas respecté, le redemander dans un second message.
- **Cohérence par référence** : la première image validée sert de référence de style ; pour les suivantes, le MJ la joint et le prompt commence par « Same art style as the reference image. ». Un PNJ récurrent : joindre son portrait validé. Choix de la référence :
  - lieu → une vue d’ambiance validée ; portrait → un portrait validé (à défaut, une vue d’ambiance) ;
  - plan → pas de référence de style, sauf le plan de l’étage inférieur ;
  - jamais une image d’un autre style (plan noir et blanc ↔ illustration couleur) comme référence de style.
- **Plusieurs images jointes** : l’ordre d’envoi n’est pas maîtrisé (tri alphabétique). Désigner chaque image par son contenu (« the innkeeper portrait », « the aerial view of the village »), jamais par son rang.
- **Cohérence géographique** : si le lieu est déjà visible sur une image validée (vue d’ensemble, autre angle), la joindre **dès le premier prompt** comme référence de disposition (« match the layout of the aerial view of the village ») et décrire le lieu en accord avec elle (côte, plage, digue, position des bâtiments).
- **Texte dans l’image** : Nano Banana gère à peu près un texte court (enseigne, panneau), avec des coquilles possibles. Le tenter ; repli : « Make the sign blank, no text ». Une coquille discrète peut être acceptée.
- **Retouche itérative** : pour corriger une image, proposer une instruction courte (« Make the sky darker, remove the car ») plutôt qu’un nouveau prompt complet. Une seule modification par retouche. « Keep everything else exactly the same » convient à un petit ajout, mais bloque une modification d’envergure : pour redessiner une zone, nommer ce qui doit rester intact et laisser le reste libre. Pour aligner une image sur la disposition d’une autre, joindre celle-ci comme référence (« match the layout of the aerial view of the village »).

## 3. Structure d’un prompt

Dans cet ordre :

1. Phrase de référence, si une image est jointe (« Same art style as the reference image. », § 2)
2. Format et cadrage (point de vue, plan large ou serré)
3. Sujet principal
4. Détails concrets **tirés du scénario** (matériaux, couleurs, objets, météo)
5. Heure, lumière, saison
6. Ambiance (deux ou trois adjectifs)
7. Exclusions
8. Bloc de style (§ 4), à la fin, sur une ligne commençant par « Style: »

## 4. Style par défaut

Socle commun à tous les scénarios ; seule la partie palette change, selon le `assets/prompts-images.md` du scénario :

```
Style: semi-realistic digital painting with subtle ink outlines, textured brushwork, moody graphic novel atmosphere, muted desaturated palette of <PALETTE DU SCÉNARIO>. Not photorealistic, no photographic details.
```

Un scénario peut s’écarter du socle (autre genre, autre époque) si son `assets/prompts-images.md` le précise.

### Image hors palette

Exception, **seulement à la demande du MJ** : une image dont la palette et l’ambiance diffèrent de celles du scénario (autre moment, autre lieu, flash-back…). Seule cette image est concernée :

- garder la technique du socle (« semi-realistic digital painting with subtle ink outlines, textured brushwork »), mais remplacer **la palette et les mots d’ambiance** : « moody graphic novel atmosphere » et « muted desaturated » contrediraient une scène vive et gaie ;
- ne **jamais** s’en servir comme référence de style pour les autres images ; elle ne compte pas non plus comme la « première image validée » qui fixe le style de la série ;
- ne pas modifier la section « Palette et ambiance » du scénario ; une fois l’image validée, l’inscrire sous « Hors palette » (§ 8), avec sa palette propre.

## 5. Règles par type d’image

### Vues d’ambiance (lieux)

- **Fidèle au texte lu aux joueurs** : reprendre ses détails, ne rien montrer qu’il ne montre pas. Si le scénario veut qu’un élément reste discret (« montrer sans désigner »), le prompt le rend discret (« barely visible, half-hidden by mist »).
- **Pas de personnages** par défaut, sauf si la scène demande une foule ou de l’activité (port, marché) : silhouettes anonymes. Jamais les PJ : leur apparence appartient aux joueurs.
- **Exclure les clichés** du cadre que les générateurs ajoutent d’office (ex. : phare et château pour le pays de Galles).
- Format 16:9.

### Portraits de PNJ

- Partir de la **fiche PNJ** : âge, carrure, cheveux, vêtements, accessoire marquant.
- Montrer le personnage **tel que les PJ le voient**, jamais son secret : un antagoniste jovial a l’air jovial ; au plus, un détail ambigu.
- Plan taille ou buste, fond suggérant son lieu (bar, chapelle, ferme), flou et peu détaillé.
- Format 3:4 (portrait).
- Si la fiche ne suffit pas (traits du visage, couleur d’yeux), compléter et **signaler ce que tu as inventé**.

### Portraits de PJ (questionnaire)

Portrait facultatif, affiché en haut du questionnaire en ligne envoyé au joueur (skill `creation-pj`). Seulement à la demande du MJ.

- Partir du **descriptif destiné au joueur** (`intro` du JSON), puis de la fiche du PJ si elle existe. Si le JSON n’est pas encore écrit (cas courant : `creation-pj` propose le portrait dès l’étape du contexte), partir de la description du PJ dans le scénario, sans ses spoilers.
- **Pose et décor libres** d’un PJ à l’autre : seul le style est commun. Le décor doit être compatible avec le contexte du scénario ou celui du PJ.
- **Ne rien anticiper** : aucun détail qui correspond à une réponse possible du questionnaire (objet fétiche, signe de richesse, trait de caractère marqué…), sauf si le joueur l’a déjà choisie.
- **Ne rien révéler** de l’intrigue, décor compris.
- Tête et épaules, visage lisible en petit (affichage à 220 px de large), fond flou et peu détaillé.
- Format carré (1:1).
- **Âge apparent** : vérifier sur l’image qu’il correspond à la fiche. Le générateur rajeunit volontiers ; retouche : « Make this man look 35 to 38 years old: light crow's feet, faint lines on the forehead… Keep the same person ».
- **Signaler ce que tu as inventé**, comme pour un PNJ.
- **Plusieurs groupes** : un portrait tiré de la seule description du scénario est commun. S’il intègre un choix d’un joueur, ajouter le groupe au nom de l’image s’il ne le distingue pas déjà (`PJ-Joueur-<groupe>.jpeg`) et à son titre dans `prompts-images.md`.
- **Garder l’image dans sa taille d’origine**, sans la réduire ni proposer de le faire : elle resservira dans la fiche de personnage, et le temps de chargement du questionnaire n’est pas un problème. Son chemin depuis `assets/` va dans la clé `portrait` du JSON.

### Cartes et plans

Limites à connaître et à rappeler au MJ : les générateurs **écrivent mal** (texte déformé) et **respectent mal une disposition précise**.

- **Aucun texte** dans l’image (« no text, no labels, no letters ») : le MJ ajoute les légendes ensuite.
- Décrire la disposition **explicitement** : orientation (« sea to the north »), position relative de chaque élément, distances approximatives. Se limiter aux éléments utiles au jeu.
- **Carte pour les joueurs** ≠ **carte du MJ** : celle des joueurs ne montre rien de ce qu’ils ne doivent pas encore savoir.
- Style carte (région, île) : « hand-drawn illustrated map, top-down view, ink and watercolor », avec la palette du scénario.
- Plan de bâtiment (pièces, étages) : style par défaut **noir et blanc, feutre et crayon**, sans annotation (formule validée : « Top-down floor plan of […], hand-drawn with a black felt-tip pen and pencil on white paper, like a game master's handout. Black and white only. Thick walls drawn as solid black lines, light pencil hatching for shadows, simple furniture seen from above. No text, no labels, no letters, no numbers, no dimensions, no compass rose. »). Le contour, les ouvertures et les annexes suivent l’illustration extérieure validée. Un étage par image, en décrivant chaque pièce et sa position. Générer le rez-de-chaussée d’abord, puis chaque étage avec le plan précédent joint (« exactly the same outline as the reference plan ») ; préciser que l’escalier arrive **au-dessus de sa position à l’étage inférieur**. Si le résultat reste inexploitable, le MJ peut se rabattre sur Dungeondraft (plans) ou Wonderdraft (cartes régionales), plus longs à utiliser : tu fournis alors la description pièce par pièce.

## 6. Livraison

- Le prompt dans un bloc de code, prêt à coller.
- En dessous, en quelques puces : les choix notables, ce que tu as inventé, la variante à essayer si le résultat déçoit.
- Une image à la fois, sauf demande contraire.

## 7. Analyse de l’image produite

Le MJ donne le chemin du fichier (dans `assets/`) : tu la lis, puis tu la compares :

- au **prompt** : éléments manquants, en trop, mal placés ;
- au **scénario** : fidélité au texte, rien qui révèle un secret ;
- aux **images déjà validées** : géographie, architecture, style.

Tu confirmes ou nuances les défauts relevés par le MJ, tu signales ceux qu’il n’a pas vus (brièvement s’ils sont mineurs), puis tu proposes une retouche ciblée (§ 2) ou, si les défauts sont nombreux, une régénération.

Pour zoomer ou recadrer une image : ImageMagick (`convert`), ou `/usr/bin/python3` si Pillow est nécessaire (le `python3` par défaut peut être celui d’un environnement virtuel sans Pillow).

**Double validation** : quand le MJ dit que l’image lui convient, faire **de soi-même** cette analyse, sans attendre qu’il la demande, et donner un avis franc (validée, ou défaut à corriger avant). Si rien ne s’y oppose, inscrire aussitôt le prompt dans `prompts-images.md` (§ 8), avec les détails devenus canon, et le dire au MJ. Si un défaut contredit le scénario ou révèle un secret, le signaler et attendre sa décision avant d’inscrire quoi que ce soit.

**Ce que le générateur ajoute de lui-même devient canon** une fois l’image validée (ex. : un appentis apparu sur une façade) : le noter dans `prompts-images.md` et en tenir compte dans les images et plans suivants.

## 8. Fichiers et tenue de `assets/prompts-images.md`

Images, plans et fichier de prompts : **tout va dans le dossier `assets/` du scénario** (le créer s’il n’existe pas), avec au besoin des sous-dossiers. Exception : si `0-contexte.md` désigne d’autres dossiers pour les images ou les cartes, les suivre ; `prompts-images.md` reste dans `assets/`.

Nommage et rangement par défaut, à suggérer au MJ :

- lieux et plans : `NN-lieu[-vN].jpeg` (ex. : `02-port-v3.jpeg`, `05-maison-pryce-rdc.jpeg`) ;
- portraits de PNJ : `pnj-prenom-nom.jpeg` ;
- portraits de PJ : `pj/PJ-Joueur.jpeg` (prénom du joueur).

Ce ne sont que des valeurs par défaut : le format peut être autre (`.webp`, `.png`…), et **l’usage déjà en place dans le dossier prime**. Si un fichier du MJ s’écarte à la fois de cet usage et de ces défauts, ou si le rangement n’est pas évident, lui demander confirmation plutôt que de renommer, déplacer ou imposer.

Toujours reprendre dans `prompts-images.md` le nom réel du fichier validé. N’y inscrire un prompt **que lorsque le MJ a validé l’image** obtenue, jamais avant, avec : références jointes, retouches appliquées (texte exact), détails inventés, ajouts du générateur devenus canon.

```markdown
# Prompts d’illustration : <titre du scénario>

## Palette et ambiance

- **Style** : socle par défaut (§ 4), ou écart au socle
- **Palette** : …
- **Ambiance** : …
- **Clichés à exclure** : …

## Style
<!-- bloc de style complet du scénario, palette comprise -->

## Ambiance
### <Lieu> (<scène du scénario>)
<!-- prompt complet ; remarques : référence utilisée, retouches -->

## PNJ
### <Nom>

## PJ
### <Nom>

## Cartes
### <Carte> (joueurs / MJ)

## Hors palette
### <Image> (palette et ambiance propres ; ne pas utiliser comme référence de style)
```

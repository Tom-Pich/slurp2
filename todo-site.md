# Todo

Suivi commun (moi et l’IA). Règles de gestion : voir `AGENTS.md`, « Suivi des tâches ».

## Code

### Décidé

- **Prioritaire** : Personnage changé de groupe vers un autre MJ : le nouveau MJ n’a pas accès aux notes secrètes des objets.
- Jets de dés côté serveur (modalités en réflexion).
- L’IA doit pouvoir exécuter les fonctions PHP des règles. Vérifié en local : `burstHits()`, `getWoundEffects()`.
- Résolution des blessures entièrement en PHP (jets, calcul, cumul aux membres, écriture), pour les personnages en base comme pour les PNJ.
- Affichage d’un personnage mort ?
- Affichage de la confirmation d’import → pourquoi "li" ? Rendre plus visible

### Réflexion

**Table de jeu et chat**

- RD des protagonistes, par zone, avec localisation aléatoire. Proposition : en base pour les personnages, `localStorage` pour les autres ; cases numériques étiquetées (côté habile / faible), pas de champ texte. La localisation aléatoire ne donne pas encore le côté. → Problème des créatures non humanoïdes
- Plusieurs groupes en parallèle, d’abord entre amis : canaux de chat séparés (pas urgent).

**Personnages**

- Fusionner fiche et gestionnaire en une seule interface, plus intuitive et fluide.
- `processCharacter` : regrouper les requêtes des pouvoirs (1 à 2 par pouvoir), utile seulement aux personnages qui en ont beaucoup.
- Envoyer le JSON du questionnaire par mail pour éviter les écrasements ?

**Jets et IA**

- Bascule des jets côté serveur. Proposition : tout nouveau calcul en PHP, les widgets existants (`roll()` de `scripts/dice-utilities.js`) migrent au fur et à mesure. Pour une vraie garantie, le serveur doit publier lui-même le résultat dans le chat.
- Accès de l’IA au site en production (dont message dans le chat au nom du MJ). Proposition : API dédiée, jeton révocable gardé par un script local, actions limitées aux groupes du MJ, appels tracés, messages validés par le MJ. Préalable : le serveur de chat vérifie l’expéditeur. Ordre : règles en local, lecture des personnages, chat, état des PJ.

**Site**

- Création de compte utilisateur depuis le site (aujourd’hui à la main en base).
- Ouverture au public : à prévoir sans la préparer davantage. La question des droits d’auteur (univers adaptés) se posera à ce moment-là.

**Divers**

- Disparition de l’espace après la virgule (« après 1,80m ») → `cleanPunctation` dans `Lib`.

**Scénarios** (rendu et arborescence, tous les `scenarii/`)

- Classe dédiée pour les encadrés de détails (« Si les PJ demandent le passeport d’Helen… »).
- Disposition en trois colonnes : sommaire cliquable (avec, à confirmer, quelques mots-clés par section, pour retrouver vite une info en séance), scénario, photos et encadrés (comme les pages Wiki ou `spc/`).
- Affichage sur téléphone.
- Synthèse par scénario pour un MJ qui ne le connaît pas : grandes lignes (sans spoiler), points d’attention.

## Règles

### Décidé

- **Prioritaire** : clarifier les autres désavantages vertueux (Charitable, Code de conduite, Dévotion, Pacifisme, Respect de la vérité, Sens de l’honneur, Sens du devoir, Vœu), comme _Honnêteté_ : repères par niveau (-1 à -15), option pour les effets qui ne vont pas de soi, aucun empiètement entre désavantages.

### Réflexion

- Table de localisation pour une créature non humanoïde (quadrupède ou instectoïde/arachnoïde, + autre ?)
- Limiter les jets demandés aux humains : de 5 par attaque à 2 ou 3 (initiative, attaque, défense), le reste découlant de la ΔMR, des options, de l’arme et des protections.
- Dégâts selon la ΔMR. Idée : nombre de dés × (ΔMR + 1) + modificateur (attaque 14 contre défense 11, code 2d : 12,2 points en moyenne contre 7). Proposition : nombre de dés × (1 + ΔMR ÷ 2), environ 7,1.
- Grandes tables de résultats aléatoires, façon _Rolemaster_.
- Jouer sans le site : est-ce possible et souhaitable ? Proposition : pas de second système, un mode dégradé d’une page (3d6, marge de réussite, jugement du MJ). Autre piste : équipement minimum (ordinateur du MJ, téléphones des joueurs).
- Assommer avec une matraque : règle spécifique
- Cumul Acouphènes et Insomnies
- Désavantage Migraines.
- Inconfort des PJ → moral ? points de personnage ?
- Dégradation des armures.
- Avantage _Conditionnement mental_ : +2 ou +4 aux jets de Volonté contre la douleur, l’interrogatoire, la panique ?

## Wikis

### Décidé

### Réflexion

**Paorn**

- Construction du canal de Harckveld.
- Mages : fréquence, activités, catégories à activité « triviale » (nourrisseur, terrassier, communicant).

**Moyen Âge**

- Habits médiévaux.
- De la fibre brute au tissu.
- Impôts et taxes.
- L’éclairage : briquet et lampe à huile.
- Les « vitres » aux fenêtres.
- De la peau fraîche au cuir.
- [Gambison](https://fr.wikipedia.org/wiki/Jaque_(armure)).

# Todo

Suivi commun (moi et l’IA). Règles de gestion : voir `AGENTS.md`, « Suivi des tâches ».

## Code

### Décidé

- Améliorer l’ensemble fiche de personnage + gestionnaire.
- Jets de dés côté serveur (modalités en réflexion).
- Tests statistiques des règles : répartition des résultats sur un grand nombre de tirages, sans chercher à reproduire exactement la V3.
- L’IA doit pouvoir exécuter les fonctions PHP des règles. Vérifié en local : `burstHits()`, `getWoundEffects()`.
- Plusieurs groupes en parallèle, d’abord entre amis : canaux de chat séparés (pas urgent).

### Réflexion

**Table de jeu**

- Résolution des blessures entièrement en PHP (jets, calcul, cumul aux membres, écriture), pour les personnages en base comme pour les PNJ.
- RD des protagonistes, par zone, avec localisation aléatoire. Proposition : en base pour les personnages, `localStorage` pour les autres ; cases numériques étiquetées (côté habile / faible), pas de champ texte. La localisation aléatoire ne donne pas encore le côté.
- Gérer plus de règles, plus simplement et plus vite.

**Personnages**

- Fusionner fiche et gestionnaire en une seule interface, plus intuitive et fluide.

**Jets et IA**

- Bascule des jets côté serveur. Proposition : tout nouveau calcul en PHP, les widgets existants (`roll()` de `scripts/dice-utilities.js`) migrent au fur et à mesure. Pour une vraie garantie, le serveur doit publier lui-même le résultat dans le chat.
- Accès de l’IA au site en production (dont message dans le chat au nom du MJ). Proposition : API dédiée, jeton révocable gardé par un script local, actions limitées aux groupes du MJ, appels tracés, messages validés par le MJ. Préalable : le serveur de chat vérifie l’expéditeur. Ordre : règles en local, lecture des personnages, chat, état des PJ.
- Résolution assistée : le MJ décrit la scène (éventuellement au micro), l’IA affiche ses hypothèses, le MJ corrige, on lance les dés, le code résout, l’IA restitue. Cas imprévus : le MJ tranche, noté comme jurisprudence.

**Site**

- Création de compte utilisateur depuis le site (aujourd’hui à la main en base).
- Simplifier et homogénéiser le code (charge serveur, vitesse d’affichage, maintenance).
- Ouverture au public : à prévoir sans la préparer davantage. La question des droits d’auteur (univers adaptés) se posera à ce moment-là.

**Divers**

- Personnage changé de groupe vers un autre MJ : le nouveau MJ n’a pas accès aux notes secrètes des objets.
- Disparition de l’espace après la virgule (« après 1,80m ») → `cleanPunctation` dans `Lib`.

**Scénarios** (rendu et arborescence, tous les `scenarii/`)

- Classe dédiée pour les encadrés de détails (« Si les PJ demandent le passeport d’Helen… »).
- Disposition en trois colonnes : sommaire cliquable (avec, à confirmer, une ligne par section), scénario, photos et encadrés (comme les pages Wiki ou `spc/`).
- Affichage sur téléphone.
- Synthèse par scénario pour un MJ qui ne le connaît pas : grandes lignes (sans spoiler), points d’attention.

## Règles

### Décidé

### Réflexion

- Table de localisation pour une créature non humanoïde (quadrupède ou instectoïde/archnoïde, + autre ?)
- Limiter les jets demandés aux humains : de 5 par attaque à 2 ou 3 (initiative, attaque, défense), le reste découlant de la ΔMR, des options, de l’arme et des protections.
- Dégâts selon la ΔMR. Idée : nombre de dés × (ΔMR + 1) + modificateur (attaque 14 contre défense 11, code 2d : 12,2 points en moyenne contre 7). Proposition : nombre de dés × (1 + ΔMR ÷ 2), environ 7,1.
- Grandes tables de résultats aléatoires, façon _Rolemaster_.
- Jouer sans le site : est-ce possible et souhaitable ? Proposition : pas de second système, un mode dégradé d’une page (3d6, marge de réussite, jugement du MJ). Autre piste : équipement minimum (ordinateur du MJ, téléphones des joueurs).
- Assommer avec une matraque : règle spécifique ?
- Cumul Acouphènes et Insomnies ?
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

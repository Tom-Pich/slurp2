---
name: creation-pj
description: Aide à la création d’un personnage-joueur (PJ) pour SLURP, prétiré d’un scénario (scenarii/) ou personnage de campagne créé de zéro — recueil du contexte, questionnaire à envoyer au joueur, puis fiche chiffrée (caractéristiques, avantages, désavantages, travers, compétences, sorts éventuels, possessions). Travail étalé sur plusieurs sessions, suivi dans un fichier par PJ. À utiliser quand le MJ veut créer, compléter ou reprendre un PJ, ou qu’il apporte les réponses d’un joueur au questionnaire.
---

# Création d’un PJ

Objectif : une fiche précise et cohérente, où **rien ne manque** de ce que le métier, le milieu et l’histoire du personnage impliquent.

Quatre étapes, avec un arrêt après chacune : **contexte**, **questionnaire**, **caractéristiques et traits**, **compétences et possessions**. Le MJ valide ; je ne passe pas à l’étape suivante sans son accord.

## 1. Le fichier du PJ

Un fichier par PJ, `scenarii/<scénario>/pj/<prenom-nom>.md` (hors scénario ou campagne : demander où le ranger). Les réponses du joueur arrivent souvent plusieurs jours plus tard, dans une autre session : **le fichier doit suffire pour reprendre**. Le mettre à jour à chaque étape, décisions du MJ comprises.

```markdown
# Prénom Nom

Budget : 120 pts. État : <étape en cours, ce qu’on attend, date>.

## Contexte et décisions (MJ)
## Questionnaire (à envoyer au joueur)
## À quoi sert chaque question (MJ)
## Réponses du joueur
## Fonction
## Description physique
## Background
## Caractéristiques
## Avantages, désavantages et travers
## Compétences
## Sorts et pouvoirs
## Possessions
## Total
```

« Contexte et décisions » : scénario (chemin), époque et lieu, éléments imposés, ce que le joueur ne doit pas savoir, spécialités des autres PJ, choix du MJ en cours de route. « Sorts et pouvoirs » seulement s’il y en a.

**Au démarrage** : si le fichier du PJ existe, le lire et reprendre à l’étape indiquée par « État », sans redemander ce qui s’y trouve.

## 2. Contexte

Il me faut les éléments ci-dessous. Demander **en un seul message** ce qui manque, et seulement cela :

- le **scénario ou la campagne**, s’il existe : lire son `0-contexte.md` et les ressources qu’il liste ; sinon, l’univers, l’époque et le ton ;
- ce qui est **déjà décidé** pour le personnage (souvent un simple paragraphe) ;
- les **autres PJ**, prévus ou existants ;
- le **budget** : 120 pts sauf indication contraire (ne pas poser la question, le rappeler).

Créer ensuite le fichier du PJ. Si un descriptif destiné au joueur contient un spoiler, le signaler et proposer une version propre.

## 3. Questionnaire

Un texte brut, à coller dans un mail, écrit pour un **grand débutant** qui ne connaît ni les règles ni l’époque. Il contient une courte introduction, le descriptif du personnage, le mode d’emploi et les questions.

- **Aucun spoiler**, ni par le descriptif, ni par une question ou une piste de réponse qui orienterait vers l’intrigue.
- **Réponses à choix** : 3 à 5 pistes par question, désignées par une lettre. Le joueur peut les combiner, les préciser ou inventer. Il doit pouvoir répondre uniquement par des lettres.
- **Étoile (\*)** sur les pistes les plus probables pour ce personnage et cette époque. Pas de piste invraisemblable (un officier noble né chez des pêcheurs).
- **Ne rien imposer** : quand une question suppose un trait marquant (atout, défaut, peur, secret), prévoir « rien de particulier ».
- **Pas de piste que le scénario rendrait permanente ou injouable** (la peur du noir en pleine nuit polaire).
- **Chaque question sert à un choix technique**, noté dans « À quoi sert chaque question ».

Une dizaine de questions, en deux groupes :

- **Indispensables** : origine et milieu ; parcours et expérience ; façon d’exercer son métier ; loyautés (pour qui ou pour quoi prendrait-il de vrais risques ?) ; morale ; atouts et défauts marquants (deux de chaque au maximum, ou aucun).
- **Facultatives**, que je complète si le joueur n’y répond pas : ambition ; croyances et peurs ; attaches et secrets ; loisirs et manies ; objet fétiche.

Adapter ces thèmes au personnage et au contexte du scénario (s’il existe), et laisser de côté ce que le contexte a déjà tranché. Finir par une question ouverte : ce que le joueur veut absolument voir, ou ne veut surtout pas jouer.

**La morale** se cerne par de petites situations adaptées au cadre, une lettre chacune, **sans étoile** (dire au joueur que tout est possible) :

| Situation | Désavantage visé |
|---|---|
| Un ami enfreint la loi | _Honnêteté_ |
| Un mensonge cacherait sa faute | _Respect de la vérité_ |
| Jusqu’où va-t-il dans la violence ? | _Pacifisme_ (quelle variante) |
| Un inconnu demande de l’aide | _Charitable_ |
| On l’insulte en public | _Sens de l’honneur_, _Code de conduite_ |

Seule la réponse la plus marquée donne le désavantage ; les réponses modérées donnent au plus un travers.

**Arrêt** : le MJ corrige et envoie le questionnaire, puis on attend les réponses. S’il préfère s’en passer, je réponds à la place du joueur, au plus plausible, et je le dis.

## 4. Caractéristiques et traits

Lire `ressources-ia/01-base-systeme.md`, `02-creation-personnage.md`, puis **en entier** `liste-avdesav.md` (exception à la consigne générale). Recopier d’abord les réponses dans le fichier.

**Deux passes**, pour ne rien oublier :

1. **du personnage vers les règles** : métier, grade, formation, milieu, époque, parcours, réponses, descriptif ;
2. **des règles vers le personnage** : parcourir toutes les catégories de la liste et se demander, pour chacune, si le personnage est concerné.

Règles de choix :

- **Noms exacts des listes**, avec variante, niveau, objet et coût, puis la justification : `- Sens du devoir : loyauté envers son capitaine (-10) – 4a`.
- **Un désavantage peut être pris plusieurs fois**, avec des objets différents (_Sens du devoir_ envers ses collègues, et envers son métier). En revanche, une même contrainte n’est comptée qu’une fois. _Devoir_ (obligation imposée) et _Sens du devoir_ (conviction) sont deux choses distinctes.
- **-40 pts de désavantages est un repère, pas un plafond.** Au-delà, vérifier que le personnage reste jouable et cohérent, et le signaler.
- **Cinq travers** au maximum : concrets, jouables à table, tirés des réponses. Pas de travers sans effet en jeu.
- **Caractéristiques** en dernier, avec les points disponibles, en réservant de quoi payer les compétences (de l’ordre de 40 à 60 pts pour un professionnel à 120 pts). Elles doivent correspondre au descriptif.
- Rédiger « Fonction » (une ligne) et « Description physique » (un seul paragraphe, uniquement ce que les autres peuvent voir).
- Rédiger « Background » : un ou deux paragraphes sur le **passé** et la **situation** du personnage (origines, famille, formation, parcours, attaches), **pas son caractère**. Il reprend les réponses du joueur et le descriptif, justifie les traits et les compétences, et ne contient aucun spoiler. Signaler au MJ ce que j’y ai inventé pour faire le lien.

Dans le message : le tableau des traits, les points restants, ce qui a été écarté et pourquoi, les choix à trancher. Signaler les traits qui pèseront sur le scénario (un _Pacifisme_ face à une issue violente, par exemple) : c’est au MJ de dire s’il veut ce dilemme.

**Arrêt.**

## 5. Compétences et possessions

### Compétences

Lire **en entier** `liste-competences.md`. Faire les mêmes deux passes, puis classer en **indispensables** (métier), **probables** (milieu, parcours) et **personnelles** (goûts, réponses).

- **Niveaux, coûts et scores** : `02-creation-personnage.md`, « Base et difficulté » et « Niveaux et scores ». Le niveau dépend de l’âge et du parcours. Ajouter au score les bonus des avantages.
- **Compétences de background** (astérisque, moitié prix) : exigées par l’historique, mais très probablement inutiles dans le scénario.
- **Lacunes** : noter les ignorances voulues par le concept, et les compétences sans score par défaut que le personnage n’a pas. Préférer le réalisme à la complaisance (un marin du XVIIIe siècle ne sait souvent pas nager).
- **Spécialité de chaque PJ** : ne pas donner à l’un ce que le scénario ou le groupe réserve à un autre (une langue, un savoir). Le signaler si c’était plausible.

### Sorts et pouvoirs

Seulement si le personnage en a : lire `05-regles-magie.md`, puis chercher dans `liste-magie.md` sans la lire en entier.

### Possessions

Listes, poids et armes : `src/Rules/EquipmentListController.php`, `WeaponsController.php` et `ArmorsController.php`. **Estimer** ce qui n’y figure pas (poids, caractéristiques d’une arme) par comparaison avec l’existant, en écrivant « estimé ».

- Séparer ce qu’il **porte sur lui**, dans la situation où commence le scénario (poids total et encombrement : nul jusqu’à _For_ × 1 kg), ce qu’il possède **ailleurs**, et ce à quoi sa **fonction** lui donne accès.
- **Lister tout ce qu’il porte sur lui**, une entrée par objet, avec son poids : chaque vêtement, de la tête aux pieds et couche par couche (l’uniforme et la capote par-dessus sont deux entrées), armes et fourreaux, contenu des poches. Décrire la nature de l’objet, pas sa catégorie (« capote de laine doublée de fourrure », et non « vêtements d’hiver »).
- Accorder l’ensemble avec la _Richesse_, l’époque, le métier, les travers et l’objet fétiche.

**Vérifier tous les coûts et le total par un script**, pas de tête. Laisser 2 ou 3 pts non investis, indiqués dans « Total » : ils serviront à combler un oubli au début du scénario.

**Arrêt** : après les corrections, passer « État » à « fiche terminée ».

## Règles constantes

- **Signaler les manques** : si un avantage, un désavantage ou une compétence fait manifestement défaut dans les listes, le dire au lieu de l’inventer ou de forcer un équivalent. Proposer une définition si le MJ le demande, générique (SLURP couvre toutes les époques), avec une difficulté ou un coût justifié par comparaison avec des compétences ou des Avantages / Désavantages voisins.
- **Dire ce qui est une estimation** : niveau de _Statut_ ou de _Grade_, plausibilité historique non vérifiée, chiffre absent des règles.
- **Équité entre PJ d’un même scénario** : même budget, et mêmes conventions (_Statut_, _Alphabétisation_…) ; consulter les autres fiches de `pj/`.
- **Une correction du MJ se répercute partout** : coûts, scores qui en dépendent, total, fichier.

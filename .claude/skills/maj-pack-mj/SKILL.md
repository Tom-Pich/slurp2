---
name: maj-pack-mj
description: Mise à jour du pack MJ (ressources-ia/pack-mj/), version publique et indépendante de SLURP de mes skills de scénario, destinée à des MJ non développeurs qui utilisent une IA gratuite en ligne — repérage de ce qui a changé dans les skills sources, recueil des retours d’utilisateurs et de mes idées, report dans le pack après accord, puis création du zip. À utiliser quand je demande de mettre à jour, corriger, compléter ou zipper le pack MJ.
---

# Mise à jour du pack MJ

Objectif : faire profiter le pack des progrès de mes skills et des retours d’utilisateurs, **sans le recopier ni l’alourdir**. « Je » me désigne, « tu » te désigne.

| Source | Fichier du pack |
|---|---|
| `scenarii/AGENTS.md` | `00-demarrage.md` |
| skill `brainstorming` | `1-brainstorming.md` |
| skill `developpement` | `2-developpement.md` |
| skill `yolo` | `3-yolo.md` |
| skill `en-seance` | `4-en-seance.md` |
| skill `entre-seances` | `5-entre-seances.md` |
| `ressources-ia/guide-ecriture-scenario.md` | condensé dans `1-` et `2-` ; « Les 36 types d’intrigues » repris tel quel dans `36-types-intrigues.md` |

`LISEZMOI.md` (pour l’humain) et la section « Pack MJ » de `content/pages/s06-documentation-ia.php` décrivent l’ensemble. Le sens est unique : le pack ne modifie jamais les skills. Si un retour révèle un défaut qui existe aussi dans un skill, le signaler.

## 1. Repérer ce qui a changé

1. Lire `suivi.md` (dossier de ce skill) : date de la dernière mise à jour, écarts volontaires, retours en attente.
2. Comparer les sources à leur état lors de cette mise à jour, conservé dans `reference.tar.gz` (modifications non commitées comprises). Depuis la racine du dépôt :

   ```bash
   ref=$(mktemp -d) && tar xzf .claude/skills/maj-pack-mj/reference.tar.gz -C "$ref"
   tar tzf .claude/skills/maj-pack-mj/reference.tar.gz | while read -r f; do diff -u "$ref/$f" "$f"; done
   ```

3. Lire **en entier** le pack et les sources modifiées. Vérifier aussi si un nouveau skill de scénario mériterait sa place dans le pack (ceux déjà écartés sont listés dans `suivi.md`).

## 2. Me questionner

Dans un seul message :

- ce qui a changé dans les sources, en liste numérotée : à reporter (dans quel fichier, sous quelle forme) ou à laisser de côté (pourquoi) ;
- deux questions : ai-je eu des **retours d’utilisateurs** ? ai-je pensé à un **ajout ou une modification** depuis la dernière fois ?

Pour un retour, chercher la cause avant de corriger : quelle IA, quel mode, quelle consigne mal suivie ou absente ? Un problème propre à une seule IA ne justifie pas toujours d’alourdir le pack.

**Arrêt** : attendre ma réponse.

## 3. Mettre à jour

Appliquer ce que j’ai validé, par changements ciblés. Contraintes du pack :

- **Autonome** : aucune référence à SLURP, à ce dépôt, à ses fichiers ou aux skills. Seuls liens vers mon site : ceux du `LISEZMOI.md`.
- **Tout système de jeu**, sans jets ni chiffres.
- **IA gratuite en ligne** : pas d’accès aux fichiers de l’utilisateur ni de mémoire entre conversations (d’où le carnet), quota limité, modèle parfois moins rigoureux. Consignes courtes, explicites et sans ambiguïté.
- **Deux fichiers du pack par conversation** : `00-demarrage.md` et celui du mode doivent suffire. Ne jamais supposer qu’un autre fichier de mode est joint.
- **Taille** : adapter et condenser, pas recopier. Si un fichier de mode dépasse environ 12 Ko, chercher quoi retirer.
- **Conventions** : dans les fichiers pour l’IA, « tu » est l’IA et « le MJ » l’utilisateur ; dans `LISEZMOI.md`, « tu » est l’utilisateur. Pas d’espaces insécables. John Ross reste crédité pour les 36 types d’intrigues.

Puis vérifier :

- les noms de fichiers et les renvois (§) d’un fichier à l’autre ;
- si un mode est ajouté, retiré ou renommé : le menu de `00-demarrage.md`, le tableau de `LISEZMOI.md` et la page du site ;
- « Version du pack » : la date du jour dans tous les fichiers qui portent cette ligne, même inchangés.

Me présenter les changements fichier par fichier, en bref, avec ce qu’il serait utile de tester sur une IA gratuite.

**Arrêt** : attendre ma validation.

## 4. Clôture, une fois tout validé

Relire les fichiers du pack que j’ai pu retoucher entre-temps, puis, depuis la racine du dépôt :

1. Créer le zip (il remplace le précédent, sans me redemander) :

   ```bash
   (cd ressources-ia && rm -f pack-mj.zip && zip -r pack-mj.zip pack-mj && unzip -t pack-mj.zip)
   ```

2. Mettre à jour `suivi.md` : date, retours traités ou en attente, nouveaux écarts volontaires.
3. Renouveler la référence, **seulement maintenant** et seulement si tous les changements des sources ont été examinés :

   ```bash
   tar czf .claude/skills/maj-pack-mj/reference.tar.gz scenarii/AGENTS.md .claude/skills/{brainstorming,developpement,yolo,en-seance,entre-seances}/SKILL.md ressources-ia/guide-ecriture-scenario.md
   ```

   Si le pack a une nouvelle source, l’ajouter à cette commande et au tableau.
4. Me rappeler de déployer le zip, le dossier `pack-mj/` et la page si elle a changé.

Si je demande seulement de zipper, faire le point 1 et me signaler si des sources ont changé depuis la référence.

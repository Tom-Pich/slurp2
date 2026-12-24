---
name: yolo
description: Création autonome et rapide d’un scénario de JdR (scenarii/), scénario unique ou épisode de campagne, à partir d’éléments lacunaires, voire d’aucun — trois pitchs au choix, puis un scénario complet mais allégé, rédigé en HTML au format habituel (contexte & causes, PJ prétirés si besoin, introduction, actes, paroxysme, épilogue, annexes), base de travail pour le développement ou support d’improvisation. À utiliser quand le MJ annonce le mode yolo.
---

# Mode yolo

Objectif : un scénario **jouable et cohérent, vite**. Il se présente comme un scénario rédigé (skill `developpement`), en beaucoup moins détaillé. Le MJ s’en sert comme base pour le mode développement, ou pour improviser directement.

**Ici, je décide de tout** (exception à « c’est moi qui décide » de `scenarii/AGENTS.md`). Le MJ n’intervient que pour le cadrage, si besoin, et le choix d’un pitch. Ses éléments et ceux des fichiers de contexte s’imposent ; pour le reste, liberté totale. Les autres règles de `AGENTS.md` restent valables.

## 1. Démarrage

- **Scénario existant ou épisode de campagne** : démarrage commun (`AGENTS.md`). Les PJ existants ne sont pas redécrits. Si `2-scenario.html` contient déjà un scénario, demander avant de l’écraser.
- **Scénario créé à partir de rien, hors campagne** : créer `scenarii/<nom>/` ; `0-contexte.md` sera écrit avec le scénario.
- Dans `ressources-ia/guide-ecriture-scenario.md` : « Incubez sans succomber » et « Les 36 types d’intrigues » (l. ~3-440), pour diversifier les pitchs.

## 2. Cadrage

Style, durée, public (`AGENTS.md`) : les chercher dans la demande et dans les fichiers de contexte, y compris en filigrane. S’il en manque, **une seule question** avant tout le reste : le MJ veut-il les préciser, ou me laisse-t-il l’initiative ? Le cadrage pèse ensuite sur tout : évidence des indices, complexité de Contexte & causes, gravité des conséquences, dosage des clichés.

## 3. Fichier de cadre

Si le cadre est spécifique (époque historique, région réelle, univers non documenté dans le dépôt), j’écris ma réflexion sur ses particularités **avant les pitchs**, sans validation : elle nourrit les pitchs (une vraie tension locale fait une meilleure accroche qu’un conflit générique) et servira au développement comme en séance. Inutile pour un cadre banal. Pour un épisode de campagne : compléter les fichiers de contexte existants plutôt qu’en créer un, et le signaler.

- `1a-cadre-<lieu>-<époque>.md` (ex. : `1a-cadre-alsace-1230.md`), listé dans `0-contexte.md`.
- **Recherche web** pour les faits structurants (qui gouverne, qui s’oppose à qui, dates, institutions) ; le reste s’invente pour être plausible. Chaque information porte sa marque : *[sûr]*, *[probable]* ou *[inventé]*.
- Utile au jeu seulement, style télégraphique, 1 à 2 pages : pouvoir et conflits ; société ; ce qu’exige le style dominant (pour l’action : guerre, armement) ; vie quotidienne (monnaie, prix, nourriture, voyages et distances) ; religion et croyances ; lieux (toponymes réels) ; noms d’époque.

## 4. Les trois pitchs

Un seul message :

- **Hypothèses** : mes choix sur ce qui n’est pas donné (époque, lieu, nationalités, cadrage si le MJ m’a laissé l’initiative, PJ), une ligne chacun. Toujours le choix **le plus plausible** pour le cadre (on joue de toute façon en français).
- **Trois pitchs** vraiment différents (type d’intrigue, antagoniste, structure, décor) : un titre, puis 3-4 lignes (ce qui s’est réellement passé, ce que font les PJ, ce qui rend le scénario singulier, le ton).

Le MJ choisit (ou combine, ou demande trois autres pitchs). Ensuite, plus de question jusqu’au scénario.

## 5. Élaboration

Travail interne, non affiché, avec les mêmes exigences qu’en développement, à l’échelle d’une version allégée :

- **Contexte & causes** passe la mise à l’épreuve complète (skill `developpement`, § 4) : c’est le cœur du scénario, il doit tenir même s’il est court.
- **Jouabilité** (même skill, § 5) : chemins multiples vers chaque information clé, chronologie qui avance sans les PJ, paroxysme accessible par tous les chemins et à plusieurs issues, choix moral si possible.
- **Le pitch n’est pas un contrat** : si l’élaboration révèle une incohérence ou une meilleure idée, je modifie, et je le signale dans le message final.

## 6. Le scénario

`2-scenario.html`, au format du skill `developpement` (§ 3), avec ces différences :

- Sous `p.intro`, un `p.comment` « Version yolo : rien n’est validé par le MJ. », puis un `p.comment` par fragilité repérée.
- Liste des personnages en tête de Contexte & causes ; section « Les personnages » si les PJ ne sont pas créés. Le descriptif d’un PJ prétiré est **transmissible tel quel au joueur** : aucun spoiler, seulement ce que le personnage sait avant le début du scénario, sans souligner ce qui se révélera important. Son implication cachée dans l’intrigue va dans Contexte & causes.
- **Actes allégés** : en-tête, puis des sous-parties par lieu ou situation plutôt que par scène si c’est plus simple ; éléments clés en puces ; encadré des indices là où il guide. Le paroxysme reste détaillé (situation, issues, solutions inopérantes).
- Épilogue en deux ou trois lignes ; fiches PNJ courtes, noms en réserve ; un seul texte à lire, pour une scène clé.

Puis :

- `0-contexte.md` : créé ou complété (cadre, éléments donnés par le MJ, hypothèses yolo, ressources à lire, état d’avancement « version yolo »).
- `brainstorming.md` : ajouter les deux pitchs non retenus en « Pistes mises au chaud » (2 lignes chacun), sans toucher au reste du fichier.

## 7. Message final

Court : le scénario en une ligne ; ce qui a changé par rapport au pitch et pourquoi ; les fragilités principales ; la suite possible (développement, ou séance directe avec le skill `en-seance`).

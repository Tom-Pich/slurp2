---
name: livret-accueil
description: Création du livret d’accueil d’un scénario de JdR (scenarii/), page HTML destinée aux joueurs avant la première séance — titre accrocheur, atmosphère de l’époque et du lieu, pitch façon bande annonce, présentation des PJ proposés ou consignes pour les créer, illustration —, sans aucun spoiler. À utiliser quand le MJ veut présenter ou proposer un scénario à des joueurs, ou demande un livret, un pitch ou une bande annonce pour eux.
---

# Livret d’accueil

Objectif : donner envie de jouer, et permettre à chaque joueur d’imaginer comment son personnage voit le monde. Page courte, lue sur téléphone, partagée par un simple lien. **Tous les joueurs lisent tout.**

Ne pas confondre avec les pitchs du skill `yolo`, qui s’adressent au MJ et dévoilent l’intrigue.

## 1. Démarrage

1. Lire le `0-contexte.md` et **tout** le scénario : il faut connaître l’intrigue pour savoir quoi taire. Si le livret vise un **nouveau groupe** pour un scénario déjà joué, ignorer les joueurs, les PJ et les résumés de séances.
2. Demander en un seul message ce qui manque : public (débutant, chevronné), ce que les joueurs peuvent savoir de la **situation de départ** (variable d’un scénario à l’autre), **PJ prétirés ou non** (et portraits, s’il y en a ; sinon, les exigences sur leur profil), sections voulues.
3. Dresser pour le MJ la liste de ce que le livret taira : intrigue, situation de départ, secrets des PJ et des PNJ, nature du surnaturel (ou son existence, si elle doit surprendre).

Si une information du MJ contredit le scénario (date, lieu, nom), le signaler avant d’écrire.

## 2. Contenu

Un titre, puis quatre parties, dans cet ordre :

- **Titre** : accrocheur, sans rien trahir. Garder celui du scénario s’il ne dévoile rien ; sinon, proposer trois titres et en recommander un.

1. **Contexte** (une ou deux sections courtes) : la région ou le milieu et ses particularités ; au besoin, l’atmosphère de l’époque ou de l’univers (ce qui est dans les esprits, ce qu’on craint, ce qu’on espère, ce qui paraît normal), à omettre pour un cadre contemporain à peu près familier aux joueurs. **Pas un point historique** : une date ou un nom n’y figure que si les personnages l’auraient en tête.
2. **Pitch** (un paragraphe) : ton de bande annonce de cinéma, phrases courtes, images fortes. Il promet une ambiance et des enjeux ; il ne dit rien de l’intrigue, ni de la situation de départ si elle est tue. S’arrêter avant que l’histoire commence.
3. **Les personnages** (deux à quatre phrases chacun) : fonction, allure, réputation, ce qui donne envie de le jouer. Des forces et des failles visibles, sans détail intime ; de quoi choisir, sans hiérarchie entre eux. **Sans prétirés**, remplacer cette section par des directives de création : qui les PJ peuvent être, ce qu’ils ont en commun, leurs obligations, ce qui reste libre. Expliquer les termes propres au cadre (grade, fonction) et ce qu’ils impliquent en jeu, ainsi que ce qui contredit les attentes des joueurs (ex. : des policiers sans arme).
4. **Informations complémentaires** (facultatif) : par exemple, quand les informations de l’introduction sont communiquées d’emblée aux joueurs (briefing, ordre de mission, lettre), les reprendre en liste factuelle, avec les portraits qu’ils reçoivent à ce moment-là. Le pitch reste une bande annonce.

Règles d’écriture :

- S’adresser à des lecteurs qui ne connaissent ni l’époque ni le JdR : pas de terme de règles, vocabulaire d’époque compris par le contexte.
- Faits historiques : ne garder que ce dont tu es sûr ; signaler le reste au MJ, dans la réponse et jamais dans le livret.
- Du concret et du sensoriel plutôt que des généralités.
- Chaque section se comprend seule : après avoir retiré ou déplacé une section, vérifier qu’aucune tournure n’y renvoie (« un autre pays », « là aussi »…).

Les **détails privés** d’un PJ (secret, lien avec un PNJ) n’y figurent pas : les lister à part pour le MJ, qui les transmettra au joueur concerné. Le questionnaire (`creation-pj`) reste cohérent avec le livret.

## 3. Contrôle anti-spoil

Relire **l’ensemble** comme un joueur attentif, avant chaque livraison :

- texte, titre, titre de l’onglet, image et sa légende, nom des fichiers, adresse de la page (nom du dossier compris), commentaires du code HTML ;
- **recoupements** : deux détails anodins, dans deux descriptions, qui révèlent quelque chose ensemble ;
- descriptions de PJ reprises du scénario : elles contiennent souvent un indice (PNJ nommé, habitude qui compte dans l’intrigue).

Signaler les cas limites au MJ : c’est lui qui tranche.

## 4. Illustrations

Avec le skill `illustrations`. Style et palette : ceux du scénario (`assets/prompts-images.md`) ; s’ils ne sont pas encore définis, c’est le moment de les fixer avec le MJ. S’il veut autre chose pour une image du livret, voir « Image hors palette » dans ce skill.

- **Image de tête** : une ambiance, un lieu. Si la situation de départ est tue, elle ne la montre pas.
- **Portraits des PJ prétirés** (facultatifs, à proposer au MJ) : un par personnage, au format carré. En général, le même portrait que sur la fiche de personnage. Des portraits propres au livret ne se justifient que si ceux de la fiche révélaient ce que le livret tait (décor, vêtements, lumière).
- **Une série homogène** : même technique, même lumière, même traitement des bords d’un portrait à l’autre.

## 5. Étapes et livraison

1. Le **texte** dans la réponse, avec les titres proposés et les cas limites. **Arrêt** : le MJ valide.
2. Le **prompt** de l’image de tête, puis ceux des portraits, s’il y en a. **Arrêt** : le MJ génère les images et les dépose dans `assets/`.
3. La **page** `scenarii/<scénario>/livret.html` :
   - suivre le **modèle** du § 6, commun à tous les livrets : sans JavaScript, avec `/scenarii/scenarii.css`, dont la classe `.livret` (sur `<main>`) porte toute la mise en forme ;
   - dans le `<style>` de la page, seulement les couleurs du livret (variables `--livret-…`), accordées au **thème du scénario** et aux images. Si la teinte du thème et le fond des portraits s’accordent mal, proposer un compromis au MJ. Y ajouter au plus une exception propre à la page, si besoin. Ce qui servirait à tous les livrets se propose au MJ pour `scenarii.css` ;
   - **image pour téléphone** : une variante de l’illustration, recadrée au carré sur le sujet principal (ImageMagick), nommée `<image>-mobile.jpeg`. L’original n’est pas modifié ;
   - texte directement visible, sans blocs à déplier ;
   - lisible sur téléphone ; image avec un texte alternatif, sans spoiler ;
   - aucun lien vers les autres fichiers du scénario.
4. Vérifier l’équilibre des balises et l’affichage en local (`http://site-jdr/scenarii/<scénario>/livret.html`, code 200, image comprise), puis donner le lien à partager : `https://jdr.pichegru.net/scenarii/<scénario>/livret.html`. Le MJ met en ligne lui-même.

Une fois le lien envoyé, ne plus renommer le dossier ni le fichier.

## 6. Modèle de page

```html
<head>
	<!-- charset, viewport, title -->
	<link rel="shortcut icon" href="/assets/img/favicon.ico" />
	<meta property="og:title" content="…" />
	<meta property="og:description" content="Une phrase d’accroche, sans spoiler" />
	<meta property="og:image" content="https://jdr.pichegru.net/scenarii/<scénario>/assets/<image>.jpeg" />
	<link rel="stylesheet" href="/scenarii/scenarii.css" />
	<style>
		.livret { --livret-fond: …; --livret-couleur: …; --livret-filet: …; }
	</style>
</head>
<body>
	<main class="livret">
		<header><div><h1>Titre</h1><p>Lieu, date</p></div></header>
		<picture>
			<source media="(max-width: 700px)" srcset="…-mobile.jpeg" width="…" height="…" />
			<img src="….jpeg" width="…" height="…" alt="…" />
		</picture>
		<section><h2>La région, le milieu…</h2><p>…</p></section> <!-- contexte -->
		<section class="pitch"><h2>…</h2><p>…</p></section>
		<section>
			<h2>Les personnages</h2>
			<div class="personnages">
				<article>
					<img src="…/pj-prenom-nom.jpeg" width="…" height="…" loading="lazy" alt="…" /> <!-- facultatif -->
					<h3>Prénom Nom</h3>
					<p class="fonction">Fonction</p>
					<p>…</p>
				</article>
			</div>
		</section>
		<section><h2>…</h2><ul><li>…</li></ul></section> <!-- informations complémentaires, facultatif -->
	</main>
</body>
```

`--livret-couleur` sert de fond à la couverture et au pitch, sous un texte blanc : la choisir foncée.

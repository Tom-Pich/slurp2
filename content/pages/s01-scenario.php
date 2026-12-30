<style>
	body {
		counter-reset: plot-counter;
	}

	details.plot-type {
		counter-increment: plot-counter;
	}

	details.plot-type>summary {
		h5 { font-weight: 400; }
		h5::before {content: counter(plot-counter) ". ";}
	}
</style>

<p class="intro">Ceci est une version mise à jour (31-10-2026) de <a href="https://ptgptb.fr/ecrire-un-scenario" target="_blank">mon article</a> sur ptgptb.fr.</p>

<!-- Incubez sans succomber -->
<article>
	<h2>Incubez sans succomber</h2>

	<p>Avant de noter quoi que ce soit pour votre scénario, commencez par les étapes ci-dessous…</p>

	<!-- Style, durée et difficulté -->
	<details>
		<summary>
			<h3>Style, durée et public</h3>
		</summary>

		<h4>Style du scénario</h4>

		<ul class="pl-1">
			<li><b>Action :</b> combats et poursuites.</li>
			<li><b>Aventure :</b> explorations et organisation de ces explorations.</li>
			<li><b>Mystère :</b> enquête, découvertes. Aspect organisationnel également important.</li>
			<li><b>Théâtre :</b> dialogues et gestion de personnes et de biens.</li>
		</ul>

		<h4>Durée</h4>
		<p>One-shot d’une ou deux séances ? Début d’une campagne potentielle ? Long métrage de plusieurs séances ou élément d’une campagne sans fin ?</p>

		<h4>Public</h4>
		<p>Pour joueurs débutants ? Pour des personnages chevronnés ?</p>

	</details>

	<!-- Les 36 types d’intrigue -->
	<details>
		<summary>
			<h3>Les 36 types d’intrigues</h3>
		</summary>
		<p>Source : <a href="http://fudge.ouvaton.org/GrandeListe.html" target="_blank">36 types d’intrigues, par John Ross</a></p>

		<?php
		$categories_intrigue = [
			"Récupérer un Machin",
			"Enquête &amp; mystère",
			"Intrigues liées à un endroit",
			"Intrigues centrées sur le Méchant",
			"Tactique",
			"Porter secours",
			"Divers",
		];

		$intrigues = [
			// Entrer, prendre, sortir
			[
				"id" => 1,
				"titre" => "Entrer, prendre, sortir",
				"catégorie" => 0,
				"description" => "Objectifs de la mission : entrer dans l’endroit dangereux et récupérer l’objet ou la personne à chercher. Neutraliser ou contourner les défenses du lieu pour y arriver.",
				"variations" => [
					"Le but n’est pas de récupérer quelque chose, mais de détruire quelque chose ou empêcher un événement (détruire le générateur d’écran de force, assassiner le roi maléfique, empêcher le sort d’être lancé, ruiner le plan d’invasion, fermer le seuil).",
					"L’objectif a changé de place.",
					"Le but est une information qui doit être diffusée ou transmise de l’endroit dès qu’elle est trouvée.",
					"La mission doit être exécutée secrètement.",
					"Les PJ ne savent pas que l’endroit est dangereux.",
					"Les PJ doivent remplacer le <i>Machin</i> par un autre <i>Machin</i>.",
				],
			],

			// Fugitif
			[
				"id" => 2,
				"titre" => "Fugitif",
				"catégorie" => 0,
				"description" => "Quelqu’un est parti volontairement. Il est dangereux et échappé d’un lieu destiné à protéger le public, ou d’une grande valeur et échappé d’un lieu destiné à le protéger et à le garder accessible. Les PJ doivent localiser le fugitif et le capturer.",
				"variations" => [
					"Le fugitif est en fait une personne manquante (voir <i>Porté disparu</i>) qui ne voulait pas s’échapper.",
					"Le fugitif a des raisons de partir qui le rendent sympathique aux yeux des PJ.",
					"Le fugitif est précieux et s’est échappé d’un endroit sûr, confortable et surveillé.",
					"Le fugitif ne s’est pas échappé ni perdu, les PJ ont juste été engagés (peut-être sous de faux prétextes) pour le retrouver.",
				],
			],

			// Porté disparu
			[
				"id" => 3,
				"titre" => "Porté disparu",
				"catégorie" => 0,
				"description" => "Quelqu’un est parti, est perdu, ou simplement n’a pas donné de nouvelles depuis longtemps. Les PJ doivent se rendre là où il est supposé avoir été vu pour la dernière fois et découvrir les raisons de sa disparition.",
				"variations" => [
					"La personne manquante est en fait un <i>Fugitif</i>.",
					"La personne disparue a été enlevée spécialement pour attirer les PJ dans un piège.",
					"La personne manquante s’est embarquée par hasard dans une aventure (comme protagoniste ou victime) que les PJ doivent subir eux aussi.",
					"La « personne » disparue est une expédition entière.",
					"La personne disparue n’a jamais rencontré celui qui la cherche ; le but de l’aventure est non seulement de la retrouver mais de savoir pourquoi elle ne veut pas rencontrer celui qui la cherche.",
				],
			],

			// Course au trésor
			[
				"id" => 4,
				"titre" => "Course au trésor",
				"catégorie" => 0,
				"description" => "Dans une zone bien définie, quelque chose d’important et de valeur existe. Les PJ (ou leurs employeurs) le veulent, mais ils ne sont pas les seuls. Ils vont devoir faire preuve d’ingéniosité et de rapidité, traiter avec les locaux et en savoir plus sur leur cible. Chaque groupe en compétition a son propre agenda et ses propres ressources.",
				"variations" => [
					"Les PJ doivent d’abord devenir copains avec les locaux pour avoir une chance d’obtenir ce qu’ils veulent.",
					"L’objet de valeur était en route quelque part lorsque son escorte a été détruite ou a disparu.",
				],
			],

			// La quête
			[
				"id" => 5,
				"titre" => "La quête",
				"catégorie" => 0,
				"description" => "Quelqu’un a besoin d’un <i>Machin</i> (pour accomplir une prophétie, prévenir une guerre, soigner une maladie, etc.) et les PJ doivent le trouver. C’est souvent un <i>Machin</i> vieux, mystérieux et puissant. Les PJ doivent en apprendre plus avant de se lancer à sa recherche, et réussir à le trouver et le ramener.",
				"variations" => [
					"Le <i>Machin</i> est incomplet lorsqu’il est trouvé (l’une des intrigues les plus irritantes et les moins drôles de tout l’univers).",
					"Quelqu’un possède le <i>Machin</i> (ou l’a volé récemment, parfois pour une raison ou une cause légitime).",
					"Le <i>Machin</i> est une information, ou une idée, ou une substance, pas un objet spécifique.",
					"Les PJ doivent infiltrer un groupe ou une société, et s’emparer du <i>Machin</i> discrètement.",
				],
			],

			// Enquête
			[
				"id" => 6,
				"titre" => "Enquête",
				"catégorie" => 1,
				"description" => "Un crime a été commis ; les PJ doivent trouver le coupable. Ils doivent interroger les témoins (et éviter qu’ils soient tués), récolter des indices (et éviter qu’ils disparaissent). Ils doivent ensuite assembler les preuves et les remettre aux autorités, ou être eux-mêmes juges.<br>L’échelle de l’intrigue est très variable pour ce type d’aventure, depuis un meurtre dans une petite ville jusqu’à une affaire scandaleuse à l’échelle planétaire.",
				"variations" => [
					"Les PJ enquêtent pour innocenter quelqu’un accusé à tort (peut-être eux-mêmes).",
					"Les PJ doivent travailler de concert avec un enquêteur spécial, ou se retrouvent avec un allié indésirable.",
					"Au milieu de l’aventure, on leur retire l’enquête (souvent suite à une manœuvre d’un antagoniste).",
					"La scène finale se déroule au tribunal.",
				],
			],

			// Mystère mystérieux
			[
				"id" => 7,
				"titre" => "Mystère mystérieux",
				"catégorie" => 1,
				"description" => "Quelque chose de gênant ou mauvais et d’inexplicable est en train d’arriver et beaucoup de gens sont inquiets. Les PJ doivent enquêter sur le phénomène pour remonter à sa source et l’arrêter.",
				"variations" => [
					"Les PJ pensent qu’ils sont sur une affaire qui n’a rien à voir.",
					"Les PJ sont plus ou moins inconsciemment responsables du phénomène.",
					"La nature du problème (technologique, personnel, biologique, chimique, magique, politique, etc.) n’est pas du tout ce qu’elle semble être de prime abord.",
				],
			],

			// Un port dans la tempête
			[
				"id" => 8,
				"titre" => "Un port dans la tempête",
				"catégorie" => 2,
				"description" => "Les PJ cherchent un refuge contre les éléments ou une autre menace et découvrent un lieu où s’abriter. Ils s’aperçoivent qu’ils sont tombés par hasard sur quelque chose de dangereux, secret ou surnaturel et doivent gérer cette situation pour pouvoir avoir un peu de repos.",
				"variations" => [
					"Le refuge contient la cause de ce qui menace les PJ.",
					"Le refuge contient une <i>Base secrète</i>.",
					"Les PJ ne doivent pas seulement lutter pour trouver un abri, mais aussi pour survivre.",
					"L’endroit est effectivement un refuge, mais les PJ ne sont pas les bienvenus et doivent gagner la sympathie des occupants pour profiter d’un lit pour la nuit.",
				],
			],

			// Nettoyer le coin
			[
				"id" => 9,
				"titre" => "Nettoyer le coin",
				"catégorie" => 2,
				"description" => "Un endroit est habité par des trucs méchants. Les PJ doivent rendre l’endroit sûr pour les gentils, par un nettoyage systématique. Scénarios types : la maison hantée ; l’invasion alien ; la forêt sauvage.",
				"variations" => [
					"Les trucs méchants ne peuvent être battus dans un affrontement direct.",
					"Les PJ doivent d’abord en apprendre plus pour résoudre le problème.",
				],
			],

			// Survie
			[
				"id" => 10,
				"titre" => "Survie",
				"catégorie" => 2,
				"description" => "Les PJ sont bloqués dans un endroit étrange, doivent survivre en trouvant nourriture et abri, et se préoccuper de la manière de rentrer chez eux.",
				"variations" => [
					"Accroche commune de l’intrigue <i>La zone</i>. Les PJ doivent survivre seulement pendant une courte période, jusqu’à ce que les secours arrivent, ou que le vaisseau, le bateau ou la radio soit réparé.",
					"Dans les scénarios orientés « réparation », les PJ doivent parfois enquêter sur leur environnement pour rendre la réparation possible.",
				],
			],

			// Récentes ruines
			[
				"id" => 11,
				"titre" => "Récentes ruines",
				"catégorie" => 2,
				"description" => "Une ville, un vaisseau, un château ou une autre construction gît en ruine. Très récemment, tout y était normal. Les PJ doivent entrer dans les ruines, les explorer et découvrir ce qu’il s’y est passé.",
				"variations" => [
					"Ce qui a détruit la construction (monstre, radiation, fantôme, etc.) est toujours une menace : les PJ doivent survivre et/ou l’éliminer.",
					"Les habitants se sont détruits eux-mêmes.",
					"La ruine est une épave de bateau ou de vaisseau découverte récemment.",
					"La ruine est une ville fantôme sur la route des PJ, mais la carte indique que la ville est normale.",
				],
			],

			// La zone
			[
				"id" => 12,
				"titre" => "La zone",
				"catégorie" => 2,
				"description" => "Les PJ doivent traverser une zone dangereuse sans être tués, volés, humiliés ou contaminés par ce qui s’y trouve. Les problèmes sont rarement d’une nature personnelle : c’est l’endroit lui-même qui est le Méchant de l’aventure.",
				"variations" => [
					"L’endroit n’est en fait pas dangereux du tout, et les « dangers » sont en fait des tentatives de communication avec les PJ.",
				],
			],

			// Safari
			[
				"id" => 13,
				"titre" => "Safari",
				"catégorie" => 2,
				"description" => "Les PJ sont en expédition de chasse, pour capturer ou tuer une créature. Les problèmes sont liés à l’environnement, à l’aptitude de la créature à leur échapper, et peut-être à les combattre.",
				"variations" => [
					"La créature est immunisée contre leurs équipements ou leurs armes.",
					"D’autres personnes protègent activement la créature.",
					"L’antre de la créature propulse les PJ vers une autre aventure.",
				],
			],

			// Prison
			[
				"id" => 14,
				"titre" => "Prison",
				"catégorie" => 2,
				"description" => "Les PJ sont emprisonnés, et doivent s’échapper, malgré les gardes, les dispositifs de sécurité et l’isolement géographique.",
				"variations" => [
					"Quelque chose s’est passé à l’extérieur et la surveillance est relâchée.",
					"Les PJ sont engagés pour « tester » la prison : ce ne sont pas des prisonniers normaux.",
					"D’autres prisonniers décident d’avertir les gardes par dépit ou par vengeance.",
					"Les PJ espionnent un autre prisonnier, mais on les prend pour de vrais prisonniers et ils sont incarcérés.",
					"Les PJ doivent faire vite pour rejoindre une autre aventure à l’extérieur.",
				],
			],

			// Exploration
			[
				"id" => 15,
				"titre" => "Exploration",
				"catégorie" => 2,
				"description" => "Les PJ sont des explorateurs, et leur objectif est d’entrer dans un territoire inconnu et de l’explorer. Bien sûr, il y a un danger fascinant quelque part.",
				"variations" => [
					"L’endroit lui-même est la menace, et les PJ doivent remplir leur mission tout en restant en bonne santé, y compris mentale et financière.",
					"L’endroit est merveilleux et très précieux, et quelqu’un essaye de faire en sorte que les PJ ne le fassent savoir à personne.",
					"Une menace qui endommage les transports ou les équipements de communication des PJ transforme cette intrigue en <i>Survie</i> (n°10).",
				],
			],

			// Mieux vaut tard que jamais
			[
				"id" => 16,
				"titre" => "Mieux vaut tard que jamais",
				"catégorie" => 3,
				"description" => "Les Méchants sont venus, ont fait des méchancetés puis se sont enfuis. Les PJ n’étaient pas là pour les empêcher de commettre leur méfait et doivent poursuivre les Méchants avant qu’ils ne retournent à leur repaire, dans leur pays, ou derrière les lignes ennemies.",
				"variations" => [
					"Les Méchants sont partis avec un moyen de transport ou par un chemin que les PJ connaissent mieux qu’eux.",
					"Les Méchants ont quitté la route (métaphoriquement ou littéralement) pour se cacher dans un environnement souvent hostile aux PJ.",
					"Si les Méchants franchissent la ligne d’arrivée (la frontière, le portail dimensionnel, etc.), on ne pourra pas les poursuivre au-delà.",
				],
			],

			// Chantage
			[
				"id" => 17,
				"titre" => "Chantage",
				"catégorie" => 3,
				"description" => "Un Méchant a obtenu une information (illégalement, ou simplement en fouillant le passé des PJ) lui permettant de leur faire du chantage. La menace peut être de tout type (physique, sociale, etc.) mais elle dépend du fait que le Méchant est en possession de quelque chose (objet ou information) que d’autres n’ont pas. Maintenant il tire les ficelles et ordonne aux PJ de faire des choses qu’ils ne veulent pas faire. Les PJ doivent mettre fin à ce chantage, lui ôter son avantage, tout en suivant ses instructions et en endormant sa méfiance.",
				"variations" => [
					"L’intrigue implique que les PJ jouent un sale tour au Méchant, qui se retournera à son avantage.",
					"En introduction de l’aventure, les PJ rendent un service au Méchant, qui l’utilise alors contre eux (très cynique !).",
					"Pour réussir, les PJ doivent entrer en contact avec d’autres victimes du Méchant.",
					"Les PJ ne sont pas directement victimes du chantage, mais une personne qui est importante à leurs yeux ou dont ils ont la charge l’est.",
				],
			],

			// Base secrète
			[
				"id" => 18,
				"titre" => "Base secrète",
				"catégorie" => 3,
				"description" => "Les PJ, alors qu’ils voyagent, tombent sur un nid de Méchants préparant une grosse méchanceté. Ils doivent trouver un moyen d’avertir les gentils, ou de neutraliser les Méchants, ou une combinaison des deux.",
				"variations" => [
					"Les PJ doivent découvrir comment utiliser les ressources locales pour se défendre ou avoir une chance face aux Méchants.",
				],
			],

			// Plaît-il ?
			[
				"id" => 19,
				"titre" => "Plaît-il ?",
				"catégorie" => 3,
				"description" => "Les PJ s’occupent de leurs petites affaires, lorsqu’ils sont menacés ou attaqués. Ils ne savent pas pourquoi. Ils doivent découvrir les motivations de leurs adversaires et en même temps repousser leurs attaques. Ils doivent ensuite résoudre le problème.",
				"variations" => [
					"Les PJ ont quelque chose que les Méchants veulent, mais ils ne le savent pas nécessairement.",
					"Les Méchants sont là pour se venger d’une précédente (més)aventure.",
					"Les Méchants se sont trompés et ont pris les PJ pour quelqu’un d’autre.",
				],
			],

			// Mieux vaut prévenir
			[
				"id" => 20,
				"titre" => "Mieux vaut prévenir",
				"catégorie" => 3,
				"description" => "Un Méchant prépare un sale coup et les PJ en ont vent. Ils doivent d’abord enquêter, puis empêcher la réalisation des projets du Méchant.",
				"variations" => [
					"L’indice porté à la connaissance des PJ est en fait une fausse piste destinée à les éloigner du vrai sale coup.",
					"Il y a deux trucs méchants en préparation, et pas moyen d’arrêter les deux en même temps : comment choisir ?",
				],
			],

			// Fauteurs de troubles
			[
				"id" => 21,
				"titre" => "Fauteurs de troubles",
				"catégorie" => 3,
				"description" => "Un Méchant sème l’anarchie, dérangeant le voisinage, empoisonnant les réservoirs, etc. Les PJ doivent se rendre sur place, localiser le Méchant et l’arrêter.",
				"variations" => [
					"Les PJ ne doivent pas blesser le Méchant, il doit être ramené vivant et en bonne santé.",
					"Le Méchant a préparé quelque chose de dangereux et de caché au cas où il serait capturé.",
					"Le Méchant est un monstre ou un animal dangereux (ou une créature intelligente que tout le monde prend pour un monstre ou un animal).",
					"Le Méchant est un personnage public respecté, un officier supérieur, ou quelqu’un qui abuse de son autorité, et les PJ pourraient être confrontés à l’hostilité des locaux qui ne peuvent croire que le Méchant soit méchant.",
					"Les troubles sont diplomatiques ou politiques, et les PJ doivent rétablir la paix, pas faire la guerre.",
				],
			],

			// Capturer le drapeau
			[
				"id" => 22,
				"titre" => "Capturer le drapeau",
				"catégorie" => 4,
				"description" => "Les PJ doivent sécuriser une cible militaire pour les gentils. Les Méchants s’y opposent. Le scénario tactique de base.",
				"variations" => [
					"Les PJ doivent constituer et/ou entraîner une équipe pour les aider dans leur travail.",
					"Les PJ ont de fausses informations et l’objectif ou son environnement immédiat ne sont pas comme ils s’y attendaient.",
					"Les PJ et un groupe allié doivent unir leurs efforts (parfois en mettant leurs rivalités de côté).",
					"La zone de l’objectif comporte une population innocente, des Machins fragiles, ou des trucs précieux qui ne doivent pas être pris entre deux feux.",
				],
			],

			// Vous ne passerez pas
			[
				"id" => 23,
				"titre" => "Vous ne passerez pas",
				"catégorie" => 4,
				"description" => "On confie aux PJ la garde d’un endroit vital et stratégique face à des attaques imminentes. Ils doivent développer une stratégie de défense, organiser les tours de garde, poser des pièges, etc. et faire face à l’ennemi lorsqu’il arrive.",
				"variations" => [
					"Les renseignements initiaux se révèlent inexacts, mais agir selon les nouvelles informations pourrait se révéler plus dangereux encore : les PJ doivent trouver un compromis.",
					"Les PJ apprennent que l’ennemi a une bonne raison de détruire ou de s’emparer de l’endroit vital, et les PJ peuvent y être sensibles.",
				],
			],

			// Appel au secours
			[
				"id" => 24,
				"titre" => "Appel au secours",
				"catégorie" => 5,
				"description" => "Une personne, une créature ou un groupe dans une situation périlleuse ne peut pas survivre sans aide. Les PJ sont sur le coup. Dans certains scénarios, l’accroche est aussi simple qu’un cri distant.",
				"variations" => [
					"Le danger est tel que toute tentative d’aide bloquera les sauveteurs avec les victimes, aggravant le problème.",
					"Les victimes ne sont pas des gens, mais des animaux, des robots ou autre.",
					"La victime ne réalise pas qu’elle a besoin d’aide ; elle pense qu’elle fait quelque chose de raisonnable et/ou sûr.",
				],
			],

			// Les secours arrivent
			[
				"id" => 25,
				"titre" => "Les secours arrivent",
				"catégorie" => 5,
				"description" => "Les PJ doivent porter secours à un groupe assiégé, soit en brisant le siège, soit en permettant l’évasion des assiégés.",
				"variations" => [
					"Les assiégés ne peuvent pas quitter l’endroit : il faut s’occuper de quelque chose d’immobile et vital.",
					"Les PJ commencent à l’intérieur du siège, et doivent d’abord s’échapper avant de porter secours aux autres assiégés.",
					"La menace n’est pas liée à des Méchants mais à une catastrophe naturelle, nucléaire, ou à une épidémie.",
				],
			],

			// Porte-monstre-trésor
			[
				"id" => 26,
				"titre" => "Porte-monstre-trésor",
				"catégorie" => 6,
				"description" => "Les PJ sont des chasseurs de trésors qui ont eu vent de l’existence de ruines contenant des trésors. Ils y vont pour les explorer, doivent négocier avec leurs habitants surnaturels pour obtenir le trésor et s’en sortir en vie.",
				"variations" => [
					"Le trésor en lui-même est quelque chose de dangereux.",
					"Le trésor n’est pas dans des ruines, mais dans un endroit sauvage ou même caché dans un endroit « civilisé ».",
					"Le trésor appartient légitimement à quelqu’un d’autre.",
					"Le trésor a une volonté propre.",
				],
			],

			// Service d’escorte
			[
				"id" => 27,
				"titre" => "Service d’escorte",
				"catégorie" => 6,
				"description" => "Les PJ doivent escorter un Machin précieux (une personne ou un objet de valeur) vers un lieu sûr, ou vers son propriétaire légitime, etc. Ils doivent entreprendre un voyage dangereux durant lequel une ou plusieurs factions (et la malchance) tentent de leur ravir la personne ou l’objet dont ils ont la charge.",
				"variations" => [
					"Le Machin est source de problèmes, et essaye d’échapper aux PJ ou de les tromper.",
					"La destination a été détruite ou conquise par l’ennemi, et les PJ doivent prendre à leur charge la tâche qui devait être faite par le destinataire ou l’objet/personne escorté.",
					"La personne essaye de changer de camp.",
					"Arriver à bon port ne termine pas le scénario ; les PJ doivent négocier un échange entre leur Machin et un autre Machin (échanger des otages contre de l’argent par exemple).",
					"Les PJ doivent protéger le Machin sans que le Machin s’en aperçoive.",
				],
			],

			// Bonne gestion
			[
				"id" => 28,
				"titre" => "Bonne gestion",
				"catégorie" => 6,
				"description" => "Les PJ sont responsables d’une organisation importante (compagnie de commerce, baronnie féodale, services secrets) et doivent, malgré leur manque d’expérience, la faire fonctionner et la développer.",
				"variations" => [
					"Les PJ sont mis en place parce que quelque chose d’important est sur le point d’arriver et l’ancien boss se prépare une porte de sortie.",
					"Les PJ ne sont pas appréciés en raison de la manière dont ils sont arrivés au pouvoir et/ou parce que l’ancien patron était apprécié.",
				],
			],

			// Diplomatie
			[
				"id" => 29,
				"titre" => "Diplomatie",
				"catégorie" => 6,
				"description" => "Les PJ font partie d’une mission diplomatique qui cherche à nouer des relations politiques ou commerciales avec une culture étrange. Il leur suffit de ne pas faire de faux pas et de n’offenser personne pendant le temps de la mission, mais ils ont des informations incomplètes ou fausses sur les coutumes locales.",
				"variations" => [
					"Les PJ ont été choisis par quelqu’un qui savait qu’ils n’étaient pas préparés : un PNJ qui essaie de saboter la mission (trouver le Méchant peut être nécessaire pour éviter un désastre).",
				],
			],

			// Amnésie
			[
				"id" => 30,
				"titre" => "Amnésie",
				"catégorie" => 6,
				"description" => "Les PJ se réveillent sans souvenirs récents, et se retrouvent au cœur d’un problème qu’ils ne comprennent pas. Ils doivent trouver la raison de cette amnésie et résoudre les problèmes qu’ils découvrent.",
				"variations" => [
					"Les PJ se sont rendus amnésiques volontairement, et en enquêtant, défont leur propre travail.",
				],
			],

			// Concours
			[
				"id" => 31,
				"titre" => "Concours",
				"catégorie" => 6,
				"description" => "Les PJ participent à une course, un concours, un tournoi, une chasse ou un autre sport. Ils doivent gagner.",
				"variations" => [
					"Les autres participants sont malhonnêtes et les PJ doivent les empêcher de gagner en trichant.",
					"Les PJ ont un autre objectif que la victoire, comme protéger un autre concurrent, ou l’espionner, ou juste accéder à un endroit où passe la course.",
					"Les PJ n’ont pas à gagner eux-mêmes ; ils doivent juste empêcher le Méchant de gagner.",
					"L’événement est un test délibéré des aptitudes des PJ (pour les faire entrer dans une organisation par exemple).",
					"L’événement devient plus mortel que ce qu’il était supposé être.",
				],
			],

			// Détournement
			[
				"id" => 32,
				"titre" => "Détournement",
				"catégorie" => 6,
				"description" => "Les PJ sont à bord d’un moyen de transport plein de monde (paquebot, vaisseau colonie) quand il fait l’objet d’un détournement. Les PJ doivent agir pendant que les autres passagers subissent.",
				"variations" => [
					"Les « pirates » sont des agents du gouvernement faisant partie d’une intrigue complexe forçant les PJ à choisir leur camp.",
					"Un autre danger se présente, les pirates ne le réalisent pas et toute tentative de les convaincre est prise pour un mensonge.",
					"Les autres passagers n’aident pas les PJ ou leur sont même hostiles, car ils pensent que toute action ne fera qu’empirer les choses.",
				],
			],

			// Surveillance
			[
				"id" => 33,
				"titre" => "Surveillance",
				"catégorie" => 6,
				"description" => "Les PJ font de la surveillance : espionner une personne, rassembler de l’information sur un animal sauvage, explorer un nouveau secteur. Quelle que soit l’échelle, il est impératif qu’ils ne soient pas repérés.",
				"variations" => [
					"La cible a des problèmes et les PJ doivent décider s’ils lui portent secours ou pas.",
				],
			],

			// Pas chez nous
			[
				"id" => 34,
				"titre" => "Pas chez nous",
				"catégorie" => 6,
				"description" => "Les PJ s’occupent de leurs petites affaires quand ils se retrouvent téléportés dans un endroit étrange. Ils doivent découvrir où ils sont et comment s’en échapper.",
				"variations" => [
					"Ils ont été amenés ici dans le but d’aider quelqu’un.",
					"Ils ont été amenés ici par accident ou par un effet secondaire de quelque chose d’étrange et secret.",
					"Des ennemis des PJ ont également été téléportés au même endroit (avec eux ou séparément). Ils ont donc un nouveau champ de bataille parmi de nouveaux innocents qui ne savent pas qui sont les Gentils et les Méchants.",
				],
			],

			// Portail (la boîte de Pandore)
			[
				"id" => 35,
				"titre" => "Portail (la boîte de Pandore)",
				"catégorie" => 6,
				"description" => "Quelqu’un a joué avec un <i>Machin Auquel Il Ne Fallait Pas Toucher</i>, ou ouvert un portail vers une <i>Dimension Infernale</i>, ou éventré le mur d’une prison, ou invoqué un Grand Ancien dans un bordel. Avant de se confronter à la source du problème, les PJ doivent s’occuper des vagues de problèmes échappés du Machin : monstres, anciens ennemis vengeurs, aliens étranges qui mangent tout ce qui passe, etc.",
				"variations" => [
					"Il faut que les PJ rassemblent les problèmes échappés et les renvoient à leur origine avant la fin de l’aventure.",
					"Les PJ sont attirés par la Source et doivent résoudre des problèmes de l’autre côté avant de retourner dans leur dimension.",
					"Un livre secret, un code, ou un autre truc rare est nécessaire pour colmater la brèche (peut-être simplement celui qui l’a ouverte).",
					"Intrigue voisine : le voyage dans le passé qui a modifié le présent.",
				],
			],

			// De l’autre côté de la barrière
			[
				"id" => 36,
				"titre" => "De l’autre côté de la barrière",
				"catégorie" => 6,
				"description" => "Toutes les intrigues peuvent être transformées en mettant les PJ à l’extérieur : soit ils accompagnent des PNJ au milieu de l’intrigue (sans y être entraînés, ils doivent juste les défendre), soit ils se trouvent mêlés à une intrigue impliquant des PNJ et doivent choisir leur camp ou résister.<br>Par exemple, avec <i>Un port dans la tempête</i>, les PJ pourraient être dans le refuge lorsqu’un autre groupe arrive ; dans la variante où <i>les PJ ne sont pas les bienvenus</i>, les PJ pourraient être la voix de la raison pour faire taire une ferveur religieuse, des préjugés raciaux, ou toute autre source de conflit.",
				"variations" => [
					"Les PJ se trouvent dans le rôle des PNJ (les Méchants, les fugitifs, etc.) : au lieu de pourchasser, ils sont les pourchassés ; au lieu d’éliminer, ils doivent ne pas être éliminés.",
					"Ne pas toucher à l’intrigue de base, mais inverser les variations.",
				],
			],
		];
		?>

		<?php foreach ($categories_intrigue as $index_categorie => $categorie) : ?>
			<h4><?= $categorie ?></h4>

			<?php foreach ($intrigues as $intrigue) : ?>
				<?php if ($intrigue["catégorie"] !== $index_categorie) continue; ?>
				<details class="plot-type">
					<summary><h5><?= $intrigue["titre"] ?></h5></summary>
					<p><?= $intrigue["description"] ?></p>
					<p><b>Variations</b></p>
					<ul class="pl-1 mt-0">
						<?php foreach ($intrigue["variations"] as $variation) : ?>
							<li><?= $variation ?></li>
						<?php endforeach ?>
					</ul>
				</details>
			<?php endforeach ?>
		<?php endforeach ?>

		<!-- Mélanges d’intrigues -->
		<details>
			<summary>
				<h4>Mélanges d’intrigues</h4>
			</summary>

			<h5>Utiliser les métaphores</h5>
			<p>Un objet peut être remplacé par une information, un endroit par une personne, un ennemi par un sentiment négatif, de même qu’une station spatiale peut être un donjon et un résidu magique une empreinte digitale.</p>

			<h5>Caméléon</h5>
			<p>Une aventure semble être d’un certain type mais se révèle être autre chose. Parfois le passage de l'un à l'autre est innocent et naturel. Parfois le passage est plus retors, avec des PNJ qui confient une mission d’un type alors qu'on comprend ensuite qu'il se passe autre chose.</p>

			<h5>Intrigues multiples</h5>
			<p>Une première intrigue sert d'introduction, la seconde de plat principal. Ces deux intrigues peuvent être les mêmes : deux couches peuvent avoir une structure similaire mais des racines et des détails très différents.</p>
			<p>On peut également enchevêtrer deux intrigues séparées. Il est aisé par exemple de faire de l'une des intrigues l'intrigue physique et de l'autre l'intrigue personnelle. Ainsi seulement l'une des intrigues influence le lieu de l'action, tandis que l'autre peut avoir lieu n'importe où.</p>
		</details>

		<!-- Variantes universelles -->
		<details>
			<summary>
				<h4>Variantes universelles</h4>
			</summary>
			<ul class="flow pl-1">
				<li>Les PJ doivent collaborer avec un PNJ ou une organisation qu’ils préfèrent éviter en temps normal.</li>

				<li>Les <i>Victimes</i> sont en fait les <i>Méchants</i> et inversement.</li>

				<li>Les PJ rencontrent des PNJ qui acceptent de les aider à condition qu’eux-mêmes les aident pour leur propre cause. </li>

				<li>Le <i>Méchant</i> est quelqu’un que les PJ connaissent personnellement, voire respectent ou aiment (ou quelqu’un qu’ils rencontrent en cours de route et trouvent sympathique).</li>

				<li>Les PJ doivent réussir sans violence, ou avec une discrétion particulière. </li>
				<li>Les PJ doivent réussir sans utiliser les pouvoirs, équipements ou autres ressources auxquels ils ont habituellement accès.</li>

				<li>Un autre groupe comparable aux PJ a déjà raté la mission et leurs fournissent des indices pour faire mieux.</li>

				<li>Il y a des innocents aux alentours que les PJ doivent protéger tout en progressant.</li>

				<li>Les PJ doivent se faire passer pour d’autres, ou bien faire semblant d’avoir des allégeances, des valeurs ou des goûts différents.</li>

				<li>Les PJ ne peuvent pas tout faire et doivent choisir : quel Mal arrêter ? Quels innocents secourir ? Quelle valeur ou idéal promouvoir ?</li>

				<li>Les PJ doivent faire un sacrifice personnel ou d’autres souffriront.</li>

				<li>Les PJ ne doivent pas résoudre le problème, mais aider avec le problème en toile de fond : faire passer une cargaison de vivres, faire sortir un patient qui a besoin d’aide médicale, etc.</li>

				<li>Un des PJ est est la raison pour laquelle les PJ sont embarqués dans l’aventure.</li>

				<li>Un autre groupe comparable aux PJ est en compétition avec eux sur la même aventure, peut-être avec des objectifs très différents.</li>
			</ul>
		</details>

	</details>

	<!-- Linéaire ou ouvert ? -->
	<details>
		<summary>
			<h3>Linéaire ou ouvert ?</h3>
		</summary>
		<p>Vous avez trois structures possibles. Votre choix dépend de l’expérience de vos joueurs et du temps que vous êtes prêt à consacrer à votre préparation.</p>

		<!-- Structure linéaire -->
		<details>
			<summary>
				<h4>Structure linéaire</h4>
			</summary>
			<p>Un scénario linéaire conduit les PJ à travers un chemin prédéterminé. Quelques astuces pour atténuer l’impression de manque de liberté.</p>

			<h5>Liberté inutile et liberté illusoire</h5>
			<p><b>Liberté inutile :</b> les mauvais choix les empêchent de progresser. Un seul choix est le bon.</p>
			<p><b>Liberté illusoire :</b> quel que soit le choix des joueurs, le déroulement du scénario est toujours identique.</p>

			<h5>Solidité du fil directeur</h5>
			<p>
				Justifier le fait que les personnages ne peuvent pas prendre une autre voie. Cette justification doit être crédible, raisonnable dans l’univers de jeu et en accord avec les motivations des personnages. Laisser quelques choix mineurs aux joueurs de temps à autres.<br>
				Ne comptez pas trop sur leur curiosité spontanée pour leur faire suivre votre scénario, à moins que l’intérêt suscité ne soit clairement justifiable (un PJ curieux de nature, ou qui y verrait le moyen de satisfaire ses ambitions) et/ou que cela ne les dévie pas de leur objectif premier.
			</p>

			<h5>Courses contre la montre</h5>
			<p>Jouer sur la dynamique temporelle du scénario, en le transformant en course contre la montre – avec ou sans heure limite précise. Imposer une heure limite précise est un exercice délicat ; trop proche et c’est l’échec assuré ; trop lointaine, elle ne sert à rien. Si l’heure limite n’est pas connue des joueurs, sa gestion est plus souple, mais ils se plaindront peut-être de l’aspect arbitraire du respect des délais.</p>

			<h5>Concurrence</h5>
			<p>Insérer des concurrents. La découverte de l’existence de ces concurrents devrait alors se faire progressivement, au risque de tentatives de sabotage ou de règlements de comptes violents par une des deux parties.</p>

			<h5>Choix final</h5>
			<p>Prévoir une fin ouverte, où les joueurs devront faire un vrai choix (par exemple tuer le Méchant en provoquant beaucoup de dommages collatéraux, ou le laisser s’enfuir et éviter la mort d’innocents, voir § <i>Paroxysme &amp; épilogue</i>). D’autant plus facile à gérer que ce choix n’aura pas d’influence sur le scénario qui se termine.</p>

		</details>

		<!-- Structure semi-ouverte -->
		<details>
			<summary>
				<h4>Structure semi-ouverte</h4>
			</summary>
			<p>Quatre techniques pour briser la linéarité d’un scénario.</p>

			<h5>1. Ouverture par chapitre</h5>

			<p>La manière la plus simple de concevoir un scénario semi-ouvert est de prévoir, pour chaque chapitre, plusieurs solutions qui mènent toutes au même <i>mini-paroxysme</i> (voir § <i>Scénario &gt; Développement du scénario</i> ). Ces solutions alternatives peuvent avoir des conséquences mineures dans le déroulement ultérieur du scénario sans pour autant remettre fondamentalement en cause son déroulement.</p>

			<h5>2. Le modèle insulaire</h5>
			<p>Choisissez des éléments de jeu malléables que vous pouvez intégrer à différents endroits. Faites-en vos îles.</p>
			<p>Organisez ces îles dans un ordre flexible selon leur proximité et l’endroit où elles devraient intervenir dans l’histoire.</p>
			<p>Établir des connexions entre ces îles. Pour éviter de retomber dans la linéarité, chaque île doit disposer de connexions vers plusieurs îles.</p>
			<p>Au fil de la progression des PJ dans l’histoire, laissez-les trouver leurs propres voies vers les différentes îles. Installez et déplacez ces îles en cours de partie si besoin.</p>

			<h5>3. Structure composite</h5>
			<p>Une manière plus fine, mais plus exigeante, d’obtenir un scénario semi-ouvert et de créer une structure composite. Cela recouvre deux possibilités.</p>

			<ul class="flow pl-1">

				<li><b>Scénarios convergents</b> simples pour former un unique scénario complexe. Chaque scénario simple doit être lié aux autres par l’idée générale du scénario complexe. Ceux-ci paraissent indépendants jusqu’à ce que les PJ réalisent qu’ils sont tous liés par une affaire plus importante. On a donc plusieurs ramifications différentes qui remontent toutes à une même origine. Ces scénarios simples doivent se combiner simultanément ou consécutivement, pour que les joueurs puissent passer librement de l’un à l’autre, afin de leur donner une sensation de liberté. Imposer un rythme rapide permettra de noyer les joueurs sous les possibilités pour qu’ils ne perçoivent pas la linéarité des différents scénarios simples.</li>

				<li><b>Scénarios divergents.</b> Une autre structure possible est l’inverse de la précédente. Le début du scénario est unique, mais, à mesure qu’il se développe, on rajoute des ramifications à l’intrigue.</li>
			</ul>

			<h5>4. Mission personnelle</h5>
			<p>Confier une mission personnelle secrète à un des PJ qui doit contredire, au moins en partie, les intérêts du groupe. Cette mission parallèle offrira à un des joueurs une certaine liberté d’action qui interférera avec le déroulement du scénario, brisant sa linéarité. Attention cependant aux conséquences pour le PJ auquel est confiée cette mission.</p>

		</details>

		<!-- Structure non linéaire -->
		<details>
			<summary>
				<h4>Structure non linéaire</h4>
			</summary>

			<p>Un scénario véritablement non linéaire est composé de scènes indépendantes mais se rattachant à l’ensemble et débouchant sur plusieurs autres scènes possibles. Il s’agit d’une semi-improvisation : vous prévoyez un ensemble d’éléments (lieux, PNJ et événements) et les faites évoluer en fonction des actions des PJ.</p>

			<p>La chronologie, les actions des PJ et leurs conséquences animeront la partie. Le MJ doit avoir une connaissance parfaite des différents paramètres du scénario pour réagir aux décisions les plus inattendues des joueurs et gérer les temps morts s’ils sont inactifs, bref, improviser dans un cadre assez bien défini. Un tableau chronologique où figurent le déroulement des événements « sauf intervention des PJ » et l’endroit où se trouvent les PNJ selon les heures, est particulièrement utile.</p>

			<p>Ces scénarios peuvent être de type :</p>

			<h5>Tourisme / Bac à sable</h5>

			<p>
				Les PJ n’ont pas d’objectif immédiat. Ils découvrent un endroit ou cherchent un employeur. Des événements mineurs sont prévus pour meubler les temps morts. Cette forme permet aux joueurs de découvrir leur environnement et au MJ de poser une ambiance.<br>
				Le « bac à sable » en est une forme un peu plus active. Les PJ n’ont pas d’objectifs, mais leur environnement comporte de nombreuses pistes d’aventures et ils choisissent entre elles.
			</p>

			<h5>Démerdez-vous</h5>

			<p>Dans une première partie du scénario, courte et linéaire, les PJ sont plongés dans un gros problème. La suite du scénario consiste à les laisser s’en sortir, sans prévoir de chemin tout tracé. Il est préférable de tout de même prévoir quelques portes de sortie.</p>

			<h5>Partie d’échecs</h5>

			<p>
				Les PJ affrontent petit à petit leur ennemi. Il faut prévoir l’environnement, détailler le camp adverse et surtout la raison pour laquelle l’affrontement n’est pas immédiat et direct (d’un côté comme de l’autre), ainsi qu’une série d’objectifs secondaires, sans qu’aucun n’offre la victoire immédiatement.<br>
				Là encore, l’existence d’un troisième groupe (concurrent ou ennemi) peut considérablement ouvrir le jeu.
			</p>

		</details>

		<p>Variez les structures de scénario (linéaire, semi-ouvert ou ouvert). Vous pouvez même créer un scénario composite dont l’une des composantes est ouverte et l’autre linéaire.</p>
	</details>

	<!-- Thèmes -->
	<details>
		<summary>
			<h3>Thèmes</h3>
		</summary>
		<p>Le thème du scénario est le concept ou l’idée autour duquel ou de laquelle tourne le scénario. On peut distinguer deux types de thèmes, non exclusifs.</p>

		<!-- Thème structurel -->
		<details>
			<summary>
				<h4>Le thème structurel</h4>
			</summary>
			<p>Il s’agit du type très général de scénario. Le choix du thème structurel va en partie limiter le type d’intrigues possibles.</p>
			<ul>
				<li><b>La quête :</b> accomplir un objectif précis – retrouver une personne, un objet, déjouer un complot ou accomplir une mission.</li>
				<li><b>Le PNJ central :</b> dont il faut généralement déjouer les plans machiavéliques.</li>
				<li><b>Voyage et exploration :</b> découvrir un endroit inconnu.</li>
				<li><b>Vie quotidienne :</b> s’immerger dans son personnage et dans l’univers de jeu.</li>
			</ul>
		</details>

		<!-- Thème conceptuel -->
		<details>
			<summary>
				<h4>Le thème conceptuel</h4>
			</summary>
			<p>Le thème conceptuel est un court énoncé ou une question « philosophique » qui va orienter le scénario. Par exemple « L’Enfer est pavé de bonnes intentions » ou « Sommes-nous maîtres de notre destin ? ».</p>
			<p>Sans être essentiel, le thème conceptuel permet de donner une certaine homogénéité conceptuelle à l’histoire. Il doit être suffisamment riche pour en faire un générateur de nombreuses idées et aider à l’improvisation si besoin est. Et pourquoi ne pas inclure cette thématique dans la création même des PJ (dans leur historique ou leur caractère) avec l’accord des joueurs ?</p>

			<p>Exemples de thématiques : guerre, corruption, bien et mal, vengeance, fatalité, courage, héroïsme, justice, problèmes écologiques, apocalypse, grandeur et décadence, innocence, individualisme et communauté, libre arbitre et programmation psychologique, etc.</p>

			<p>Il est possible de les combiner ou de les opposer pour donner une plus grande profondeur à l’histoire. La combinaison du bien et du mal et de la fatalité peut poser la question de la responsabilité de ses actes, par exemple.</p>

			<p>Une fois le ou les thèmes choisis, explorez-en toutes les facettes pour mettre en évidence les différentes options exploitables dans le scénario. Puis réfléchissez à la manière dont le thème conceptuel va être utilisé, en rédigeant, par exemple, un petit paragraphe expliquant comment, petit à petit, la thématique va apparaître dans le scénario.</p>

			<!-- <p>Attention cependant à choisir une thématique exploitable dans le style du scénario choisi (<i>Action</i>, <i>Aventure</i>, <i>Mystère</i> ou <i>Théâtre</i>).</p> -->
		</details>
	</details>

	<!-- Chasse aux idées -->
	<details>
		<summary>
			<h3>La chasse aux idées</h3>
		</summary>

		<p>Quelques pistes pour avoir des idées.</p>

		<!-- <fieldset class="widget mt-1" data-role="widget-generateur-idee">
			<legend>Générateur d’idées</legend>
			<div class="flex-s ai-center gap-1">
				<select class="fl-1 px-½" data-role="universe-selector">
					<option value="medfan">Médiéval-fantastique</option>
					<option value="annees20">Années 20</option>
					<option value="contemporain">Contemporain</option>
					<option value="cyberpunk">Cyberpunk</option>
					<option value="postapocalyptique">Post-apocalyptique</option>
					<option value="spaceopera">Space-opera</option>
				</select>
				<button class="nude" data-role="generer-idee">&#x1F3B2;</button>
			</div>

			<p class="ta-center mt-1" data-role="wrapper-idee"><i>Idée générée</i></p>
		</fieldset> -->

		<!-- <p>Voir également <a href="http://chaoticshiny.com/index.php" target="_blank">Chaotic Shiny</a>, <a href="http://donjon.bin.sh/fantasy/random/#quest" target="_blank">Donjon</a> pour d’autres générateurs aléatoires.</p> -->

		<ul class="flow pl-1">
			<li><b>Brainstrorming</b> avec une IA ou d’autres MJ.</li>
			<li><b>Transpositions</b> plus ou moins modifiées de romans, films, bandes dessinées, mythes ou d’autres scénarios de JdR.</li>
			<li><b>Images (de PNJ, de lieux)</b> particulièrement inspirantes, trouvées au hasard sur Internet ou ailleurs.</li>
			<li><b>Goûts et aspirations</b> des joueurs et de leur personnages.</li>
		</ul>
	</details>

	<!-- Préparer votre fiche de scénario -->
	<details>
		<summary>
			<h3>Préparer votre fiche de scénario</h3>
		</summary>

		<p>Préparer un document avec les trois grandes sections ci-dessous. Laissez-les vides pour l’instant. Le guide pour les compléter se trouve dans les sections suivantes.</p>

		<div class="border p-½ fw-700 flow">
			<p class="clr-p-500">Notes</p>
			<hr style="border: 1px solid var(--grey-900)">
			<p class="clr-s-500">Scénario</p>
			<hr style="border: 1px solid var(--grey-900)">
			<p style="color: var(--clr-t-500)">Annexes</p>
		</div>

	</details>

</article>

<!-- Notes -->
<article>
	<h2 class="bg-p-500">Notes</h2>

	<p>Cette section est un brouillon. Notez-y tout ce qui vous vient à l’esprit : idées, PNJ, questions … Elle va évoluer tout au long de votre travail de création : vous y ajouterez des idées ou des questions, et retirerez ce qui n’est plus pertinent ou ce qui a été intégré à l’écriture de votre scénario.</p>

	<!-- Idées en vrac -->
	<details>
		<summary>
			<h3>Idées en vrac</h3>
		</summary>

		<p>Noter les idées intéressantes qui vous viennent à l’esprit, sur tout et n’importe quoi.</p>
		<p>Une ou deux idées fortes peuvent suffire. Les PJ doivent pouvoir avoir un rôle intéressant dans l’intrigue.</p>
		<p>Utiliser ce qui va attirer vos joueurs.</p>

		<ul>
			<li>intrigue</li>
			<li>PNJ intéressants</li>
			<li>organisation ou groupe de PNJ</li>
			<li>scènes intenses ou originales</li>
			<li>situations intéressantes ou originales</li>
			<li>événements</li>
			<li>retournement de situation</li>
			<li>défis</li>
			<li>dangers</li>
			<li>ambiances</li>
			<li>décors</li>
			<li>secrets à découvrir</li>
			<li>éléments qui annoncent les scénarios suivants</li>
			<li>accroches vers l’aventure actuelle</li>
			<li>récompenses possibles</li>
			<li>autres trucs cools</li>
		</ul>
		<p>
			Les PNJ et leurs objectifs sont des générateurs inépuisables d’intrigues. L’<i>Antagoniste</i> est développé dans le paragraphe suivant.<br>
			Développer d’autres PNJ et leurs objectifs permettra d’imaginer quantité d’intrigues secondaires ou de complexifier votre intrigue principale, de la nuancer et de donner de la profondeur à l’environnement des PJ et à votre histoire.
		</p>
		<p>Vous pouvez utiliser une <i>mind map</i> pour relier les idées entre elles.</p>

		<h4>Les motifs</h4>
		<p>Les motifs sont des types de scènes possibles. Certains motifs sont plus souvent associés à un <i>style</i> de scénario.</p>

		<ul>
			<li><b>Action :</b> combat ; infiltration ; poursuite</li>
			<li><b>Aventure :</b> exploration ; infiltration ; organisation ; poursuite</li>
			<li><b>Mystère :</b> découverte ; dialogues ; infiltration ; organisation ; poursuite</li>
			<li><b>Théâtre :</b> dialogues ; gestion des biens ; gestions des personnes ; infiltration</li>
		</ul>
		<p>Lors du choix des idées, tenez compte des motifs qu’elles sous-tendent. Assurez-vous d’inclure majoritairement des motifs du style choisi, mais un ou deux motifs étrangers à ce style apporteront du relief au scénario.</p>
	</details>

	<!-- L’antagoniste -->
	<details>
		<summary>
			<h3>L’antagoniste</h3>
		</summary>
		<p>L’antagoniste a généralement une grande importance dans un scénario. Cet antagoniste doit être détaillé et être générateur d’idées.</p>

		<!-- Sa nature -->
		<details>
			<summary>
				<h4>Sa nature</h4>
			</summary>
			<ul class="flow pl-1">
				<li>S’agit-il d’un <b>personnage unique</b> ou d’un <b>groupe</b> ?</li>

				<li>Y a-t-il <b>plusieurs antagonistes indépendants</b> ? (s’allier avec l’un pour mieux combattre l’autre permet de créer des rebondissements et donne plus de profondeur à l’histoire).</li>

				<li>Lien avec la thématique : si vous avez un <i>thème conceptuel</i>, définissez en quoi le ou les antagonistes sont liés au thème.</li>
			</ul>
		</details>

		<!-- Ses objectifs -->
		<details>
			<summary>
				<h4>Ses objectifs</h4>
			</summary>

			<p>Définissez son but ultime et une série d’objectifs intermédiaires qui vont lui permettre d’atteindre son but. La difficulté de ses objectifs doit progresser graduellement. On peut distinguer quatre types d’objectifs, qui ne s’excluent pas mutuellement :</p>

			<ul class="flow pl-1">
				<li><b>Le pouvoir :</b> l’antagoniste recherche le pouvoir ou la maîtrise absolue dans un domaine (pouvoir physique, magique, divin, politique, social).</li>

				<li><b>La richesse :</b> l’antagoniste veut obtenir la richesse matérielle, un objet unique, ou un savoir caché.</li>

				<li><b>La conquête :</b> l’objectif le plus courant. Il constitue une menace pour le plus grand nombre. L’antagoniste peut utiliser la ruse plutôt que la force. La conquête peut être physique, mais aussi spirituelle, politique ou idéologique.</li>

				<li><b>La destruction :</b> l’anéantissement absolu. L’antagoniste peut être aidé par une armée ou ses propres pouvoirs. Il n’a aucun intérêt pour la richesse ou la conquête. La cible peut être un pays, une famille, une race, une idéologie, etc.</li>
			</ul>
		</details>

		<!-- Ses motivations -->
		<details>
			<summary>
				<h4>Sa motivation</h4>
			</summary>

			<p>Pourquoi l’antagoniste poursuit-il ses buts ? Un « Méchant » ne se considère généralement pas comme méchant mais comme légitime pour atteindre ses objectifs.</p>

			<p>Il y a deux types de motivations : les « bonnes » et les « mauvaises ».</p>

			<h5>Les bonnes motivations</h5>

			<p>Elles servent un <b>objectif qui peut initialement paraître juste</b>, voire noble, (réparer une injustice ou libérer un peuple d’une oppression) mais l’extrémisme du Méchant ou ses méthodes tendent à le pervertir.</p>

			<h5>Les mauvaises motivations</h5>

			<p>Ces motivations sont uniquement <b>égoïstes</b>. Le Méchant agit dans son seul et pur intérêt. Cela n’implique pas forcément qu’il soit une brute sans pitié (par exemple un gentleman cambrioleur), mais il ne sert aucune cause à part la sienne.</p>

			<p class="mt-1">Ces motivations doivent avoir un sens pour l’antagoniste (pertinentes, raisonnables et/ou compréhensibles). Elles donnent une cohérence à ses actes, de l’ampleur et de la profondeur au Méchant.</p>
		</details>

		<!-- Sa personnalité -->
		<details>
			<summary>
				<h4>Sa personnalité</h4>
			</summary>
			<p>Déterminez son caractère, ses croyances et ses traits de personnalité.</p>
		</details>

		<!-- Ses méthodes -->
		<details>
			<summary>
				<h4>Ses méthodes</h4>
			</summary>
			<p>Les méthodes utilisées par l’antagoniste pour atteindre son objectif dépendent de sa personnalité, de sa manière de penser, de ses buts et des moyens dont il dispose. Les définir permet de déterminer s’il a des limites morales ou pas et comment il gèrera les perturbations causées par les PJ.</p>
			<p>Quatre méthodes qui peuvent se combiner :</p>

			<h5>Méthode économique</h5>

			<p>Perturber le commerce de son ennemi, détruire des sources de richesse, voler et piller. C’est une méthode qui peut être discrète.</p>

			<h5>Force brute</h5>

			<p>La plus simple, la plus évidente et la moins discrète. Des subterfuges peuvent néanmoins être mis en place pour masquer la véritable raison de l’utilisation de la force et donc le véritable commanditaire.</p>

			<h5>Ruse</h5>

			<p>Répandre des rumeurs, provoquer la paranoïa, fomenter un complot, trahir, frapper de l’intérieur, affaiblir son ennemi. Avec cette méthode, l’antagoniste est rarement vu directement au cours du scénario et la confrontation directe par les PJ est difficile, car l’antagoniste va plutôt essayer de détruire la réputation des PJ et monter la population ou le gouvernement contre eux.</p>

			<h5>Intimidation</h5>

			<p>Utilisation de menaces. L’antagoniste peut bluffer, ou pas, à propos de la mise à exécution de ses menaces. Il peut ne pas mettre ses menaces à exécution car il n’en a pas les moyens ou à cause de limites morales, mais il doit se donner les moyens d’en mettre au moins quelques unes à exécution sous peine de perdre toute crédibilité. Cette méthode va souvent de pair avec d’autres méthodes.</p>

		</details>

		<!-- Ses serviteurs -->
		<details>
			<summary>
				<h4>Ses serviteurs</h4>
			</summary>
			<p>
				Il existe deux types de serviteurs de l’<i>Antagoniste</i> : les <b>lieutenants</b>, compétents, individualisés et éventuellement complémentaires de l’antagoniste par leurs spécialisations, et les <b>sous-fifres</b>, nombreux, anonymes et peu compétents.<br>
				Les serviteurs de l’antagoniste doivent refléter sa personnalité et ses buts. Ils agissent également comme une « couche d’isolant » entre les PJ et le grand Méchant.</p>

			<h5>Les lieutenants</h5>

			<p>Ils sont de puissance équivalente aux PJ. Détaillez leurs caractéristiques, leur personnalité et leurs traits particuliers pour les rendre uniques. Ce sont des spécialistes qui peuvent servir à combler les faiblesses de l’antagoniste (un mage si l’antagoniste est un guerrier, etc.). Ils dirigent les sous-fifres.</p>

			<h5>Les sous-fifres</h5>

			<p>Ils sont banals, peu dangereux individuellement, mais nombreux. Ils ne sont pas au courant des plans de l’antagoniste dans leur totalité, mais seulement de la partie qui les concerne.</p>
		</details>

	</details>

	<!-- But & Synopsis -->
	<details>
		<summary>
			<h3>But &amp; Synopsis</h3>
		</summary>

		<p>Quel est l’objectif du scénario, comment l’atteindre et quelle sera la scène finale ? Pensez-y très tôt, même si l’objectif est lointain, car il va vous permettre de canaliser votre écriture.</p>

		<p>Décrire brièvement les différentes étapes probables du scénario, depuis l’introduction jusqu’à la scène finale.</p>

		<p>Cette section sert seulement à avoir une idée claire des différentes étapes au moment de son élaboration.</p>
	</details>

	<!-- Éléments des PJ -->
	<details>
		<summary>
			<h3>Éléments des PJ</h3>
		</summary>

		<p>Notez dans cette partie les éléments des PJ exploitables dans le scénario (compétences, pouvoirs, éléments de background, trait de caractère, faiblesse, objectif, secret, ennemi, être cher, etc).</p>

		<p>Reliez-les à des idées en vrac lorsque c’est possible, ainsi qu’à d’éventuelles accroches appropriées.</p>

		<p>Essayez de connaître les éléments suivants pour chacun des PJ :</p>

		<ul>
			<li>Son histoire personnelle</li>
			<li>Ses relations avec des PNJ (famille, amis, ennemis, contact, créanciers, débiteurs)</li>
			<li>Son statut (position, prestige, degré d’influence)</li>
			<li>Ses relations avec les autres PJ</li>
			<li>Ses qualités et défauts divers</li>
		</ul>

		<p>
			Deux puissants outils dont dispose le MJ pour créer ses scénarios sont les <b>objectifs des PJ</b>, qui vont lui permettre de créer un scénario où les personnages s’impliqueront fortement, ainsi que <b>ce qui leur est cher</b> (famille, amis, fortune, carrière, leurs attaches), qui va permettre au MJ d’exercer une certaine pression sur eux.<br>
			Ces deux aspects constituent d’excellentes sources d’idées pour un scénario ou une campagne : l’intrigue du scénario peut proposer un moyen de réaliser une ambition ou menacer les attaches des personnages, voire les deux en même temps. Ces deux aspects peuvent d’ailleurs être élaborés par le joueur et le MJ conjointement.
		</p>

		<p>Enfin, assurez-vous de bien connaître les ressources de PJ (matériel, pouvoirs, compétences, relations) afin d’éviter que le scénario ne soit court-circuité par LA capacité que vous n’aviez pas prévue ou oubliée.</p>

		<!-- Aparté création -->
		<div class="bg-grey-900 p-½ flow">
			<h4>Création des personnages</h4>

			<p>Petit aparté sur la création des personnages-joueurs. Deux possibilités se présentent : ou bien les PJ existent déjà et vous écrivez un scénario pour eux, ou bien ils ne sont pas encore créés.</p>

			<p>Dans ce dernier cas, indiquez à vos joueurs le type de PJ adaptés à votre scénario, voire le rôle qu’ils doivent jouer. Vous pouvez éventuellement donner le rôle d’un personnage clé de l’intrigue à un joueur. Cela aura pour effet d’impliquer au maximum ce personnage dans l’intrigue, mais attention à ce qu’il ne vole pas la vedette aux autres PJ.</p>

			<p>Pour assurer la cohésion du groupe, vous pouvez demander à vos joueurs de lier les personnages entre eux, soit par des liens de famille ou d’amitié de longue date, soit par des liens plus prosaïques (dette ou subordination).</p>

			<p>Les personnages doivent être intéressants (de par leur nature, leur background, leurs biens ou leur fonction). Encouragez vos joueurs à développer un background riche, autant à la création qu’au cours du jeu.</p>

			<p>En tant que MJ, créez un maximum de liens entre PJ et PNJ en cours de jeu.</p>
		</div>

	</details>

	<!-- Éléments de l’univers -->
	<details>
		<summary>
			<h3>Éléments de l’univers</h3>
		</summary>

		<p>Notez les éléments de l’univers de jeu exploitables pour le scénario, à relier si possible aux idées en vrac.</p>

		<p>Cela permet de donner au scénario une saveur particulière en accord avec celle de l’univers de jeu, et permettra aux joueurs (et aux personnages) d’améliorer leur connaissance de cet univers. D’ailleurs, vous pouvez faire apparaître des éléments iconiques de votre univers de jeu, même si ce n’est qu’en tant que figurant ou décor sans importance. Cela renforcera la présence du décor spécifique et la saveur de votre univers de jeu.</p>

		<p>Les PNJ importants de votre univers de jeu devraient aussi être détaillés (historique, secrets et intrigues, ambitions, attaches etc. – comme un PJ), même si vous ne prévoyez pas pour eux un rôle important dans votre histoire. D’une part, cela permettra de donner plus de profondeur au monde, d’autre part, cela vous permettra soit de complexifier l’intrigue du scénario en cours de rédaction, soit de poser des éléments précurseurs de scénarios futurs.</p>

		<p>Pensez également à des règles spécifiques qui vous paraissent intéressantes et que vous souhaitez tester.</p>
	</details>

	<!-- Ouvertures -->
	<details>
		<summary>
			<h3>Ouvertures</h3>
		</summary>

		<p>Pensez éventuellement à des éléments annonciateurs des scénarios à venir ou pouvant être utilisés pour donner une suite à votre scénario. Plus il y en a, plus l’écriture des scénarios suivants en sera facilitée.</p>
	</details>

</article>

<!-- Scénario -->
<article>
	<h2 style="background-color: var(--clr-s-500)">Scénario</h2>
	<p>C’est dans cette section que vous allez écrire votre scénario proprement dit en le découpant selon le schéma proposé ci-dessous. Écrire en style télégraphique est suffisant.</p>

	<!-- But du scénario -->
	<details>
		<summary>
			<h3>But du scénario</h3>
		</summary>
		<p>Commencez par le <b>but du scénario</b>. Cette partie sera probablement assez courte, mais est nécessaire pour garder une image mentale structurée du scénario.</p>
		<p>Même si les différentes étapes ne sont pas encore définies, il faudra avoir très tôt une idée de la scène finale du scénario.</p>
	</details>

	<!-- Contexte & causes -->
	<details>
		<summary>
			<h3>Contexte &amp; causes</h3>
		</summary>
		<p>Expliquer le pourquoi du comment de l’intrigue ainsi que le contexte dans lequel elle s’inscrit.</p>

		<p>Le contexte du scénario décrit la situation (politique, géographique, social, etc), l’histoire et les particularités qui ont permis l’émergence des causes de votre scénario.</p>

		<p>Les éléments les plus important de l’intrigue (PNJ, événements) doivent y trouver leur justification, et c’est également dans cette partie que l’on développe les motivations et les moyens de l’antagoniste.</p>

		<p>Il s’agit d’une partie très importante (la plus importante ?) car elle influe non seulement sur la cohérence et la crédibilité de votre scénario, mais aussi sur la complexité de l’intrigue que vous allez développer. Cette partie peut également être génératrice d’idées.</p>
	</details>

	<!-- Introduction -->
	<details>
		<summary>
			<h3>Introduction</h3>
		</summary>

		<p>
			Si besoin, faites le point sur la <b>situation de départ des PJ</b>. Où sont-ils au début du scénario ? Que font-ils ? La réponse à ces questions va avoir un impact sur la crédibilité de votre scénario et son introduction. Il est important que la situation initiale soit donc clairement définie au départ.
		</p>

		<p>L’<b>introduction</b> est une partie fondamentale de l’écriture du scénario. Elle va fournir les accroches, donner le ton de l’aventure, déterminer en partie la solidité de la motivation des personnages, donner des indices sur l’objectif du scénario et introduire certains PNJ importants. C’est un de deux points-clés (avec le paroxysme) dans l’écriture du scénario.</p>

		<p>Si les personnages font partie d’une organisation qui leur confie des missions, l’introduction est assez facile à concevoir. Vous pouvez éventuellement en profiter pour développer le background politique interne à l’organisation, les raisons du choix de l’équipe et la psychologie du ou des pourvoyeur(s) de mission.</p>

		<p>Dans le cas contraire, deux situations se présentent :</p>
		<ul>
			<li><b>Les PJ sont créés pour le scénario.</b> Ils doivent alors former un groupe cohérent, avec des raisons d’être ensemble et un passé ou une psychologie justifiant leur implication dans l’aventure.</li>
			<li><b>Les PJ existent déjà</b>. Il est possible d’utiliser leur passé commun. S’ils n’en ont pas, il faudra alors définir une raison pour laquelle les PJ sont ensembles.</li>
		</ul>

		<p>Pour la crédibilité du scénario, l’accroche ne doit pas paraître artificielle. Elle ne doit être ni trop grosse (sinon, les joueurs auront l’impression de ne pas avoir de choix), ni trop subtile (sous peine de voir les joueurs passer à côté). Elle doit intervenir assez rapidement après le début de la partie. Il en existe plusieurs types, qui peuvent d’ailleurs être utilisées conjointement.</p>

		<details><!-- Démarrages subtils -->
			<summary>
				<h4>Démarrages subtils</h4>
			</summary>

			<h5>Les personnages recherchent du travail</h5>
			<p>Ils peuvent consulter les annonces officielles (du crieur public au site internet) pour un travail légal ou être attentifs à ce qui se murmure dans les milieux appropriés pour un boulot plus « délicat ».</p>
			<p>Il peut y avoir plusieurs groupes intéressés par l’offre d’emploi et les personnages pourraient avoir à passer un entretien d’embauche ou une épreuve. Le risque est alors que les joueurs fassent de mauvais jets et que les personnages n’aient aucune chance vraisemblable d’être retenus.</p>
			<p>Trois options pour palier à cette possibilité :</p>
			<ul>
				<li>Les personnages sont les seuls en lice (il peut d’ailleurs y avoir une bonne raison à cela), ou leurs concurrents sont d’évidence un cran en-dessous.</li>
				<li>Un ancien employeur satisfait de leurs services les recontacte, ou les a recommandés à un commanditaire.</li>
				<li>Un intermédiaire bien placé s’est débrouillé pour leur obtenir le job.</li>
			</ul>

			<p class="mt-1">Évitez dans tous les cas le poncif de « l’employeur qui n’a jamais entendu parler des personnages, mais qui se dirige droit sur eux dans une auberge pour leur confier une mission secrète ».</p>

			<h5>Des indices vers l’aventure</h5>
			<p>Vous pouvez prévoir une série d’indices, disséminés subtilement et graduellement, pour les diriger vers l’aventure. Ces indices seront d’autant plus efficaces que vous saurez exploiter l’historique et le caractère des personnages, l’idéal étant qu’ils décident d’eux-mêmes de se lancer dans l’aventure. Cela fonctionne mieux si vous commencez à faire apparaître ces indices lors d’une aventure précédente.</p>

			<h5>Les personnages proposent leurs services</h5>
			<p>Cela peut fonctionner surtout si les PJ ont déjà une bonne réputation. Dans le cas contraire, il serait plus vraisemblable qu’ils se retrouvent à enquêter sur un vol de poulets ou un massif de fleurs sauvagement piétiné. Mais rien n’interdit qu’une enquête anodine ne débouche sur une conspiration mondiale …</p>

			<h5>Le pourvoyeur de mission</h5>
			<p>Même s’il ne s’agit pas d’un « jeu à mission » proprement dit, une mission peut leur être confiée par quelqu’un qui leur est proche (un supérieur, un ami ou collègue, un membre de la famille).</p>
		</details>

		<details><!-- Démarrages en mode sans échec -->
			<summary>
				<h4>Démarrages en mode sans échec</h4>
			</summary>
			<p>Les deux possibilités suivantes permettent de s’assurer que les joueurs ne passent pas à côté de l’aventure (du moins au début). Mais elles brident la liberté des joueurs et ne doivent pas être utilisées trop souvent.</p>
			<h5>Dans ta face</h5>
			<p>L’aventure peut leur tomber dessus sans crier gare (les personnages sont attaqués ou accusés injustement, par exemple).</p>
			<h5>In media res</h5>
			<p>L’introduction peut être réduite à un simple flash-back alors que les PJ se trouvent au cœur de l’action. Cette option permet de démarrer immédiatement.</p>
		</details>

		<details><!-- Accroches multiples -->
			<summary>
				<h4>Accroches multiples</h4>
			</summary>
			<p>Pour une plus grande efficacité, vous pouvez prévoir de multiples accroches.</p>
			<p>Elles peuvent mener vers des scénarios différents, les joueurs ayant alors une grande liberté de choix, au prix d’un gros travail pour le MJ qui devra alors avoir plusieurs scénarios prêts en permanence.</p>
			<p>Elles peuvent également mener au même scénario (après tout, il y a peu de chance que les joueurs s’en aperçoivent). Cela permet de vous assurer qu’ils mordront tôt ou tard à l’hameçon. Si vos joueurs ne sont pas du genre finaud, concevez une accroche qui les obligera à démarrer le scénario, tant pis pour la subtilité. Toujours avec ce même genre de joueurs, pensez également qu’ils pourraient réagir à l’accroche de manière tout à fait inattendue – trucider le PNJ qui tente de leur vendre un carte au trésor, au lieu de l’acheter, par exemple.</p>
		</details>

		<p class="mt-1">Il est préférable que les joueurs aient le sentiment d’entrer de plein gré dans l’aventure, au moins dans la majorité des cas. C’est pourquoi l’introduction doit non seulement être vraisemblable dans le monde de jeu, mais également exploiter les objectifs, motivations et background des personnages.</p>
		<p>Il est également important que l’introduction propose aux personnages un objectif explicite ou implicite de manière assez claire (ou au moins une partie de celui-ci, l’objectif réel pouvant être caché).</p>
		<p>Maintenez le rythme. Si le scénario s’enlise dès l’introduction, c’est de mauvais augure. C’est pourquoi il est préférable de préparer plusieurs accroches différentes.</p>


	</details>

	<!-- Développement -->
	<details>
		<summary>
			<h3>Développement du scénario</h3>
		</summary>
		<p>Le scénario doit avoir un but ultime (révélé rapidement ou par étapes) et proposer des objectifs intermédiaires clairs et réalisables qui mènent à son achèvement.</p>

		<!-- Le plan -->
		<details>
			<summary>
				<h4>Le plan</h4>
			</summary>

			<p>L’écriture de ce plan n’est pas nécessairement strictement chronologique. Si la structure de votre scénario est ouverte ou semi-ouverte, le plan peut être découpé par thème. Voir notamment le <i>Modèle insulaire</i>, dans la partie <i>Linéaire ou ouvert ? Structure semi-ouverte</i>.</p>

			<h5>Les actes</h5>

			<p>Découpez votre scénario en différents « actes ». Chaque acte doit avoir un objectif clair (au moins pour le MJ).</p>

			<p>Vous pouvez déjà noter « Acte 1, Acte 2, Acte 3 … ». Vous mettrez les titres quand vous aurez les idées claires. </p>

			<p>Un acte peut présenter des pistes vers des intrigues secondaires et quelques fausses pistes (2 ou 3).</p>

			<p>Il peut être intéressant de finir un acte sur un « mini-paroxysme », afin de moduler la tension en cours de partie et peut-être dévoiler un aspect de ce que sera le <i>paroxysme</i> final.</p>

			<p>Le dernier acte annonce le <b>paroxysme</b> du scénario, qui se déroule lors de sa dernière scène.</p>

			<h5>Les scènes</h5>
			<p>Un acte peut-être découpé en scènes, chaque scène correspondant à un environnement particulier. Une scène est une mini-aventure : on y trouve une accroche rapide qui mène à une situation et une ou plusieurs solutions. Les scènes ne doivent pas, généralement, être conçues de manière trop rigide, c’est-à-dire exigeant des actions très précises des joueurs ou être trop dépendantes des scènes précédentes pour bien fonctionner. Voir également ci-dessous le <i>format IARR</i>.</p>
		</details>

		<!-- Objectifs d’une scène -->
		<details>
			<summary>
				<h4>Objectif(s) d’une scène</h4>
			</summary>
			<p>Chaque scène doit avoir une (ou plusieurs) raisons d’être. En voici les principales :</p>
			<ul class="flow pl-1 ta-justify">

				<li><b>Augmenter la tension</b>, que cette tension soit psychologique (découverte de détails dévoilant peu à peu l’horrible vérité, ou plonger les personnages dans des circonstances étranges ou inquiétantes), physique (combat, pièges, le tout à un rythme soutenu) ou relationnelle (conflits entre personnage ou même conflit intérieur d’un personnage).</li>

				<li><b>Fournir des obstacles.</b> Prévoir des obstacles permet d’éviter la sensation de « se promener » dans le scénario. L’obstacle peut être physique (une porte gardée, des archives non ouvertes au public, un indice difficile à repérer) ou relationnel (un PNJ qui s’oppose aux objectifs des PJ). Cela peut aussi être des difficultés à découvrir des informations. Ces obstacles servent d’autant mieux le scénario s’ils sont totalement imprévus par les joueurs.</li>

				<li><b>Atteindre un objectif.</b> Ces scènes constituent un mini-paroxysme (trouver le suspect principal, vaincre le bras droit du Méchant). Elles peuvent permettre aux joueurs d’imaginer une partie du paroxysme, pour qu’ils en soient plus conscients lorsqu’il viendra. Elles orientent ou confirment les joueurs dans la bonne orientation et permettent de donner de la cohésion aux aventures longues.</li>

				<li><b>Dégager une ambiance.</b> Ces scènes permettent d’immerger les joueurs dans un monde indépendant et vivant, où personne n’est juste un « accessoire ». Elles sont souvent descriptives, soit par un récit direct du MJ, soit par l’intermédiaire d’un PNJ haut en couleur. Elles aident les joueurs à penser comme leur personnage et favorisent le roleplay. Elles peuvent également préparer les joueurs aux événements qui surviendront à l’apogée de l’histoire.</li>

				<li><b>Découvrir un indice / éclaircir un mystère.</b> Ce genre de scène fournit une pièce du puzzle de l’intrigue – sans nécessairement que les joueurs en aient conscience immédiatement. Elle permet de faire un pas vers la compréhension de l’intrigue.</li>

				<li><b>S’organiser.</b> Ces scènes sont centrées autour de l’organisation d’un voyage, d’un événement … L’organisation peut être matérielle et/ou humaine. C’est un moment d’échange entre joueurs qui peut donner au MJ un aperçu du point de vue des joueurs.</li>
			</ul>
		</details>

		<!-- Clarté d’une scène -->
		<details>
			<summary>
				<h4>Clarté d’une scène</h4>
			</summary>
			<p>Pour être jouée avec fluidité et efficacité, lorsque vous concevez votre scène, vous devez :</p>
			<ul>
				<li>Visualiser le décor</li>
				<li>Avoir une idée claire de l’atmosphère</li>
				<li>Avoir une idée claire des actions possibles des PJ</li>
				<li>Avoir des objectifs pour la séquence et des chemins clairs pour y arriver</li>
			</ul>
			<p>S’il vous manque un de ces éléments, la scène aura des chances d’être confuse et de manquer de reliefs.</p>
		</details>

		<!-- Éléments d’une scène (format IARR) -->
		<details>
			<summary>
				<h4>Le format IARR</h4>
			</summary>
			<p>Lorsque vous concevez votre scène, en plus de son ou ses objectif(s), pensez aux quatre éléments suivants :</p>
			<ul>
				<li><b>Introduction :</b> comment les PJ arrivent à cette scène, et ce qu’ils en perçoivent au départ.</li>
				<li><b>Action :</b> que peut-il se passer dans cette scène ? Quelle sera la réaction des PNJ si un combat éclate ? Comment réagiront-ils si les événements n’évoluent pas comme prévu ?</li>
				<li><b>Roleplaying :</b> comment les PNJ vont-ils réagir à la présence et aux actions des PJ ? Quelles informations peuvent-ils révéler ?</li>
				<li><b>Récompenses :</b> qu’est-ce que les PJ ont à gagner dans cette scène ? Même question pour les PNJ. Quelles seront les conséquences d’un échec ?</li>
			</ul>
			<p>Source : <a href="https://gnomestew.com/iarr-one-format-for-session-prep/">gnomestew.com</a></p>
		</details>

		<!-- Aller crescendo -->
		<details>
			<summary>
				<h4>Aller crescendo</h4>
			</summary>
			<p>Soyez conscient du niveau de tension au long du scénario. On peut distinguer deux types de tensions  :</p>
			<ul>
				<li>La <b>tension à court terme</b>, dont l’intensité doit fluctuer au long du scénario, sous peine d’habituer les joueurs à la tension et de perdre en efficacité. Les pics de tension à court terme doivent cependant être de plus en plus intenses.</li>
				<li>La <b>tension à long terme</b> doit suivre un crescendo tout au long du scénario, jusqu’au paroxysme. Elle reflète les circonstances et l’ambiance de chaque partie de l’aventure.</li>
			</ul>
			<p>Gardez la trace de ces deux niveaux de tension en les reliant l’un à l’autre.</p>
			<p>Les sources de tension possibles à <b>court terme</b> sont : le danger, un conflit, un temps limité, les conséquences désastreuses d’un échec (à conditions que les joueurs en aient conscience), des chances de succès très minces, des coups de théâtre (faux alliés, espions, traîtres), une fausse fin (le Méchant que l’on croyait mort ressurgit), des retournements de situation (un allié inattendu apparaît, ou les PJ se rendent compte qu’ils ont été manipulés depuis le début).</p>
			<p>Dans un acte, chaque événement porteur de tension immédiate devrait être plus intense que le précédent. La chute de la tension à court terme est possible après un mini-paroxysme ou par un passage à des événements moins tendus.</p>
			<p>Chaque mini-paroxysme doit créer plus de tension que le mini-paroxysme précédent, il faut donc commencer à un niveau de tension assez bas.</p>
			<p>La chute de la tension à long terme doit se faire seulement après le paroxysme final et jamais avant la fin du scénario. Le but d’avoir une tension à long terme est de ne pas « relâcher la tension » après avoir un acte.</p>
			<p>Associez la gestion de la tension à l’organigramme chronologique des événements pour associer les scènes importantes à de la tension, toujours croissante.</p>
			<img src="/assets/img/scenario-tension.png" class="mx-auto">
		</details>

		<!-- Règle des trois indices -->
		<details>
			<summary>
				<h4>La règle des 3 indices</h4>
			</summary>
			<p>Pour être sûr de permettre aux PJ d’avancer dans le scénario, l’idéal est de placer <b>trois indices pointant vers des étapes ultérieures</b>.</p>
			<p>Pour plus de subtilité, ces indices peuvent ne pas être donnés en même temps. Par contre, plusieurs indices pointant vers des étapes ultérieures différentes peuvent être donnés en même temps.</p>
			<p>
				<i>Exemple</i> : au cours de la scène A, les PJ découvrent trois indices. L’un pointe vers la scène B, l’autre vers la scène C et le dernier vers la scène D.<br>
				Au cours de la scène B, les PJ pourront trouver un indice pointant vers C et D.<br>
				Mais s’ils décident d’aller directement de A vers C, dans le cas d’un scénario non linéaire, ils pourront trouver en C un indice pointant vers B et un autre vers D.
			</p>

			<p>Ainsi, chaque scène comporte <b>trois indices menant vers d’autres scènes</b>. Et, dans le scénario, <b>chaque scène est pointée par trois indices</b> menant vers elle.</p>

			<p>Cette solution est plus subtile que de placer trois indice menant vers B lorsqu’on est en A. Elle st parfaitement adapté à la conception en îles (voir le paragraphe <i>Linéaire ou ouvert ?</i>)</p>

		</details>

		<!-- Scénario d’enquête policière -->
		<details>
			<summary>
				<h4>Scénario d’enquête policière</h4>
			</summary>
			<p>L’écriture de scénario de type enquête policière est un exercice particulier. Il y a un certain nombre de points qu’il faut avoir attentivement considérer lors de l’écriture d’un tel scénario.</p>
			<h5>Mobile du crime</h5>
			<p>Voir <i>Contexte &amp; causes</i>. Cela peut être un crime crapuleux, passionnel, en vue de gagner du pouvoir (éliminer un concurrent) ou des richesse (un héritage …), il peut être dû à un complot politique, à du fanatisme (pas seulement religieux), à un désir de vengeance (réparer un affront), à la jalousie, à la folie d’un tueur en série ou à une folie passagère (sous l’effet d’une substance). Il peut également ne pas y avoir de mobile, si le crime est la conséquence d’un « dérapage » (l’auteur ne prévoyait pas d’aller jusqu’au meurtre), d’un accident qui ressemble à un meurtre et dont l’auteur a pris la fuite ou d’une erreur sur la personne …</p>
			<h5>Mode opératoire</h5>
			<p>Le lieu et la manière choisis par le meurtrier pour commettre son acte.</p>
			<h5>Nature des indices</h5>
			<p>Un indice doit contribuer à la découverte d’une information portant sur l’un de ces 4 sujets : l’identité du meurtrier, son mode opératoire, le mobile du crime et le lieu du crime.</p>
			<ul class="flow">
				<li><b>Indices biologiques :</b> fluides corporels, poils, bout d’ongles ou de peau. En plus de leur nature, leur présence, leur localisation (sur la victime, dans le décor) ou leur absence peut fournir des renseignements.</li>
				<li><b>Indices externes :</b> objets (ayant servis avant, pendant ou après le meurtre), absence ou déplacement suspect d’un objet.<br>
					Traces (pas, pneu, corps traîné, effraction, utilisation d’une échelle, etc.) et résidus inorganiques (terre, sable) sur la victime ou dans le décor.</li>
				<li><b>Indices invisibles :</b> ADN, empreintes digitales, taches de sang nettoyées, traces chimiques (poudre, drogues, médicament ou poison).</li>
				<li><b>Indices médicaux-légaux :</b> forme des blessures, dégâts internes, substances trouvées dans le corps, poumons vides d’eau d’un faux noyé, état de décomposition, marques de coups ou de strangulation, absence de saignement d’une blessure (infligée post-mortem).</li>
				<li><b>Signature :</b> courante chez les tueurs en série. C’est la mise en scène de leur acte ou la présence d’un objet, d’une marque ou d’un mode opératoire identique pour chaque crime.</li>
			</ul>
			<h5>Répétition des indices</h5>
			<p>Si les PJ doivent absolument découvrir un fait ou comprendre un élément, il apparaît alors un « goulet d’étranglement » dans votre scénario. S’ils n’y arrivent pas, votre scénario tombe à l’eau. Il est donc particulièrement important d’utiliser la <b>règle des trois indices</b>.</p>
			<h5>Les suspects et leurs alibis</h5>
			<p>Il est conseillé de créer de 3 à 5 coupables potentiels avec un nom, une histoire et une personnalité bien définies. Ils doivent avoir des alibis étudiés qui puissent pour certains enrichir l’enquête (mener les personnages vers de fausses pistes, comporter une faille qui n’est pas évidente à détecter de prime abord,…)</p>
		</details>

		<!-- Conseils divers -->
		<details>
			<summary>
				<h4>Conseils divers</h4>
			</summary>
			<p>Pour chaque scène, posez vous les questions suivantes :</p>
			<ul>
				<li>Qu’apporte-t-elle au scénario ?</li>
				<li>Comment la rendre plus efficace ?</li>
				<li>Comment les joueurs peuvent-ils la détourner complètement ?</li>
			</ul>

			<p>Il peut être utile d’<b>insérer des détails</b> « sans importance » dans une scène, ou de disperser quelques indices sur ce qui se passe ailleurs. Ces détails pourront ouvrir de nouvelles voies dans un autre scénario ou permettre aux joueurs de mieux accepter un rebondissement ou une révélation, qui paraîtra alors moins arbitraire.</p>
			<p>Si vous avez des joueurs qui aiment bourriner, ayez en tête qu’un combat pourra éclater à n’importe quel moment, même si vous avez prévu des négociations avec des ennemis bien plus puissants. Donnez des indices qui montrent que le combat tournerait mal si les PJ décident de foncer dans le tas – s’ils le font, ils n’auront qu’à en assumer les conséquences.</p>
			<p>Il peut également être utile de prévoir des <b>textes descriptifs</b> bien rédigés destinés à être lus à certains moments clés du scénario. Un discours préparé aura en général beaucoup plus d’impact qu’une description improvisée, s’il est à la fois court et évocateur. Toutefois, de longues descriptions peuvent lasser les joueurs, soyez bref et vivant, ayez bien les images en tête et décrivez ensuite avec vivacité, en parsemant vos descriptions dans la scène.</p>
			<p>De manière générale, imposez le plus souvent un rythme intense.</p>
		</details>

		<!-- Intrigues secondaires et fausses pistes -->
		<details>
			<summary>
				<h4>Intrigues secondaires et fausses pistes</h4>
			</summary>
			<p>Les <b>intrigues secondaires</b> (avec ou sans impact sur la trame principale) servent à briser la linéarité du scénario, à enrichir le décor et à donner un sentiment d’accomplissement, particulièrement dans un scénario long, du fait qu’elles sont plus rapides à résoudre. Elles doivent tout de même permettre de revenir rapidement à l’intrigue principale, pour ne pas en perdre le fil. Dans tous les cas, les intrigues secondaires doivent être résolues avant le paroxysme de l’intrigue principale.</p>
			<p>Les <b>fausses pistes</b> permettent également de donner de la profondeur au décor et permettent aux joueurs de ressentir une certaine liberté. Elles devraient quand même permettre de gagner quelque chose, ne serait-ce qu’une information qui pourra être utile dans un scénario ultérieur.</p>
			<p>Enfin, ces fausses pistes et intrigues secondaires permettent de détourner l’attention des joueurs des problèmes auxquels vous ne souhaitez pas qu’ils s’intéressent dans l’immédiat et ouvre davantage le scénario.</p>
		</details>

		<!-- Structure ternaire -->
		<details>
			<summary>
				<h4>Structure ternaire</h4>
			</summary>
			<p>Très utilisée dans les romans et les films  : <b>tout ce qui est important se décompose en trois parties</b>. Découper votre scénario en trois actes de 3 scènes chacun.</p>
			<p>Vous voulez attirer l’attention des PJ sur un PNJ important ? Faite-le apparaître trois fois. Vous voulez souligner l’importance d’un lieu ? Placez-y trois scènes. Vous voulez donner des indices sur un rebondissement à venir, sans que les joueurs le trouvent tiré du chapeau ? Placer deux indices avant la troisième étape qui est le retournement de situation en lui-même.</p>
			<p>Placez ces apparitions, scènes ou indices à intervalles réguliers dans votre scénario. Si vous avez prévu un retournement de situation lors du paroxysme à la fin de votre troisième acte, glissez un indice à la fin du premier acte, et un autre au cours du deuxième acte.</p>
			<p>La gestion de la tension à court terme doit suivre le même schéma. Faites-la monter pendant 3 scènes, puis à la fin du chapitre, créer la rupture (mini-paroxysme).</p>
			<p>Il n’est pas toujours possible, ni souhaitable de respecter cette structure à la lettre. Cela rend le déroulement de l’intrigue prévisible et ce n’est tout simplement pas possible lors d’un scénario ouvert. Néanmoins, lorsque vous le pouvez et pour des éléments importants de votre scénario, utiliser la structure ternaire leur donnera plus d’impact et provoquera un intérêt plus grand de la part des joueurs.</p>
		</details>

	</details>

	<!-- Paroxysme et épilogue -->
	<details>
		<summary>
			<h3>Paroxysme</h3>
		</summary>
		<p>Un scénario <i>doit</i> se terminer par un paroxysme. C’est la séquence <b>la plus importante du scénario</b>. Elle doit donc être traitée avec plus de détails que n’importe quel autre élément de l’aventure. C’est elle qui va le plus contribuer aux souvenirs qu’auront vos joueurs du scénario.</p>
		<p>Le paroxysme <b>doit</b> exister. Même si les joueurs ont manqué une partie de l’aventure, ils doivent parvenir jusqu’au paroxysme. Celui-ci constitue l’apogée de l’action et de l’émotion et amène à la conclusion du scénario. Il doit s’agir d’un feu d’artifice mêlant grand spectacle, émotions à leur comble et enjeux décisifs.</p>
		<p>Le paroxysme est la résolution (au sens musical, et non mathématique) logique et cohérente, de l’accumulation naturelle de la tension et de l’excitation générées par le scénario. Il prend la forme d’un choix (clair, mais pas forcément simple) et/ou d’une tâche à accomplir et doit être plus qu’un simple combat contre le « boss de fin de niveau » : il doit être original. S’il y a un combat final, le paroxysme doit créer une ambiguïté morale à propos de ce combat, comme par exemple l’obligation de sacrifier des innocents pour éliminer le Grand Méchant. Le choix qu’il propose ne doit pas être simple ou évident. Pensez aux solutions « faciles » de votre scénario et faites en sorte de les éliminer. Si l’intrigue implique un paroxysme prévisible, arrangez-vous pour qu’une ou plusieurs des actions prévisibles ne soient pas réalisables au moment du paroxysme : rendez leur plan inopérant, surtout s’il est relativement banal.</p>

		<p>Enfin, la résolution du paroxysme ne doit pas reposer sur un simple jet de dés. Il vaut mieux prévoir des solutions de rattrapage en cas de poisse, sous peine de frustrer les joueurs.</p>

	</details>

	<!-- Épilogue -->
	<details>
		<summary>
			<h3>Épilogue</h3>
		</summary>

		<p>Après le paroxysme vient l’épilogue. Celui-ci doit être bref et ne comporter que quelques actions ordinaires, pour ne pas perdre l’intensité du paroxysme. Vous pouvez également prévoir une scène ouvrant de nouvelles perspectives qui annonce le prochain scénario en proposant au moins deux pistes aux joueurs qui mèneront vers des scénarios distincts. Vos joueurs ne s’en sentiront que plus libres de choisir le destin de leur personnage.</p>

		<p>Lors d’un jeu en campagne, il peut être utile de prévoir une séance complète de débriefing, de gestion (revente d’objets, achat d’équipement, objectifs personnels secondaires…) et de « mise à jour » des personnages (amélioration, montée de niveau).</p>
	</details>

</article>

<!-- Annexes -->
<article>
	<h2 style="background-color: var(--clr-t-500)">Annexes</h2>

	<p>Dans cette section, vous noterez toutes les informations « statiques », c’est-à-dire celles dont vous pourrez avoir besoin à différents moments du scénario.</p>

	<!-- Généralités -->
	<details>
		<summary>
			<h3>Généralités</h3>
		</summary>
		<p>Les PNJ (et créatures), les lieux et, si besoin, la chronologie forment l’essentiel des annexes, mais elles ne s’y limitent pas. Un objet, un événement passé, une organisation, une famille, une coutume ou tout autre élément de background peut aussi y avoir son entrée.</p>
		<p>Pour savoir si une information va dans une scène ou dans les annexes, demandez-vous si elle reste vraie à n’importe quel moment du scénario. Si c’est le cas (les propriétés d’un artefact, la hiérarchie d’une guilde, les règles d’une malédiction), elle a sa place en annexe. Si elle dépend du moment (la présence d’un PNJ, un événement, une trace laissée par l’intrigue, un indice), elle reste dans la scène.</p>
		<p>Ce n’est pas une règle absolue : deux lignes sur un lieu visité une seule fois peuvent très bien rester dans la scène. Quoi qu’il en soit, notez chaque information à un seul endroit et renvoyez-y ailleurs.</p>
		<p>Ces annexes permettent de clarifier l'élaboration du scénario, de faciliter la recherche d’informations au cours du jeu et le recyclage de ces éléments dans d’autres scénarios. N’hésitez pas à piocher dans les aides de jeu professionnelles ou dans d’autres scénarios.</p>
	</details>

	<!-- PNJ -->
	<details>
		<summary>
			<h3>PNJ</h3>
		</summary>
		<p>Pour chaque PNJ ou monstre, noter son nom, sa description et un court résumé de sa fonction, ses objectifs et sa personnalité et éventuellement des objets ou informations importants qu’il détient.</p>
		<p>La description minimale pour un PNJ secondaire est sa stature (petit ou grand, maigre ou gros, etc), son équipement (même si cela se résume à quelques haillons) ainsi que l’impression générale qu’il dégage (un air de fouine, calme ou agité, etc).</p>
		<p>Il peut être utile de préparer quelques PNJ « génériques » (aubergiste, marchand, etc) ainsi qu’une liste de noms et d’adresses, au cas où.</p>
	</details>

	<!-- Lieu -->
	<details>
		<summary>
			<h3>Lieux</h3>
		</summary>
		<p>Pour chaque lieu important où les PJ sont susceptibles de se rendre préparer un bref descriptif (architecture, ambiance, localisation) ainsi que son rôle dans l’histoire (rencontre, objets ou information qu’il contient).</p>
		<p>Comme pour les PNJ, vous pouvez préparer quelques lieux génériques (auberge, port, château du seigneur local), bien que cela demande beaucoup de travail, travail qui pourra toutefois être réutilisé plus tard.</p>
	</details>

	<!-- Chronologie -->
	<details>
		<summary>
			<h3>Chronologie</h3>
		</summary>
		<p>Il est parfois plus clair de noter sur un organigramme chronologique les événements du scénario, pour suivre les actions complexes de plusieurs PNJ. Cette chronologie ne doit pas nécessairement être rigide. Il est parfois suffisant de dresser la liste des événements dans l’ordre chronologique probable sans préciser de dates. Cela permet de visualiser l’enchaînement logique des événements afin d’y détecter une éventuelle faille, tout en disposant de la souplesse nécessaire pour servir l’histoire : gérer les variations de tension, pénaliser des joueurs trop lents, les remettre sur les rails.</p>
		<p>Cet organigramme peut être étoffé au fur et à mesure du jeu (surtout en campagne).</p>
		<p>On peut y ajouter, en cours de jeu, les actions des PJ.</p>
	</details>

</article>

<!-- Conseils divers -->
<article>
	<h2>Conseils divers</h2>

	<!-- <hr>
	<p>Comme le scénario ne se déroulera pas comme prévu, on y ajoutera au fur et à mesure, des notes sur ce qu’ont effectivement fait les joueurs.</p>

	<p><b>Pendant le jeu</b>, noter les déroulements des actions, les questions qui surgissent, les points à détailler pour la prochaine fois.</p>

	<hr> -->

	<!-- En cours de jeu -->
	<details>
		<summary>
			<h3>En cours de jeu</h3>
		</summary>

		<p>Bien doser les périodes apparemment infructueuses et les succès. Au besoin, glisser un intermède où il y aura de l’action.</p>

		<p>Mieux vaut quelques combats intenses qu’une suite d’escarmouches sans risques.</p>

		<p>Garder un intermède sous le coude pour rattraper la sauce si le scénario part en sucette (par l’action des joueurs ou à cause d’une erreur conceptuelle) ou faire diversion en cas de problème.</p>

		<p>Écouter les suppositions des joueurs. Utiliser les hypothèses les plus intéressantes.</p>

		<p><b>Prenez des notes.</b> Noter les déroulements effectifs des actions des PJ et PNJ, les questions qui surgissent, les points à détailler pour la prochaine fois.</p>

	</details>

	<!-- Préparer le scénario suivant -->
	<details>
		<summary>
			<h3>Pour préparer le scénario suivant</h3>
		</summary>
		<p>Préparez l’introduction de 2 ou 3 scénarios différents. Ainsi, à la fin d’un scénario, vous pourrez proposer à vos joueurs plusieurs pistes vers lesquelles s’orienter.</p>
		<p>Réutilisez des éléments du scénario pour les prochains que vous écrirez. Vous réutiliserez des éléments déjà rencontrés pour donner aux joueurs une impression de profondeur du monde ; et pour vous-même, cela vous épargnera du travail.</p>
	</details>

	<!-- Illustration et musique -->
	<details>
		<summary>
			<h3>Illustrations et musique</h3>
		</summary>
		<p>Préparer des illustrations et une ambiance sonore (bruitage et/ou musique).</p>
		<p>Pour ce qui est de la bande sonore, <a href="https://environment.ambient-mixer.com/" target="_blank">Ambient-mixer</a> permet de mixer plusieurs pistes (bruitages et/ou musique). Créez une ou plusieurs listes de lecture pour démarrer rapidement la lecture d’une série de morceaux préalablement choisis.</p>
	</details>

	<!-- Écrire une campagne -->
	<details>
		<summary>
			<h3>Et en campagne ?</h3>
		</summary>
		<p>Reprenez l’organisation suggérée pour un scénario unique, mais cette fois, chaque acte est un scénario complet.</p>
		<p>Vous allez donc avoir la structure suivante sur votre document :</p>

		<div class="border p-½ flow">
			<h4>Titre de la campagne</h4>
			<p>But de la campagne</p>
			<p>Contexte et causes de la campagne
			<p class="fw-700" style="margin-bottom: 0">Scénario 1</p>
			<ul>
				<li>But du scénario</li>
				<li>Contexte &amp; causes</li>
				<li>Déroulement du scénario (actes &amp; scènes)</li>
				<li>Annexes du scénario</li>
			</ul>
			<p class="fw-700">Scénario 2</p>
			<ul>
				<li>(…)</li>
			</ul>
			<p>Annexes de la campagne</p>
		</div>
	</details>

	<p class="mt-2">
		<b>Prochaines mises à jour :</b>
		<a href="http://goblinpunch.blogspot.fr/2015/07/the-5-types-of-ethical-dilemmas.html" target="_blank">The Five type of ethical dilemna</a> ;
	</p>

</article>

<!-- <script type="module" src="/scripts/scenario-generator.js" defer></script> -->
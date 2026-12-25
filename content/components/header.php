<?php
use App\Repository\CharacterRepository;

global $pages_data;
$character_repo = new CharacterRepository;
$characters_list = $character_repo->getCharactersFromUser($_SESSION["id"], with_name: true);

// session expirée : le joueur est prévenu une seule fois (main.js) ; la page 404 a son propre message et conserve le marqueur
$show_session_expired = !empty($_SESSION["session-expired"]) && $page->name !== "404-error";
if ($show_session_expired) unset($_SESSION["session-expired"]);

$body_class = $page->bodyClass;
$body_class .=  $page->displayStyle !== "normal" ? (" " . $page->displayStyle) : "";
?>

<!DOCTYPE html>
<html lang="fr" data-preset="<?= $page->displayMode ?>" data-mode="<?= $page->displayMode ?>" data-theme="<?= $page->displayTheme ?>">
<head>
	<meta charset="utf-8">
	<meta name="google-site-verification" content="Yap48CUfjcjJnXZufVRoH0B0KB5-_UXQArZJiRkn_Qs">
	<meta name="viewport" content="initial-scale=1.0, user-scalable=yes">
	<meta name="description" content="<?= $page->description ?>">
	 <script>
        // résolution immédiate du mode "auto" pour éviter un flash au chargement (cf. applyColorScheme)
        const html = document.documentElement;
        if (html.dataset.preset === "auto") html.dataset.mode = matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
    </script>
	<link rel="stylesheet" href="/styles.min.css?v=<?= VERSION ?>">

	<link rel="shortcut icon" href="/assets/img/favicon.ico">
	<title><?= $page->titleTab ?></title>

	<?php if ($_SESSION["Statut"] < 3) echo "<style>.admin:not(.user-{$_SESSION['id']}) {display: none !important}</style>" ?>

	<link rel="canonical" href="<?= $page->canonical ?>">
	<meta property="og:title" content="<?= $page->titleTab ?>">
	<meta property="og:type" content="Website">
	<meta property="og:url" content="<?= $page->canonical ?>">
	<meta property="og:description" content="<?= $page->description ?>">
	<meta property="og:image" content="https://jdr.pichegru.net/assets/img/dices.png">

	<script type="module" src="/scripts/main<?= PRODUCTION ? ".min" : "" ?>.js?v=<?= VERSION ?>" defer></script>
</head>

<body class="<?= $body_class ?>">

	<header class="main-header">

		<div class="titles-wrapper flex-s gap-1">
			<a href="/" title="Accueil"><img src="/assets/img/favicon.ico" width="64" height="64"></a>
			<div>
				<p class="fs-700 fw-700 ff-accent">SLURP</p>
				<?php if ($page->file === "wiki-page"): ?>
					<p class="fs-600 fw-700 ff-accent"><?= $page->titleTab ?></p>
				<?php else : ?>
					<h1><?= $page->titleH1 ?></h1>
				<?php endif ?>
			</div>
		</div>

		<!-- login et bouton connexion/déconnexion -->
		<div id="login-element" <?= DB_ACTIVE ? "" : "hidden" ?> data-id="<?= $_SESSION["id"] ?>" data-status="<?= $_SESSION["Statut"] ?>" <?= $show_session_expired ? "data-session-expired" : "" ?>>

			<div class="flex-s gap-½ ai-center jc-center fs-500">
				<?php if ($_SESSION["Statut"]) { ?>
					<b><a href="/mon-compte" title="Mon compte"><?= $_SESSION['login']; ?></a></b>
				<?php } else { ?>
					<b>Se connecter</b>
				<?php } ?>
				<button id="connection-btn" class="nude ff-fas" data-state="<?= $_SESSION["Statut"] ?>" title="<?= $_SESSION["Statut"] ? "Se déconnecter" : "Se connecter" ?>">
					<?= $_SESSION["Statut"] ? "&#xf08b;" : "&#xf023;" ?>
				</button>
			</div>

			<?php if ($page->name === "table-jeu"): ?>
				<button class='ff-fas btn-primary btn-square mt-½ mx-auto' data-role='open-dialog' data-dialog-name='widgets-help'>
					&#xf085;
				</button>
			<?php endif; ?>

			<dialog id="connexion-dialog" style="max-width: 300px;">
				<button class="ff-fas" data-role="close-modal">&#xf00d;</button>
				<form method="post" action="/submit/log-in" class="grid gap-1">
					<input type="text" name="login" placeholder="Nom d’utilisateur" required>
					<input type="password" name="password" placeholder="Mot de passe" required>
					<input hidden name="token" value="<?= $_SESSION["token"] ?>">
					<input hidden name="redirect-url" value="<?= $_SERVER['REQUEST_URI'] ?>">
					<button class="mx-auto">Connexion</button>
				</form>
			</dialog>

			<?php if ($_SESSION["attempt"] && $_SESSION["attempt"] < 3) { ?>
				<p class="ta-center">Login/password erronés</p>
			<?php } elseif ($_SESSION["attempt"] >= 3) { ?>
				<p class="ta-center">Vous êtes banni&nbsp;!</p>
			<?php } ?>

		</div>

		<button id="show-nav-on-mobile" class="nude fs-600 fw-600 ff-fas text-shadow">&#xf0c9;</button>

		<nav>
			<ul>
				<li>
					<h4>Règles</h4>
					<ul class="sub-menu" style="--height: 20rem;">
						<li><a href="/personnages"><?= $pages_data['personnages']["title"] ?></a></li>
						<li><a href="/avdesav-comp-sorts"><?= $pages_data['avdesav-comp-sorts']["title"] ?></a></li>
						<li><a href="/armes-armures"><?= $pages_data['armes-armures']["title"] ?></a></li>
						<li><a href="/bases-systeme"><?= $pages_data['bases-systeme']["title"] ?></a></li>
						<li><a href="/combat"><?= $pages_data['combat']["title"] ?></a></li>
						<li><a href="/blessures-dangers"><?= $pages_data['blessures-dangers']["title"] ?></a></li>
						<li><a href="/magie"><?= $pages_data['magie']["title"] ?></a></li>
						<li><a href="/animaux"><?= $pages_data['animaux']["title"] ?></a></li>
						<li><a href="/psioniques"><?= $pages_data['psioniques']["title"] ?> (&beta;)</a></li>
						<li><a href="/vehicules"><?= $pages_data['vehicules']["title"] ?> (&beta;)</a></li>
						<li><a href="/high-tech"><?= $pages_data['high-tech']["title"] ?> (&beta;)</a></li>
					</ul>
				</li>
				<li>
					<h4>Univers</h4>
					<ul class="sub-menu">
						<li><a href="/adapted-dungeons-dragons"><?= $pages_data['adapted-dungeons-dragons']["title"] ?></a></li>
						<li><a href="/in-nomine"><?= $pages_data['in-nomine']["title"] ?></a></li>
						<li><a href="/cthulhu"><?= $pages_data['cthulhu']["title"] ?></a></li>
						<li><a href="/ombres-esteren"><?= $pages_data['ombres-esteren']["title"] ?></a></li>
					</ul>
				</li>
				<li>
					<h4>Wikis</h4>
					<ul class="sub-menu">
						<li><a href="/wiki/paorn">Paorn</a></li>
						<li><a href="/wiki/moyen-age">Moyen Âge</a></li>
					</ul>
				</li>
				<li>
					<h4>Aides de jeu</h4>
					<ul class="sub-menu" style="--height: 13rem;">
						<li><a href="/ecrire-scenario"><?= $pages_data['ecrire-scenario']["title"] ?></a></li>
						<li><a href="/bibliotheque-liens"><?= $pages_data['bibliotheque-liens']["title"] ?></a></li>
						<li><a href="/concevoir-personnage"><?= $pages_data['concevoir-personnage']["title"] ?></a></li>
						<li><a href="/vocabulaire-relief"><?= $pages_data['vocabulaire-relief']["title"] ?></a></li>
						<li><a href="/qualite-jeu"><?= $pages_data['qualite-jeu']["title"] ?></a></li>
						<li><a href="/documentation-ia"><?= $pages_data['documentation-ia']["title"] ?></a></li>
						<?php if ($_SESSION['Statut'] >= 3) { ?> <li><a href="/test">Test</a></li> <?php } ?>
					</ul>
				</li>
				<?php if ($_SESSION['Statut']): ?>
					<li>
						<h4>Mes personnages</h4>
						<ul class="sub-menu">
							<?php if (count($characters_list)): ?>
								<?php foreach ($characters_list as $character) { ?>
									<li><a href="/personnage-fiche?perso=<?= $character['id'] ?>"><?= $character['Nom'] ?></a></li>
								<?php } ?>
							<?php else: ?>
								<li><i>Vous n’avez pas de personnage actif</i></li>
							<?php endif ?>
						</ul>
					</li>
				<?php endif ?>
				<?php if ($_SESSION['Statut'] >= 2) { ?>
					<li>
						<h4><a href="/gestionnaire-mj"><?= $pages_data['gestionnaire-mj']["title"] ?></a></h4>
					</li>
				<?php } ?>
				<li>
					<h4><a href="/table-jeu"><?= $pages_data['table-jeu']["title"] ?></a></h4>
				</li>
			</ul>

		</nav>

	</header>
<?php
// Page autonome (sans en-tête, menu ni pied de page), appelée par QuestionnaireController::show()
use App\Controller\QuestionnaireController;

$data = $questionnaire->data;
$portrait = $questionnaire->getPortraitSrc();
$h = fn($text) => htmlspecialchars((string) $text);
?>
<!DOCTYPE html>
<html lang="fr" data-preset="auto" data-mode="auto">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="robots" content="noindex, nofollow">
	<script>
		document.documentElement.dataset.mode = matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
	</script>
	<link rel="stylesheet" href="/styles.min.css?v=<?= VERSION ?>">
	<link rel="shortcut icon" href="/assets/img/favicon.ico">
	<title><?= $h($data["titre"]) ?> – Questionnaire</title>
	<script type="module" src="/scripts/questionnaire-pj.js?v=<?= VERSION ?>"></script>
</head>

<body class="questionnaire-pj">
	<main class="flow">

		<h1><?= $h($data["titre"]) ?></h1>
		<div class="flex-m gap-1">
			<div class="fl-1 flow">
				<?php foreach ($data["intro"] ?? [] as $paragraph): ?>
					<p><?= $h($paragraph) ?></p>
				<?php endforeach ?>
			</div>
			<?php if ($portrait): ?>
				<figure class="fl-1"><img class="portrait" src="<?= $h($portrait) ?>" alt="Portrait de <?= $h($data["titre"]) ?>"></figure>
			<?php endif ?>
		</div>

		<?php if (!empty($data["autres-pj"])): ?>
			<h2>Les autres personnages du groupe</h2>
			<?php foreach ($data["autres-pj"] as $other_pc): ?>
				<p><b><?= $h($other_pc["nom"]) ?></b> – <?= $h($other_pc["texte"]) ?></p>
			<?php endforeach ?>
		<?php endif ?>

		<div class="instructions flow">
			<p>Pas besoin de connaître les règles du jeu ni l’univers. Choisis les réponses qui te plaisent, ajoute un détail ou invente les tiennes. Tu peux laisser une question vide.</p>
			<p>L’étoile <b class="star">★</b> signale les réponses les plus probables pour ce personnage. Les autres restent possibles.</p>
			<p>Tes réponses sont conservées dans ce navigateur au fur et à mesure : tu peux t’arrêter et reprendre plus tard.</p>
		</div>

		<noscript><p class="clr-invalid"><b>Active JavaScript pour pouvoir envoyer tes réponses.</b></p></noscript>

		<p id="version-notice" class="clr-invalid" hidden><b>Le questionnaire a été modifié depuis ta dernière visite. Tes réponses précédentes ne correspondent plus : merci de le remplir à nouveau.</b></p>

		<form id="questionnaire-form" class="flow" method="post" action="/submit/questionnaire-pj" autocomplete="off">
			<input type="hidden" name="nom" value="<?= $h($questionnaire->name) ?>">
			<input type="hidden" name="version" value="<?= $questionnaire->getVersion() ?>">
			<div class="visually-hidden" aria-hidden="true">
				<label>Ne pas remplir <input type="text" name="site-web" tabindex="-1" autocomplete="off"></label>
			</div>

			<?php foreach ($data["sections"] as $section): ?>
				<h2><?= $h($section["titre"]) ?></h2>
				<?php if (!empty($section["intro"])): ?><p><?= $h($section["intro"]) ?></p><?php endif ?>

				<?php foreach ($section["questions"] as $question):
					$title = $h($question["id"] . ". " . $question["texte"]);
					$field = "r[" . $h($question["id"]) . "]";
					$max = $question["max"] ?? 0;
					$other = $question["type"] === "texte" ? "long" : ($question["autre"] ?? "court");
					$other_label = $question["type"] === "texte" ? "Ta réponse" : "Autre réponse ou précision";
				?>
					<?php if ($question["type"] === "titre"): ?>
						<h3><?= $title ?></h3>
					<?php else: ?>
						<fieldset <?= $max ? "data-max='" . (int) $max . "'" : "" ?>>
							<legend><?= $title ?></legend>
							<?php if ($question["type"] === "checkbox"): ?>
								<p class="hint"><?= $max ? "$max réponses au maximum" : "Plusieurs réponses possibles" ?></p>
							<?php endif ?>

							<?php foreach ($question["options"] ?? [] as $index => $option): ?>
								<label class="option">
									<input type="<?= $question["type"] === "radio" ? "radio" : "checkbox" ?>" name="<?= $field ?>[choix][]" value="<?= QuestionnaireController::letter($index) ?>">
									<span><?= $h($option["texte"]) ?><?php if (!empty($option["probable"])): ?> <b class="star" title="Réponse probable">★</b><?php endif ?></span>
								</label>
							<?php endforeach ?>

							<?php if ($question["type"] === "radio"): ?>
								<button type="button" class="nude" data-role="clear-choice">Effacer mon choix</button>
							<?php endif ?>

							<?php if ($other === "long"): ?>
								<textarea name="<?= $field ?>[autre]" maxlength="<?= QuestionnaireController::TEXT_MAX_LENGTH ?>" placeholder="<?= $other_label ?>" aria-label="<?= $other_label ?>"></textarea>
							<?php elseif ($other): ?>
								<input type="text" name="<?= $field ?>[autre]" maxlength="<?= QuestionnaireController::TEXT_MAX_LENGTH ?>" placeholder="<?= $other_label ?>" aria-label="<?= $other_label ?>">
							<?php endif ?>
						</fieldset>
					<?php endif ?>
				<?php endforeach ?>
			<?php endforeach ?>

			<button class="btn-primary mx-auto">Envoyer mes réponses</button>
			<p id="submit-status" role="status"></p>
		</form>

	</main>
</body>

</html>

<?php

use App\Entity\AvDesav;
use App\Entity\Skill;
//use App\Entity\Spell;
use App\Repository\SkillRepository;
use App\Repository\SpellRepository;
use App\Repository\AvDesavRepository;
use App\Repository\CollegeRepository;

$avdesav_repo = new AvDesavRepository;
$skills_repo = new SkillRepository;
$colleges_repo = new CollegeRepository;
$spells_repo = new SpellRepository;

$affichage = $_POST["affichage"] ?? "categorie";
?>

<!-- Filtres -->
<article class="as-start" data-morphdom="ignore">

	<!-- formulaire de sélection -->
	<form action="avdesav-comp-sorts" data-role="filter-form">
		<p class="fw-700">Affichage</p>
		<div class="flex-s gap-1 mt-½">
			<label class="btn btn-primary fl-1 ta-center">
				<input type="radio" name="affichage" value="categorie" <?= $affichage == "categorie" ? "checked" : "" ?>>
				Catégories
			</label>
			<label class="btn btn-primary fl-1 ta-center">
				<input type="radio" name="affichage" value="alpha" <?= $affichage == "alpha" ? "checked" : "" ?>>
				Alphabétique
			</label>
		</div>
		<p class="mt-½">L’affichage par catégories permet l’accès aux règles générales sur certaines catégories d’avantages &amp; désavantages, compétences et sorts.</p>

		<div class="mt-1">
			<p class="fw-700">Sorts à afficher</p>
			<div class="flex-s mt-½ gap-½" data-role="spell-filter">
				<input type="text" data-role="range-filter" style="width: 7ch;" class="ta-center watched" placeholder="1-5" value="1-5" pattern="\d(-\d)*">
				<label class="btn btn-primary">
					<input type="checkbox" checked data-role="origin-selector" value="RdB"> RdB
				</label>
				<label class="btn btn-primary">
					<input type="checkbox" checked data-role="origin-selector" value="nouveau"> Nouveaux
				</label>
				<label class="btn btn-primary">
					<input type="checkbox" checked data-role="origin-selector" value="ADD"> AD&amp;D
				</label>
			</div>
		</div>
		<div class="mt-1">
			<p class="fw-700">Recherche par mots-clés</p>
			<input type="text" name="keyword" class="full-width" placeholder="Entrez des mots-clés">
		</div>
	</form>

	<hr>

	<h4>Caractéristiques des sorts</h4>
	<p>
		<i>Classe</i> par défaut : régulier<br>
		<i>Temps nécessaire</i> par défaut : rapide
	</p>
	<?php include "content/components/table-spell-data.php"; ?>

	<p>Voir le chapitre <a href="/magie">Magie</a> pour plus de détails.</p>

</article>

<!-- Avantages & Désavantages -->
<article class="as-start" data-role="avdesavs-wrapper">
	<h2>
		<?php if ($_SESSION["Statut"] === 3) { ?><a href="gestion-listes?req=avdesav&id=0" class="edit-link ff-far">&#xf044; </a><?php } ?>
		Avantages &amp; Désavantages
	</h2>

	<?php if ($affichage == "alpha") {
		$avdesav_list = $avdesav_repo->getAllAvDesav();
		foreach ($avdesav_list as $avdesav) {
			$avdesav->displayInRules(show_edit_link: $_SESSION["Statut"] === 3, lazy: true);
		}
	} else {
		$avdesav_categories = $avdesav_repo->getDistinctCategories();
		foreach ($avdesav_categories as $category) {
			$avdesav_list = $avdesav_repo->getAvDesavByCategory($category);
	?>
			<details <?= $category === "Avantages surnaturels" ? "class='mt-1'" : "" ?> id="<?= $category ?>">
				<summary>
					<h3><?= $category ?></h3>
				</summary>
				<?= AvDesav::CATEGORIES_INTRO[$category] ?? "" ?>

				<?php foreach ($avdesav_list as $avdesav) $avdesav->displayInRules(show_edit_link: $_SESSION["Statut"] === 3, lazy: true); ?>
			</details>
	<?php }
	} ?>
</article>

<!-- Compétences -->
<article class="as-start" data-role="skills-wrapper">
	<h2>
		<?php if ($_SESSION["Statut"] === 3) { ?><a href="gestion-listes?req=competence&id=0" class="edit-link ff-far">&#xf044; </a><?php } ?>
		Compétences
	</h2>

	<?php if ($affichage === "alpha") {
		$skills_list = $skills_repo->getAllSkills();
		foreach ($skills_list as $skill) {
			$skill->displayInRules(show_edit_link: $_SESSION["Statut"] === 3);
		}
	} else {
		$skills_categories = $skills_repo->getDistinctCategories();
		foreach ($skills_categories as $category) {
			$skills_list = $skills_repo->getSkillsByCategory($category) ?>

			<details class="<?= $category === "Spécifiques" ? "mt-1" : "" ?>" id="<?= $category ?>">
				<summary>
					<h3><?= $category ?></h3>
				</summary>
				<?= Skill::CATEGORIES_INTRO[$category] ?? "" ?>

				<?php foreach ($skills_list as $skill) $skill->displayInRules(show_edit_link: $_SESSION["Statut"] === 3); ?>
			</details>
	<?php }
	} ?>

</article>

<!-- Sorts -->
<article class="as-start" data-role="spells-wrapper">
	<h2>
		<?php if ($_SESSION["Statut"] == 3) { ?><a href="gestion-listes?req=sort&id=0" class="edit-link ff-far">&#xf044; </a><?php } ?>
		Sorts
	</h2>
	<?php if ($affichage == 'alpha') {
		$spells = $spells_repo->getAllSpells();
		foreach ($spells as $spell) {
			$spell->displayInRules(
				show_edit_link: $_SESSION["Statut"] === 3,
				edit_req: "sort",
				data: ["colleges-list" => $spell->collegeNames()],
				lazy: true
			);
		}
	} else {
		$colleges = $colleges_repo->getAllColleges();
		foreach ($colleges as $college) {
			$spells = $spells_repo->getSpellsByCollege($college->id);
	?>
			<details <?= $college->id === 22 ? "class='mt-1'" : "" ?> id="<?= $college->name ?>">
				<summary>
					<h3><?= $college->name ?></h3>
				</summary>
				<p><?= $college->description ?></p>
				<?php foreach ($spells as $spell) {
					$spell->displayInRules(
						show_edit_link: $_SESSION["Statut"] === 3,
						edit_req: "sort",
						data: ["colleges-list" => $spell->collegeNames()],
						lazy: true
					);
				} ?>
			</details>

	<?php }
	} ?>

</article>

<script type="module" src="/scripts/items-filter<?= PRODUCTION ? ".min" : "" ?>.js?v=<?= VERSION ?>" defer></script>
<script type="module" src="/scripts/item-lazyload<?= PRODUCTION ? ".min" : "" ?>.js?v=<?= VERSION ?>" defer></script>
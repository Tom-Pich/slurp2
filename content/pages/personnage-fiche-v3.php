<?php

use App\Lib\TextParser;
use App\Repository\EquipmentRepository;

$character = $payload;
$character->processCharacter();
$character_uses_pdm = $character->special_traits["magerie"] || $character->special_traits["pouvoirs"];
$attributes_names = ["For", "Dex", "Int", "San", "Per", "Vol"];
$pdx_names = ["PdV", "PdF", "PdM", "PdE"];
$compact = $page->displayStyle === "compact";
$damage_strength = (int) max($character->attributes["For"] + $character->modifiers["Dégâts"], 0); // force pour les dégâts des armes

$members_nb = count($character->group_members);
if ($members_nb === 0) $group_size = "none";
elseif ($members_nb <= 2) $group_size = "small";
elseif ($members_nb <= 4) $group_size = "medium";
else $group_size = "big";

// chat window parameters
// $playNotif = false;
// $displayEmojis = false;

// modifies text color if score has changed due to character state
function color_modifier(int|float $original_score, int|float $actual_score)
{
	if ($actual_score < $original_score) return "style='color: var(--clr-invalid)'";
	elseif ($actual_score > $original_score) return "style='color: var(--clr-s-500)'";
	return "";
}
?>


<div id="ws-data" hidden data-session-id="<?= $_SESSION["id"] ?>" data-ws-key="<?= WS_KEY ?>"></div>

<!-- Nom, points & description -->
<div id="character-header">

	<!-- Nom -->
	<div id="name-wrapper">
		<span id="character-name" data-id="<?= $character->id ?>" data-gm="<?= $character->id_gm ?>">
			<?= $character->name ?>
			<?= $character->status === "Mort" ? "💀" : "" ?>
		</span>
		<a href="personnage-gestion?perso=<?= $character->id ?>" title="Éditer – Alt+Shift+E" accesskey="e" class="ff-fas edit-link no-print">&#xf013;</a>
	</div>

	<!-- Points -->
	<div class="fs-300 no-print hidden-if-compact">
		Pts : <?= $character->points ?> | éco : <?= $character->points - $character->points_count["total"] ?>
	</div>

	<!-- Description -->
	<p class="hidden-if-compact"><?= nl2br($character->description) ?></p>
</div>

<!-- Caractéristiques & état -->
<div id="character-main" class="flow">

	<!-- Caractéristiques -->
	<fieldset>
		<legend>Caractéristiques</legend>

		<!-- Caractéristiques principale -->
		<div class="flex-s gap-½ jc-space-between ta-center">
			<?php foreach ($attributes_names as $attr_name) { ?>
				<div data-type="throwable-wrapper" <?= in_array($attr_name, ["Int", "Per", "Vol"]) ? "data-secret='true'" : "" ?>>
					<b data-type="throwable-label"><?= $attr_name ?></b>
					<span <?= color_modifier($character->raw_attributes[$attr_name], $character->attributes[$attr_name]) ?> data-type="throwable-score">
						<?= $character->attributes[$attr_name] ?>
					</span>
				</div>
			<?php } ?>
		</div>

		<hr style="border: 0; border-top: .5px solid var(--grey-900); margin-block: .25em;">

		<!-- Caractéristiques secondaires -->
		<div class="flex-s gap-½ jc-space-between ta-center">
			<div>
				<b>Dég.</b>
				<span <?= color_modifier($character->raw_attributes["For"], $character->attributes["For"] + $character->modifiers["Dégâts"]) ?>>
					<?= $character->attributes["Dégâts"]['estoc'] . '/' . $character->attributes["Dégâts"]['taille']; ?>
				</span>
			</div>

			<div data-type="throwable-wrapper">
				<b data-type="throwable-label">Réf</b>
				<span <?= color_modifier($character->raw_attributes["Réflexes"], $character->attributes["Réflexes"]) ?> data-type="throwable-score">
					<?= $character->attributes["Réflexes"] ?>
				</span>
			</div>

			<div data-type="throwable-wrapper">
				<b data-type="throwable-label">S-F</b>
				<span <?= color_modifier($character->raw_attributes["Sang-Froid"], $character->attributes["Sang-Froid"]) ?> data-type="throwable-score">
					<?= $character->attributes["Sang-Froid"] ?>
				</span>
			</div>

			<div>
				<b>Vit</b>
				<span <?= color_modifier($character->raw_attributes["Vitesse"], $character->attributes["Vitesse"]) ?>>
					<?= $character->attributes["Vitesse"] ?>
				</span>
			</div>
		</div>

		<hr style="border: 0; border-top: .5px solid var(--grey-900); margin-block: .25em;">

		<!-- PdV, PdF, PdM, PdE -->
		<div class="flex-s gap-½ jc-space-between  ta-center">
			<?php foreach ($pdx_names as $pdx_name) {
				$pdxm = $character->attributes[$pdx_name];
				$pdx = $character->state[$pdx_name];
			?>
				<div class="<?= $pdx_name === "PdM" && !$character_uses_pdm ? "clr-grey-500" : "" ?>" style="line-height: 1.2em;">
					<b><?= $pdx_name ?></b> <?= $pdxm ?><br>
					<meter class="pdx-meter" min="0" low="<?= $pdxm * 0.26 ?>" high="<?= $pdxm * 0.5 ?>" optimum="<?= $pdxm * 0.51 ?>" max="<?= $pdxm ?>" value="<?= $pdx ?>" title="<?= $pdx ?>" name="<?= $pdx_name ?>"></meter>
				</div>
			<?php } ?>
		</div>

	</fieldset>

	<!-- État du personnage -->
	<fieldset>
		<legend>État</legend>

		<?php if ($character_uses_pdm) { ?>
			<p>
				<?php  ?>
			<div class="grid gap-½" style="grid-template-columns: auto 1fr">
				<b>PdM : </b>
				<input type="text" name="pdm_counter" data-pdm-max="<?= $character->attributes["PdM"] ?>" data-pdm-current="<?= $character->state["PdM"] ?>" style="padding-bottom: 0; border-bottom: .5px solid silver">
			</div>
			</p>
		<?php } ?>
		<p>
			<b>Encombrement :</b>
			<?= $character->carried_weight ?> kg –
			<?= $character->state["Encombrement"]["name"] ?>
		</p>
		<?php if ($character->state["Fatigue"]["dex-modifier"]) { ?>
			<p><b>Fatigue :</b> <?= $character->state["Fatigue"]["name"] ?></p>
		<?php } ?>
		<?php if ($character->state["Stress"]["sf-modifier"]) { ?>
			<p>
				<b>Stress :</b>
				<?= $character->state["Stress"]["name"] ?>
				<?= $character->state["Stress"]["pde-loss"] ? "– perte de " . $character->state["Stress"]["pde-loss"] . " PdE" : "" ?>
			</p>
		<?php } ?>
		<?php if ($character->state["Santé-mentale"]["sf-modifier"]) { ?>
			<p><b>Santé mentale :</b> <?= $character->state["Santé-mentale"]["description"] ?></p>
		<?php } ?>
		<?php if ($character->state["Blessures"]["dex-modifier"]) { ?>
			<p><b>Blessures :</b> <?= $character->state["Blessures"]["name"] ?></p>
		<?php } ?>
		<?php foreach ($character->state["Membres"] as $member) { ?>
			<p><?= $member ?></p>
		<?php } ?>
		<?php foreach ($character->state["Autres"] as $other_element) { ?>
			<p><?= trim($other_element) ?></p>
		<?php } ?>
		<?php foreach ($character->state["Compteurs-equipement"] ?? [] as $counter) { ?>
			<p>
			<div class="flex-s ai-first-baseline">
				<div class="fl-1">
					<?= $counter["label"] ?>
					<?php if ($counter["unit"] !== "%") { ?>
						(<?= $counter["max"] . ($counter["unit"] ? " " . $counter["unit"] : "") ?>)
					<?php } ?>
				</div>
				<meter min="0" low="<?= $counter["max"] / 3.99 ?>" high="<?= $counter["max"] / 2 ?>" optimum="<?= $counter["max"] / 1.99 ?>" max="<?= $counter["max"] ?>" value="<?= $counter["current"] ?>" title="<?= $counter["current"] ?> <?= $counter["unit"] ?>" style="width: 6ch"></meter>
			</div>
			</p>
		<?php } ?>
	</fieldset>

	<!-- Portraits -->
	<fieldset class="portraits-wrapper group-<?= $group_size ?> mt-½" data-role="members-wrapper">

		<div class="character-portrait aspect-square"><img class="fit-cover" src="<?= $character->portrait ?>"></div>

		<?php if ($character->id_group !== NULL) {
			foreach ($character->group_members as $group_member) { ?>
				<div class="group-portrait"
					data-place="pi_<?= $group_member->id ?>"
					data-role="item-transfer"
					data-name="<?= $group_member->name ?>">
					<img class="fit-cover" src="<?= $group_member->portrait ?>" title="<?= $group_member->description ?>">
					<div class="group-member-name fs-300"><?= strtok($group_member->name, " ") ?></div>
				</div>
		<?php }
		} ?>
	</fieldset>
</div>

<div id="avdesav-skills-powers" class="flow">

	<!-- Avantages, Désavantages & Travers -->
	<fieldset>
		<legend>Avantages &amp; Désavantages</legend>
		<div class="data-columns flow" style="--flow-space: .5em">

			<?php
			foreach (["Zéro", "Avantage", "Désavantage", "Réputation", "Travers"] as $categorie):
				$sublist = [];
				$avdesav_not_displayed = [158, 159, 160, 161, 162, 163]; // PdX modifiers + SF & Ref modifiers
				foreach ($character->avdesav as $avdesav) {
					if ($avdesav["catégorie"] === $categorie && !in_array($avdesav["id"], $avdesav_not_displayed)) {
						if ($compact) $sublist[] = $avdesav["nom"] . " (" . $avdesav["points"] . ")";
						else $sublist[] = $avdesav;
					};
				} ?>
				<?php if (count($sublist) && !$compact): ?>
					<div>
						<?php foreach ($sublist as $avdesav) {
							if ($avdesav["catégorie"] !== "Travers") : ?>
								<?php if ($compact): ?><p><?= join(", ", $sublist) ?></p>
								<?php else: ?>
									<details class="liste">
										<summary>
											<div>
												<div><?= $avdesav["nom"] ?></div>
												<div><?= $avdesav["points"] ?></div>
											</div>
										</summary>
										<div class="fs-300 flow"><?= $avdesav["description"] ?? "" ?></div>
									</details>
								<?php endif ?>
							<?php else : ?>
								<div class="flex-s gap-½">
									<div class="fl-1"><?= $avdesav["nom"] ?></div>
									<div><?= $avdesav["points"] ?></div>
								</div>
							<?php endif ?>
						<?php } ?>
					</div>
				<?php elseif (count($sublist) && $compact): ?>
					<p class="ta-left"><?= join(" ; ", $sublist) ?></p>
				<?php endif; ?>
			<?php endforeach ?>
		</div>
	</fieldset>

	<!-- Compétences -->
	<fieldset>
		<legend>Compétences</legend>

		<div class="data-columns">
			<?php if ($compact): include "content/components/compact-character-sheet/compact-skills.php"; ?>
			<?php else: ?>
				<?php foreach ($character->skills as $comp): ?>
					<details class="liste">
						<summary data-type="throwable-wrapper">
							<div>
								<div data-type="throwable-label"><?= $comp["label"] ?></div>
								<div data-type="throwable-score" <?= color_modifier($comp["raw-base"], $comp["base"]) ?>><?= $comp["score"] ?></div>
							</div>
						</summary>
						<div class="fs-300 ta-justify">
							<?= $comp["description"] ?>
						</div>
					</details>
				<?php endforeach ?>
			<?php endif ?>
		</div>

	</fieldset>

	<!-- Pouvoirs -->
	<?php if ($character->special_traits["pouvoirs"] && count($character->powers)): ?>
		<fieldset>
			<legend>Pouvoirs</legend>
			<div class="data-columns">
				<?php if ($compact): include "content/components/compact-character-sheet/compact-powers.php"; ?>
				<?php else: ?>
					<?php foreach ($character->powers as $pouvoir):
						$type = $pouvoir["data"]->specific["Type"] ?? $pouvoir["origine"];
					?>
						<details class="liste">
							<summary data-type="throwable-wrapper">
								<div>
									<div data-type="throwable-label"><?= $pouvoir["label"] ?></div>
									<div data-type="throwable-score" <?= color_modifier(0, $character->modifiers["Int"]) ?>><?= $pouvoir["score"] ?></div>
								</div>
							</summary>
							<div class="fs-300">
								<?php
								if ($type === "sort") echo $pouvoir["data"]->data->getFullDescription();
								else echo $pouvoir["data"]->data->description;
								?>
							</div>
						</details>
					<?php endforeach ?>
				<?php endif ?>
			</div>
		</fieldset>
	<?php endif ?>

	<!-- Psi -->
	<?php if ($character->special_traits["psi"]): ?>
		<fieldset>
			<legend>Psi</legend>
			<?php foreach ($character->disciplines as $discipline): ?>
				<?php if ($compact): include "content/components/compact-character-sheet/compact-psi.php"; ?>
				<?php else: ?>
					<!-- Discipline -->
					<div>
						<div class="flex-s gap-½ fw-700">
							<div class="fl-1"><?= $discipline["nom"] ?></div>
							<div>Niv. <?= $discipline["niv"] ?></div>
						</div>
						<?php if (isset($discipline["notes"])) { ?>
							<div><i><?= $discipline["notes"] ?></i></div>
						<?php } ?>
						<?php foreach ($character->psi as $pouvoir) {
							if (in_array($discipline["id"], $pouvoir["data"]->disciplines) && $pouvoir["readable-score"]) { ?>
								<details class="liste">
									<summary data-type="throwable-wrapper">
										<div class="flex-s gap-½">
											<div class="fl-1" data-type="throwable-label"><?= $pouvoir["data"]->name ?> (<?= $pouvoir["data"]->readableNiv ?>) [<?= $pouvoir["readable-cost"] ?>]</div>
											<div data-type="throwable-score" <?= color_modifier(0, $character->modifiers["Int"]) ?>><?= $pouvoir["readable-score"] ?></div>
										</div>
									</summary>
									<div class="fs-300">
										<?= $pouvoir["data"]->getFullDescription(); ?>
									</div>
								</details>
						<?php }
						} ?>
					</div>

				<?php endif ?>
			<?php endforeach ?>
		</fieldset>
	<?php endif ?>
</div>

<div id="equipment-notes" class="flow">

	<!-- Possessions -->
	<fieldset>
		<legend class="flex-s gap-½ ai-center">
			Possessions
			<button class="ff-far fs-200 btn-primary btn-square no-print" data-role="open-dialog" data-dialog-name="possession-notice" title="mode d’emploi de la liste de possession">&#xf059;</button>
			<span id="equipment-status" class="no-print" data-morphdom="ignore" hidden>
				<button type="button" class="btn-primary ff-fas fs-200 btn-square" data-role="save-equipment">&#xf0c7;</button>
				<span data-role="status-label" class="fs-200"></span>
			</span>
		</legend>

		<form id="form-equipment" class="flow">
			<?php
			//$n_obj = 0;
			foreach ($character->equipment as $sublist) {
				$sublist["lieu"] = in_array($sublist["lieu"], ["pi", "pe"]) ? ($sublist["lieu"] . "_" . $character->id) : $sublist["lieu"];
			?>
				<!-- Container wrapper -->
				<details class="container-wrapper" data-role="container-wrapper" data-place="<?= $sublist["lieu"] ?>" tabindex="-1" id="container-wrapper-<?= $sublist["lieu"] ?>">

					<!-- Container title -->
					<summary data-role="container-title-wrapper" title="<?= $sublist["lieu"] ?>">
						<h5 class="flex-s gap-½">
							<div class="fl-1"><?= $sublist["nom"] ?></div>
							<div><?= $sublist["sur-soi"] ? (round($sublist["poids"] ?? 0, 1) . " kg") : "" ?></div>
						</h5>
					</summary>

					<!-- Container controls -->
					<div class="flex-s ai-center gap-1 mt-½" data-role="container-controls">
						<button class="ff-fas nude clr-p-500" title="ajouter un objet" data-role="add-item" type="button">
							&#xf055;
						</button>
						<div class="flex-s gap-½ fl-1">
							<button class="ff-fas nude" title="monter le bloc" data-role="container-up" type="button">&#xf0aa;</button>
							<button class="ff-fas nude" title="descendre le bloc" data-role="container-down" type="button">&#xf0ab;</button>
						</div>
						<?php if ($sublist["id"]) { ?>
							<label class="ff-fas clr-invalid" style="cursor: pointer" title="transformer en objet simple (si vide seulement !)">
								&#xf057;
								<input type="checkbox" name="sub-list[<?= $sublist["id"] ?>][Contenant-off]" <?= $sublist["non-vide"] ? "disabled" : "" ?> hidden>
							</label>
							<label class="ff-fas clr-s-500 group-share-input px-¼" style="cursor: pointer" title="rendre visible pour le groupe">
								&#xe533;
								<input type="checkbox" hidden name="sub-list[<?= $sublist["id"] ?>][Groupe]" <?= !empty($sublist["groupe"]) ? "checked" : "" ?> value="<?= $character->id_group ?>" data-ping-all>
							</label>
						<?php } ?>
					</div>

					<!-- Items list -->
					<?php foreach ($sublist["liste"] as $item) {
						/* $n_obj++ */ ?>
						<details class="items-list" id="item-<?= $item->id ?>" data-role="item-wrapper">
							<summary class="grid ai-center">
								<div class="ff-fas fs-300 <?= $item->notes ? "clr-p-500" : "" ?>" draggable="true" data-role="item-grip">&#xf58e;</div>
								<input name="objet[<?= $item->id ?>][Nom]" type="text" value="<?= htmlspecialchars($item->name) ?>" title="<?= htmlspecialchars($item->getNotesWithDamages($damage_strength)) ?>" placeholder="Nouvel objet" <?= $item->isContainer ? "class=\"fw-600\"" : "" ?>>
								<input name="objet[<?= $item->id ?>][Poids]" title="poids" type="text" value="<?= $item->weight ?>" class="ta-right <?= $item->isContainer ? "clr-grey-700" : "" ?>" required placeholder="Pds">
							</summary>
							<div class="grid">
								<input name="objet[<?= $item->id ?>][Notes]" type="text" value="<?= htmlspecialchars($item->notes ?? "") ?>" placeholder="Notes">
								<?php if ($_SESSION["Statut"] >= 2 && ($character->id_gm === $_SESSION["id"] || !$character->id_gm)) { ?>
									<input name="objet[<?= $item->id ?>][Secret]" type="text" value="<?= htmlspecialchars($item->secret ?? "") ?>" placeholder="Notes du MJ" class="clr-invalid">
								<?php } ?>
								<input hidden name="objet[<?= $item->id ?>][Lieu]" value="<?= htmlspecialchars($item->place) ?>" data-role="item-place">
								<input hidden name="objet[<?= $item->id ?>][Contenant]" value="<?= $item->isContainer ?>">
								<input hidden name="objet[<?= $item->id ?>][MJ]" value="<?= $character->id_gm ?>">
							</div>
						</details>
					<?php } ?>

					<div data-role=free-slot style="height: .5em;"></div>

				</details>
			<?php } ?>
			<div id="item-transfer" class="mt-0"><!-- temporary wrapper for item transfer, used in character.js --></div>
			<input type="hidden" name="id_perso" value="<?= $character->id ?>">
		</form>

		<!-- Équipement de groupe -->
		<?php if (!empty($character->id_group)):
			$equipement_repo = new EquipmentRepository;
			$possessions_communes = $equipement_repo->getCommonGroupEquipment($character->id_group);
			if ($possessions_communes) { ?>
				<details class="mt-1 fs-300 no-print">
					<summary class="clr-grey-500">
						<h5>Possessions de groupe</h5>
					</summary>
					<?php foreach ($possessions_communes as $key => $liste_contenant) {
						$liste_contenant_string = implode(" ; ", array_map(function ($item) {
							$counter = TextParser::parseObjectCounter($item["Nom"]);
							return $counter ? $counter["label"] : $item["Nom"];
						}, $liste_contenant));
					?>
						<p><b><?= $key ?> :</b> <?= $liste_contenant_string ?></p>
					<?php } ?>
				</details>
			<?php } ?>
		<?php endif; ?>
	</fieldset>

	<!-- Notes -->
	<?php if (!empty($character->notes) && !$compact) { ?>
		<fieldset class="desktop-tablet no-print">
			<details>
				<summary class="ff-accent fs-450 fw-700">Notes</summary>
				<div class="flow">
					<?= TextParser::pseudoMDParser($character->notes) ?>
				</div>
			</details>
		</fieldset>
	<?php } ?>

	<!-- Background -->
	<?php if (!empty($character->background) && !$compact): ?>
		<fieldset class="desktop-tablet no-print">
			<details>
				<summary class="ff-accent fs-450 fw-700">Background</summary>
				<div class="mt-½ flow ta-justify"><?= TextParser::pseudoMDParser($character->background) ?></div>
			</details>
		</fieldset>
	<?php endif; ?>

</div>

<!-- Magie -->
<?php if ($character->special_traits["magerie"]): ?>
	<div id="character-spells">
		<fieldset <?= $compact ? "class=\"flow\"" : "" ?>>
			<legend>Magie</legend>
			<div class="data-columns flow">
				<?php foreach ($character->colleges as $college): ?>
					<?php $clr_style = color_modifier(0, $character->modifiers["Int"] + $character->modifiers["Magie"]) ?>
					<?php if ($compact): include "content/components/compact-character-sheet/compact-spells.php"; ?>
					<?php else: ?>
						<!-- Collège -->
						<div>
							<div class="flex-s gap-½ fw-700 ff-accent">
								<div class="fl-1"><?= $college["name"] ?></div>
								<div <?= $clr_style ?>><?= $college["score"] ?></div>
							</div>
							<?php foreach ($character->spells as $sort):
								if (in_array($college["id"], $sort["data"]->colleges) && (max($sort["scores"]) >= 12)): ?>
									<details class="liste">
										<summary data-type="throwable-wrapper">
											<div class="flex-s gap-½">
												<div class="fl-1" data-type="throwable-label">
													<?= $sort["label"] ?>
													<?php if (!in_array($sort["data"]->class, ["Enchantement"])) { ?>
														<span class="fs-300">[<?= $sort["readable_costs"] ?>]</span>
													<?php } ?>
												</div>
												<div data-type="throwable-score"><?= $sort["readable_scores"] ?></div>
											</div>
										</summary>
										<div class="fs-300 ta-justify">
											<?= $sort["data"]->getFullDescription($sort["readable_time"]) ?>
										</div>
									</details>
								<?php endif ?>
							<?php endforeach ?>
						</div>
					<?php endif ?>
				<?php endforeach ?>
			</div>
		</fieldset>
	</div>
<?php endif ?>


<!-- Modal pour les jets -->
<dialog data-type="character-sheet-roll" class="ta-center" data-morphdom="ignore">
	<button data-role="close-modal" class="ff-fas">&#xf00d;</button>
	<div class="flex-s gap-1 jc-center ai-center">
		<div data-content="label"></div>
		<input type="text" data-content="score" class="ta-center" style="width: 8ch"></input>
	</div>
	<div class="grid gap-½ mt-½">
		<label>
			Modificateur <input type="text" data-type="test-modifier-value" class="ta-center" style="width: 5ch">
		</label>
		<label>
			Jet secret pour le MJ <input type="checkbox" data-type="secret-test-checkbox">
		</label>
	</div>
	<button class="btn-primary mt-1 mx-auto" data-type="send-test">Faire le jet</button>
</dialog>

<!-- Modal pour les possessions -->
<dialog data-name="possession-notice" class="flow" data-morphdom="ignore">

	<button data-role="close-modal" class="ff-fas">&#xf00d;</button>

	<p class="mt-0"><b>Ajouter un objet :</b> cliquer sur <span class="ff-fas clr-p-500">&#xf055;</span> dans l’emplacement désiré.</p>

	<p><b>Supprimer un objet :</b> effacer son nom. Attention : si vous effacez un objet-contenant, vous perdrez tout son contenu avec ! L’objet ne sera pas complètement effacé : il sera placé dans une « corbeille » accessible par votre MJ.</p>

	<p><b>Transformer un objet en contenant :</b> Insérer * devant son nom.</p>

	<p><b>Transformer un contenant en objet simple :</b> cocher la case <span class="ff-fas clr-invalid">&#xf057;</span> dans la liste associée au contenant (pas possible si le contenant n’est pas vide).</p>

	<p><b>Changer l’ordre des contenants :</b> utiliser les boutons <span class="ff-fas">&#xf0aa;</span> et <span class="ff-fas">&#xf0ab;</span>. Attention : un contenant vide peut perturber le positionnement des autres contenants. Dans ce cas, transformez-le en objet simple.</p>

	<p><b>Déplacer un objet</b> (vers un autre endroit, ou à l’intérieur d’une liste, ou vers un autre personnage) : faire un <i>glisser-déposer</i> en vous servant de la poignée <span class="ff-fas">&#xf58e;</span> . Si la liste de destination est repliée, maintenant votre objet une demi-seconde sur son nom pour qu’elle s’ouvre automatiquement.</p>

	<p><b>Partager</b> le contenu d’un contenant : cliquer sur la case <span class="ff-fas clr-secondary-dark">&#xe533;</span>. Les autres membres du groupe pourront voir ce contenu (mais pas le modifier).</p>

	<p><b>Calcul automatique des dégâts</b> des armes blanches :</p>
	<ol>
		<li>Entrez dans les <b>notes</b> de l’objet le ou les <b>codes de dégâts</b> de l’arme <i>tels que</i> donnés dans les règles (ex. P.e+1, T.t-2, B.t…), en tenant compte d’un éventuel bonus de qualité ou de magie.</li>
		<li>Pour une <b>arme maniée à deux mains</b>, si le maniement à deux mains est optionnel, insérez le caractère † dans les notes (n’importe où). S’il est obligatoire, entrez le caractère ‡.</li>
		<li>Vous pouvez lire la <b>valeur des dégâts calculés</b> (le cas échéant) en survolant le nom de l’objet avec le curseur. La poignée <span class="ff-fas clr-p-500">&#xf58e;</span> est colorée si l’objet a des notes.</li>
	</ol>

	<p>
		<b>Créer un compteur</b> associé à un objet : ajouter au nom de l’objet les motifs <i>nombre/nombre</i> ou <i>(nombre %)</i>. Ces nombres peuvent être entiers ou décimaux (séparateur décimal : point).
	</p>
</dialog>

<script src="scripts/character-sheet<?= PRODUCTION ? ".min" : "" ?>.js?v=<?= VERSION ?>" type="module"></script>
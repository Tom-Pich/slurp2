<?php

use \App\Rules\ObjectController;
use App\Rules\EquipmentListController;
use App\Rules\WeaponsController;

?>

<!-- Mémo armes -->
<fieldset data-name="mémo armes" hidden class="flow memo">
	<legend>Mémo armes</legend>

	<!-- Caractéristiques -->
	<details>
		<summary>
			<h4>Caractéristiques</h4>
		</summary>
		<ul>
			<li><b>Arme à apprêter :</b> ne peut pas être utilisée lors de l’action suivante</li>
			<li><b>Fmin :</b> malus compétence + malus <i>Rcl</i></li>
		</ul>
	</details>

	<!-- Armes courantes -->
	<details>
		<summary>
			<h4>Armes courantes</h4>
		</summary>

		<?php
		$selected_weapons_name = ["Arc moyen", "Épée longue", "Couteau", "Poignard", "Lance", "Hache", "Pistolet .45ACP", "Pistolet 9mmP"];
		$weapons = array_filter(WeaponsController::weapons, fn($weapon) => in_array($weapon["nom"], $selected_weapons_name));
		$firearms = array_filter(WeaponsController::firearms, fn($weapon) => in_array($weapon["nom"], $selected_weapons_name));
		WeaponsController::displayWeaponsList(array_merge($weapons, $firearms));
		?>

	</details>

</fieldset>

<!-- Mémo combat -->
<fieldset data-name="mémo combat" hidden class="flow memo">
	<legend>Mémo combat</legend>

	<!-- Base -->
	<details>
		<summary>
			<h4>Base</h4>
		</summary>
		<ul>
			<li><b>Surprise :</b> jet de <i>Réflexes</i></li>
			<li>
				<b>Initiative :</b> jet de <i>Réflexes</i>. -1 par kg d’arme ; sorts -3 par seconde
			</li>
			<li><b>Actions :</b> 2 + 2 défenses d’urgence</li>
			<li><b>Déplacement :</b> 1 m/s max sinon malus</li>
		</ul>
	</details>

	<!-- Attaque -->
	<details>
		<summary>
			<h4>Attaque</h4>
		</summary>
		<ul>
			<li><b>Modif au contact :</b> état, <i>Fmin</i>, attaque massive, difficulté</li>
			<li><b>Modif à distance :</b> état, <i>Fmin</i>, difficulté, <i>Recul</i></li>
			<li><b>Attaque massive :</b> <i>Précise</i>, <i>Puissante</i>, <i>Multiple</i>, <i>Feintée</i></li>
			<li><b>Coups spéciaux :</b> désarmer, bloquer, attaque non conventionnelle, amortir le coup</li>
			<li><b>À mains nues :</b> porter un coup, bousculer, saisir, faire tomber*, immobiliser*</li>
		</ul>
	</details>

	<!-- Défense -->
	<details>
		<summary>
			<h4>Défense</h4>
		</summary>
		<ul>
			<li><b>Types :</b> <i>Esquive</i>, <i>Parade</i>, <i>Blocage</i></li>
			<li><b>Défense d’urgence :</b> -2/-4, pas d’attaque massive avant ou après, limitation sur parade et blocage</li>
			<li><b>Modif :</b> état, défense massive, MR attaquant (max -5), conditions</li>
			<li><b>Défense massive :</b> <i>Préparée</i>, <i>Feintée</i>, <i>Rupture</i>, <i>Reculée</i>, <i>Multiple</i></li>
			<li>Contre attaque à distance : possible contre arme lancée</li>
			<li>À mains nues : voir règles</li>
		</ul>
	</details>

</fieldset>

<!-- Mémo blessures -->
<fieldset data-name="mémo blessures" hidden class="flow memo">
	<legend>Mémo blessures</legend>

	<!-- Sonné -->
	<details>
		<summary>
			<h4>Sonné</h4>
		</summary>
		<p><b>Niv. 1 :</b> le personnage ne peut rien faire sauf des actions « réflexes », type <i>Défense</i>, à -4. Nombre d’actions perdues : widget ou ME d’un jet de <i>San</i> (min 1).</p>
		<p><b>Niv. 2 :</b> comme niveau 1, mais le personnage perd <i>totalement</i> sa première prochaine action (y compris « réflexes »). Nombre d’actions perdues : widget ou ME d’un jet de <i>San</i>-5 (min 2).</p>
		<p><b>Niv. 3 :</b> aucune action pendant une durée de ~ 1 minute (20 rounds). Tombe automatiquement.</p>
		<p>Niveau réduit de 1 si <i>Résistance à la douleur</i> (le widget en tient compte)</p>
	</details>

	<!-- PdV négatifs -->
	<details>
		<summary>
			<h4>PdV négatifs</h4>
		</summary>
		<p><b>PdV &le; 0 :</b> Jet de <i>Vol</i> à chaque round pour ne pas perdre conscience. Le personnage ne peut pas se tenir debout.</p>
		<p><b>PdV &le; -100 % :</b> Perte de conscience automatique.</p>
	</details>

	<!-- Rétablissement après inconscience -->
	<details>
		<summary>
			<h4>Rétablissement après inconscience</h4>
		</summary>
		<p><b>PdV &gt; 50 % :</b> 1d min puis jet de <i>San</i> chaque minute.</p>
		<p><b>PdV &le; 50 % :</b> 1d×5 min puis jet de <i>San</i> toutes les 5 min.</p>
		<p><b>PdV &le; 0 :</b> voir règles.</p>
	</details>
</fieldset>

<!-- Mémo magie -->
<fieldset data-name="mémo magie" hidden class="flow memo">
	<legend>Mémo magie</legend>

	<!-- Divers -->
	<details>
		<summary>
			<h4>Divers</h4>
		</summary>
		<ul>
			<li><b>Détection magie par <i>Magerie</i> :</b> 8/11/13/15/auto</li>
			<li><b>Modif :</b> état, encombrement, fluide, distance sujet, sorts actifs</li>
		</ul>
	</details>

	<!-- Caractéristiques des sorts -->
	<details>
		<summary>
			<h4>Caractéristiques des sorts</h4>
		</summary>
		<?php include "content/components/table-spell-data.php" ?>
	</details>

	<!-- Rituels -->
	<details>
		<summary>
			<h4>Rituels</h4>
		</summary>
		<table class="left-2">
			<colgroup>
				<col style="width: 6ch">
			</colgroup>
			<tr>
				<th>Score</th>
				<th>Rituel</th>
			</tr>
			<tr>
				<th>&le; 11</th>
				<td>Mains et pieds libres, mouvements élaborés. Énoncer mots de puissance d’une voix ferme. Temps nécessaire ×2.</td>
			</tr>
			<tr>
				<th>12-14</th>
				<td>Énoncer quelques mots calmement, bouger un seul bras. Aucun déplacement.</td>
			</tr>
			<tr>
				<th>15-17</th>
				<td>Énoncer un mot ou deux et bouger quelques doigts. Déplacement 1 m/s.</td>
			</tr>
			<tr>
				<th>18-20</th>
				<td>Prononcer un mot ou deux, <i>ou bien</i> faire de petits gestes.</td>
			</tr>
			<tr>
				<th>21-24</th>
				<td>Aucun rituel. Temps nécessaire ×½, arrondi à la seconde inférieure.</td>
			</tr>
		</table>
	</details>
</fieldset>

<!-- Mémo AD&D -->
<fieldset data-name="mémo AD&D" hidden class="flow memo">
	<legend>Mémo AD&amp;D</legend>

	<!-- Système monétaire -->
	<details>
		<summary>
			<h4>Système monétaire</h4>
		</summary>
		<p>1 po = 20 pa = 80 pc</p>
		<p>
			pièce d’or : 15 g<br>
			pièce d’argent : 10 g<br>
			pièce de cuivre : 10 g<br>
			piécette (½ pc) : 5 g
		</p>
		<p>Salaire journalier pauvre : 4 à 6 pc<br>
			Salaire journalier moyen : 10 à 12 pc<br>
			Salaire journalier confortable : 20 à 40 pc
		</p>
	</details>

	<!-- Prix courants -->
	<details>
		<summary>
			<h4>Prix courants</h4>
		</summary>
		<?php
		$selected_item_names = ["Chambre, auberge moyenne", "Écurie et avoine, 1 cheval", "Repas (taverne)", "Chope de bière", "Ration de voyage (un repas)", "Vêtements moyens*", "Sacoche / Besace"];
		$items = array_filter(EquipmentListController::equipment_list, fn($item) => in_array($item[0], $selected_item_names));
		EquipmentListController::displayEquipmentList($items, 0);
		?>
	</details>
</fieldset>

<!-- Protagonistes -->
<fieldset data-name="opponents" data-token="<?= $_SESSION["token"] ?? "" ?>" hidden>
	<legend class="flex-s gap-1 ai-center">
		Protagonistes
		<div class="flex-s gap-½">
			<button class="nude ff-fas" data-role="open-dialog" data-dialog-name="opponents-dialog" title="mode d’emploi">&#xf059;</button>
		</div>
	</legend>
	<div class="flex gap-½ fl-column" data-role="opponents-wrapper"><!-- Filled with JS --></div>

	<template>
		<div class="flex-s gap-¼ fl-1" data-role="opponent-wrapper">
			<div class="px-½ bg-black flex-s jc-center ai-center clr-white fw-700" data-role="opponent-number"></div>
			<div class="fl-1">
				<div class="flex-s gap-¼">
					<input type="text" class="fl-1" name="name" placeholder="Nom" title="Nom du protagoniste, ou id_xx pour charger un personnage">
					<select name="category" style="width: 7ch" title="Catégorie – voir l’aide">
						<option value="std">std</option>
						<option value="nbh">nbh</option>
						<option value="nbx">nbx</option>
						<option value="ins">ins</option>
						<option value="ci">ci</option>
					</select>
					<input type="text" name="dex" class="ta-center" placeholder="Dex" title="Dextérité">
					<input type="text" name="san" class="ta-center" placeholder="San" title="Santé">
					<input type="text" name="pain-resistance" class="ta-center" placeholder="Doul." title="Résistance à la douleur (-1, 0, 1)">
				</div>
				<div class="flex-s gap-¼ mt-¼">
					<input type="text" name="pdvm" class="ta-center" placeholder="PdVm" title="PdV maxi" style="width: 6ch">
					<input type="text" name="pdv" class="ta-center" placeholder="PdV" title="PdV actuels">
					<input type="text" class="fl-1" name="members" placeholder="Blessures membres" title="Blessures aux membres – par exemple BH 2, PF 1">
					<button type="button" class="nude ff-fas clr-white" data-role="undo-damage" title="Annuler la dernière blessure ou hémorragie" hidden>&#xf0e2;</button>
				</div>
			</div>
		</div>
	</template>

</fieldset>
<dialog data-name="opponents-dialog">
	<button data-role="close-modal" class="ff-fas">&#xf00d;</button>
	<h4>Widget Protagonistes</h4>
	<div class="mt-1 flow">
		<p>Pour pouvoir utiliser les widgets <i>État général et PdV</i>, <i>Effets d’une blessure</i> et <i>Hémorragie</i>, il est nécessaire de remplir au moins une entrée protagoniste. Ces widgets se servent des caractéristiques des protagonistes.</p>
		<p><b>Charger un personnage :</b> dans le champ <i>Nom</i>, taper <b>id_</b> suivi du numéro du personnage (par exemple id_34), puis Entrée. Il faut avoir accès à ce personnage. Le protagoniste reste alors lié au personnage : ses valeurs s’actualisent toutes seules, et seuls les PdV et les blessures aux membres sont modifiables, par le MJ : saisies à la main, blessures et hémorragies sont alors enregistrées sur la fiche. Changer le nom rompt le lien.</p>
		<p><b>Catégorie :</b> sélectionner la « catégorie » du protagoniste. Les effets des blessures en dépendent.</p>
		<ul>
			<li><b>std :</b> standard – le protagoniste est une créature biologique de type animal. Les règles standard des blessures s’appliquent.</li>
			<li><b>nbh :</b> non biologique humanoïde – ces créatures sont insensibles à la douleur, n’ont pas d’organes vitaux, et meurent à 0 PdV. Elles ont cependant une sensibilité accrue à la tête. Exemple typique : zombie.</li>
			<li><b>nbx :</b> non biologique quelconque – comme « nbh », sauf que ces créatures n’ont pas de tête, ou bien la tête n’a pas de rôle particulier dans le fonctionnement de la créature.</li>
			<li><b>ins :</b> ange ou démon <i>In Nomine</i> – mêmes règles que les créatures standard, sauf que leur PdV doublés n’ont pas d’influence sur le recul causé par des dégâts bruts.</li>
			<li><b>ci :</b> créatures insectoïde – ces créatures possèdent 6 pattes (ou plus) et sont très résistantes à la douleur.</li>
		</ul>
		<p><b>Résistance à la douleur :</b> -1 pour <i>Douillet</i> ou 1 pour <i>Résistance à la douleur</i>. Sinon, mettre 0 ou laisser vide.</p>
		<p><b>Blessure membres :</b> Mettre la première lettre du membre (Bras, Main, Jambe, Pied) et la première lettre du côté (Habile ou Faible), puis indiquer les dégâts reçus. Séparer les différents membres par une virgule. Exemple : MH 1, BF 3 signifie une blessure de 1 pt à la main habile et une blessure de 3 points au bras faible. Le widget <i>Effets d’une blessure</i> met ce champ à jour automatiquement.</p>

		<p><b>Annuler :</b> le bouton <span class="ff-fas">&#xf0e2;</span> apparaît après une blessure ou une hémorragie et restaure les PdV et les membres précédents. Il permet de remonter plusieurs coups, tant que la page n’est pas rechargée.</p>
		<p><b>Pour supprimer</b> un protagoniste, effacer son nom.</p>
	</div>
</dialog>

<!-- test caractéristique / compétence -->
<fieldset data-name="scores-tester" hidden>
	<legend class="flex-s gap-1 ai-center">
		Jets de réussite
		<div class="flex-s gap-½">
			<button class="nude ff-fas" data-role="sort-scores" title="Classer par ordre alphabétique">&#xf15d;</button>
		</div>
	</legend>
	<div class="flex gap-½ fl-column" data-role="scores-wrapper"><!-- Filled with JS --></div>
	<template>
		<form class="flex-s gap-½">
			<input type="text" class="fl-1" name="name" placeholder="Comp. ou carac." list="liste-carac-comp">
			<datalist>
				<option value="Force"></option>
				<option value="Dextérité"></option>
				<option value="Intelligence"></option>
				<option value="Santé"></option>
				<option value="Perception"></option>
				<option value="Volonté"></option>
				<option value="Réflexes"></option>
				<option value="Esquive"></option>
				<option value="Hache/Masse"></option>
				<option value="Épée"></option>
				<option value="Arc"></option>
				<option value="Arbalète"></option>
				<option value="Combat à mains nues"></option>
				<option value="Culture générale"></option>
				<option value="Furtivité"></option>
			</datalist>
			<input type="text" name="score" style="width: 6ch" class="ta-center" placeholder="score" title="score">
			<input type="text" name="modif" style="width: 6ch" class="ta-center" placeholder="±" title="Modif (vide = zéro)">
			<button class="nude">🎲</button>
		</form>
	</template>
</fieldset>

<!-- jet de dés simple -->
<fieldset data-name="simple-roll" hidden>
	<legend>Jet de dés simple</legend>
	<form class="flex-s">
		<div class="fl-1 ta-center">
			<input type="text" name="expression" class="ta-center" placeholder="xd±y" value="3d" title="xd(y)(+-/* z)" required style="width: 8ch">
		</div>
		<button class="nude">🎲</button>
	</form>
</fieldset>

<!-- compteur de round -->
<fieldset data-name="round-counter" hidden>
	<legend class="flex-s gap-1 ai-center">
		Compteur de rounds
		<div class="flex-s gap-½">
			<button class="nude ff-fas" data-role="open-dialog" data-dialog-name="round-counter-dialog" title="mode d’emploi">&#xf059;</button>
		</div>
	</legend>
	<form class="flex-s gap-½">
		<div class="flex-s gap-½ fl-1">
			<input type="text" name="round" class="ta-center" placeholder="round" title="N° du round" value="1">
			<input type="text" name="comment" class="fl-1" placeholder="Ordre initiative" title="Entrez le n° des opposants dans l’ordre d’initiative ou bien un texte simple">
		</div>
		<button class="nude">🎲</button>
	</form>
</fieldset>
<dialog data-name="round-counter-dialog">
	<button data-role="close-modal" class="ff-fas">&#xf00d;</button>
	<h4>Widget Compteur de rounds</h4>
	<div class="mt-1 flow">
		<p>Le n° du round est incrémenté automatiquement à chaque utilisation. Vous devez le réinitialiser à la main si nécessaire.</p>
		<p><b>Ordre d’initiative :</b> ce champ est optionnel, vous pouvez y écrire ce que vous voulez. Si vous inscrivez un numéro, il sera remplacé par le nom du protagoniste correspondant si c’est possible.</p>
	</div>
</dialog>

<!-- dégâts et localisation -->
<fieldset data-name="widget-damage-location">
	<legend class="flex-s gap-1 ai-center">
		Dégâts &amp; localisation
		<div class="flex-s gap-½">
			<button class="nude ff-fas" data-role="open-dialog" data-dialog-name="damage-location-dialog" title="mode d’emploi">&#xf059;</button>
		</div>
	</legend>
	<form class="flex-s gap-½ ai-center">
		<input type="text" name="strength" class="ta-center" placeholder="For" title="For de l’attaquant">
		<input type="text" name="code" class="ta-center" placeholder="t/e" title="Code dégâts de l’arme">
		<select id="as-mains" class="fl-1" name="hands" title="Préciser le maniement de l’arme">
			<option value="1M">1 main</option>
			<option value="2M-opt">2 mains opt.</option>
			<option value="2M">2 mains</option>
		</select>
		<div class="fw-700 ta-center">ou</div>
		<input type="text" style="width: 7ch" name="expression" class="ta-center" placeholder="xd±y" title="Expression type xd(y)(+-/* z)">
		<button class="nude">🎲</button>
	</form>
</fieldset>
<dialog data-name="damage-location-dialog">
	<button data-role="close-modal" class="ff-fas">&#xf00d;</button>
	<h4>Widget Dégâts &amp; localisation</h4>
	<div class="mt-1 flow">
		<p>Ce widget vous affiche le montant des dégâts occasionnés et une localisation.</p>
		<p>Vous pouvez :</p>
		<ul>
			<li>soit préciser la <i>For</i>, le code de dégâts (par exemple t+2, e-3…) et le maniement de l’arme ;</li>
			<li>soit entrer directement un code de dégâts à droite (il aura alors la priorité sur les données de gauche).</li>
		</ul>

		<p>Le maniement de l’arme (1 main, 2 mains optionnel ou 2 mains) est à vérifier sur les caractéristiques de l’arme utilisée.</p>

		<!-- <p>Le widget <i>Effets d’une blessure</i> est automatiquement mis à jour à chaque utilisation de ce wdiget.</p> -->
	</div>
</dialog>

<!-- critiques & maladresses -->
<fieldset data-name="widget-criticals">
	<legend>Critiques &amp; maladresses</legend>
	<form class="flex-s gap-½" id="critical-widget">
		<select class="fl-1 px-1" name="category">
			<option value="attack_success">Réussite critique en attaque</option>
			<option value="contact_weapon_miss">Échec critique arme de contact</option>
			<option value="missile_weapon_miss">Échec critique arme à projectiles</option>
			<option value="throwing_weapon_miss">Échec critique arme de jet</option>
			<option value="movement_miss">Échec critique en mouvement</option>
			<option value="spell_miss">Échec critique en magie</option>
		</select>
		<button class="nude">🎲</button>
	</form>
</fieldset>

<!-- rafale -->
<fieldset data-name="widget-burst" hidden>
	<legend>Tir en rafale</legend>
	<form class="flex-s gap-½">
		<div class="flex-s gap-½ fl-1 jc-space-between">
			<input type="text" class="fl-1 ta-center" name="rcl" placeholder="Rcl" title="Rcl de l’arme" required>
			<input type="text" class="fl-1 ta-center" name="bullets" placeholder="Balles" title="Nombre de balles tirées" required>
			<input type="text" class="fl-1 ta-center" name="mr" placeholder="MR" title="Marge de réussite du tir" required>
			<input type="text" class="fl-1 ta-center" name="expression" placeholder="xd±y" title="Dégâts de chaque balle" required>
			<input type="checkbox" name="localisation" title="Préciser localisation ?" checked>
		</div>
		<button class="nude">🎲</button>
	</form>
</fieldset>

<!-- Test de frayeur -->
<fieldset data-name="fright-check" hidden>
	<legend>Test de frayeur</legend>
	<form class="flex-s gap-½">
		<div class="fl-1">
			<div class="flex-s gap-½ ai-center">
				<select name="fright-level" title="Intensité de la peur" class="fl-1">
					<option value="1">niv. I</option>
					<option value="2">niv. II</option>
					<option value="3">niv. III</option>
					<option value="4">niv. IV</option>
					<option value="5">niv. V</option>
				</select>
				<input type="text" style="width: 6ch" class="ta-center" name="sf-score" placeholder="S.-F." title="score de Sang-Froid" required>
				<input type="text" style="width: 6ch" class="ta-center" name="sf-modif" placeholder="±" title="Modificateur">
				<input type="text" style="width: 6ch" class="ta-center" name="san-score" placeholder="San" title="Score de Santé" required>
			</div>
		</div>
		<button class="nude">🎲</button>
	</form>

</fieldset>

<!-- État général -->
<fieldset data-name="general-health-state" hidden>
	<legend>État général &amp; PdV</legend>
	<form class="flex-s gap-½" id="general-state-widget">
		<select class="fl-1" name="opponent-selector" title="Sélectionner un protagoniste" required><!-- filled with JS --></select>
		<button class="nude">🎲</button>
	</form>
</fieldset>

<!-- Effet blessure -->
<fieldset data-name="wound-effect" hidden>
	<legend class="flex-s gap-1 ai-center">
		Effets d’une blessure
		<div class="flex-s gap-½">
			<button class="nude ff-fas" data-role="add-wound-row" title="Ajouter une ligne (copie de la dernière, pour le protagoniste suivant)">&#xf055;</button>
			<button class="nude ff-fas" data-role="open-dialog" data-dialog-name="wound-effect-dialog" title="mode d’emploi">&#xf059;</button>
		</div>
	</legend>
	<div class="flex gap-1 fl-column" data-role="wounds-wrapper"><!-- Filled with JS --></div>
	<template>
		<form class="flex-s gap-½ ai-center">

			<div class="fl-1">
				<div class="flex-s gap-½">
					<select class="fl-1" name="opponent-selector" title="Sélectionner un protagoniste" required><!-- filled with JS --></select>
					<input type="text" style="width: 6ch" class="ta-center" name="raw-dmg" placeholder="xd±y" title="Dégâts bruts">
					<input type="text" style="width: 6ch" class="ta-center" name="rd" placeholder="RD" title="RD localisation">
				</div>

				<div class="mt-½ flex-s gap-½">
					<select class="fl-1" name="dmg-type" style="width: 6ch">
						<option value="br">Broyage</option>
						<option value="tr" selected>Tranchant</option>
						<option value="pe">Perforant</option>
						<option value="mn">Mains nues</option>
						<option value="b1">Balle</option>
						<option value="b0">Balle (–)</option>
						<option value="b2">Balle (+)</option>
						<option value="b3">Balle (++)</option>
						<option value="exp">Explosion</option>
					</select>
					<select class="fl-1" name="bullet-type" disabled style="width: 6ch">
						<option value="std">standard</option>
						<option value="bpa">perce-armure</option>
						<option value="bpc">pointe creuse</option>
					</select>
					<select class="fl-1" name="localisation" style="width: 6ch" required>
						<option value="torse">Torse</option>
						<option value="coeur">Cœur</option>
						<option value="crane">Crâne</option>
						<option value="visage">Visage</option>
						<option value="cou">Cou</option>
						<option value="jambe-h">Jambe habile</option>
						<option value="jambe-f">Jambe faible</option>
						<option value="bras-h">Bras habile</option>
						<option value="bras-f">Bras faible</option>
						<option value="pied-h">Pied habile</option>
						<option value="pied-f">Pied faible</option>
						<option value="main-h">Main habile</option>
						<option value="main-f">Main faible</option>
						<option value="oeil">Œil</option>
						<option value="org_gen">Org. gén.</option>
					</select>
				</div>
			</div>

			<div class="flex fl-column gap-1 ai-center">
				<button class="nude" title="Calculer les effets de la blessure">🎲</button>
				<button type="button" class="nude ff-fas clr-white" data-role="delete-wound-row" title="Supprimer cette ligne">&#xf057;</button>
			</div>
		</form>
	</template>
</fieldset>
<dialog data-name="wound-effect-dialog">
	<button data-role="close-modal" class="ff-fas">&#xf00d;</button>
	<h4>Widget Effets d’une blessure</h4>
	<div class="mt-1 flow">
		<p>Pour utiliser ce widget, vous <b>devez</b> avoir défini au moins un <i>Protagoniste</i>.</p>

		<ol class="pl-1 bold-bullet">
			<li>Sélectionner un <b>Protagoniste</b> (ses caractéristiques doivent avoir été renseignées).</li>
			<li>Préciser un <b>code dégâts</b> ou un <b>montant fixe</b> de dégâts.</li>
			<li>Préciser la <b>RD de la localisation</b> (elle vaut 0 si le champ est vide).</li>
			<li>Sélectionner un <b>type de dégâts</b>.</li>
			<li>Si les dégâts sont causés par une balle, sélectionner un <b>type de balle</b> (si ce n’est pas le cas, le sélecteur est désactivé).</li>
			<li>Sélectionner une <b>localisation</b>. Pour un membre, « habile » désigne le côté de la main directrice (le droit pour un droitier), « faible » l’autre côté.</li>
		</ol>
		<p>Le bouton <b>+</b> ajoute une ligne en copiant la dernière, mais pour le protagoniste suivant : la 2<sup>e</sup> ligne vise le 2<sup>e</sup> protagoniste, etc. S’il n’y en a pas, il faut choisir la cible. Les lignes sont conservées dans le navigateur. Si le protagoniste d’une ligne est supprimé, il faut en choisir un autre pour cette ligne.</p>
		<p>Les PdV et les blessures aux membres sont reportés dans <i>Protagonistes</i> et, pour un personnage lié (<b>id_xx</b>), enregistrés sur sa fiche si vous en êtes le MJ. En cas d’erreur, utiliser le bouton <span class="ff-fas">&#xf0e2;</span> de la ligne du protagoniste.</p>
	</div>
</dialog>

<!-- Hémorragie -->
<fieldset data-name="bleeding-widget">
	<legend>Hémorragie</legend>
	<form class="flex-s gap-½">
		<select class="fl-1" name="opponent-selector" title="Sélectionner un protagoniste" required><!-- filled with JS --></select>
		<select class="fl-1" name="severity">
			<option value="0">Moyenne</option>
			<option value="1">Grave</option>
			<option value="2">Très grave</option>
		</select>
		<input type="text" class="ta-center" name="modif" placeholder="±" title="Modificateurs de San">
		<button class="nude">🎲</button>
	</form>
</fieldset>

<!-- Explosion -->
<fieldset data-name="explosion-widget" hidden>
	<legend>Explosions</legend>
	<form class="flex-s gap-½">
		<div class="fl-1">
			<div class="flex-s gap-½ ai-center">
				<input type="text" name="explosion-dmg" class="ta-center fl-1" placeholder="xd±y" title="Dégâts de l’explosion" required>
				<input type="text" name="distance" class="ta-center fl-1" placeholder="Distance" title="Distance de la cible : interne (i), recouvert (r), contact (c) ou distance en mètres." required>
				<input type="text" name="fragmentation-surface" class="ta-center fl-1" placeholder="Surface" title="Surface cible exposée aux fragments (homme de face → 0,75 m²)" required>
				<input type="checkbox" name="is-fragmentation-device" title="Engin explosif à fragmentation ?">
			</div>
		</div>
		<button class="nude">🎲</button>
	</form>
</fieldset>

<!-- Dégâts objets -->
<fieldset data-name="object-damages" hidden>
	<legend>Dégâts aux objets</legend>
	<form class="flex-s gap-½" id="object-damages-widget">
		<div class="fl-1">
			<div class="flex-s gap-½">
				<input type="text" name="pdsm" class="ta-center fl-1" placeholder="PdSm" title="Pts de structure maxi de l’objet" required>
				<input type="text" name="pds" class="ta-center fl-1" placeholder="PdS" title="Pts de structure actuels de l’objet">
				<input type="text" name="integrite" class="ta-center fl-1" placeholder="Intég." title="Intégrité de l’objet" required>
				<input type="text" name="rd" class="ta-center fl-1" placeholder="RD" title="RD de l’objet" required>
				<input type="text" name="dmg-code" class="ta-center fl-1" placeholder="xd±y" title="Dégâts infligés à l’objet" required>
			</div>
			<div class="flex-s mt-½ gap-½">
				<select class="fl-1" name="dmg-type" title="Type de dégâts">
					<option value="normaux">Normaux</option>
					<option value="localises">Localisés</option>
				</select>
				<select class="fl-1" name="object-type" title="Type d’objet">
					<?php foreach (ObjectController::object_types as $index => $object) { ?>
						<option><?= ucfirst($index) ?></option>
					<?php } ?>
				</select>

				<select class="fl-1" name="localisation" title="localisation des dégâts">
					<?php foreach (ObjectController::object_types["générique"]["localisations"] as $index => $object) { ?>
						<option><?= ucfirst($index) ?></option>
					<?php } ?>
				</select>

			</div>
		</div>
		<button class="nude">🎲</button>
	</form>
</fieldset>

<!-- Collision véhicule -->
<fieldset data-name="vehicle-collision" hidden>
	<legend>Collision de véhicules</legend>
	<form class="flex-s gap-½">
		<div class="fl-1 flex-s gap-½">
			<select class="fl-1" name="severity">
				<option value="1">Très Légère</option>
				<option value="2">Légère</option>
				<option value="3">Moyenne</option>
				<option value="4">Grave</option>
				<option value="5">Extrême</option>
			</select>
			<input type="text" name="pdsm" class="ta-center" placeholder="PdSm" style="width: 6ch;" required />
		</div>
		<button class="nude">🎲</button>
	</form>
</fieldset>

<!-- Générateur PNJ -->
<fieldset data-name="npc-generator" hidden>
	<legend>Générer un PNJ</legend>
	<form class="flex-s gap-½">
		<div class="fl-1 flex-s gap-½">
			<select class="fl-1" name="gender">
				<option value="male">Masculin</option>
				<option value="female">Féminin</option>
			</select>
			<select class="fl-1" name="region" title="Région d’origine">
				<option value="artaille">Artaille</option>
				<option value="sordolia">Sordolia</option>
				<option value="lauria">Lauria</option>
				<option value="french">Français</option>
				<option value="american">Américain</option>
				<option value="taol-kaer">Taol Kaer</option>
			</select>
			<select class="fl-1" name="profile" title="profil du PNJ">
				<option value="standard">Standard</option>
				<option value="warrior">Guerrier</option>
			</select>
			<input type="checkbox" name="name-only" title="seulement un nom">
			<?php if ($_SESSION["Statut"] >= 2) : ?>
				<input type="checkbox" name="use-ai" title="utiliser l’IA ?">
			<?php endif; ?>
		</div>
		<button class="nude">🎲</button>
	</form>
</fieldset>

<!-- Jet de réaction -->
<fieldset data-name="widget-reaction" hidden>
	<legend>Jet de réaction</legend>
	<form class="flex-s">
		<div class="fl-1 ta-center">
			<input type="text" name="modifier" class="ta-center" placeholder="±x" title="Modificateur de réaction">
		</div>
		<button class="nude">🎲</button>
	</form>
</fieldset>

<!-- Générateur de trucs divers -->
<fieldset data-name="wild-generator" hidden>
	<legend>Générer un truc</legend>
	<form class="flex-s gap-½">
		<div class="fl-1 flex-s gap-½">
			<select class="fl-1" name="category" required>
				<option value="">--- choisissez une catégorie</option>
				<!-- <option value="fantasy-herbs">Plantes &amp; herbes (medfan)</option> -->
				<optgroup label="Dans un château">
					<option value="castle[couloirs]">Dans les couloirs</option>
					<option value="castle[personnalites]">Personnalités</option>
					<option value="castle[details]">Petits détails sensoriels</option>
				</optgroup>
				<optgroup label="Dans une rue animée (medfan)">
					<option value="fantasy-street[inactifs]">Passants et inactifs</option>
					<option value="fantasy-street[vendeurs-mobiles]">Vendeurs mobiles</option>
					<option value="fantasy-street[charrettes-chariots]">Charrettes &amp; chariots</option>
					<option value="fantasy-street[actifs-divers]">Actifs divers</option>
					<option value="fantasy-street[boutiques-ateliers]">Boutiques &amp; ateliers</option>
					<option value="fantasy-street[animaux-domestiques]">Animaux domestiques</option>
					<option value="fantasy-street[chantiers]">Chantiers</option>
					<option value="fantasy-street[peu-frequent]">Rencontres peu fréquentes</option>
				</optgroup>
				<!-- <option value="books">Titre de livre</option> -->
			</select>
			<?php if ($_SESSION["Statut"] >= 2) : ?>
				<input type="checkbox" name="use-ai" title="utiliser l’IA ?">
			<?php endif; ?>
		</div>
		<button class="nude">🎲</button>
	</form>
</fieldset>

<!-- Explications sur les widgets -->
<dialog data-name="widgets-help">
	<button data-role="close-modal" class="ff-fas">&#xf00d;</button>

	<h4>Widgets à afficher</h4>

	<div class="mt-½" data-role="widget-choices" style="column-count: 2; column-gap: 1em">
		<template>
			<label class="mt-¼ block">
				<input type="checkbox" data-role="show-widget" data-name="{widget-name}">
				<span>{widget title}</span>
			</label>
		</template>
	</div>

</dialog>

<script type="module" src="/scripts/game-table<?= PRODUCTION ? ".min" : "" ?>.js?v=<?= VERSION ?>" defer></script>
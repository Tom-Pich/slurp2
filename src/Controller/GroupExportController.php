<?php

namespace App\Controller;

use App\Entity\Character;
use App\Entity\Group;
use App\Repository\CharacterRepository;
use App\Repository\UserRepository;

/**
 * Export des fiches de PJ d’un groupe, en Markdown, pour le travail sur les scénarios (réservé au MJ du groupe).
 *
 * Contient le résumé du MJ et les notes secrètes des objets.
 * Le fichier est envoyé au navigateur, jamais écrit sur le serveur.
 * Titres en ## et ### : le contenu peut être collé tel quel dans un 0-contexte.md.
 * Pour une sauvegarde complète d’un personnage : CharacterExportController.
 */
class GroupExportController
{
	public function __construct(private Group $group)
	{
	}

	public function download(): void
	{
		$content = $this->getMarkdown();
		$file_name = "pj-" . trim(preg_replace("/[^\p{L}\p{N}]+/u", "-", self::clean($this->group->name)), "-") . ".md";

		header("Content-Type: text/markdown; charset=utf-8");
		header("Content-Disposition: attachment; filename=\"pj.md\"; filename*=UTF-8''" . rawurlencode($file_name));
		header("Cache-Control: no-store");
		echo $content;
	}

	private function getMarkdown(): string
	{
		$blocks = [
			"## PJ – " . self::clean($this->group->name),
			"Généré par le site le " . (new \DateTime("now", new \DateTimeZone("Europe/Paris")))->format("d/m/Y") . ". Ne pas modifier cette section : elle est remplacée à chaque export.",
		];
		foreach ((new CharacterRepository)->getCharactersFromGroup($this->group->id) as $id) {
			array_push($blocks, ...$this->getCharacterBlocks($id));
		}
		return implode("\n\n", $blocks) . "\n";
	}

	/** @return string[] un bloc par rubrique, rubriques vides omises */
	private function getCharacterBlocks(int $id): array
	{
		$character = new Character($id);
		$character->processCharacter(false, true); // sans l’état du moment (blessures, fatigue…)
		$summary = self::clean((new CharacterRepository)->getCharacterSummary($id));

		$sections = [
			"Résumé (MJ)" => $summary ?: "à rédiger",
			"Description" => self::clean($character->description),
			"Caractéristiques" => $this->getAttributes($character),
			...$this->getTraits($character),
			"Compétences" => $this->getSkills($character),
			"Magie" => $this->getMagic($character),
			"Pouvoirs" => $this->getPowers($character),
			"Psi" => $this->getPsi($character),
			"Objets portés" => $this->getCarriedItems($character),
		];

		$player = self::clean((new UserRepository)->getUser($character->id_player)?->login);
		$blocks = ["### " . self::clean($character->name) . ($player ? " ($player)" : "")];
		foreach (array_filter($sections) as $title => $text) {
			$separator = str_starts_with($text, "- ") ? "\n\n" : " ";
			$blocks[] = "**$title** :$separator$text";
		}
		return $blocks;
	}

	private function getAttributes(Character $character): string
	{
		$attributes = $character->attributes;
		$format = fn(array $names) => implode(", ", array_map(fn($name) => "$name {$attributes[$name]}", $names));
		return implode(" ; ", [
			$format(["For", "Dex", "Int", "San", "Per", "Vol"]),
			"Dégâts {$attributes["Dégâts"]["estoc"]}/{$attributes["Dégâts"]["taille"]}, " . $format(["Réflexes", "Sang-Froid", "Vitesse"]),
			$format(["PdV", "PdF", "PdM", "PdE"]),
		]);
	}

	private function getTraits(Character $character): array
	{
		$traits = ["Avantages" => [], "Désavantages" => [], "Travers" => []];
		foreach ($character->avdesav as $trait) {
			$points = $trait["points"];
			$type = $points >= 0 ? "Avantages" : ($points == -1 ? "Travers" : "Désavantages");
			$traits[$type][] = self::clean($trait["nom"]) . ($type === "Travers" ? "" : " ($points)");
		}
		return array_map(fn($list) => implode(" ; ", $list), $traits);
	}

	/** par score décroissant ; « – » (aucun jet possible) en dernier */
	private function getSkills(Character $character): string
	{
		$skills = array_values($character->skills);
		$rank = fn($skill) => is_numeric($skill["score"]) ? $skill["score"] : -1;
		usort($skills, fn($a, $b) => $rank($b) <=> $rank($a));
		return implode(" ; ", array_map(fn($skill) => self::clean($skill["label"]) . " " . $skill["score"], $skills));
	}

	private function getMagic(Character $character): string
	{
		if (!$character->special_traits["magerie"]) return "";

		$lines = [];
		foreach ($character->colleges as $college) {
			$known = $others = [];
			foreach ($character->spells as $spell) {
				if ($spell["id"] < 0 || !$spell["is_castable"] || !in_array($college["id"], $spell["data"]->colleges)) continue;
				$label = self::clean($spell["label"]);
				if ($spell["points"] > 0) $known[] = "$label {$spell["readable_scores"]}";
				else $others[] = $label;
			}
			$line = "- " . self::clean($college["name"]) . " {$college["score"]}";
			if ($known) $line .= "\n  - sorts travaillés : " . implode(" ; ", $known);
			if ($others) $line .= "\n  - autres sorts lançables : " . implode(" ; ", $others);
			$lines[] = $line;
		}
		return implode("\n", $lines);
	}

	private function getPowers(Character $character): string
	{
		if (!$character->special_traits["pouvoirs"]) return "";
		return implode(" ; ", array_map(fn($power) => trim(self::clean($power["label"]) . " " . $power["score"]), $character->powers));
	}

	private function getPsi(Character $character): string
	{
		if (!$character->special_traits["psi"]) return "";

		$lines = [];
		foreach ($character->disciplines as $discipline) {
			$line = "- " . self::clean($discipline["nom"]) . " niv. {$discipline["niv"]}";
			if (!empty($discipline["notes"])) $line .= " (" . self::clean($discipline["notes"]) . ")";
			$powers = [];
			foreach ($character->psi as $power) {
				if ($power["points"] && in_array($discipline["id"], $power["data"]->disciplines)) {
					$powers[] = self::clean($power["data"]->name) . " " . $power["readable-score"];
				}
			}
			if ($powers) $line .= " : " . implode(" ; ", $powers);
			$lines[] = $line;
		}
		return implode("\n", $lines);
	}

	private function getCarriedItems(Character $character): string
	{
		$lines = [];
		foreach ($character->equipment as $place) {
			if (!$place["sur-soi"] || empty($place["liste"])) continue;
			$items = [];
			foreach ($place["liste"] as $item) {
				$text = self::clean($item->name);
				if ($item->notes) $text .= " (" . self::clean($item->notes) . ")";
				if ($item->secret) $text .= " [MJ : " . self::clean($item->secret) . "]";
				$items[] = $text;
			}
			$lines[] = "- " . self::clean($place["nom"]) . " : " . implode(" ; ", $items);
		}
		return implode("\n", $lines);
	}

	/** texte brut : ni balises, ni entités, ni espaces insécables */
	private static function clean(?string $text): string
	{
		$text = html_entity_decode(strip_tags($text ?? ""), ENT_QUOTES | ENT_HTML5);
		$text = str_replace(["\u{00A0}", "\u{202F}"], " ", $text);
		return trim(preg_replace("/\R/u", "\n", $text));
	}
}

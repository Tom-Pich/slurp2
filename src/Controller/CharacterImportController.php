<?php

namespace App\Controller;

use App\Entity\Character;
use App\Repository\AvDesavRepository;
use App\Repository\CharacterRepository;
use App\Repository\EquipmentRepository;
use App\Repository\SkillRepository;

/**
 * Import d’un personnage depuis un fichier JSON (page personnage-gestion, réservé au MJ).
 *
 * Le JSON suit le format de la table persos, avec deux différences :
 * - « liste » : nom de la compétence ou de l’avdésav dans la base. Simple contrôle de l’id, non enregistré.
 * - « Lieu » d’un objet : « pi » (sur soi) ou « pe » (divers), complété par l’id du personnage.
 *
 * {
 *   "Nom": "…", "Pts": 120,
 *   "Caractéristiques": { "For": 10, "Dex": 10, "Int": 10, "San": 10, "Per": 10, "Vol": 10 },
 *   "Avdesav": [
 *     { "id": 129, "liste": "Pacifisme", "nom": "…" (facultatif), "points": -15 (facultatif) },
 *     { "id": 0, "nom": "…" } (travers)
 *   ],
 *   "Compétences": [{ "id": 196, "liste": "Langue complexe", "label": "Latin" (facultatif), "niv": -3 (facultatif : niveau par défaut) }],
 *   "MPP": [], "Sorts": [], "Pouvoirs": [], "Psi": [], (facultatifs, format de la base)
 *   "Description": "…", "Background": "…", "Notes": "…", (facultatifs)
 *   "Résumé": "…", (facultatif, pour le MJ seulement ; absent, le résumé existant est conservé)
 *   "Objets": [{ "Nom": "…", "Lieu": "pi", "Poids": 2.5, "Notes": "…", "Secret": "…" }] (Poids, Notes, Secret facultatifs)
 * }
 */
class CharacterImportController
{
	const NAME_MAX_LENGTH = 50; // colonnes Nom de persos et objets
	const FILE_MAX_SIZE = 200000; // octets
	const ATTRIBUTES = ["For", "Dex", "Int", "San", "Per", "Vol"];
	const RAW_LISTS = ["MPP", "Sorts", "Pouvoirs", "Psi"];
	const TEXTS = ["Description", "Background", "Notes"];

	private array $errors = [];

	public function __construct(private Character $character)
	{
	}

	/**
	 * import – tout ou rien : la moindre erreur annule l’ensemble
	 *
	 * @param  array $file entrée de $_FILES
	 * @return array ["success" => bool, "messages" => string[]]
	 */
	public function import(array $file): array
	{
		$data = $this->readFile($file);
		if ($data !== null) {
			$character_data = $this->parseCharacter($data);
			$items = $this->parseItems($data["Objets"] ?? []);
		}
		if ($this->errors) return ["success" => false, "messages" => $this->errors];

		$character_repo = new CharacterRepository;
		$equipment_repo = new EquipmentRepository;
		$id = $this->character->id;
		$messages = ["Personnage importé."];

		$character_repo->beginTransaction();
		try {
			$character_repo->updateCharacterPlayer($character_data);
			if (isset($data["Résumé"])) $character_repo->updateCharacterSummary($id, strip_tags(trim($data["Résumé"])));

			$has_equipment = !empty($equipment_repo->getCharacterEquipment($id));
			if (!$has_equipment) {
				foreach ($items as $item) $equipment_repo->createEquipment($item);
			} elseif ($items) {
				$messages[] = "Possessions non importées : le personnage en a déjà.";
			}

			// la fiche doit pouvoir être calculée (id de sort ou de pouvoir inexistant, format incorrect…)
			set_error_handler(fn($level, $message) => throw new \ErrorException($message), E_WARNING);
			try {
				(new Character($id))->processCharacter();
			} finally {
				restore_error_handler();
			}

			$character_repo->commit();
		} catch (\Throwable $e) {
			$character_repo->rollBack();
			error_log("[import perso $id] " . $e->getMessage());
			return ["success" => false, "messages" => ["La fiche ne peut pas être enregistrée ou calculée : " . $e->getMessage()]];
		}

		return ["success" => true, "messages" => $messages];
	}

	private function readFile(array $file): ?array
	{
		if (($file["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
			$this->errors[] = "Aucun fichier reçu.";
			return null;
		}
		if ($file["size"] > self::FILE_MAX_SIZE) {
			$this->errors[] = "Fichier trop lourd.";
			return null;
		}
		$data = json_decode(file_get_contents($file["tmp_name"]), true);
		if (!is_array($data)) {
			$this->errors[] = "JSON invalide : " . json_last_error_msg() . ".";
			return null;
		}
		return $data;
	}

	/** données prêtes pour CharacterRepository::updateCharacterPlayer() */
	private function parseCharacter(array $data): array
	{
		$known_keys = ["Nom", "Pts", "Caractéristiques", "Avdesav", "Compétences", "Objets", "Résumé", ...self::RAW_LISTS, ...self::TEXTS];
		$this->checkKeys($data, $known_keys, "Fichier");

		$character = [
			"id" => $this->character->id,
			"Nom" => htmlspecialchars($this->parseLabel($data["Nom"] ?? null, "Nom du personnage")),
			"Pts" => $data["Pts"] ?? null,
			"Caractéristiques" => [],
			"Avdesav" => $this->parseTraits($data["Avdesav"] ?? []),
			"Compétences" => $this->parseSkills($data["Compétences"] ?? []),
			"Portrait" => basename($this->character->portrait), // inchangé
		];

		if (mb_strlen($character["Nom"]) > self::NAME_MAX_LENGTH) $this->errors[] = "Nom du personnage : plus de " . self::NAME_MAX_LENGTH . " caractères.";
		if (!is_int($character["Pts"]) || $character["Pts"] <= 0) $this->errors[] = "Pts : nombre entier positif attendu.";

		$attributes = is_array($data["Caractéristiques"] ?? null) ? $data["Caractéristiques"] : [];
		$this->checkKeys($attributes, self::ATTRIBUTES, "Caractéristiques");
		foreach (self::ATTRIBUTES as $attribute) {
			$value = $attributes[$attribute] ?? null;
			if (!is_int($value) || $value <= 0) $this->errors[] = "Caractéristiques, $attribute : nombre entier positif attendu.";
			$character["Caractéristiques"][$attribute] = $value;
		}

		foreach (self::RAW_LISTS as $key) {
			$character[$key] = $this->parseList($data[$key] ?? [], $key);
		}
		foreach (self::TEXTS as $key) {
			$text = $data[$key] ?? "";
			if (!is_string($text)) $this->errors[] = "$key : texte attendu.";
			else $character[$key] = strip_tags($text);
		}

		if (isset($data["Résumé"]) && !is_string($data["Résumé"])) $this->errors[] = "Résumé : texte attendu.";

		foreach (["Caractéristiques", "Avdesav", "Compétences", ...self::RAW_LISTS] as $key) {
			$character[$key] = json_encode($character[$key], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
		}

		return $character;
	}

	private function parseTraits(mixed $list): array
	{
		$repo = new AvDesavRepository;
		$traits = [];
		foreach ($this->parseList($list, "Avdesav") as $n => $item) {
			$where = "Avdesav n° " . ($n + 1);
			if (!$this->checkEntry($item, ["id", "liste", "nom", "points"], $where)) continue;

			$is_quirk = $item["id"] === 0;
			if (!$is_quirk && !$this->checkListName($item, $repo->getAvDesav($item["id"])?->name, $where)) continue;

			$trait = ["id" => $item["id"]];
			if ($is_quirk || isset($item["nom"])) $trait["nom"] = $this->parseLabel($item["nom"] ?? null, $where);
			if ($is_quirk) $trait["points"] = -1;
			elseif (isset($item["points"])) {
				if (!is_int($item["points"]) && !is_float($item["points"])) $this->errors[] = "$where, points : nombre attendu.";
				$trait["points"] = $item["points"];
			}
			$traits[] = $trait;
		}
		return $traits;
	}

	private function parseSkills(mixed $list): array
	{
		$repo = new SkillRepository;
		$skills = [];
		foreach ($this->parseList($list, "Compétences") as $n => $item) {
			$where = "Compétences n° " . ($n + 1);
			if (!$this->checkEntry($item, ["id", "liste", "label", "niv"], $where)) continue;
			if (!$this->checkListName($item, $repo->getSkill($item["id"])?->name, $where)) continue;

			$skill = ["id" => $item["id"]];
			if (isset($item["niv"])) {
				if (!is_int($item["niv"])) $this->errors[] = "$where, niv : nombre entier attendu.";
				$skill["niv"] = $item["niv"];
			}
			if (isset($item["label"])) $skill["label"] = $this->parseLabel($item["label"], $where);
			$skills[] = $skill;
		}
		return $skills;
	}

	/** données prêtes pour EquipmentRepository::createEquipment() */
	private function parseItems(mixed $list): array
	{
		$items = [];
		foreach ($this->parseList($list, "Objets") as $n => $item) {
			$where = "Objets n° " . ($n + 1);
			if (!is_array($item)) {
				$this->errors[] = "$where : format incorrect.";
				continue;
			}
			$this->checkKeys($item, ["Nom", "Lieu", "Poids", "Notes", "Secret"], $where);

			$name = $this->parseLabel($item["Nom"] ?? null, $where);
			if (mb_strlen($name) > self::NAME_MAX_LENGTH) $this->errors[] = "$where : nom de plus de " . self::NAME_MAX_LENGTH . " caractères ($name).";

			$place = $item["Lieu"] ?? null;
			if (!in_array($place, ["pi", "pe"], true)) {
				$this->errors[] = "$where, Lieu : « pi » (sur soi) ou « pe » (divers) attendu.";
				$place = "pi";
			}

			$weight = $item["Poids"] ?? null;
			if ($weight !== null && !is_int($weight) && !is_float($weight)) $this->errors[] = "$where, Poids : nombre attendu.";

			$items[] = [
				"Nom" => $name,
				"Contenant" => 0,
				"Poids" => $weight,
				"Notes" => empty($item["Notes"]) ? "" : $this->parseLabel($item["Notes"], "$where, Notes"),
				"Secret" => empty($item["Secret"]) ? "" : $this->parseLabel($item["Secret"], "$where, Secret"),
				"Lieu" => $place . "_" . $this->character->id,
				"Groupe" => null,
				"Ordre" => $n + 1,
				"MJ" => $this->character->id_gm ?: $_SESSION["id"],
			];
		}
		return $items;
	}

	private function parseList(mixed $list, string $where): array
	{
		if (is_array($list) && array_is_list($list)) return $list;
		$this->errors[] = "$where : liste attendue.";
		return [];
	}

	/** texte court, affiché ensuite dans un attribut value="…" : pas de guillemets droits */
	private function parseLabel(mixed $text, string $where): string
	{
		if (!is_string($text) || trim($text) === "") {
			$this->errors[] = "$where : texte manquant.";
			return "";
		}
		if (str_contains($text, '"')) $this->errors[] = "$where : guillemets droits interdits ($text).";
		return trim(strip_tags($text));
	}

	private function checkKeys(array $data, array $known_keys, string $where): void
	{
		foreach (array_diff(array_keys($data), $known_keys) as $key) $this->errors[] = "$where : clé inconnue « $key ».";
	}

	private function checkEntry(mixed $item, array $known_keys, string $where): bool
	{
		if (!is_array($item) || !is_int($item["id"] ?? null)) {
			$this->errors[] = "$where : id manquant ou incorrect.";
			return false;
		}
		$this->checkKeys($item, $known_keys, $where);
		return true;
	}

	/** vérifie que l’id existe et correspond bien au nom donné dans « liste » */
	private function checkListName(array $item, ?string $db_name, string $where): bool
	{
		if ($db_name === null) {
			$this->errors[] = "$where : l’id {$item["id"]} n’existe pas.";
			return false;
		}
		$normalize = fn($name) => trim(preg_replace("/[\s\x{00A0}\x{202F}]+/u", " ", html_entity_decode(strip_tags($name))));
		$name = is_string($item["liste"] ?? null) ? $item["liste"] : "";
		if ($normalize($name) !== $normalize($db_name)) {
			$this->errors[] = "$where : l’id {$item["id"]} correspond à « $db_name », pas à « $name ».";
			return false;
		}
		return true;
	}
}

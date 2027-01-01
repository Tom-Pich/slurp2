<?php

namespace App\Entity;

use App\Lib\Firewall;
use App\Lib\Sorter;
use App\Lib\TextParser;
use App\Lib\DiceManager;
use App\Repository\CharacterRepository;
use App\Repository\EquipmentRepository;

class Equipment
{
	public const DAMAGE_CODE_PATTERN = '/[TBP]\.[te]([\+-][0-9]+)*/'; // ex. T.t+1, P.e-2

	// id, Nom, Contenant, Poids, Notes, Secret, Lieu, Groupe, Ordre

	public ?int $id;
	public string $name;
	public bool $isContainer;
	public ?float $weight;
	public ?string $notes;
	public ?string $secret;
	public string $place;
	public ?int $visibleByGroupId;
	public int $order;
	public ?string $containerName = null;
	public int $id_gm;

	public function __construct($data = [])
	{
		//$repo = new EquipmentRepository;
		$this->id = $data["id"] ?? null;
		$this->name = $data["Nom"] ?? "";
		$this->isContainer = $data["Contenant"] ?? false;
		$this->weight = $data["Poids"] ?? null;
		$this->notes = $data["Notes"] ?? null;
		$this->secret = $data["Secret"] ?? null;
		$this->place = $data["Lieu"] ?? "pi_0";
		$this->visibleByGroupId = $data["Groupe"] ?? null;
		$this->order = $data["Ordre"] ?? 1;
		$this->id_gm = $data["MJ"] ?? 0;
	}

	public static function isCarriedFromIndex(int $id, array $places_by_id): bool
	{
		$visited = [];
		while (isset($places_by_id[$id]) && !isset($visited[$id])) {
			$visited[$id] = true;
			$place = $places_by_id[$id];
			$prefix = substr($place, 0, 3);
			if ($prefix === "pi_") return true;
			if ($prefix === "pe_") return false;
			$id = (int) substr($place, 3); // on monte d'un niveau
		}
		return false;
	}

	// detects if a container is inside itself (directly or not) after character save
	// current_id is a recursive var with container id
	public static function detectLocationLoop(int $id_object, array $post): bool
	{
		$visited = [];
		$id = $id_object;
		while (isset($post["objet"][$id]["Lieu"])) {
			if (!preg_match('/^ct_(\d+)$/', $post["objet"][$id]["Lieu"], $m)) return false; // racine atteinte (pi_, pe_, ou lieu invalide)
			$id = (int) $m[1];
			if ($id === $id_object) return true;
			if (isset($visited[$id])) return false; // boucle qui n'implique pas cet objet : ses membres sont bloqués par leur propre contrôle
			$visited[$id] = true;
		}
		return false; // conteneur absent du POST
	}

	/**
	 * @param int|string $ref object id (int) or location code
	 * @return ?int owner id or 0
	 */
	public static function getEquipmentOwnerId(int|string $ref): int
	{
		$location = is_int($ref) ? (new EquipmentRepository)->getEquipmentPlace($ref) : $ref;
		$visited = [];
		while ($location && preg_match('/^(pi|pe|ct)_(\d+)$/', $location, $m)) {
			if ($m[1] !== "ct") return (int) $m[2];
			$id = (int) $m[2];
			if (isset($visited[$id])) return 0; // boucle
			$visited[$id] = true;
			$location = (new EquipmentRepository)->getEquipmentPlace($id);
		}
		return 0;
	}

	/* public static function getCarriedWeight(int $character_id): float
	{
		$repo = new EquipmentRepository;
		$carried_items = $repo->getCharacterEquipment($character_id, true);
		$carried_weight = 0;
		foreach ($carried_items as $item) {
			$carried_weight += $item->weight;
		}
		return $carried_weight;
	} */

	private static function hasChanged(array $new, ?array $old): bool
	{
		if ($old === null) return true; // objet inconnu en base → on laisse le comportement actuel
		foreach (["Nom", "Contenant", "Notes", "Secret", "Lieu", "Groupe", "Ordre", "MJ"] as $key) {
			if (!array_key_exists($key, $new)) continue; // ex. "Secret" absent pour un joueur
			if ((string) ($new[$key] ?? "") !== (string) ($old[$key] ?? "")) return true;
		}
		// Poids : null et 0 sont deux valeurs différentes
		if (($new["Poids"] === null) !== ($old["Poids"] === null)) return true;
		return $new["Poids"] !== null && (float) $new["Poids"] !== (float) $old["Poids"];
	}

	public static function processEquipmentList(array $raw_equipment, array $state = []): array
	{
		$equipment = [
			"pi" => ["id" => 0, "nom" => "Sur soi", "liste" => [], "poids" => 0, "ordre" => null, "ordre-par-defaut" => 2, "sur-soi" => true, "lieu" => "pi"],
		];

		// new 26-10-24 - éviter les appels en BDD inutiles
		$names_by_id = [];
		$places_by_id = [];
		foreach ($raw_equipment as $item) {
			$names_by_id[$item->id] = $item->name;
			$places_by_id[$item->id] = $item->place;
		}
		// fin

		foreach ($raw_equipment as $item) {

			if ($item->isContainer) {
				$parent_name = str_starts_with($item->place, "ct_")
					? ($names_by_id[(int) substr($item->place, 3)] ?? null)
					: null;
				$equipment["ct_" . $item->id] = [
					"id" => $item->id,
					"nom" => $item->name . ($parent_name ? (" (" . $parent_name . ")") : ""),
					"liste" => [],
					"poids" => $item->weight,
					"ordre" => null,
					"ordre-par-defaut" => $item->order + 1,
					"groupe" => $item->visibleByGroupId,
					"non-vide" => false,
					"sur-soi" => self::isCarriedFromIndex($item->id, $places_by_id),
					"dans-contenant" => !!$parent_name,
					"lieu" => "ct_" . $item->id
				];
			}
		}

		$equipment["pe"] = ["id" => 0, "nom" => "Divers", "liste" => [], "poids" => 0,  "ordre" => null, "ordre-par-defaut" => 1000, "sur-soi" => false, "lieu" => "pe"];

		foreach ($raw_equipment as $item) {
			// filling equipment sublists
			if (substr($item->place, 0, 3) === "pi_") {
				$equipment["pi"]["liste"][] = $item;
				$equipment["pi"]["poids"] += $item->isContainer ? 0 : $item->weight;
				$equipment["pi"]["ordre"] = $equipment["pi"]["ordre"] ?? $item->order;
			} elseif (substr($item->place, 0, 3) === "pe_") {
				$equipment["pe"]["liste"][] = $item;
				$equipment["pe"]["poids"] += $item->isContainer ? 0 : $item->weight;
				$equipment["pe"]["ordre"] = $equipment["pe"]["ordre"] ?? $item->order;
			} elseif (substr($item->place, 0, 3) === "ct_") {
				$equipment[$item->place]["liste"][] = $item;
				$equipment[$item->place]["poids"] += $item->isContainer ? 0 : $item->weight;
				$equipment[$item->place]["non-vide"] = true;
				$equipment[$item->place]["ordre"] = $equipment[$item->place]["ordre"] ?? $item->order;
			}

			// processing state counters to be displayed as meter in state section of character
			if (!empty($state)) {
				$counter = TextParser::parseObjectCounter($item->name);
				if (!empty($counter)) {
					if (!isset($state["Compteurs-equipement"])) $state["Compteurs-equipement"] = [];
					$state["Compteurs-equipement"][] = $counter;
				}
			}
		}

		foreach ($equipment as $index => $sub_list) {
			$equipment[$index]["ordre"] = $sub_list["ordre"] ?? $sub_list["ordre-par-defaut"];
		}

		$equipment = Sorter::sort($equipment, "ordre");
		return [$equipment, $state];
	}

	/**
	 * processEquipmentSubmit – enregistre les possessions, depuis une fiche de personnage ou le gestionnaire du MJ \
	 * Le MJ des objets et les droits sont établis ici, jamais d’après le formulaire : une fiche restée ouverte
	 * peut être périmée, une requête peut être forgée.
	 */
	public static function processEquipmentSubmit(array $post)
	{
		$order = 0;
		$repo = new EquipmentRepository;
		$repo_characters = new CharacterRepository;

		try {
			// objet modifié dans une fiche de personnage
			$post["objet"] = $post["objet"] ?? [];
			$post["nouvel-objet"] = $post["nouvel-objet"] ?? [];
			if ($post["objet"] || $post["nouvel-objet"]) {
				$character = new Character((int) ($post["id_perso"] ?? 0));
				Firewall::check(isset($character->id) && $character->checkClearance());

				$owned_ids = [];
				$allowed_places = ["pi_" . $character->id, "pe_" . $character->id];
				foreach ($repo->getCharacterEquipment($character->id) as $owned_item) {
					$owned_ids[] = $owned_item->id;
					if ($owned_item->isContainer) $allowed_places[] = "ct_" . $owned_item->id;
				}
				if ($character->id_group) { // transfert à un membre du groupe
					foreach ($repo_characters->getCharactersFromGroup($character->id_group) as $member_id) $allowed_places[] = "pi_" . $member_id;
				}
			}
			$ids = array_filter(array_map("intval", array_keys($post["objet"])));
			$existing = $repo->getEquipmentByIds($ids);
			foreach ($post["objet"] as $id => $item) {
				$order++;
				if (!in_array((int) $id, $owned_ids, true)) continue; // objet d’un autre, ou transféré entre-temps
				if ($id && empty($item["Nom"])) {
					$repo->makeItemOrphan($id); // objet dont le nom a été effacé → objet orphelin
				} else {

					$formatted_item = [];
					$formatted_item["id"] = (int) $id;
					$formatted_item["Nom"] = trim(strip_tags($item["Nom"]), "* ");

					// contenant ou pas ?
					$formatted_item["Contenant"] = (int) $item["Contenant"];
					if (!empty($post["sub-list"][$id]["Contenant-off"]) && empty($repo->getEquipmentFromPlace("ct_" . $id))) {
						// si on décoche la case "contenant" de la sous-liste associée et que le contenant est vide
						$formatted_item["Contenant"] = 0;
					}
					if (substr($item["Nom"], 0, 1) === "*") {
						// si on déclare l’object comme contenant
						$formatted_item["Contenant"] = 1;
					}

					$formatted_item["Poids"] = $item["Poids"] !== "" ? (float) $item["Poids"] : null;
					$formatted_item["Notes"] = strip_tags($item["Notes"]);
					if (isset($item["Secret"]) && $character->isGameMaster()) $formatted_item["Secret"] = strip_tags($item["Secret"]);
					$formatted_item["Lieu"] = in_array($item["Lieu"], $allowed_places, true) ? $item["Lieu"] : $existing[(int) $id]["Lieu"];
					// partage avec un autre groupe que l’actuel (fiche périmée) : ignoré
					$shared_group = (int) ($post["sub-list"][$id]["Groupe"] ?? 0);
					$formatted_item["Groupe"] = $shared_group && $shared_group === $character->id_group ? $shared_group : null;
					$formatted_item["Ordre"] = (int) $order;
					$formatted_item["MJ"] = $character->id_gm;

					// Détection d’une boucle infinie de contenant (A est dans B qui est lui-même dans A)
					$creates_loop = false;
					if ($formatted_item["Contenant"]) {
						$item_is_in_container = substr($formatted_item["Lieu"], 0, 3) === "ct_";
						if ($item_is_in_container) {
							$creates_loop = self::detectLocationLoop($formatted_item["id"], $post);
						}
					}

					if (!$creates_loop && self::hasChanged($formatted_item, $existing[$formatted_item["id"]] ?? null)) {
						$repo->setEquipment($formatted_item);
						//error_log("UPDATE objet " . $formatted_item["id"]);
					}
				}
			}

			// objet créé sur fiche de personnage
			foreach ($post["nouvel-objet"] as $item) {
				$formatted_item = [];
				$formatted_item["Nom"] = trim(strip_tags($item["Nom"]), "* ");
				$formatted_item["Contenant"] = (int) (substr($item["Nom"], 0, 1) === "*");
				$formatted_item["Poids"] = $item["Poids"] !== "" ? (float) $item["Poids"] : null;
				$formatted_item["Notes"] = "";
				$formatted_item["Secret"] = "";
				$formatted_item["Lieu"] = in_array($item["Lieu"], $allowed_places, true) ? $item["Lieu"] : "pi_" . $character->id;
				$formatted_item["Groupe"] = null;
				$formatted_item["Ordre"] = 99;
				$formatted_item["MJ"] = $character->id_gm;
				if (!empty($formatted_item["Nom"])) {
					$repo->createEquipment($formatted_item);
				}
			}

			// post depuis le gestionnaire du MJ
			$post["objet-gestionnaire"] = $post["objet-gestionnaire"] ?? [];
			if ($post["objet-gestionnaire"]) {
				Firewall::filter(2);
				$is_admin = $_SESSION["Statut"] === 3;
				$orphans_gm = []; // id => MJ des orphelins que l’utilisateur peut gérer
				foreach ($repo->getOrphanEquipment($is_admin ? null : $_SESSION["id"]) as $orphan) $orphans_gm[$orphan->id] = $orphan->id_gm;
				$gm_characters_id = $is_admin ? $repo_characters->getAllCharacters() : $repo_characters->getCharactersFromGM($_SESSION["id"]);
			}
			foreach ($post["objet-gestionnaire"] as $item) {
				$formatted_item = [];
				$formatted_item["id"] = (int) $item["id"];
				if ($formatted_item["id"] && !isset($orphans_gm[$formatted_item["id"]])) continue; // pas (ou plus) un orphelin de ce MJ
				$formatted_item["Nom"] = trim(strip_tags($item["Nom"]), "* ");
				$formatted_item["Contenant"] = (int) isset($item["Contenant"]);
				$formatted_item["Poids"] = $item["Poids"] !== "" ? (float) $item["Poids"] : null;
				$formatted_item["Notes"] = strip_tags($item["Notes"]);
				$formatted_item["Secret"] = strip_tags($item["Secret"]);
				$formatted_item["Lieu"] = strip_tags($item["Lieu"]);
				$formatted_item["Groupe"] = null;
				$formatted_item["Ordre"] = 99;
				$formatted_item["MJ"] = $orphans_gm[$formatted_item["id"]] ?? $_SESSION["id"];

				// attribution à un personnage : l’objet prend son MJ (0 sans groupe)
				$owner_id = self::getEquipmentOwnerId($formatted_item["Lieu"]);
				if ($owner_id && in_array($owner_id, $gm_characters_id, true)) $formatted_item["MJ"] = (new Character($owner_id))->id_gm;
				elseif ($owner_id) $formatted_item["Lieu"] = "pi_0";

				if ($formatted_item["id"] && $formatted_item["Nom"]) {
					$repo->setEquipment($formatted_item);
				} elseif ($formatted_item["id"] && !$formatted_item["Nom"]) {
					$repo->deleteEquipment($formatted_item["id"]);
				} elseif (!$formatted_item["id"] && $formatted_item["Nom"]) {
					unset($formatted_item["id"]);
					$repo->createEquipment($formatted_item);
				}
			}
		} catch (\Throwable $e) {
			$repo->rollBack();
			throw $e; // ne pas avaler l'erreur
		}
	}

	/**
	 * notes de l’objet, avec les codes de dégâts remplacés par les dégâts effectifs
	 * † : maniement à deux mains optionnel (dégâts à 1 et 2 mains) ; ‡ : obligatoire (dégâts à 2 mains)
	 */
	public function getNotesWithDamages(int $for): string
	{
		$notes = $this->notes ?? "";
		if (!preg_match(self::DAMAGE_CODE_PATTERN, $notes)) return $notes;

		$optional_2M = str_contains($notes, "†");
		$mandatory_2M = !$optional_2M && str_contains($notes, "‡");

		$notes = preg_replace_callback(self::DAMAGE_CODE_PATTERN, function ($matches) use ($for, $optional_2M, $mandatory_2M) {
			$code = $matches[0];
			if ($optional_2M) return self::evaluateDamages($for, $code, "1M") . " (1M) / " . self::evaluateDamages($for, $code, "2M-opt") . " (2M)";
			if ($mandatory_2M) return self::evaluateDamages($for, $code, "2M") . " (2M)";
			return self::evaluateDamages($for, $code);
		}, $notes);

		return trim(preg_replace('/\s*[†‡]/u', "", $notes)); // symboles devenus inutiles
	}

	public static function evaluateDamages(int $for, string $code, string $hands = "1M")
	{
		preg_match('/^[TBP]\.[te]([\+-][0-9]+){0,}$/', $code, $matches);
		$code = $matches[0] ?? null;
		if (empty($code)) {
			return "invalid code";
		}

		$base = Attribute::getDamages($for);

		switch ($hands) {
			case "2M-opt":
				$hands_modifier = (int) $base['taille'];
				break;

			case "2M":
				$hands_modifier = (int) $base['taille'] - 1;
				break;

			default:
				$hands_modifier = 0;
		}

		$type = substr($code, 0, 1); // P, T ou B
		$matching_base = (substr($code, 2, 1) === 'e') ? $base['estoc'] : $base['taille'];
		$weapon_modifier = TextParser::parseModifiersChain(substr($code, 3));
		$global_modifier = TextParser::parseInt2Modif($weapon_modifier + $hands_modifier);
		$processed_damages = DiceManager::diceParser($matching_base . $global_modifier);
		$display_damages = $type . "." . $processed_damages;

		return $display_damages;
	}
}

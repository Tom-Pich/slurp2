<?php

namespace App\Repository;

use App\Entity\Equipment;

class EquipmentRepository extends AbstractRepository
{
	// id, Nom, Contenant, Poids, Notes, Secret, Lieu, Groupe, Ordre

	public function getEquipment(int $id): Equipment
	{
		$query = $this->db->prepare("SELECT * FROM objets WHERE id = ?");
		$query->execute([$id]);
		$item = $query->fetch(\PDO::FETCH_ASSOC);
		$object = new Equipment($item);
		return $object;
	}

	public function getEquipmentByIds(array $ids): array
	{
		if (empty($ids)) return [];
		$placeholders = implode(",", array_fill(0, count($ids), "?"));
		$query = $this->db->prepare("SELECT * FROM objets WHERE id IN ($placeholders)");
		$query->execute(array_values($ids));
		$indexed = [];
		foreach ($query->fetchAll(\PDO::FETCH_ASSOC) as $row) {
			$indexed[$row["id"]] = $row;
		}
		$query->closeCursor();
		return $indexed;
	}

	/* public function getEquipmentName(int $id): string{
		$query = $this->db->prepare("SELECT Nom FROM objets WHERE id = ?");
		$query->execute([$id]);
		$item = $query->fetch(\PDO::FETCH_ASSOC);
		return $item["Nom"];
	} */

	public function getEquipmentFromPlace(string $place_code): array
	{
		$query = $this->db->prepare("SELECT * FROM objets WHERE lieu = ? ORDER BY Ordre, id");
		$query->execute([$place_code]);
		$items = $query->fetchAll(\PDO::FETCH_ASSOC);
		$query->closeCursor();

		return $items;
	}

	public function getEquipmentPlace(int $id): ?string
	{
		$query = $this->db->prepare("SELECT id, Lieu FROM objets WHERE id = ?");
		$query->execute([$id]);
		$item = $query->fetch(\PDO::FETCH_ASSOC);
		$query->closeCursor();
		return $item["Lieu"] ?? null;
	}

	public function getCharacterEquipment(int $id, bool $only_carried_equipment = false): array
	{
		/* if ($only_carried_equipment) {
			$query = $this->db->prepare("SELECT * FROM objets WHERE lieu = ? ORDER BY Ordre, id");
			$query->execute(["pi_" . $id]);
		} else {
			$query = $this->db->prepare("SELECT * FROM objets WHERE lieu = ? OR lieu = ? ORDER BY Ordre, id");
			$query->execute(["pi_" . $id, "pe_" . $id]);
		}
		$items = $query->fetchAll(\PDO::FETCH_ASSOC);
		$query->closeCursor();

		$containers_id = [];
		$repeat = true;
		while ($repeat === true) {
			$repeat = false;
			foreach ($items as $item) {
				if ($item["Contenant"] && !in_array($item["id"], $containers_id)) {
					$repeat = true;
					$containers_id[] = $item["id"];
					$container_items = $this->getEquipmentFromPlace("ct_" . $item["id"]);
					$items = array_merge($items, $container_items);
				}
			}
		} */

		$places = $only_carried_equipment ? ["pi_" . $id] : ["pi_" . $id, "pe_" . $id];
		$placeholders = implode(",", array_fill(0, count($places), "?"));

		$query = $this->db->prepare("
			WITH RECURSIVE tree AS (
				SELECT * FROM objets WHERE Lieu IN ($placeholders)
				UNION ALL
				SELECT o.* FROM objets o
				JOIN tree t ON t.Contenant = 1 AND o.Lieu = CONCAT('ct_', t.id)
			)
			SELECT * FROM tree ORDER BY Ordre, id
		");
		$query->execute($places);
		$items = $query->fetchAll(\PDO::FETCH_ASSOC);
		$query->closeCursor();

		$objects = [];
		foreach ($items as $item) {
			$object = new Equipment($item);
			$objects[] = $object;
		}

		return $objects;
	}

	/* public function getCommonGroupEquipmentOld(int $group_id): array
	{
		$query = $this->db->prepare("SELECT * FROM objets WHERE Groupe = ? ORDER BY Ordre, id");
		$query->execute([$group_id]);
		$items = $query->fetchALL(\PDO::FETCH_ASSOC);
		$query->closeCursor();

		$containers_id = [];
		$repeat = true;
		$group_list = [];
		while ($repeat === true) {
			$repeat = false;
			foreach ($items as $item) {
				if ($item["Contenant"] && !in_array($item["id"], $containers_id)) {
					$repeat = true;
					$containers_id[] = $item["id"];
					$owner_id = Equipment::getEquipmentOwnerId($item["id"]);
					$owner_name = ((new CharacterRepository)->getCharacterRef($owner_id))["Nom"];
					$container_items = $this->getEquipmentFromPlace("ct_" . $item["id"]);
					$items = array_merge($items, $container_items);
					$group_list[$item["Nom"] . " (" . $owner_name . ")"] = $container_items;
				}
			}
		}


		return $group_list;
	} */

	public function getCommonGroupEquipment(int $group_id): array
	{
		// 1. objets partagés avec le groupe + tout leur contenu
		$query = $this->db->prepare("
			WITH RECURSIVE tree AS (
				SELECT * FROM objets WHERE Groupe = ?
				UNION
				SELECT o.* FROM objets o
				JOIN tree t ON t.Contenant = 1 AND o.Lieu = CONCAT('ct_', t.id)
			)
			SELECT * FROM tree ORDER BY Ordre, id
		");
		$query->execute([$group_id]);
		$items = $query->fetchAll(\PDO::FETCH_ASSOC);
		$query->closeCursor();
		if (empty($items)) return [];

		// 2. nom du propriétaire de chaque objet partagé (remontée des contenants)
		$query = $this->db->prepare("
			WITH RECURSIVE up AS (
				SELECT id AS start_id, Lieu, 0 AS depth FROM objets WHERE Groupe = ? AND Contenant = 1
				UNION ALL
				SELECT up.start_id, o.Lieu, up.depth + 1
				FROM up JOIN objets o ON LEFT(up.Lieu, 3) = 'ct_' AND o.id = CAST(SUBSTRING(up.Lieu, 4) AS UNSIGNED)
				WHERE up.depth < 20
			)
			SELECT up.start_id, p.Nom
			FROM up JOIN persos p ON up.Lieu IN (CONCAT('pi_', p.id), CONCAT('pe_', p.id))
		");
		$query->execute([$group_id]);
		$owners = $query->fetchAll(\PDO::FETCH_KEY_PAIR); // id objet partagé → nom du perso
		$query->closeCursor();

		// 3. assemblage en mémoire
		$by_id = [];
		$contents_by_place = [];
		foreach ($items as $item) {
			$by_id[$item["id"]] = $item;
			$contents_by_place[$item["Lieu"]][] = $item;
		}

		// remonte jusqu'à l'objet partagé « racine » (celui dont le parent n'est pas dans l'arbre)
		$find_root_id = function (array $item) use ($by_id) {
			$seen = [];
			while (str_starts_with($item["Lieu"], "ct_")) {
				$parent_id = (int) substr($item["Lieu"], 3);
				if (!isset($by_id[$parent_id]) || isset($seen[$parent_id])) break;
				$seen[$parent_id] = true;
				$item = $by_id[$parent_id];
			}
			return $item["id"];
		};

		$group_list = [];
		foreach ($items as $item) {
			if (!$item["Contenant"]) continue;
			$owner_name = $owners[$find_root_id($item)] ?? "";
			$group_list[$item["Nom"] . " (" . $owner_name . ")"] = $contents_by_place["ct_" . $item["id"]] ?? [];
		}

		return $group_list;
	}

	public static function creates_loop(int $id_object, array $indexed_places, ?array $container_chain = NULL)
	{
		if (is_null($container_chain)) $container_chain = [];

		$place = $indexed_places[$id_object];
		$place_prefix = substr($place, 0, 3);
		if (in_array($place_prefix, ["pi_", "pe_"])) return false;
		$id_container = (int) substr($place, 3);
		if (in_array($id_container, $container_chain)) return true;
		$container_chain[] = $id_container;
		return self::creates_loop($id_container, $indexed_places, $container_chain); // on examine le container parent
	}

	/* public function getOrphanEquipmentOld(?int $id_mj = null): array
	{
		if ($id_mj === NULL) {
			$items_query = $this->db->query("SELECT id, Lieu FROM objets");
		} else {
			$items_query = $this->db->prepare("SELECT id, Lieu FROM objets WHERE MJ IN (0, ?)");
			$items_query->execute([$id_mj]);
		}
		$items_id_place_list = $items_query->fetchAll(\PDO::FETCH_ASSOC);
		$indexed_place_list = [];
		foreach ($items_id_place_list as $item) {
			$indexed_place_list[$item["id"]] = $item["Lieu"]; // id_objet => lieu
		}

		$characters_query = $this->db->query("SELECT id FROM persos");
		$character_ids = $characters_query->fetchAll(\PDO::FETCH_COLUMN);

		$container_query = $this->db->query("SELECT id FROM objets WHERE Contenant = 1");
		$container_ids = $container_query->fetchAll(\PDO::FETCH_COLUMN);

		$orphan_items = [];
		foreach ($indexed_place_list as $item_id => $place) {
			$place_prefix = substr($place, 0, 3);
			$place_id = (int) substr($place, 3);
			$has_inconsistent_place = empty($place) || !in_array($place_prefix, ["pi_", "pe_", "ct_"]);
			$has_inexistant_owner = in_array($place_prefix, ["pi_", "pe_"]) && !in_array($place_id, $character_ids);
			$is_in_inexistant_container = $place_prefix === "ct_" && !in_array($place_id, $container_ids);
			$is_container = in_array($item_id, $container_ids);
			$creates_loop = $is_container && self::creates_loop($item_id, $indexed_place_list);
			if ($creates_loop) {
				// grosse prise de tête avec boucles infinies dans plein de méthodes → makeItemOphan règle tout
				$has_inconsistent_place = true;
				$this->makeItemOrphan($item_id);
			}
			if ($has_inconsistent_place || $has_inexistant_owner || $is_in_inexistant_container) {
				$object = $this->getEquipment($item_id);
				$orphan_items[] = $object;
			}
		}

		// fetch content of orphan containers (recursive)
		$search_items_in_orphan_container = true;
		$inspected_orphan_containers_id = [];
		while ($search_items_in_orphan_container) {
			$search_items_in_orphan_container = false;
			$insertion_index_modifier = 0; // adjust contained object in the right position
			foreach ($orphan_items as $index => $item) {
				if ($item->isContainer && !in_array($item->id, $inspected_orphan_containers_id)) {
					$inspected_orphan_containers_id[] = $item->id;
					$search_items_in_orphan_container = true;
					$item_content = $this->getEquipmentFromPlace("ct_" . $item->id);
					$orphan_container_content = [];
					foreach ($item_content as $item_in_orphan_container) {
						$orphan_container_content[] = new Equipment($item_in_orphan_container);
					}
					array_splice($orphan_items, $index + 1 + $insertion_index_modifier, 0, $orphan_container_content);
					$insertion_index_modifier += count($orphan_container_content);
				}
			}
		}

		return $orphan_items;
	} */

	public function getOrphanEquipment(?int $id_mj = null): array
	{
		$query = $this->db->query("
			WITH RECURSIVE attached AS (
				SELECT o.id, o.Contenant FROM objets o
				JOIN persos p ON o.Lieu IN (CONCAT('pi_', p.id), CONCAT('pe_', p.id))
				UNION
				SELECT o.id, o.Contenant FROM objets o
				JOIN attached a ON a.Contenant = 1 AND o.Lieu = CONCAT('ct_', a.id)
			)
			SELECT o.* FROM objets o
			LEFT JOIN attached a ON a.id = o.id
			WHERE a.id IS NULL
			ORDER BY o.Ordre, o.id
		");
		$orphans = array_column($query->fetchAll(\PDO::FETCH_ASSOC), null, "id"); // id => ligne
		$query->closeCursor();

		// parents de chaque orphelin
		$parent_of = [];
		foreach ($orphans as $id => $item) {
			$parent_of[$id] = null;
			if (preg_match('/^ct_(\d+)$/', (string) $item["Lieu"], $m)) {
				$parent_id = (int) $m[1];
				if (isset($orphans[$parent_id]) && $orphans[$parent_id]["Contenant"]) $parent_of[$id] = $parent_id;
			}
		}

		// détection de cycles : 1 = chemin en cours, 2 = chemin validé
		$state = [];
		foreach (array_keys($parent_of) as $start) {
			$path = [];
			$current = $start;
			while ($current !== null && !isset($state[$current])) {
				$state[$current] = 1;
				$path[] = $current;
				$current = $parent_of[$current];
			}
			if ($current !== null && $state[$current] === 1) { // on est retombé sur le chemin en cours → cycle
				$this->makeItemOrphan($current); // un seul détachement suffit à casser la boucle
				$parent_of[$current] = null;
				$orphans[$current]["Lieu"] = "pi_0";
			}
			foreach ($path as $id) $state[$id] = 2;
		}

		$roots = [];
		$children = [];
		foreach ($orphans as $id => $item) {
			if ($parent_of[$id] === null) $roots[] = $item;
			else $children[$parent_of[$id]][] = $item;
		}

		$result = [];
		$append = function (array $item) use (&$append, &$result, $children) {
			$result[] = new Equipment($item);
			foreach ($children[$item["id"]] ?? [] as $child) $append($child);
		};
		foreach ($roots as $root) {
			if ($id_mj !== null && !in_array((int) $root["MJ"], [0, $id_mj], true)) continue; // le MJ de la racine s'applique à tout son contenu
			$append($root);
		}

		return $result;
	}

	public function setEquipment($data): void
	{
		if (isset($data["Secret"])) {
			$query = $this->db->prepare("UPDATE objets set Nom = :Nom, Contenant = :Contenant , Poids = :Poids, Notes = :Notes, Secret = :Secret, Lieu = :Lieu, Groupe = :Groupe, Ordre = :Ordre, MJ = :MJ WHERE id = :id");
		} else {
			$query = $this->db->prepare("UPDATE objets set Nom = :Nom, Contenant = :Contenant , Poids = :Poids, Notes = :Notes, Lieu = :Lieu, Groupe = :Groupe, Ordre = :Ordre, MJ = :MJ WHERE id = :id");
		}

		$query->execute($data);
		$query->closeCursor();
	}

	/**
	 * setCharactersEquipmentGM – attribue un MJ à toutes les possessions de personnages, contenu des contenants compris
	 *
	 * @param bool $unshare annule aussi le partage des contenants avec le groupe
	 */
	public function setCharactersEquipmentGM(array $character_ids, int $id_gm, bool $unshare = false): void
	{
		if (empty($character_ids)) return;
		$places = [];
		foreach ($character_ids as $id) array_push($places, "pi_" . $id, "pe_" . $id);
		$placeholders = implode(",", array_fill(0, count($places), "?"));

		// deux requêtes : MariaDB n’accepte pas WITH devant UPDATE
		$query = $this->db->prepare("
			WITH RECURSIVE tree AS (
				SELECT id, Contenant FROM objets WHERE Lieu IN ($placeholders)
				UNION
				SELECT o.id, o.Contenant FROM objets o
				JOIN tree t ON t.Contenant = 1 AND o.Lieu = CONCAT('ct_', t.id)
			)
			SELECT id FROM tree
		");
		$query->execute($places);
		$ids = $query->fetchAll(\PDO::FETCH_COLUMN);
		$query->closeCursor();
		if (empty($ids)) return;

		$placeholders = implode(",", array_fill(0, count($ids), "?"));
		$query = $this->db->prepare("UPDATE objets SET MJ = ?" . ($unshare ? ", Groupe = NULL" : "") . " WHERE id IN ($placeholders)");
		$query->execute([$id_gm, ...$ids]);
		$query->closeCursor();
	}

	public function deleteEquipment($id): void
	{
		$query = $this->db->prepare("DELETE from objets WHERE id = ?");
		$query->execute([$id]);
		$query->closeCursor();
	}

	public function createEquipment($data): void
	{
		$query = $this->db->prepare("INSERT into objets (Nom, Contenant, Poids, Notes, Secret, Lieu, Groupe, Ordre, MJ) values (:Nom, :Contenant, :Poids, :Notes, :Secret, :Lieu, :Groupe, :Ordre, :MJ)");
		$query->execute($data);
		$query->closeCursor();
	}

	public function makeItemOrphan(int $id): void
	{
		$query = $this->db->prepare("UPDATE objets set Lieu = :Lieu, Groupe = :Groupe, Ordre = :Ordre WHERE id = :id");
		$query->execute(["id" => $id, "Lieu" => "pi_0", "Groupe" => null, "Ordre" => 1000]);
		$query->closeCursor();
	}
}

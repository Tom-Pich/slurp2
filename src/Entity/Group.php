<?php

namespace App\Entity;

use App\Repository\CharacterRepository;
use App\Repository\EquipmentRepository;
use App\Repository\GroupRepository;

class Group
{
	public ?int $id;
	public string $name;
	public int $id_gm;

	public function __construct(array $data = [])
	{
		/* $this->id = $data["id"] ?? 0;
		if($this->id){
			$this->name = $data["Nom"];
			$this->id_gm = $data["MJ"] ?? 0;
		} */
		$this->id = $data["id"];
		$this->name = $data["Nom"];
		$this->id_gm = $data["MJ"] ?? 0;
	}

	public static function processGroupsSubmit($post)
	{
		foreach ($post["groupes"] as $id => $group) {
			$group["id"] = (int) $id;
			$group["Nom"] = strip_tags(trim($group["Nom"]));
			$group["MJ"] = (int) $group["MJ"];

			$repo = new GroupRepository;
			if ($group["id"]) {
				$old_id_gm = $repo->getGroup($group["id"])?->id_gm;
				$repo->updateGroup($group);
				if ($old_id_gm !== null && $old_id_gm !== $group["MJ"]) {
					// les possessions suivent le MJ, y compris celles des personnages archivés ou morts
					$character_ids = (new CharacterRepository)->getCharactersFromGroup($group["id"], false);
					(new EquipmentRepository)->setCharactersEquipmentGM($character_ids, $group["MJ"]);
				}
			} elseif ($group["Nom"]) {
				unset($group["id"]);
				$repo->createGroup($group);
			}
		}
	}
}

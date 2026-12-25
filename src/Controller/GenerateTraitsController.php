<?php

namespace App\Controller;

use App\Controller\AbstractGenerateController;
use App\Entity\AvDesav;
use App\Repository\AvDesavRepository;

class GenerateTraitsController extends AbstractGenerateController
{
	private string $outputFile;
	private string $outputPath;

	public function __construct()
	{
		$this->outputFile = "liste-avdesav.md";
		$this->outputPath = __DIR__ . "/../../ressources-ia/" . $this->outputFile;
	}

	public function generate(): void
	{
		$repo = new AvDesavRepository;

		$categories  = $repo->getDistinctCategories();
		$traitCount  = 0;

		$date = (new \DateTime())->format("d/m/Y à H:i");
		$md   = "# Avantages & Désavantages\n\n";
		$md  .= "_Généré le {$date}_\n\n";
		$md  .= "---\n\n";

		foreach ($categories as $category) {
			$traits = $repo->getAvDesavByCategory($category);
			if (empty($traits)) continue;

			$md .= "## {$category}\n\n";
			$md .= $this->categoryIntro(AvDesav::CATEGORIES_INTRO[$category] ?? "");

			foreach ($traits as $trait) {
				$cost = $trait->displayCost();
				$md  .= "### {$trait->name} ({$cost}) [id {$trait->id}]\n\n";

				if ($trait->description) {
					$md .= $this->toPlainText($trait->description) . "\n";
				}

				$md .= "\n";
				$traitCount++;
			}
		}

		$md .= "--- Fin du fichier";

		file_put_contents($this->outputPath, $md);

		$catCount = count($categories);
		echo "<p style='font-family:sans-serif; padding:2rem'>✅ Fichier <code>ressources-ia/{$this->outputFile}</code> généré avec succès.<br>{$catCount} catégories · {$traitCount} avantages &amp; désavantages.</p>";
	}
}

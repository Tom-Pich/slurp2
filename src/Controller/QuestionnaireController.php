<?php

namespace App\Controller;

/**
 * Questionnaire de création de PJ, à remplir en ligne sans compte.
 *
 * Questions : scenarii/<scénario>/pj/<nom>.json
 * Réponses :  scenarii/<scénario>/pj/<nom>-reponses.md (un bloc daté ajouté à chaque envoi)
 * <nom> finit par 8 caractères aléatoires (ex : gilles-morvan-x7k2m9qa), pour que le lien ne se devine pas.
 * Supprimer le dossier du scénario suffit : le lien donne alors une 404.
 *
 * Format du JSON :
 * {
 *   "titre": "Gilles Morvan",
 *   "version": 2, (facultatif, 1 par défaut ; la changer efface le brouillon gardé dans le navigateur du joueur)
 *   "intro": ["paragraphe", …],
 *   "portrait": "pj/PJ-Joueur.webp", (facultatif : chemin depuis le dossier assets/ du scénario, ou URL commençant par « / » ou « http »)
 *   "autres-pj": [{ "nom": "…", "texte": "deux ou trois phrases" }, …], (facultatif)
 *   "sections": [{
 *     "titre": "…", "intro": "…" (facultatif),
 *     "questions": [{
 *       "id": "5.1", (unique)
 *       "texte": "…",
 *       "type": "radio" | "checkbox" | "texte" (zone de texte seule) | "titre" (chapeau de sous-questions),
 *       "max": 2, (checkbox, facultatif)
 *       "autre": "court" (défaut) | "long" | false, (champ « autre réponse ou précision », en plus du choix)
 *       "options": [{ "texte": "…", "probable": true (étoile, facultatif) }, …]
 *     }, …]
 *   }, …]
 * }
 */
class QuestionnaireController
{
	const TEXT_MAX_LENGTH = 2000; // caractères, par champ libre
	const ANSWERS_MAX_SIZE = 200000; // octets, pour tout le fichier de réponses

	public string $name;
	public ?array $data = null;
	private string $answersFile = "";
	private string $assetsDir = "";

	public function __construct(string $name)
	{
		$this->name = $name;
		if (!preg_match('/^[a-z0-9-]+-[a-z0-9]{8}$/D', $name)) return;
		$file = glob("scenarii/*/pj/$name.json")[0] ?? null;
		if (!$file) return;

		$this->data = json_decode(file_get_contents($file), true);
		if ($this->data === null) error_log("[questionnaire] JSON invalide : $file – " . json_last_error_msg());
		$this->answersFile = substr($file, 0, -5) . "-reponses.md";
		$this->assetsDir = dirname($file, 2) . "/assets/";
	}

	public function exists(): bool
	{
		return $this->data !== null;
	}

	public function getVersion(): int
	{
		return (int) ($this->data["version"] ?? 1);
	}

	public function show(): void
	{
		header("X-Robots-Tag: noindex, nofollow");
		$questionnaire = $this;
		include "content/pages/questionnaire-pj.php";
	}

	/**
	 * source du portrait, ou null s’il n’y en a pas \
	 * un fichier du scénario est intégré à la page (data URI), pour ne pas révéler au joueur le nom du dossier
	 */
	public function getPortraitSrc(): ?string
	{
		$portrait = $this->data["portrait"] ?? "";
		if ($portrait === "") return null;
		if (preg_match('#^(/|https?://)#', $portrait)) return $portrait; // URL

		$file = $this->assetsDir . $portrait;
		$mime = is_file($file) ? mime_content_type($file) : "";
		if (!str_starts_with($mime, "image/")) {
			error_log("[questionnaire] portrait introuvable ou invalide : $file");
			return null;
		}
		return "data:$mime;base64," . base64_encode(file_get_contents($file));
	}

	/** valeur d’une option dans le formulaire (a, b, c…), à partir de sa position */
	public static function letter(int $index): string
	{
		return chr(97 + $index);
	}

	/** enregistre les réponses et renvoie un JSON : { "saved": bool, "message": string } */
	public function submit(array $post): void
	{
		// champ piège, invisible pour un humain
		if (!empty($post["site-web"])) $this->respond(422, "Envoi refusé : le formulaire semble avoir été rempli par un robot.");

		// page ouverte avant un changement de version : les choix ne correspondent peut-être plus aux questions
		if ((int) ($post["version"] ?? 0) !== $this->getVersion()) $this->respond(409, "Le questionnaire a été modifié entre-temps. Recharge la page pour répondre à la nouvelle version (note d’abord tes textes si tu veux les garder).");

		$answers = is_array($post["r"] ?? null) ? $post["r"] : [];
		$blocks = []; // un par question
		$has_answer = false;

		foreach ($this->data["sections"] as $section) {
			foreach ($section["questions"] as $question) {
				$label = $question["id"] . ". " . $question["texte"];
				if ($question["type"] === "titre") {
					$blocks[] = $label;
					continue;
				}

				$answer = $answers[$question["id"]] ?? [];
				if (!is_array($answer)) $answer = [];
				$choices = $this->getChoices($question, $answer["choix"] ?? []);
				$text = $this->cleanText($answer["autre"] ?? "");

				if (!$choices && $text === "") {
					$blocks[] = "$label _sans réponse_";
					continue;
				}
				$has_answer = true;
				$lines = [$label];
				foreach ($choices as $index) $lines[] = $question["options"][$index]["texte"];
				// en citation : le texte du joueur ne peut pas être pris pour la structure du fichier
				if ($text !== "") {
					foreach (explode("\n", $text) as $text_line) $lines[] = rtrim("> " . $text_line);
				}
				$blocks[] = join("\n", $lines);
			}
		}

		if (!$has_answer) $this->respond(422, "Réponds à au moins une question avant d’envoyer.");

		$date = new \DateTimeImmutable("now", new \DateTimeZone("Europe/Paris"));
		$this->save("## Réponses du " . $date->format("d/m/Y à H:i") . "\n\n" . join("\n\n", $blocks) . "\n\n");
		$this->respond(200, "Tes réponses sont bien envoyées.");
	}

	/** positions des options cochées, sans doublon ni lettre inconnue */
	private function getChoices(array $question, mixed $letters): array
	{
		if (!is_array($letters)) return [];
		$choices = [];
		foreach ($question["options"] ?? [] as $index => $option) {
			if (in_array(self::letter($index), $letters, true)) $choices[] = $index;
		}
		$max = $question["type"] === "radio" ? 1 : ($question["max"] ?? null);
		if ($max && count($choices) > $max) $this->respond(422, "Question " . $question["id"] . " : $max réponse(s) au maximum.");
		return $choices;
	}

	private function cleanText(mixed $text): string
	{
		if (!is_string($text)) return "";
		$text = mb_scrub($text, "UTF-8");
		$text = preg_replace('/\R/u', "\n", $text);
		$text = str_replace("\t", " ", $text);
		$text = preg_replace('/[^\P{C}\n]/u', "", $text); // caractères de contrôle et invisibles
		return mb_substr(trim($text), 0, self::TEXT_MAX_LENGTH, "UTF-8");
	}

	private function save(string $block): void
	{
		clearstatcache();
		$is_new = !file_exists($this->answersFile);
		if (!$is_new && filesize($this->answersFile) + strlen($block) > self::ANSWERS_MAX_SIZE) {
			$this->respond(413, "Trop d’envois pour ce questionnaire : contacte ton MJ.");
		}
		if ($is_new) $block = "# Questionnaire de " . $this->data["titre"] . "\n\nLe dernier envoi fait foi.\n\n" . $block;

		$written = @file_put_contents($this->answersFile, $block, FILE_APPEND | LOCK_EX);
		if ($written !== strlen($block)) {
			error_log("[questionnaire] écriture impossible : " . $this->answersFile);
			$this->respond(500, "Le site n’a pas pu enregistrer tes réponses.");
		}
	}

	private function respond(int $status, string $message): never
	{
		http_response_code($status);
		header("Content-Type: application/json; charset=utf-8");
		echo json_encode(["saved" => $status === 200, "message" => $message], JSON_UNESCAPED_UNICODE);
		die();
	}
}

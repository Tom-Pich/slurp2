<?php

namespace App\Controller;

/**
 * Export Markdown de la page « Écrire un scénario » vers ressources-ia/.
 * L’intro est remplacée par la date de génération, le dernier <article> (« Conseils divers ») est retiré.
 * Conversion à partir de l’arbre DOM (extension php-xml, PHP ≥ 8.4) ; les tableaux et blocs de code ne sont pas gérés.
 */
class GenerateGuideController
{
	private const SITE = "https://jdr.pichegru.net";
	private string $source = __DIR__ . "/../../content/pages/s01-scenario.php";
	private string $outputFile = "guide-ecriture-scenario.md";

	public function generate(): void
	{
		file_put_contents(__DIR__ . "/../../ressources-ia/" . $this->outputFile, $this->build());
		echo "<p style='font-family:sans-serif; padding:2rem'>✅ Fichier <code>ressources-ia/{$this->outputFile}</code> généré avec succès.</p>";
	}

	public function build(): string
	{
		ob_start();
		include $this->source;
		$dom = \Dom\HTMLDocument::createFromString(ob_get_clean(), LIBXML_NOERROR, "UTF-8");

		// parties à retirer
		$dom->querySelector("p.intro")?->remove();
		$articles = $dom->querySelectorAll("article");
		if ($articles->length) $articles->item($articles->length - 1)->remove();

		$date = (new \DateTime("now", new \DateTimeZone("Europe/Paris")))->format("d/m/Y");
		$md = $this->clean($this->toMarkdown($dom->body));

		return "Version du {$date}\n\n{$md}\n";
	}

	private function toMarkdown(\Dom\Node $node): string
	{
		// l’indentation du HTML casserait le Markdown (les espaces insécables sont conservées)
		if ($node instanceof \Dom\Text) return preg_replace('/[ \t\r\n]+/', " ", $node->data);
		if (!$node instanceof \Dom\Element) return ""; // commentaires

		$tag = $node->localName;
		if ($tag === "style" || $tag === "script") return "";

		$content = "";
		$number = 0;
		foreach ($node->childNodes as $child) {
			if ($child instanceof \Dom\Element && $child->localName === "li") {
				$marker = $tag === "ol" ? ++$number . ". " : "- ";
				// les lignes suivantes d’un élément (sous-liste, paragraphes) sont indentées
				$content .= "\n" . $marker . str_replace("\n", "\n    ", $this->clean($this->toMarkdown($child)));
			} else {
				$content .= $this->toMarkdown($child);
			}
		}

		return match ($tag) {
			"h1", "h2", "h3", "h4", "h5", "h6" => "\n\n" . str_repeat("#", (int) $tag[1]) . " " . trim($content) . "\n\n",
			"p", "div", "ul", "ol", "details", "summary", "article" => "\n\n{$content}\n\n",
			"b", "strong" => $this->wrap($content, "**"),
			"i", "em" => $this->wrap($content, "_"),
			"a" => "[{$content}](" . $this->absolute($node->getAttribute("href") ?? "") . ")",
			"img" => "\n\n![](" . $this->absolute($node->getAttribute("src") ?? "") . ")\n\n",
			"br" => "  \n",
			"hr" => "\n\n---\n\n",
			default => $content,
		};
	}

	// nettoyage des espaces et lignes vides
	private function clean(string $md): string
	{
		$md = preg_replace('/^ +$/m', "", $md);
		$md = preg_replace('/^ {1,3}(?! )/m', "", $md); // garde l’indentation des listes (4 espaces)
		$md = preg_replace('/(?<! ) $/m', "", $md); // garde les doubles espaces des <br>
		$md = preg_replace('/\n{3,}/', "\n\n", $md);
		$md = preg_replace('/^( *(?:-|\d+\.) .*)\n\n(?= *(?:-|\d+\.) )/m', "$1\n", $md); // listes compactes

		return trim($md);
	}

	// les espaces aux extrémités sont rejetées à l’extérieur des marqueurs
	private function wrap(string $content, string $mark): string
	{
		return preg_replace('/^( *)(.*?)( *)$/s', "\${1}{$mark}\${2}{$mark}\${3}", $content);
	}

	private function absolute(string $url): string
	{
		return str_starts_with($url, "/") ? self::SITE . $url : $url;
	}
}

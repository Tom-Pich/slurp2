<?php

define("IS_ONLINE", $_SERVER['HTTP_HOST'] === 'jdr.pichegru.net');
define("DB_ACTIVE", true);
define("GENERIC_PASSWORD", $_ENV["GENERIC_PASSWORD"]);
define("SESSION_DURATION", 10800); // 3h
define("VERSION", "3.38.1d"); // 3.38 : Tchat amélioré (reconnexion automatique)
define("DATE_VERSION", "novembre 2026");
define("PRODUCTION", true); // run webpack before switching to true (use mignified scripts)
define("SKILL_VERSION", 2); // v3 : coût GURPS 4 → niv max +7 (trop peu cher !)
define("CHARACTER_SHEET_VERSION", 3);

if (IS_ONLINE) {
	define("DB_HOST", $_ENV["DB_HOST"]);
	define("DB_NAME", $_ENV["DB_NAME"]);
	define("DB_USER", $_ENV["DB_USER"]);
	define("DB_PASSWORD", $_ENV["DB_PASSWORD"]);
} else {
	define("DB_HOST", "localhost");
	define("DB_NAME", "perso_jdr");
	define("DB_USER", "root");
	define("DB_PASSWORD", "");
}

define("WS_KEY", $_ENV["WS_KEY"]);

setlocale(LC_ALL, "fra_FRA.utf-8");
setlocale(LC_ALL, "fr_FR.utf-8");
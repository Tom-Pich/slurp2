<?php

namespace App\Controller;

use App\Lib\Firewall;
use App\Repository\UserRepository;

class LogController
{
	public static function logout()
	{
		session_regenerate_id(true);
		session_destroy();
		header('Location: /');
		die();
	}

	public static function login(array $post)
	{
		$login = $post["login"];
		$password = htmlspecialchars($post["password"] ?? "");
		$redirect_url = $post["redirect-url"] ?? "";

		$user = (new UserRepository)->getUserByLogin($login);
		$user_exists = ($user !== null);
		$user_is_guest = $user_exists && $user->id === 0;
		if (!isset($_SESSION["attempt"])) $_SESSION["attempt"] = 0;
		$too_many_attempts = $_SESSION["attempt"] > 2;
		$passwords_match = $user_exists ? $user->check_password($password) : false;

		if ($user_is_guest || $passwords_match && !$too_many_attempts) {
			if (!$user_is_guest) {
				session_regenerate_id(true);
				unset($_SESSION["session-expired"]);
			}
			$_SESSION["id"] = $user->id;
			$_SESSION["login"] = $user->login;
			$_SESSION["Statut"] = $user->status;
			$_SESSION["token"] = Firewall::generateToken(16);
			$_SESSION["time"] = time();
			$_SESSION["user-options"] = $user->options;
			$_SESSION["browser_fingerprint"] = self::generateBrowserFingerprint();
		} else {
			$_SESSION["attempt"] += 1;
			$_SESSION["info"] = "Login ou mot de passe non valide !"; // non utilisé
			$_SESSION["token"] = Firewall::generateToken(16);
		}

		if ($redirect_url) header('Location: ' . $redirect_url);
	}

	public static function generateBrowserFingerprint()
	{
		$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
		$acceptLang = $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '';

		// $ip = $_SERVER['REMOTE_ADDR'] ?? '';
		// $ipSegments = explode('.', $ip);
		// $partialIP = implode('.', array_slice($ipSegments, 0, 2)); // First 2 octets only

		$fingerprintData = $userAgent . $acceptLang; // . $partialIP
		return hash('sha256', $fingerprintData);
	}

	public static function checkSessionValidity()
	{
		if (!isset($_SESSION["id"]) || !DB_ACTIVE) {
			// set guest profile if no session
			self::login(["login" => "Invité"]);
		} else {
			// handle session validity if session exists
			$user_is_guest = $_SESSION["id"] === 0;
			if (!$user_is_guest) $_SESSION["attempt"] = 0;
			$session_expired = $_SESSION["time"] < (time() - SESSION_DURATION);
			$invalid_browser_fingerprint = !$user_is_guest && (empty($_SESSION["browser_fingerprint"]) || $_SESSION["browser_fingerprint"] !== LogController::generateBrowserFingerprint());

			if ($user_is_guest) $_SESSION["browser_fingerprint"] = LogController::generateBrowserFingerprint(); // rafraîchît la fingerprint pour un guest (pour les robots).
			if ($user_is_guest && $session_expired) $_SESSION["attempt"] = 0; // lève le bannissement après une longue inactivité
			if ($user_is_guest || !$session_expired) $_SESSION["time"] = time();
			if (!$user_is_guest && ($session_expired || $invalid_browser_fingerprint)) {
				error_log(sprintf(
					"Logout %s : %s | ip=%s | ua=%s | lang=%s",
					$_SESSION["login"] ?? "?",
					$session_expired ? "expired" : "fingerprint",
					$_SERVER['REMOTE_ADDR'] ?? '',
					$_SERVER['HTTP_USER_AGENT'] ?? '',
					$_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''
				));
				// retour en invité sans redirection : la requête continue, Firewall renvoie une 404 si la page est réservée
				$_SESSION = [];
				session_regenerate_id(true);
				self::login(["login" => "Invité"]);
				$_SESSION["session-expired"] = true; // effacé par header.php une fois le joueur prévenu, ou par login()
			};
		}
	}
}

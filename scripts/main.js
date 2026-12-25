import { activateLoginDialog, activateMobileNav, activateDialogs, applyColorScheme } from "./main-utilities.js";
import { showAlert } from "./lib/alert.js";

activateLoginDialog();
activateMobileNav();
activateDialogs();

// session expirée (voir LogController::checkSessionValidity)
if (document.querySelector("#login-element[data-session-expired]")) showAlert("Ta session a expiré, reconnecte-toi", "invalid", 5000);

// browser color scheme handling
const colorSchemeQuery = window.matchMedia("(prefers-color-scheme: dark)");
colorSchemeQuery.addEventListener("change", () => applyColorScheme());
applyColorScheme();

// Chrome : un espace tapé dans un champ placé dans un <summary> ouvre/ferme le <details>.
// On annule l'action par défaut au keyup (le caractère, lui, est inséré au keydown).
document.addEventListener("keyup", (e) => {
	if (e.key === " " && e.target.matches("summary :is(input, textarea)")) e.preventDefault();
});

// color scheme option change broadcast
const channel = new BroadcastChannel("display-options");
const html = document.documentElement;
channel.onmessage = (event) => {
	if (event.data.option === "mode") {
		html.dataset.preset = event.data.value;
		applyColorScheme();
	} else if (event.data.option === "style") {
		event.data.value === "compact" ? document.body.classList.add("compact") : document.body.classList.remove("compact");
	} else if (event.data.option === "theme") {
		document.documentElement.dataset.theme = event.data.value;
	}
};

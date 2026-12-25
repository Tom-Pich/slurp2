// Questionnaire de PJ (non bundlé) – voir QuestionnaireController
import { qs, qsa } from "./lib/dom-utils.js";

const form = qs("#questionnaire-form");
const status = qs("#submit-status");
const submitBtn = qs("#questionnaire-form button:not([type=button])");
const storageKey = `questionnaire-${form.elements["nom"].value}`;
const version = form.elements["version"].value;

// ––– brouillon : conservé même après l’envoi, pour pouvoir modifier ses réponses ; valable pour une seule version du questionnaire
function saveDraft() {
	const answers = [...new FormData(form)].filter(([name, value]) => name.startsWith("r[") && value !== "");
	try {
		localStorage.setItem(storageKey, JSON.stringify({ version, answers }));
		return true;
	} catch {
		return false; // navigation privée, stockage bloqué…
	}
}

function restoreDraft() {
	let draft = null;
	try {
		draft = JSON.parse(localStorage.getItem(storageKey));
		if (draft && draft.version !== version) {
			localStorage.removeItem(storageKey);
			draft = null;
			qs("#version-notice").hidden = false;
		}
	} catch {}
	draft?.answers.forEach(([name, value]) => {
		form.querySelectorAll(`[name="${CSS.escape(name)}"]`).forEach((input) => {
			if (!["radio", "checkbox"].includes(input.type)) input.value = value;
			else if (input.value === value) input.checked = true;
		});
	});
}

// ––– nombre maximal de réponses
function applyMax() {
	qsa("fieldset[data-max]").forEach((fieldset) => {
		const maxReached = fieldset.querySelectorAll(":checked").length >= parseInt(fieldset.dataset.max);
		fieldset.querySelectorAll("[type=checkbox]").forEach((input) => (input.disabled = maxReached && !input.checked));
	});
}

function showStatus(message, type) {
	status.textContent = message;
	status.className = type;
}

function onEdit() {
	applyMax();
	saveDraft();
	showStatus("", "");
}

form.addEventListener("input", onEdit);

form.addEventListener("click", (e) => {
	if (!e.target.matches("[data-role=clear-choice]")) return;
	e.target.closest("fieldset").querySelectorAll(":checked").forEach((input) => (input.checked = false));
	onEdit();
});

// ––– envoi : le succès n’est annoncé que si le serveur le confirme
form.addEventListener("submit", async (e) => {
	e.preventDefault();
	const draftSaved = saveDraft();
	submitBtn.disabled = true;
	showStatus("Envoi en cours…", "");

	let result = null;
	let isInputError = false; // réponses refusées telles quelles : inutile de conseiller de réessayer plus tard
	try {
		const response = await fetch(form.action, { method: "post", body: new FormData(form), signal: AbortSignal.timeout(20000) });
		result = await response.json();
		isInputError = [409, 422].includes(response.status);
	} catch {}

	if (result?.saved === true) {
		showStatus(`${result.message} Préviens ton MJ ! Si tu changes d’avis, modifie tes réponses ici et renvoie-les.`, "valid");
	} else if (isInputError && result?.message) {
		showStatus(result.message, "invalid");
	} else {
		const reason = result?.message ?? "Tes réponses n’ont pas pu être envoyées.";
		const advice = draftSaved ? "Elles sont conservées dans ce navigateur : réessaie plus tard, ou préviens ton MJ." : "Ne ferme pas cette page, et réessaie dans un instant.";
		showStatus(`${reason} ${advice}`, "invalid");
	}
	submitBtn.disabled = false;
});

restoreDraft();
applyMax();

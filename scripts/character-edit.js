import { qs, qsa, ce } from "./lib/dom-utils.js";
import { updateDOM } from "./update-dom.js";
import { Message, createSocket } from "./ws-utilities.js";
import { activateDialogs, showSpinningWheel, hideSpinningWheel } from "./main-utilities.js";
import { showAlert } from "./lib/alert.js";

const form = qs("#noyau");
const sessionId = form.dataset.sessionId;
const wsKey = form.dataset.wsKey;
const characterId = qs("[name=id]").value;
const saveBtn = qs("[type=submit]");

// Successful JSON import (errors stay displayed in the page)
const importSuccess = qs("[data-role=import-success]");
if (importSuccess) showAlert(importSuccess.dataset.message, "valid", Number(importSuccess.dataset.duration));

// Web Socket character ping sender
const ws = createSocket();

// Portrait preview, before the character is saved
const addPortrait = qs("[data-role=add-portrait]");
addPortrait.addEventListener("change", () => {
    const file = addPortrait.files[0];
    const isValid = file && ["image/jpeg", "image/png", "image/gif", "image/webp"].includes(file.type);
    if (file && !isValid) addPortrait.value = ""; // nothing to send
    qs("[data-role=portrait-preview]").src = isValid ? URL.createObjectURL(file) : qs("[name=Portrait]").value;
    qs("#file").innerText = isValid ? "Aperçu : enregistrer pour valider" : file ? "Format invalide" : "";
});

// Add Quirk input
const addQuirkBtn = qs("[data-role=add-quirk]");
const avdesavWrapper = qs("#avdesav-wrapper");
addQuirkBtn.addEventListener("click", (e) => {
    console.log(e.target);
    const newQuirkWrapper = ce("div");
    const quirkNumber = e.target.dataset.number;
    newQuirkWrapper.innerHTML = `
		<input hidden name="Avdesav[${quirkNumber}][id]" value="0">
		<details>
			<summary>
				<div class="flex-s gap-½">
					<input type="text" name="Avdesav[${quirkNumber}][nom]" class="fl-1">
					<input type="text" title="Coût" name="Avdesav[${quirkNumber}][points]" value="-1" size="2" class="ta-center" disabled>
				</div>
			</summary>
			<div class="mt-½ fs-300">Un travers est un trait de caractère mineur ne constituant pas un désavantage. Il est possible de prendre jusqu’à 5 travers.</div>
		</details>
	`;
    avdesavWrapper.appendChild(newQuirkWrapper);
    e.target.dataset.number++;
});

// Cancel modal btn, has to be a function because of updateDOM
function activateCloseInputModals() {
    const closeInputModalBtns = qsa("[data-role=close-modal]");
    closeInputModalBtns.forEach((btn) => {
        btn.addEventListener("click", (e) => {
            const dialog = e.target.closest("dialog");
            const inputs = dialog.querySelectorAll("input");
            inputs.forEach((input) => (input.checked = false));
            dialog.close();
        });
    });
}
activateCloseInputModals();

// change save btn color when changes are made
let allowSaveBtnColorChange = true;
form.addEventListener("change", () => {
    if (allowSaveBtnColorChange) saveBtn.classList.add("clr-invalid");
    allowSaveBtnColorChange = true;
});

// save on ctrl+s
document.addEventListener("keydown", (e) => {
    if (e.ctrlKey && e.key === "s") {
        e.preventDefault();
        const event = new Event("submit", {
            bubbles: true,
            cancelable: true,
        });
        form.dispatchEvent(event);
        allowSaveBtnColorChange = false;
    }
});

// submit form and reload page with morphdom
form.addEventListener("submit", (e) => {
	console.info("Character has been saved")
    e.preventDefault();
    const dialogs = qsa("dialog");
    dialogs.forEach((dialog) => dialog.close());
	showSpinningWheel(form);
    fetch("/submit/update-character", {
        method: "post",
        body: new FormData(form),
    })
        .then((response) => response.text())
        .then((response) => updateDOM("main", response))
        .then(() => {
            activateDialogs();
			activateCloseInputModals();
            const ping = new Message(sessionId, wsKey, "character-ping", parseInt(characterId));
            ws.send(ping.stringify());
        })
		.then(() => hideSpinningWheel());
});

import { qs, qsa, ce } from "./lib/dom-utils.js";
import { roll, scoreTester } from "./dice-utilities.js";
import { fetchResult, fetchDamageExpression, getLocalisation } from "./fetch-utilities.js";
import { Widget, Opponents, Scores, WoundRows } from "./game-table-utilities.js";
import { int } from "./utilities.js";
import { createSocket, Message } from "./ws-utilities.js";

// reset older version of localStorage
const version = "2.0";
const storedVersion = localStorage.getItem("version");

if (!storedVersion || storedVersion !== version) {
    localStorage.clear();
    console.info("localStorage has been reset");
    localStorage.setItem("version", version);
}

const userID = parseInt(qs("#login-element").dataset.id);

// special widgets
const opponentsData = JSON.parse(localStorage.getItem("opponents")) ?? [];
const opponents = new Opponents(opponentsData, (characterId) => {
    // ping character sheet and GM page; this page receives it too, and reloads the character
    const { id, key } = window.chat;
    if (!socket.send(new Message(id, key, "character-ping", characterId))) opponents.refresh(characterId);
});

// linked characters are reloaded on page load, on character ping and after a connection loss
opponents.refresh();
const socket = createSocket({
    onOpen: (isReconnect) => isReconnect && opponents.refresh(),
    onMessage: (message) => message.type === "character-ping" && opponents.refresh(message.content),
});

const scoresData = JSON.parse(localStorage.getItem("skills")) ?? [];
const scores = new Scores(scoresData);

// standard widgets
const simpleDiceWidget = new Widget("simple-roll", function () {
    const expression = this.form.expression.value;
    const rollDice = roll(expression);
    return `${rollDice.expression} → ${rollDice.result}`;
});

const roundCounterWidget = new Widget("round-counter", function () {
    const roundNumberInput = this.form.round;
    const roundMsgInput = this.form.comment;

    const roundNumber = int(roundNumberInput.value);
    roundNumberInput.value = roundNumber + 1;

    const parsedInput = roundMsgInput.value.replace(/\d+/g, (match) => {
        const index = parseInt(match) - 1;
        if (opponents.list[index] && opponents.list[index].name) return opponents.list[index].name;
        return match;
    });

    // filter tags in parsedInput
    const temp = ce("div");
    temp.innerHTML = parsedInput;
    const safeParsedInput = temp.textContent || temp.innerText;

    return `*Round ${roundNumber}*${safeParsedInput !== "" ? " – " + safeParsedInput : ""}`;
});

const weaponDamageWidget = new Widget("widget-damage-location", async function () {
    const dmgExpression = this.form.expression;
    const damages = roll(dmgExpression.value);
    const localisation = await getLocalisation();

    // updating wounds effect widget – disabled for now
    // qs("[data-name=wound-effect] [name=raw-dmg]").value = damages.result;
    // qs("[data-name=wound-effect] [name=localisation]").value = localisation[1];

	if (damages.expression === "0d") return `Localisation : ${localisation[0]}`
	if (damages.expression.slice(0,3) === "0d+") return `Dégâts : ${damages.result} – ${localisation[0]}`
    return `Dégâts (${damages.expression}) : ${damages.result} – ${localisation[0]}`;
});

// update dmg expression live in weaponDamageWidget
let debounceTimer;
["strength", "code", "hands"].forEach((input) => {
    weaponDamageWidget.form[input].addEventListener("input", () => {
        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(async () => {
            const strength = weaponDamageWidget.form["strength"].value;
            const code = weaponDamageWidget.form["code"].value;
            const hands = weaponDamageWidget.form["hands"].value;

            if (strength !== "" && code !== "" && hands !== "") {
                let expression = await fetchDamageExpression(strength, code, hands);
				weaponDamageWidget.form["expression"].value = expression
            }
        }, 300);
    });
});

const criticalWidget = new Widget("widget-criticals", async function () {
    const data = new FormData(this.form);
    data.append("roll-3d", roll("3d").result);
    data.append("roll-1d", roll("1d").result);
    const critical = await fetchResult("/api/critical-tables", data);
    return critical;
});

const burstWidget = new Widget("widget-burst", async function () {
    const data = new FormData(this.form);
    const hitNumbers = await fetchResult("/api/burst-hits", data);

    const hits = [];
    const damagesExpression = this.form.expression.value;
    for (let i = 0; i < hitNumbers; i++) {
        const damages = roll(damagesExpression).result;
        const localisation = this.form.localisation.checked ? await getLocalisation() : "";
        const localisationString = localisation ? `– ${localisation[0]}` : "";
        hits.push(`${damages} pts ${localisationString}`);
    }

    // formatting answer
    let formattedMsg = `<b>Rafale :</b> Rcl ${this.form.rcl.value} – Balles ${this.form.bullets.value} – MR ${this.form.mr.value}`;
    hits.forEach((value, index) => {
        formattedMsg += `<br><b>${index + 1}.</b> ${value}`;
    });

    return formattedMsg;
});

const frightcheckWidget = new Widget("fright-check", async function () {
    const sfScore = int(this.form.querySelector(["[name=sf-score]"]).value);
    const sfModif = int(this.form.querySelector(["[name=sf-modif]"]).value);

    const data = new FormData(this.form);
    const frighcheck = scoreTester(sfScore + sfModif, roll("3d").result);
    const rolls = [];
    for (let i = 0; i <= 6; i++) rolls.push(roll("3d").result);

    data.append("frightcheck-MR", frighcheck.MR);
    data.append("frightcheck-symbol", frighcheck.symbol);
    data.append("frightcheck-critical", frighcheck.critical);
    data.append("rolls", rolls.join(","));

    const result = await fetchResult("/api/fright-check", data);
    return result;
});

const generalStateWidget = new Widget("general-health-state", async function () {
    const opponentIndex = this.form.querySelector("[name=opponent-selector]").value;
    const opponent = opponents.list[opponentIndex];

    if (!opponent || !opponent.pdvm) return null;

    const data = new FormData();
    data.append("san", opponent.san ?? null);
    data.append("pdvm", opponent.pdvm ?? null);
    data.append("pdv", opponents.currentPdv(opponent));
    data.append("pain-resistance", opponent["painResistance"] ?? 0);
    data.append("members", opponent.members ?? null);

    const response = await fetchResult("/api/general-state", data);

    let formattedMsg = `État général de <b>${opponent.name}</b><br>${response.general}`;
    if (response.members !== undefined && !response["members-error"]) {
        for (const [member, state] of Object.entries(response.members)) formattedMsg += `<br>${member} : ${state.description}`;
    }
    if (response["members-error"]) formattedMsg += `<br>Membres : données incohérentes`;

    return formattedMsg;
});

// add damages to an opponent member (code ex: "BH"): return the new members string (if changed) and the message to display
async function addMemberDamages(opponent, code, damages) {
    if (!damages) return { message: "Membre : aucun dégât" };

    // parse existing wounds
    const members = {};
    for (const entry of String(opponent.members ?? "").split(/[,;]/)) {
        if (!entry.trim()) continue;
        const match = entry.trim().toUpperCase().match(/^([BMJP][HF])[\s:]+(\d+)$/);
        if (!match) return { message: `${code} +${damages} : à noter à la main, le champ <i>Blessures membres</i> est illisible` };
        members[match[1]] = (members[match[1]] ?? 0) + int(match[2]);
    }
    const total = (members[code] ?? 0) + damages;

    const data = new FormData();
    data.append("pdvm", opponent.pdvm);
    data.append("pdv", opponents.currentPdv(opponent));
    data.append("pain-resistance", opponent.painResistance ?? 0);
    data.append("members", `${code} ${total}`);
    const response = await fetchResult("/api/general-state", data);
    const [name, state] = Object.entries(response.members)[0];

    members[code] = Math.min(total, Math.ceil(state["max-damage"]));
    return {
        members: Object.entries(members).map(([key, value]) => `${key} ${value}`).join(", "),
        message: `${name} : +${damages}, total ${members[code]} (${state.description})`,
    };
}

const woundsData = JSON.parse(localStorage.getItem("wounds")) ?? [];
new WoundRows(woundsData, opponents, async function () {
    const opponentIndex = this.form["opponent-selector"].value;
    const opponent = opponents.list[opponentIndex];
    //console.log(opponent)

    // an empty field would be read as 0 by the server
    const isComplete = opponent && [opponent.dex, opponent.san, opponent.pdvm].every(Number.isInteger);
    if (!isComplete) return "Données manquantes dans le widget <i>Protagonistes</i>";

    const rawDmg = roll(this.form["raw-dmg"].value).result;
    const rolls = [];
    for (let i = 0; i < 7; i++) rolls.push(roll("3d").result);

    const [localisation, side] = this.form.localisation.value.split("-"); // side: h, f or undefined

    const data = new FormData(this.form);
    data.set("localisation", localisation);
    data.append("category", opponent.category ?? "std");
    data.append("dex", opponent.dex);
    data.append("san", opponent.san);
    data.append("pdvm", opponent.pdvm);
    data.append("pdv", opponents.currentPdv(opponent));
    data.append("pain-resistance", opponent.painResistance);
    data.set("raw-dmg", rawDmg);
    data.append("rolls", rolls);
    //console.log(Object.fromEntries(data));

    const result = await fetchResult("/api/wound-effects", data);

    if (result.erreur) return "Données manquantes dans le widget <i>Protagonistes</i>";

    const isMember = result["dégâts membre"] !== "";
    const sideName = isMember ? { h: " habile", f: " faible" }[side] : "";

    let formattedMsg = `<b>${opponent.name} – ${result["dégâts bruts"]} ( ${result["type dégâts"]} ${result["localisation"]}${sideName})</b>`;
    if (!isMember) formattedMsg += `<br>Dégâts effectifs : ${result["dégâts effectifs"]}`; // always 0 for members
    if (result["recul"]) formattedMsg += `<br>Recul de ${result["recul"]} m.`;
    if (result["mort"]) formattedMsg += `<br>${result["mort"]}`;
    const immediateDeath = result["mort"] && result["mort"].includes("😵");
    if (!immediateDeath) {
        if (result["autres effets"]) formattedMsg += `<br>${result["autres effets"]}`;
        if (result["sonné"] && !result["perte de conscience"]) formattedMsg += `<br>${result["sonné"]}`;
        if (result["perte de conscience"]) formattedMsg += `<br>Le personnage perd conscience.`;
        if (result["chute"] && !result["perte de conscience"]) formattedMsg += `<br>Le personnage chûte.`;
    }
    const changes = { pdv: result["pdv"] };
    if (isMember) {
        const code = (localisation[0] + side).toUpperCase();
        const memberDamages = int(result["dégâts membre"].match(/\d+$/)?.[0]); // ex: "Bras 4"
        const { members, message } = await addMemberDamages(opponent, code, memberDamages);
        if (members !== undefined) changes.members = members;
        if (!immediateDeath) formattedMsg += `<br>${message}`;
    }

    opponents.applyDamage(opponent, changes);

    return formattedMsg;
});

const bleedingWidget = new Widget("bleeding-widget", async function () {
    const opponentIndex = this.form["opponent-selector"].value;
    const opponent = opponents.list[opponentIndex];
    if (!opponent.san || !opponent.pdvm) return "Données manquantes";

    const sanModif = int(this.form.modif.value);
    const severity = int(this.form.severity.value);
    const sanTest = scoreTester(opponent.san + sanModif, roll("3d").result);

    const data = new FormData();
    data.append("san-test", JSON.stringify(sanTest));
    data.append("pdvm", opponent.pdvm);
    data.append("severity", severity);

    const result = await fetchResult("/api/bleeding-effects", data);
    if (result.error) return "Données entrées incohérentes et/ou manquantes";

    let formattedMsg = `Hémorragie : PdV perdu(s) ${result["pdv-loss"]}`;
    if (result.comment) formattedMsg += `<br>${result.comment}`;

    opponents.applyDamage(opponent, { pdv: opponents.currentPdv(opponent) - result["pdv-loss"] });

    return formattedMsg;
});

const explosionWidget = new Widget("explosion-widget", async function () {
    const dmgExpression = this.form["explosion-dmg"].value;

    // evaluate damages – compression around a mathematical expectation of 5 per dice
    const roll1 = roll(dmgExpression).result;
    const roll2 = roll(dmgExpression).result;
    const roll3 = roll(dmgExpression).result;
    const dmgValue = ((roll1 + roll2 + roll3) / 3) * 1.43;

    const data = new FormData(this.form);
    data.append("damages", dmgValue);
    console.log(data);

    const results = await fetchResult("/api/explosion-damages", data);
    const formattedMsg = `<b>Explosion :</b> dégâts ${results.damages} – fragment(s) ${results.fragments} – hauteur de chute ${results.height} m`;
    return formattedMsg;
});

const objectDamageWidget = new Widget("object-damages", async function () {
    const dmgValue = roll(this.form["dmg-code"].value).result;

    const data = new FormData(this.form);
    data.append("dmg-value", dmgValue);
    data.append("rolls", [roll("3d").result, roll("3d").result, roll("3d").result, roll("3d").result]);
    console.log(data);

    const results = await fetchResult("/api/object-damages-effects", data);
    console.log(results);
    this.form.pds.value = results.pds;

    let formattedMsg = `
				<b>Dégâts ${results.objectType}</b><br>
				PdSm : ${results.pdsm} – RD : ${results.rd}<br>
				Dégâts : ${results.netDamages} (${results.damagesLevel})<br>
				PdS restant : ${results.pds} (${results.stateLevel})
			`;
    if (results.sideEffects.length) {
        formattedMsg += "<br>";
        for (let effect of results.sideEffects) {
            formattedMsg += `• ${effect[0]} niv. ${effect[1]}<br>`;
        }
    }
    return formattedMsg;
});

// modify localisation options according to object type
objectDamageWidget.form["object-type"].addEventListener("change", async (e) => {
    const data = new FormData();
    data.append("object-type", e.target.value);
    console.log(data);
    const options = await fetchResult("/api/object-localisation-options", data);
    objectDamageWidget.form["localisation"].innerHTML = "";
    options.forEach((localisation) => {
        localisation = localisation.charAt(0).toUpperCase() + localisation.slice(1);
        const option = ce("option");
        option.innerText = localisation;
        objectDamageWidget.form["localisation"].appendChild(option);
    });
});

const collisionWidget = new Widget("vehicle-collision", async function () {
    const pdsm = parseInt(this.form.pdsm.value);
    const severity = this.form.severity;
    const severityIndex = parseInt(severity.value);
    const severityLevel = severity.options[severity.selectedIndex].innerText;

    if (!pdsm) return;
    let damages;
    switch (severityIndex) {
        case 1:
            damages = Math.round(((15 + roll("3d").result) / 100) * pdsm);
            break;
        case 2:
            damages = Math.round(((40 + roll("3d").result) / 100) * pdsm);
            break;
        case 3:
            damages = Math.round(((90 + roll("3d").result) / 100) * pdsm);
            break;
        case 4:
            damages = Math.round(((180 + roll("6d").result) / 100) * pdsm);
            break;
        case 5:
            damages = "véhicule détruit";
            break;
        default:
            damages = 0;
    }

    const formattedMsg = `<b>Collision</b> ${severityLevel} : dégâts ${damages}`;
    return formattedMsg;
});

const npcWidget = new Widget("npc-generator", async function () {
    const data = new FormData(this.form);
    const result = await fetchResult("/api/npc-generator", data);
    return `/${userID} ${result}`;
});

// set and save NPC region
if (localStorage.getItem("npc-region") !== null) npcWidget.form.region.value = localStorage.getItem("npc-region");
npcWidget.form.region.addEventListener("change", () => {
    localStorage.setItem("npc-region", npcWidget.form.region.value);
});

const reactionWidget = new Widget("widget-reaction", async function () {
    const reactionModifier = int(this.form.modifier.value.trim("+"));
    const reactionTest = roll("1d").result + reactionModifier;
    const data = new FormData();
    data.append("reaction-test", reactionTest);
    const result = await fetchResult("/api/reaction-test", data);
    return `/${userID} Jet de réaction (${reactionTest}) → ${result}`;
});

const wildGeneratorWidget = new Widget("wild-generator", async function () {
    const data = new FormData(this.form);
    const result = await fetchResult("/api/wild-generator", data);
    return `/${userID} ${result}`;
});

// ––– Widgets config ––––––––––––––––––––––––––––––––––––––––––––––––––––––––
//localStorage.removeItem("display-widgets") // reset localStorage (for dev purpose)

const checkboxesWrapper = qs("[data-role=widget-choices]");
const checkboxTemplate = qs("[data-role=widget-choices] template");
const defaultDisplayedWidgets = { /*  "simple-roll": true, "scores-tester": true,  */ "widget-damage-location": true, "widget-criticals": true };
const displayedWidgets = JSON.parse(localStorage.getItem("display-widgets")) || defaultDisplayedWidgets;

// build widgets choice dialog
const allWidgets = qsa("fieldset[data-name]");
allWidgets.forEach((widget) => {
    const widgetEntry = checkboxTemplate.content.cloneNode(true); // get template clone
    const checkbox = widgetEntry.querySelector("input"); // handling checkbox functionnalities
    checkbox.dataset.name = widget.dataset.name;
    if (displayedWidgets[widget.dataset.name]) checkbox.checked = true;
    checkbox.addEventListener("change", (e) => {
        displayedWidgets[checkbox.dataset.name] = checkbox.checked; // update displayedWidgets
        localStorage.setItem("display-widgets", JSON.stringify(displayedWidgets)); // store state in localStorage
        udpateDisplayedWidget(); // update display
    });

    widgetEntry.querySelector("span").innerHTML = widget.querySelector("legend").childNodes[0].textContent.trim();
    checkboxesWrapper.appendChild(widgetEntry);
});

// update displayed widgets and checkboxes according to stored state
function udpateDisplayedWidget() {
    allWidgets.forEach((widget) => (widget.hidden = !displayedWidgets[widget.dataset.name]));
}

udpateDisplayedWidget();

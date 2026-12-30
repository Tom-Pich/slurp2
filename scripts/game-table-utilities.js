import { qs, qsa, ce } from "./lib/dom-utils.js";
import { calculate, explicitSign } from "./utilities.js";
import { showSpinningWheel, hideSpinningWheel } from "./main-utilities.js";
import { roll, scoreTester } from "./dice-utilities.js";
import { flushMsg } from "./ws-utilities.js";
import { fetchResult } from "./fetch-utilities.js";
import { showAlert } from "./lib/alert.js";

export class Widget {
    // target: widget name or form element
    constructor(target, action) {
        this.form = typeof target === "string" ? qs(`[data-name=${target}] form`) : target;
        this.action = action.bind(this);
        this.form.addEventListener("submit", async (e) => {
            e.preventDefault();
            showSpinningWheel();
            try {
                const result = await this.action();
                if (result === null) return;
                qs("#msg-input").value += result;
                flushMsg("chat-roll");
            } catch (err) {
                console.error(err);
                qs("#msg-input").value += "⚠️ Erreur serveur.";
                flushMsg("chat-roll");
            } finally {
                hideSpinningWheel();
            }
        });
    }
}

// this.list is the reference, rows only display it. Last opponent of the list is always an empty slot.
export class Opponents {
    // onSaved(characterId) is called once a character state has been written in database
    constructor(opponents, onSaved) {
        this.onSaved = onSaved;
        this.token = qs("[data-name=opponents]").dataset.token;
        this.history = new WeakMap(); // damages of each opponent, for undo – lost on page reload
        this.wrapper = qs("[data-name=opponents] [data-role=opponents-wrapper]");
        this.template = qs("[data-name=opponents] template");
        this.list = [...opponents.filter((opp) => opp.name), {}];

        this.list.forEach((opp) => this.addRow(opp));
        this.updateRowNumbers();
        this.updateOpponentSelectors();
        this.wrapper.addEventListener("change", (e) => this.handleInput(e));
        this.wrapper.addEventListener("click", (e) => {
            const button = e.target.closest("[data-role=undo-damage]");
            if (button) this.undoDamage(button.closest("[data-role=opponent-wrapper]").opponent);
        });
    }

    addRow(opponent) {
        const row = this.template.content.cloneNode(true).querySelector("[data-role=opponent-wrapper]");
        row.opponent = opponent;
        this.render(row);
        this.wrapper.appendChild(row);
    }

    render(row) {
        const opp = row.opponent;
        row.querySelector("[name=name]").value = opp.name ?? "";
        row.querySelector("[name=category]").value = opp.category ?? "std";
        row.querySelector("[name=dex]").value = opp.dex ?? "";
        row.querySelector("[name=san]").value = opp.san ?? "";
        row.querySelector("[name=pain-resistance]").value = opp.painResistance ?? "";
        row.querySelector("[name=pdvm]").value = opp.pdvm ?? "";
        row.querySelector("[name=pdv]").value = opp.pdv ?? "";
        row.querySelector("[name=members]").value = opp.members ?? "";

        // linked character: values come from the database, only PdV and members can be changed (by the GM)
        const isLinked = Boolean(opp.characterId);
        for (const name of ["dex", "san", "pain-resistance", "pdvm"]) row.querySelector(`[name=${name}]`).readOnly = isLinked;
        for (const name of ["pdv", "members"]) row.querySelector(`[name=${name}]`).readOnly = isLinked && !opp.canEdit;
        row.querySelector("[name=category]").disabled = isLinked;
        row.querySelector("[data-role=undo-damage]").hidden = !this.history.get(opp)?.length;
    }

    getRows() {
        return [...this.wrapper.querySelectorAll("[data-role=opponent-wrapper]")];
    }

    updateRowNumbers() {
        this.getRows().forEach((row, index) => (row.querySelector("[data-role=opponent-number]").innerText = index + 1));
    }

    async handleInput(event) {
        const opponent = event.target.closest("[data-role=opponent-wrapper]").opponent;
        const param = event.target.name === "pain-resistance" ? "painResistance" : event.target.name;
        const value = event.target.value;

        // id_xx in name field: load character data and link the opponent to it
        const characterId = param === "name" && value.trim().match(/^id_(\d+)$/i)?.[1];
        if (characterId) {
            this.history.delete(opponent);
            try {
                this.applyCharacter(opponent, parseInt(characterId), await this.fetchCharacter(characterId));
            } catch (err) {
                console.error(err);
                showAlert("Personnage introuvable ou accès refusé", "invalid");
            }
            return;
        }

        // changing the name breaks the link
        if (param === "name" && value !== opponent.name) {
            this.history.delete(opponent);
            delete opponent.characterId;
            delete opponent.canEdit;
        }
        this.update(opponent, { [param]: value });
    }

    applyCharacter(opponent, characterId, { canEdit, ...values }) {
        opponent.characterId = characterId;
        opponent.canEdit = canEdit;
        this.store(opponent, values); // values from database: nothing to write back
    }

    // reload linked characters from database (0: all of them)
    async refresh(characterId = 0) {
        const targets = this.list.filter((opp) => opp.characterId && (characterId === 0 || opp.characterId === characterId));
        await Promise.all(
            targets.map(async (opp) => {
                const id = opp.characterId;
                try {
                    const character = await this.fetchCharacter(id);
                    if (opp.characterId === id) this.applyCharacter(opp, id, character); // link may have changed in the meantime
                } catch (err) {
                    console.error(err);
                    showAlert(`Impossible d’actualiser ${opp.name}`, "invalid");
                }
            })
        );
    }

    // entry point for changes made on this page (input, wound, bleeding): PdV and members of a linked character are written in database
    update(opponent, changes) {
        const { pdv, members } = opponent;
        this.store(opponent, changes);
        if (!opponent.characterId || !opponent.canEdit) return;

        const state = {};
        if (opponent.pdv !== pdv) state.PdV = opponent.pdv >= opponent.pdvm ? "" : opponent.pdv; // "" means full health
        if (opponent.members !== members) state.Membres = opponent.members;
        if (Object.keys(state).length > 0) this.save(opponent, state);
    }

    async save(opponent, state) {
        const characterId = opponent.characterId;
        const data = new FormData();
        data.append("id", characterId);
        data.append("token", this.token);
        for (const [key, value] of Object.entries(state)) data.append(`État[${key}]`, value);

        try {
            await fetchResult("/submit/update-character-state", data);
            this.onSaved(characterId);
        } catch (err) {
            console.error(err);
            showAlert(`Échec de l’enregistrement de ${opponent.name}`, "invalid");
            this.refresh(characterId); // back to database values
        }
    }

    // PdV and members lost by wound or bleeding: same as update, but can be undone
    applyDamage(opponent, changes) {
        const before = { pdv: opponent.pdv, members: opponent.members };
        const history = this.history.get(opponent) ?? [];
        this.history.set(opponent, history);
        history.push({ before });
        this.update(opponent, changes);
        history.at(-1).after = { pdv: opponent.pdv, members: opponent.members };
        this.showUndoButton(opponent);
    }

    // restore values preceding the last damage, unless they have changed since (healing, other input…)
    undoDamage(opponent) {
        const history = this.history.get(opponent);
        const last = history?.at(-1);
        if (!last) return;

        const isUnchanged = opponent.pdv === last.after.pdv && (opponent.members ?? "") === (last.after.members ?? "");
        if (isUnchanged) {
            history.pop();
            this.update(opponent, last.before);
        } else {
            history.length = 0;
            showAlert(`Annulation impossible : l’état de ${opponent.name} a changé entre-temps`, "invalid");
        }
        this.showUndoButton(opponent);
    }

    showUndoButton(opponent) {
        const row = this.getRows().find((row) => row.opponent === opponent);
        if (row) this.render(row);
    }

    // validate, store and display
    store(opponent, changes) {
        const row = this.getRows().find((row) => row.opponent === opponent);
        if (!row) return; // deleted in the meantime

        const isLast = opponent === this.list.at(-1);
        for (const [key, value] of Object.entries(changes)) opponent[key] = this.normalize(key, value);
        this.render(row);

        // deleting opponent without name
        if ("name" in changes && !opponent.name && !isLast) {
            this.list.splice(this.list.indexOf(opponent), 1);
            row.remove();
        }

        // adding empty slot if last slot name is filled
        if (opponent.name && isLast) {
            const emptySlot = {};
            this.list.push(emptySlot);
            this.addRow(emptySlot);
        }

        localStorage.setItem("opponents", JSON.stringify(this.list));
        this.updateRowNumbers();
        if ("name" in changes) this.updateOpponentSelectors();
    }

    // return the value to store: int where relevant, "" if invalid
    normalize(key, input) {
        let value = String(input ?? "");
        if (key === "name") return value;
        if (["dex", "san", "pdvm", "pdv"].includes(key)) value = String(calculate(value));
        if (["san", "pdvm"].includes(key) && value <= 0) value = "";
        if (key === "dex" && value < 0) value = ""; // 0 is valid (unconscious character)
        if (key === "painResistance" && ![-1, 0, 1].includes(parseInt(value))) value = "";
        if (key === "members") value = value.toUpperCase();
        return value !== "" && Number(value) == value ? parseInt(value) : value;
    }

    // empty PdV field means full health
    currentPdv(opponent) {
        return Number.isInteger(opponent.pdv) ? opponent.pdv : opponent.pdvm;
    }

    // load a character and convert it to opponent format
    async fetchCharacter(id) {
        const data = new FormData();
        data.append("id", id);
        const character = await fetchResult("/api/get-character", data);
        return {
            name: character.name,
            category: character.special_traits["type-perso"] === "ins" ? "ins" : "std",
            dex: Math.max(character.attributes.Dex, 0),
            san: Math.max(character.attributes.San, 1), // 0 is rejected by other widgets
            painResistance: character.special_traits["resistance-douleur"],
            pdvm: character.pdxm.PdVm,
            pdv: character.state.PdV,
            members: character.raw_members,
            canEdit: character.can_edit_state,
        };
    }

    updateOpponentSelectors() {
        const opponentSelects = qsa("[name=opponent-selector]");

        opponentSelects.forEach((selector) => {
            // first call: display stored choice and store future ones
            if (selector.options.length === 0) {
                this.fillSelector(selector, localStorage.getItem("selected-opponent") ?? 0);
                if (selector.selectedIndex === -1) selector.selectedIndex = 0;
                selector.addEventListener("change", (e) => localStorage.setItem("selected-opponent", e.target.value));
                return;
            }

            // next calls: keep the same opponent, or no selection if it was deleted
            // if there was no opponent yet: nth form of the widget → nth opponent
            const selected = selector.selectedOptions[0];
            const formIndex = [...selector.form.parentElement.querySelectorAll("form")].indexOf(selector.form);
            this.fillSelector(selector, selected?.value === "" ? formIndex : this.list.indexOf(selected?.opponent));
        });

        this.wrapper.dispatchEvent(new Event("opponents-updated"));
    }

    // fill a selector with opponents and select the one at given index (none if not found)
    fillSelector(selector, selectedIndex) {
        selector.innerHTML = "";
        this.list.forEach((opp, index) => {
            if (!opp.name) return;
            const option = ce("option");
            option.value = index;
            option.innerText = opp.name;
            option.opponent = opp; // to find it again if its index changes
            selector.appendChild(option);
        });

        // if no opponent
        if (selector.options.length === 0) {
            const option = ce("option");
            option.value = "";
            option.innerText = "–";
            selector.appendChild(option);
            return;
        }

        selector.value = selectedIndex; // no selection if there is no such option
    }
}

// rows of wound effects widget, each one being a standard Widget
export class WoundRows {
    constructor(rows, opponents, action) {
        const fieldset = qs("[data-name=wound-effect]");
        this.wrapper = fieldset.querySelector("[data-role=wounds-wrapper]");
        this.template = fieldset.querySelector("template");
        this.opponents = opponents;
        this.action = action;

        if (rows.length === 0) rows = [{ "opponent-selector": 0 }];
        rows.forEach((row) => this.addRow(row));

        fieldset.querySelector("[data-role=add-wound-row]").addEventListener("click", () => {
            // copy last row, nth row → nth opponent (no selection if there is none)
            const rows = this.getRows();
            this.addRow({ ...rows.at(-1), "opponent-selector": rows.length });
            this.save();
        });
        this.wrapper.addEventListener("change", (e) => {
            this.updateBulletType(e.target.form);
            this.save();
        });
        opponents.wrapper.addEventListener("opponents-updated", () => this.save()); // opponents index may have changed
    }

    // row: { input name: value }
    addRow(row) {
        const form = this.template.content.cloneNode(true).querySelector("form");
        this.opponents.fillSelector(form.elements["opponent-selector"], row["opponent-selector"]);
        Object.entries(row).forEach(([name, value]) => {
            if (name !== "opponent-selector" && form.elements[name]) form.elements[name].value = value;
        });
        this.updateBulletType(form);

        form.querySelector("[data-role=delete-wound-row]").addEventListener("click", () => {
            form.remove();
            this.updateDeleteButtons();
            this.save();
        });

        this.wrapper.appendChild(form);
        new Widget(form, this.action);
        this.updateDeleteButtons();
    }

    getRows() {
        return [...this.wrapper.querySelectorAll("form")].map((form) => Object.fromEntries(new FormData(form)));
    }

    save() {
        localStorage.setItem("wounds", JSON.stringify(this.getRows()));
    }

    // last remaining row can’t be deleted
    updateDeleteButtons() {
        const buttons = this.wrapper.querySelectorAll("[data-role=delete-wound-row]");
        buttons.forEach((btn) => (btn.style.display = buttons.length === 1 ? "none" : ""));
    }

    // bullet type is only relevant for bullets
    updateBulletType(form) {
        const bulletTypeSelector = form.elements["bullet-type"];
        bulletTypeSelector.disabled = !["b0", "b1", "b2", "b3"].includes(form.elements["dmg-type"].value);
        if (bulletTypeSelector.disabled) bulletTypeSelector.value = "std";
    }
}

export class Scores {
    constructor(scores) {
        this.wrapper = qs("[data-name=scores-tester] [data-role=scores-wrapper]");
        this.sortBtn = qs("[data-name=scores-tester] [data-role=sort-scores]");
        this.template = qs("[data-name=scores-tester] template");
        this.skills = scores;

        if (this.skills.length === 0) this.skills = [{}];
        this.fillWidgets();
        this.wrapper.addEventListener("change", (e) => this.updateScores(e));

        // sorting button
        this.sortBtn.addEventListener("click", (e) => {
            this.skills = this.skills.sort((a, b) => {
                if (a.name && b.name) return a.name.localeCompare(b.name, "fr", { sensitivity: "base" }); // If both have names, compare them
                if (a.name && !b.name) return -1; // If a has a name but b doesn't, a comes first
                if (!a.name && b.name) return 1; // If b has a name but a doesn't, b comes first
                return 0;
            });
            this.wrapper.innerHTML = "";
            this.fillWidgets();
            localStorage.setItem("skills", JSON.stringify(this.skills));
        });
    }

    // append individual widgets in local storage to wrapper
    fillWidgets() {
        this.skills.forEach((skill, index) => {
            const wrapper = this.template.content.cloneNode(true);
            const form = wrapper.querySelector("form");
            form.dataset.index = index;
            form.name.value = skill.name ?? "";
            form.score.value = skill.score ?? "";
            form.modif.value = skill.modif ?? "";
            form.addEventListener("submit", (event) => this.action(event, skill));
            this.wrapper.appendChild(wrapper);
        });
    }

    // submit a score test from a widget
    action(event, skill) {
        event.preventDefault();

        // If skill is empty, try to get it from the array
        if (!skill || Object.keys(skill).length === 0) {
            const index = parseInt(event.target.dataset.index);
            skill = this.skills[index] || {};
        }

        const rollResult = roll("3d").result;
        const testResult = scoreTester(skill.score + (skill.modif ?? 0), rollResult);
        const readableModif = skill.modif === 0 || skill.modif === "" || skill.modif === undefined ? "" : explicitSign(skill.modif);
        if (skill.name === undefined || skill.name === "" || skill.score === undefined || Number(skill.score) != skill.score) return;
        qs("#msg-input").value += `${skill.name} (${skill.score}${readableModif}) → ${rollResult} (MR ${testResult.MR} ${testResult.symbol})`;
        flushMsg("chat-roll", testResult.symbol);
    }

    // add, update or delete individual score widget
    updateScores(event) {
        const wrapper = event.target.closest("form");
        const index = parseInt(wrapper.dataset.index);
        const param = event.target.name; // name of input that changed

        // data validation
        if (param === "score" || param === "modif") event.target.value = calculate(event.target.value);
        if (param === "modif") event.target.value = explicitSign(event.target.value);

        // update skill in this.skills
        const value = event.target.value;
        this.skills[index][param] = value !== "" && Number(value) == value ? parseInt(value) : value; // store value as int where relevant

        // delete empty skills
        if (param === "name" && value === "") wrapper.remove();

        // adding empty slot if last slot name is filled
        if (param === "name" && value !== "" && index === this.skills.length - 1) {
            const wrapper = this.template.content.cloneNode(true);
            wrapper.querySelector("form").addEventListener("submit", (event) => this.action(event, {}));
            this.wrapper.appendChild(wrapper);
        }

        // filter skills without name, keep last skill empty
        this.skills = this.skills.filter((skill) => skill.name !== undefined && skill.name !== "");
        this.skills.push({});

        // save in local storage
        localStorage.setItem("skills", JSON.stringify(this.skills));

        // update skills index numbering
        const widgets = this.wrapper.querySelectorAll("form");
        let i = 0;
        widgets.forEach((w) => {
            w.dataset.index = i;
            i++;
        });
    }
}

import { qs, qsa, ce } from "./lib/dom-utils.js";
import { calculate, explicitSign } from "./utilities.js";
import { showSpinningWheel, hideSpinningWheel } from "./main-utilities.js";
import { roll, scoreTester } from "./dice-utilities.js";
import { flushMsg } from "./ws-utilities.js";
import { fetchResult } from "./fetch-utilities.js";
import { showAlert } from "./lib/alert.js";

export class Widget {
    constructor(name, action) {
        this.form = qs(`[data-name=${name}] form`);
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

export class Opponents {
    constructor(opponents) {
        this.wrapper = qs("[data-name=opponents] [data-role=opponents-wrapper]");
        this.template = qs("[data-name=opponents] template");
        this.list = opponents;

        if (this.list.length === 0) this.list = [{}];
        this.fillWidgets();
        this.updateOpponentSelectors();
        this.wrapper.addEventListener("change", (e) => this.updateOpponents(e));
    }

    fillWidgets() {
        this.list.forEach((opp, index) => {
            const wrapper = this.template.content.cloneNode(true);
            wrapper.querySelector("[data-role=opponent-wrapper]").dataset.index = index;
            wrapper.querySelector("[data-role=opponent-number]").innerText = index + 1;
            this.fillFields(wrapper, opp);
            this.wrapper.appendChild(wrapper);
        });
    }

    fillFields(wrapper, opp) {
        wrapper.querySelector("[name=name]").value = opp.name ?? "";
        wrapper.querySelector("[name=category]").value = opp.category ?? "std";
        wrapper.querySelector("[name=dex]").value = opp.dex ?? "";
        wrapper.querySelector("[name=san]").value = opp.san ?? "";
        wrapper.querySelector("[name=pain-resistance]").value = opp.painResistance ?? "";
        wrapper.querySelector("[name=pdvm]").value = opp.pdvm ?? "";
        wrapper.querySelector("[name=pdv]").value = opp.pdv ?? "";
        wrapper.querySelector("[name=members]").value = opp.members ?? "";
    }

    async updateOpponents(event) {
        const wrapper = event.target.closest("[data-role=opponent-wrapper]");
        const index = parseInt(wrapper.querySelector("[data-role=opponent-number]").innerText) - 1;
        const param = event.target.name === "pain-resistance" ? "painResistance" : event.target.name;

        // id_xx in name field: load character data
        const characterId = param === "name" && event.target.value.trim().match(/^id_(\d+)$/i)?.[1];
        if (characterId) {
            try {
                const character = await this.fetchCharacter(characterId);
                this.fillFields(wrapper, character);
                Object.assign(this.list[index], character);
            } catch (err) {
                console.error(err);
                showAlert("Personnage introuvable ou accès refusé", "invalid");
                return;
            }
        }

        // data validation
        if (["dex", "san", "pdvm", "pdv"].includes(param)) event.target.value = calculate(event.target.value);
        if (["san", "pdvm"].includes(param) && event.target.value <= 0) event.target.value = "";
        if (param === "dex" && event.target.value < 0) event.target.value = ""; // 0 is valid (unconscious character)
        if (param === "painResistance" && ![-1, 0, 1].includes(parseInt(event.target.value))) event.target.value = "";
        if (param === "members") event.target.value = event.target.value.toUpperCase();

        // updating this.list
        const value = event.target.value;
        this.list[index][param] = value !== "" && Number(value) == value ? parseInt(value) : value; // store value as int where relevant

        // deleting opponent without name
        if (param === "name" && value === "" && index < this.list.length - 1) wrapper.remove();

        // adding empty slot if last slot name is filled
        if (param === "name" && value !== "" && index === this.list.length - 1) {
            const wrapper = this.template.content.cloneNode(true);
            this.wrapper.appendChild(wrapper);
        }

        //if (param === "pdv") event.target.value = calculate(value);

        // filter opponents without name, keep last opponent empty
        this.list = this.list.filter((opp) => opp.name !== undefined && opp.name !== "");
        this.list.push({});

        // save in local storage
        localStorage.setItem("opponents", JSON.stringify(this.list));

        // update opponent wrappers numbering
        const numberWrappers = this.wrapper.querySelectorAll("[data-role=opponent-number]");
        let i = 1;
        numberWrappers.forEach((w) => {
            w.innerText = i;
            w.closest("[data-role=opponent-wrapper]").dataset.index = i - 1; // used by other widgets
            i++;
        });

        if (param === "name") this.updateOpponentSelectors();
    }

    // load a character and convert it to opponent format
    async fetchCharacter(id) {
        const data = new FormData();
        data.append("id", id);
        const character = await fetchResult("/api/get-character", data);
        return {
            name: character.name,
            category: character.special_traits["type-perso"] === "ins" ? "ins" : "std",
            dex: character.attributes.Dex,
            san: Math.max(character.attributes.San, 1), // 0 is rejected by other widgets
            painResistance: character.special_traits["resistance-douleur"],
            pdvm: character.pdxm.PdVm,
            pdv: character.state.PdV,
            members: character.raw_members,
        };
    }

    updateOpponentSelectors() {
        const opponentSelects = qsa("[name=opponent-selector]");

        opponentSelects.forEach((selector) => {
            // update options list
            selector.innerHTML = "";
            if (Object.entries(this.list[0]).length === 0) {
                // if no opponent
                const option = ce("option");
                option.value = "";
                option.innerText = "–";
                selector.appendChild(option);
            } else {
                this.list.forEach((opp, index) => {
                    if (!opp.name) return;
                    const option = ce("option");
                    option.value = index;
                    option.innerText = opp.name;
                    selector.appendChild(option);
                });
            }

            // store choice on change
            selector.addEventListener("change", (e) => {
                localStorage.setItem("selected-opponent", e.target.value);
            });

            // display previous choice
            const selectedOpponentIndex = localStorage.getItem("selected-opponent") ?? 0;
            if (selector.children[selectedOpponentIndex]) selector.children[selectedOpponentIndex].selected = true;
        });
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

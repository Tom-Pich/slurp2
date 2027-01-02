// Scénario : sommaire, recherche et renvois cliquables, construits à partir des titres de la page.
const main = document.querySelector("main")
const TITRES = ":scope > h2, :scope > h3, :scope > h4, :scope > h5, :scope > h6"

// Même longueur que le texte d’origine, pour retrouver les positions
const normaliser = (texte) =>
	Array.from(texte, (c) => {
		const n = c.normalize("NFD")[0].toLowerCase()
		if (n === "’") return "'"
		return /\s/.test(n) ? " " : n.length === c.length ? n : c
	}).join("")

// --- Sections : une par <details> dont le résumé contient un titre
const sections = []
const ids = new Set()
for (const details of main.querySelectorAll("details")) {
	const resume = details.querySelector(":scope > summary")
	const titre = resume?.querySelector(TITRES)
	if (!titre) continue
	const texte = titre.textContent.trim().replace(/\s+/g, " ")
	const base = normaliser(texte).replace(/[^a-z0-9]+/g, "-").replace(/^-|-$/g, "") || "section"
	let id = base
	for (let n = 2; ids.has(id); n++) id = `${base}-${n}`
	ids.add(id)
	resume.id ||= id
	sections.push({ details, resume, texte, niveau: +titre.tagName[1], mots: details.dataset.mots })
}

// --- Aller à une section : ouvrir ses parents, puis défiler
const ouvrirParents = (el) => {
	for (let d = el.closest("details"); d; d = d.parentElement.closest("details")) d.open = true
}
const allerA = (resume, historique = true) => {
	ouvrirParents(resume)
	if (historique) history.pushState(null, "", "#" + resume.id)
	resume.scrollIntoView({ block: "start" })
	resume.focus({ preventScroll: true })
}
const depuisAdresse = () => {
	const cible = document.getElementById(decodeURIComponent(location.hash.slice(1)))
	if (cible) allerA(cible, false)
}

// --- Renvois : « Titre » après « voir », « annexe » ou une flèche devient un lien
const parTitre = new Map()
for (const s of [...sections].sort((a, b) => a.niveau - b.niveau)) {
	const cle = normaliser(s.texte)
	if (!parTitre.has(cle)) parTitre.set(cle, s.resume)
}
const noeudsTexte = (racine) => {
	const marcheur = document.createTreeWalker(racine, NodeFilter.SHOW_TEXT)
	const noeuds = []
	while (marcheur.nextNode()) noeuds.push(marcheur.currentNode)
	return noeuds
}
const creerLien = (cible, texte) => {
	const lien = document.createElement("a")
	lien.href = "#" + cible.id
	lien.textContent = texte
	return lien
}
for (const noeud of noeudsTexte(main)) {
	if (noeud.parentElement.closest("summary, a")) continue
	const texte = noeud.data
	const avant = noeud.parentElement.closest("p, li, div")?.textContent ?? ""
	const debut = avant.indexOf(texte)
	const fragment = document.createDocumentFragment()
	let fin = 0
	for (const m of texte.matchAll(/«\s*([^«»]+?)\s*»/g)) {
		const cible = parTitre.get(normaliser(m[1]))
		const contexte = normaliser(avant.slice(Math.max(0, debut + m.index - 100), debut + m.index))
		if (!cible || !/voir|annexe|→|scene/.test(contexte)) continue
		const position = m.index + m[0].indexOf(m[1])
		fragment.append(texte.slice(fin, position), creerLien(cible, m[1]))
		fin = position + m[1].length
	}
	if (fin) {
		fragment.append(texte.slice(fin))
		noeud.replaceWith(fragment)
	}
}

// --- Sommaire
const nav = document.createElement("nav")
nav.className = "sommaire"
nav.setAttribute("aria-label", "Sommaire")
nav.innerHTML = `<div class="recherche"><input type="search" placeholder="Rechercher dans le scénario" aria-label="Rechercher dans le scénario" /></div>
	<div class="liste"><ul></ul><p class="vide" hidden>Aucun résultat</p></div>
	<div class="outils"><button type="button">Tout replier</button></div>`
const champ = nav.querySelector("input")
const entrees = []
const pile = [{ niveau: 0, ul: nav.querySelector("ul") }]
// Un seul h2 : c’est le titre du scénario, inutile au sommaire
const premier = sections.filter((s) => s.niveau === 2).length > 1 ? 2 : 3
for (const s of sections) {
	if (s.niveau < premier || s.niveau > 4) continue
	while (pile.at(-1).niveau >= s.niveau) pile.pop()
	const li = document.createElement("li")
	li.className = "n" + s.niveau
	const ligne = document.createElement("div")
	ligne.className = "ligne"
	const lien = creerLien(s.resume, s.texte)
	if (s.mots) {
		const mots = document.createElement("small")
		mots.textContent = s.mots
		lien.append(mots)
	}
	ligne.append(lien)
	li.append(ligne)
	const parent = pile.at(-1)
	if (!parent.ul) {
		parent.ul = document.createElement("ul")
		parent.li.append(parent.ul)
		const bouton = document.createElement("button")
		bouton.type = "button"
		bouton.textContent = "▾"
		bouton.setAttribute("aria-label", "Afficher ou masquer les scènes")
		bouton.onclick = () => parent.li.classList.toggle("ouvert")
		parent.li.querySelector(".ligne").append(bouton)
	}
	parent.ul.append(li)
	const entree = { ...s, li, lien, parent: parent.li, ul: null }
	pile.push(entree)
	entrees.push(entree)
}
document.body.prepend(nav)

// --- Section courante
let courante = null
const suivre = () => {
	let trouvee = null
	for (const e of entrees) {
		if (!e.resume.checkVisibility({ contentVisibilityAuto: true })) continue
		if (e.resume.getBoundingClientRect().top > 120) break
		trouvee = e
	}
	if (trouvee === courante) return
	courante?.lien.removeAttribute("aria-current")
	courante = trouvee
	if (!courante) return
	courante.lien.setAttribute("aria-current", "true")
	if (champ.value.trim().length > 1) return
	const branche = new Set()
	for (let li = courante.li; li; li = li.parentElement.closest("li")) branche.add(li)
	for (const e of entrees) e.li.classList.toggle("ouvert", branche.has(e.li))
	const liste = nav.querySelector(".liste")
	const r = courante.lien.getBoundingClientRect(), b = liste.getBoundingClientRect()
	if (r.top < b.top || r.bottom > b.bottom) liste.scrollTop += r.top - b.top - b.height / 3
}
let attente = false
const planifier = () => {
	if (attente) return
	attente = true
	requestAnimationFrame(() => { attente = false; suivre() })
}
addEventListener("scroll", planifier, { passive: true })
main.addEventListener("toggle", planifier, true)

// --- Recherche dans tout le texte
let resultats = new Map() // entrée → passages trouvés
const rechercher = () => {
	const mot = normaliser(champ.value.trim())
	const actif = mot.length > 1
	resultats = new Map()
	const tous = []
	if (actif) {
		const parDetails = new Map(entrees.map((e) => [e.details, e]))
		for (const noeud of noeudsTexte(main)) {
			const texte = normaliser(noeud.data)
			for (let i = texte.indexOf(mot); i >= 0; i = texte.indexOf(mot, i + mot.length)) {
				let d = noeud.parentElement.closest("details")
				while (d && !parDetails.has(d)) d = d.parentElement.closest("details")
				const passage = new Range()
				passage.setStart(noeud, i)
				passage.setEnd(noeud, i + mot.length)
				tous.push(passage)
				if (!d) continue
				const e = parDetails.get(d)
				if (!resultats.has(e)) resultats.set(e, [])
				resultats.get(e).push(passage)
			}
		}
	}
	if (window.Highlight) {
		if (actif) CSS.highlights.set("recherche", new Highlight(...tous))
		else CSS.highlights.delete("recherche")
	}
	const visibles = new Set()
	for (const e of entrees) {
		e.lien.querySelector(".nb")?.remove()
		e.suivant = 0
		const n = resultats.get(e)?.length ?? 0
		if (n) {
			const nb = document.createElement("span")
			nb.className = "nb"
			nb.textContent = n
			e.lien.prepend(nb)
		}
		if (n || (actif && normaliser(e.mots ?? "").includes(mot))) for (let li = e.li; li; li = li.parentElement.closest("li")) visibles.add(li)
	}
	for (const e of entrees) {
		e.li.hidden = actif && !visibles.has(e.li)
		if (actif) e.li.classList.toggle("ouvert", visibles.has(e.li))
	}
	nav.querySelector(".vide").hidden = !actif || visibles.size > 0
	if (!actif) { courante?.lien.removeAttribute("aria-current"); courante = null; suivre() }
}
champ.addEventListener("input", rechercher)
champ.addEventListener("keydown", (ev) => {
	if (ev.key === "Escape") { champ.value = ""; rechercher() }
})

// --- Clics
document.addEventListener("click", (ev) => {
	const lien = ev.target.closest('a[href^="#"]')
	if (lien && !ev.ctrlKey && !ev.metaKey) {
		const cible = document.getElementById(lien.hash.slice(1))
		if (!cible) return
		ev.preventDefault()
		const entree = entrees.find((e) => e.lien === lien)
		const passages = resultats.get(entree)
		if (!passages) return allerA(cible)
		// Recherche en cours : chaque clic mène au passage suivant de la scène
		const passage = passages[entree.suivant++ % passages.length]
		const el = passage.startContainer.parentElement
		history.pushState(null, "", "#" + cible.id)
		ouvrirParents(el)
		scrollTo({ top: scrollY + passage.getBoundingClientRect().top - innerHeight / 3 })
		return
	}
	// Alt + clic sur un titre : ouvrir ou fermer aussi tout ce qu’il contient
	const resume = ev.target.closest("main summary")
	if (resume && ev.altKey) {
		ev.preventDefault()
		const bloc = resume.parentElement
		const ouvrir = !bloc.open
		for (const d of [bloc, ...bloc.querySelectorAll("details")]) d.open = ouvrir
	}
})
nav.querySelector(".outils button").onclick = () => {
	for (const s of sections) if (s.niveau > 2) s.details.open = false
	for (const d of main.querySelectorAll(".detail, .indices, .fiche")) d.open = false
	scrollTo({ top: 0 })
}

addEventListener("hashchange", depuisAdresse)
if (location.hash) depuisAdresse()
suivre()

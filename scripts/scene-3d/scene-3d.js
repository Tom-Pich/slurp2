/* Moteur commun des scènes 3D explorables (skill `scene-3d`).

   Une scène = une page HTML autonome dans scenarii/<scénario>/assets/3d/, qui construit son décor avec
   les fonctions ci-dessous puis appelle `lance({...})` (options documentées sur la fonction).
   Repère : mètres, y vers le haut. Une seule scène par page.

   Après une modification : vérifier les scènes existantes, et incrémenter le ?v= dans leurs pages
   (les .js sont gardés en cache deux semaines). */

import * as THREE from "/scripts/vendor/three.module.min.js";
export { THREE };

const $ = id => document.getElementById(id);
export const tactile = matchMedia("(pointer: coarse)").matches;

// Hasard reproductible : le décor est le même pour tout le monde
let graine = 1973;
export const alea = (a = 1, b) => {
	graine = (graine * 16807) % 2147483647;
	const r = (graine - 1) / 2147483646;
	return b === undefined ? r * a : a + r * (b - a);
};
export const lisse = THREE.MathUtils.smoothstep;
export const borne = THREE.MathUtils.clamp;
export const dans = (x, z, x0, x1, z0, z1) => x >= x0 && x <= x1 && z >= z0 && z <= z1;
const animations = []; // fonctions (temps, dt) appelées à chaque image

export const rendu = new THREE.WebGLRenderer({ antialias: true });
rendu.setPixelRatio(Math.min(devicePixelRatio, tactile ? 1.25 : 1.5));
rendu.shadowMap.enabled = true;
rendu.toneMapping = THREE.ACESFilmicToneMapping;
document.body.prepend(rendu.domElement);

export const scene = new THREE.Scene();
scene.fog = new THREE.FogExp2(0x10161d, .021);
export const camera = new THREE.PerspectiveCamera(65, 1, .05, 400);
camera.rotation.order = "YXZ";
scene.add(camera);

/* ---------- Textures dessinées (traits d'encre et lavis) ---------- */

export function toile(l, h, dessin) {
	const c = document.createElement("canvas");
	c.width = l; c.height = h;
	dessin(c.getContext("2d"), l, h);
	return c;
}
export function texture(c, couleur = true, repete = true) {
	const t = new THREE.CanvasTexture(c);
	if (couleur) t.colorSpace = THREE.SRGBColorSpace;
	if (repete) t.wrapS = t.wrapT = THREE.RepeatWrapping;
	t.anisotropy = 8;
	return t;
}
export function taches(g, l, h, n, teintes, rMin, rMax, alpha) {
	for (let i = 0; i < n; i++) {
		const x = alea(l), y = alea(h), r = alea(rMin, rMax);
		const teinte = teintes[Math.floor(alea(teintes.length))], a = alea(alpha);
		// Répété sur les bords pour que la texture se raccorde
		for (const dx of [0, x < r ? l : -l]) for (const dy of [0, y < r ? h : -h]) {
			const d = g.createRadialGradient(x + dx, y + dy, 0, x + dx, y + dy, r);
			d.addColorStop(0, `rgba(${teinte},${a})`);
			d.addColorStop(1, `rgba(${teinte},0)`);
			g.fillStyle = d;
			g.fillRect(x + dx - r, y + dy - r, 2 * r, 2 * r);
		}
	}
}

// Moellons : renvoie [couleur, relief]
export function pierres(l, h, rangs, ratio) {
	const relief = document.createElement("canvas");
	relief.width = l; relief.height = h;
	const b = relief.getContext("2d");
	b.fillStyle = "#333"; b.fillRect(0, 0, l, h);
	const couleur = toile(l, h, g => {
		g.fillStyle = "#6f6c60"; g.fillRect(0, 0, l, h);
		const hr = h / rangs;
		for (let r = 0; r < rangs; r++) {
			const decal = alea(hr);
			let x = 0;
			while (x < l - 1) {
				let w = hr * alea(.9, ratio);
				if (l - x - w < hr * .7) w = l - x;
				const pts = [], m = hr * .05;
				for (const [u, v] of [[.08, 0], [.5, 0], [.92, 0], [1, .2], [1, .8], [.9, 1], [.5, 1], [.1, 1], [0, .8], [0, .2]])
					pts.push([x + m + u * (w - 2 * m) + alea(-2, 2), r * hr + m + v * (hr - 2 * m) + alea(-3, 3)]);
				const ton = alea(92, 142), chaud = alea(-2, 14);
				for (const dx of [0, -l]) {
					const trace = c => {
						c.beginPath();
						pts.forEach(([px, py], i) => c[i ? "lineTo" : "moveTo"](px + decal + dx, py));
						c.closePath();
					};
					trace(g);
					g.fillStyle = `rgb(${ton + chaud},${ton + chaud * .6},${ton - chaud * .4})`; g.fill();
					g.lineWidth = 2.4; g.strokeStyle = "rgba(22,22,20,.75)"; g.stroke();
					trace(b);
					b.fillStyle = `rgb(${ton + 70},${ton + 70},${ton + 70})`; b.fill();
					b.lineWidth = 6; b.strokeStyle = "#777"; b.stroke();
				}
				x += w;
			}
		}
		taches(g, l, h, 90, ["40,44,36", "150,150,130", "74,84,52"], 20, 110, .32);
		g.strokeStyle = "rgba(20,20,18,.28)"; g.lineWidth = 1.2;
		for (let i = 0; i < 700; i++) {
			const x = alea(l), y = alea(h), t = alea(5, 18);
			g.beginPath(); g.moveTo(x, y); g.lineTo(x + t, y - t * .6); g.stroke();
		}
	});
	taches(b, l, h, 300, ["0,0,0", "255,255,255"], 4, 22, .3);
	return [couleur, relief];
}

export function planches(l, h, n, base, usure) {
	return toile(l, h, g => {
		const w = l / n;
		for (let i = 0; i < n; i++) {
			const v = alea(-16, 16);
			g.fillStyle = `rgb(${base.map(c => c + v)})`; g.fillRect(i * w, 0, w, h);
			for (let k = 0; k < 16; k++) {
				g.strokeStyle = `rgba(18,12,8,${alea(.08, .4)})`; g.lineWidth = alea(.6, 2);
				const x = i * w + alea(w), d = alea(-5, 5);
				g.beginPath(); g.moveTo(x, 0); g.bezierCurveTo(x + d, h * .3, x - d, h * .7, x, h); g.stroke();
			}
			g.fillStyle = "rgba(8,6,5,.9)"; g.fillRect(i * w, 0, 3, h);
		}
		taches(g, l, h, usure, ["150,145,130", "20,16,12"], 15, 90, .3);
	});
}

export const dessinArdoise = () => toile(1024, 1024, (g, l, h) => {
	g.fillStyle = "#14181c"; g.fillRect(0, 0, l, h);
	const n = 14, m = 12, hr = h / n, w = l / m;
	for (let r = 0; r < n; r++) for (let i = -1; i <= m; i++) {
		const v = alea(48, 84), x = i * w + (r % 2) * w / 2;
		g.fillStyle = `rgb(${v},${v + 5},${v + 12})`;
		g.fillRect(x + 1, r * hr + alea(0, 5), w - 3, hr - 3);
	}
	taches(g, l, h, 50, ["90,100,70", "10,12,14"], 20, 100, .4);
});
export const dessinPapierPeint = () => toile(1024, 1024, (g, l, h) => {
	g.fillStyle = "#777a62"; g.fillRect(0, 0, l, h);
	for (let y = 0; y < 8; y++) for (let x = 0; x < 8; x++) {
		const cx = (x + (y % 2) / 2 + .25) * 128, cy = (y + .5) * 128;
		g.strokeStyle = "rgba(50,56,40,.5)"; g.lineWidth = 3;
		g.beginPath(); g.moveTo(cx, cy + 46); g.quadraticCurveTo(cx - 16, cy, cx, cy - 26); g.stroke();
		for (let k = 0; k < 5; k++) {
			const a = k * 1.257;
			g.beginPath(); g.ellipse(cx + Math.cos(a) * 11, cy - 30 + Math.sin(a) * 11, 10, 6, a, 0, 7);
			g.fillStyle = "rgba(108,66,56,.5)"; g.fill(); g.stroke();
		}
	}
	taches(g, l, h, 60, ["34,28,18", "150,140,110", "22,26,18"], 40, 230, .45);
	// Lés décollés
	for (let i = 0; i < 6; i++) {
		const x = 170 * i + alea(30), y = alea(200, 800), t = alea(40, 130);
		g.fillStyle = "#8f8a7b"; g.strokeStyle = "rgba(20,16,10,.8)"; g.lineWidth = 3;
		g.beginPath(); g.moveTo(x, y); g.lineTo(x + t * .4, y + t * .5); g.lineTo(x + t * .2, y + t * 1.7); g.lineTo(x - 8, y + t * 1.2);
		g.closePath(); g.fill(); g.stroke();
	}
});
export const dessinHerbe = () => toile(1024, 1024, (g, l, h) => {
	g.fillStyle = "#3a4227"; g.fillRect(0, 0, l, h);
	taches(g, l, h, 160, ["70,74,42", "24,30,18", "88,80,48"], 20, 120, .5);
	for (let i = 0; i < 9000; i++) {
		const x = alea(l), y = alea(h);
		g.strokeStyle = `rgba(${alea(30, 120)},${alea(50, 125)},${alea(20, 60)},.55)`; g.lineWidth = alea(1, 2.4);
		g.beginPath(); g.moveTo(x, y); g.lineTo(x + alea(-9, 9), y - alea(8, 24)); g.stroke();
	}
});
export const dessinPlatre = () => toile(512, 512, (g, l, h) => {
	g.fillStyle = "#8a8578"; g.fillRect(0, 0, l, h);
	taches(g, l, h, 50, ["40,36,24", "165,160,145"], 30, 140, .5);
	g.strokeStyle = "rgba(20,18,14,.6)"; g.lineWidth = 1.5;
	for (let i = 0; i < 9; i++) {
		let x = alea(l), y = alea(h); g.beginPath(); g.moveTo(x, y);
		for (let k = 0; k < 9; k++) g.lineTo(x += alea(-30, 30), y += alea(5, 26));
		g.stroke();
	}
});
export const dessinFeuilles = () => toile(512, 512, (g, l) => {
	for (let i = 0; i < 130; i++) {
		const a = alea(6.28), d = Math.sqrt(alea()) * l * .42, t = alea(16, 34);
		g.save(); g.translate(l / 2 + Math.cos(a) * d, l / 2 + Math.sin(a) * d); g.rotate(alea(6.28));
		g.fillStyle = `rgb(${alea(36, 78)},${alea(52, 88)},${alea(26, 46)})`;
		g.strokeStyle = "#11150d"; g.lineWidth = 2;
		g.beginPath(); g.moveTo(-t, 0); g.quadraticCurveTo(0, -t * .8, t, 0); g.quadraticCurveTo(0, t * .8, -t, 0); g.fill(); g.stroke();
		g.beginPath(); g.moveTo(-t, 0); g.lineTo(t, 0); g.stroke();
		g.restore();
	}
});
export const dessinTouffe = () => toile(256, 256, (g, l, h) => {
	for (let i = 0; i < 34; i++) {
		const x = alea(70, 186), px = x + alea(-70, 70), py = alea(10, 130), w = alea(3, 6);
		g.fillStyle = `rgb(${alea(70, 128)},${alea(78, 116)},${alea(38, 62)})`;
		g.strokeStyle = "rgba(18,22,12,.8)"; g.lineWidth = 1.2;
		g.beginPath(); g.moveTo(x - w, h); g.quadraticCurveTo(x, h * .6, px, py); g.quadraticCurveTo(x + w, h * .6, x + w, h); g.fill(); g.stroke();
	}
});

/* ---------- Matériaux ---------- */

export const noir = new THREE.DataTexture(new Uint8Array([0, 0, 0, 255]), 1, 1);
noir.needsUpdate = true;
export const mat = o => new THREE.MeshStandardMaterial({ roughness: .9, ...o });
// Intérieur : l'aoMap noire supprime la lueur du ciel, seule la lampe éclaire
export const matInt = o => mat({ aoMap: noir, ...o });

/* ---------- Outils de construction ---------- */

export const ajoute = (geo, m, x = 0, y = 0, z = 0, parent = scene) => {
	const o = new THREE.Mesh(geo, m);
	o.position.set(x, y, z);
	o.castShadow = o.receiveShadow = true;
	parent.add(o);
	return o;
};
// Boîte posée par ses bornes, texture à l'échelle réelle (ech = mètres par répétition)
export function boite(x0, x1, y0, y1, z0, z1, m, ech = 2, parent = scene) {
	const l = x1 - x0, h = y1 - y0, p = z1 - z0;
	const geo = new THREE.BoxGeometry(l, h, p), uv = geo.attributes.uv;
	const dims = [[p, h], [p, h], [l, p], [l, p], [l, h], [l, h]];
	const du = alea(1), dv = alea(1);
	for (let i = 0; i < uv.count; i++) {
		const [a, b] = dims[i >> 2];
		uv.setXY(i, uv.getX(i) * a / ech + du, uv.getY(i) * b / ech + dv);
	}
	return ajoute(geo, m, (x0 + x1) / 2, (y0 + y1) / 2, (z0 + z1) / 2, parent);
}
export function profil(points, ep, m, ech, trous = []) {
	const forme = new THREE.Shape(points.map(p => new THREE.Vector2(...p)));
	for (const t of trous) forme.holes.push(new THREE.Path(t.map(p => new THREE.Vector2(...p))));
	const geo = new THREE.ExtrudeGeometry(forme, { depth: ep, bevelEnabled: false }), uv = geo.attributes.uv;
	// Texture projetée selon l'orientation de chaque face, pour garder les rangs horizontaux
	const p = geo.attributes.position, n = geo.attributes.normal;
	for (let i = 0; i < uv.count; i++) {
		const x = p.getX(i), y = p.getY(i), z = p.getZ(i);
		if (Math.abs(n.getZ(i)) > .7) uv.setXY(i, x / ech, y / ech);
		else if (Math.abs(n.getX(i)) > .7) uv.setXY(i, z / ech, y / ech);
		else uv.setXY(i, x / ech, z / ech);
	}
	return ajoute(geo, m);
}
export function tube(points, r, m, parent = scene) {
	const c = new THREE.CatmullRomCurve3(points.map(p => new THREE.Vector3(...p)));
	return ajoute(new THREE.TubeGeometry(c, points.length * 5, r, 7), m, 0, 0, 0, parent);
}

/* ---------- Extérieur : terrain, boue, mer, ciel, végétation ---------- */

// Sol de 200 m de côté ; sol(x, z) donne sa hauteur
export function terrain(sol, dessin) {
	const geo = new THREE.PlaneGeometry(200, 200, 160, 160).rotateX(-Math.PI / 2), p = geo.attributes.position, uv = geo.attributes.uv;
	for (let i = 0; i < p.count; i++) {
		p.setY(i, sol(p.getX(i), p.getZ(i)) - .02);
		uv.setXY(i, p.getX(i) / 3, p.getZ(i) / 3);
	}
	geo.computeVertexNormals();
	ajoute(geo, mat({ map: texture(dessin), bumpMap: texture(dessin, false), bumpScale: 3 })).castShadow = false;
}
export function boue(l, h, x, z, flaques, sol) {
	const pts = Array.from({ length: flaques }, () => [alea(.2, .8), alea(.08, .92), alea(.05, .13)]);
	const pas = 1024 / Math.max(l, h), cl = Math.round(l * pas), ch = Math.round(h * pas);
	const zone = (g, couleur) => pts.forEach(([u, v, r]) => {
		g.fillStyle = couleur; g.beginPath();
		g.ellipse(u * cl, v * ch, r * Math.min(cl, ch) * 1.7, r * Math.min(cl, ch), (l > h ? 0 : 1.4) + u * .5, 0, 7); g.fill();
	});
	const c = toile(cl, ch, g => {
		g.fillStyle = "#4b3d2e"; g.fillRect(0, 0, cl, ch);
		taches(g, cl, ch, 120, ["28,22,16", "100,84,62"], 8, 50, .5);
		zone(g, "#1d2022");
		g.globalCompositeOperation = "destination-out";
		for (let i = 0; i < 420; i++) {
			const t = alea(), bord = alea() < .5 ? 0 : 1, r = alea(6, Math.min(cl, ch) * .16);
			g.beginPath();
			l > h ? g.arc(t * cl, bord * ch, r, 0, 7) : g.arc(bord * cl, t * ch, r, 0, 7);
			g.fill();
		}
	});
	const geo = new THREE.PlaneGeometry(l, h, 4, 24).rotateX(-Math.PI / 2), p = geo.attributes.position;
	for (let i = 0; i < p.count; i++) p.setY(i, sol(p.getX(i) + x, p.getZ(i) + z));
	const rug = toile(cl, ch, g => { g.fillStyle = "#ddd"; g.fillRect(0, 0, cl, ch); zone(g, "#101010"); });
	const o = ajoute(geo,
		mat({ map: texture(c, true, false), roughnessMap: texture(rug, false, false), roughness: 1, transparent: true, polygonOffset: true, polygonOffsetFactor: -2, polygonOffsetUnits: -2 }), x, .012, z);
	o.castShadow = false;
}
export function mer(y) {
	const tMer = texture(toile(512, 512, (g, l, h) => {
		g.fillStyle = "#777"; g.fillRect(0, 0, l, h);
		taches(g, l, h, 420, ["255,255,255", "0,0,0"], 10, 46, .5);
	}), false);
	tMer.repeat.set(60, 60);
	ajoute(new THREE.PlaneGeometry(700, 700).rotateX(-Math.PI / 2),
		mat({ color: 0x24333d, roughness: .35, bumpMap: tMer, bumpScale: 6 }), 0, y, 0).castShadow = false;
	animations.push(t => tMer.offset.set(t * .004, t * .009));
}
// Ciel de nuit couvert
export function cielNuageux() {
	const matCiel = new THREE.ShaderMaterial({
		side: THREE.BackSide, depthWrite: false, fog: false, uniforms: { t: { value: 0 } },
		vertexShader: "varying vec3 d; void main() { d = position; gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.); }",
		fragmentShader: `varying vec3 d; uniform float t;
			float h(vec2 p) { return fract(sin(dot(p, vec2(127.1, 311.7))) * 43758.5453); }
			float b(vec2 p) { vec2 i = floor(p), f = fract(p); f = f * f * (3. - 2. * f);
				return mix(mix(h(i), h(i + vec2(1, 0)), f.x), mix(h(i + vec2(0, 1)), h(i + vec2(1, 1)), f.x), f.y); }
			void main() {
				vec3 n = normalize(d); float y = max(n.y, 0.);
				vec2 p = n.xz / (y + .22) * 1.5 + vec2(t * .02, t * .008);
				float c = b(p) * .5 + b(p * 2.1) * .27 + b(p * 4.3) * .15 + b(p * 9.) * .08;
				vec3 k = mix(vec3(.012, .017, .024), vec3(.062, .078, .1), smoothstep(.3, .75, c));
				k = mix(vec3(.034, .046, .058), k, smoothstep(0., .25, y));
				gl_FragColor = vec4(k, 1.);
				#include <colorspace_fragment>
			}`
	});
	const ciel = new THREE.Mesh(new THREE.SphereGeometry(300, 32, 16), matCiel);
	scene.add(ciel);
	ciel.userData.decor = true;
	animations.push(t => { matCiel.uniforms.t.value = t; ciel.position.copy(camera.position); });
}
export function instances(geo, m, poses, ombre) {
	const o = new THREE.InstancedMesh(geo, m, poses.length), a = new THREE.Object3D(), c = new THREE.Color();
	poses.forEach(([x, y, z, rx, ry, rz, e], i) => {
		a.position.set(x, y, z); a.rotation.set(rx, ry, rz); a.scale.setScalar(e); a.updateMatrix();
		o.setMatrixAt(i, a.matrix); o.setColorAt(i, c.setScalar(alea(.65, 1.15)));
	});
	o.castShadow = ombre; o.receiveShadow = true;
	scene.add(o);
}
// Buisson de ronces : ajoute ses feuilles à `poses` (à passer ensuite à `instances`) et dessine ses tiges
export function buisson(poses, x, z, l, h, p, n, sol, mTige) {
	const y = sol(x, z);
	for (let i = 0; i < n; i++) {
		const a = alea(6.28), b = Math.acos(alea()), k = alea(.6, 1);
		poses.push([x + Math.cos(a) * Math.sin(b) * l * k, y + Math.cos(b) * h * k + .12, z + Math.sin(a) * Math.sin(b) * p * k, alea(-.9, .9), alea(6.28), alea(6.28), alea(.55, 1.05)]);
	}
	for (let i = 0; i < 4; i++) {
		const a = alea(6.28), r = l * alea(1, 1.5), H = h * alea(1, 1.4);
		const arc = new THREE.QuadraticBezierCurve3(new THREE.Vector3(x, y, z), new THREE.Vector3(x + Math.cos(a) * r * .5, y + H * 1.7, z + Math.sin(a) * r * .5), new THREE.Vector3(x + Math.cos(a) * r * 1.3, y + H * .35, z + Math.sin(a) * r * 1.3));
		ajoute(new THREE.TubeGeometry(arc, 14, .009, 5), mTige);
	}
}

/* ---------- Intérieur ---------- */

// Poussière au sol et traces de pas confuses
export function poussiereSol(x0, x1, z0, z1) {
	const c = toile(512, 1536, (g, l, h) => {
		g.fillStyle = "rgba(150,143,126,.42)"; g.fillRect(0, 0, l, h);
		taches(g, l, h, 160, ["170,163,145", "110,104,90"], 20, 100, .3);
		g.globalCompositeOperation = "destination-out";
		for (let i = 0; i < 46; i++) {
			const x = alea(.2, .85) * l, y = alea(.02, .97) * h, a = alea() < .8 ? alea(-.5, .5) : alea(6.28), s = i % 2 ? 1 : -1;
			g.save(); g.translate(x, y); g.rotate(a + (i % 3 ? 0 : Math.PI)); g.scale(s, 1);
			g.fillStyle = `rgba(0,0,0,${alea(.45, .95)})`;
			g.beginPath(); g.ellipse(0, -14, 13, 24, .1, 0, 7); g.fill();
			g.beginPath(); g.ellipse(2, 26, 10, 12, 0, 0, 7); g.fill();
			g.restore();
		}
	});
	const o = ajoute(new THREE.PlaneGeometry(x1 - x0, z1 - z0).rotateX(-Math.PI / 2),
		matInt({ map: texture(c, true, false), transparent: true, roughness: 1, polygonOffset: true, polygonOffsetFactor: -2, polygonOffsetUnits: -2 }), (x0 + x1) / 2, .004, (z0 + z1) / 2);
	o.castShadow = false;
}
export const dessinToileAraignee = () => toile(256, 256, g => {
	g.strokeStyle = "rgba(210,210,200,.5)"; g.lineWidth = 1;
	for (let i = 0; i <= 7; i++) { const a = i / 7 * 1.57; g.beginPath(); g.moveTo(0, 0); g.lineTo(Math.cos(a) * 250, Math.sin(a) * 250); g.stroke(); }
	for (let r = 25; r < 240; r += 19) for (let i = 0; i < 7; i++) {
		const a = i / 7 * 1.57, b = (i + 1) / 7 * 1.57, m = (a + b) / 2;
		g.beginPath(); g.moveTo(Math.cos(a) * r, Math.sin(a) * r); g.quadraticCurveTo(Math.cos(m) * r * .86, Math.sin(m) * r * .86, Math.cos(b) * r, Math.sin(b) * r); g.stroke();
	}
});

/* ---------- Lampe torche ---------- */

const lampe = new THREE.SpotLight(0xffeccb, 0, 45, .56, .6, 1.6);
lampe.castShadow = true;
lampe.shadow.mapSize.set(tactile ? 512 : 1024, tactile ? 512 : 1024);
lampe.shadow.camera.near = .15;
lampe.shadow.bias = -.0006;
lampe.shadow.normalBias = .015;
lampe.shadow.radius = 3;
lampe.map = texture(toile(256, 256, g => {
	const d = g.createRadialGradient(128, 128, 0, 128, 128, 128);
	d.addColorStop(0, "#fff"); d.addColorStop(.3, "#f1f1f1"); d.addColorStop(.42, "#a4a4a4"); d.addColorStop(.5, "#bcbcbc"); d.addColorStop(.75, "#666"); d.addColorStop(1, "#222");
	g.fillStyle = d; g.fillRect(0, 0, 256, 256);
}), true, false);
scene.add(lampe, lampe.target);
// Lumière renvoyée par la surface éclairée
const rebond = new THREE.PointLight(0xffdcb0, 0, 5, 1.6);
scene.add(rebond);
let allumee = true;
const dirLampe = new THREE.Vector3(0, 0, -1);

/* ---------- Pluie et poussière en suspension ---------- */

const uPluie = { t: { value: 0 }, dirL: { value: dirLampe }, force: { value: 1 }, centre: { value: new THREE.Vector3() } };
// abris : conditions GLSL sur m (position monde) où il ne pleut pas, ex. "m.x > 0. && m.y < 3."
export function pluie(abris = []) {
	const n = tactile ? 3500 : 8000, p = new Float32Array(n * 6), b = new Float32Array(n * 2);
	for (let i = 0; i < n; i++) {
		const v = [alea(24), alea(14), alea(24)];
		p.set([...v, ...v], i * 6); b[i * 2 + 1] = 1;
	}
	const geo = new THREE.BufferGeometry();
	geo.setAttribute("position", new THREE.BufferAttribute(p, 3));
	geo.setAttribute("bout", new THREE.BufferAttribute(b, 1));
	const pluie = new THREE.LineSegments(geo, new THREE.ShaderMaterial({
		uniforms: uPluie, transparent: true, depthWrite: false, blending: THREE.AdditiveBlending,
		vertexShader: `attribute float bout; uniform float t; uniform vec3 centre; varying vec3 m;
			void main() {
				vec3 v = vec3(1.3, -9., .5), boite = vec3(24., 14., 24.);
				m = mod(position + v * t - centre, boite) - boite * .5 + centre - v * bout * .035;
				gl_Position = projectionMatrix * viewMatrix * vec4(m, 1.);
			}`,
		fragmentShader: `varying vec3 m; uniform vec3 dirL; uniform float force;
			void main() {
				${abris.map(a => `if (${a}) discard;`).join(" ")}
				vec3 d = m - cameraPosition; float l = length(d);
				float cone = smoothstep(.87, .99, dot(d / l, dirL)) * force;
				float a = .035 + cone * .55 / (1. + l * l * .1);
				gl_FragColor = vec4(vec3(.75, .82, .9) * a * smoothstep(.3, 1.2, l) * smoothstep(12., 6., l), 1.);
			}`
	}));
	pluie.frustumCulled = false;
	scene.add(pluie);
}
// Grains en suspension dans un volume, visibles dans le faisceau
export function poussiereAir(x0, x1, y0, y1, z0, z1, n = 450) {
	const poussiere = new THREE.Points(new THREE.BufferGeometry(), new THREE.ShaderMaterial({
		uniforms: uPluie, transparent: true, depthWrite: false, blending: THREE.AdditiveBlending,
		vertexShader: `uniform float t; varying vec3 m;
			void main() {
				m = position + .12 * vec3(sin(t * .3 + position.z * 9.), sin(t * .23 + position.x * 7.), cos(t * .27 + position.y * 8.));
				vec4 q = viewMatrix * vec4(m, 1.); gl_Position = projectionMatrix * q; gl_PointSize = clamp(5. / -q.z, 1., 5.);
			}`,
		fragmentShader: `varying vec3 m; uniform vec3 dirL; uniform float force;
			void main() {
				vec3 d = m - cameraPosition; float l = length(d);
				float r = 1. - 2. * length(gl_PointCoord - .5);
				gl_FragColor = vec4(vec3(1., .92, .78) * max(r, 0.) * smoothstep(.88, .98, dot(d / l, dirL)) * force * .4 / (1. + l * .6), 1.);
			}`
	}));
	const p = [];
	for (let i = 0; i < n; i++) p.push(alea(x0, x1), alea(y0, y1), alea(z0, z1));
	poussiere.geometry.setAttribute("position", new THREE.Float32BufferAttribute(p, 3));
	poussiere.frustumCulled = false;
	scene.add(poussiere);
}

/* ---------- Son ---------- */

let son;
// Alerte à l'écran si un fichier son est absent ou illisible. Tout fichier son doit passer par `piste`.
const manquants = new Set();
function sonManquant(url) {
	const complete = new URL(url, location.href).href;
	if (manquants.has(complete)) return;
	manquants.add(complete);
	console.warn("Fichier son manquant :", complete);
	const p = document.createElement("p");
	p.textContent = `Fichier son manquant : ${complete}`;
	$("alertes").append(p);
}
export function piste(url, boucle = true) {
	const a = new Audio();
	a.loop = boucle; a.volume = boucle ? 0 : 1; a.preload = "auto";
	a.addEventListener("error", () => sonManquant(url));
	a.src = url;
	// Certains navigateurs mobiles ne chargent le son qu'à la lecture : on vérifie tout de suite
	fetch(url, { method: "HEAD" }).then(r => {
		if (!r.ok || !/^(audio|application\/ogg)/.test(r.headers.get("content-type") ?? "")) sonManquant(url);
	}).catch(() => sonManquant(url));
	return a;
}
export function bruit(duree, freq, gain, q = 1) {
	if (!son) return;
	const n = son.sampleRate * duree, buf = son.createBuffer(1, n, son.sampleRate), d = buf.getChannelData(0);
	for (let i = 0; i < n; i++) d[i] = (Math.random() * 2 - 1) * Math.pow(1 - i / n, 3);
	const s = son.createBufferSource(), f = son.createBiquadFilter(), g = son.createGain();
	s.buffer = buf; f.type = "bandpass"; f.frequency.value = freq; f.Q.value = q; g.gain.value = gain;
	s.connect(f).connect(g).connect(son.destination); s.start();
}
// Grincement : une suite d'à-coups de fréquence irrégulière dans deux résonances
export function grince(duree) {
	if (!son) return;
	const n = son.sampleRate * duree, buf = son.createBuffer(1, n, son.sampleRate), d = buf.getChannelData(0);
	let phase = 0;
	for (let i = 0; i < n; i++) {
		const u = i / n, f = 55 + 60 * Math.sin(u * 5) ** 2 + 22 * Math.sin(u * 31);
		phase += f / son.sampleRate;
		if (phase > 1) { phase -= 1; d[i] = .6 + Math.random() * .4; }
		d[i] *= Math.sin(Math.PI * u) * (.55 + .45 * Math.sin(u * 23));
	}
	for (const [f, q, v] of [[720, 9, 1.6], [1650, 12, .9]]) {
		const s = son.createBufferSource(), b = son.createBiquadFilter(), g = son.createGain();
		s.buffer = buf; b.type = "bandpass"; b.frequency.value = f; b.Q.value = q; g.gain.value = v;
		s.connect(b).connect(g).connect(son.destination); s.start();
	}
}

/* ---------- Commandes et boucle ---------- */

const interface_ = document.createElement("div");
interface_.innerHTML = `<div id="viseur" hidden></div><div id="message" hidden></div>
	<div id="tactile" hidden><button id="avancer">Avancer</button><button id="lampe">Lampe</button></div>
	<div id="alertes" role="alert"></div>`;
document.body.append(interface_);
$("alertes").addEventListener("click", () => $("alertes").replaceChildren());

const etat = { commence: false };
const touches = new Set();
let avance = false, avis = "", finAvis = 0, temps = 0, visee = null, joueur = { x: 0, z: 0, lacet: 0, tangage: 0 };

function message(t) { $("message").hidden = !t; $("message").textContent = t; }
export function avise(texte, duree = 2) { avis = texte; finAvis = temps + duree; }
export function fermeeACle() {
	avise("Fermée à clé");
	[0, 110, 260].forEach(t => setTimeout(() => bruit(.08, 900, .7, 3), t));
}
function agit() { visee?.agit(); }
function bascule() { allumee = !allumee; bruit(.03, 2600, .5, 4); }
function capture() {
	if (tactile) return;
	try { rendu.domElement.requestPointerLock()?.catch?.(() => {}); } catch { /* repli : glisser pour regarder */ }
}
function tourne(dx, dy, k) {
	joueur.lacet -= dx * k;
	joueur.tangage = borne(joueur.tangage - dy * k, -1.4, 1.4);
}
let glisse = null;
const vue = rendu.domElement;
vue.addEventListener("pointerdown", e => { glisse = { id: e.pointerId, x: e.clientX, y: e.clientY, total: 0 }; });
addEventListener("pointermove", e => {
	if (document.pointerLockElement === vue) return tourne(e.movementX, e.movementY, .0021);
	if (!glisse || glisse.id !== e.pointerId) return;
	const dx = e.clientX - glisse.x, dy = e.clientY - glisse.y;
	glisse.x = e.clientX; glisse.y = e.clientY; glisse.total += Math.abs(dx) + Math.abs(dy);
	tourne(-dx, -dy, .0045);
});
addEventListener("pointerup", e => {
	if (!glisse || glisse.id !== e.pointerId) return;
	const clic = glisse.total < 8;
	glisse = null;
	if (!etat.commence || !clic) return;
	if (!tactile && document.pointerLockElement !== vue) capture();
	agit();
});
addEventListener("pointercancel", () => { glisse = null; });
addEventListener("keydown", e => {
	if (!etat.commence || e.ctrlKey || e.metaKey) return;
	touches.add(e.code);
	if (e.code.startsWith("Arrow")) e.preventDefault();
	if (e.repeat) return;
	if (e.code === "KeyE") agit();
	if (e.code === "KeyF") bascule();
});
addEventListener("keyup", e => touches.delete(e.code));
addEventListener("blur", () => { touches.clear(); avance = false; });
$("avancer").addEventListener("pointerdown", () => { avance = true; });
for (const t of ["pointerup", "pointercancel", "pointerleave"]) $("avancer").addEventListener(t, () => { avance = false; });
$("lampe").addEventListener("click", bascule);

function taille() {
	rendu.setSize(innerWidth, innerHeight);
	camera.aspect = innerWidth / innerHeight;
	camera.fov = camera.aspect < 1 ? 80 : 65;
	camera.updateProjectionMatrix();
}
addEventListener("resize", taille);
taille();

/* Démarre la scène, une fois le décor construit.
   - depart      { x, z, lacet, tangage } (radians ; lacet 0 = regard vers -z)
   - libre       (x, z) => le joueur peut-il se tenir là ?
   - sol         (x, z) => hauteur du sol (0 par défaut)
   - interieur   (x, z) => est-on à l'intérieur ? (pas, vitesse, ambiance sonore)
   - actions     [{ objet | zone, portee, texte: () => "Ouvrir la porte" ou "", agit() }]
                 objet : groupe dont les parties directes sont visées ; zone : mesh invisible hors scène
   - sons        { dehors: url, dedans: url }, facultatifs
   - volumeDehors (dedans 0..1) => volume du son extérieur
   - chaqueImage (temps, dt) => animations propres à la scène */
export function lance({ depart, libre, sol = () => 0, interieur = () => false, actions = [], sons = {}, volumeDehors = d => .75 - d * .55, chaqueImage = () => {} }) {
	joueur = { lacet: 0, tangage: 0, ...depart };
	const pDehors = sons.dehors && piste(sons.dehors), pDedans = sons.dedans && piste(sons.dedans);
	const pistes = [pDehors, pDedans].filter(Boolean);
	const joue = () => pistes.forEach(a => a.play().catch(() => {}));

	const obstacles = [];
	scene.traverse(o => { if (o.isMesh && !o.isInstancedMesh && !o.userData.decor && !o.userData.vitre) obstacles.push(o); });
	actions.forEach(a => a.zone?.updateMatrixWorld());

	$("aide").innerHTML = tactile ? "Glisser : regarder · Toucher une porte ou une fenêtre : agir"
		: "Souris : regarder · Z Q S D ou flèches : marcher<br>Clic ou E : agir · F : lampe torche · Échap : libérer la souris";
	$("accueil").addEventListener("click", () => {
		if (!etat.commence) {
			etat.commence = true;
			son = new AudioContext();
			joue();
			$("viseur").hidden = false;
			$("tactile").hidden = !tactile;
			bruit(.03, 2600, .5, 4);
		}
		$("accueil").hidden = true;
		capture();
	});
	$("lancer").disabled = false;
	$("lancer").textContent = "Allumer la lampe";
	document.addEventListener("visibilitychange", () => {
		if (etat.commence) document.hidden ? pistes.forEach(a => a.pause()) : joue();
	});

	const rayon = new THREE.Raycaster(), vise = new THREE.Vector3();
	const avant = new THREE.Vector3(), droite = new THREE.Vector3(), centreEcran = new THREE.Vector2();
	let distance = 5, pas = 0, precedent = performance.now(), dedans = 0;

	rendu.setAnimationLoop(maintenant => {
		const dt = Math.min((maintenant - precedent) / 1000, .05);
		precedent = maintenant;
		temps += dt;

		// Marche
		const dehors = !interieur(joueur.x, joueur.z);
		const a = c => touches.has(c) ? 1 : 0;
		const av = borne(a("KeyW") + a("ArrowUp") + (avance ? 1 : 0), 0, 1) - borne(a("KeyS") + a("ArrowDown"), 0, 1);
		const co = borne(a("KeyD") + a("ArrowRight"), 0, 1) - borne(a("KeyA") + a("ArrowLeft"), 0, 1);
		const s = Math.sin(joueur.lacet), c = Math.cos(joueur.lacet);
		if (av || co) {
			const v = (dehors ? 1.7 : 1.1) * dt / Math.hypot(av, co);
			const dx = (-s * av + c * co) * v, dz = (-c * av - s * co) * v;
			const x0 = joueur.x, z0 = joueur.z;
			if (libre(joueur.x + dx, joueur.z)) joueur.x += dx;
			if (libre(joueur.x, joueur.z + dz)) joueur.z += dz;
			const avantPas = Math.floor(pas);
			pas += Math.hypot(joueur.x - x0, joueur.z - z0) / .72;
			if (Math.floor(pas) > avantPas) dehors ? bruit(.2, 480, .35, .7) : bruit(.13, 170, 1.3);
		}
		camera.position.set(joueur.x, (dehors ? sol(joueur.x, joueur.z) : 0) + 1.65 + Math.sin(pas * 2 * Math.PI) * .018 + Math.sin(temps * 1.4) * .004, joueur.z);
		camera.rotation.set(joueur.tangage, joueur.lacet, 0);
		camera.updateMatrixWorld();

		chaqueImage(temps, dt);
		animations.forEach(f => f(temps, dt));

		// Lampe tenue à la main : elle suit le regard avec un léger retard
		camera.getWorldDirection(avant);
		dirLampe.lerp(avant, 1 - Math.exp(-dt * 11)).normalize();
		droite.set(c, 0, -s);
		lampe.position.copy(camera.position).addScaledVector(droite, .16).addScaledVector(avant, .05);
		lampe.position.y -= .2;
		lampe.target.position.copy(camera.position).addScaledVector(dirLampe, 8);
		lampe.target.position.y += Math.sin(temps * 1.1) * .03;

		rayon.setFromCamera(centreEcran, camera);
		const touche = rayon.intersectObjects(obstacles, false)[0];
		distance += ((touche ? Math.min(touche.distance, 14) : 14) - distance) * (1 - Math.exp(-dt * 5));
		visee = actions.find(({ objet, zone, portee = 2.6 }) => {
			if (objet) return touche && touche.distance < portee && touche.object.parent === objet;
			const f = rayon.intersectObject(zone)[0];
			return f && f.distance < portee && (!touche || f.distance < touche.distance + .1);
		}) ?? null;

		const force = etat.commence && allumee ? 1 : 0;
		lampe.intensity = force * 9 * Math.pow(Math.max(distance, .6), 1.15); // l'œil s'adapte de près
		vise.copy(lampe.position).addScaledVector(dirLampe, Math.max(distance - .5, .2));
		rebond.position.copy(vise);
		rebond.intensity = force * (distance < 5 ? 1.1 : .5);
		uPluie.force.value = force;
		uPluie.t.value = temps;
		uPluie.centre.value.copy(camera.position);

		message(etat.commence && visee ? (temps < finAvis ? avis : visee.texte()) : "");

		dedans += ((dehors ? 0 : 1) - dedans) * (1 - Math.exp(-dt * 2));
		if (etat.commence) {
			if (pDehors) pDehors.volume = borne(volumeDehors(dedans), 0, 1);
			if (pDedans) pDedans.volume = borne(dedans * .7, 0, 1);
		}
		rendu.render(scene, camera);
	});
	window.scene3d = { joueur, rendu }; // réglages depuis la console, tests
}

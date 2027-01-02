# Mode d’emploi des scénarios (affichage en trois colonnes)

Sommaire à gauche, scénario au centre, illustrations et encadrés à droite.

## En séance

- **Sommaire** : il suit la lecture et montre les scènes de l’acte courant, avec leurs mots-clés. Un clic ouvre la scène et y mène. La flèche ▾ affiche les scènes d’un autre acte sans quitter sa place.
- **Recherche** (en haut du sommaire) : dans tout le texte, blocs repliés compris, sans tenir compte des accents ni des majuscules, à partir de 2 caractères. Seules les scènes concernées restent, avec le nombre de passages. Chaque clic sur une scène mène au passage suivant. Échap efface la recherche.
- **Renvois** : « voir « Le port » » est un lien. Le bouton Retour du navigateur ramène où l’on était.
- **Alt + clic sur un titre** : ouvre ou ferme le bloc et tout ce qu’il contient.
- **Tout replier** : en bas du sommaire.
- **Images** : un clic ouvre l’image d’une scène en grand, dans un nouvel onglet.
- **Fenêtre étroite** (moins de 1 180 px) : la colonne de droite passe dans le texte. **Téléphone** : scénario seul, sans sommaire ni recherche.
- **Impression** : deux colonnes, sans sommaire. Seuls les blocs ouverts sont imprimés.

## Dans le fichier HTML

- **Mots-clés d’une scène** : `<details data-mots="Dai, excursion de J-4">`
- **Lien vers une scène** : son titre exact entre guillemets, après « voir », « annexe » ou « → ». Sans guillemets, pas de lien.
- **Colonne de droite** : `<aside>…</aside>`, juste avant le paragraphe en regard duquel il doit s’afficher.
- **Illustration** (ajouter `class="portrait"` à `<figure>` pour un format vertical) :

  ```html
  <aside>
  	<figure>
  		<a href="assets/port.jpeg" target="_blank"><img src="assets/port.jpeg" alt="Le port" loading="lazy" /></a>
  		<figcaption>Le port</figcaption>
  	</figure>
  </aside>
  ```

- **Indices** : `<details class="indices"><summary>Indices</summary>…</details>`
- **Détails secondaires** : `<details class="detail"><summary>Papiers d’Helen</summary>…</details>`
- **Sous-partie** : `<details><summary><h5>Au dîner</h5></summary>…</details>`
- **Couleurs du scénario**, dans le `<head>` : `:root { --couleur: #2b3a44; --accent: #6f7a4f; }`

## Passer un ancien scénario au nouvel affichage

Dans le `<head>`, remplacer la ligne de `scenarii.css` par :

```html
<link rel="stylesheet" href="/scenarii/scenario.css" />
<script src="/scenarii/scenario.js" defer></script>
```

Le sommaire et la recherche fonctionnent aussitôt. Mots-clés, images à droite, fiche et blocs repliables s’ajoutent ensuite, au fil des besoins. Sans ce changement, un ancien scénario garde son affichage.

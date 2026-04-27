## [1.2.0] - 2026-04-27 — T718

### Ajout
- **Categories_Helper** () : helper statique fournissant la liste dynamique des catégories WooCommerce via . Méthodes :  (retourne array slug→nom, sous-catégories préfixées "— ") et  (normalise SELECT2 array ou TEXT CSV legacy).
- Contrôle **SELECT2 multiple** "Catégories WooCommerce" sur 4 widgets : Products_Grid, Products_Slider, Products_List, Categories_Grid. Rétrocompatible (normalize_value gère les données TEXT legacy sauvegardées en CSV).

### Correction
- **Bug rendu Slider** : produits sans image uploadée affichaient un bloc vide (placeholder gris). Fix : remplacement du  par affichage systématique de l'image avec fallback .

## [1.1.0] - 2026-04-27

### Ajout ? Phase 2 : 3 nouveaux widgets Elementor

- **Products Slider** (`nkcd_products_slider`) : carrousel produits horizontal avec Splide.js 4.1.4.
  Controles : source, nb produits, slides visibles (responsive), espacement, fl?ches, pagination dots, autoplay + pause survol.
  Accessible : navigation clavier, ARIA labels, focus-visible.

- **Products List** (`nkcd_products_list`) : affichage liste verticale image-gauche/contenu-droite.
  Controles : source, nb produits, tri, pagination, largeur image, hauteur ligne, alignement vertical, s?parateur, description courte, bouton CTA.
  Effets hover : none / shadow / lift / zoom image.

- **Categories Grid** (`nkcd_categories_grid`) : grille cat?gories WooCommerce cliquables.
  Controles : cat?gories racines / toutes / IDs, masquer vides, tri, colonnes responsive, ratio image, style overlay / texte-sous-image, nombre produits, format compteur {count}.
  Effets hover : none / scale / fade / lift.

### Technique

- Splide.js 4.1.4 via CDN jsDelivr (registr? `splide` ? enqueue conditionnel)
- 3 nouveaux CSS : `nkcd-slider.css`, `nkcd-list.css`, `nkcd-categories-grid.css`
- 1 nouveau JS : `nkcd-slider.js` (init Splide + re-init Elementor preview)
- Filtres : `nkcd_slider_query_args`, `nkcd_list_query_args`, `nkcd_categories_query_args`
- Assets charg?s uniquement si widget pr?sent (registr?s, pas enqueued globalement)

## [1.0.0] - 2026-04-20

- Widget Elementor Products Grid (33 controles)
- Shortcode [nkcd_products_grid]
- Design tokens CSS, hover animations, badges, responsive
- Licensing local HMAC-SHA256, white-label admin

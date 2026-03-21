# Changelog - Plume

## 1.2.1 - 2026-03-21

### Couleurs adaptatives
- Les variables derivees (bg-alt, text-light, border, footer-text) sont calculees automatiquement a partir de la couleur de fond
- Support natif du dark mode : les cards, bordures et textes secondaires s'adaptent au fond sombre
- Le header et le footer derivent leurs couleurs de texte automatiquement

### Corrections
- Correction de la version PLUME_VERSION (synchronisee avec style.css)

---

## 1.2.0 - 2026-03-18

### Slideshow
- 2 modes d'affichage : plein ecran classique ou miniatures laterales
- Source configurable : derniers articles, par categorie, ou selection manuelle
- Position de l'image ajustable par slide (haut / centre / bas)
- Autoplay avec barre de progression animee
- Pause au survol, reprise automatique
- Navigation swipe tactile (mobile)
- Navigation clavier (fleches gauche/droite)
- Boutons precedent/suivant + dots de navigation
- Meta box "Slideshow" dans l'editeur d'article

### TL;DR
- Champ resume rapide integre (meta box sur les articles)
- Affichage en encart avant le contenu de l'article
- Style accent avec bordure laterale

### Boite auteur
- Affichage avatar + nom + bio apres le contenu
- Activable/desactivable depuis le Customizer

### Temps de lecture
- Calcul automatique (200 mots/min)
- Affiche dans les meta du single post
- Activable/desactivable depuis le Customizer

### Bouton retour en haut
- Apparait au scroll (>300px)
- Animation smooth scroll
- Activable/desactivable depuis le Customizer

### Reseaux sociaux (footer)
- 6 reseaux : Facebook, Instagram, X (Twitter), LinkedIn, YouTube, TikTok
- URLs configurables depuis le Customizer
- Icones SVG avec hover anime

### Sidebar gauche
- 3e option de layout : sidebar a gauche
- Choix dans Customizer : droite / gauche / sans sidebar

---

## 1.1.0 - 2026-03-18

### Auto-detection des Custom Post Types
- Detection automatique des CPT publics enregistres sur le site
- Affichage intelligent des prix (detecte les meta `_*_prix`, `_*_price`, `_*_tarif`)
- Badges automatiques pour les meta booleennes (vegetarien, fait maison, signature...)
- Table de details sur les fiches single (meta non-booleennes : allergenes, race, etc.)
- Taxonomies custom : terme affiche en badge sur les cards
- Barre de filtres par taxonomie sur les archives CPT

### Menu intelligent
- Fallback menu auto-genere : Accueil + liens vers les archives de chaque CPT
- Plus besoin de configurer un menu manuellement pour que la nav fonctionne

### Homepage configurable
- Nouveau reglage Customizer : "Type de contenu en homepage"
- Permet d'afficher n'importe quel CPT en page d'accueil (ex: Plats, Produits...)
- Nombre d'elements configurable
- Template `front-page.php` prioritaire quel que soit le reglage de lecture WP

### Support WooCommerce
- `add_theme_support('woocommerce')` avec galerie produit (zoom, lightbox, slider)
- Prix WooCommerce affiches via `wc_get_product()->get_price_html()`
- Badges produit : Promo, Vedette, Rupture de stock
- Bouton "Ajouter au panier" directement sur les cards produit
- Template `woocommerce.php` : pages Shop, Panier, Checkout, Compte integrees au layout Plume
- Styles complets : grille produits, tables panier, formulaires checkout, onglets, avis, etoiles
- Menu fallback avec liens Boutique + Panier quand WooCommerce est actif
- Meta internes WC exclues de l'affichage public

---

## 1.0.0 - 2026-03-14

### Release initiale
- Theme universel et personnalisable
- Customizer complet : couleurs, typographie, mise en page, footer
- 7 couleurs editables via CSS variables
- 9 polices au choix (8 Google Fonts + systeme)
- Layout flexible : sidebar droite ou pleine largeur
- Blog : affichage grille ou liste
- Templates : index, single, page, archive, search, 404, pleine largeur
- 4 zones de widgets (sidebar + 3 colonnes footer)
- Navigation responsive avec menu hamburger mobile
- Dropdowns au survol
- Commentaires stylises avec imbrication
- Pagination centree
- Support custom logo, custom background
- HTML5, responsive, accessible (ARIA)
- Google Fonts optionnel (desactivable pour la performance)
- Compatible WordPress 6.0+ / PHP 7.4+
- Licence GPL v2+

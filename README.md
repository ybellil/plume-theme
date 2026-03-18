# Plume — Theme WordPress universel

**Version 1.2.0** | Par [Yvan Bellil](https://ybellil.fr) | Licence GPL v2+

Theme WordPress universel qui s'adapte automatiquement a votre contenu. Zero plugin requis. Un seul theme pour blog, restaurant, boutique ou portfolio.

---

## Installation

1. Telechargez `plume.zip`
2. Dans WordPress : **Apparence > Themes > Ajouter > Televerser un theme**
3. Activez Plume
4. Configurez via **Apparence > Personnaliser**

---

## Fonctionnalites

### Personnalisation complete (Customizer)

| Option | Valeurs |
|--------|---------|
| Couleurs | 7 couleurs editables (principale, secondaire, accent, fond, texte, header, footer) |
| Polices | 9 polices au choix (Inter, Poppins, Open Sans, Lato, Montserrat, Playfair Display, Merriweather, Roboto Mono, systeme) |
| Titres | Police separee pour les titres |
| Layout | Sidebar droite, sidebar gauche, ou pleine largeur |
| Largeur | Largeur max du conteneur (800-1600px) |
| Coins | Arrondi des coins (0-30px) |
| Blog | Affichage grille ou liste |
| Google Fonts | Activable/desactivable (perf) |

### Slideshow

- **2 modes** : plein ecran classique ou miniatures laterales
- **3 sources** : derniers articles, par categorie, ou selection manuelle
- Position de l'image ajustable par slide (haut / centre / bas)
- Autoplay avec barre de progression animee
- Pause au survol, reprise automatique
- Navigation swipe tactile sur mobile
- Navigation clavier (fleches gauche/droite)

**Configuration** : Personnaliser > Plume - Options du theme > Slideshow

**Selection manuelle** : dans l'editeur d'article, cochez "Afficher dans le slideshow" dans la meta box laterale.

### Detection intelligente des Custom Post Types

Plume detecte automatiquement les CPT publics enregistres sur votre site et :

- Affiche les **prix** (detecte les meta `_*_prix`, `_*_price`, `_*_tarif`)
- Affiche les **badges** pour les meta booleennes (vegetarien, fait maison, signature...)
- Affiche une **table de details** pour les meta textuelles (allergenes, race, etc.)
- Genere des **filtres par taxonomie** sur les archives CPT
- Genere un **menu automatique** avec les liens vers chaque CPT

**Homepage configurable** : Personnaliser > Page d'accueil - Contenu > choisir quel CPT afficher.

### WooCommerce

- Support natif (`add_theme_support('woocommerce')`)
- Galerie produit avec zoom, lightbox, slider
- Prix WooCommerce affiches automatiquement
- Badges : Promo, Vedette, Rupture de stock
- Bouton "Ajouter au panier" sur les cards
- Pages Shop, Panier, Checkout, Compte integrees au layout Plume
- Styles complets : grille produits, tables, formulaires, onglets, avis

### Articles

| Feature | Configurable |
|---------|-------------|
| TL;DR (resume rapide) | Meta box dans l'editeur |
| Temps de lecture | Oui (Customizer) |
| Boite auteur | Oui (Customizer) |
| Bouton retour en haut | Oui (Customizer) |

**TL;DR** : dans l'editeur d'article, remplissez le champ "TL;DR" pour afficher un encart resume avant le contenu.

### Reseaux sociaux (footer)

6 reseaux configurables : Facebook, Instagram, X (Twitter), LinkedIn, YouTube, TikTok.

**Configuration** : Personnaliser > Plume - Options du theme > Reseaux sociaux

### Widgets

- **Sidebar** : barre laterale principale
- **Footer 1, 2, 3** : 3 colonnes dans le footer

### Templates

| Template | Usage |
|----------|-------|
| `front-page.php` | Page d'accueil (slideshow + CPT ou articles) |
| `single.php` | Article / CPT single (TL;DR, badges, meta, auteur) |
| `archive.php` | Archives (filtres taxonomie auto) |
| `page.php` | Pages standard |
| `page-full-width.php` | Template pleine largeur |
| `search.php` | Resultats de recherche |
| `404.php` | Page non trouvee |
| `woocommerce.php` | Wrapper WooCommerce |

---

## Structure des fichiers

```
plume/
├── style.css                    # Styles + header du theme
├── functions.php                # Setup, helpers, CPT detection, WooCommerce
├── header.php                   # Header + nav (fallback menu auto)
├── footer.php                   # Footer widgets + reseaux sociaux + back to top
├── front-page.php               # Homepage (slideshow + contenu)
├── single.php                   # Single post/CPT (TL;DR, badges, auteur)
├── archive.php                  # Archives avec filtres taxonomie
├── page.php / page-full-width.php
├── index.php / search.php / 404.php / comments.php / sidebar.php
├── woocommerce.php              # Wrapper WooCommerce
├── inc/
│   └── customizer.php           # Toutes les options du Customizer
├── template-parts/
│   ├── content-card.php         # Card universelle (prix, badges, CPT)
│   ├── content-none.php         # Etat vide
│   └── slideshow.php            # Slideshow (2 modes)
├── assets/js/
│   └── navigation.js            # Menu mobile + back to top + slideshow
├── CHANGELOG.md
└── README.md
```

---

## Compatibilite

- WordPress 6.0+
- PHP 7.4+
- WooCommerce 8.0+ (optionnel)
- Tous navigateurs modernes
- Responsive mobile-first

---

## Licence

GPL v2+ — gratuit, modifiable, redistribuable.

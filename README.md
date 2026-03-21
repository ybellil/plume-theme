# Plume — Theme WordPress universel

Theme WordPress leger et personnalisable qui s'adapte automatiquement a votre contenu.
Blog, restaurant, boutique, portfolio — un seul theme pour tous vos projets.

## Fonctionnalites

- **7 couleurs** editables depuis le Customizer (CSS custom properties)
- **9 polices** au choix (8 Google Fonts + systeme)
- **Slideshow** integre (2 modes, autoplay, swipe tactile, clavier)
- **Detection auto des CPT** : prix, badges, taxonomies affiches automatiquement
- **WooCommerce** natif : prix, panier, badges promo, pages boutique
- **TL;DR** : champ resume rapide sur les articles
- **Boite auteur** + **temps de lecture**
- **6 reseaux sociaux** dans le footer
- **Layout flexible** : sidebar droite, gauche, ou sans
- **Blog** : grille ou liste
- **Zero dependance** : pas de jQuery, pas de framework CSS, pas de page builder
- **Google Fonts desactivable** pour la performance
- **Responsive** + **accessible** (ARIA)
- **Compatible** WordPress 6.0+ / PHP 7.4+

## Installation rapide

### Option 1 : Theme seul

1. Telechargez le ZIP
2. Dans WordPress : **Apparence > Themes > Ajouter > Telecharger**
3. Uploadez `plume.zip` et activez

### Option 2 : Installation complete avec demo

Prerequis : serveur avec Nginx + PHP-FPM + MySQL/MariaDB.

```bash
# Cloner le repo
git clone https://github.com/ybMusic/plume.git
cd plume

# Modifier la config dans install.sh (URL, DB, etc.)
nano install.sh

# Lancer l'installation
sudo bash install.sh
```

Le script installe WordPress en francais, active Plume, cree 6 articles de demo
avec categories, TL;DR, slideshow, et configure le Customizer.

## Personnalisation

Tout se configure depuis **Apparence > Personnaliser > Plume - Options du theme** :

| Section | Options |
|---------|---------|
| Couleurs | Principale, secondaire, accent, fond, texte, header, footer |
| Typographie | Police du corps, police des titres, Google Fonts on/off |
| Mise en page | Sidebar droite/gauche/sans, largeur max, arrondi des coins |
| Blog | Affichage grille ou liste |
| Slideshow | On/off, mode, source, autoplay, vitesse |
| Footer | Texte personnalise, reseaux sociaux |

## Structure

```
plume/
├── assets/js/navigation.js    # Menu mobile + slideshow + back-to-top
├── inc/customizer.php         # Reglages Customizer
├── template-parts/
│   ├── content-card.php       # Card article/CPT
│   ├── content-none.php       # Aucun resultat
│   └── slideshow.php          # Slideshow
├── front-page.php             # Homepage (slideshow + CPT/posts)
├── single.php                 # Article
├── archive.php                # Archives
├── page.php / page-full-width.php
├── header.php / footer.php / sidebar.php
├── search.php / 404.php / comments.php
├── woocommerce.php            # Support WooCommerce
├── functions.php
└── style.css
```

## Licence

GPL v2 ou ulterieure — [LICENSE](http://www.gnu.org/licenses/gpl-2.0.html)

## Auteur

**Yvan Bellil** — [ybellil.fr](https://ybellil.fr)

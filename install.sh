#!/bin/bash
# ===========================================
# Plume - Installation WordPress + Demo
# ===========================================
# Usage: sudo bash install.sh
#
# Prerequis:
#   - Nginx + PHP-FPM + MySQL/MariaDB installes
#   - WP-CLI installe (https://wp-cli.org)
#
# Ce script installe WordPress en francais,
# active le theme Plume, cree du contenu de demo
# et configure le Customizer.

set -e

# --- Config (a modifier selon votre serveur) ---
WP_DIR="/var/www/plume"
DB_NAME="wp_plume"
DB_USER="wp_plume"
DB_PASS="$(openssl rand -base64 16)"
SITE_URL="http://localhost:8080"
ADMIN_USER="admin"
ADMIN_PASS="$(openssl rand -base64 12)"
ADMIN_EMAIL="admin@example.com"
SCRIPT_DIR="$(cd "$(dirname "$0")" && pwd)"

echo "========================================"
echo "  Plume - Installation"
echo "========================================"

# --- 1. Base de donnees ---
echo "[1/7] Creation de la base de donnees..."
mysql -e "CREATE DATABASE IF NOT EXISTS ${DB_NAME} DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -e "CREATE USER IF NOT EXISTS '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASS}';"
mysql -e "GRANT ALL PRIVILEGES ON ${DB_NAME}.* TO '${DB_USER}'@'localhost';"
mysql -e "FLUSH PRIVILEGES;"

# --- 2. WordPress ---
echo "[2/7] Telechargement de WordPress (fr_FR)..."
mkdir -p "${WP_DIR}"

if ! command -v wp &>/dev/null; then
    echo "  -> Installation de WP-CLI..."
    curl -sO https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
    chmod +x wp-cli.phar
    mv wp-cli.phar /usr/local/bin/wp
fi

cd "${WP_DIR}"
wp core download --locale=fr_FR --allow-root

# --- 3. Config ---
echo "[3/7] Configuration WordPress..."
wp config create \
    --dbname="${DB_NAME}" \
    --dbuser="${DB_USER}" \
    --dbpass="${DB_PASS}" \
    --dbhost="localhost" \
    --dbcharset="utf8mb4" \
    --locale="fr_FR" \
    --allow-root

# --- 4. Installation ---
echo "[4/7] Installation WordPress..."
wp core install \
    --url="${SITE_URL}" \
    --title="Plume" \
    --admin_user="${ADMIN_USER}" \
    --admin_password="${ADMIN_PASS}" \
    --admin_email="${ADMIN_EMAIL}" \
    --allow-root

wp option update blogdescription "Theme WordPress universel" --allow-root
wp rewrite structure '/%postname%/' --allow-root

# --- 5. Theme ---
echo "[5/7] Installation du theme Plume..."
cp -r "${SCRIPT_DIR}/plume" "${WP_DIR}/wp-content/themes/"
wp theme activate plume --allow-root

# --- 6. Contenu de demo ---
echo "[6/7] Creation du contenu de demo..."

# Categories
wp term create category "Technologie" --allow-root 2>/dev/null || true
wp term create category "Design" --allow-root 2>/dev/null || true
wp term create category "Tutoriels" --allow-root 2>/dev/null || true
wp term create category "Actualites" --allow-root 2>/dev/null || true

# Article 1
wp post create --post_type=post \
    --post_title="L'intelligence artificielle au service du web design" \
    --post_status=publish \
    --post_content="<p>L'IA transforme radicalement la maniere dont nous concevons des sites web. Du generateur de palettes de couleurs aux outils de prototypage automatique, les designers disposent aujourd'hui d'assistants puissants qui accelerent leur workflow.</p><h2>Les outils IA incontournables</h2><p>Parmi les solutions les plus populaires, on retrouve les generateurs de maquettes, les optimiseurs d'images intelligents et les assistants de redaction. Ces outils ne remplacent pas le designer, mais lui permettent de se concentrer sur la creativite plutot que sur les taches repetitives.</p><h2>L'avenir du design assiste</h2><p>Dans les annees a venir, l'IA sera capable de generer des prototypes complets a partir d'un simple brief. Les themes WordPress comme Plume integrent deja des mecanismes d'adaptation intelligente au contenu.</p>" \
    --post_excerpt="Comment l'IA revolutionne le design web et les outils que tout designer devrait connaitre." \
    --post_category="Technologie" \
    --allow-root
ID=$(wp post list --post_type=post --name="lintelligence-artificielle-au-service-du-web-design" --field=ID --allow-root)
wp post meta update $ID _plume_tldr "L'IA accelere le web design en automatisant les taches repetitives. Les outils comme les generateurs de maquettes et les optimiseurs d'images permettent aux designers de se concentrer sur la creativite." --allow-root
wp post meta update $ID _plume_featured_slide "1" --allow-root

# Article 2
wp post create --post_type=post \
    --post_title="Tendances typographiques 2026 : retour aux serifs" \
    --post_status=publish \
    --post_content="<p>Apres des annees dominees par les sans-serif minimalistes, 2026 marque un retour en force des polices a empattements. Playfair Display, Merriweather, et d'autres serifs elegantes envahissent les sites web modernes.</p><h2>Pourquoi les serifs reviennent</h2><p>La lisibilite sur ecran s'est considerablement amelioree. Les ecrans haute resolution rendent desormais les serifs aussi nettes que les sans-serif. De plus, les marques cherchent a se differencier dans un ocean de sites en Helvetica.</p><blockquote>La typographie est la voix silencieuse du design. Choisir une police, c'est choisir une personnalite.</blockquote><p>Plume propose 9 polices configurables, des sans-serif modernes comme Inter aux serifs classiques comme Playfair Display, pour s'adapter a tous les styles.</p>" \
    --post_excerpt="Les polices serif font leur grand retour en 2026. Decouvrez pourquoi et comment les integrer a vos projets." \
    --post_category="Design" \
    --allow-root
ID=$(wp post list --post_type=post --name="tendances-typographiques-2026-retour-aux-serifs" --field=ID --allow-root)
wp post meta update $ID _plume_tldr "Les polices serif reviennent en force en 2026 grace aux ecrans haute resolution. Elles apportent elegance et personnalite face a l'uniformite des sans-serif." --allow-root
wp post meta update $ID _plume_featured_slide "1" --allow-root

# Article 3
wp post create --post_type=post \
    --post_title="Creer un site restaurant avec WordPress en 30 minutes" \
    --post_status=publish \
    --post_content="<p>Grace au theme Plume et sa detection automatique des Custom Post Types, creer un site de restaurant n'a jamais ete aussi simple. Pas besoin de page builder, pas besoin de plugin premium.</p><h2>Etape 1 : Installer le theme</h2><p>Uploadez Plume depuis Apparence > Themes et activez-le. Le theme detecte automatiquement vos types de contenu.</p><h2>Etape 2 : Creer vos plats</h2><p>Ajoutez un Custom Post Type 'Plat' avec des champs prix et categories. Plume les affichera automatiquement avec les badges et les filtres.</p><h2>Etape 3 : Configurer</h2><p>Dans le Customizer, choisissez votre palette de couleurs, vos polices, et selectionnez le CPT a afficher en homepage. C'est tout !</p>" \
    --post_excerpt="Un guide pas a pas pour creer un site restaurant complet avec WordPress et le theme Plume." \
    --post_category="Tutoriels" \
    --allow-root
ID=$(wp post list --post_type=post --name="creer-un-site-restaurant-avec-wordpress-en-30-minutes" --field=ID --allow-root)
wp post meta update $ID _plume_tldr "Avec Plume, creez un site restaurant en 3 etapes : installer le theme, creer vos plats (CPT), configurer les couleurs. Zero plugin requis." --allow-root
wp post meta update $ID _plume_featured_slide "1" --allow-root

# Article 4
wp post create --post_type=post \
    --post_title="Plume 1.2 : slideshow, TL;DR et support WooCommerce" \
    --post_status=publish \
    --post_content="<p>La version 1.2 de Plume est disponible ! Cette mise a jour majeure apporte un slideshow integre, un champ TL;DR pour les articles, la boite auteur, le temps de lecture, et le support complet de WooCommerce.</p><h2>Slideshow integre</h2><p>Deux modes d'affichage : plein ecran classique ou miniatures laterales. Autoplay avec barre de progression, pause au survol, et support swipe sur mobile.</p><h2>WooCommerce natif</h2><p>Plume s'integre nativement avec WooCommerce : prix, bouton panier, badges promo, et toutes les pages (boutique, panier, checkout) s'adaptent au design du theme.</p><h2>Et plus encore</h2><p>Reseaux sociaux dans le footer (6 plateformes), sidebar gauche, bouton retour en haut de page... Plume continue de grandir tout en restant leger et performant.</p>" \
    --post_excerpt="Slideshow, TL;DR, WooCommerce, reseaux sociaux : tour d'horizon des nouveautes de Plume 1.2." \
    --post_category="Actualites" \
    --allow-root
ID=$(wp post list --post_type=post --name="plume-1-2-slideshow-tldr-et-support-woocommerce" --field=ID --allow-root)
wp post meta update $ID _plume_tldr "Plume 1.2 ajoute un slideshow 2 modes, le champ TL;DR, la boite auteur, le temps de lecture, 6 reseaux sociaux et le support WooCommerce complet." --allow-root
wp post meta update $ID _plume_featured_slide "1" --allow-root

# Article 5
wp post create --post_type=post \
    --post_title="Performance web : pourquoi votre theme WordPress compte" \
    --post_status=publish \
    --post_content="<p>Le theme que vous choisissez a un impact direct sur la vitesse de votre site. Un theme mal optimise peut ajouter des secondes de chargement, augmenter le taux de rebond et penaliser votre SEO.</p><h2>Zero dependance, zero surcharge</h2><p>Plume est construit sans framework CSS, sans jQuery, sans page builder. Le resultat : un theme qui pese quelques dizaines de Ko, contre plusieurs Mo pour les themes premium classiques.</p><h2>Google Fonts a la carte</h2><p>Les polices web sont souvent le premier poste de lenteur. Plume permet de desactiver completement Google Fonts pour utiliser uniquement la police systeme, sans aucun impact visuel.</p>" \
    --post_excerpt="Pourquoi le choix de votre theme WordPress impacte directement la performance et le SEO de votre site." \
    --post_category="Technologie" \
    --allow-root
ID=$(wp post list --post_type=post --name="performance-web-pourquoi-votre-theme-wordpress-compte" --field=ID --allow-root)
wp post meta update $ID _plume_tldr "Un theme leger = un site rapide. Plume est construit sans framework, sans jQuery, avec Google Fonts desactivable. Quelques Ko contre plusieurs Mo pour les themes classiques." --allow-root
wp post meta update $ID _plume_featured_slide "1" --allow-root

# Article 6
wp post create --post_type=post \
    --post_title="Choisir les bonnes couleurs pour votre site web" \
    --post_status=publish \
    --post_content="<p>La palette de couleurs de votre site communique des emotions avant meme que le visiteur ne lise un mot. Bleu pour la confiance, vert pour la nature, rouge pour l'urgence... chaque teinte a un impact psychologique.</p><h2>La regle du 60-30-10</h2><p>Utilisez votre couleur principale a 60%, votre secondaire a 30%, et votre accent a 10%. Cette repartition garantit un design equilibre et professionnel.</p><h2>7 couleurs configurables</h2><p>Plume offre 7 variables de couleur : principale, secondaire, accent, fond, texte, header et footer. Assez pour personnaliser entierement votre identite visuelle sans toucher au CSS.</p>" \
    --post_excerpt="Guide pratique pour choisir une palette de couleurs efficace. La regle du 60-30-10 et comment l'appliquer avec Plume." \
    --post_category="Design" \
    --allow-root
ID=$(wp post list --post_type=post --name="choisir-les-bonnes-couleurs-pour-votre-site-web" --field=ID --allow-root)
wp post meta update $ID _plume_tldr "Appliquez la regle 60-30-10 : 60% couleur principale, 30% secondaire, 10% accent. Plume offre 7 couleurs configurables depuis le Customizer." --allow-root

# Supprimer contenu par defaut
wp post delete 1 --force --allow-root 2>/dev/null || true
wp post delete 2 --force --allow-root 2>/dev/null || true
wp post delete 3 --force --allow-root 2>/dev/null || true

# --- 7. Configuration du theme ---
echo "[7/7] Configuration du theme Plume..."

# Page d'accueil
wp post create --post_type=page --post_title="Accueil" --post_status=publish --allow-root
FRONT_ID=$(wp post list --post_type=page --name="accueil" --field=ID --allow-root)
wp option update show_on_front "page" --allow-root
wp option update page_on_front "${FRONT_ID}" --allow-root

# Couleurs
wp theme mod set plume_color_primary "#2563eb" --allow-root
wp theme mod set plume_color_secondary "#1e293b" --allow-root
wp theme mod set plume_color_accent "#f59e0b" --allow-root
wp theme mod set plume_color_bg "#ffffff" --allow-root
wp theme mod set plume_color_text "#334155" --allow-root
wp theme mod set plume_header_bg "#ffffff" --allow-root
wp theme mod set plume_footer_bg "#1e293b" --allow-root

# Typo
wp theme mod set plume_font_family '"Inter", sans-serif' --allow-root
wp theme mod set plume_font_heading '"Playfair Display", serif' --allow-root
wp theme mod set plume_load_google_fonts 1 --allow-root

# Layout
wp theme mod set plume_layout "no-sidebar" --allow-root
wp theme mod set plume_max_width "1200" --allow-root
wp theme mod set plume_border_radius "8" --allow-root
wp theme mod set plume_blog_layout "grid" --allow-root

# Slideshow
wp theme mod set plume_slideshow_enabled 1 --allow-root
wp theme mod set plume_slideshow_mode "fullscreen" --allow-root
wp theme mod set plume_slideshow_source "featured" --allow-root
wp theme mod set plume_slideshow_count 5 --allow-root
wp theme mod set plume_slideshow_autoplay 1 --allow-root
wp theme mod set plume_slideshow_speed 5000 --allow-root

# Blog
wp theme mod set plume_show_reading_time 1 --allow-root
wp theme mod set plume_show_author_box 1 --allow-root
wp theme mod set plume_back_to_top 1 --allow-root

# Footer
wp theme mod set plume_footer_text 'Propulse par <a href="https://github.com/ybMusic/plume">Plume</a> — Theme WordPress universel.' --allow-root

# Permissions
chown -R www-data:www-data "${WP_DIR}"
chmod -R 755 "${WP_DIR}"

echo ""
echo "========================================"
echo "  Installation terminee !"
echo "========================================"
echo ""
echo "  URL:            ${SITE_URL}"
echo "  Admin:          ${SITE_URL}/wp-admin"
echo "  Login:          ${ADMIN_USER}"
echo "  Mot de passe:   ${ADMIN_PASS}"
echo ""
echo "  DB Name:        ${DB_NAME}"
echo "  DB User:        ${DB_USER}"
echo "  DB Pass:        ${DB_PASS}"
echo ""
echo "  Configurez votre serveur web pour pointer"
echo "  vers ${WP_DIR} et c'est pret !"
echo "========================================"

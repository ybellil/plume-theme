<?php
/**
 * Plume Customizer
 */

function plume_customize_register( $wp_customize ) {

    // ==========================================
    // PANEL: Plume Options
    // ==========================================
    $wp_customize->add_panel( 'plume_panel', array(
        'title'    => __( 'Plume - Options du thème', 'plume' ),
        'priority' => 30,
    ) );

    // ==========================================
    // SECTION: Couleurs
    // ==========================================
    $wp_customize->add_section( 'plume_colors', array(
        'title' => __( 'Couleurs', 'plume' ),
        'panel' => 'plume_panel',
    ) );

    $colors = array(
        'plume_color_primary'   => array( 'Couleur principale', '#2563eb' ),
        'plume_color_secondary' => array( 'Couleur secondaire', '#1e293b' ),
        'plume_color_accent'    => array( 'Couleur d\'accent', '#f59e0b' ),
        'plume_color_bg'        => array( 'Arrière-plan', '#ffffff' ),
        'plume_color_text'      => array( 'Texte', '#334155' ),
        'plume_header_bg'       => array( 'Header - Fond', '#ffffff' ),
        'plume_footer_bg'       => array( 'Footer - Fond', '#1e293b' ),
    );

    foreach ( $colors as $id => $args ) {
        $wp_customize->add_setting( $id, array(
            'default'           => $args[1],
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'postMessage',
        ) );

        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, array(
            'label'   => __( $args[0], 'plume' ),
            'section' => 'plume_colors',
        ) ) );
    }

    // ==========================================
    // SECTION: Typographie
    // ==========================================
    $wp_customize->add_section( 'plume_typography', array(
        'title' => __( 'Typographie', 'plume' ),
        'panel' => 'plume_panel',
    ) );

    $fonts = array(
        '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif' => 'Système (défaut)',
        '"Inter", sans-serif'         => 'Inter',
        '"Poppins", sans-serif'       => 'Poppins',
        '"Open Sans", sans-serif'     => 'Open Sans',
        '"Lato", sans-serif'          => 'Lato',
        '"Montserrat", sans-serif'    => 'Montserrat',
        '"Playfair Display", serif'   => 'Playfair Display',
        '"Merriweather", serif'       => 'Merriweather',
        '"Roboto Mono", monospace'    => 'Roboto Mono',
    );

    $wp_customize->add_setting( 'plume_font_family', array(
        'default'           => '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'plume_font_family', array(
        'label'   => __( 'Police du corps', 'plume' ),
        'section' => 'plume_typography',
        'type'    => 'select',
        'choices' => $fonts,
    ) );

    $wp_customize->add_setting( 'plume_font_heading', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'plume_font_heading', array(
        'label'       => __( 'Police des titres', 'plume' ),
        'description' => __( 'Laisser vide pour utiliser la même que le corps', 'plume' ),
        'section'     => 'plume_typography',
        'type'        => 'select',
        'choices'     => array_merge( array( '' => __( '— Même que le corps —', 'plume' ) ), $fonts ),
    ) );

    // ==========================================
    // SECTION: Mise en page
    // ==========================================
    $wp_customize->add_section( 'plume_layout', array(
        'title' => __( 'Mise en page', 'plume' ),
        'panel' => 'plume_panel',
    ) );

    $wp_customize->add_setting( 'plume_layout', array(
        'default'           => 'sidebar-right',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'plume_layout', array(
        'label'   => __( 'Disposition', 'plume' ),
        'section' => 'plume_layout',
        'type'    => 'select',
        'choices' => array(
            'sidebar-right' => __( 'Sidebar à droite', 'plume' ),
            'sidebar-left'  => __( 'Sidebar à gauche', 'plume' ),
            'no-sidebar'    => __( 'Sans sidebar', 'plume' ),
        ),
    ) );

    $wp_customize->add_setting( 'plume_max_width', array(
        'default'           => '1200',
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'plume_max_width', array(
        'label'       => __( 'Largeur max du contenu (px)', 'plume' ),
        'section'     => 'plume_layout',
        'type'        => 'number',
        'input_attrs' => array( 'min' => 800, 'max' => 1600, 'step' => 50 ),
    ) );

    $wp_customize->add_setting( 'plume_border_radius', array(
        'default'           => '8',
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'plume_border_radius', array(
        'label'       => __( 'Arrondi des coins (px)', 'plume' ),
        'section'     => 'plume_layout',
        'type'        => 'number',
        'input_attrs' => array( 'min' => 0, 'max' => 30, 'step' => 2 ),
    ) );

    // ==========================================
    // SECTION: Blog
    // ==========================================
    $wp_customize->add_section( 'plume_blog', array(
        'title' => __( 'Blog', 'plume' ),
        'panel' => 'plume_panel',
    ) );

    $wp_customize->add_setting( 'plume_blog_layout', array(
        'default'           => 'grid',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'plume_blog_layout', array(
        'label'   => __( 'Affichage des articles', 'plume' ),
        'section' => 'plume_blog',
        'type'    => 'select',
        'choices' => array(
            'grid' => __( 'Grille', 'plume' ),
            'list' => __( 'Liste', 'plume' ),
        ),
    ) );

    // Reading time
    $wp_customize->add_setting( 'plume_show_reading_time', array(
        'default'           => true,
        'sanitize_callback' => 'plume_sanitize_checkbox',
    ) );
    $wp_customize->add_control( 'plume_show_reading_time', array(
        'label'   => __( 'Afficher le temps de lecture', 'plume' ),
        'section' => 'plume_blog',
        'type'    => 'checkbox',
    ) );

    // Author box
    $wp_customize->add_setting( 'plume_show_author_box', array(
        'default'           => true,
        'sanitize_callback' => 'plume_sanitize_checkbox',
    ) );
    $wp_customize->add_control( 'plume_show_author_box', array(
        'label'   => __( 'Afficher la boîte auteur', 'plume' ),
        'section' => 'plume_blog',
        'type'    => 'checkbox',
    ) );

    // Back to top
    $wp_customize->add_setting( 'plume_back_to_top', array(
        'default'           => true,
        'sanitize_callback' => 'plume_sanitize_checkbox',
    ) );
    $wp_customize->add_control( 'plume_back_to_top', array(
        'label'   => __( 'Bouton retour en haut', 'plume' ),
        'section' => 'plume_blog',
        'type'    => 'checkbox',
    ) );

    // ==========================================
    // SECTION: Slideshow
    // ==========================================
    $wp_customize->add_section( 'plume_slideshow', array(
        'title' => __( 'Slideshow', 'plume' ),
        'panel' => 'plume_panel',
    ) );

    $wp_customize->add_setting( 'plume_slideshow_enabled', array(
        'default'           => false,
        'sanitize_callback' => 'plume_sanitize_checkbox',
    ) );
    $wp_customize->add_control( 'plume_slideshow_enabled', array(
        'label'   => __( 'Activer le slideshow en homepage', 'plume' ),
        'section' => 'plume_slideshow',
        'type'    => 'checkbox',
    ) );

    $wp_customize->add_setting( 'plume_slideshow_mode', array(
        'default'           => 'fullscreen',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'plume_slideshow_mode', array(
        'label'   => __( 'Mode d\'affichage', 'plume' ),
        'section' => 'plume_slideshow',
        'type'    => 'select',
        'choices' => array(
            'fullscreen' => __( 'Plein écran', 'plume' ),
            'thumbnails' => __( 'Miniatures latérales', 'plume' ),
        ),
    ) );

    $wp_customize->add_setting( 'plume_slideshow_source', array(
        'default'           => 'latest',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'plume_slideshow_source', array(
        'label'   => __( 'Source des slides', 'plume' ),
        'section' => 'plume_slideshow',
        'type'    => 'select',
        'choices' => array(
            'latest'   => __( 'Derniers articles avec image', 'plume' ),
            'category' => __( 'Par catégorie', 'plume' ),
            'featured' => __( 'Sélection manuelle (cocher dans l\'article)', 'plume' ),
        ),
    ) );

    $wp_customize->add_setting( 'plume_slideshow_category', array(
        'default'           => '',
        'sanitize_callback' => 'absint',
    ) );
    $wp_customize->add_control( 'plume_slideshow_category', array(
        'label'   => __( 'Catégorie (si source = catégorie)', 'plume' ),
        'section' => 'plume_slideshow',
        'type'    => 'dropdown-pages',
        'allow_addition' => false,
    ) );

    $wp_customize->add_setting( 'plume_slideshow_count', array(
        'default'           => 5,
        'sanitize_callback' => 'absint',
    ) );
    $wp_customize->add_control( 'plume_slideshow_count', array(
        'label'       => __( 'Nombre de slides', 'plume' ),
        'section'     => 'plume_slideshow',
        'type'        => 'number',
        'input_attrs' => array( 'min' => 2, 'max' => 10 ),
    ) );

    $wp_customize->add_setting( 'plume_slideshow_autoplay', array(
        'default'           => true,
        'sanitize_callback' => 'plume_sanitize_checkbox',
    ) );
    $wp_customize->add_control( 'plume_slideshow_autoplay', array(
        'label'   => __( 'Lecture automatique', 'plume' ),
        'section' => 'plume_slideshow',
        'type'    => 'checkbox',
    ) );

    $wp_customize->add_setting( 'plume_slideshow_speed', array(
        'default'           => 5000,
        'sanitize_callback' => 'absint',
    ) );
    $wp_customize->add_control( 'plume_slideshow_speed', array(
        'label'       => __( 'Durée par slide (ms)', 'plume' ),
        'section'     => 'plume_slideshow',
        'type'        => 'number',
        'input_attrs' => array( 'min' => 2000, 'max' => 15000, 'step' => 1000 ),
    ) );

    // ==========================================
    // SECTION: Réseaux sociaux
    // ==========================================
    $wp_customize->add_section( 'plume_social', array(
        'title' => __( 'Réseaux sociaux', 'plume' ),
        'panel' => 'plume_panel',
    ) );

    $socials = array(
        'plume_social_facebook'  => 'Facebook',
        'plume_social_instagram' => 'Instagram',
        'plume_social_x'         => 'X (Twitter)',
        'plume_social_linkedin'  => 'LinkedIn',
        'plume_social_youtube'   => 'YouTube',
        'plume_social_tiktok'    => 'TikTok',
    );

    foreach ( $socials as $id => $label ) {
        $wp_customize->add_setting( $id, array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ) );
        $wp_customize->add_control( $id, array(
            'label'   => $label . ' URL',
            'section' => 'plume_social',
            'type'    => 'url',
        ) );
    }

    // ==========================================
    // SECTION: Footer
    // ==========================================
    $wp_customize->add_section( 'plume_footer_section', array(
        'title' => __( 'Footer', 'plume' ),
        'panel' => 'plume_panel',
    ) );

    $wp_customize->add_setting( 'plume_footer_text', array(
        'default'           => __( 'Tous droits réservés.', 'plume' ),
        'sanitize_callback' => 'wp_kses_post',
    ) );

    $wp_customize->add_control( 'plume_footer_text', array(
        'label'   => __( 'Texte du footer', 'plume' ),
        'section' => 'plume_footer_section',
        'type'    => 'textarea',
    ) );

    // ==========================================
    // SECTION: Google Fonts
    // ==========================================
    $wp_customize->add_section( 'plume_google_fonts', array(
        'title'       => __( 'Google Fonts', 'plume' ),
        'panel'       => 'plume_panel',
        'description' => __( 'Activez le chargement des Google Fonts. Si désactivé, seule la police système sera utilisée.', 'plume' ),
    ) );

    $wp_customize->add_setting( 'plume_load_google_fonts', array(
        'default'           => true,
        'sanitize_callback' => 'plume_sanitize_checkbox',
    ) );

    $wp_customize->add_control( 'plume_load_google_fonts', array(
        'label'   => __( 'Charger Google Fonts', 'plume' ),
        'section' => 'plume_google_fonts',
        'type'    => 'checkbox',
    ) );

    // ==========================================
    // SECTION: Homepage - Contenu
    // ==========================================
    $wp_customize->add_section( 'plume_homepage', array(
        'title'       => __( 'Page d\'accueil - Contenu', 'plume' ),
        'panel'       => 'plume_panel',
        'description' => __( 'Choisissez quel type de contenu afficher sur la page d\'accueil.', 'plume' ),
    ) );

    // Build CPT choices dynamically
    $cpt_choices = array(
        ''     => __( '— Articles (défaut) —', 'plume' ),
        'post' => __( 'Articles', 'plume' ),
    );
    $cpts = get_post_types( array( 'public' => true, '_builtin' => false ), 'objects' );
    foreach ( $cpts as $cpt ) {
        $cpt_choices[ $cpt->name ] = $cpt->labels->name;
    }

    $wp_customize->add_setting( 'plume_homepage_cpt', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'plume_homepage_cpt', array(
        'label'   => __( 'Type de contenu en homepage', 'plume' ),
        'section' => 'plume_homepage',
        'type'    => 'select',
        'choices' => $cpt_choices,
    ) );

    $wp_customize->add_setting( 'plume_homepage_count', array(
        'default'           => 9,
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'plume_homepage_count', array(
        'label'       => __( 'Nombre d\'éléments', 'plume' ),
        'section'     => 'plume_homepage',
        'type'        => 'number',
        'input_attrs' => array( 'min' => 3, 'max' => 30, 'step' => 3 ),
    ) );
}
add_action( 'customize_register', 'plume_customize_register' );

/**
 * Sanitize checkbox
 */
function plume_sanitize_checkbox( $input ) {
    return ( $input === true || $input === '1' ) ? true : false;
}

/**
 * Load Google Fonts if needed
 */
function plume_google_fonts() {
    if ( ! get_theme_mod( 'plume_load_google_fonts', true ) ) {
        return;
    }

    $fonts = array();
    $body_font    = get_theme_mod( 'plume_font_family', '' );
    $heading_font = get_theme_mod( 'plume_font_heading', '' );

    $google_fonts_map = array(
        '"Inter", sans-serif'         => 'Inter:wght@400;500;600;700',
        '"Poppins", sans-serif'       => 'Poppins:wght@400;500;600;700',
        '"Open Sans", sans-serif'     => 'Open+Sans:wght@400;500;600;700',
        '"Lato", sans-serif'          => 'Lato:wght@400;700',
        '"Montserrat", sans-serif'    => 'Montserrat:wght@400;500;600;700',
        '"Playfair Display", serif'   => 'Playfair+Display:wght@400;700',
        '"Merriweather", serif'       => 'Merriweather:wght@400;700',
        '"Roboto Mono", monospace'    => 'Roboto+Mono:wght@400;500',
    );

    if ( isset( $google_fonts_map[ $body_font ] ) ) {
        $fonts[] = $google_fonts_map[ $body_font ];
    }
    if ( ! empty( $heading_font ) && $heading_font !== $body_font && isset( $google_fonts_map[ $heading_font ] ) ) {
        $fonts[] = $google_fonts_map[ $heading_font ];
    }

    if ( ! empty( $fonts ) ) {
        $url = 'https://fonts.googleapis.com/css2?' . implode( '&', array_map( function( $f ) {
            return 'family=' . $f;
        }, $fonts ) ) . '&display=swap';
        wp_enqueue_style( 'plume-google-fonts', $url, array(), null );
    }
}
add_action( 'wp_enqueue_scripts', 'plume_google_fonts' );

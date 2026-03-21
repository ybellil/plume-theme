<?php
/**
 * Plume Theme - functions.php
 */

if ( ! defined( 'PLUME_VERSION' ) ) {
    define( 'PLUME_VERSION', '1.2.1' );
}

/**
 * Theme Setup
 */
function plume_setup() {
    load_theme_textdomain( 'plume', get_template_directory() . '/languages' );

    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    add_theme_support( 'custom-background', array(
        'default-color' => 'ffffff',
    ) );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'responsive-embeds' );

    add_image_size( 'plume-card', 640, 400, true );

    register_nav_menus( array(
        'primary' => __( 'Menu Principal', 'plume' ),
        'footer'  => __( 'Menu Footer', 'plume' ),
    ) );
}
add_action( 'after_setup_theme', 'plume_setup' );

/**
 * Content width
 */
function plume_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'plume_content_width', 1200 );
}
add_action( 'after_setup_theme', 'plume_content_width', 0 );

/**
 * Enqueue styles & scripts
 */
function plume_scripts() {
    wp_enqueue_style( 'plume-style', get_stylesheet_uri(), array(), PLUME_VERSION );
    wp_enqueue_script( 'plume-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), PLUME_VERSION, true );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'plume_scripts' );

/**
 * Customizer inline CSS
 */
function plume_customizer_css() {
    $primary    = get_theme_mod( 'plume_color_primary', '#2563eb' );
    $secondary  = get_theme_mod( 'plume_color_secondary', '#1e293b' );
    $accent     = get_theme_mod( 'plume_color_accent', '#f59e0b' );
    $bg         = get_theme_mod( 'plume_color_bg', '#ffffff' );
    $text       = get_theme_mod( 'plume_color_text', '#334155' );
    $header_bg  = get_theme_mod( 'plume_header_bg', '#ffffff' );
    $footer_bg  = get_theme_mod( 'plume_footer_bg', '#1e293b' );
    $font       = get_theme_mod( 'plume_font_family', '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif' );
    $font_heading = get_theme_mod( 'plume_font_heading', '' );
    $radius     = get_theme_mod( 'plume_border_radius', '8' );
    $max_width  = get_theme_mod( 'plume_max_width', '1200' );

    if ( empty( $font_heading ) ) {
        $font_heading = $font;
    }

    // Derive bg-alt, text-light, border from bg luminance
    $bg_hex = ltrim( $bg, '#' );
    $bg_r = hexdec( substr( $bg_hex, 0, 2 ) );
    $bg_g = hexdec( substr( $bg_hex, 2, 2 ) );
    $bg_b = hexdec( substr( $bg_hex, 4, 2 ) );
    $luminance = ( $bg_r * 0.299 + $bg_g * 0.587 + $bg_b * 0.114 ) / 255;
    $is_light = $luminance > 0.5;

    if ( $is_light ) {
        $bg_alt     = sprintf( '#%02x%02x%02x', max(0,$bg_r-7), max(0,$bg_g-5), max(0,$bg_b-3) );
        $text_light = sprintf( '#%02x%02x%02x', intval($bg_r*0.4), intval($bg_g*0.53), intval($bg_b*0.55) );
        $border     = sprintf( '#%02x%02x%02x', max(0,$bg_r-29), max(0,$bg_g-23), max(0,$bg_b-31) );
    } else {
        $bg_alt     = sprintf( '#%02x%02x%02x', min(255,$bg_r+20), min(255,$bg_g+22), min(255,$bg_b+25) );
        $text_light = sprintf( '#%02x%02x%02x', min(255,$bg_r+100), min(255,$bg_g+105), min(255,$bg_b+110) );
        $border     = sprintf( '#%02x%02x%02x', min(255,$bg_r+40), min(255,$bg_g+45), min(255,$bg_b+50) );
    }

    // Footer text derived from footer bg
    $fb_hex = ltrim( $footer_bg, '#' );
    $fb_r = hexdec( substr( $fb_hex, 0, 2 ) );
    $fb_g = hexdec( substr( $fb_hex, 2, 2 ) );
    $fb_b = hexdec( substr( $fb_hex, 4, 2 ) );
    $fb_lum = ( $fb_r * 0.299 + $fb_g * 0.587 + $fb_b * 0.114 ) / 255;
    $footer_text = $fb_lum > 0.5
        ? sprintf( '#%02x%02x%02x', intval($fb_r*0.5), intval($fb_g*0.55), intval($fb_b*0.6) )
        : sprintf( '#%02x%02x%02x', min(255,$fb_r+150), min(255,$fb_g+155), min(255,$fb_b+160) );

    $css = ":root {
        --plume-primary: {$primary};
        --plume-secondary: {$secondary};
        --plume-accent: {$accent};
        --plume-bg: {$bg};
        --plume-bg-alt: {$bg_alt};
        --plume-text: {$text};
        --plume-text-light: {$text_light};
        --plume-border: {$border};
        --plume-header-bg: {$header_bg};
        --plume-footer-bg: {$footer_bg};
        --plume-footer-text: {$footer_text};
        --plume-font: {$font};
        --plume-font-heading: {$font_heading};
        --plume-radius: {$radius}px;
        --plume-max-width: {$max_width}px;
    }";

    wp_add_inline_style( 'plume-style', $css );
}
add_action( 'wp_enqueue_scripts', 'plume_customizer_css', 20 );

/**
 * Register widget areas
 */
function plume_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Sidebar', 'plume' ),
        'id'            => 'sidebar-1',
        'description'   => __( 'Barre latérale principale', 'plume' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Footer 1', 'plume' ),
        'id'            => 'footer-1',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Footer 2', 'plume' ),
        'id'            => 'footer-2',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Footer 3', 'plume' ),
        'id'            => 'footer-3',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'plume_widgets_init' );

/**
 * Customizer
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Excerpt length
 */
function plume_excerpt_length( $length ) {
    return 25;
}
add_filter( 'excerpt_length', 'plume_excerpt_length' );

function plume_excerpt_more( $more ) {
    return '&hellip;';
}
add_filter( 'excerpt_more', 'plume_excerpt_more' );

/**
 * Helper: has sidebar?
 */
function plume_has_sidebar() {
    if ( is_page_template( 'page-full-width.php' ) ) {
        return false;
    }
    $layout = get_theme_mod( 'plume_layout', 'sidebar-right' );
    return $layout !== 'no-sidebar' && is_active_sidebar( 'sidebar-1' );
}

/**
 * Get slideshow posts
 */
function plume_get_slideshow_posts() {
    $source = get_theme_mod( 'plume_slideshow_source', 'featured' );
    $count  = get_theme_mod( 'plume_slideshow_count', 5 );

    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => $count,
    );

    if ( $source === 'featured' ) {
        $args['meta_key']   = '_plume_featured_slide';
        $args['meta_value'] = '1';
    }

    return new WP_Query( $args );
}

/**
 * Get custom taxonomies for a post type
 */
function plume_get_custom_taxonomies( $post_type ) {
    return get_object_taxonomies( $post_type, 'objects' );
}

/**
 * Content area CSS class
 */
function plume_content_area_class() {
    return plume_has_sidebar() ? 'has-sidebar' : 'no-sidebar';
}

/**
 * Get first term of a taxonomy for a post
 */
function plume_get_first_term( $post_id, $taxonomy = 'category' ) {
    $terms = get_the_terms( $post_id, $taxonomy );
    if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
        return $terms[0];
    }
    return false;
}

/**
 * Reading time estimate
 */
function plume_reading_time( $post_id = null ) {
    if ( ! $post_id ) $post_id = get_the_ID();
    $content = get_post_field( 'post_content', $post_id );
    $word_count = str_word_count( strip_tags( $content ) );
    $minutes = max( 1, ceil( $word_count / 250 ) );
    return sprintf( _n( '%d min de lecture', '%d min de lecture', $minutes, 'plume' ), $minutes );
}

/**
 * Get price meta for CPT
 */
function plume_get_price( $post_id = null ) {
    if ( ! $post_id ) $post_id = get_the_ID();
    return get_post_meta( $post_id, '_plume_price', true );
}

/**
 * Get detail fields for CPT
 */
function plume_get_details( $post_id = null ) {
    if ( ! $post_id ) $post_id = get_the_ID();
    return get_post_meta( $post_id, '_plume_details', true );
}

/**
 * Get badges for a post
 */
function plume_get_badges( $post_id = null ) {
    if ( ! $post_id ) $post_id = get_the_ID();
    $badges = get_post_meta( $post_id, '_plume_badges', true );
    return ! empty( $badges ) ? (array) $badges : array();
}

/**
 * Check if WooCommerce is active
 */
function plume_is_woocommerce_active() {
    return class_exists( 'WooCommerce' );
}

/**
 * Get WooCommerce badges (sale, new, etc.)
 */
function plume_get_wc_badges( $product = null ) {
    if ( ! plume_is_woocommerce_active() ) return array();
    if ( ! $product ) {
        global $product;
    }
    if ( ! $product ) return array();

    $badges = array();
    if ( $product->is_on_sale() ) {
        $badges[] = array( 'label' => __( 'Promo', 'plume' ), 'class' => 'sale' );
    }
    $days_ago = ( time() - get_post_time( 'U', true, $product->get_id() ) ) / DAY_IN_SECONDS;
    if ( $days_ago < 30 ) {
        $badges[] = array( 'label' => __( 'Nouveau', 'plume' ), 'class' => 'new' );
    }
    return $badges;
}

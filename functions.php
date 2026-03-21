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

    // WooCommerce
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    add_image_size( 'plume-card', 640, 400, true );
    add_image_size( 'plume-slide', 1600, 700, true );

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

    $css = ":root {
        --plume-primary: {$primary};
        --plume-secondary: {$secondary};
        --plume-accent: {$accent};
        --plume-bg: {$bg};
        --plume-text: {$text};
        --plume-header-bg: {$header_bg};
        --plume-footer-bg: {$footer_bg};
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
    return ( $layout === 'sidebar-right' || $layout === 'sidebar-left' ) && is_active_sidebar( 'sidebar-1' );
}

function plume_content_area_class() {
    if ( ! plume_has_sidebar() ) return 'no-sidebar';
    $layout = get_theme_mod( 'plume_layout', 'sidebar-right' );
    return $layout === 'sidebar-left' ? 'sidebar-left' : '';
}

// =============================================
// CPT AUTO-DETECTION
// =============================================

/**
 * Get all public custom post types (not built-in)
 */
function plume_get_custom_post_types() {
    return get_post_types( array(
        'public'   => true,
        '_builtin' => false,
    ), 'objects' );
}

/**
 * Get custom taxonomies for a post type
 */
function plume_get_custom_taxonomies( $post_type ) {
    $taxonomies = get_object_taxonomies( $post_type, 'objects' );
    $custom = array();
    foreach ( $taxonomies as $tax ) {
        if ( ! $tax->_builtin && $tax->public ) {
            $custom[ $tax->name ] = $tax;
        }
    }
    return $custom;
}

/**
 * Get displayable custom meta for a post
 */
function plume_get_display_meta( $post_id ) {
    $all_meta = get_post_meta( $post_id );
    $display = array();

    $skip = array( '_edit_lock', '_edit_last', '_thumbnail_id', '_wp_page_template',
                   '_wp_old_slug', '_wp_desired_post_slug', '_encloseme', '_pingme',
                   '_plume_tldr', '_plume_featured_slide', '_plume_slide_position',
                   '_price', '_regular_price', '_sale_price', '_sku', '_stock',
                   '_stock_status', '_manage_stock', '_virtual', '_downloadable',
                   '_product_image_gallery', '_wc_average_rating', '_wc_review_count' );

    foreach ( $all_meta as $key => $values ) {
        if ( in_array( $key, $skip ) ) continue;
        if ( strpos( $key, '_wp_' ) === 0 ) continue;

        if ( preg_match( '/^_([a-z]+)_(.+)$/', $key, $matches ) ) {
            $raw_value = $values[0];
            if ( $raw_value === '' || $raw_value === null ) continue;

            $label = str_replace( '_', ' ', $matches[2] );
            $label = ucfirst( $label );

            $display[] = array(
                'key'   => $key,
                'label' => $label,
                'value' => $raw_value,
            );
        }
    }

    return $display;
}

/**
 * Get price meta for a post (if any)
 * Supports WooCommerce products and custom meta fields
 */
function plume_get_price( $post_id ) {
    // WooCommerce product
    if ( plume_is_woocommerce_active() && get_post_type( $post_id ) === 'product' ) {
        $product = wc_get_product( $post_id );
        if ( $product ) {
            return $product->get_price_html();
        }
    }

    // Custom meta fields
    $all_meta = get_post_meta( $post_id );
    foreach ( $all_meta as $key => $values ) {
        if ( preg_match( '/(prix|price|tarif)/', $key ) && is_numeric( $values[0] ) ) {
            return number_format( (float) $values[0], 2, ',', ' ' ) . ' &euro;';
        }
    }
    return '';
}

/**
 * Check if WooCommerce is active
 */
function plume_is_woocommerce_active() {
    return class_exists( 'WooCommerce' );
}

/**
 * Get WooCommerce badges for a product (on sale, in stock, etc.)
 */
function plume_get_wc_badges( $post_id ) {
    if ( ! plume_is_woocommerce_active() || get_post_type( $post_id ) !== 'product' ) {
        return array();
    }

    $product = wc_get_product( $post_id );
    if ( ! $product ) return array();

    $badges = array();
    if ( $product->is_on_sale() ) {
        $badges[] = __( 'Promo', 'plume' );
    }
    if ( $product->is_featured() ) {
        $badges[] = __( 'Vedette', 'plume' );
    }
    if ( ! $product->is_in_stock() ) {
        $badges[] = __( 'Rupture', 'plume' );
    }

    return $badges;
}

/**
 * Get add-to-cart URL for WooCommerce product
 */
function plume_get_add_to_cart_url( $post_id ) {
    if ( ! plume_is_woocommerce_active() || get_post_type( $post_id ) !== 'product' ) {
        return '';
    }
    $product = wc_get_product( $post_id );
    return $product ? $product->add_to_cart_url() : '';
}

/**
 * Get badge-style meta (boolean custom fields)
 */
function plume_get_badges( $post_id ) {
    $metas = plume_get_display_meta( $post_id );
    $badges = array();
    foreach ( $metas as $meta ) {
        if ( $meta['value'] === '1' || $meta['value'] === 'yes' || $meta['value'] === 'true' ) {
            $badges[] = $meta['label'];
        }
    }
    return $badges;
}

/**
 * Get detail meta (non-boolean, non-price)
 */
function plume_get_details( $post_id ) {
    $metas = plume_get_display_meta( $post_id );
    $details = array();
    foreach ( $metas as $meta ) {
        if ( $meta['value'] === '1' || $meta['value'] === '0' ||
             $meta['value'] === 'yes' || $meta['value'] === 'no' ) continue;
        if ( preg_match( '/(prix|price|tarif)/', $meta['key'] ) ) continue;
        $details[] = $meta;
    }
    return $details;
}

/**
 * Get the first custom taxonomy terms for a post
 */
function plume_get_first_term( $post_id ) {
    $post_type = get_post_type( $post_id );
    $taxonomies = plume_get_custom_taxonomies( $post_type );

    foreach ( $taxonomies as $tax ) {
        $terms = get_the_terms( $post_id, $tax->name );
        if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
            return $terms[0];
        }
    }
    return null;
}

/**
 * Fallback menu: auto-generate from CPTs + home
 */
function plume_fallback_menu() {
    echo '<ul>';
    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . __( 'Accueil', 'plume' ) . '</a></li>';

    // WooCommerce: add Shop + Cart links
    if ( plume_is_woocommerce_active() ) {
        echo '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . __( 'Boutique', 'plume' ) . '</a></li>';
        echo '<li><a href="' . esc_url( wc_get_cart_url() ) . '">' . __( 'Panier', 'plume' ) . '</a></li>';
    }

    $cpts = plume_get_custom_post_types();
    foreach ( $cpts as $cpt ) {
        // Skip WooCommerce product CPT (already handled above)
        if ( $cpt->name === 'product' ) continue;
        $archive_link = get_post_type_archive_link( $cpt->name );
        if ( $archive_link ) {
            echo '<li><a href="' . esc_url( $archive_link ) . '">' . esc_html( $cpt->labels->name ) . '</a></li>';
        }
    }

    echo '</ul>';
}

// =============================================
// READING TIME
// =============================================

function plume_reading_time( $post_id = null ) {
    if ( ! $post_id ) $post_id = get_the_ID();
    $content = get_post_field( 'post_content', $post_id );
    $words = str_word_count( strip_tags( $content ) );
    $minutes = max( 1, ceil( $words / 200 ) );
    return sprintf( __( '%d min de lecture', 'plume' ), $minutes );
}

// =============================================
// TL;DR META BOX
// =============================================

function plume_tldr_meta_box() {
    add_meta_box( 'plume_tldr', 'TL;DR', 'plume_tldr_callback', 'post', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'plume_tldr_meta_box' );

function plume_tldr_callback( $post ) {
    wp_nonce_field( 'plume_tldr_nonce', 'plume_tldr_nonce_field' );
    $tldr = get_post_meta( $post->ID, '_plume_tldr', true );
    ?>
    <p><label for="plume_tldr"><strong><?php _e( 'Résumé rapide de l\'article (affiché en encart avant le contenu)', 'plume' ); ?></strong></label></p>
    <textarea id="plume_tldr" name="plume_tldr" rows="3" style="width:100%"><?php echo esc_textarea( $tldr ); ?></textarea>
    <?php
}

function plume_save_tldr( $post_id ) {
    if ( ! isset( $_POST['plume_tldr_nonce_field'] ) || ! wp_verify_nonce( $_POST['plume_tldr_nonce_field'], 'plume_tldr_nonce' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;
    if ( isset( $_POST['plume_tldr'] ) ) {
        update_post_meta( $post_id, '_plume_tldr', sanitize_textarea_field( $_POST['plume_tldr'] ) );
    }
}
add_action( 'save_post_post', 'plume_save_tldr' );

// =============================================
// SLIDESHOW
// =============================================

function plume_get_slideshow_posts() {
    $mode = get_theme_mod( 'plume_slideshow_source', 'latest' );
    $count = get_theme_mod( 'plume_slideshow_count', 5 );

    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => $count,
        'meta_query'     => array(
            array( 'key' => '_thumbnail_id', 'compare' => 'EXISTS' ),
        ),
    );

    if ( $mode === 'category' ) {
        $cat = get_theme_mod( 'plume_slideshow_category', '' );
        if ( ! empty( $cat ) ) {
            $args['cat'] = $cat;
        }
    } elseif ( $mode === 'featured' ) {
        $args['meta_key'] = '_plume_featured_slide';
        $args['meta_value'] = '1';
    }

    return new WP_Query( $args );
}

// Featured slide meta box
function plume_slide_meta_box() {
    add_meta_box( 'plume_slide', 'Slideshow', 'plume_slide_callback', 'post', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'plume_slide_meta_box' );

function plume_slide_callback( $post ) {
    wp_nonce_field( 'plume_slide_nonce', 'plume_slide_nonce_field' );
    $featured = get_post_meta( $post->ID, '_plume_featured_slide', true );
    $position = get_post_meta( $post->ID, '_plume_slide_position', true );
    if ( empty( $position ) ) $position = 'center';
    ?>
    <p>
        <label><input type="checkbox" name="plume_featured_slide" value="1" <?php checked( $featured, '1' ); ?>>
        <?php _e( 'Afficher dans le slideshow', 'plume' ); ?></label>
    </p>
    <p>
        <label><strong><?php _e( 'Position de l\'image', 'plume' ); ?></strong></label><br>
        <select name="plume_slide_position" style="width:100%">
            <option value="top" <?php selected( $position, 'top' ); ?>><?php _e( 'Haut', 'plume' ); ?></option>
            <option value="center" <?php selected( $position, 'center' ); ?>><?php _e( 'Centre', 'plume' ); ?></option>
            <option value="bottom" <?php selected( $position, 'bottom' ); ?>><?php _e( 'Bas', 'plume' ); ?></option>
        </select>
    </p>
    <?php
}

function plume_save_slide_meta( $post_id ) {
    if ( ! isset( $_POST['plume_slide_nonce_field'] ) || ! wp_verify_nonce( $_POST['plume_slide_nonce_field'], 'plume_slide_nonce' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;
    update_post_meta( $post_id, '_plume_featured_slide', isset( $_POST['plume_featured_slide'] ) ? '1' : '' );
    if ( isset( $_POST['plume_slide_position'] ) ) {
        update_post_meta( $post_id, '_plume_slide_position', sanitize_text_field( $_POST['plume_slide_position'] ) );
    }
}
add_action( 'save_post_post', 'plume_save_slide_meta' );

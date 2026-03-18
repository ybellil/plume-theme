<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="plume-header">
    <div class="plume-container">
        <div class="plume-site-branding">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php endif; ?>
            <div>
                <h1 class="plume-site-title">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
                </h1>
                <?php
                $description = get_bloginfo( 'description', 'display' );
                if ( $description ) : ?>
                    <p class="plume-site-description"><?php echo $description; ?></p>
                <?php endif; ?>
            </div>
        </div>

        <button class="plume-menu-toggle" aria-label="<?php esc_attr_e( 'Menu', 'plume' ); ?>" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="plume-nav" role="navigation" aria-label="<?php esc_attr_e( 'Menu principal', 'plume' ); ?>">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'fallback_cb'    => 'plume_fallback_menu',
            ) );
            ?>
        </nav>
    </div>
</header>

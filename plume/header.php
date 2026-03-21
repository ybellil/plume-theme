<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="plume-header" id="plume-header">
    <div class="plume-container">
        <div class="plume-site-branding">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="plume-logo-icon" aria-label="<?php bloginfo( 'name' ); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" fill="none">
                        <path d="M26 4C20 4 14 8 10 14c-2 3-3.5 6.5-4 10-.2 1.5.8 2.5 2 2 2-.8 4-2.5 6-5 3-3.8 5-8 5.5-12 .1-.8-.4-1.2-1-0.8-2 1.5-4.5 4-6.5 7-1.5 2.2-2.5 4.5-3 6.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M8 26c1-1 2.5-1.5 4-1.5s3 .5 4 1.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </a>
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

        <nav class="plume-nav" id="plume-nav" role="navigation" aria-label="<?php esc_attr_e( 'Menu principal', 'plume' ); ?>">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'fallback_cb'    => 'plume_fallback_menu',
            ) );
            ?>
        </nav>

        <div class="plume-header-actions">
            <button class="plume-search-toggle" id="plume-search-toggle" aria-label="<?php esc_attr_e( 'Rechercher', 'plume' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </button>

            <button class="plume-menu-toggle" id="plume-menu-toggle" aria-label="<?php esc_attr_e( 'Menu', 'plume' ); ?>" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>

    <div class="plume-search-bar" id="plume-search-bar">
        <div class="plume-container">
            <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                <input type="search" name="s" placeholder="<?php esc_attr_e( 'Rechercher...', 'plume' ); ?>" value="<?php echo get_search_query(); ?>" autofocus>
                <button type="submit" aria-label="<?php esc_attr_e( 'Rechercher', 'plume' ); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </button>
            </form>
        </div>
    </div>
</header>

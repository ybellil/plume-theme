<?php
/**
 * WooCommerce template wrapper
 * Ensures WooCommerce pages (shop, cart, checkout, account)
 * use the Plume layout structure
 */

get_header(); ?>

<div class="plume-container">
    <div class="plume-content-area <?php echo plume_content_area_class(); ?>">
        <main class="plume-main plume-woocommerce">
            <?php woocommerce_content(); ?>
        </main>

        <?php if ( plume_has_sidebar() ) : ?>
            <?php get_sidebar(); ?>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>

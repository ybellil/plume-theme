<?php get_header(); ?>

<div class="plume-container">
    <div class="plume-404">
        <h1>404</h1>
        <h2><?php _e( 'Page introuvable', 'plume' ); ?></h2>
        <p><?php _e( 'La page que vous recherchez n\'existe pas ou a été déplacée.', 'plume' ); ?></p>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="plume-btn">
            <?php _e( 'Retour à l\'accueil', 'plume' ); ?>
        </a>
    </div>
</div>

<?php get_footer(); ?>

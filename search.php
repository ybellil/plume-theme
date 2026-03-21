<?php get_header(); ?>

<div class="plume-page-header">
    <div class="plume-container">
        <h1><?php printf( __( 'Résultats pour : %s', 'plume' ), '<span>' . get_search_query() . '</span>' ); ?></h1>
    </div>
</div>

<div class="plume-container">
    <div class="plume-content-area <?php echo plume_content_area_class(); ?>">
        <main class="plume-main">
            <?php if ( have_posts() ) : ?>
                <div class="plume-posts-grid">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <?php get_template_part( 'template-parts/content', 'card' ); ?>
                    <?php endwhile; ?>
                </div>

                <div class="plume-pagination">
                    <?php the_posts_pagination(); ?>
                </div>
            <?php else : ?>
                <div class="plume-404">
                    <h2><?php _e( 'Aucun résultat', 'plume' ); ?></h2>
                    <p><?php _e( 'Essayez avec d\'autres mots-clés.', 'plume' ); ?></p>
                    <?php get_search_form(); ?>
                </div>
            <?php endif; ?>
        </main>

        <?php if ( plume_has_sidebar() ) : ?>
            <?php get_sidebar(); ?>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>

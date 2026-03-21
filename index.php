<?php get_header(); ?>

<?php
$homepage_cpt = get_theme_mod( 'plume_homepage_cpt', '' );
$is_home = is_home() || is_front_page();

if ( $is_home && ! empty( $homepage_cpt ) && $homepage_cpt !== 'post' ) :
    $cpt_obj = get_post_type_object( $homepage_cpt );
    $cpt_query = new WP_Query( array(
        'post_type'      => $homepage_cpt,
        'posts_per_page' => get_theme_mod( 'plume_homepage_count', 9 ),
    ) );
?>

<div class="plume-page-header">
    <div class="plume-container">
        <h1><?php echo esc_html( $cpt_obj->labels->name ); ?></h1>
    </div>
</div>

<div class="plume-container">
    <div class="plume-content-area no-sidebar">
        <main class="plume-main">
            <?php
            $taxonomies = plume_get_custom_taxonomies( $homepage_cpt );
            foreach ( $taxonomies as $tax ) :
                $terms = get_terms( array( 'taxonomy' => $tax->name, 'hide_empty' => true ) );
                if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
                    <div class="plume-filter-bar">
                        <a href="<?php echo esc_url( get_post_type_archive_link( $homepage_cpt ) ); ?>" class="active"><?php _e( 'Tous', 'plume' ); ?></a>
                        <?php foreach ( $terms as $t ) : ?>
                            <a href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif;
            endforeach;
            ?>

            <?php if ( $cpt_query->have_posts() ) : ?>
                <div class="plume-posts-grid">
                    <?php while ( $cpt_query->have_posts() ) : $cpt_query->the_post(); ?>
                        <?php get_template_part( 'template-parts/content', 'card' ); ?>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
                <div style="text-align:center;margin-top:2rem">
                    <a href="<?php echo esc_url( get_post_type_archive_link( $homepage_cpt ) ); ?>" class="plume-btn">
                        <?php printf( __( 'Voir tous les %s &rarr;', 'plume' ), esc_html( strtolower( $cpt_obj->labels->name ) ) ); ?>
                    </a>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<?php else : ?>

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
                    <?php the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => '&larr;', 'next_text' => '&rarr;' ) ); ?>
                </div>
            <?php else : ?>
                <?php get_template_part( 'template-parts/content', 'none' ); ?>
            <?php endif; ?>
        </main>
        <?php if ( plume_has_sidebar() ) : get_sidebar(); endif; ?>
    </div>
</div>

<?php endif; ?>

<?php get_footer(); ?>

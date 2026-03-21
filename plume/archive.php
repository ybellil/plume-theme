<?php get_header(); ?>

<div class="plume-page-header">
    <div class="plume-container">
        <?php
        if ( is_post_type_archive() ) {
            echo '<h1>' . esc_html( post_type_archive_title( '', false ) ) . '</h1>';
        } elseif ( is_tax() ) {
            single_term_title( '<h1>', '</h1>' );
            the_archive_description( '<p>', '</p>' );
        } else {
            the_archive_title( '<h1>', '</h1>' );
            the_archive_description( '<p>', '</p>' );
        }
        ?>
    </div>
</div>

<div class="plume-container">
    <div class="plume-content-area <?php echo plume_content_area_class(); ?>">
        <main class="plume-main">
            <?php
            // Filter bar for custom taxonomies
            if ( is_post_type_archive() || is_tax() ) :
                $current_post_type = get_post_type();
                if ( ! $current_post_type && is_tax() ) {
                    $queried = get_queried_object();
                    $tax_obj = get_taxonomy( $queried->taxonomy );
                    if ( $tax_obj ) $current_post_type = $tax_obj->object_type[0];
                }
                if ( $current_post_type ) :
                    $taxonomies = plume_get_custom_taxonomies( $current_post_type );
                    foreach ( $taxonomies as $tax ) :
                        $terms = get_terms( array( 'taxonomy' => $tax->name, 'hide_empty' => true ) );
                        if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
                            <div class="plume-filter-bar">
                                <a href="<?php echo esc_url( get_post_type_archive_link( $current_post_type ) ); ?>" class="<?php echo ! is_tax() ? 'active' : ''; ?>">
                                    <?php _e( 'Tous', 'plume' ); ?>
                                </a>
                                <?php foreach ( $terms as $t ) : ?>
                                    <a href="<?php echo esc_url( get_term_link( $t ) ); ?>" class="<?php echo ( is_tax( $tax->name, $t->slug ) ) ? 'active' : ''; ?>">
                                        <?php echo esc_html( $t->name ); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif;
                    endforeach;
                endif;
            endif;
            ?>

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

        <?php if ( plume_has_sidebar() ) : ?>
            <?php get_sidebar(); ?>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>

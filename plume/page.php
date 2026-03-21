<?php get_header(); ?>

<div class="plume-container">
    <div class="plume-content-area <?php echo plume_content_area_class(); ?>">
        <main class="plume-main">
            <?php while ( have_posts() ) : the_post(); ?>

                <article id="page-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <div class="plume-single-header">
                        <h1><?php the_title(); ?></h1>
                    </div>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="plume-single-thumb">
                            <?php the_post_thumbnail( 'large' ); ?>
                        </div>
                    <?php endif; ?>

                    <div class="plume-single-content">
                        <?php the_content(); ?>
                        <?php
                        wp_link_pages( array(
                            'before' => '<div class="page-links">' . __( 'Pages:', 'plume' ),
                            'after'  => '</div>',
                        ) );
                        ?>
                    </div>
                </article>

                <?php if ( comments_open() || get_comments_number() ) : ?>
                    <div class="plume-comments">
                        <?php comments_template(); ?>
                    </div>
                <?php endif; ?>

            <?php endwhile; ?>
        </main>

        <?php if ( plume_has_sidebar() ) : ?>
            <?php get_sidebar(); ?>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>

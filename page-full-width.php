<?php
/**
 * Template Name: Pleine largeur
 */

get_header(); ?>

<div class="plume-container">
    <div class="plume-content-area no-sidebar">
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
                    </div>
                </article>

            <?php endwhile; ?>
        </main>
    </div>
</div>

<?php get_footer(); ?>

<?php
/**
 * Slideshow template part
 */

if ( ! get_theme_mod( 'plume_slideshow_enabled', false ) ) return;

$slides = plume_get_slideshow_posts();
if ( ! $slides->have_posts() ) return;

$mode = get_theme_mod( 'plume_slideshow_mode', 'fullscreen' );
$autoplay = get_theme_mod( 'plume_slideshow_autoplay', true );
$speed = get_theme_mod( 'plume_slideshow_speed', 5000 );
?>

<div class="plume-slideshow plume-slideshow--<?php echo esc_attr( $mode ); ?>"
     data-autoplay="<?php echo $autoplay ? 'true' : 'false'; ?>"
     data-speed="<?php echo esc_attr( $speed ); ?>">

    <div class="plume-slideshow-track">
        <?php $i = 0; while ( $slides->have_posts() ) : $slides->the_post();
            $position = get_post_meta( get_the_ID(), '_plume_slide_position', true );
            if ( empty( $position ) ) $position = 'center';
        ?>
            <div class="plume-slide <?php echo $i === 0 ? 'active' : ''; ?>" data-index="<?php echo $i; ?>">
                <div class="plume-slide-bg" style="object-position: center <?php echo esc_attr( $position ); ?>">
                    <?php the_post_thumbnail( 'plume-slide', array( 'style' => 'object-position:center ' . esc_attr( $position ) ) ); ?>
                </div>
                <div class="plume-slide-overlay"></div>
                <div class="plume-slide-content">
                    <div class="plume-container">
                        <?php $cats = get_the_category(); if ( ! empty( $cats ) ) : ?>
                            <span class="plume-slide-cat"><?php echo esc_html( $cats[0]->name ); ?></span>
                        <?php endif; ?>
                        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
                        <a href="<?php the_permalink(); ?>" class="plume-btn"><?php _e( 'Lire l\'article', 'plume' ); ?></a>
                    </div>
                </div>
            </div>
        <?php $i++; endwhile; wp_reset_postdata(); ?>
    </div>

    <?php if ( $slides->post_count > 1 ) : ?>
        <button class="plume-slide-prev" aria-label="<?php esc_attr_e( 'Précédent', 'plume' ); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
        </button>
        <button class="plume-slide-next" aria-label="<?php esc_attr_e( 'Suivant', 'plume' ); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
        </button>

        <div class="plume-slide-dots">
            <?php for ( $j = 0; $j < $slides->post_count; $j++ ) : ?>
                <button class="plume-slide-dot <?php echo $j === 0 ? 'active' : ''; ?>" data-index="<?php echo $j; ?>"></button>
            <?php endfor; ?>
        </div>

        <?php if ( $autoplay ) : ?>
            <div class="plume-slide-progress">
                <div class="plume-slide-progress-bar"></div>
            </div>
        <?php endif; ?>

        <?php if ( $mode === 'thumbnails' ) : ?>
            <div class="plume-slide-thumbs">
                <?php $slides->rewind_posts(); $k = 0; while ( $slides->have_posts() ) : $slides->the_post(); ?>
                    <button class="plume-slide-thumb <?php echo $k === 0 ? 'active' : ''; ?>" data-index="<?php echo $k; ?>">
                        <?php the_post_thumbnail( 'thumbnail' ); ?>
                        <span><?php echo esc_html( wp_trim_words( get_the_title(), 5 ) ); ?></span>
                    </button>
                <?php $k++; endwhile; wp_reset_postdata(); ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

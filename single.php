<?php get_header(); ?>

<div class="plume-container">
    <div class="plume-content-area <?php echo plume_content_area_class(); ?>">
        <main class="plume-main">
            <?php while ( have_posts() ) : the_post(); ?>

                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <div class="plume-single-header">
                        <?php $term = plume_get_first_term( get_the_ID() ); ?>
                        <?php if ( $term ) : ?>
                            <span class="plume-card-term">
                                <a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a>
                            </span>
                        <?php endif; ?>

                        <h1><?php the_title(); ?></h1>

                        <?php $price = plume_get_price( get_the_ID() ); ?>
                        <?php if ( $price ) : ?>
                            <div class="plume-single-price"><?php echo $price; ?></div>
                        <?php endif; ?>

                        <div class="plume-single-meta">
                            <?php if ( get_post_type() === 'post' ) : ?>
                                <?php echo get_avatar( get_the_author_meta( 'ID' ), 24 ); ?>
                                <span><?php the_author(); ?></span> &middot;
                                <time datetime="<?php echo get_the_date( 'c' ); ?>"><?php echo get_the_date(); ?></time> &middot;
                                <span><?php echo get_the_category_list( ', ' ); ?></span>
                                <?php if ( get_theme_mod( 'plume_show_reading_time', true ) ) : ?>
                                    &middot; <span><?php echo plume_reading_time(); ?></span>
                                <?php endif; ?>
                            <?php else :
                                $post_type_obj = get_post_type_object( get_post_type() );
                                if ( $post_type_obj ) : ?>
                                    <span><?php echo esc_html( $post_type_obj->labels->singular_name ); ?></span>
                                <?php endif;
                            endif; ?>
                        </div>

                        <?php $badges = plume_get_badges( get_the_ID() ); ?>
                        <?php if ( ! empty( $badges ) ) : ?>
                            <div class="plume-card-badges" style="margin-top:0.75rem">
                                <?php foreach ( $badges as $badge ) : ?>
                                    <span class="plume-badge"><?php echo esc_html( $badge ); ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="plume-single-thumb">
                            <?php the_post_thumbnail( 'large' ); ?>
                        </div>
                    <?php endif; ?>

                    <?php $details = plume_get_details( get_the_ID() ); ?>
                    <?php if ( ! empty( $details ) ) : ?>
                        <div class="plume-meta-table">
                            <?php foreach ( $details as $detail ) : ?>
                                <div class="plume-meta-row">
                                    <span class="plume-meta-label"><?php echo esc_html( $detail['label'] ); ?></span>
                                    <span class="plume-meta-value"><?php echo esc_html( $detail['value'] ); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php
                    $tldr = get_post_meta( get_the_ID(), '_plume_tldr', true );
                    if ( ! empty( $tldr ) ) : ?>
                        <div class="plume-tldr">
                            <strong>TL;DR</strong>
                            <p><?php echo esc_html( $tldr ); ?></p>
                        </div>
                    <?php endif; ?>

                    <div class="plume-single-content">
                        <?php the_content(); ?>
                    </div>

                    <?php if ( get_post_type() === 'post' && get_theme_mod( 'plume_show_author_box', true ) ) : ?>
                        <div class="plume-author-box">
                            <div class="plume-author-avatar">
                                <?php echo get_avatar( get_the_author_meta( 'ID' ), 80 ); ?>
                            </div>
                            <div class="plume-author-info">
                                <h4><?php the_author(); ?></h4>
                                <?php if ( get_the_author_meta( 'description' ) ) : ?>
                                    <p><?php echo esc_html( get_the_author_meta( 'description' ) ); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php $tags = get_the_tag_list( '', '', '' ); ?>
                    <?php if ( $tags ) : ?>
                        <div class="plume-tags"><?php echo $tags; ?></div>
                    <?php endif; ?>
                </article>

                <nav class="plume-post-nav">
                    <div><?php previous_post_link( '%link', '&larr; %title' ); ?></div>
                    <div><?php next_post_link( '%link', '%title &rarr;' ); ?></div>
                </nav>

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

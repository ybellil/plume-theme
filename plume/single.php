<?php get_header(); ?>

<?php while ( have_posts() ) : the_post(); $main_post_id = get_the_ID(); $main_post_type = get_post_type(); ?>

<?php if ( $main_post_type === 'post' && has_post_thumbnail() ) : ?>
    <!-- Hero header for posts with thumbnail -->
    <div class="plume-article-hero">
        <div class="plume-article-hero-bg">
            <?php the_post_thumbnail( 'plume-slide' ); ?>
        </div>
        <div class="plume-article-hero-overlay"></div>
        <div class="plume-article-hero-content">
            <div class="plume-container">
                <?php $cats = get_the_category(); if ( ! empty( $cats ) ) : ?>
                    <span class="plume-article-cat"><?php echo esc_html( $cats[0]->name ); ?></span>
                <?php endif; ?>

                <h1><?php the_title(); ?></h1>

                <div class="plume-article-meta-bar">
                    <div class="plume-article-author-pill">
                        <?php echo get_avatar( get_the_author_meta( 'ID' ), 28 ); ?>
                        <span><?php the_author(); ?></span>
                    </div>
                    <div class="plume-article-meta-pills">
                        <span class="plume-pill">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            <?php echo get_the_date(); ?>
                        </span>
                        <?php if ( get_theme_mod( 'plume_show_reading_time', true ) ) : ?>
                            <span class="plume-pill">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                <?php echo plume_reading_time(); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="plume-container">
    <div class="plume-article-layout">

        <!-- MAIN CONTENT -->
        <main class="plume-article-main">
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

                <?php if ( get_post_type() !== 'post' || ! has_post_thumbnail() ) : ?>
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
                                <time datetime="<?php echo get_the_date( 'c' ); ?>"><?php echo get_the_date(); ?></time>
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
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="plume-single-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php $details = plume_get_details( get_the_ID() ); ?>
                <?php if ( ! empty( $details ) ) : ?>
                    <div class="plume-info-box">
                        <div class="plume-info-box-header">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                            <span><?php _e( 'Informations', 'plume' ); ?></span>
                        </div>
                        <div class="plume-info-box-content">
                            <?php foreach ( $details as $detail ) : ?>
                                <div class="plume-info-row">
                                    <span class="plume-info-label"><?php echo esc_html( $detail['label'] ); ?></span>
                                    <span class="plume-info-value"><?php echo esc_html( $detail['value'] ); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php
                $tldr = get_post_meta( get_the_ID(), '_plume_tldr', true );
                if ( ! empty( $tldr ) ) : ?>
                    <div class="plume-tldr">
                        <div class="plume-tldr-header">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><polyline points="13 2 13 9 20 9"/></svg>
                            <span>TL;DR</span>
                        </div>
                        <p><?php echo esc_html( $tldr ); ?></p>
                    </div>
                <?php endif; ?>

                <div class="plume-single-content">
                    <?php the_content(); ?>
                </div>

                <!-- Share -->
                <div class="plume-share">
                    <span class="plume-share-label"><?php _e( 'Partager cet article', 'plume' ); ?></span>
                    <div class="plume-share-links">
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode( get_permalink() ); ?>&text=<?php echo urlencode( get_the_title() ); ?>" target="_blank" rel="noopener" class="plume-share-btn" aria-label="X">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4l11.733 16h4.267l-11.733-16z"/><path d="M4 20l6.768-6.768m2.46-2.46L20 4"/></svg>
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode( get_permalink() ); ?>" target="_blank" rel="noopener" class="plume-share-btn" aria-label="LinkedIn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
                        </a>
                        <button class="plume-share-btn" aria-label="<?php esc_attr_e( 'Copier le lien', 'plume' ); ?>" onclick="navigator.clipboard.writeText('<?php echo esc_js( get_permalink() ); ?>');this.innerHTML='&#10003;';setTimeout(()=>{this.innerHTML='<svg width=14 height=14 viewBox=&quot;0 0 24 24&quot; fill=none stroke=currentColor stroke-width=2><path d=&quot;M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71&quot;/><path d=&quot;M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71&quot;/></svg>'},1500)">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Author card -->
                <?php if ( get_post_type() === 'post' && get_theme_mod( 'plume_show_author_box', true ) ) : ?>
                    <div class="plume-author-box">
                        <div class="plume-author-avatar">
                            <?php echo get_avatar( get_the_author_meta( 'ID' ), 72 ); ?>
                        </div>
                        <div class="plume-author-info">
                            <span class="plume-author-label"><?php _e( 'Ecrit par', 'plume' ); ?></span>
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
        </main>

        <!-- SIDEBAR -->
        <aside class="plume-article-sidebar">

            <?php
            // Related articles (same category)
            $related = new WP_Query( array(
                'post_type'      => $main_post_type,
                'posts_per_page' => 4,
                'post__not_in'   => array( $main_post_id ),
                'category__in'   => wp_get_post_categories( $main_post_id ),
            ) );
            if ( $related->have_posts() ) : ?>
                <div class="plume-sidebar-widget">
                    <h3 class="plume-widget-title">
                        <span class="plume-widget-accent"></span> <?php _e( 'Articles lies', 'plume' ); ?>
                    </h3>
                    <ul class="plume-related-list">
                        <?php while ( $related->have_posts() ) : $related->the_post(); ?>
                            <li class="plume-related-item">
                                <a href="<?php the_permalink(); ?>" class="plume-related-link">
                                    <?php if ( has_post_thumbnail() ) : ?>
                                        <div class="plume-related-thumb"><?php the_post_thumbnail( 'thumbnail' ); ?></div>
                                    <?php endif; ?>
                                    <div>
                                        <?php $rcats = get_the_category(); if ( ! empty( $rcats ) ) : ?>
                                            <span class="plume-related-tag"><?php echo esc_html( $rcats[0]->name ); ?></span>
                                        <?php endif; ?>
                                        <p><?php the_title(); ?></p>
                                    </div>
                                </a>
                            </li>
                        <?php endwhile; wp_reset_postdata(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php
            // Trending (latest posts)
            $trending = new WP_Query( array(
                'post_type'      => 'post',
                'posts_per_page' => 5,
                'post__not_in'   => array( $main_post_id ),
            ) );
            if ( $trending->have_posts() ) : ?>
                <div class="plume-sidebar-widget">
                    <h3 class="plume-widget-title">
                        <span class="plume-widget-accent"></span> <?php _e( 'Tendances', 'plume' ); ?>
                    </h3>
                    <ol class="plume-trending-list">
                        <?php $num = 1; while ( $trending->have_posts() ) : $trending->the_post(); ?>
                            <li class="plume-trending-item">
                                <span class="plume-trending-num"><?php echo str_pad( $num, 2, '0', STR_PAD_LEFT ); ?></span>
                                <div>
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    <span class="plume-trending-meta"><?php echo plume_reading_time(); ?></span>
                                </div>
                            </li>
                        <?php $num++; endwhile; wp_reset_postdata(); ?>
                    </ol>
                </div>
            <?php endif; ?>

        </aside>
    </div>
</div>

<!-- MORE ARTICLES -->
<?php
$more_posts = new WP_Query( array(
    'post_type'      => 'post',
    'posts_per_page' => 3,
    'post__not_in'   => array( $main_post_id ),
) );
if ( $more_posts->have_posts() ) : ?>
    <div class="plume-more-section">
        <div class="plume-container">
            <div class="plume-more-header">
                <h2><?php _e( 'Plus d\'articles', 'plume' ); ?></h2>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="plume-more-link"><?php _e( 'Voir tout', 'plume' ); ?> &rarr;</a>
            </div>
            <div class="plume-posts-grid">
                <?php while ( $more_posts->have_posts() ) : $more_posts->the_post(); ?>
                    <?php get_template_part( 'template-parts/content', 'card' ); ?>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php endwhile; ?>

<?php get_footer(); ?>

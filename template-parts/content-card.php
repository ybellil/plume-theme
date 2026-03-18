<article id="post-<?php the_ID(); ?>" <?php post_class( 'plume-card' ); ?>>
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="plume-card-thumb">
            <a href="<?php the_permalink(); ?>">
                <?php the_post_thumbnail( 'plume-card' ); ?>
            </a>
        </div>
    <?php endif; ?>

    <div class="plume-card-body">
        <?php
        $term = plume_get_first_term( get_the_ID() );
        if ( $term ) : ?>
            <span class="plume-card-term">
                <a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a>
            </span>
        <?php endif; ?>

        <div class="plume-card-title-row">
            <h2 class="plume-card-title">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h2>
            <?php $price = plume_get_price( get_the_ID() ); ?>
            <?php if ( $price ) : ?>
                <span class="plume-card-price"><?php echo $price; ?></span>
            <?php endif; ?>
        </div>

        <div class="plume-card-meta">
            <?php if ( get_post_type() === 'post' ) : ?>
                <time datetime="<?php echo get_the_date( 'c' ); ?>"><?php echo get_the_date(); ?></time>
                &middot;
                <?php echo get_the_category_list( ', ' ); ?>
            <?php endif; ?>
        </div>

        <div class="plume-card-excerpt">
            <?php the_excerpt(); ?>
        </div>

        <?php
        // Merge custom badges + WooCommerce badges
        $badges = plume_get_badges( get_the_ID() );
        $wc_badges = plume_is_woocommerce_active() ? plume_get_wc_badges( get_the_ID() ) : array();
        $all_badges = array_merge( $wc_badges, $badges );
        ?>
        <?php if ( ! empty( $all_badges ) ) : ?>
            <div class="plume-card-badges">
                <?php foreach ( $all_badges as $badge ) : ?>
                    <span class="plume-badge"><?php echo esc_html( $badge ); ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="plume-card-actions">
            <a href="<?php the_permalink(); ?>" class="plume-read-more">
                <?php
                if ( plume_is_woocommerce_active() && get_post_type() === 'product' ) {
                    _e( 'Voir le produit &rarr;', 'plume' );
                } elseif ( get_post_type() !== 'post' ) {
                    _e( 'Voir &rarr;', 'plume' );
                } else {
                    _e( 'Lire la suite &rarr;', 'plume' );
                }
                ?>
            </a>
            <?php if ( plume_is_woocommerce_active() && get_post_type() === 'product' ) :
                $product = wc_get_product( get_the_ID() );
                if ( $product && $product->is_purchasable() && $product->is_in_stock() ) : ?>
                    <a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" class="plume-btn plume-btn-small">
                        <?php echo esc_html( $product->add_to_cart_text() ); ?>
                    </a>
                <?php endif;
            endif; ?>
        </div>
    </div>
</article>

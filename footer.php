<footer class="plume-footer">
    <div class="plume-container">
        <?php if ( is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' ) ) : ?>
            <div class="plume-footer-widgets">
                <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
                    <div><?php dynamic_sidebar( 'footer-1' ); ?></div>
                <?php endif; ?>
                <?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
                    <div><?php dynamic_sidebar( 'footer-2' ); ?></div>
                <?php endif; ?>
                <?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
                    <div><?php dynamic_sidebar( 'footer-3' ); ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php
        $socials = array(
            'plume_social_facebook'  => array( 'Facebook', '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>' ),
            'plume_social_instagram' => array( 'Instagram', '<rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>' ),
            'plume_social_x'         => array( 'X', '<path d="M4 4l11.733 16h4.267l-11.733-16z"/><path d="M4 20l6.768-6.768m2.46-2.46L20 4"/>' ),
            'plume_social_linkedin'  => array( 'LinkedIn', '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/>' ),
            'plume_social_youtube'   => array( 'YouTube', '<path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19.1c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.43z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/>' ),
            'plume_social_tiktok'    => array( 'TikTok', '<path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/>' ),
        );
        $has_social = false;
        foreach ( $socials as $id => $data ) {
            if ( get_theme_mod( $id ) ) { $has_social = true; break; }
        }
        if ( $has_social ) : ?>
            <div class="plume-footer-social">
                <?php foreach ( $socials as $id => $data ) :
                    $url = get_theme_mod( $id );
                    if ( ! empty( $url ) ) : ?>
                        <a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $data[0] ); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?php echo $data[1]; ?></svg>
                        </a>
                    <?php endif;
                endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="plume-footer-bottom">
            <p>&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>.
            <?php echo get_theme_mod( 'plume_footer_text', __( 'Tous droits réservés.', 'plume' ) ); ?></p>
        </div>
    </div>
</footer>

<?php if ( get_theme_mod( 'plume_back_to_top', true ) ) : ?>
    <button id="plume-back-to-top" class="plume-back-to-top" aria-label="<?php esc_attr_e( 'Retour en haut', 'plume' ); ?>">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
    </button>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>

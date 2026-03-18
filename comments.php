<?php
if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="plume-comments">
    <?php if ( have_comments() ) : ?>
        <h2>
            <?php
            $count = get_comments_number();
            printf(
                _n( '%s commentaire', '%s commentaires', $count, 'plume' ),
                number_format_i18n( $count )
            );
            ?>
        </h2>

        <ol class="comment-list">
            <?php
            wp_list_comments( array(
                'style'      => 'ol',
                'short_ping' => true,
                'avatar_size' => 40,
            ) );
            ?>
        </ol>

        <?php the_comments_navigation(); ?>

    <?php endif; ?>

    <?php comment_form(); ?>
</div>

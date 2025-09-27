<?php
/**
 * The template for displaying comments
 */

if (post_password_required()) {
    return;
}
?>

<div id="comments" class="comments-area">
    <?php if (have_comments()) : ?>
        <h2 class="comments-title">
            <?php
            $comment_count = get_comments_number();
            if ('1' === $comment_count) {
                printf(
                    esc_html__('One thought on &ldquo;%1$s&rdquo;', 'store-mart'),
                    '<span>' . get_the_title() . '</span>'
                );
            } else {
                printf(
                    esc_html(_nx(
                        '%1$s thought on &ldquo;%2$s&rdquo;',
                        '%1$s thoughts on &ldquo;%2$s&rdquo;',
                        $comment_count,
                        'comments title',
                        'store-mart'
                    )),
                    number_format_i18n($comment_count),
                    '<span>' . get_the_title() . '</span>'
                );
            }
            ?>
        </h2>

        <?php the_comments_navigation(); ?>

        <ol class="comment-list">
            <?php
            wp_list_comments(array(
                'style'      => 'ol',
                'short_ping' => true,
                'callback'   => 'storemart_comment_callback',
            ));
            ?>
        </ol>

        <?php
        the_comments_navigation();

        if (!comments_open()) :
            ?>
            <p class="no-comments"><?php esc_html_e('Comments are closed.', 'store-mart'); ?></p>
            <?php
        endif;

    endif;

    comment_form(array(
        'title_reply_before' => '<h3 id="reply-title" class="comment-reply-title">',
        'title_reply_after'  => '</h3>',
        'class_form'         => 'comment-form',
        'class_submit'       => 'btn submit',
        'fields' => array(
            'author' => '<p class="comment-form-author">' .
                        '<label for="author">' . __('Name', 'store-mart') .
                        (get_option('require_name_email') ? ' <span class="required">*</span>' : '') .
                        '</label>' .
                        '<input id="author" name="author" type="text" value="' . esc_attr($commenter['comment_author']) . '" size="30"' .
                        ($req ? ' aria-required="true" required' : '') . ' /></p>',

            'email'  => '<p class="comment-form-email">' .
                        '<label for="email">' . __('Email', 'store-mart') .
                        (get_option('require_name_email') ? ' <span class="required">*</span>' : '') .
                        '</label>' .
                        '<input id="email" name="email" type="email" value="' . esc_attr($commenter['comment_author_email']) . '" size="30"' .
                        ($req ? ' aria-required="true" required' : '') . ' /></p>',

            'url'    => '<p class="comment-form-url">' .
                        '<label for="url">' . __('Website', 'store-mart') . '</label>' .
                        '<input id="url" name="url" type="url" value="' . esc_attr($commenter['comment_author_url']) . '" size="30" /></p>',
        ),
        'comment_field' => '<p class="comment-form-comment">' .
                          '<label for="comment">' . __('Comment', 'store-mart') . ' <span class="required">*</span></label>' .
                          '<textarea id="comment" name="comment" cols="45" rows="8" aria-required="true" required></textarea></p>',
    ));
    ?>
</div>
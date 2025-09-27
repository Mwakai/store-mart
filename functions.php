<?php

function storemart_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'script',
        'style',
    ));
    add_theme_support('custom-logo');
    add_theme_support('automatic-feed-links');

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'store-mart'),
        'footer' => __('Footer Menu', 'store-mart'),
    ));
}
add_action('after_setup_theme', 'storemart_theme_setup');

function storemart_scripts_styles() {
    wp_enqueue_style('storemart-style', get_stylesheet_uri(), array(), '1.0.0');
    wp_enqueue_script('storemart-script', get_template_directory_uri() . '/js/main.js', array('jquery'), '1.0.0', true);

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'storemart_scripts_styles');

function storemart_widgets_init() {
    register_sidebar(array(
        'name'          => __('Primary Sidebar', 'store-mart'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here to appear in your sidebar.', 'store-mart'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => __('Footer Widgets', 'store-mart'),
        'id'            => 'footer-1',
        'description'   => __('Add widgets here to appear in your footer.', 'store-mart'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'storemart_widgets_init');

function storemart_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'storemart_excerpt_length', 999);

function storemart_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'storemart_excerpt_more');

function storemart_comment_callback($comment, $args, $depth) {
    if ('div' === $args['style']) {
        $tag       = 'div';
        $add_below = 'comment';
    } else {
        $tag       = 'li';
        $add_below = 'div-comment';
    }
    ?>
<<?php echo $tag; ?> <?php comment_class(empty($args['has_children']) ? '' : 'parent'); ?>
    id="comment-<?php comment_ID() ?>">
    <?php if ('div' != $args['style']) : ?>
    <div id="div-comment-<?php comment_ID() ?>" class="comment-body">
        <?php endif; ?>

        <div class="comment-author vcard">
            <?php if ($args['avatar_size'] != 0) echo get_avatar($comment, $args['avatar_size']); ?>
            <div class="comment-metadata">
                <?php printf(__('<cite class="fn">%s</cite>', 'store-mart'), get_comment_author_link()); ?>
                <a href="<?php echo htmlspecialchars(get_comment_link($comment->comment_ID)); ?>">
                    <time datetime="<?php comment_time('c'); ?>">
                        <?php printf(__('%1$s at %2$s', 'store-mart'), get_comment_date(), get_comment_time()); ?>
                    </time>
                </a>
                <?php edit_comment_link(__('Edit', 'store-mart'), '  ', ''); ?>
            </div>
        </div>

        <?php if ($comment->comment_approved == '0') : ?>
        <em class="comment-awaiting-moderation"><?php _e('Your comment is awaiting moderation.', 'store-mart'); ?></em>
        <br />
        <?php endif; ?>

        <div class="comment-content">
            <?php comment_text(); ?>
        </div>

        <div class="reply">
            <?php comment_reply_link(array_merge($args, array('add_below' => $add_below, 'depth' => $depth, 'max_depth' => $args['max_depth']))); ?>
        </div>

        <?php if ('div' != $args['style']) : ?>
    </div>
    <?php endif; ?>
    <?php
}

?>
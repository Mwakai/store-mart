<?php get_header(); ?>

<main id="primary" class="site-main">
    <div class="container">
        <div class="content-area">
            <section class="error-404 not-found">
                <header class="page-header">
                    <h1 class="page-title"><?php _e('Oops! That page can&rsquo;t be found.', 'store-mart'); ?></h1>
                </header>

                <div class="page-content">
                    <div class="error-content">
                        <div class="error-number">
                            <span>404</span>
                        </div>

                        <div class="error-message">
                            <p><?php _e('It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'store-mart'); ?></p>
                        </div>
                    </div>

                    <div class="error-search">
                        <h3><?php _e('Search for:', 'store-mart'); ?></h3>
                        <?php get_search_form(); ?>
                    </div>

                    <div class="error-suggestions">
                        <div class="recent-posts">
                            <h3><?php _e('Recent Posts', 'store-mart'); ?></h3>
                            <ul>
                                <?php
                                $recent_posts = wp_get_recent_posts(array(
                                    'numberposts' => 5,
                                    'post_status' => 'publish'
                                ));
                                foreach($recent_posts as $post) : ?>
                                    <li>
                                        <a href="<?php echo get_permalink($post['ID']); ?>">
                                            <?php echo $post['post_title']; ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <div class="popular-categories">
                            <h3><?php _e('Popular Categories', 'store-mart'); ?></h3>
                            <ul>
                                <?php
                                $categories = get_categories(array(
                                    'orderby' => 'count',
                                    'order'   => 'DESC',
                                    'number'  => 5
                                ));
                                foreach($categories as $category) : ?>
                                    <li>
                                        <a href="<?php echo get_category_link($category->term_id); ?>">
                                            <?php echo $category->name; ?> (<?php echo $category->count; ?>)
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <div class="tag-cloud">
                            <h3><?php _e('Popular Tags', 'store-mart'); ?></h3>
                            <?php wp_tag_cloud(array(
                                'smallest' => 0.8,
                                'largest'  => 1.2,
                                'unit'     => 'rem',
                                'number'   => 20
                            )); ?>
                        </div>
                    </div>

                    <div class="home-link">
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn">
                            <?php _e('Back to Home', 'store-mart'); ?>
                        </a>
                    </div>
                </div>
            </section>
        </div>

        <?php get_sidebar(); ?>
    </div>
</main>

<?php get_footer(); ?>
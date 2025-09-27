<?php get_header(); ?>

<main id="primary" class="site-main">
    <div class="container">
        <div class="content-area">
            <header class="page-header">
                <h1 class="page-title">
                    <?php
                    printf(
                        esc_html__('Search Results for: %s', 'store-mart'),
                        '<span class="search-term">' . get_search_query() . '</span>'
                    );
                    ?>
                </h1>
            </header>

            <?php if (have_posts()) : ?>
                <div class="search-results">
                    <?php while (have_posts()) : the_post(); ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class('search-result'); ?>>
                            <header class="entry-header">
                                <?php the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>'); ?>

                                <div class="entry-meta">
                                    <span class="post-type">
                                        <?php echo esc_html(get_post_type_object(get_post_type())->labels->singular_name); ?>
                                    </span>

                                    <span class="posted-on">
                                        <time datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>">
                                            <?php echo esc_html(get_the_date()); ?>
                                        </time>
                                    </span>

                                    <?php if ('post' === get_post_type()) : ?>
                                        <span class="byline">
                                            <?php _e('by', 'store-mart'); ?>
                                            <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
                                                <?php echo esc_html(get_the_author()); ?>
                                            </a>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </header>

                            <div class="entry-summary">
                                <?php the_excerpt(); ?>
                            </div>

                            <footer class="entry-footer">
                                <a href="<?php the_permalink(); ?>" class="read-more btn">
                                    <?php _e('Read More', 'store-mart'); ?>
                                </a>
                            </footer>
                        </article>
                    <?php endwhile; ?>
                </div>

                <?php
                the_posts_pagination(array(
                    'mid_size'  => 2,
                    'prev_text' => __('Previous', 'store-mart'),
                    'next_text' => __('Next', 'store-mart'),
                ));
                ?>

            <?php else : ?>
                <section class="no-results not-found">
                    <header class="page-header">
                        <h1 class="page-title"><?php _e('Nothing Found', 'store-mart'); ?></h1>
                    </header>

                    <div class="page-content">
                        <p>
                            <?php
                            printf(
                                esc_html__('Sorry, but nothing matched your search terms "%s". Please try again with some different keywords.', 'store-mart'),
                                '<strong>' . get_search_query() . '</strong>'
                            );
                            ?>
                        </p>

                        <?php get_search_form(); ?>

                        <div class="search-suggestions">
                            <h3><?php _e('Search Suggestions:', 'store-mart'); ?></h3>
                            <ul>
                                <li><?php _e('Check your spelling', 'store-mart'); ?></li>
                                <li><?php _e('Try more general keywords', 'store-mart'); ?></li>
                                <li><?php _e('Try different keywords', 'store-mart'); ?></li>
                                <li><?php _e('Try fewer keywords', 'store-mart'); ?></li>
                            </ul>
                        </div>
                    </div>
                </section>
            <?php endif; ?>
        </div>

        <?php get_sidebar(); ?>
    </div>
</main>

<?php get_footer(); ?>
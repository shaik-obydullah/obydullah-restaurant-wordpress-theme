<?php
/**
 * Page Template
 * Displays a single page with title, content, and sidebar.
 */

get_header(); ?>

<main id="primary" class="site-main page-default">
    <div class="page-default__container">
        <div class="page-default__content-area">
            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            <article id="page-<?php the_ID(); ?>" <?php post_class('page-default__article'); ?>>
                <header class="page-default__header">
                    <h1 class="page-default__title">
                        <?php the_title(); ?>
                    </h1>
                </header>
                <div class="page-default__content entry-content">
                    <?php the_content(); ?>
                    <?php
                    wp_link_pages( array(
                        'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'obydullah-restaurant' ),
                        'after'  => '</div>',
                    ) );
                    ?>
                </div>
            </article>
            <?php endwhile; else : ?>
            <p class="page-default__empty">
                <?php esc_html_e('No content found.', 'obydullah-restaurant'); ?>
            </p>
            <?php endif; ?>
        </div>
        <aside class="page-default__sidebar">
            <?php if ( is_active_sidebar('obirc-sidebar-1') ) : ?>
            <?php dynamic_sidebar('obirc-sidebar-1'); ?>
            <?php endif; ?>
        </aside>
    </div>
</main>
<?php get_footer(); ?>
<?php
/**
 * Home Template (Blog Posts Index)
 * Displayed when "Your latest posts" is selected in Settings → Reading,
 * or as the blog page when a static front page is set.
 */

get_header();
?>

<main id="primary" class="site-main blog-index">
    <div class="container">
        <?php if ( have_posts() ) : ?>

        <header class="page-header">
            <h1 class="page-title"><?php esc_html_e( 'Latest Posts', 'obydullah-restaurant' ); ?></h1>
        </header>

        <?php while ( have_posts() ) : the_post(); ?>

        <?php get_template_part( 'template-parts/content', get_post_type() ); ?>

        <?php endwhile; ?>

        <?php
            the_posts_pagination( array(
                'mid_size'  => 2,
                'prev_text' => __( '&laquo; Previous', 'obydullah-restaurant' ),
                'next_text' => __( 'Next &raquo;', 'obydullah-restaurant' ),
            ) );
        ?>

        <?php else : ?>

        <p><?php esc_html_e( 'No posts found.', 'obydullah-restaurant' ); ?></p>

        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>

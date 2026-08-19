<?php
get_header();

if ( 'page' === get_option( 'show_on_front' ) ) :

    if ( have_posts() ) :
        while ( have_posts() ) :
            the_post();
?>
<main id="primary" class="site-main">
    <div class="container">
        <article id="page-<?php the_ID(); ?>" <?php post_class( 'page-default__article' ); ?>>
            <?php if ( has_post_thumbnail() ) : ?>
            <div class="single-post__thumbnail">
                <?php the_post_thumbnail( 'large' ); ?>
            </div>
            <?php endif; ?>
            <header class="page-default__header">
                <h1 class="page-default__title"><?php the_title(); ?></h1>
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
    </div>
</main>
<?php
        endwhile;
    endif;

else :

    if ( defined( 'OBIRC_VERSION' ) ) :
?>
<main id="primary" class="site-main">
    <?php get_template_part( 'template-parts/hero', 'section' ); ?>
    <?php get_template_part( 'template-parts/chef', 'special' ); ?>
    <?php get_template_part( 'template-parts/our', 'menu' ); ?>
    <?php get_template_part( 'template-parts/testimonials' ); ?>
</main>
<?php
    else :
?>
<main id="primary" class="site-main">
    <?php get_template_part( 'template-parts/blog', 'posts' ); ?>
</main>
<?php
    endif;

endif;

get_footer();

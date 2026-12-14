<?php
/**
 * Obydullah Restaurant functions and definitions.
 *
 * @package Obydullah_Restaurant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'OBYDULLAH_RESTAURANT_VERSION', '1.0.0' );

/**
 * Sets up theme defaults and registers support for WordPress features.
 */
function obydullah_restaurant_setup() {
	load_theme_textdomain( 'obydullah-restaurant', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'html5', array( 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'search-form' ) );

	add_editor_style( 'assets/css/main.css' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'obydullah-restaurant' ),
			'footer'  => __( 'Footer Menu', 'obydullah-restaurant' ),
		)
	);
}
add_action( 'after_setup_theme', 'obydullah_restaurant_setup' );

/**
 * Enqueue scripts and styles.
 */
function obydullah_restaurant_scripts() {
	wp_enqueue_style(
		'obydullah-restaurant-style',
		get_stylesheet_uri(),
		array(),
		OBYDULLAH_RESTAURANT_VERSION
	);

	wp_enqueue_style(
		'obydullah-restaurant-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'obydullah-restaurant-style' ),
		OBYDULLAH_RESTAURANT_VERSION
	);

	wp_enqueue_script(
		'obydullah-restaurant-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		OBYDULLAH_RESTAURANT_VERSION,
		true
	);

	wp_localize_script(
		'obydullah-restaurant-main',
		'obydullahRestaurant',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'obirc_booking_nonce' ),
			'i18n'    => array(
				'sending' => __( 'Sending...', 'obydullah-restaurant' ),
				'error'   => __( 'Something went wrong. Please try again.', 'obydullah-restaurant' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'obydullah_restaurant_scripts' );

/**
 * Recommend the companion plugin.
 */
function obydullah_restaurant_plugin_notice() {
	if ( ! current_user_can( 'install_plugins' ) || defined( 'OBIRC_VERSION' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( $screen && 'themes' !== $screen->id ) {
		return;
	}
	?>
	<div class="notice notice-info is-dismissible">
		<p>
			<?php
			printf(
				/* translators: %s: plugin name */
				esc_html__( 'The %s plugin is recommended to unlock restaurant data features (hero, menu, reservations, etc.). The theme works without it.', 'obydullah-restaurant' ),
				'<strong>' . esc_html__( 'Obydullah Restaurant Core', 'obydullah-restaurant' ) . '</strong>'
			);
			?>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'obydullah_restaurant_plugin_notice' );

/**
 * Helper: check if companion plugin is active.
 */
function obydullah_restaurant_has_core() {
	return defined( 'OBIRC_VERSION' );
}

/**
 * Helper: get a single published post for a CPT.
 */
function obydullah_restaurant_get_single( $post_type ) {
	$posts = get_posts(
		array(
			'post_type'      => $post_type,
			'posts_per_page' => 1,
			'post_status'    => 'publish',
			'no_found_rows'  => true,
		)
	);
	return ! empty( $posts ) ? $posts[0] : null;
}

/**
 * Helper: get meta with default.
 */
function obydullah_restaurant_meta( $post_id, $key, $default = '' ) {
	$value = get_post_meta( $post_id, $key, true );
	return ( '' === $value || null === $value ) ? $default : $value;
}

/**
 * Limit primary nav items to keep the header layout stable.
 */
function obydullah_restaurant_limit_primary_menu_items( $items, $args ) {
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $items;
	}

	$top_level = array();
	foreach ( $items as $item ) {
		if ( empty( $item->menu_item_parent ) ) {
			$top_level[] = $item;
		}
	}
	if ( count( $top_level ) <= 10 ) {
		return $items;
	}

	$allowed_ids = array();
	$count       = 0;
	foreach ( $items as $item ) {
		if ( empty( $item->menu_item_parent ) ) {
			$count++;
			if ( $count > 10 ) {
				continue;
			}
		}
		if ( ! empty( $item->menu_item_parent ) && ! in_array( (int) $item->menu_item_parent, $allowed_ids, true ) ) {
			continue;
		}
		$allowed_ids[] = (int) $item->ID;
	}

	$filtered = array();
	foreach ( $items as $item ) {
		if ( in_array( (int) $item->ID, $allowed_ids, true ) ) {
			$filtered[] = $item;
		}
	}

	$more                    = new stdClass();
	$more->ID                = 0;
	$more->db_id             = 0;
	$more->menu_item_parent  = '0';
	$more->object_id         = 0;
	$more->object            = 'custom';
	$more->type              = 'custom';
	$more->type_label        = '';
	$more->title             = '...';
	$more->url               = '#';
	$more->target            = '';
	$more->attr_title        = '';
	$more->description       = '';
	$more->classes           = array( 'menu-item-more' );
	$more->xfn               = '';
	$more->menu_order        = 9999;
	$filtered[]              = $more;

	return $filtered;
}
add_filter( 'wp_nav_menu_objects', 'obydullah_restaurant_limit_primary_menu_items', 20, 2 );

/**
 * Limit navigation block items in header (FSE) to 10 + "...".
 */
function obydullah_restaurant_limit_block_navigation( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'core/navigation' !== $block['blockName'] ) {
		return $block_content;
	}
	if ( strpos( $block_content, 'wp-block-navigation' ) === false ) {
		return $block_content;
	}

	// Count top-level navigation items.
	if ( ! preg_match_all( '/<li\b[^>]*class="[^"]*\bwp-block-navigation-item\b[^"]*"[^>]*>.*?<\/li>/s', $block_content, $matches ) ) {
		return $block_content;
	}
	if ( count( $matches[0] ) <= 10 ) {
		return $block_content;
	}

	$items      = $matches[0];
	$kept       = array_slice( $items, 0, 10 );
	$overflow   = array_slice( $items, 10 );
	$more_item  = '<li class="wp-block-navigation-item menu-item-more"><span class="wp-block-navigation-item__content">...</span></li>';
	$replaced   = $block_content;

	foreach ( $overflow as $item ) {
		$replaced = str_replace( $item, '', $replaced );
	}
	// Insert "..." after the 10th item.
	$last_kept = $kept[9];
	$replaced  = str_replace( $last_kept, $last_kept . $more_item, $replaced );

	return $replaced;
}
add_filter( 'render_block', 'obydullah_restaurant_limit_block_navigation', 10, 2 );

require_once get_template_directory() . '/inc/blocks.php';

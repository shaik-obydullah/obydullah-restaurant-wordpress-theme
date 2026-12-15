<?php
/**
 * Dynamic blocks for Obydullah Restaurant.
 *
 * @package Obydullah_Restaurant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render dynamic theme sections via block placeholders.
 */
function obydullah_restaurant_render_dynamic_sections( $block_content, $block ) {
	if ( empty( $block['attrs']['className'] ) ) {
		return $block_content;
	}
	$class = $block['attrs']['className'];
	$map   = array(
		'or-dynamic-hero'         => 'obydullah_restaurant_render_hero_block',
		'or-dynamic-chef-special' => 'obydullah_restaurant_render_chef_special_block',
		'or-dynamic-menu'         => 'obydullah_restaurant_render_menu_block',
		'or-dynamic-testimonials' => 'obydullah_restaurant_render_testimonials_block',
		'or-dynamic-reservation'  => 'obydullah_restaurant_render_reservation_block',
		'or-dynamic-about'        => 'obydullah_restaurant_render_about_block',
		'or-dynamic-contact'      => 'obydullah_restaurant_render_contact_block',
		'or-dynamic-footer'       => 'obydullah_restaurant_render_footer_block',
	);
	foreach ( $map as $needle => $callback ) {
		if ( strpos( $class, $needle ) !== false && function_exists( $callback ) ) {
			return call_user_func( $callback );
		}
	}
	return $block_content;
}
add_filter( 'render_block', 'obydullah_restaurant_render_dynamic_sections', 10, 2 );

function obydullah_restaurant_render_hero_block() {
	$or_has_core    = obydullah_restaurant_has_core();
	$or_hero_slides = array();
	if ( $or_has_core ) {
		$or_hero_slides = get_posts( array(
			'post_type'      => 'obirc_hero_slide',
			'posts_per_page' => 1,
			'post_status'    => 'publish',
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			'no_found_rows'  => true,
		) );
	}
	$or_hero          = ! empty( $or_hero_slides ) ? $or_hero_slides[0] : null;
	$or_hero_subtitle = $or_hero ? obydullah_restaurant_meta( $or_hero->ID, 'obirc_subtitle', '' ) : '';
	$or_hero_image    = $or_hero ? get_the_post_thumbnail_url( $or_hero->ID, 'full' ) : '';
	$or_title         = $or_hero ? get_the_title( $or_hero ) : get_bloginfo( 'name' );
	$or_tagline       = $or_hero_subtitle ? $or_hero_subtitle : ( get_bloginfo( 'description', 'display' ) ? get_bloginfo( 'description', 'display' ) : __( 'A memorable dining experience, crafted with care.', 'obydullah-restaurant' ) );
	$style            = $or_hero_image ? ' style="background-image:url(' . esc_url( $or_hero_image ) . ');"' : '';

	ob_start();
	?>
	<section class="or-hero or-hero--static" aria-label="<?php esc_attr_e( 'Hero', 'obydullah-restaurant' ); ?>">
		<div class="or-hero__slide"<?php echo $style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<div class="or-hero__content">
				<p class="or-kicker or-hero__kicker"><?php esc_html_e( 'Welcome', 'obydullah-restaurant' ); ?></p>
				<h1 class="or-hero__title"><?php echo esc_html( $or_title ); ?></h1>
				<p class="or-hero__subtitle"><?php echo esc_html( $or_tagline ); ?></p>
				<div class="or-hero__actions">
					<a class="or-btn" href="#reservation"><?php esc_html_e( 'Book a Table', 'obydullah-restaurant' ); ?></a>
					<a class="or-btn or-btn--outline" href="#menu"><?php esc_html_e( 'View Menu', 'obydullah-restaurant' ); ?></a>
				</div>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

function obydullah_restaurant_render_chef_special_block() {
	if ( ! obydullah_restaurant_has_core() ) {
		return '';
	}
	$or_chef = obydullah_restaurant_get_single( 'obirc_chef_special' );
	if ( ! $or_chef ) {
		return '';
	}
	$subtitle = obydullah_restaurant_meta( $or_chef->ID, 'obirc_subtitle', '' );
	$body     = obydullah_restaurant_meta( $or_chef->ID, 'obirc_body', '' );
	ob_start();
	?>
	<section class="or-section" id="chef-special">
		<div class="or-container">
			<div class="or-chef">
				<div class="or-chef__image">
					<?php if ( has_post_thumbnail( $or_chef->ID ) ) : ?>
						<?php echo get_the_post_thumbnail( $or_chef->ID, 'large' ); ?>
					<?php else : ?>
						<div class="or-chef__image--placeholder" aria-hidden="true"></div>
					<?php endif; ?>
				</div>
				<div class="or-chef__body">
					<p class="or-kicker"><?php esc_html_e( "Chef's Special", 'obydullah-restaurant' ); ?></p>
					<h2 class="or-section-title"><?php echo esc_html( get_the_title( $or_chef ) ); ?></h2>
					<?php if ( $subtitle ) : ?><p><strong><?php echo esc_html( $subtitle ); ?></strong></p><?php endif; ?>
					<?php if ( $body ) : ?><p><?php echo nl2br( esc_html( $body ) ); ?></p><?php endif; ?>
					<p><a class="or-btn or-btn--outline-dark" href="#reservation"><?php esc_html_e( 'Reserve a Table', 'obydullah-restaurant' ); ?></a></p>
				</div>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

function obydullah_restaurant_render_menu_block() {
	$or_has_core      = obydullah_restaurant_has_core();
	$or_menu_area     = $or_has_core ? obydullah_restaurant_get_single( 'obirc_menu_area' ) : null;
	$or_menu_title    = $or_menu_area ? get_the_title( $or_menu_area ) : __( 'Our Menu', 'obydullah-restaurant' );
	$or_menu_subtitle = $or_menu_area ? obydullah_restaurant_meta( $or_menu_area->ID, 'obirc_menu_area_subtitle', '' ) : __( 'Fresh ingredients, thoughtfully prepared.', 'obydullah-restaurant' );
	$or_menu_terms    = array();
	$or_menu_items    = array();
	if ( $or_has_core && taxonomy_exists( 'obirc_menu_category' ) ) {
		$or_menu_terms = get_terms( array( 'taxonomy' => 'obirc_menu_category', 'hide_empty' => true, 'orderby' => 'name', 'order' => 'ASC' ) );
		if ( is_wp_error( $or_menu_terms ) ) {
			$or_menu_terms = array();
		}
	}
	if ( $or_has_core ) {
		$or_menu_items = get_posts( array(
			'post_type'      => 'obirc_menu_item',
			'posts_per_page' => 50,
			'post_status'    => 'publish',
			'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
			'no_found_rows'  => true,
		) );
	}

	ob_start();
	?>
	<section class="or-section or-section--alt" id="menu">
		<div class="or-container">
			<div class="or-section__header">
				<p class="or-kicker"><?php esc_html_e( 'Discover', 'obydullah-restaurant' ); ?></p>
				<h2 class="or-section-title"><?php echo esc_html( $or_menu_title ); ?></h2>
				<?php if ( $or_menu_subtitle ) : ?><p class="or-section-subtitle"><?php echo esc_html( $or_menu_subtitle ); ?></p><?php endif; ?>
			</div>
			<?php if ( ! empty( $or_menu_items ) ) : ?>
				<?php if ( ! empty( $or_menu_terms ) ) : ?>
					<div class="or-menu-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Menu categories', 'obydullah-restaurant' ); ?>">
						<button class="or-menu-tab is-active" type="button" role="tab" aria-selected="true" data-target="all"><?php esc_html_e( 'All', 'obydullah-restaurant' ); ?></button>
						<?php foreach ( $or_menu_terms as $or_term ) : ?>
							<button class="or-menu-tab" type="button" role="tab" aria-selected="false" data-target="<?php echo esc_attr( 'term-' . $or_term->term_id ); ?>"><?php echo esc_html( $or_term->name ); ?></button>
						<?php endforeach; ?>
					</div>
					<div class="or-menu-panel is-active" data-panel="all">
						<div class="or-menu-list">
							<?php foreach ( $or_menu_items as $or_item ) : echo obydullah_restaurant_render_menu_item( $or_item ); endforeach; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
					</div>
					<?php foreach ( $or_menu_terms as $or_term ) : ?>
						<div class="or-menu-panel" data-panel="<?php echo esc_attr( 'term-' . $or_term->term_id ); ?>">
							<div class="or-menu-list">
								<?php
								$term_items = get_posts( array(
									'post_type'      => 'obirc_menu_item',
									'posts_per_page' => 50,
									'post_status'    => 'publish',
									'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
									'no_found_rows'  => true,
									'tax_query'      => array( array( 'taxonomy' => 'obirc_menu_category', 'field' => 'term_id', 'terms' => $or_term->term_id ) ),
								) );
								foreach ( $term_items as $or_item ) { echo obydullah_restaurant_render_menu_item( $or_item ); } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								?>
							</div>
						</div>
					<?php endforeach; ?>
				<?php else : ?>
					<div class="or-menu-list">
						<?php foreach ( $or_menu_items as $or_item ) : echo obydullah_restaurant_render_menu_item( $or_item ); endforeach; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				<?php endif; ?>
			<?php else : ?>
				<p class="or-empty-note"><?php esc_html_e( 'No menu items to display yet. Add menu items to show them here.', 'obydullah-restaurant' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

function obydullah_restaurant_render_menu_item( $or_item ) {
	$sub   = obydullah_restaurant_meta( $or_item->ID, 'obirc_menu_subtitle', '' );
	$price = obydullah_restaurant_meta( $or_item->ID, 'obirc_menu_price', '' );
	ob_start();
	?>
	<div class="or-menu-item">
		<?php if ( has_post_thumbnail( $or_item->ID ) ) : ?><div class="or-menu-item__image"><?php echo get_the_post_thumbnail( $or_item->ID, 'thumbnail' ); ?></div><?php endif; ?>
		<div class="or-menu-item__content">
			<div class="or-menu-item__top">
				<h3 class="or-menu-item__title"><?php echo esc_html( get_the_title( $or_item ) ); ?></h3>
				<span class="or-menu-item__line" aria-hidden="true"></span>
				<?php if ( $price ) : ?><span class="or-menu-item__price"><?php echo esc_html( $price ); ?></span><?php endif; ?>
			</div>
			<?php if ( $sub ) : ?><p class="or-menu-item__desc"><?php echo esc_html( $sub ); ?></p><?php endif; ?>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

function obydullah_restaurant_render_testimonials_block() {
	$or_has_core = obydullah_restaurant_has_core();
	$or_area     = $or_has_core ? obydullah_restaurant_get_single( 'obirc_testi_area' ) : null;
	$title       = $or_area ? get_the_title( $or_area ) : __( 'What Our Guests Say', 'obydullah-restaurant' );
	$items       = array();
	if ( $or_has_core ) {
		$items = get_posts( array( 'post_type' => 'obirc_testimonial', 'posts_per_page' => 6, 'post_status' => 'publish', 'orderby' => 'date', 'order' => 'DESC', 'no_found_rows' => true ) );
	}
	ob_start();
	?>
	<section class="or-section" id="testimonials">
		<div class="or-container">
			<div class="or-section__header">
				<p class="or-kicker"><?php esc_html_e( 'Testimonials', 'obydullah-restaurant' ); ?></p>
				<h2 class="or-section-title"><?php echo esc_html( $title ); ?></h2>
			</div>
			<?php if ( ! empty( $items ) ) : ?>
				<div class="or-testimonials">
					<?php foreach ( $items as $t ) : ?>
						<?php $quote = obydullah_restaurant_meta( $t->ID, 'obirc_testimonial_quote', '' ); $role = obydullah_restaurant_meta( $t->ID, 'obirc_testimonial_role', '' ); ?>
						<article class="or-testimonial">
							<blockquote class="or-testimonial__quote"><?php echo esc_html( $quote ); ?></blockquote>
							<p class="or-testimonial__name"><?php echo esc_html( get_the_title( $t ) ); ?></p>
							<?php if ( $role ) : ?><p class="or-testimonial__role"><?php echo esc_html( $role ); ?></p><?php endif; ?>
						</article>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<p class="or-empty-note"><?php esc_html_e( 'No testimonials to display yet.', 'obydullah-restaurant' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

function obydullah_restaurant_render_reservation_block() {
	$or_has_core = obydullah_restaurant_has_core();
	$hours_post  = $or_has_core ? obydullah_restaurant_get_single( 'obirc_opening_hours' ) : null;
	$hours       = $hours_post ? get_post_meta( $hours_post->ID, 'obirc_opening_hours', true ) : array();
	$note        = $hours_post ? obydullah_restaurant_meta( $hours_post->ID, 'obirc_opening_hours_note', '' ) : '';
	if ( ! is_array( $hours ) ) {
		$hours = array();
	}
	ob_start();
	?>
	<section class="or-section or-section--alt" id="reservation">
		<div class="or-container">
			<div class="or-section__header">
				<p class="or-kicker"><?php esc_html_e( 'Reservations', 'obydullah-restaurant' ); ?></p>
				<h2 class="or-section-title"><?php esc_html_e( 'Book a Table', 'obydullah-restaurant' ); ?></h2>
				<p class="or-section-subtitle"><?php esc_html_e( 'Reserve your table and we’ll confirm your booking shortly.', 'obydullah-restaurant' ); ?></p>
			</div>
			<div class="or-booking-wrap">
				<div class="or-hours-card">
					<h3><?php esc_html_e( 'Opening Hours', 'obydullah-restaurant' ); ?></h3>
					<?php if ( ! empty( $hours ) ) : ?>
						<ul class="or-hours-list">
							<?php foreach ( $hours as $hour ) : $day = isset( $hour['day'] ) ? $hour['day'] : ''; $time = isset( $hour['time'] ) ? $hour['time'] : ''; if ( ! $day && ! $time ) { continue; } ?>
								<li><span class="or-hours-list__day"><?php echo esc_html( $day ); ?></span><span class="or-hours-list__time"><?php echo esc_html( $time ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					<?php else : ?>
						<p class="or-empty-note"><?php esc_html_e( 'Opening hours are not available yet.', 'obydullah-restaurant' ); ?></p>
					<?php endif; ?>
					<?php if ( $note ) : ?><p class="or-hours-note"><?php echo esc_html( $note ); ?></p><?php endif; ?>
				</div>
				<div class="or-booking-form">
					<h3><?php esc_html_e( 'Make a Reservation', 'obydullah-restaurant' ); ?></h3>
					<?php if ( $or_has_core ) : ?>
						<form id="or-booking-form" class="or-booking-form__form" novalidate>
							<div class="or-form-grid">
								<p class="or-form-field"><label for="or-booking-name"><?php esc_html_e( 'Name', 'obydullah-restaurant' ); ?></label><input type="text" id="or-booking-name" name="name" required autocomplete="name"></p>
								<p class="or-form-field"><label for="or-booking-email"><?php esc_html_e( 'Email', 'obydullah-restaurant' ); ?></label><input type="email" id="or-booking-email" name="email" required autocomplete="email"></p>
								<p class="or-form-field"><label for="or-booking-phone"><?php esc_html_e( 'Phone', 'obydullah-restaurant' ); ?></label><input type="tel" id="or-booking-phone" name="phone" required autocomplete="tel"></p>
								<p class="or-form-field"><label for="or-booking-party"><?php esc_html_e( 'Party Size', 'obydullah-restaurant' ); ?></label><input type="number" id="or-booking-party" name="party" min="1" value="2" required></p>
								<p class="or-form-field"><label for="or-booking-date"><?php esc_html_e( 'Date', 'obydullah-restaurant' ); ?></label><input type="date" id="or-booking-date" name="date" required></p>
								<p class="or-form-field"><label for="or-booking-time"><?php esc_html_e( 'Time', 'obydullah-restaurant' ); ?></label><input type="time" id="or-booking-time" name="time" required></p>
								<p class="or-form-field or-form-field--full"><label for="or-booking-notes"><?php esc_html_e( 'Notes (optional)', 'obydullah-restaurant' ); ?></label><textarea id="or-booking-notes" name="notes" rows="4"></textarea></p>
							</div>
							<p style="margin: 20px 0 0;"><button type="submit" class="or-btn"><?php esc_html_e( 'Request Reservation', 'obydullah-restaurant' ); ?></button></p>
							<div id="or-booking-message" class="or-form-message" aria-live="polite"></div>
						</form>
					<?php else : ?>
						<p><?php esc_html_e( 'Online reservations are available when the Obydullah Restaurant Core plugin is active. In the meantime, please contact us to book a table.', 'obydullah-restaurant' ); ?></p>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

function obydullah_restaurant_render_about_block() {
	$or_has_core = obydullah_restaurant_has_core();
	$about       = $or_has_core ? obydullah_restaurant_get_single( 'obirc_about_page' ) : null;
	$kicker      = $about ? obydullah_restaurant_meta( $about->ID, 'obirc_about_kicker', '' ) : '';
	$title       = $about ? obydullah_restaurant_meta( $about->ID, 'obirc_about_title', '' ) : '';
	$story       = $about ? obydullah_restaurant_meta( $about->ID, 'obirc_about_chef_story', '' ) : '';
	$phil        = $about ? obydullah_restaurant_meta( $about->ID, 'obirc_about_philosophy', '' ) : '';
	$slides      = $about ? get_post_meta( $about->ID, 'obirc_about_slides', true ) : array();
	if ( ! is_array( $slides ) ) { $slides = array(); }
	$has_content = $story || $phil || ! empty( $slides ) || $title || $kicker;

	if ( ! $has_content ) {
		// No plugin data: let the page's own content render via the template.
		return '';
	}

	ob_start();
	?>
	<section class="or-page-hero">
		<div class="or-container">
			<?php if ( $kicker ) : ?><p class="or-kicker or-hero__kicker"><?php echo esc_html( $kicker ); ?></p><?php endif; ?>
			<h1 class="or-page-hero__title"><?php echo esc_html( $title ? $title : get_the_title() ); ?></h1>
		</div>
	</section>
	<section class="or-section">
		<div class="or-container">
			<div class="or-about-story">
				<div class="or-about-story__content">
					<?php if ( $story ) : ?><div class="or-about-block"><p class="or-kicker"><?php esc_html_e( 'Our Story', 'obydullah-restaurant' ); ?></p><h2><?php esc_html_e( 'Chef’s Story', 'obydullah-restaurant' ); ?></h2><p><?php echo nl2br( esc_html( $story ) ); ?></p></div><?php endif; ?>
					<?php if ( $phil ) : ?><div class="or-about-block"><p class="or-kicker"><?php esc_html_e( 'Philosophy', 'obydullah-restaurant' ); ?></p><h2><?php esc_html_e( 'Our Philosophy', 'obydullah-restaurant' ); ?></h2><p><?php echo nl2br( esc_html( $phil ) ); ?></p></div><?php endif; ?>
					<?php if ( ! $story && ! $phil && has_post_thumbnail() === false && empty( $slides ) ) : ?><p class="or-empty-note"><?php esc_html_e( 'Add your About content to show it here.', 'obydullah-restaurant' ); ?></p><?php endif; ?>
				</div>
				<div class="or-about-story__image">
					<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'large' ); elseif ( ! empty( $slides[0]['image'] ) ) : ?><img src="<?php echo esc_url( $slides[0]['image'] ); ?>" alt="<?php echo esc_attr( $title ? $title : get_the_title() ); ?>"><?php else : ?><div class="or-chef__image--placeholder" aria-hidden="true"></div><?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<?php if ( ! empty( $slides ) ) : ?>
	<section class="or-section or-section--alt">
		<div class="or-container">
			<div class="or-section__header"><p class="or-kicker"><?php esc_html_e( 'Gallery', 'obydullah-restaurant' ); ?></p><h2 class="or-section-title"><?php esc_html_e( 'A Taste of Our Place', 'obydullah-restaurant' ); ?></h2></div>
			<div class="or-slider" data-or-slider>
				<?php foreach ( $slides as $i => $slide ) : $st = isset( $slide['title'] ) ? $slide['title'] : ''; $ss = isset( $slide['subtitle'] ) ? $slide['subtitle'] : ''; $si = isset( $slide['image'] ) ? $slide['image'] : ''; ?>
					<div class="or-slider__slide" data-or-slide="<?php echo esc_attr( $i ); ?>" style="<?php echo $si ? 'background-image:url(' . esc_url( $si ) . ');' : ''; ?><?php echo $i > 0 ? ' display:none;' : ''; ?>">
						<div class="or-slider__caption"><?php if ( $st ) : ?><h3><?php echo esc_html( $st ); ?></h3><?php endif; ?><?php if ( $ss ) : ?><p><?php echo esc_html( $ss ); ?></p><?php endif; ?></div>
					</div>
				<?php endforeach; ?>
			</div>
			<?php if ( count( $slides ) > 1 ) : ?><div class="or-slider__nav"><?php foreach ( $slides as $i => $slide ) : ?><button type="button" class="or-slider__dot <?php echo 0 === (int) $i ? 'is-active' : ''; ?>" data-or-slide-to="<?php echo esc_attr( $i ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Go to slide %d', 'obydullah-restaurant' ), (int) $i + 1 ) ); ?>"></button><?php endforeach; ?></div><?php endif; ?>
		</div>
	</section>
	<?php endif; ?>
	<?php
	return ob_get_clean();
}

function obydullah_restaurant_render_contact_block() {
	$or_has_core = obydullah_restaurant_has_core();
	$contact     = $or_has_core ? obydullah_restaurant_get_single( 'obirc_contact_page' ) : null;
	$address     = $contact ? obydullah_restaurant_meta( $contact->ID, 'obirc_contact_address', '' ) : '';
	$phone       = $contact ? obydullah_restaurant_meta( $contact->ID, 'obirc_contact_phone', '' ) : '';
	$email       = $contact ? obydullah_restaurant_meta( $contact->ID, 'obirc_contact_email', '' ) : '';
	$map         = $contact ? obydullah_restaurant_meta( $contact->ID, 'obirc_contact_map_embed', '' ) : '';
	$shortcode   = $contact ? obydullah_restaurant_meta( $contact->ID, 'obirc_contact_form_shortcode', '' ) : '';
	if ( ! $shortcode && $or_has_core && function_exists( 'obirc_get_first_cf7_shortcode' ) ) {
		$shortcode = obirc_get_first_cf7_shortcode();
	}
	ob_start();
	?>
	<section class="or-page-hero">
		<div class="or-container">
			<p class="or-kicker or-hero__kicker"><?php esc_html_e( 'Get in Touch', 'obydullah-restaurant' ); ?></p>
			<h1 class="or-page-hero__title"><?php the_title(); ?></h1>
		</div>
	</section>
	<section class="or-section">
		<div class="or-container">
			<div class="or-contact-grid">
				<div class="or-contact-card">
					<p class="or-kicker"><?php esc_html_e( 'Contact Details', 'obydullah-restaurant' ); ?></p>
					<h2><?php esc_html_e( 'Visit Us', 'obydullah-restaurant' ); ?></h2>
					<ul class="or-contact-list">
						<li><span class="or-contact-list__label"><?php esc_html_e( 'Address', 'obydullah-restaurant' ); ?></span><p class="or-contact-list__value"><?php echo $address ? nl2br( esc_html( $address ) ) : esc_html__( 'Contact details will appear here when available.', 'obydullah-restaurant' ); ?></p></li>
						<li><span class="or-contact-list__label"><?php esc_html_e( 'Phone', 'obydullah-restaurant' ); ?></span><p class="or-contact-list__value"><?php if ( $phone ) : ?><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a><?php else : ?>—<?php endif; ?></p></li>
						<li><span class="or-contact-list__label"><?php esc_html_e( 'Email', 'obydullah-restaurant' ); ?></span><p class="or-contact-list__value"><?php if ( $email ) : ?><a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a><?php else : ?>—<?php endif; ?></p></li>
					</ul>
				</div>
				<div class="or-contact-form-wrap">
					<p class="or-kicker"><?php esc_html_e( 'Message Us', 'obydullah-restaurant' ); ?></p>
					<h2><?php esc_html_e( 'Send a Message', 'obydullah-restaurant' ); ?></h2>
					<?php
					$page_content = '';
					$post_obj     = get_post();
					if ( $post_obj ) {
						$page_content = apply_filters( 'the_content', $post_obj->post_content );
					}
					if ( $shortcode ) :
						echo do_shortcode( $shortcode ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					elseif ( trim( wp_strip_all_tags( (string) $page_content ) ) !== '' ) :
						echo '<div class="entry-content">' . $page_content . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					else :
						?>
						<p class="or-empty-note"><?php esc_html_e( 'Add a contact form shortcode or page content to display a form here.', 'obydullah-restaurant' ); ?></p>
					<?php endif; ?>
				</div>
			</div>
			<?php if ( $map ) : ?><div class="or-map"><iframe src="<?php echo esc_url( $map ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen title="<?php esc_attr_e( 'Restaurant location map', 'obydullah-restaurant' ); ?>"></iframe></div><?php endif; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

function obydullah_restaurant_render_footer_block() {
	$or_footer_post = obydullah_restaurant_get_single( 'obirc_footer' );
	$or_logo_text   = $or_footer_post ? obydullah_restaurant_meta( $or_footer_post->ID, 'obirc_footer_logo_text', '' ) : '';
	$or_logo_accent = $or_footer_post ? obydullah_restaurant_meta( $or_footer_post->ID, 'obirc_footer_logo_accent', '' ) : '';
	$or_tagline     = $or_footer_post ? obydullah_restaurant_meta( $or_footer_post->ID, 'obirc_footer_tagline', '' ) : '';
	$or_social      = $or_footer_post ? get_post_meta( $or_footer_post->ID, 'obirc_footer_social', true ) : array();
	$or_links       = $or_footer_post ? get_post_meta( $or_footer_post->ID, 'obirc_footer_links', true ) : array();
	$or_address     = $or_footer_post ? obydullah_restaurant_meta( $or_footer_post->ID, 'obirc_footer_address', '' ) : '';
	$or_phone       = $or_footer_post ? obydullah_restaurant_meta( $or_footer_post->ID, 'obirc_footer_phone', '' ) : '';
	$or_email       = $or_footer_post ? obydullah_restaurant_meta( $or_footer_post->ID, 'obirc_footer_email', '' ) : '';
	$or_copyright   = $or_footer_post ? obydullah_restaurant_meta( $or_footer_post->ID, 'obirc_footer_copyright', '' ) : '';
	if ( ! is_array( $or_social ) ) { $or_social = array(); }
	if ( ! is_array( $or_links ) ) { $or_links = array(); }
	$or_site_name = get_bloginfo( 'name' );

	ob_start();
	?>
	<footer class="site-footer wp-block-group">
		<div class="or-container">
			<div class="footer-grid">
				<div class="footer-brand">
					<p class="footer-brand__logo">
						<?php if ( $or_logo_text || $or_logo_accent ) : ?>
							<?php echo esc_html( $or_logo_text ); ?> <?php if ( $or_logo_accent ) : ?><span><?php echo esc_html( $or_logo_accent ); ?></span><?php endif; ?>
						<?php else : ?>
							<span><?php echo esc_html( $or_site_name ); ?></span>
						<?php endif; ?>
					</p>
					<p class="footer-brand__tagline"><?php echo esc_html( $or_tagline ? $or_tagline : get_bloginfo( 'description', 'display' ) ); ?></p>
					<?php if ( ! empty( $or_social['instagram'] ) || ! empty( $or_social['facebook'] ) || ! empty( $or_social['x'] ) ) : ?>
						<div class="footer-social">
							<?php if ( ! empty( $or_social['instagram'] ) ) : ?><a href="<?php echo esc_url( $or_social['instagram'] ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Instagram', 'obydullah-restaurant' ); ?></a><?php endif; ?>
							<?php if ( ! empty( $or_social['facebook'] ) ) : ?><a href="<?php echo esc_url( $or_social['facebook'] ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Facebook', 'obydullah-restaurant' ); ?></a><?php endif; ?>
							<?php if ( ! empty( $or_social['x'] ) ) : ?><a href="<?php echo esc_url( $or_social['x'] ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'X', 'obydullah-restaurant' ); ?></a><?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
				<div class="footer-nav">
					<h2 class="footer-title"><?php esc_html_e( 'Quick Links', 'obydullah-restaurant' ); ?></h2>
					<?php if ( ! empty( $or_links ) ) : ?>
						<ul class="footer-links"><?php foreach ( $or_links as $l ) : if ( empty( $l['text'] ) || empty( $l['url'] ) ) { continue; } ?><li><a href="<?php echo esc_url( $l['url'] ); ?>"><?php echo esc_html( $l['text'] ); ?></a></li><?php endforeach; ?></ul>
					<?php else : ?>
						<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'footer-links', 'depth' => 1, 'fallback_cb' => false ) ); ?>
					<?php endif; ?>
				</div>
				<div class="footer-contact">
					<h2 class="footer-title"><?php esc_html_e( 'Contact', 'obydullah-restaurant' ); ?></h2>
					<?php if ( $or_address ) : ?><p><?php echo nl2br( esc_html( $or_address ) ); ?></p><?php endif; ?>
					<?php if ( $or_phone ) : ?><p><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $or_phone ) ); ?>"><?php echo esc_html( $or_phone ); ?></a></p><?php endif; ?>
					<?php if ( $or_email ) : ?><p><a href="<?php echo esc_url( 'mailto:' . $or_email ); ?>"><?php echo esc_html( $or_email ); ?></a></p><?php endif; ?>
					<?php if ( ! $or_address && ! $or_phone && ! $or_email ) : ?><p><?php esc_html_e( 'Contact details will appear here when configured.', 'obydullah-restaurant' ); ?></p><?php endif; ?>
				</div>
			</div>
			<div class="site-info">
				<p><?php echo esc_html( $or_copyright ? $or_copyright : sprintf( '© %s %s. All rights reserved.', gmdate( 'Y' ), $or_site_name ) ); ?></p>
				<p><?php echo wp_kses_post( sprintf( __( 'Theme: %1$s by %2$s', 'obydullah-restaurant' ), 'Obydullah Restaurant', '<a href="https://profiles.wordpress.org/obydullah/">Shaik Obydullah</a>' ) ); ?></p>
			</div>
		</div>
	</footer>
	<?php
	return ob_get_clean();
}

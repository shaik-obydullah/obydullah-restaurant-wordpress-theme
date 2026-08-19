<?php
if ( ! defined( 'OBIRC_VERSION' ) ) {
    return;
}

$hours_posts = get_posts( array(
    'post_type'      => 'obirc_opening_hours',
    'posts_per_page' => 1,
    'post_status'    => 'publish',
) );

if ( empty( $hours_posts ) ) {
    return;
}

$hours_id = $hours_posts[0]->ID;
$hours_raw = get_post_meta( $hours_id, 'obirc_opening_hours', true );

if ( empty( $hours_raw ) || ! is_array( $hours_raw ) ) {
    return;
}

$title = get_the_title( $hours_id );
$note  = get_post_meta( $hours_id, 'obirc_opening_hours_note', true );

$title = $title ?: __( 'Opening Hours', 'obydullah-restaurant' );
$note  = $note ?: __( 'Last reservation 30 minutes before closing', 'obydullah-restaurant' );
?>

<section class="reservation" id="reservation">
    <div class="reservation__container">
        <div class="reservation__hours hours-panel">
            <div class="hours-panel__icon">
                <i class="fa-regular fa-clock"></i>
            </div>
            <h3 class="hours-panel__title"><?php echo esc_html( $title ); ?></h3>
            <ul class="hours-panel__list">
                <?php foreach ( $hours_raw as $item ) : ?>
                <li class="hours-panel__item">
                    <span class="hours-panel__day"><?php echo esc_html( $item['day'] ); ?></span>
                    <span class="hours-panel__time"><?php echo esc_html( $item['time'] ); ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
            <p class="hours-panel__note"><?php echo esc_html( $note ); ?></p>
        </div>
    </div>
</section>

<?php
/*
 * =================================================================
 * Theme Name: Obydullah Restaurant
 * Version: 1.0.7
 * Author: Shaik Obydullah
 * Author URI: https://obydullah.com
 * Purpose: Obydullah Restaurant Theme Functions
 * =================================================================
 */

/**
 * INDEX
 * 1. Navigation Walker
 * 2. Assets
 * 3. Theme Setup
 * 4. Sidebar / Widget Area
 * 5. Customizer Settings
 * 6. Admin Notice
 */

/* ======================================================
   1. Navigation Walker
====================================================== */

class Obirc_Nav_Walker extends Walker_Nav_Menu {

    public function start_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '<ul class="sub-menu">';
    }

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $classes   = empty( $item->classes ) ? array() : (array) $item->classes;
        $is_active = in_array( 'current-menu-item', $classes, true );
        $li_class  = 'nav__item';
        if ( $depth > 0 ) {
            $li_class = 'nav__item nav__item--sub';
        }

        $a_class = 'nav__link';
        if ( $is_active ) {
            $a_class .= ' nav__link--active';
        }

        $output .= '<li class="' . esc_attr( $li_class ) . '">';
        $output .= '<a href="' . esc_url( $item->url ) . '" class="' . esc_attr( $a_class ) . '">';
        $output .= esc_html( $item->title );
        $output .= '</a>';
    }

    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        $output .= '</li>';
    }

    public function end_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '</ul>';
    }
}

class Obirc_Mobile_Nav_Walker extends Walker_Nav_Menu {

    public function start_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '<ul class="mobile-nav__list mobile-nav__list--sub">';
    }

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $classes   = empty( $item->classes ) ? array() : (array) $item->classes;
        $is_active = in_array( 'current-menu-item', $classes, true );
        $li_class  = 'mobile-nav__item';
        if ( $depth > 0 ) {
            $li_class = 'mobile-nav__item mobile-nav__item--sub';
        }

        $a_class = 'mobile-nav__link';
        if ( $is_active ) {
            $a_class .= ' mobile-nav__link--active';
        }

        $output .= '<li class="' . esc_attr( $li_class ) . '">';
        $output .= '<a href="' . esc_url( $item->url ) . '" class="' . esc_attr( $a_class ) . '">';
        $output .= esc_html( $item->title );
        $output .= '</a>';
    }

    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        $output .= '</li>';
    }

    public function end_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '</ul>';
    }
}

/* ======================================================
   2. Assets
====================================================== */

function obirc_assets() {

    wp_enqueue_style(
        'obirc-font-awesome',
        get_template_directory_uri() . '/assets/vendor/fontawesome/css/all.min.css',
        [],
        '7.3.0'
    );

    wp_enqueue_style(
        'obirc-google-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'obirc-base',
        get_template_directory_uri() . '/assets/css/obirc-base.css',
        [],
        '1.0'
    );

    wp_enqueue_style(
        'obirc-theme',
        get_template_directory_uri() . '/assets/css/obirc-theme.css',
        ['obirc-base'],
        '1.0'
    );

    wp_enqueue_script(
        'obirc-main',
        get_template_directory_uri() . '/assets/js/obirc-main.js',
        [],
        '1.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'obirc_assets');


/* ======================================================
   3. Theme Setup
====================================================== */
function obirc_setup() {

    load_theme_textdomain( 'obydullah-restaurant', get_template_directory() . '/languages' );

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');

    add_theme_support('wp-block-styles');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');

    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ]);

    register_nav_menus([
        'obirc_primary' => __('Primary Menu', 'obydullah-restaurant'),
    ]);

    if ( ! isset( $GLOBALS['content_width'] ) ) {
        $GLOBALS['content_width'] = 800;
    }

    add_theme_support( 'customize-selective-refresh-widgets' );

    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
}
add_action('after_setup_theme', 'obirc_setup');


/* ======================================================
   4. Sidebar / Widget Area
====================================================== */
function obirc_widgets_init() {

    register_sidebar([
        'name'          => __('Sidebar', 'obydullah-restaurant'),
        'id'            => 'obirc-sidebar-1',
        'description'   => __('Main sidebar area', 'obydullah-restaurant'),
        'before_widget' => '<div class="widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ]);
}
add_action('widgets_init', 'obirc_widgets_init');

/* ======================================================
 *  5. Customizer Settings
 * ====================================================== */

function obirc_customize_register($wp_customize) {

    $wp_customize->add_section('obirc_contact_info', [
        'title'    => __('Contact Info', 'obydullah-restaurant'),
        'priority' => 30,
    ]);

    $wp_customize->add_setting('obirc_phone', [
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    $wp_customize->add_control('obirc_phone', [
        'label'   => __('Phone Number', 'obydullah-restaurant'),
        'section' => 'obirc_contact_info',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('obirc_hours', [
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    $wp_customize->add_control('obirc_hours', [
        'label'   => __('Opening Hours', 'obydullah-restaurant'),
        'section' => 'obirc_contact_info',
        'type'    => 'text',
    ]);
}
add_action('customize_register', 'obirc_customize_register');


/* ======================================================
 *  6. Admin Notice
 * ====================================================== */

function obirc_admin_notice() {
    $screen = get_current_screen();
    if ( $screen && $screen->base !== 'themes' ) {
        return;
    }

    $user_id = get_current_user_id();
    if ( $user_id && get_user_meta( $user_id, 'obirc_notice_dismissed', true ) ) {
        return;
    }

    $core_active = defined( 'OBIRC_VERSION' );
    $cf7_active  = defined( 'WPCF7_VERSION' );

    if ( $core_active && $cf7_active ) {
        return;
    }
    ?>
<div class="notice notice-info is-dismissible" id="obirc-admin-notice">
    <p><strong><?php esc_html_e( 'Obydullah Restaurant Theme', 'obydullah-restaurant' ); ?></strong> —
        <?php esc_html_e( 'For full functionality, we recommend installing the following plugins:', 'obydullah-restaurant' ); ?>
    </p>
    <ul style="list-style: disc; margin-left: 1.5em;">
        <?php if ( ! $core_active ) : ?>
        <li><strong><?php esc_html_e( 'Obydullah Restaurant Core', 'obydullah-restaurant' ); ?></strong> –
            <?php esc_html_e( 'adds menu & testimonials management', 'obydullah-restaurant' ); ?></li>
        <?php endif; ?>
        <?php if ( ! $cf7_active ) : ?>
        <li><strong><?php esc_html_e( 'Contact Form 7', 'obydullah-restaurant' ); ?></strong> –
            <?php esc_html_e( 'provides contact form support', 'obydullah-restaurant' ); ?></li>
        <?php endif; ?>
    </ul>
    <p>
        <a href="<?php echo esc_url( admin_url( 'plugin-install.php' ) ); ?>" class="button button-primary">
            <?php esc_html_e( 'Go to Plugin Installer', 'obydullah-restaurant' ); ?>
        </a>
    </p>
</div>
<?php
}
add_action( 'admin_notices', 'obirc_admin_notice' );

function obirc_dismiss_notice() {
    check_ajax_referer( 'obirc_dismiss_notice_nonce', 'nonce' );
    $user_id = get_current_user_id();
    if ( $user_id ) {
        update_user_meta( $user_id, 'obirc_notice_dismissed', true );
    }
    wp_send_json_success();
}
add_action( 'wp_ajax_obirc_dismiss_notice', 'obirc_dismiss_notice' );

function obirc_admin_dismiss_script() {
    $screen = get_current_screen();
    if ( $screen && $screen->base !== 'themes' ) {
        return;
    }
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var notice = document.getElementById('obirc-admin-notice');
        if (!notice) return;
        notice.addEventListener('click', function(e) {
            if (e.target.classList.contains('notice-dismiss') || e.target.closest('.notice-dismiss')) {
                var xhr = new XMLHttpRequest();
                xhr.open('POST', '<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.send('action=obirc_dismiss_notice&nonce=<?php echo esc_js( wp_create_nonce( 'obirc_dismiss_notice_nonce' ) ); ?>');
            }
        });
    });
    </script>
    <?php
}
add_action( 'admin_notices', 'obirc_admin_dismiss_script' );

function obirc_enqueue_comment_reply() {
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'obirc_enqueue_comment_reply' );
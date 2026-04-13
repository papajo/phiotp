<?php
if (!defined('ABSPATH')) {
    exit;
}

define('PHIOTP_VERSION', '1.0.0');
define('PHIOTP_DIR', get_template_directory());
define('PHIOTP_URI', get_template_directory_uri());

function phiotp_setup() {
    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('editor-styles');
    add_theme_support('wp-block-styles');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('custom-background', array(
        'default-color' => 'ffffff',
    ));

    add_image_size('phiotp-hero', 1920, 1080, true);
    add_image_size('phiotp-hero-mobile', 960, 600, true);
    add_image_size('phiotp-bento-large', 1200, 800, true);
    add_image_size('phiotp-bento-small', 600, 400, true);
    add_image_size('phiotp-masonry-portrait', 600, 800, true);
    add_image_size('phiotp-masonry-landscape', 800, 600, true);
    add_image_size('phiotp-masonry-square', 600, 600, true);
    add_image_size('phiotp-card', 800, 600, true);
    add_image_size('phiotp-card-portrait', 600, 900, true);
    add_image_size('phiotp-thumbnail', 400, 300, true);

    register_nav_menus(array(
        'primary'  => esc_html__('Primary Menu', 'phiotp'),
        'footer'   => esc_html__('Footer Menu', 'phiotp'),
    ));

    load_theme_textdomain('phiotp', PHIOTP_DIR . '/languages');
}
add_action('after_setup_theme', 'phiotp_setup');

function phiotp_widgets_init() {
    register_sidebar(array(
        'name'          => esc_html__('Footer Column 1', 'phiotp'),
        'id'            => 'footer-1',
        'description'   => esc_html__('Add widgets here for the first footer column.', 'phiotp'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    register_sidebar(array(
        'name'          => esc_html__('Footer Column 2', 'phiotp'),
        'id'            => 'footer-2',
        'description'   => esc_html__('Add widgets here for the second footer column.', 'phiotp'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'phiotp_widgets_init');

function phiotp_scripts() {
    wp_enqueue_style(
        'phiotp-google-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Inter:wght@300;400;500;600;700&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'phiotp-style',
        get_stylesheet_uri(),
        array(),
        PHIOTP_VERSION
    );

    wp_enqueue_script(
        'phiotp-main',
        PHIOTP_URI . '/assets/js/main.js',
        array(),
        PHIOTP_VERSION,
        true
    );

    wp_localize_script('phiotp-main', 'phiotpData', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('phiotp_nonce'),
        'themeUri' => PHIOTP_URI,
    ));

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'phiotp_scripts');

function phiotp_editor_styles() {
    add_editor_style(array(
        'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Inter:wght@300;400;500;600;700&display=swap',
    ));
}
add_action('admin_init', 'phiotp_editor_styles');

function phiotp_customizer($wp_customize) {
    $wp_customize->add_section('phiotp_hero', array(
        'title'    => esc_html__('Hero Section', 'phiotp'),
        'priority' => 30,
    ));

    $wp_customize->add_setting('hero_title', array(
        'default'           => esc_html__('Capturing Moments, Telling Stories', 'phiotp'),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('hero_title', array(
        'label'   => esc_html__('Hero Title', 'phiotp'),
        'section' => 'phiotp_hero',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('hero_subtitle', array(
        'default'           => esc_html__('A visual journey through the lens, where every frame tells a story.', 'phiotp'),
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('hero_subtitle', array(
        'label'   => esc_html__('Hero Subtitle', 'phiotp'),
        'section' => 'phiotp_hero',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('hero_cta_text', array(
        'default'           => esc_html__('View Work', 'phiotp'),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('hero_cta_text', array(
        'label'   => esc_html__('CTA Button Text', 'phiotp'),
        'section' => 'phiotp_hero',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('hero_cta_url', array(
        'default'           => '#featured-work',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('hero_cta_url', array(
        'label'   => esc_html__('CTA Button URL', 'phiotp'),
        'section' => 'phiotp_hero',
        'type'    => 'url',
    ));

    $wp_customize->add_section('phiotp_about', array(
        'title'    => esc_html__('About Section', 'phiotp'),
        'priority' => 35,
    ));

    $wp_customize->add_setting('about_label', array(
        'default'           => esc_html__('About the Photographer', 'phiotp'),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('about_label', array(
        'label'   => esc_html__('About Label', 'phiotp'),
        'section' => 'phiotp_about',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('about_title', array(
        'default'           => esc_html__('The Art of Seeing', 'phiotp'),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('about_title', array(
        'label'   => esc_html__('About Title', 'phiotp'),
        'section' => 'phiotp_about',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('about_text', array(
        'default'           => esc_html__('Photography is more than capturing images—it\'s about preserving emotions, freezing fleeting moments, and revealing the extraordinary within the ordinary. Every frame is a story waiting to be told.', 'phiotp'),
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('about_text', array(
        'label'   => esc_html__('About Text', 'phiotp'),
        'section' => 'phiotp_about',
        'type'    => 'textarea',
    ));

    $wp_customize->add_section('phiotp_social', array(
        'title'    => esc_html__('Social Media', 'phiotp'),
        'priority' => 40,
    ));

    $social_networks = array('instagram', 'twitter', 'facebook', 'youtube', 'pinterest', 'linkedin');
    foreach ($social_networks as $network) {
        $wp_customize->add_setting('social_' . $network, array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control('social_' . $network, array(
            'label'   => sprintf(esc_html__('%s URL', 'phiotp'), ucfirst($network)),
            'section' => 'phiotp_social',
            'type'    => 'url',
        ));
    }

    $wp_customize->add_section('phiotp_footer', array(
        'title'    => esc_html__('Footer', 'phiotp'),
        'priority' => 45,
    ));

    $wp_customize->add_setting('footer_description', array(
        'default'           => esc_html__('Visual storytelling through the art of photography. Capturing life\'s most beautiful and fleeting moments.', 'phiotp'),
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('footer_description', array(
        'label'   => esc_html__('Footer Description', 'phiotp'),
        'section' => 'phiotp_footer',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('accent_color', array(
        'default'           => '#c8956c',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'accent_color', array(
        'label'   => esc_html__('Accent Color', 'phiotp'),
        'section' => 'colors',
    )));
}
add_action('customize_register', 'phiotp_customizer');

function phiotp_customize_preview_js() {
    wp_enqueue_script(
        'phiotp-customizer',
        PHIOTP_URI . '/assets/js/customizer.js',
        array('customize-preview'),
        PHIOTP_VERSION,
        true
    );
}
add_action('customize_preview_init', 'phiotp_customize_preview_js');

function phiotp_customizer_css() {
    $accent = get_theme_mod('accent_color', '#c8956c');
    if ($accent !== '#c8956c') {
        $accent_hover = phiotp_adjust_brightness($accent, -20);
        ?>
        <style type="text/css">
            :root {
                --color-accent: <?php echo esc_attr($accent); ?>;
                --color-accent-hover: <?php echo esc_attr($accent_hover); ?>;
            }
        </style>
        <?php
    }
}
add_action('wp_head', 'phiotp_customizer_css');

function phiotp_adjust_brightness($hex, $steps) {
    $steps = max(-255, min(255, $steps));
    $hex = str_replace('#', '', $hex);
    if (strlen($hex) === 3) {
        $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
    }
    $r = max(0, min(255, hexdec(substr($hex, 0, 2)) + $steps));
    $g = max(0, min(255, hexdec(substr($hex, 2, 2)) + $steps));
    $b = max(0, min(255, hexdec(substr($hex, 4, 2)) + $steps));
    return '#' . sprintf('%02x%02x%02x', $r, $g, $b);
}

function phiotp_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'phiotp_excerpt_length');

function phiotp_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'phiotp_excerpt_more');

function phiotp_lazy_load_images($attr, $attachment) {
    if (!is_admin()) {
        $attr['loading'] = 'lazy';
        $attr['decoding'] = 'async';
    }
    return $attr;
}
add_filter('wp_get_attachment_image_attributes', 'phiotp_lazy_load_images', 10, 2);

function phiotp_post_class($classes) {
    $classes[] = 'reveal';
    return $classes;
}
add_filter('post_class', 'phiotp_post_class');

function phiotp_body_class($classes) {
    if (is_front_page()) {
        $classes[] = 'front-page';
    }
    if (is_singular()) {
        $classes[] = 'singular-' . get_post_type();
    }
    return $classes;
}
add_filter('body_class', 'phiotp_body_class');

add_action('wp_ajax_phiotp_toggle_theme', 'phiotp_toggle_theme');
add_action('wp_ajax_nopriv_phiotp_toggle_theme', 'phiotp_toggle_theme');
function phiotp_toggle_theme() {
    check_ajax_referer('phiotp_nonce', 'nonce');
    wp_send_json_success();
}

function phiotp_get_latest_posts($count = 20) {
    return get_posts(array(
        'numberposts'      => $count,
        'post_type'        => 'post',
        'post_status'      => 'publish',
        'suppress_filters' => false,
    ));
}

function phiotp_svg($name) {
    $svg_path = PHIOTP_DIR . '/assets/images/' . $name . '.svg';
    if (file_exists($svg_path)) {
        return file_get_contents($svg_path);
    }
    return '';
}

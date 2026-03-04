<?php
// Enqueue Tailwind CSS
function mytheme_enqueue_styles() {
    wp_enqueue_style(
        'mytheme-style',
        get_template_directory_uri() . '/assets/css/style.css',
        array(),
        filemtime(get_template_directory() . '/assets/css/style.css')
    );
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_styles');

// Add theme support for menus
function mytheme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce'); // optional for WooCommerce
    register_nav_menus([
        'primary' => 'Primary Menu',
    ]);
}
add_action('after_setup_theme', 'mytheme_setup');
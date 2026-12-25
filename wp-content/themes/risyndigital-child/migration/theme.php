<?php
defined('ABSPATH') || exit;

// The colors of this site, as --risyn-color1, 2, ... Added once; edit them in Theme Settings > Colors.
const RISYN_SITE_COLORS = [
    'color1' => ['Orange', '#F9A23B'], 'color2' => ['Dark', '#1E1E1E'], 'color3' => ['Blue', '#4357AD'],
    'color4' => ['Black', '#000000'], 'color5' => ['White', '#FFFFFF'], 'color6' => ['Gray', '#272727'],
    'color7' => ['Dark orange', '#E38F1C'], 'color8' => ['Error', '#E85F5F'],
];

add_action('init', function () {
    if (get_option('risyn_migrated_colors') || (int) get_option('options_theme_colors')) {
        return;
    }
    $i = 0;
    foreach (RISYN_SITE_COLORS as $variable => [$label, $color]) {
        foreach (['name' => [$label, 'name'], 'color' => [$color, 'value'], 'variable' => [$variable, 'variable']] as $field => [$value, $key]) {
            update_option("options_theme_colors_{$i}_$field", $value);
            update_option("_options_theme_colors_{$i}_$field", "field_risyn_color_$key");
        }
        $i++;
    }
    update_option('options_theme_colors', $i);
    update_option('_options_theme_colors', 'field_risyn_theme_colors');
    update_option('risyn_color_last', $i);
    update_option('risyn_migrated_colors', 1);
}, 19);

// The previous theme had no block styles on the site.
add_action('wp_enqueue_scripts', function () {
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('global-styles');
    wp_dequeue_style('classic-theme-styles');
}, 100);
add_action('wp_footer', fn() => wp_dequeue_style('global-styles'), 1);

// Cart, checkout and account keep their own markup, without the row shell of the parent.
add_filter('render_block_data', function (array $block) {
    if (function_exists('is_woocommerce') && (is_cart() || is_checkout() || is_account_page())) {
        unset($block['risynWrap']);
    }
    return $block;
}, 11);

// The mobile menu is off on this site. Switch: Header > Mobile Menu.
add_filter('risyn_mobile_menu', fn() => get_option('options_responsive_menu') === 'yes');

add_filter('risyn_required_plugins', fn(array $plugins) => array_merge($plugins, [
    ['name' => 'WooCommerce', 'folder' => 'woocommerce', 'wporg' => true],
    ['name' => 'ACF Ninja Forms add-on', 'folder' => 'acf-ninjaforms-add-on', 'wporg' => true],
    ['name' => 'Gallery for WooCommerce Photographers', 'folder' => 'risyndigital-gallery', 'wporg' => false],
]));

add_action('wp_enqueue_scripts', function () {
    if (is_404()) {
        risyn_register_asset('risyn-404', 'assets/css/404.css');
        wp_enqueue_style('risyn-404');
    }
}, 20);

add_filter('body_class', fn(array $classes) => array_merge($classes, ['frontend']));

// The parent's theme.json styles are not part of this design.
add_action('after_setup_theme', function () {
    remove_action('wp_enqueue_scripts', 'wp_enqueue_global_styles');
    remove_action('wp_footer', 'wp_enqueue_global_styles', 1);
}, 20);

// The editor preview shows the site styles only, without the WordPress editor defaults.
add_filter('block_editor_settings_all', function (array $settings, $context) {
    if (!empty($context->post)) {
        $settings['styles'] = [['css' => 'body{margin:0}']];
        $settings['defaultEditorStyles'] = [];
    }
    return $settings;
}, 20, 2);

add_action('enqueue_block_assets', function () {
    if (is_admin()) {
        wp_deregister_style('wp-block-library-theme');
        wp_register_style('wp-block-library-theme', false);
    }
}, 1);

// Keeps the site styles inside the editor canvas, away from the admin screen around it.
add_action('admin_print_styles', function () {
    if (!get_current_screen()?->is_block_editor()) {
        return;
    }
    $handles = array_map(fn($path) => 'risyn-' . basename($path, '.css'), RISYN_EDITOR_STYLES);
    foreach (wp_styles()->queue as $handle) {
        if (in_array($handle, $handles, true) || str_starts_with($handle, 'risyn-row-')) {
            wp_dequeue_style($handle);
        }
    }
}, 1);

// The gallery plugin only styles its grids on the site; load them in the editor preview too.
add_action('enqueue_block_assets', function () {
    if (is_admin() && function_exists('risyn_gallery_assets')) {
        risyn_gallery_assets();
    }
});

// Speed: the first gallery pictures are on screen at once, so they load right away (the plugin stays untouched).
add_filter('wp_get_attachment_image_attributes', function (array $attributes, $attachment) {
    static $count = 0;
    if (is_admin() || !in_the_loop() && !is_tax() || ($attributes['loading'] ?? '') !== 'lazy' || $count >= 2) {
        return $attributes;
    }
    if (!str_contains($attributes['class'] ?? '', 'size-medium_large') && !str_contains((string) get_attached_file($attachment->ID), '/risyn-gallery/')) {
        return $attributes;
    }
    $attributes['loading'] = 'eager';
    if (++$count === 1) {
        $attributes['fetchpriority'] = 'high';
    }
    return $attributes;
}, 10, 2);

// Speed: the small theme stylesheets are printed in the page, so they do not block it with extra requests.
add_action('wp_enqueue_scripts', function () {
    foreach (wp_styles()->registered as $handle => $style) {
        $path = str_replace(get_theme_root_uri(), get_theme_root(), strtok((string) $style->src, '?'));
        if (str_starts_with($handle, 'risyn-') && !str_starts_with($handle, 'risyn-gallery') && is_file($path)) {
            wp_style_add_data($handle, 'path', $path);
        }
    }
}, 90);

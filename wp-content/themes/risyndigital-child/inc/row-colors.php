<?php
defined('ABSPATH') || exit;

// Row backgrounds come from Theme Settings > Colors; text turns black or white to stay readable.
add_filter('acf/load_field/key=field_693866c181ce0', function (array $field) {
    $field['choices'] = ['bg-none' => 'None'];
    foreach (risyn_colors() as $key => $color) {
        $field['choices']["has-bg-$key"] = $color['label'];
    }
    $field['default_value'] = 'bg-none';
    return $field;
});

// True when white text is easier to read on this color than black text.
function risyn_site_is_dark(string $hex): bool
{
    $hex = ltrim($hex, '#');
    if (strlen($hex) === 3) {
        $hex = preg_replace('/./', '$0$0', $hex);
    }
    [$r, $g, $b] = array_map(function ($part) {
        $c = hexdec($part) / 255;
        return $c <= 0.04045 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4;
    }, str_split($hex, 2));

    return 0.2126 * $r + 0.7152 * $g + 0.0722 * $b < 0.179;
}

// Inside a colored row the text and background tokens switch, so buttons, borders and links follow.
function risyn_site_row_colors(): void
{
    $css = '';
    foreach (risyn_colors() as $key => $color) {
        $css .= sprintf(
            '.row.risyn.has-bg-%1$s{--risyn-color-background:var(--risyn-%1$s);--risyn-color-text:var(--risyn-color%2$d);background:var(--risyn-%1$s);color:var(--risyn-color-text)}',
            $key,
            risyn_site_is_dark($color['value']) ? 5 : 4
        );
    }
    wp_add_inline_style('risyn-base', $css);
}
add_action('wp_enqueue_scripts', 'risyn_site_row_colors', 20);
add_action('enqueue_block_assets', fn() => is_admin() && risyn_site_row_colors(), 20);

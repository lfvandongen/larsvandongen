<?php
// The pictures of the repeater, drawn by the gallery plugin (it prints the whole section).
$ids = [];
while (have_rows('row1_slide_repeater')) {
    the_row();
    $image = get_sub_field('image');
    $id = is_array($image) ? (int) ($image['ID'] ?? 0) : (is_numeric($image) ? (int) $image : attachment_url_to_postid((string) $image));
    $id && $ids[] = $id;
}

if (!$ids || !function_exists('risyn_images')) {
    return;
}

// The plugin prints its own section, so a background gets a wrapper around it.
$background = (string) get_field('bgcolor');
$wrap = str_starts_with($background, 'has-bg-');
echo $wrap ? '<div class="row risyn image-showcase-bg ' . esc_attr($background) . '">' : '';
risyn_images(['ids' => implode(',', $ids)]);
echo $wrap ? '</div>' : '';

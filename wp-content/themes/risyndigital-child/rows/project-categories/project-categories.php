<?php
// The chosen categories, drawn as cards by the gallery plugin.
$slugs = [];
foreach ((array) get_field('row3_categories') as $item) {
    $term = is_object($item) ? $item : get_term((int) (is_array($item) ? ($item['category'] ?? 0) : $item));
    $term && !is_wp_error($term) && $slugs[] = $term->slug;
}

if (!$slugs || !function_exists('risyn_categories')) {
    return;
}
?>
<section class="<?php echo esc_attr(trim('row risyn project-categories ' . get_field('bgcolor'))); ?>">
    <?php risyn_categories(['include' => implode(',', $slugs), 'type' => get_field('category_type') ?: 'photo']); ?>
</section>

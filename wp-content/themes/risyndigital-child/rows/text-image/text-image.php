<?php
$image = get_field('row2_image');
$text = get_field('row2_text');
$form = get_field('row2_form_opt') === 'yes' ? (int) get_field('row2_form_id') : 0;
if (!$image && !$text && !$form) {
    return;
}
$set_id = strtolower((string) get_field('set_id'));
?>
<section class="<?php echo esc_attr(trim("row risyn text-image " . get_field('set_padding') . ' ' . get_field('bgcolor'))); ?>">
    <?php if ($set_id): ?>
        <div class="scrollto" id="<?php echo esc_attr($set_id); ?>"></div>
    <?php endif; ?>

    <div class="row-container">
        <div class="blocks-container">
            <?php if ($image): ?>
                <div class="blocks-group image-group">
                    <div class="block image">
                        <?php echo risyn_image($image, 'large', ['sizes' => '320px', 'alt' => $image['alt'] ?: $image['title']]); ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($text): ?>
                <div class="blocks-group text-group">
                    <div class="block text">
                        <?php echo $text; ?>
                    </div>

                    <?php if ($form): ?>
                        <div class="block form">
                            <?php echo do_shortcode("[ninja_form id=$form]"); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

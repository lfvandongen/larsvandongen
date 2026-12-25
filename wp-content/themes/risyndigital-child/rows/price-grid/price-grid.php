<?php
// Price cards in a 2x2 grid, each with the same booking button.
$title = get_field('row4_title');
$prices = array_filter((array) get_field('row4_prices'), fn($price) => !empty($price['name']) || !empty($price['description']) || !empty($price['amount']) || !empty($price['note']));
if (!$title && !$prices) {
    return;
}
$link = get_field('row4_link');
$url = !empty($link['url']) ? $link['url'] : home_url('/contact/');
$label = !empty($link['title']) ? $link['title'] : 'Book now';
$target = !empty($link['target']) ? $link['target'] : '';
$set_id = strtolower((string) get_field('set_id'));

$classes = implode(' ', array_filter(['row risyn price-grid', get_field('set_padding') ?: 'padding-opt3', get_field('bgcolor')]));

?>

<section class="<?php echo esc_attr($classes); ?>">
    <?php if ($set_id): ?>
        <div class="scrollto" id="<?php echo esc_attr($set_id); ?>"></div>
    <?php endif; ?>

    <div class="row-container">
        <div class="blocks-container">
            <?php if ($title): ?>
                <div class="blocks-group title-group">
                    <h2><?php echo esc_html($title); ?></h2>
                </div>
            <?php endif; ?>

            <?php if ($prices): ?>
                <div class="blocks-group price-group">
                    <?php foreach ($prices as $price): ?>
                        <?php
                        $name = $price['name'] ?? '';
                        $description = $price['description'] ?? '';
                        $note = $price['note'] ?? '';
                        // Adds the euro sign before the number, unless it was typed already.
                        $amount = (string) ($price['amount'] ?? '');
                        if ($amount !== '' && !str_contains($amount, '€')) {
                            $amount = preg_replace('/\d/', '€$0', $amount, 1);
                        }
                        ?>
                        <div class="block price">
                            <?php if ($name): ?>
                                <h3><?php echo esc_html($name); ?></h3>
                            <?php endif; ?>

                            <?php if ($description): ?>
                                <p><?php echo esc_html($description); ?></p>
                            <?php endif; ?>

                            <?php if ($amount || $note): ?>
                                <p class="amount">
                                    <?php if ($amount): ?>
                                        <strong><?php echo esc_html($amount); ?></strong>
                                    <?php endif; ?>
                                    <?php if ($note): ?>
                                        <span><?php echo esc_html($note); ?></span>
                                    <?php endif; ?>
                                </p>
                            <?php endif; ?>

                            <?php if ($url && $label): ?>
                                <a class="risyn-btn" href="<?php echo esc_url($url); ?>" <?php if ($target): ?>
                                        target="<?php echo esc_attr($target); ?>" rel="noopener" <?php endif; ?>
                                    aria-label="<?php echo esc_attr($name ? "$label: $name" : $label); ?>"><?php echo esc_html($label); ?></a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
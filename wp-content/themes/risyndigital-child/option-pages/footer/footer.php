<?php
$name = risyn_option('footer_name');
$logo = risyn_option('footer_logo');
$links = (array) (risyn_option('footer_link_repeater') ?: []);
$risyn = risyn_option('footer_risyn');
?>
<footer>
    <?php if ($name || $links || $risyn || $logo): ?>
        <div class="row risyn footer row1">
            <div class="row-container">
                <div class="blocks-container">
                    <?php if ($name || $links): ?>
                        <div class="blocks-group text-group">
                            <div class="block text">
                                <p>
                                    <?php if ($name): ?>
                                        © <?php echo esc_html(wp_date('Y') . ' ' . $name); ?>
                                    <?php endif; ?>
                                    <?php foreach ($links as $item): ?>
                                        <?php if (!empty($item['link'])): ?>
                                            | <a target="<?php echo esc_attr($item['link']['target']); ?>" href="<?php echo esc_url($item['link']['url']); ?>"><?php echo esc_html($item['link']['title']); ?></a>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </p>
                            </div>

                            <?php if ($logo): ?>
                                <div class="block logo">
                                    <?php echo risyn_image($logo, 'medium', ['sizes' => '250px', 'alt' => $logo['alt'] ?: $logo['title']]); ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($risyn): ?>
                                <div class="block text">
                                    <p>Developed by <a target="_blank" rel="noopener" href="https://www.risyndigital.com/">Risyn Digital</a></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</footer>

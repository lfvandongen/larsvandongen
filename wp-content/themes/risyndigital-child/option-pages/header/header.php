<?php
$name = risyn_option('header_name');
$text = risyn_option('header_text');
$links = (array) (risyn_option('header_link_repeater') ?: []);
$icons = (array) (risyn_option('header_icon_repeater') ?: []);
if (!$name && !$text && !$links && !$icons) {
    return;
}
?>
<header<?php echo risyn_option('sticky_menu') ? " class='sticky-menu'" : ''; ?>>
    <div class="row risyn header row1">
        <div class="row-container">
            <div class="blocks-container">
                <?php if ($name): ?>
                    <div class="blocks-group branding-group">
                        <?php echo risyn_menu_button(); ?>

                        <div class="block name">
                            <a href="/">
                                <p><?php echo wp_kses_post($name); ?></p>
                            </a>
                        </div>

                        <?php if ($text): ?>
                            <div class="block text">
                                <p><?php echo wp_kses_post($text); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="blocks-group menu-group">
                    <div class="block menu">
                        <nav id="main-navigation" class="block menu">
                            <?php wp_nav_menu(['theme_location' => 'primary', 'menu_id' => 'primary-menu']); ?>
                        </nav>
                    </div>
                </div>

                <?php if ($links): ?>
                    <div class="blocks-group repeater-group">
                        <div class="block repeater">
                            <?php foreach ($links as $item): ?>
                                <?php if (!empty($item['link'])): ?>
                                    <div class="inner-block link">
                                        <?php if (!empty($item['title'])): ?>
                                            <p><?php echo esc_html($item['title']); ?></p>
                                        <?php endif; ?>

                                        <a target="<?php echo esc_attr($item['link']['target']); ?>" href="<?php echo esc_url($item['link']['url']); ?>"><?php echo esc_html($item['link']['title']); ?></a>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($icons): ?>
                    <div class="blocks-group repeater-group">
                        <div class="block icon-repeater">
                            <?php foreach ($icons as $item):
                                $file = empty($item['icon']['ID']) ? '' : (string) get_attached_file($item['icon']['ID']);
                                if (empty($item['link']) || !str_ends_with(strtolower($file), '.svg')) {
                                    continue;
                                } ?>
                                <a aria-label="<?php echo esc_attr($item['link']['title']); ?>" href="<?php echo esc_url($item['link']['url']); ?>" target="_blank" rel="noopener"><?php echo risyn_svg($file); ?></a>
                            <?php endforeach; ?>

                            <a class="share" aria-label="Share" href="#" data-risyn-share><?php echo risyn_svg(get_theme_file_path('assets/icons/share-nodes-solid-full.svg')); ?></a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>
<?php
get_template_part('option-pages/header/menu', null, ['logo' => esc_html($name)]);

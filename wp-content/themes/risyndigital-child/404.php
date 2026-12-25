<?php
get_header();
$title = (string) risyn_option('404_title') ?: '<h3>404. Page not found</h3>';
$text = (string) risyn_option('404_text') ?: 'The page you’re looking for doesn’t exist or it may have been moved.';
?>
<section class="row error-page row1">
    <div class="row-container">
        <div class="blocks-container">
            <div class="blocks-group text-group">
                <div class="block text">
                    <?php echo wp_kses_post($title . $text); ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
get_footer();

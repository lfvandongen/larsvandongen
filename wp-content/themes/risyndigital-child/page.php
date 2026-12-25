<?php
// Pages, portfolio projects and the pages of the gallery plugin print their content only.
get_header();

while (have_posts()):
    the_post();
    the_content();
endwhile;

get_footer();

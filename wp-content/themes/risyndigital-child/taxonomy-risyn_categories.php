<?php
// Category page of the gallery plugin.
get_header();

if (function_exists('risyn_projects')) {
    risyn_projects();
}

get_footer();

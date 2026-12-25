<?php
defined('ABSPATH') || exit;

// Couplings with the data of the previous theme.
foreach (glob(__DIR__ . '/migration/*.php') as $risyn_file) {
    require_once $risyn_file;
}

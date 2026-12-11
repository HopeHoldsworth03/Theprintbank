<?php

// Load the theme stylesheet
function print_bank_styles() {
    wp_enqueue_style('print-bank-style', get_stylesheet_uri());
}

add_action('wp_enqueue_scripts', 'print_bank_styles');
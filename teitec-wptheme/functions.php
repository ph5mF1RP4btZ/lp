<?php
function teitec_solar_scripts() {
    // Enqueue compiled Tailwind CSS
    wp_enqueue_style( 'teitec-theme-style', get_template_directory_uri() . '/assets/css/theme.css', array(), '1.0.0' );

    // Enqueue main JS script (footer: true)
    wp_enqueue_script( 'teitec-main-js', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'teitec_solar_scripts' );

// Add title tag support
add_theme_support( 'title-tag' );
?>

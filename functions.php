<?php
/**
 * Watertown Community Gardens Child Theme Functions
 */

/**
 * Enqueue parent and child theme styles
 */
function watertowncommunitygardens_enqueue_styles() {
    // Enqueue parent theme stylesheet
    wp_enqueue_style( 'twentytwentyfive-style', get_template_directory_uri() . '/style.css' );

    // Enqueue child theme stylesheet
    wp_enqueue_style(
        'watertowncommunitygardens-style',
        get_stylesheet_uri(),
        array( 'twentytwentyfive-style' ),
        wp_get_theme()->get( 'Version' )
    );
}
add_action( 'wp_enqueue_scripts', 'watertowncommunitygardens_enqueue_styles' );

/**
 * Enqueue custom scripts and styles
 */
function watertowncommunitygardens_enqueue_custom_assets() {
    // Enqueue custom CSS
    wp_enqueue_style(
        'watertowncommunitygardens-custom',
        get_stylesheet_directory_uri() . '/css/custom.css',
        array(),
        wp_get_theme()->get( 'Version' )
    );
}
add_action( 'wp_enqueue_scripts', 'watertowncommunitygardens_enqueue_custom_assets' );

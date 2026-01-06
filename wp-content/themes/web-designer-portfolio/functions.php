<?php
/**
 * Web Designer Portfolio functions and definitions
 *
 * @package Web Designer Portfolio
 */

if ( ! function_exists( 'web_designer_portfolio_setup' ) ) :
function web_designer_portfolio_setup() {
	
	if ( ! isset( $content_width ) )
		$content_width = 640; /* pixels */

    load_theme_textdomain( 'web-designer-portfolio', get_template_directory() . '/languages' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'custom-logo', array(
		'height'      => 240,
		'width'       => 240,
		'flex-height' => true,
	) );
	
	add_theme_support( 'custom-background', array(
		'default-color' => 'ffffff'
	) );
	
	// Add support for Block Styles.
	add_theme_support( 'wp-block-styles' );

	// Add support for full and wide align images.
	add_theme_support( 'align-wide' );
			
	// Add support for responsive embedded content.
	add_theme_support( 'responsive-embeds' );

    add_theme_support('woocommerce');

	// Enqueue editor styles.
	add_editor_style( array( 'assets/css/editor-style.css' ) );

	require get_parent_theme_file_path( '/inc/dashboard/dashboard.php' );

    require get_parent_theme_file_path( '/inc/customizer/customizer.php' );
}
endif; // web_designer_portfolio_setup
add_action( 'after_setup_theme', 'web_designer_portfolio_setup' );

function web_designer_portfolio_scripts() {
	
	wp_enqueue_style( 'web-designer-portfolio-basic-style', get_stylesheet_uri() );

    //animation
	wp_enqueue_script( 'wow-js', get_theme_file_uri( '/assets/js/wow.js' ), array( 'jquery' ), true );

	wp_enqueue_style( 'animate-css', get_template_directory_uri().'/assets/css/animate.css' );

	//font-awesome
	wp_enqueue_style( 'fontawesome', get_template_directory_uri() . '/assets/font-awesome/css/all.css', array(), '6.7.0' );

	// script.js
	wp_enqueue_script('web-designer-portfolio-main-script', get_template_directory_uri() . '/assets/js/script.js', array('jquery'), '1.0.0', true);
}
add_action( 'wp_enqueue_scripts', 'web_designer_portfolio_scripts' );

function web_designer_portfolio_enqueue_admin_script($hook) {
    // Enqueue admin JS for notices
    wp_enqueue_script('web-designer-portfolio-welcome-notice', get_template_directory_uri() . '/inc/dashboard/web-designer-portfolio-welcome-notice.js', array('jquery'), '', true);
    
    // Localize script to pass data to JavaScript
    wp_localize_script('web-designer-portfolio-welcome-notice', 'web_designer_portfolio_localize', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('web_designer_portfolio_welcome_nonce'),
        'dismiss_nonce' => wp_create_nonce('web_designer_portfolio_welcome_nonce'), // Nonce for dismissal
        'redirect_url' => admin_url('themes.php?page=web-designer-portfolio-guide-page')
    ));
}
add_action('admin_enqueue_scripts', 'web_designer_portfolio_enqueue_admin_script');

function web_designer_portfolio_admin_theme_style() {
   wp_enqueue_style('web-designer-portfolio-custom-admin-style', esc_url(get_template_directory_uri()) . '/inc/dashboard/dashboard.css');
}
add_action('admin_enqueue_scripts', 'web_designer_portfolio_admin_theme_style');

// Block Patterns.
require get_template_directory() . '/block-patterns.php';
require get_template_directory() . '/custom-setting.php';
require get_template_directory() .'/inc/TGM/tgm.php';
require_once get_template_directory() . '/inc/dashboard/welcome-notice.php';
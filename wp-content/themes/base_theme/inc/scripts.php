<?php
/**
 * Enqueue scripts and styles.
 */
    //Font Awesome CSS
    $theme_font_awesome_style = '/assets/css/bootstrap.min.css';
    wp_enqueue_style( 'bootstrap-style', get_stylesheet_directory_uri().$theme_font_awesome_style, array(), filemtime( get_stylesheet_directory().$theme_font_awesome_style ) );

    //Swiper CSS
    $theme_swiper_style = '/assets/css/owl.carousel.css';
    wp_enqueue_style( 'owl-style', get_stylesheet_directory_uri().$theme_swiper_style, array(), filemtime( get_stylesheet_directory().$theme_swiper_style ) );

function theme_scripts() {
	$theme_style = '/assets/css/style.css';
    wp_enqueue_style( 'theme-style', get_stylesheet_directory_uri().$theme_style, array(), filemtime( get_stylesheet_directory().$theme_style ) );
	
    $theme_min_js = '/assets/js/bootstrap.bundle.min.js';
    wp_enqueue_script( 'bootstrap-js', get_stylesheet_directory_uri().$theme_min_js, array('jquery'), filemtime( get_stylesheet_directory().$theme_min_js ), true );

    $theme_min_js = '/assets/js/common.js';
    wp_enqueue_script( 'common-js', get_stylesheet_directory_uri().$theme_min_js, array('jquery'), filemtime( get_stylesheet_directory().$theme_min_js ), true );

    $theme_min_js = '/assets/js/jquery.min.js';
    wp_enqueue_script( 'jquary-js', get_stylesheet_directory_uri().$theme_min_js, array('jquery'), filemtime( get_stylesheet_directory().$theme_min_js ), true );

    $theme_min_js = '/assets/js/owl.carousel.min.js';
    wp_enqueue_script( 'qwl-js', get_stylesheet_directory_uri().$theme_min_js, array('jquery'), filemtime( get_stylesheet_directory().$theme_min_js ), true );

}
add_action( 'wp_enqueue_scripts', 'theme_scripts' );
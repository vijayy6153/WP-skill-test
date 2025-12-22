<?php
/**
 * Custom template tags for this theme.
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package theme
 */


// Move Yoast to bottom Uncomment add_filter when you activate Yoast SEO
function yoasttobottom() {
	return 'low';
}
//add_filter( 'wpseo_metabox_prio', 'yoasttobottom');


// Gravity Forms - Anchor to confirmation error
add_filter( 'gform_confirmation_anchor', '__return_true' );


// Save ACF Fields
function acf_json_save_point( $path ) {
	// update path
	$path = get_stylesheet_directory() . '/assets/acf-json';

	// return
	return $path;
}
add_filter( 'acf/settings/save_json', 'acf_json_save_point' );

// Load ACF Fields
function acf_json_load_point( $paths ) {
	// remove original path (optional)
	unset( $paths[0] );

	// append path
	$paths[] = get_stylesheet_directory() . '/assets/acf-json';

	// return
	return $paths;
}
add_filter( 'acf/settings/load_json', 'acf_json_load_point' );


// Allow SVG Uploads
function cc_mime_types($mimes) {
  $mimes['svg'] = 'image/svg+xml';
  return $mimes;
}
add_filter('upload_mimes', 'cc_mime_types');

function load_swiper_assets() {
    wp_enqueue_style(
        'swiper-css',
        'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css'
    );

    wp_enqueue_script(
        'swiper-js',
        'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js',
        [],
        null,
        true
    );
}
add_action('wp_enqueue_scripts', 'load_swiper_assets');

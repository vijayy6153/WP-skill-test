<?php
/**
 * Theme Header
 * @return [string] persistent header markup
 */
function site_header() { 
   
}
add_action( 'theme_header', 'site_header', 1 );

/**
 * Theme Footer
 * @return [string] persistent footer markup
 */
function site_footer() { 

}
add_action( 'theme_footer', 'site_footer', 1 );


/**
 * reusable content wrapper with dynamic sidebar detection
 * @return [string]
 */
function content_wrapper( $phase ) {
	$output          = false;
	$container_class = ( is_active_sidebar( 'sidebar-1' ) ) ? 'has-sidebar' : 'no-sidebar';
	switch ( $phase ) {
		case 'start':
			$output = '<div class="container ' . $container_class . '">'; // start container
			break;
		case 'end':
			$output = '</div><!-- .container -->'; // end container
			break;
	}
	echo $output;
}
add_action( 'theme_content_wrap', 'content_wrapper' );

/**
 * opening main content area container
 * @return [string]
 */
function before_content() {
	echo '<div class="main">';
}
add_action( 'theme_before_content', 'before_content' );

/**
 * closing main content area container
 * @return [string]
 */
function after_content() {
	echo '</div><!-- .main -->';
}
add_action( 'theme_after_content', 'after_content' );

/**
 * displays custom content before each singular entry
 * @return [string]
 */
function before_entry() {}
add_action( 'theme_before_entry', 'before_entry' );

/**
 * displays custom content after each singular entry
 * @return [string]
 */
function after_entry() {}
add_action( 'theme_after_entry', 'after_entry' );

/**
 * displays custom content before sidebar(s)
 * @return [string]
 */
function before_sidebar() {}
add_action( 'theme_before_sidebar', 'before_sidebar' );

/**
 * displays custom content after sidebar(s)
 * @return [string]
 */
function after_sidebar() {}
add_action( 'theme_after_sidebar', 'after_sidebar' );

function theme_entry_header() {
    echo __('Posted on ','tele') . get_the_date();
}
function theme_entry_footer() {
    // echo __('Posted on ','tele') . get_the_date();
}

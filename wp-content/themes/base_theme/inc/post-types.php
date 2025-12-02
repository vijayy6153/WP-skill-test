<?php
/*
* Custom Post Type Class
* @see https://github.com/jjgrainger/wp-custom-post-type-class
*/

include_once get_template_directory() . '/lib/class-cpt.php';

/**
 * Resources  Post Type
 * @var CPT
 */

$Resources  = new CPT(
 array(
     'post_type_name' => 'resources' ,
     'singular' => 'Resource' ,
     'plural' => 'Resources' ,
     'slug' => 'resources' 
 ),

 array(
     'supports' => array(
          'title', 'editor', 'thumbnail', 'excerpt'
     ),
     'menu_icon' => 'dashicons-images-alt2',
     'has_archive' => true,
     'public' => true,
     'taxonomies'     => array('post_tag'),
 )
);




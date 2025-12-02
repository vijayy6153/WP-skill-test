<?php get_header(); ?>

<?php while ( have_posts() ) : the_post() ; ?>

<?php do_action( 'theme_content_wrap', 'start' ); ?>

<?php do_action( 'theme_before_content' ); ?>

<?php do_action( 'theme_before_entry' ); ?>

<?php get_template_part( 'loops/content' ); ?>

<?php do_action( 'theme_after_entry' ); ?>

<?php do_action( 'theme_after_content' ); ?>

<?php get_sidebar(); ?>

<?php do_action( 'theme_content_wrap', 'end' ); ?>

<?php endwhile;?>

<?php get_footer(); ?>
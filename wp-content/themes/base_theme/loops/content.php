<?php
/**
 * Template part for displaying posts.
 *
 * @package theme
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header">
		<?php //the_title( sprintf( '<h1 class="h2 entry-title text-brand"><a href="%s" rel="bookmark" class="text-brand">', esc_url( get_permalink() ) ), '</a></h1>' ); ?>
		<?php if ( 'post' == get_post_type() ) : ?>
			<div class="text-brand-alt italic medium-text font-bold tracking-wide mb-5 entry-meta">
				<?php //theme_entry_header(); ?>
			</div>
			
		<?php endif; ?>
	</header>
	

	<div class="entry-content mb-10">
		<?php
			the_content( sprintf(
				/* translators: %s: Name of current post. */
				wp_kses( __( 'Continue reading %s <span class="meta-nav">&rarr;</span>', 'the-barn' ), array( 'span' => array( 'class' => array() ) ) ),
				the_title( '<span class="screen-reader-text">"', '"</span>', false )
			) );
		?>
		<?php
			wp_link_pages( array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'the-barn' ),
				'after'  => '</div>',
			) );
		?>
	</div><!-- .entry-content -->

	<footer class="entry-footer">
		<?php theme_entry_footer(); ?>
	</footer><!-- .entry-footer -->
</article><!-- #post-## -->
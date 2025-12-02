<?php
/**
 * The template for displaying all single posts.
 *
 * @package theme
*/?>
<?php get_header(); ?>

<main class="z-2 position-relative" role="main">
    <section class="BlogDetailWrap position-relative">
        <div class="container position-relative z-2">
            <div class="centerBox m-auto">
                <?php 
                    // This will output everything added via the WordPress editor
                    the_content(); 
                ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
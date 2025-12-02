<?php
/**
* Template Name: Resources Carousel Test
*/
get_header();
?>


<?php
$args = array(
    'post_type' => 'resources',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'orderby' => 'date',
    'order' => 'ASC',
);

$query = new WP_Query($args);

if ($query->have_posts()) { ?>

<section class="np-slider-section">

    <h2 class="np-title">
        <?= get_the_content(); ?>
    </h2>

    <div class="swiper np-swiper">
        <div class="swiper-wrapper">

        <?php while ($query->have_posts()) : $query->the_post();
            $ID = get_the_ID();
            $title = get_the_title();
            $content = get_the_excerpt();
            $featured_img_url = get_the_post_thumbnail_url($ID, 'full');
            $permalink = get_permalink($ID);
            $tags = get_the_tags($ID);

            $resources = get_field("resources_section", $ID);
            $background_color = $resources['background_color'] ?? "#eee";
            $learn_more = $resources['learn_more'] ?? null;
        ?>
            <div class="swiper-slide">
                <div class="np-card">
                    <img src="<?= esc_url($featured_img_url); ?>" class="np-card-img">

                    <div class="np-card-content np-panel" style="background-color: <?= esc_attr($background_color); ?>">
                        
                        <span class="np-tag"><?= $tags ? esc_html($tags[0]->name) : ""; ?></span>
                        <h3><?= esc_html($title); ?></h3>
                        <p><?= wp_trim_words(get_the_content(), 20); ?></p>
                        <?php if ($learn_more): ?>
                            <a class="np-link" href="<?= esc_url($learn_more['url']); ?>">
                                <?= esc_html($learn_more['title']); ?> →
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; wp_reset_postdata(); ?>

        </div>

        <!-- Scroll Line (NEW) -->
        <div class="swiper-button-next np-next"></div>
        <div class="swiper-button-prev np-prev"></div>
</div>
    </div>

<?php } ?>

<?php get_footer(); ?>

<script>
var swiper = new Swiper(".np-swiper", {
    slidesPerView: "auto",
    spaceBetween: 25,
    grabCursor: true,
    navigation: {
        nextEl: ".np-next",
        prevEl: ".np-prev",
    },
});
</script>

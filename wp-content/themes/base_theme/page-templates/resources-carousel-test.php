<?php
/**
 * Template Name: Resources Carousel Test
 */
get_header();
$page_title = get_field('resources_title');
?>
<section class="np-slider-section">

    <div class="np-header">
        <h5><?= $page_title ?></h5>

        <div class="np-nav">
            <div class="swiper-button-prev np-prev"></div>
            <div class="swiper-button-next np-next"></div>
        </div>
    </div>

    <div class="swiper np-swiper">
        <div class="swiper-wrapper">

            <?php
            $resources = get_field('resources_list');
            if ($resources) :
                foreach ($resources as $post) :
                    setup_postdata($post);

                    $title = get_the_title($post->ID);
                    $featured_img_url = get_the_post_thumbnail_url($post->ID, 'medium');
                    $tags = get_the_terms($post->ID, 'post_tag'); // or correct taxonomy
                    $resources_section = get_field('resources_section', $post->ID);
                    $background_color = $resources_section['background_color'] ?? '#f1f1f1';
                    $learn_more       = $resources_section['learn_more'] ?? null;
            ?>

                <div class="swiper-slide">
                    <article class="np-card">

                        <div class="np-image-wrap">
                            <img src="<?php echo esc_url($featured_img_url); ?>" alt="<?php echo esc_attr($title); ?>">
                        </div>

                        <div class="np-card-content" style="background-color: <?php echo esc_attr($background_color); ?>">

                            <?php if (!empty($tags) && !is_wp_error($tags)) : ?>
                                <span class="np-tag"><?php echo esc_html($tags[0]->name); ?></span>
                            <?php endif; ?>

                            <h3 class="np-card-title"><?php echo esc_html($title); ?></h3>

                            <p class="np-card-desc">
                                <?php echo esc_html(wp_trim_words(get_the_excerpt(), 22)); ?>
                            </p>

                            <?php if ($learn_more) : ?>
                                <a class="np-link" href="<?php echo esc_url($learn_more['url']); ?>">
                                    <?php echo esc_html($learn_more['title']); ?> →
                                </a>
                            <?php endif; ?>

                        </div>
                    </article>
                </div>

            <?php endforeach; wp_reset_postdata(); endif; ?>

        </div>

        <!-- Bottom scrollbar -->
        <div class="np-scrollbar swiper-scrollbar"></div>
    </div>

</section>

<?php get_footer(); ?>
<script>
document.addEventListener("DOMContentLoaded", function () {
    new Swiper(".np-swiper", {
        slidesPerView: "auto",
        slidesPerGroup: 1,
        spaceBetween: 24,
        grabCursor: true,

        navigation: {
            nextEl: ".np-next",
            prevEl: ".np-prev",
        },

        scrollbar: {
            el: ".np-scrollbar",
            draggable: true,
        },

        keyboard: {
            enabled: true,
            onlyInViewport: true,
        },

        watchOverflow: false,  // 🔥 IMPORTANT
    });
});
</script>


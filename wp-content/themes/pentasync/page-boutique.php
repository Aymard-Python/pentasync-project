<?php get_header(); ?>

<!--
Template Name: Boutique
-->

<section class="page-hero dynamic-hero"

    style="
        background-image:
        linear-gradient(
            rgba(0,0,0,0.7),
            rgba(0,0,0,0.7)
        ),
        url('<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>');
    "

>

    <div class="container">

        <h1><?php echo esc_html(get_theme_mod('boutique_title')); ?></h1>

        <p>
            <?php echo esc_html(get_theme_mod('boutique_text')); ?>
        </p>

    </div>

</section><br><br>

<?php
if(function_exists('pentasync_breadcrumbs')){
    pentasync_breadcrumbs();
}
?>


<section class="products-page section-padding">

    <div class="container">

        <div class="products-filter">

            <a href="<?php echo esc_url(site_url('/boutique')); ?>" aria-label="Tous">
                Tous
            </a>

            <?php

            $terms = get_terms([
                'taxonomy' => 'product_category',
                'hide_empty' => true,
            ]);

            foreach($terms as $term) :

            ?>

                <a href="?category=<?php echo esc_attr($term->slug); ?>">

                    <?php echo esc_html($term->name); ?>

                </a>

            <?php endforeach; ?>

        </div>

        <div class="products-grid">

            <?php

            $current_category = isset($_GET['category'])
                ? sanitize_text_field($_GET['category'])
                : '';

            $args = [
                'post_type' => 'products',
                'posts_per_page' => -1
            ];

            if($current_category) {

                $args['tax_query'] = [
                    [
                        'taxonomy' => 'product_category',
                        'field' => 'slug',
                        'terms' => $current_category
                    ]
                ];

            }

            $products = new WP_Query($args);

            if($products->have_posts()) :

                while($products->have_posts()) :

                    $products->the_post();

                    $price = pentasync_get_field('product_price');

            ?>

                <div class="product-card-modern">

                    <div class="product-image">

                        <?php
                            if(has_post_thumbnail()){

                                the_post_thumbnail(
                                    'large',
                                    [
                                        'loading' => 'lazy',
                                        'decoding' => 'async',
                                        'alt' => esc_attr(get_the_title())
                                    ]
                                );

                            }
                        ?>

                    </div>

                    <div class="product-content">

                        <h3><?php echo esc_html(get_the_title()); ?></h3>

                        <p class="product-description">
                            <?php echo wp_trim_words(get_the_content(), 10); ?>
                        </p>

                        <?php if($price) : ?>

                            <div class="product-price">
                                <?php echo esc_html($price); ?> FCFA
                            </div>

                        <?php endif; ?>

                        <a
                            href="https://wa.me/<?php echo esc_attr(get_theme_mod('whatsapp_number')); ?>?text=Bonjour, je souhaite commander : <?php the_title(); ?>"
                            class="btn-whatsapp"
                            target="_blank"
                            aria-label="Commander"
                        >
                            <i class="fa-brands fa-whatsapp"></i> <?php esc_html_e('Commander', 'pentasync'); ?>
                        </a>

                    </div>

                </div>

            <?php

                endwhile;

                wp_reset_postdata();

            endif;

            ?>

        </div>

    </div>

</section>

<?php get_footer(); ?>
<div class="swiper-wrapper">

                <?php

                $products = new WP_Query([
                    'post_type' => 'products',
                    'posts_per_page' => 16
                ]);

                if($products->have_posts()) :

                    while($products->have_posts()) :

                        $products->the_post();

                        $price = pentasync_get_field('product_price');

                ?>

                <div class="swiper-slide">

                    <div class="product-card-modern">

                        <!-- IMAGE -->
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

                        <!-- CONTENT -->
                        <div class="product-content">

                            <h3><?php echo esc_html(get_the_title()); ?></h3>

                            <p class="product-description">

                                <?php echo wp_trim_words(get_the_content(), 8); ?>

                            </p>

                            <?php if($price) : ?>

                                <div class="product-price">

                                    <?php echo $price; ?>

                                </div>

                            <?php endif; ?>


                            <!-- ACTIONS -->
                            <div class="product-actions" data-aos="fade-up">

                                <a
                                    href="https://wa.me/<?php echo esc_attr(get_theme_mod('whatsapp_number')); ?>?text=Bonjour, je souhaite commander : <?php the_title(); ?>"
                                    class="btn-whatsapp"
                                    target="_blank"
                                    aria-label="Commander ce produit"
                                >
                                    <?php esc_html_e('Commander', 'pentasync'); ?>
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

                <?php

                    endwhile;

                    wp_reset_postdata();

                endif;

                ?>
</div>
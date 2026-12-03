<!-- GRID -->
        <div class="services-page-grid">

            <?php

            $services = new WP_Query([
                'post_type' => 'services',
                'posts_per_page' => 9
            ]);

            if($services->have_posts()) :

                while($services->have_posts()) :

                    $services->the_post();

            ?>

                <article class="service-page-card">

                    <!-- IMAGE -->
                    <div class="service-page-image">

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
                    <div class="service-page-content">

                        <h3><?php echo esc_html(get_the_title()); ?></h3>

                        <p>
                            <?php echo wp_trim_words(get_the_content(), 22); ?>
                        </p>

                        <a href="<?php the_permalink(); ?>" aria-label="En savoir plus">

                           <?php esc_html_e('En savoir plus', 'pentasync'); ?> 

                            <i class="fa-solid fa-arrow-right"></i>

                        </a>

                    </div>

                </article>

            <?php

                endwhile;

                wp_reset_postdata();

            endif;

            ?>

        </div>
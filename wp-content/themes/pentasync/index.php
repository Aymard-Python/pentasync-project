<?php get_header(); ?>

<section class="page-hero">
    
    <div class="container">

        <h1><?php bloginfo('name'); ?></h1>

        <p>
            <?php bloginfo('description'); ?>
        </p>

    </div>

</section>


<section class="section-padding">

    <div class="container">

        <?php if(have_posts()) : ?>

            <div class="posts-grid">

                <?php while(have_posts()) : the_post(); ?>

                    <article class="post-card">

                        <?php if(has_post_thumbnail()) : ?>

                            <div class="post-image">

                                <a href="<?php the_permalink(); ?>">

                                    <?php
                                        if(has_post_thumbnail()){

                                            the_post_thumbnail(
                                                'large',
                                                [
                                                    'loading' => 'lazy',
                                                    'alt' => esc_attr(get_the_title())
                                                ]
                                            );

                                        }
                                    ?>

                                </a>

                            </div>

                        <?php endif; ?>

                        <div class="post-content">

                            <h2>

                                <a href="<?php the_permalink(); ?>">

                                    <?php esc_html(get_the_title()); ?>

                                </a>

                            </h2>

                            <p>

                                <?php echo wp_trim_words(get_the_excerpt(), 20); ?>

                            </p>

                            <a
                                href="<?php the_permalink(); ?>"
                                class="btn-primary"
                                aria-label="Lire plus"
                            >
                                <?php esc_html_e('Lire plus', 'pentasync'); ?>
                            </a>

                        </div>

                    </article>

                <?php endwhile; ?>

            </div>

        <?php else : ?>

            <div class="no-content">

                <h2><?php esc_html_e('Aucun contenu trouvé', 'pentasync'); ?></h2>

                <p>
                    <?php esc_html_e('Aucun article ou contenu disponible pour le moment.', 'pentasync'); ?>
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>

<?php get_footer(); ?>
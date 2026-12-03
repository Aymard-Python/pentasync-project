<!-- ABOUT -->
<section class="about section-padding">

    <div class="container about-grid">

        <!-- IMAGE -->
        <div class="about-image" data-aos="fade-up">

            <img
                src="<?php echo esc_url(get_theme_mod('about_image')); ?>"
                alt="À propos"
            >

        </div>


        <!-- CONTENT -->
        <div class="about-content">

            <span class="section-subtitle" data-aos="fade-up">

                <?php echo esc_html_e(get_theme_mod('about_subtitle', 'pentasync')); ?>

            </span>


            <h2 data-aos="fade-down">

                <?php echo esc_html_e(get_theme_mod('about_title', 'pentasync')); ?>

            </h2>


            <p data-aos="fade-up">

                <?php echo esc_html_e(get_theme_mod('about_first_text', 'pentasync')); ?>

            </p>


            <p data-aos="fade-down">

                <?php echo esc_html_e(get_theme_mod('about_second_text', 'pentasync')); ?>

            </p>


            <!-- FEATURES -->

            <div class="about-features">

                <div class="about-feature">

                    <span data-aos="fade-down">✓</span>

                    <p data-aos="fade-up"><?php echo esc_html_e(get_theme_mod('about_feature_1', 'pentasync')); ?></p>

                </div>


                <div class="about-feature">

                    <span data-aos="fade-down">✓</span>

                    <p data-aos="fade-up"><?php echo esc_html_e(get_theme_mod('about_feature_2', 'pentasync')); ?></p>

                </div>


                <div class="about-feature">

                    <span data-aos="fade-down">✓</span>

                    <p data-aos="fade-up"><?php echo esc_html_e(get_theme_mod('about_feature_3', 'pentasync')); ?></p>

                </div>

            </div>


            <div class="about-actions">

                <a
                    href="<?php echo esc_url(site_url('/contact')); ?>" data-aos="fade-up"
                    class="btn-primary"
                    aria-label="Contactez nos équipes"
                >

                    <?php echo esc_html_e(get_theme_mod('about_contact_btn', 'pentasync')); ?>

                </a>


                <a
                    href="<?php echo esc_url(site_url('/boutique')); ?>" data-aos="fade-down"
                    class="btn-secondary"
                    aria-label="Visiter nos produits boutiques"
                >

                    <?php echo esc_html_e(get_theme_mod('about_product_btn', 'pentasync')); ?>

                </a>

            </div>

        </div>

    </div>

</section>
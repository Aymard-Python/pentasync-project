<?php get_header(); ?>

<!--
Template Name: Nos Services
-->

<section class="services-page section-padding">

    <div class="container">

        <!-- TOP -->
        <div class="services-page-header">

            <span class="section-subtitle">
                <?php echo esc_html(get_theme_mod('service_subtitle')); ?>
            </span>

            <h2>
                <?php echo esc_html(get_theme_mod('service_title')); ?>
            </h2>

            <p>
                <?php echo esc_html(get_theme_mod('service_first_text')); ?>
            </p>

        </div>

        <?php get_template_part('template_parts/cards/service-cards'); ?>

    </div>

</section><br><br>

<?php
if(function_exists('pentasync_breadcrumbs')){
    pentasync_breadcrumbs();
}
?>

<?php get_footer(); ?>
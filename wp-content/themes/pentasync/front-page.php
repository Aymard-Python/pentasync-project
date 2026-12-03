<?php 
/**
 * Template Name: Front Page
 */

// 1. DÉTECTION ET ROUTAGE AUTOMATIQUE APRÈS IMPORTATION DE DÉMO
$front_page_id = get_option('page_on_front');
$page_template = $front_page_id ? get_post_meta($front_page_id, '_wp_page_template', true) : '';

// Si une page d'accueil statique a été définie avec un template personnalisé (Resto, Snack, Hôtel)
if ($front_page_id && !empty($page_template) && 'default' !== $page_template) {
    $template_path = locate_template($page_template);

    if ($template_path) {
        include $template_path;
        exit; // On charge le template de la démo sélectionnée et on arrête l'exécution
    }
}

// 2. CONTENU PAR DÉFAUT (Landing Page / Vitrine principale Bissonabisso)
get_header(); 
?>

<main id="primary" class="site-main-custom">

    <!-- HERO -->
    <?php get_template_part('template_parts/sections/hero'); ?>

    <!-- SECTION 2 : ONGLET INTERACTIFS (MOT DE X / HISTORIQUE / ETC.) -->
    <?php get_template_part('template_parts/sections/interactive-tabs'); ?>

    <!-- PARTENAIRES -->
    <?php get_template_part('template_parts/sections/patners'); ?>

    <!-- SERVICES -->
    <?php get_template_part('template_parts/sections/services'); ?>

    <!-- PRODUCTS -->
    <?php get_template_part('template_parts/sections/products'); ?>

    <!-- FAQ -->
    <?php get_template_part('template_parts/sections/faqs'); ?> 
    <!-- CTA -->
    <?php get_template_part('template_parts/sections/cta'); ?>

</main>

<!-- SCRIPTS INTERACTIFS SANS IMPACT DE CHARGEMENT -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Initialisation rapide du Swiper pour la section Hero
    if (typeof Swiper !== 'undefined') {
        new Swiper('.hero-swiper', {
            loop: true,
            autoplay: { delay: 5000 },
            pagination: { el: '.swiper-pagination', clickable: true },
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
        });
    }

    // Gestion de l'interactivité de la Section 2 (Onglets)
    const buttons = document.querySelectorAll('.tab-trigger-btn');
    const contents = document.querySelectorAll('.tab-content-item');

    if (buttons.length > 0) {
        buttons.forEach(button => {
            button.addEventListener('click', function () {
                // Retirer l'état actif actuel
                buttons.forEach(btn => btn.classList.remove('active'));
                contents.forEach(content => content.classList.remove('active'));

                // Ajouter le nouvel état actif
                this.classList.add('active');
                const target = this.getAttribute('data-target');
                const targetContent = document.querySelector(target);
                if (targetContent) {
                    targetContent.classList.add('active');
                }
            });
        });
    }
});
</script>

<?php get_footer(); ?>
<?php get_header(); ?>

<section class="error-404-premium">

    <div class="error-404-number">
        404
    </div>

    <div class="container">

        <div class="error-404-content">

            <!-- ICON -->
            <div class="error-404-icon">

                <i class="fa-solid fa-triangle-exclamation"></i>

            </div>

            <!-- TITLE -->
            <h1>
                Oups… cette page est introuvable
            </h1>

            <!-- TEXT -->
            <p>
                La page que vous recherchez n’existe plus,
                a été déplacée ou l’adresse saisie est incorrecte.
                Retournez à l’accueil ou explorez nos services.
            </p>

            <!-- ACTIONS -->
            <div class="error-404-actions">

                <a
                    href="<?php echo esc_url(home_url('/')); ?>"
                    class="btn-primary"
                >
                    Retour à l’accueil
                </a>

                <a
                    href="<?php echo esc_url(site_url('/nos-services')); ?>"
                    class="error-404-secondary"
                >
                    Voir nos services
                </a>

            </div>

        </div>

    </div>

</section>

<?php get_footer(); ?>
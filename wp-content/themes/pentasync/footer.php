<?php
/**
 * The template for displaying the footer
 *
 * @package pentasync
 */
?>

<footer class="site-footer">
    <div class="footer-overlay"></div>

    <!-- GRILLE DU PIED DE PAGE : STRUCTURE DE LA CAPTURE -->
    <div class="container footer-grid">

        <!-- COLONNE 1 : LOGO & DESCRIPTION -->
        <div class="footer-column col-logo-desc" data-aos="fade-up">
            <h2 class="footer-logo">
                <?php bloginfo('name'); ?>
            </h2>
            <?php if (get_theme_mod('footer_description')) : ?>
                <p class="footer-description-text">
                    <?php echo esc_html(get_theme_mod('footer_description')); ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- COLONNE 2 : MENU PRINCIPAL -->
        <div class="footer-column col-menu" data-aos="fade-up" data-aos-delay="100">
            <h3><?php esc_html_e('Menu Principal', 'pentasync'); ?></h3>
            <?php if (has_nav_menu('primary')) : ?>
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'menu_class'     => 'footer-menu',
                    'container'      => false,
                ]);
                ?>
            <?php endif; ?>
        </div>

        <!-- COLONNE 3 : INFORMATIONS DE CONTACT -->
        <div class="footer-column col-contact" data-aos="fade-up" data-aos-delay="200">
            <h3><?php esc_html_e('Informations contact', 'pentasync'); ?></h3>
            
            <?php if (get_theme_mod('contact_address')) : ?>
                <p><i class="fa-solid fa-location-dot"></i> <?php echo esc_html(get_theme_mod('contact_address')); ?></p>
            <?php endif; ?>

            <?php if (get_theme_mod('contact_email')) : ?>
                <p><i class="fa-solid fa-envelope"></i> <?php echo esc_html(get_theme_mod('contact_email')); ?></p>
            <?php endif; ?>

            <?php if (get_theme_mod('phone_number')) : ?>
                <a href="tel:<?php echo esc_attr(get_theme_mod('phone_number')); ?>" class="footer-phone-link">
                    <i class="fa-solid fa-phone"></i> <?php echo esc_html(get_theme_mod('phone_number')); ?>
                </a>
            <?php endif; ?>

            <?php if (get_theme_mod('opening_hours')) : ?>
                <p class="hours-p"><i class="fa-solid fa-clock"></i> <?php echo esc_html(get_theme_mod('opening_hours')); ?></p>
            <?php endif; ?>
        </div>

        <!-- COLONNE 4 : GALERIE / LOCALISATION -->
        <div class="footer-column col-gallery" data-aos="fade-up" data-aos-delay="300">
            <h3><?php esc_html_e('Galerie', 'pentasync'); ?></h3>
            <?php if (get_theme_mod('google_map_url')) : ?>
                <div class="footer-map-wrapper">
                    <iframe
                        src="<?php echo esc_url(get_theme_mod('google_map_url')); ?>"
                        width="100%"
                        height="150"
                        style="border:0; border-radius: 8px;"
                        allowfullscreen=""
                        loading="lazy">
                    </iframe>
                </div>
            <?php else : ?>
                <!-- Emplacement de secours si pas de carte/galerie configurée -->
                <div class="gallery-placeholder">
                    <i class="fa-solid fa-images"></i>
                    <p>Aucun média disponible</p>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <!-- RÉSEAUX SOCIAUX UNIQUEMENT (SANS LA LIGNE POINTILLÉE) -->
    <div class="footer-socials-centered" data-aos="fade-up">
        <?php if (get_theme_mod('facebook_url')) : ?>
            <a href="<?php echo esc_url(get_theme_mod('facebook_url')); ?>" target="_blank" rel="noopener" aria-label="Facebook">
                <i class="fa-brands fa-facebook-f"></i>
            </a>
        <?php endif; ?>

        <?php if (get_theme_mod('instagram_url')) : ?>
            <a href="<?php echo esc_url(get_theme_mod('instagram_url')); ?>" target="_blank" rel="noopener" aria-label="Instagram">
                <i class="fa-brands fa-instagram"></i>
            </a>
        <?php endif; ?>

        <?php if (get_theme_mod('whatsapp_number')) : ?>
            <a href="https://wa.me/<?php echo esc_attr(get_theme_mod('whatsapp_number')); ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
                <i class="fa-brands fa-whatsapp"></i>
            </a>
        <?php endif; ?>
    </div>

    <!-- PARTIE BASSE : COPYRIGHTS -->
    <div class="footer-bottom">
        <div class="container text-center">
            <div class="footer-copyright-row" data-aos="fade-up" data-aos-delay="100">
                <p>
                    © <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php echo esc_html(get_theme_mod('footer_copyright')); ?>
                </p>

                <div class="footer-legal-links">
                    <?php
                    $legal_page = get_theme_mod('legal_page');
                    if ($legal_page) :
                    ?>
                        <a href="<?php echo esc_url(get_permalink($legal_page)); ?>" target="_blank" rel="noopener">
                            <?php echo esc_html(get_the_title($legal_page)); ?>
                        </a>
                    <?php endif; ?>

                    <?php
                    $privacy_page = get_theme_mod('privacy_page');
                    if ($privacy_page) :
                    ?>
                        <a href="<?php echo esc_url(get_permalink($privacy_page)); ?>" target="_blank" rel="noopener">
                            <?php echo esc_html(get_the_title($privacy_page)); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- BOUTON FLOTTANT WHATSAPP SÉCURISÉ -->
<?php if (get_theme_mod('whatsapp_number')) : ?>
    <a href="https://wa.me/<?php echo esc_attr(get_theme_mod('whatsapp_number')); ?>" class="floating-whatsapp" target="_blank" rel="noopener" aria-label="Discuter sur WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
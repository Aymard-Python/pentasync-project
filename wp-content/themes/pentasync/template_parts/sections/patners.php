<?php
/**
 * Template part - Section 5 : Nos Partenaires
 */

$partners_title = get_theme_mod('partners_main_title', 'Ils nous font confiance');
?>

<section class="partners-modern-section section-padding">
    <div class="container partners-container">
        
        <?php if (!empty($partners_title)) : ?>
            <p class="partners-intro-text" data-aos="fade-up" data-aos-duration="600"><?php echo esc_html($partners_title); ?></p>
        <?php endif; ?>

        <div class="partners-logos-grid">
            <?php 
            $has_logos = false;
            $logo_delay = 0;
            for ($i = 1; $i <= 6; $i++) : 
                $logo_url = get_theme_mod("partner_logo_$i");
                if ($logo_url) :
                    $has_logos = true;
            ?>
                <div class="partner-logo-item" data-aos="zoom-in" data-aos-delay="<?php echo $logo_delay; ?>" data-aos-duration="500">
                    <img src="<?php echo esc_url($logo_url); ?>" alt="Partenaire <?php echo $i; ?>">
                </div>
            <?php 
                $logo_delay += 80;
                endif; 
            endfor; 

            if (!$has_logos && is_customize_preview()) :
            ?>
                <p style="color: #666; text-align: center; width: 100%; font-style: italic;">
                    Ajoutez les logos des partenaires depuis Personnaliser > Section Partenaires.
                </p>
            <?php endif; ?>
        </div>

    </div>
</section>
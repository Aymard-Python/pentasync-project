<?php
/**
 * Template part - Section 3 : Services Modernes
 */
?>
<!-- SECTION 3 : SERVICES (AVEC PETIT COIN DESIGN RETROUVIAL) -->
<section class="services-modern-section section-padding">
    <div class="container">
        <h2 class="section-title-custom" data-aos="fade-down" data-aos-duration="600"><?php echo esc_html(get_theme_mod('services_main_title', 'Services')); ?></h2>
        <div class="services-custom-grid">
            <?php 
            $service_delay = 0;
            for ($i = 1; $i <= 4; $i++) : 
                $icon = get_theme_mod("service_icon_$i", 'fa-solid fa-star');
                $title = get_theme_mod("service_title_$i");
                $desc = get_theme_mod("service_desc_$i");
                
                if ($title) :
            ?>
                <div class="service-card-modern" data-aos="fade-up" data-aos-delay="<?php echo $service_delay; ?>" data-aos-duration="700">
                    <div class="service-card-inner">
                        <div class="service-icon-box">
                            <i class="<?php echo esc_attr($icon); ?>"></i>
                        </div>
                        <h3><?php echo esc_html($title); ?></h3>
                        <p><?php echo esc_html($desc); ?></p>
                    </div>
                    <div class="card-corner-fold"></div>
                </div>
            <?php 
                $service_delay += 150; // Bel effet décalé
                endif; 
            endfor; 
            ?>
        </div>
    </div>
</section>
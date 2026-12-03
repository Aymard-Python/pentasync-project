<?php
/**
 * Template part - Section 2 : Onglets Interactifs
 */
?>
<section class="interactive-tabs-section section-padding">
    <div class="container interactive-grid">
        <!-- Colonne Gauche : Boutons d'onglets (Entrée par la gauche) -->
        <div class="tabs-buttons-container" data-aos="fade-right" data-aos-duration="800">
            <?php 
            $tabs_definition = [
                'tab1' => 'Mot de X',
                'tab2' => 'Hiérarchie',
                'tab3' => 'Historique',
                'tab4' => 'Projet'
            ];
            
            $active_set = false;
            foreach ($tabs_definition as $key => $default_title) :
                $title = get_theme_mod("tab_title_$key", $default_title);
                
                if ($title) :
                    $active_class = (!$active_set) ? 'active' : '';
                    $active_set = true;
            ?>
                <button class="tab-trigger-btn <?php echo $active_class; ?>" data-target="#<?php echo esc_attr($key); ?>">
                    <span><?php echo esc_html($title); ?></span>
                </button>
            <?php endif; endforeach; ?>
        </div>

        <!-- Colonne Droite : Contenus liés (Entrée par la droite) -->
        <div class="tabs-contents-container" data-aos="fade-left" data-aos-duration="800" data-aos-delay="150">
            <?php 
            $active_set = false;
            foreach ($tabs_definition as $key => $default_title) :
                $title = get_theme_mod("tab_title_$key", $default_title);
                $img = get_theme_mod("tab_img_$key");
                $desc = get_theme_mod("tab_desc_$key");
                
                if ($title) :
                    $active_class = (!$active_set) ? 'active' : '';
                    $active_set = true;
            ?>
                <div class="tab-content-item <?php echo $active_class; ?>" id="<?php echo esc_attr($key); ?>">
                    <div class="tab-inner-content">
                        <?php if ($img) : ?>
                            <div class="tab-photo-wrapper">
                                <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($title); ?>">
                            </div>
                        <?php endif; ?>
                        <div class="tab-text-wrapper">
                            <h3><?php echo esc_html($title); ?></h3>
                            <?php if ($desc) : ?>
                                <p><?php echo nl2br(esc_html($desc)); ?></p>
                            <?php else : ?>
                                <p><i>Aucune description configurée pour cet onglet. Allez dans l'administration sous Personnaliser > 2. Onglets Interactifs.</i></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; endforeach; ?>
        </div>
    </div>
</section>
<?php
/**
 * Template part - Section FAQ (2 Colonnes)
 */

$faq_main_title = get_theme_mod('faq_main_title', 'Frequently asked questions');
$faq_subtitle   = get_theme_mod('faq_subtitle', 'FAQ');
?>

<section class="faq-modern-section section-padding">
    <div class="container faq-container">
        
        <?php if (!empty($faq_subtitle)) : ?>
            <span class="faq-top-subtitle" data-aos="fade-down" data-aos-duration="600"><?php echo esc_html($faq_subtitle); ?></span>
        <?php endif; ?>
        
        <?php if (!empty($faq_main_title)) : ?>
            <h2 class="faq-main-title" data-aos="fade-down" data-aos-delay="150" data-aos-duration="600"><?php echo esc_html($faq_main_title); ?></h2>
        <?php endif; ?>

        <div class="faq-two-columns-grid">
            <?php 
            $faq_delay = 0;
            for ($i = 1; $i <= 6; $i++) : 
                $question = get_theme_mod("faq_question_$i");
                $answer   = get_theme_mod("faq_answer_$i");
                
                if (!empty($question) && !empty($answer)) :
            ?>
                <div class="faq-item-wrapper" data-aos="fade-up" data-aos-delay="<?php echo $faq_delay; ?>" data-aos-duration="600">
                    <details class="faq-accordion">
                        <summary class="faq-trigger">
                            <span class="faq-question-text"><?php echo esc_html($question); ?></span>
                            <span class="faq-icon-status"></span>
                        </summary>
                        <div class="faq-content">
                            <p><?php echo esc_html($answer); ?></p>
                        </div>
                    </details>
                </div>
            <?php 
                $faq_delay += 100; // Augmente le délai pour l'effet cascade
                endif; 
            endfor; 
            ?>
        </div>
    </div>
</section>
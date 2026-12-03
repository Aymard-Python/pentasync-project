<?php

function pentasync_breadcrumbs() {

    if(is_front_page()) return;

    echo '<div class="breadcrumbs">';

    echo '<a href="' . esc_url(home_url()) . '">
            Accueil
          </a>';

    if(is_singular()) {

        echo ' / ';

        echo '<span>' .
            esc_html(get_the_title()) .
        '</span>';

    }

    echo '</div>';
}
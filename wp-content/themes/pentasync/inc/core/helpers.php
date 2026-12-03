<?php

if(!defined('ABSPATH')) {
    exist;
}


function pentasync_get_theme_option($key, $default = '') {

    return get_theme_mod($key, $default);
}

function pentasync_get_field($key, $post_id = null){

    if(function_exists('get_field')){

        return get_field($key, $post_id);
    }

    return get_post_meta(
        $post_id ?: get_the_ID(),
        $key,
        true
    );
}
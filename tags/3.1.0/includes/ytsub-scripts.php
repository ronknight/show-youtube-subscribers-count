<?php
    //Add Scripts
    function ytsub_add_scripts(){
        //main css
        wp_enqueue_style('ytsub-main-style', plugins_url( 'css/style.css', YTSUB_PLUGIN_FILE));
        //main js
        wp_enqueue_script('ytsub-main-script', plugins_url( 'js/main.js', YTSUB_PLUGIN_FILE), array(), '3.1.0', true);

        //add google script
        wp_register_script('google', 'https://apis.google.com/js/platform.js', array(), null, true);
        wp_enqueue_script('google');
    }

    add_action('wp_enqueue_scripts', 'ytsub_add_scripts');

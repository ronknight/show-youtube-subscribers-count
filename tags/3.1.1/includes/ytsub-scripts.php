<?php
    //Add Scripts
    function ytsub_add_scripts(){
        //main css
        wp_enqueue_style('ytsub-main-style', plugins_url( 'css/style.css', YTSUB_PLUGIN_FILE), array(), YTSUB_VERSION);
        //main js
        wp_enqueue_script('ytsub-main-script', plugins_url( 'js/main.js', YTSUB_PLUGIN_FILE), array(), YTSUB_VERSION, true);

        //YouTube platform.js, needed to render the subscribe button/count. See "External services" in readme.txt.
        wp_register_script('ytsub-youtube-platform', 'https://apis.google.com/js/platform.js', array(), null, true);
        wp_enqueue_script('ytsub-youtube-platform');
    }

    add_action('wp_enqueue_scripts', 'ytsub_add_scripts');

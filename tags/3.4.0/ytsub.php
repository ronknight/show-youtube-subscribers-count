<?php
/*
Plugin Name:  YT Sub Counter
Plugin URI:   https://www.pinoyitsolution.com
Description:  Display Youtube Subscriber Count
Version:      3.4.0
Author:       Ronknight
Author URI:   https://www.pinoyitsolution.com/portfolio
License:      GPL2
License URI:  https://www.gnu.org/licenses/gpl-2.0.html
Requires at least: 6.3
Requires PHP: 7.4
Text Domain:  show-youtube-subscribers-count
*/

//Exit if directly accessed
if(!defined('ABSPATH')){
    exit;
}

if(!defined('YTSUB_PLUGIN_FILE')){
    define('YTSUB_PLUGIN_FILE', __FILE__);
}

if(!defined('YTSUB_VERSION')){
    define('YTSUB_VERSION', '3.4.0');
}

//Shared settings helpers and markup
require_once(plugin_dir_path(__FILE__).'includes/ytsub-core.php');

//Stand-in button drawn in wp-admin
require_once(plugin_dir_path(__FILE__).'includes/ytsub-preview.php');

//Load Scripts
require_once(plugin_dir_path(__FILE__).'includes/ytsub-scripts.php');

//Shortcode
require_once(plugin_dir_path(__FILE__).'includes/ytsub-shortcode.php');

//Block
require_once(plugin_dir_path(__FILE__).'includes/ytsub-block.php');

//Load Class
require_once(plugin_dir_path(__FILE__).'includes/ytsub-class.php');

//Settings screen. The hooks inside only fire in wp-admin, so this is
//loaded unconditionally rather than behind is_admin().
require_once(plugin_dir_path(__FILE__).'includes/ytsub-settings.php');

//Register Widget
function ytsub_register_widget(){
    register_widget('YT_Sub_Widget');
}

//Hook in function
add_action('widgets_init', 'ytsub_register_widget');

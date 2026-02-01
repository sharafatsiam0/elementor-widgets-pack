<?php
/*
Plugin Name: Elementor-Widgets-Pack
Plugin URI: https://sharafatsiam.com/
Description:  Widgets Pack For elementor.
Version: 1.0.0
Author: Sharafat Siam
Author URI: https://siam.sharafatsiam.com/
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: ewp_ic
Requires Plugins: elementor
*/

 namespace Siam\ElementorWidgetsPack;

defined('ABSPATH') or die;

if(!class_exists(ElementorWidgetsPack::class) && is_readable(__DIR__.'/vendor/autoload.php')){
    require_once __DIR__. '/vendor/autoload.php';
}

class_exists(ElementorWidgetsPack::class) && ElementorWidgetsPack::instance()->init();
?>
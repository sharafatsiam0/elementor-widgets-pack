<?php

namespace Siam\ElementorWidgetsPack;

defined('ABSPATH') or die;

class ElementorWidgetsPack{

    use \Siam\ElementorWidgetsPack\App\Traits\Singleton;

  

    function init(){
        $this->define_constant();
        add_action('plugins_loaded',[$this, "plugin_init"]);
    }


    public function define_constant(){
        define( 'EWP_ADDONES_VERSION', '1.0.0' );
        define( 'EWP_ADDONES_PATH', plugin_dir_path( __DIR__ ) );
        define( 'EWP_ADDONES_URL', plugin_dir_url( __DIR__ ) );


    }

    function plugin_init(){
        $this->plugin_include();
        $this->plugin_hook();
    }

  function plugin_include(){
    
    Widgets\Base::instance()->init();

  }
  function plugin_hook(){
    load_plugin_textdomain( 'ewp_ic', false, EWP_ADDONES_PATH . 'i18/' );
  }
}

?>
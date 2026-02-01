<?php

namespace Siam\ElementorWidgetsPack\Widgets;


defined('ABSPATH') or exit;


class Base{
    use \Siam\ElementorWidgetsPack\App\Traits\Singleton;

    public  function init(){
        add_action( 'elementor/widgets/register',[$this,'register_oembed_widget' ] );

        add_action('wp_enqueue_scripts',[$this, 'register_scripts']);

         ////////////////// register custom Categories for EWP ////////

         add_action( 'elementor/elements/categories_registered',[$this, 'custom_categories_ewp']);


    }
    function register_scripts(){

    //////////////// Info --- Box ---- css ////////////

            wp_register_style( 'EWP-info-box', EWP_ADDONES_URL . "assets/widgets/infoBox.css", [], EWP_ADDONES_VERSION ,'all' );


            ////////// testimonial Card//////////////////
            wp_register_style( 'EWP-TestimonialCard', EWP_ADDONES_URL . "assets/widgets/TestimonialCard.css", [], EWP_ADDONES_VERSION ,'all' );

        
         }

    function custom_categories_ewp($elements_manager){
        

    $elements_manager->add_category(
        'ewp-elementor',
        [
            'title' => __( 'Elementor Widgets Pack', 'textdomain' ),
            'icon'  => 'fa fa-plug',
             'position' => 1,
        ]
    );


    }


    function register_oembed_widget( $widgets_manager ) {

  
       
        $widgets_manager->register( InfoBox::instance() );
        $widgets_manager->register( TestimonialCard::instance() );

    }

 
}

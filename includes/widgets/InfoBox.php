<?php 

namespace Siam\ElementorWidgetsPack\Widgets;


defined('ABSPATH') || exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;

class InfoBox extends Widget_Base{

	
    use \Siam\ElementorWidgetsPack\App\Traits\Singleton;

   
	public function get_name(): string {
		return 'ele-addones-info-widget';
	}


	public function get_title(): string {
		return esc_html__( 'EWP Info Box', 'ewp_ic' );
	}

	
	public function get_icon(): string {
		return 'eicon-info';
	}

	
	public function get_categories(): array {
		return [ 'ewp-elementor' ];
	}

	
	public function get_keywords(): array {
		return [ 'info', 'box', 'Info-box','EWP',];
	}

	public function get_custom_help_url(): string {
		return 'https://developers.elementor.com/docs/widgets/';
	}

	
	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	
	protected function is_dynamic_content(): bool {
		return false;
	}

    public function get_style_depends(): array {
		return [ 'EWP-info-box' ];
	}



	protected function register_controls(): void {

		$this->register_content();
		$this->register_style();

	}

	protected function register_content(){

		
		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Content', 'ewp_ic' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'widget_title',
			[
				'label' => esc_html__( 'Title', 'ewp_ic' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( ' Heading Text Here', 'ewp_ic' ),
				'placeholder' => esc_html__( 'Type your title here', 'ewp_ic' ),
			]
		);

		// $this->add_control(
		// 	'title_tag',
		// 	[
		// 		'label' => esc_html__( 'Title Tag', 'ewp_ic' ),
		// 		'type' => \Elementor\Controls_Manager::SELECT,
		// 		'default' => 'h1',
		// 		'options' => [
		// 			'h1' => esc_html__( 'H1', 'ewp_ic' ),
		// 			'h2' => esc_html__( 'H2', 'ewp_ic' ),
		// 			'h3'  => esc_html__( 'H3', 'ewp_ic' ),
		// 			'h4' => esc_html__( 'H4', 'ewp_ic' ),
		// 			'h5' => esc_html__( 'H5', 'ewp_ic' ),
		// 			'h6' => esc_html__( 'H6', 'ewp_ic' ),
		// 		],
				
		// 	]
		// );

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'background',
				'types' => [ 'classic', 'gradient', 'video' ],
				'selector' => '{{WRAPPER}} .ewp-info-box',
			]
		);

		$this->add_control(
			'widget_description',
			[
				'label' => esc_html__( 'Description', 'ewp_ic' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'rows' => 10,
				'default' => esc_html__( 'Default description', 'ewp_ic' ),
				'placeholder' => esc_html__( 'Type your description here', 'ewp_ic' ),
			]
		);
		
		
		$this->add_control(
			'info_icon',
			[
				'label' => esc_html__( 'Icon', 'ewp_ic' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-bell',
					'library' => 'fa-solid',
				],
				
			]
		);


		$this->end_controls_section();

	}
	
	protected function register_style(){
		
		

		$this->start_controls_section(
			'style_section',
			[
				'label' => esc_html__( 'Style', 'ewp_ic' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'text_color',
			[
				'label' => esc_html__( 'Text Color', 'ewp_ic' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .info-h-text' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
		Group_Control_Typography::get_type(),
		[
			'name' => 'content_typography',
			'label' => esc_html__( 'Heading Typography', 'ewp_ic' ),

			'selector' => '{{WRAPPER}} .info-h-text',
		]
	);


		$this->add_control(
			'bg-color',
			[
				'label' => esc_html__( 'card background color Color', 'ewp_ic' ),
				'type' => Controls_Manager::COLOR,
				'default'=> '#FFCBCB;',
				'selectors' => [
					'{{WRAPPER}} .ewp-info-box' => 'background-color: {{VALUE}}',
				],
			]
		);

		
		$this->add_control(
			'info_text_align',
			[
				'label' => esc_html__( 'Alignment', 'ewp_ic' ),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'ewp_ic' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'ewp_ic' ),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'ewp_ic' ),
						'icon' => 'eicon-text-align-right',
					],
				],
				'default' => 'left',
				'toggle' => true,
				'selectors' => [
					'{{WRAPPER}} .ewp-info-box .info-content' => 'text-align: {{VALUE}} !important;',
				],
			]
		);

		$this->add_responsive_control(
			'width',
			[
				'label' => esc_html__( 'Width', 'ewp_ic' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1000,
						'step' => 5,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'default' => [
					'unit' => '%',
					'size' => 50,
				],
				'selectors' => [
					'{{WRAPPER}} .ewp-info-box' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
		Group_Control_Typography::get_type(),
		[
			'name' => 'content_p_typography',
			'label' => esc_html__( 'Description Typography', 'ewp_ic' ),

			'selector' => '{{WRAPPER}} .ewp-info-box .info-content p',
		]
	);



	
		
		$this->add_control(
    		'icon_color',
			[
				'label' => esc_html__( 'Icon Color', 'ewp_ic' ),
				'type'  => Controls_Manager::COLOR,
				'default' => '#CA2D2D',
				'selectors' => [
					'{{WRAPPER}} .info-icon i'   => 'color: {{VALUE}};',
					'{{WRAPPER}} .info-icon svg' => 'fill: {{VALUE}};',
				],
			]
		);


		
		$this->add_control(
			'icon_bg_color',
			[
				'label' => esc_html__( 'Icon Background Color', 'ewp_ic' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default'=>'#E28686',
				'selectors' => [
					'{{WRAPPER}} .ewp-info-box .info-icon' => 'background-color: {{VALUE}}',
				],
			]
		);


		$this->end_controls_section();
	}
	
	protected function render(): void {
		$settings = $this->get_settings_for_display();
		
		 

		?>
		

        <div class="ewp-info-box">
            <div class="info-icon">
				 <?php
			if ( ! empty( $settings['info_icon']['value'] ) ) {
				\Elementor\Icons_Manager::render_icon(
					$settings['info_icon'],
					[ 'aria-hidden' => 'true' ]
				);
			}
			?>
			</div>
                <div class="info-content">
                    <h3 class="info-h-text"><?php echo $settings['widget_title'] ; ?></h3>
                    <p>
                    <?php echo $settings['widget_description']; ?>
                    </p>
                    </div>
        </div>

		<?php

	}

}
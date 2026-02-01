<?php 

namespace Siam\ElementorWidgetsPack\Widgets;


defined('ABSPATH') || exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Text_Shadow;
use \Elementor\Utils;




class TestimonialCard extends Widget_Base{

	
    use \Siam\ElementorWidgetsPack\App\Traits\Singleton;

   
	public function get_name(): string {
		return 'EWP_Testimonial_Card';
	}


	public function get_title(): string {
		return esc_html__( 'EWP Testimonial Card', 'ewp_ic' );
	}

	
	public function get_icon(): string {
		return 'eicon-review';
	}

	
	public function get_categories(): array {
		return [ 'ewp-elementor' ];
	}

	
	public function get_keywords(): array {
		return [ 'Card', 'Testimonial', 'Testimonial Card','EWP' ];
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
		return [ 'EWP-TestimonialCard' ];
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
			'rating',
			[
				'label' => esc_html__( 'Rating', 'ewp_ic' ),
				'type'  => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 5,
						'step'=> 1,
					],
				],
				'default' => [
					'size' => 5,
				],
			]
		);



		$this->add_control(
			'item_description',
			[
				'label' => esc_html__( 'Description', 'ewp_ic' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'rows' => 10,
				'default' => esc_html__( 'Amazing experience! The quality of service and attention to detail was outstanding. Highly recommended.', 'ewp_ic' ),
				'placeholder' => esc_html__( 'Type your description here', 'ewp_ic' ),
			]
		);

		$this->add_control(
			'author_name',
			[
				'label' => esc_html__( 'Author Name', 'ewp_ic' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__( 'Jhone Doe', 'ewp_ic' ),
				'placeholder' => esc_html__( 'Type your title here', 'ewp_ic' ),
			]
		);

		$this->add_control(
			'author-role',
			[
				'label'       => esc_html__( 'Role', 'ewp_ic' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'UI/UX Designer', 'ewp_ic' ),
				'placeholder' => esc_html__( 'Enter role', 'ewp_ic' ),
				'label_block' => true,
			]
		);


		$this->add_control(
			'author_image',
			[
				'label' => esc_html__( 'Choose Image', 'ewp_ic' ),
				'type' => Controls_Manager::MEDIA,
				'default' => [
					'url' => Utils::get_placeholder_image_src(),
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
			'star_color',
			[
				'label' => esc_html__( 'Star Color', 'ewp_ic' ),
				'type'  => Controls_Manager::COLOR,
				'default' => '#FFC107',
				'selectors' => [
					'{{WRAPPER}} .eicon-star' => 'color: {{VALUE}};',
				],
			]
		);


		$this->add_control(
			'bg-card',
			[
				'label' => esc_html__( 'Card Background Color', 'ewp_ic' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ewp-testimonial-card' => 'Background: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'content_typography',
				'selector' => '{{WRAPPER}} .testimonial-text',
			]
		);

		$this->add_control(
			'testimonial-text-color',
			[
				'label' => esc_html__( 'Testimonial Text color', 'ewp_ic' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .testimonial-text' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'testimonial-name-color',
			[
				'label' => esc_html__( 'Name Text color', 'ewp_ic' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ewp-testimonial-card .testimonial-user h4' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'testimonial-role-color',
			[
				'label' => esc_html__( 'Role Text color', 'ewp_ic' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ewp-testimonial-card  .testimonial-user span' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'card-width',
			[
				'label' => esc_html__( 'Card Width', 'ewp_ic' ),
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
					'{{WRAPPER}} .ewp-testimonial-card' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);



		$this->add_control(
    'spacing',
    [
        'label' => __('Spacing', 'textdomain'),
        'type' => \Elementor\Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em'],
        'range' => [
            'px' => [
                'min' => 0,
                'max' => 100,
            ],
        ],
        'selectors' => [
            '{{WRAPPER}} .ewp-testimonial-card .testimonial-user' => 'margin-top: {{SIZE}}{{UNIT}};',
            
        ],
    ]
);

		


		$this->end_controls_section();
	}
	
	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$tag      = $settings['title_tag'] ?? 'h2';


		?>


		<div class="ewp-testimonial-card">

		<?php

		$rating = intval( $settings['rating']['size'] );

		for ( $i = 1; $i <= 5; $i++ ) {
			if ( $i <= $rating ) {
				echo '<i class="eicon-star"></i>';
			} else {
				echo '<i class="eicon-star-o"></i>';
			}
		}

		?>

			<p class="testimonial-text">
				<?php echo $settings['item_description']; ?>
			</p>

				<div class="testimonial-user">
					<?php  
				if ( ! empty( $settings['author_image']['url'] ) ) {
			echo '<img src="' . esc_url( $settings['author_image']['url'] ) . '" alt="Author Image">';
			
				}

				?>
				<div>
				<h4><?php echo $settings['author_name']; ?></h4>
				<span><?php echo $settings['author-role']; ?></span>
				</div>
				</div>

		</div>
		
		<?php

	}

}
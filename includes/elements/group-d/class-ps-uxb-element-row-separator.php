<?php
/**
 * Element: Row Separator (đường phân cách dạng sóng, chéo, zigzag...).
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Element_Row_Separator
 */
class PS_UXB_Element_Row_Separator extends PS_UXB_Element {

	/**
	 * Shortcode tag.
	 *
	 * @var string
	 */
	protected $tag = 'ps_uxb_row_separator';

	/**
	 * Tên element.
	 *
	 * @return string
	 */
	public function get_name() {
		return __( 'Row Separator', 'ps-boost-elements-for-ux-builder' );
	}

	/**
	 * Nhóm.
	 *
	 * @return string
	 */
	public function get_category() {
		return __( 'PS Addons — Content', 'ps-boost-elements-for-ux-builder' );
	}

	/**
	 * Nhãn cây layout.
	 *
	 * @return string
	 */
	public function get_info() {
		return '{{ shape }}';
	}

	/**
	 * CSS.
	 *
	 * @return array
	 */
	public function get_styles() {
		return array( 'row-separator' => array() );
	}

	/**
	 * Danh sách hình dạng (đường path của SVG, viewBox 0 0 1200 120).
	 *
	 * @return array<string,string>
	 */
	protected function shapes() {
		return array(
			'wave'      => 'M0,64 C200,120 400,0 600,48 C800,96 1000,16 1200,64 L1200,120 L0,120 Z',
			'wave-soft' => 'M0,80 C300,20 900,140 1200,60 L1200,120 L0,120 Z',
			'curve'     => 'M0,120 C300,0 900,0 1200,120 Z',
			'curve-down' => 'M0,0 C300,120 900,120 1200,0 L1200,120 L0,120 Z',
			'diagonal'  => 'M0,120 L1200,0 L1200,120 Z',
			'diagonal-reverse' => 'M0,0 L1200,120 L0,120 Z',
			'triangle'  => 'M600,0 L1200,120 L0,120 Z',
			'zigzag'    => 'M0,120 L150,40 L300,120 L450,40 L600,120 L750,40 L900,120 L1050,40 L1200,120 L1200,120 L0,120 Z',
			'arrow'     => 'M0,0 L600,90 L1200,0 L1200,120 L0,120 Z',
			'cloud'     => 'M0,120 L0,80 C60,40 120,110 180,70 C240,30 300,100 360,64 C420,28 480,96 540,62 C600,28 660,98 720,66 C780,34 840,100 900,68 C960,36 1020,102 1080,72 C1140,42 1170,84 1200,72 L1200,120 Z',
			'split'     => 'M0,120 L0,60 L520,60 L600,0 L680,60 L1200,60 L1200,120 Z',
		);
	}

	/**
	 * Field cấu hình.
	 *
	 * @return array
	 */
	public function get_fields() {
		return array(
			'shape'      => array(
				'type'    => 'select',
				'heading' => __( 'Shape', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'wave',
				'options' => array(
					'wave'             => __( 'Wave', 'ps-boost-elements-for-ux-builder' ),
					'wave-soft'        => __( 'Soft wave', 'ps-boost-elements-for-ux-builder' ),
					'curve'            => __( 'Curve up', 'ps-boost-elements-for-ux-builder' ),
					'curve-down'       => __( 'Curve down', 'ps-boost-elements-for-ux-builder' ),
					'diagonal'         => __( 'Diagonal', 'ps-boost-elements-for-ux-builder' ),
					'diagonal-reverse' => __( 'Reverse diagonal', 'ps-boost-elements-for-ux-builder' ),
					'triangle'         => __( 'Triangle', 'ps-boost-elements-for-ux-builder' ),
					'zigzag'           => __( 'Zigzag', 'ps-boost-elements-for-ux-builder' ),
					'arrow'            => __( 'Arrow', 'ps-boost-elements-for-ux-builder' ),
					'cloud'            => __( 'Cloud', 'ps-boost-elements-for-ux-builder' ),
					'split'            => __( 'Split center', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'color'      => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Shape color (usually the next section background)', 'ps-boost-elements-for-ux-builder' ),
				'default' => '#ffffff',
			),
			'bg'         => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Background color behind shape', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'height'     => array(
				'type'    => 'slider',
				'heading' => __( 'Height (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 90,
				'config'  => array(
					'min'  => 20,
					'max'  => 300,
					'step' => 5,
				),
			),
			'flip_x'     => array(
				'type'    => 'checkbox',
				'heading' => __( 'Flip horizontally', 'ps-boost-elements-for-ux-builder' ),
				'default' => false,
			),
			'flip_y'     => array(
				'type'    => 'checkbox',
				'heading' => __( 'Flip vertically', 'ps-boost-elements-for-ux-builder' ),
				'default' => false,
			),
			'full_width' => array(
				'type'    => 'checkbox',
				'heading' => __( 'Fill the container width', 'ps-boost-elements-for-ux-builder' ),
				'default' => true,
			),
			'offset'     => array(
				'type'    => 'slider',
				'heading' => __( 'Vertical offset (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 0,
				'config'  => array(
					'min'  => -200,
					'max'  => 200,
					'step' => 5,
				),
			),
		) + $this->css_class_field();
	}

	/**
	 * Render.
	 *
	 * @param array  $atts Thuộc tính.
	 * @param string $content Nội dung.
	 * @return string
	 */
	public function render( $atts, $content = '' ) {
		$shapes = $this->shapes();
		$shape  = PS_UXB_Helpers::one_of( $atts['shape'], array_keys( $shapes ), 'wave' );
		$offset = PS_UXB_Helpers::sanitize_int( $atts['offset'], -200, 200, 0 );

		$svg_class = PS_UXB_Helpers::class_names(
			array(
				'ps-uxb-separator__svg',
				PS_UXB_Helpers::to_bool( $atts['flip_x'] ) ? 'ps-uxb-separator__svg--flip-x' : '',
				PS_UXB_Helpers::to_bool( $atts['flip_y'] ) ? 'ps-uxb-separator__svg--flip-y' : '',
			)
		);

		$wrapper_class = PS_UXB_Helpers::class_names(
			array(
				'ps-uxb-separator',
				PS_UXB_Helpers::to_bool( $atts['full_width'] ) ? 'ps-uxb-separator--full' : '',
				$this->animation_class( $atts ),
				$atts['class'],
			)
		);

		$wrapper_style = PS_UXB_Helpers::style_attr(
			array(
				'--ps-sep-height' => PS_UXB_Helpers::sanitize_int( $atts['height'], 20, 300, 90 ) . 'px',
				'background-color' => PS_UXB_Helpers::sanitize_color( $atts['bg'], '' ),
				'margin-top'       => 0 !== $offset ? $offset . 'px' : '',
			)
		);

		$html  = '<div class="' . esc_attr( $wrapper_class ) . '"' . $wrapper_style . $this->animation_attrs( $atts ) . ' aria-hidden="true">';
		$html .= '<svg class="' . esc_attr( $svg_class ) . '" viewBox="0 0 1200 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg" focusable="false">';
		$html .= '<path d="' . esc_attr( $shapes[ $shape ] ) . '" fill="' . esc_attr( PS_UXB_Helpers::sanitize_color( $atts['color'], '#ffffff' ) ) . '"></path>';
		$html .= '</svg></div>';

		return $html;
	}
}

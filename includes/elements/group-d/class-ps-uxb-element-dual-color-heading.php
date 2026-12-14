<?php
/**
 * Element: Dual Color Heading.
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Element_Dual_Color_Heading
 */
class PS_UXB_Element_Dual_Color_Heading extends PS_UXB_Element {

	/**
	 * Shortcode tag.
	 *
	 * @var string
	 */
	protected $tag = 'ps_uxb_dual_heading';

	/**
	 * Tên element.
	 *
	 * @return string
	 */
	public function get_name() {
		return __( 'Dual Color Heading', 'ps-boost-elements-for-ux-builder' );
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
		return '{{ text_1 }} {{ text_2 }}';
	}

	/**
	 * CSS.
	 *
	 * @return array
	 */
	public function get_styles() {
		return array( 'dual-heading' => array() );
	}

	/**
	 * Field cấu hình.
	 *
	 * @return array
	 */
	public function get_fields() {
		return array(
			'text_1'    => array(
				'type'    => 'textfield',
				'heading' => __( 'First text part', 'ps-boost-elements-for-ux-builder' ),
				'default' => __( 'Solutions', 'ps-boost-elements-for-ux-builder' ),
			),
			'text_2'    => array(
				'type'    => 'textfield',
				'heading' => __( 'Second text part', 'ps-boost-elements-for-ux-builder' ),
				'default' => __( 'that work', 'ps-boost-elements-for-ux-builder' ),
			),
			'layout'    => array(
				'type'    => 'select',
				'heading' => __( 'Layout', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'inline',
				'options' => array(
					'inline' => __( 'Same line', 'ps-boost-elements-for-ux-builder' ),
					'stack'  => __( 'Two lines', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'tag'       => array(
				'type'    => 'select',
				'heading' => __( 'HTML tag', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'h2',
				'options' => array(
					'h1'  => 'H1',
					'h2'  => 'H2',
					'h3'  => 'H3',
					'h4'  => 'H4',
					'h5'  => 'H5',
					'h6'  => 'H6',
					'div' => 'DIV',
				),
			),
			'color_1'   => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Color part 1', 'ps-boost-elements-for-ux-builder' ),
				'default' => '#1f2933',
			),
			'color_2'   => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Color part 2', 'ps-boost-elements-for-ux-builder' ),
				'default' => '#446084',
			),
			'weight_1'  => array(
				'type'    => 'select',
				'heading' => __( 'Weight part 1', 'ps-boost-elements-for-ux-builder' ),
				'default' => '400',
				'options' => array(
					'300' => __( 'Light', 'ps-boost-elements-for-ux-builder' ),
					'400' => __( 'Normal', 'ps-boost-elements-for-ux-builder' ),
					'600' => __( 'Medium', 'ps-boost-elements-for-ux-builder' ),
					'700' => __( 'Bold', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'weight_2'  => array(
				'type'    => 'select',
				'heading' => __( 'Weight part 2', 'ps-boost-elements-for-ux-builder' ),
				'default' => '700',
				'options' => array(
					'300' => __( 'Light', 'ps-boost-elements-for-ux-builder' ),
					'400' => __( 'Normal', 'ps-boost-elements-for-ux-builder' ),
					'600' => __( 'Medium', 'ps-boost-elements-for-ux-builder' ),
					'700' => __( 'Bold', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'size'      => array(
				'type'    => 'slider',
				'heading' => __( 'Font size (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 38,
				'config'  => array(
					'min'  => 12,
					'max'  => 120,
					'step' => 1,
				),
			),
			'align'     => array(
				'type'    => 'select',
				'heading' => __( 'Alignment', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'left',
				'options' => array(
					'left'   => __( 'Left', 'ps-boost-elements-for-ux-builder' ),
					'center' => __( 'Center', 'ps-boost-elements-for-ux-builder' ),
					'right'  => __( 'Right', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'separator' => array(
				'type'    => 'textfield',
				'heading' => __( 'Separator character (optional)', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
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
		$tag    = PS_UXB_Helpers::one_of( $atts['tag'], array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div' ), 'h2' );
		$layout = PS_UXB_Helpers::one_of( $atts['layout'], array( 'inline', 'stack' ), 'inline' );
		$align  = PS_UXB_Helpers::one_of( $atts['align'], array( 'left', 'center', 'right' ), 'left' );
		$separator = trim( (string) $atts['separator'] );

		$wrapper_class = PS_UXB_Helpers::class_names(
			array(
				'ps-uxb-dualheading',
				'ps-uxb-dualheading--' . $layout,
				'ps-uxb-dualheading--align-' . $align,
				$this->animation_class( $atts ),
				$atts['class'],
			)
		);

		$wrapper_style = PS_UXB_Helpers::style_attr(
			array(
				'--ps-dh-size'     => PS_UXB_Helpers::sanitize_int( $atts['size'], 12, 120, 38 ) . 'px',
				'--ps-dh-color-1'  => PS_UXB_Helpers::sanitize_color( $atts['color_1'], '#1f2933' ),
				'--ps-dh-color-2'  => PS_UXB_Helpers::sanitize_color( $atts['color_2'], '#446084' ),
				'--ps-dh-weight-1' => PS_UXB_Helpers::one_of( $atts['weight_1'], array( '300', '400', '600', '700' ), '400' ),
				'--ps-dh-weight-2' => PS_UXB_Helpers::one_of( $atts['weight_2'], array( '300', '400', '600', '700' ), '700' ),
			)
		);

		$html  = '<' . $tag . ' class="' . esc_attr( $wrapper_class ) . '"' . $wrapper_style . $this->animation_attrs( $atts ) . '>';
		$html .= '<span class="ps-uxb-dualheading__part ps-uxb-dualheading__part--1">' . esc_html( $atts['text_1'] ) . '</span>';

		if ( '' !== $separator ) {
			$html .= '<span class="ps-uxb-dualheading__sep">' . esc_html( $separator ) . '</span>';
		} elseif ( 'inline' === $layout ) {
			$html .= ' ';
		}

		$html .= '<span class="ps-uxb-dualheading__part ps-uxb-dualheading__part--2">' . esc_html( $atts['text_2'] ) . '</span>';
		$html .= '</' . $tag . '>';

		return $html;
	}
}

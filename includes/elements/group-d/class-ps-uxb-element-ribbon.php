<?php
/**
 * Element: Ribbon Widget (dải ruy băng ở góc box/ảnh).
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Element_Ribbon
 */
class PS_UXB_Element_Ribbon extends PS_UXB_Element {

	/**
	 * Shortcode tag.
	 *
	 * @var string
	 */
	protected $tag = 'ps_uxb_ribbon';

	/**
	 * Cho phép kéo element khác vào bên trong.
	 *
	 * @var bool
	 */
	protected $container = true;

	/**
	 * Tên element.
	 *
	 * @return string
	 */
	public function get_name() {
		return __( 'Ribbon', 'ps-boost-elements-for-ux-builder' );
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
		return '{{ text }}';
	}

	/**
	 * CSS.
	 *
	 * @return array
	 */
	public function get_styles() {
		return array( 'ribbon' => array() );
	}

	/**
	 * Field cấu hình.
	 *
	 * @return array
	 */
	public function get_fields() {
		return array(
			'text'      => array(
				'type'    => 'textfield',
				'heading' => __( 'Ribbon text', 'ps-boost-elements-for-ux-builder' ),
				'default' => __( 'NEW', 'ps-boost-elements-for-ux-builder' ),
			),
			'style'     => array(
				'type'    => 'select',
				'heading' => __( 'Ribbon style', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'corner',
				'options' => array(
					'corner' => __( 'Corner diagonal', 'ps-boost-elements-for-ux-builder' ),
					'flag'   => __( 'Pennant', 'ps-boost-elements-for-ux-builder' ),
					'strip'  => __( 'Horizontal band', 'ps-boost-elements-for-ux-builder' ),
					'badge'  => __( 'Circle badge', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'position'  => array(
				'type'    => 'select',
				'heading' => __( 'Position', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'top-right',
				'options' => array(
					'top-left'     => __( 'Top — left', 'ps-boost-elements-for-ux-builder' ),
					'top-right'    => __( 'Top — right', 'ps-boost-elements-for-ux-builder' ),
					'bottom-left'  => __( 'Bottom — left', 'ps-boost-elements-for-ux-builder' ),
					'bottom-right' => __( 'Bottom — right', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'bg'        => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Ribbon background color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '#d64545',
			),
			'color'     => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Text color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '#ffffff',
			),
			'font_size' => array(
				'type'    => 'slider',
				'heading' => __( 'Font size (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 13,
				'config'  => array(
					'min'  => 8,
					'max'  => 40,
					'step' => 1,
				),
			),
			'image'     => array(
				'type'    => 'image',
				'heading' => __( 'Image inside frame (optional)', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'height'    => array(
				'type'    => 'slider',
				'heading' => __( 'Minimum frame height (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 0,
				'config'  => array(
					'min'  => 0,
					'max'  => 600,
					'step' => 10,
				),
			),
			'radius'    => array(
				'type'    => 'slider',
				'heading' => __( 'Frame radius (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 8,
				'config'  => array(
					'min'  => 0,
					'max'  => 40,
					'step' => 1,
				),
			),
		) + $this->css_class_field();
	}

	/**
	 * Render.
	 *
	 * @param array  $atts Thuộc tính.
	 * @param string $content Nội dung bên trong khung.
	 * @return string
	 */
	public function render( $atts, $content = '' ) {
		$style    = PS_UXB_Helpers::one_of( $atts['style'], array( 'corner', 'flag', 'strip', 'badge' ), 'corner' );
		$position = PS_UXB_Helpers::one_of( $atts['position'], array( 'top-left', 'top-right', 'bottom-left', 'bottom-right' ), 'top-right' );

		$wrapper_class = PS_UXB_Helpers::class_names(
			array(
				'ps-uxb-ribbon',
				'ps-uxb-ribbon--' . $style,
				'ps-uxb-ribbon--' . $position,
				$this->animation_class( $atts ),
				$atts['class'],
			)
		);

		$height = PS_UXB_Helpers::sanitize_int( $atts['height'], 0, 600, 0 );

		$wrapper_style = PS_UXB_Helpers::style_attr(
			array(
				'--ps-ribbon-bg'     => PS_UXB_Helpers::sanitize_color( $atts['bg'], '#d64545' ),
				'--ps-ribbon-color'  => PS_UXB_Helpers::sanitize_color( $atts['color'], '#ffffff' ),
				'--ps-ribbon-size'   => PS_UXB_Helpers::sanitize_int( $atts['font_size'], 8, 40, 13 ) . 'px',
				'--ps-ribbon-radius' => PS_UXB_Helpers::sanitize_int( $atts['radius'], 0, 40, 8 ) . 'px',
				'min-height'         => $height > 0 ? $height . 'px' : '',
			)
		);

		$inner = '';

		if ( ! empty( $atts['image'] ) ) {
			$inner .= PS_UXB_Helpers::image( $atts['image'], 'large', $atts['text'], 'ps-uxb-ribbon__image' );
		}

		if ( '' !== trim( (string) $content ) ) {
			$inner .= '<div class="ps-uxb-ribbon__content">' . $this->inner_html( $content ) . '</div>';
		}

		$html  = '<div class="' . esc_attr( $wrapper_class ) . '"' . $wrapper_style . $this->animation_attrs( $atts ) . '>';
		$html .= $inner;
		$html .= '<span class="ps-uxb-ribbon__tag"><span class="ps-uxb-ribbon__text">' . esc_html( $atts['text'] ) . '</span></span>';
		$html .= '</div>';

		return $html;
	}
}

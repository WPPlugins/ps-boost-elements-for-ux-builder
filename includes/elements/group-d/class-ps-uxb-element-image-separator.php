<?php
/**
 * Element: Image Separator (dùng ảnh làm đường phân cách).
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Element_Image_Separator
 */
class PS_UXB_Element_Image_Separator extends PS_UXB_Element {

	/**
	 * Shortcode tag.
	 *
	 * @var string
	 */
	protected $tag = 'ps_uxb_image_separator';

	/**
	 * Tên element.
	 *
	 * @return string
	 */
	public function get_name() {
		return __( 'Image Separator', 'ps-boost-elements-for-ux-builder' );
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
	 * CSS.
	 *
	 * @return array
	 */
	public function get_styles() {
		return array( 'image-separator' => array() );
	}

	/**
	 * Field cấu hình.
	 *
	 * @return array
	 */
	public function get_fields() {
		return array(
			'image'      => array(
				'type'    => 'image',
				'heading' => __( 'Decorative image', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'mode'       => array(
				'type'    => 'select',
				'heading' => __( 'Display style', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'center',
				'options' => array(
					'center' => __( 'Image centered with lines on both sides', 'ps-boost-elements-for-ux-builder' ),
					'single' => __( 'Image only', 'ps-boost-elements-for-ux-builder' ),
					'repeat' => __( 'Repeat horizontally as a pattern', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'width'      => array(
				'type'       => 'slider',
				'heading'    => __( 'Image width (px)', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 120,
				'config'     => array(
					'min'  => 20,
					'max'  => 900,
					'step' => 5,
				),
				'conditions' => 'mode !== "repeat"',
			),
			'height'     => array(
				'type'       => 'slider',
				'heading'    => __( 'Pattern strip height (px)', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 40,
				'config'     => array(
					'min'  => 10,
					'max'  => 200,
					'step' => 2,
				),
				'conditions' => 'mode === "repeat"',
			),
			'align'      => array(
				'type'    => 'select',
				'heading' => __( 'Alignment', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'center',
				'options' => array(
					'left'   => __( 'Left', 'ps-boost-elements-for-ux-builder' ),
					'center' => __( 'Center', 'ps-boost-elements-for-ux-builder' ),
					'right'  => __( 'Right', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'line_color' => array(
				'type'       => 'colorpicker',
				'heading'    => __( 'Line color', 'ps-boost-elements-for-ux-builder' ),
				'default'    => '#e2e6ec',
				'conditions' => 'mode === "center"',
			),
			'line_style' => array(
				'type'       => 'select',
				'heading'    => __( 'Line style', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 'solid',
				'options'    => array(
					'solid'  => __( 'Solid', 'ps-boost-elements-for-ux-builder' ),
					'dashed' => __( 'Dashed', 'ps-boost-elements-for-ux-builder' ),
					'dotted' => __( 'Dotted', 'ps-boost-elements-for-ux-builder' ),
					'double' => __( 'Double', 'ps-boost-elements-for-ux-builder' ),
				),
				'conditions' => 'mode === "center"',
			),
			'spacing'    => array(
				'type'    => 'slider',
				'heading' => __( 'Vertical spacing (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 24,
				'config'  => array(
					'min'  => 0,
					'max'  => 120,
					'step' => 2,
				),
			),
			'gap'        => array(
				'type'       => 'slider',
				'heading'    => __( 'Image-to-line gap (px)', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 16,
				'config'     => array(
					'min'  => 0,
					'max'  => 80,
					'step' => 2,
				),
				'conditions' => 'mode === "center"',
			),
			'opacity'    => array(
				'type'    => 'slider',
				'heading' => __( 'Image opacity (%)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 100,
				'config'  => array(
					'min'  => 10,
					'max'  => 100,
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
	public function render_builder( $atts, $content = '' ) {
		// Chưa chọn ảnh thì vẫn phải có DOM để trình dựng chọn được element.
		if ( empty( $atts['image'] ) ) {
			return '<div class="ps-uxb-imgsep ps-uxb-imgsep--placeholder">'
				. esc_html__( 'Image separator — choose an image in the element settings.', 'ps-boost-elements-for-ux-builder' )
				. '</div>';
		}

		return $this->render( $atts, $content );
	}

	/**
	 * Render.
	 *
	 * @param array  $atts Thuộc tính.
	 * @param string $content Nội dung.
	 * @return string
	 */
	public function render( $atts, $content = '' ) {
		if ( empty( $atts['image'] ) ) {
			return '';
		}

		$mode  = PS_UXB_Helpers::one_of( $atts['mode'], array( 'center', 'single', 'repeat' ), 'center' );
		$align = PS_UXB_Helpers::one_of( $atts['align'], array( 'left', 'center', 'right' ), 'center' );
		$line_style = PS_UXB_Helpers::one_of( $atts['line_style'], array( 'solid', 'dashed', 'dotted', 'double' ), 'solid' );

		$wrapper_class = PS_UXB_Helpers::class_names(
			array(
				'ps-uxb-imgsep',
				'ps-uxb-imgsep--' . $mode,
				'ps-uxb-imgsep--align-' . $align,
				'ps-uxb-imgsep--line-' . $line_style,
				$this->animation_class( $atts ),
				$atts['class'],
			)
		);

		$wrapper_style = PS_UXB_Helpers::style_attr(
			array(
				'--ps-is-width'   => PS_UXB_Helpers::sanitize_int( $atts['width'], 20, 900, 120 ) . 'px',
				'--ps-is-height'  => PS_UXB_Helpers::sanitize_int( $atts['height'], 10, 200, 40 ) . 'px',
				'--ps-is-line'    => PS_UXB_Helpers::sanitize_color( $atts['line_color'], '#e2e6ec' ),
				'--ps-is-style'   => $line_style,
				'--ps-is-gap'     => PS_UXB_Helpers::sanitize_int( $atts['gap'], 0, 80, 16 ) . 'px',
				'--ps-is-opacity' => PS_UXB_Helpers::sanitize_int( $atts['opacity'], 10, 100, 100 ) / 100,
				'margin-top'      => PS_UXB_Helpers::sanitize_int( $atts['spacing'], 0, 120, 24 ) . 'px',
				'margin-bottom'   => PS_UXB_Helpers::sanitize_int( $atts['spacing'], 0, 120, 24 ) . 'px',
			)
		);

		if ( 'repeat' === $mode ) {
			$url = PS_UXB_Helpers::image_url( $atts['image'], 'full' );
			$pattern_class = $url ? 'ps-uxb-imgsep__pattern' : 'ps-uxb-imgsep__pattern ps-uxb-imgsep__pattern--fallback';

			$repeat_style = PS_UXB_Helpers::style_attr(
				array(
					'background-image' => $url ? 'url(' . esc_url( $url ) . ')' : '',
				)
			);

			return '<div class="' . esc_attr( $wrapper_class ) . '"' . $wrapper_style . $this->animation_attrs( $atts ) . ' aria-hidden="true">'
				. '<span class="' . esc_attr( $pattern_class ) . '"' . $repeat_style . '></span></div>';
		}

		$image = PS_UXB_Helpers::image( $atts['image'], 'medium', '', 'ps-uxb-imgsep__image' );
		if ( '' === $image ) {
			$image = '<span class="ps-uxb-imgsep__fallback" aria-hidden="true"></span>';
		}

		$html = '<div class="' . esc_attr( $wrapper_class ) . '"' . $wrapper_style . $this->animation_attrs( $atts ) . ' aria-hidden="true">';

		if ( 'center' === $mode ) {
			$html .= '<span class="ps-uxb-imgsep__line"></span>';
		}

		$html .= '<span class="ps-uxb-imgsep__media">' . $image . '</span>';

		if ( 'center' === $mode ) {
			$html .= '<span class="ps-uxb-imgsep__line"></span>';
		}

		$html .= '</div>';

		return $html;
	}
}

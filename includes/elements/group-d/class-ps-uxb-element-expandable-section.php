<?php
/**
 * Element: Expandable Section (thu gọn / mở rộng).
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Element_Expandable_Section
 */
class PS_UXB_Element_Expandable_Section extends PS_UXB_Element {

	/**
	 * Shortcode tag.
	 *
	 * @var string
	 */
	protected $tag = 'ps_uxb_expandable';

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
		return __( 'Expandable Section', 'ps-boost-elements-for-ux-builder' );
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
		return '{{ more_text }}';
	}

	/**
	 * CSS.
	 *
	 * @return array
	 */
	public function get_styles() {
		return array( 'expandable' => array() );
	}

	/**
	 * JS.
	 *
	 * @return array
	 */
	public function get_scripts() {
		return array( 'expandable' => array( 'animation' ) );
	}

	/**
	 * Field cấu hình.
	 *
	 * @return array
	 */
	public function get_fields() {
		return array(
			'text'          => array(
				'type'    => 'textarea',
				'heading' => __( 'Content (leave blank when using child elements)', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'collapsed'     => array(
				'type'    => 'slider',
				'heading' => __( 'Collapsed height (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 160,
				'config'  => array(
					'min'  => 40,
					'max'  => 800,
					'step' => 10,
				),
			),
			'more_text'     => array(
				'type'    => 'textfield',
				'heading' => __( 'Expand button text', 'ps-boost-elements-for-ux-builder' ),
				'default' => __( 'Show more', 'ps-boost-elements-for-ux-builder' ),
			),
			'less_text'     => array(
				'type'    => 'textfield',
				'heading' => __( 'Collapse button text', 'ps-boost-elements-for-ux-builder' ),
				'default' => __( 'Show less', 'ps-boost-elements-for-ux-builder' ),
			),
			'button_style'  => array(
				'type'    => 'select',
				'heading' => __( 'Button style', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'link',
				'options' => array(
					'link'    => __( 'Link', 'ps-boost-elements-for-ux-builder' ),
					'solid'   => __( 'Solid background', 'ps-boost-elements-for-ux-builder' ),
					'outline' => __( 'Outline', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'button_align'  => array(
				'type'    => 'select',
				'heading' => __( 'Button position', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'center',
				'options' => array(
					'left'   => __( 'Left', 'ps-boost-elements-for-ux-builder' ),
					'center' => __( 'Center', 'ps-boost-elements-for-ux-builder' ),
					'right'  => __( 'Right', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'fade'          => array(
				'type'    => 'checkbox',
				'heading' => __( 'Fade the bottom when collapsed', 'ps-boost-elements-for-ux-builder' ),
				'default' => true,
			),
			'fade_color'    => array(
				'type'       => 'colorpicker',
				'heading'    => __( 'Fade background color (match the page background)', 'ps-boost-elements-for-ux-builder' ),
				'default'    => '#ffffff',
				'conditions' => 'fade === true',
			),
			'accent'        => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Button accent color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '#446084',
			),
			'open_default'  => array(
				'type'    => 'checkbox',
				'heading' => __( 'Open on page load', 'ps-boost-elements-for-ux-builder' ),
				'default' => false,
			),
			'duration'      => array(
				'type'    => 'slider',
				'heading' => __( 'Open/close duration (ms)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 400,
				'config'  => array(
					'min'  => 100,
					'max'  => 1500,
					'step' => 50,
				),
			),
			'show_icon'     => array(
				'type'    => 'checkbox',
				'heading' => __( 'Show button arrow', 'ps-boost-elements-for-ux-builder' ),
				'default' => true,
			),
		) + $this->css_class_field();
	}

	/**
	 * Render trong trình dựng: luôn mở, không cắt chiều cao.
	 *
	 * @param array  $atts Thuộc tính.
	 * @param string $content Nội dung.
	 * @return string
	 */
	public function render_builder( $atts, $content = '' ) {
		$body = '';

		if ( '' !== trim( (string) $atts['text'] ) ) {
			$body .= wp_kses_post( wpautop( $atts['text'] ) );
		}

		$body .= $this->inner_html( $content );

		$wrapper_class = PS_UXB_Helpers::class_names(
			array(
				'ps-uxb-expandable',
				'ps-uxb-expandable--builder',
				'is-open',
				$atts['class'],
			)
		);

		return '<div class="' . esc_attr( $wrapper_class ) . '"><div class="ps-uxb-expandable__body">'
			. '<div class="ps-uxb-expandable__inner">' . $body . '</div>'
			. '</div></div>';
	}

	/**
	 * Render.
	 *
	 * @param array  $atts Thuộc tính.
	 * @param string $content Nội dung.
	 * @return string
	 */
	public function render( $atts, $content = '' ) {
		$body = '';

		if ( '' !== trim( (string) $atts['text'] ) ) {
			$body .= wp_kses_post( wpautop( $atts['text'] ) );
		}

		if ( '' !== trim( (string) $content ) ) {
			$body .= $this->inner_html( $content );
		}

		if ( '' === trim( $body ) ) {
			return '';
		}

		$align       = PS_UXB_Helpers::one_of( $atts['button_align'], array( 'left', 'center', 'right' ), 'center' );
		$btn_style   = PS_UXB_Helpers::one_of( $atts['button_style'], array( 'link', 'solid', 'outline' ), 'link' );
		$open        = PS_UXB_Helpers::to_bool( $atts['open_default'] );
		$uid         = PS_UXB_Helpers::uid( 'ps-uxb-expandable' );
		$duration    = PS_UXB_Helpers::sanitize_int( $atts['duration'], 100, 1500, 400 );

		$wrapper_class = PS_UXB_Helpers::class_names(
			array(
				'ps-uxb-expandable',
				'ps-uxb-expandable--btn-' . $btn_style,
				'ps-uxb-expandable--align-' . $align,
				PS_UXB_Helpers::to_bool( $atts['fade'] ) ? 'ps-uxb-expandable--fade' : '',
				$open ? 'is-open' : '',
				$this->animation_class( $atts ),
				$atts['class'],
			)
		);

		$wrapper_style = PS_UXB_Helpers::style_attr(
			array(
				'--ps-ex-height'   => PS_UXB_Helpers::sanitize_int( $atts['collapsed'], 40, 800, 160 ) . 'px',
				'--ps-ex-fade'     => PS_UXB_Helpers::sanitize_color( $atts['fade_color'], '#ffffff' ),
				'--ps-ex-accent'   => PS_UXB_Helpers::sanitize_color( $atts['accent'], '#446084' ),
				'--ps-ex-duration' => $duration . 'ms',
			)
		);

		$html  = '<div class="' . esc_attr( $wrapper_class ) . '"' . $wrapper_style . $this->animation_attrs( $atts ) . '>';
		$html .= '<div class="ps-uxb-expandable__body" id="' . esc_attr( $uid ) . '">';
		$html .= '<div class="ps-uxb-expandable__inner">' . $body . '</div>';
		$html .= '<span class="ps-uxb-expandable__mask" aria-hidden="true"></span>';
		$html .= '</div>';

		$html .= sprintf(
			'<div class="ps-uxb-expandable__action"><button type="button" class="ps-uxb-expandable__button" aria-expanded="%1$s" aria-controls="%2$s" data-ps-more="%3$s" data-ps-less="%4$s"><span class="ps-uxb-expandable__label">%5$s</span>%6$s</button></div>',
			$open ? 'true' : 'false',
			esc_attr( $uid ),
			esc_attr( $atts['more_text'] ),
			esc_attr( $atts['less_text'] ),
			esc_html( $open ? $atts['less_text'] : $atts['more_text'] ),
			PS_UXB_Helpers::to_bool( $atts['show_icon'] ) ? '<span class="ps-uxb-expandable__arrow" aria-hidden="true"></span>' : ''
		);

		$html .= '</div>';

		return $html;
	}
}

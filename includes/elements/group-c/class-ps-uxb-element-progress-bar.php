<?php
/**
 * Element: Progress Bar.
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Element_Progress_Bar
 */
class PS_UXB_Element_Progress_Bar extends PS_UXB_Element {

	/**
	 * Shortcode tag.
	 *
	 * @var string
	 */
	protected $tag = 'ps_uxb_progress_bar';

	/**
	 * Tên element.
	 *
	 * @return string
	 */
	public function get_name() {
		return __( 'Progress Bar', 'ps-boost-elements-for-ux-builder' );
	}

	/**
	 * Nhóm.
	 *
	 * @return string
	 */
	public function get_category() {
		return __( 'PS Addons — Data', 'ps-boost-elements-for-ux-builder' );
	}

	/**
	 * Nhãn trong cây layout.
	 *
	 * @return string
	 */
	public function get_info() {
		return '{{ title }}';
	}

	/**
	 * CSS.
	 *
	 * @return array
	 */
	public function get_styles() {
		return array( 'progress-bar' => array() );
	}

	/**
	 * JS.
	 *
	 * @return array
	 */
	public function get_scripts() {
		return array( 'counters' => array( 'animation' ) );
	}

	/**
	 * Field cấu hình.
	 *
	 * @return array
	 */
	public function get_fields() {
		return array(
			'title'          => array(
				'type'    => 'textfield',
				'heading' => __( 'Title', 'ps-boost-elements-for-ux-builder' ),
				'default' => __( 'Interface design', 'ps-boost-elements-for-ux-builder' ),
			),
			'value'          => array(
				'type'    => 'slider',
				'heading' => __( 'Value (%)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 80,
				'config'  => array(
					'min'  => 0,
					'max'  => 100,
					'step' => 1,
				),
			),
			'show_value'     => array(
				'type'    => 'checkbox',
				'heading' => __( 'Show percentage', 'ps-boost-elements-for-ux-builder' ),
				'default' => true,
			),
			'value_position' => array(
				'type'       => 'select',
				'heading'    => __( 'Percentage position', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 'top',
				'options'    => array(
					'top'    => __( 'Above bar', 'ps-boost-elements-for-ux-builder' ),
					'inside' => __( 'Inside bar', 'ps-boost-elements-for-ux-builder' ),
					'right'  => __( 'To the right of bar', 'ps-boost-elements-for-ux-builder' ),
				),
				'conditions' => 'show_value === true',
			),
			'style'          => array(
				'type'    => 'select',
				'heading' => __( 'Bar style', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'solid',
				'options' => array(
					'solid'    => __( 'Solid', 'ps-boost-elements-for-ux-builder' ),
					'gradient' => __( 'Gradient', 'ps-boost-elements-for-ux-builder' ),
					'striped'  => __( 'Diagonal stripes', 'ps-boost-elements-for-ux-builder' ),
					'animated' => __( 'Animated diagonal stripes', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'height'         => array(
				'type'    => 'slider',
				'heading' => __( 'Bar thickness (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 12,
				'config'  => array(
					'min'  => 2,
					'max'  => 60,
					'step' => 1,
				),
			),
			'radius'         => array(
				'type'    => 'slider',
				'heading' => __( 'Radius (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 30,
				'config'  => array(
					'min'  => 0,
					'max'  => 60,
					'step' => 1,
				),
			),
			'bar_color'      => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Bar color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '#446084',
			),
			'bar_color_2'    => array(
				'type'       => 'colorpicker',
				'heading'    => __( 'Second gradient color', 'ps-boost-elements-for-ux-builder' ),
				'default'    => '#7c5cff',
				'conditions' => 'style === "gradient"',
			),
			'track_color'    => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Track background color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '#eceff3',
			),
			'text_color'     => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Text color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'duration'       => array(
				'type'    => 'slider',
				'heading' => __( 'Animation duration (ms)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 1600,
				'config'  => array(
					'min'  => 200,
					'max'  => 5000,
					'step' => 100,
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
		$value    = PS_UXB_Helpers::sanitize_int( $atts['value'], 0, 100, 0 );
		$style    = PS_UXB_Helpers::one_of( $atts['style'], array( 'solid', 'gradient', 'striped', 'animated' ), 'solid' );
		$position = PS_UXB_Helpers::one_of( $atts['value_position'], array( 'top', 'inside', 'right' ), 'top' );
		$show     = PS_UXB_Helpers::to_bool( $atts['show_value'] );

		$bar_color   = PS_UXB_Helpers::sanitize_color( $atts['bar_color'], '#446084' );
		$bar_color_2 = PS_UXB_Helpers::sanitize_color( $atts['bar_color_2'], $bar_color );
		$track_color = PS_UXB_Helpers::sanitize_color( $atts['track_color'], '#eceff3' );
		$text_color  = PS_UXB_Helpers::sanitize_color( $atts['text_color'], '' );

		$background = 'gradient' === $style
			? 'linear-gradient(90deg,' . $bar_color . ',' . $bar_color_2 . ')'
			: $bar_color;

		$wrapper_class = PS_UXB_Helpers::class_names(
			array(
				'ps-uxb-progress',
				'ps-uxb-progress--' . $style,
				'ps-uxb-progress--value-' . $position,
				$this->animation_class( $atts ),
				$atts['class'],
			)
		);

		$wrapper_style = PS_UXB_Helpers::style_attr(
			array(
				'--ps-progress-height' => PS_UXB_Helpers::sanitize_int( $atts['height'], 2, 60, 12 ) . 'px',
				'--ps-progress-radius' => PS_UXB_Helpers::sanitize_int( $atts['radius'], 0, 60, 30 ) . 'px',
				'--ps-progress-bar'    => $background,
				'--ps-progress-track'  => $track_color,
				'color'                => $text_color,
			)
		);

		$value_html = '';

		if ( $show ) {
			$value_html = sprintf(
				'<span class="ps-uxb-progress__value" data-ps-count-to="%1$d" data-ps-count-suffix="%%">0%%</span>',
				$value
			);
		}

		$html  = '<div class="' . esc_attr( $wrapper_class ) . '"' . $wrapper_style . $this->animation_attrs( $atts ) . '>';
		$html .= '<div class="ps-uxb-progress__head">';

		if ( '' !== trim( (string) $atts['title'] ) ) {
			$html .= '<span class="ps-uxb-progress__title">' . esc_html( $atts['title'] ) . '</span>';
		}

		if ( 'top' === $position ) {
			$html .= $value_html;
		}

		$html .= '</div>';
		$html .= '<div class="ps-uxb-progress__body">';
		$html .= sprintf(
			'<div class="ps-uxb-progress__track" role="progressbar" aria-valuenow="%1$d" aria-valuemin="0" aria-valuemax="100"%2$s>',
			$value,
			'' !== trim( (string) $atts['title'] ) ? ' aria-label="' . esc_attr( $atts['title'] ) . '"' : ''
		);
		$html .= sprintf(
			'<div class="ps-uxb-progress__bar" data-ps-progress="%1$d" data-ps-duration="%2$d">',
			$value,
			PS_UXB_Helpers::sanitize_int( $atts['duration'], 200, 5000, 1600 )
		);

		if ( 'inside' === $position ) {
			$html .= $value_html;
		}

		$html .= '</div></div>';

		if ( 'right' === $position ) {
			$html .= $value_html;
		}

		$html .= '</div></div>';

		return $html;
	}
}

<?php
/**
 * Element: Circle Counter (vòng tròn phần trăm).
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Element_Circle_Counter
 */
class PS_UXB_Element_Circle_Counter extends PS_UXB_Element {

	/**
	 * Shortcode tag.
	 *
	 * @var string
	 */
	protected $tag = 'ps_uxb_circle_counter';

	/**
	 * Tên element.
	 *
	 * @return string
	 */
	public function get_name() {
		return __( 'Circle Counter', 'ps-boost-elements-for-ux-builder' );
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
	 * Nhãn cây layout.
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
		return array( 'circle-counter' => array() );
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
			'value'        => array(
				'type'    => 'slider',
				'heading' => __( 'Value (%)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 75,
				'config'  => array(
					'min'  => 0,
					'max'  => 100,
					'step' => 1,
				),
			),
			'title'        => array(
				'type'    => 'textfield',
				'heading' => __( 'Title', 'ps-boost-elements-for-ux-builder' ),
				'default' => __( 'Satisfied customers', 'ps-boost-elements-for-ux-builder' ),
			),
			'subtitle'     => array(
				'type'    => 'textfield',
				'heading' => __( 'Short description', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'center'       => array(
				'type'    => 'select',
				'heading' => __( 'Circle center content', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'value',
				'options' => array(
					'value' => __( 'Percentage', 'ps-boost-elements-for-ux-builder' ),
					'icon'  => __( 'Icon', 'ps-boost-elements-for-ux-builder' ),
					'none'  => __( 'Leave blank', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'icon'         => array(
				'type'       => 'icon',
				'heading'    => __( 'Icon', 'ps-boost-elements-for-ux-builder' ),
				'default'    => '',
				'conditions' => 'center === "icon"',
			),
			'size'         => array(
				'type'    => 'slider',
				'heading' => __( 'Diameter (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 160,
				'config'  => array(
					'min'  => 60,
					'max'  => 400,
					'step' => 4,
				),
			),
			'thickness'    => array(
				'type'    => 'slider',
				'heading' => __( 'Ring thickness (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 10,
				'config'  => array(
					'min'  => 1,
					'max'  => 40,
					'step' => 1,
				),
			),
			'bar_color'    => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Progress ring color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '#446084',
			),
			'track_color'  => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Track color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '#eceff3',
			),
			'value_color'  => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Center number color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'round_cap'    => array(
				'type'    => 'checkbox',
				'heading' => __( 'Rounded ring ends', 'ps-boost-elements-for-ux-builder' ),
				'default' => true,
			),
			'duration'     => array(
				'type'    => 'slider',
				'heading' => __( 'Animation duration (ms)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 1600,
				'config'  => array(
					'min'  => 200,
					'max'  => 5000,
					'step' => 100,
				),
			),
			'text_align'   => array(
				'type'    => 'select',
				'heading' => __( 'Alignment', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'center',
				'options' => array(
					'left'   => __( 'Left', 'ps-boost-elements-for-ux-builder' ),
					'center' => __( 'Center', 'ps-boost-elements-for-ux-builder' ),
					'right'  => __( 'Right', 'ps-boost-elements-for-ux-builder' ),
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
		$value     = PS_UXB_Helpers::sanitize_int( $atts['value'], 0, 100, 0 );
		$size      = PS_UXB_Helpers::sanitize_int( $atts['size'], 60, 400, 160 );
		$thickness = PS_UXB_Helpers::sanitize_int( $atts['thickness'], 1, 40, 10 );
		$duration  = PS_UXB_Helpers::sanitize_int( $atts['duration'], 200, 5000, 1600 );
		$center    = PS_UXB_Helpers::one_of( $atts['center'], array( 'value', 'icon', 'none' ), 'value' );
		$align     = PS_UXB_Helpers::one_of( $atts['text_align'], array( 'left', 'center', 'right' ), 'center' );

		$radius        = ( 100 - $thickness ) / 2;
		$circumference = 2 * M_PI * $radius;

		$wrapper_class = PS_UXB_Helpers::class_names(
			array(
				'ps-uxb-circle',
				'ps-uxb-circle--align-' . $align,
				$this->animation_class( $atts ),
				$atts['class'],
			)
		);

		$wrapper_style = PS_UXB_Helpers::style_attr(
			array(
				'--ps-circle-size'  => $size . 'px',
				'--ps-circle-bar'   => PS_UXB_Helpers::sanitize_color( $atts['bar_color'], '#446084' ),
				'--ps-circle-track' => PS_UXB_Helpers::sanitize_color( $atts['track_color'], '#eceff3' ),
				'--ps-circle-value' => PS_UXB_Helpers::sanitize_color( $atts['value_color'], '' ),
			)
		);

		$html  = '<div class="' . esc_attr( $wrapper_class ) . '"' . $wrapper_style . $this->animation_attrs( $atts ) . '>';
		$html .= '<div class="ps-uxb-circle__graph">';
		$html .= sprintf(
			'<svg class="ps-uxb-circle__svg" viewBox="0 0 100 100" role="img" aria-label="%1$s">',
			esc_attr( sprintf( '%1$s %2$d%%', $atts['title'], $value ) )
		);
		$html .= sprintf(
			'<circle class="ps-uxb-circle__track" cx="50" cy="50" r="%1$s" fill="none" stroke-width="%2$d"></circle>',
			esc_attr( round( $radius, 3 ) ),
			$thickness
		);
		$html .= sprintf(
			'<circle class="ps-uxb-circle__bar" cx="50" cy="50" r="%1$s" fill="none" stroke-width="%2$d" stroke-linecap="%3$s" stroke-dasharray="%4$s" stroke-dashoffset="%4$s" data-ps-circle="%5$d" data-ps-circumference="%4$s" data-ps-duration="%6$d"></circle>',
			esc_attr( round( $radius, 3 ) ),
			$thickness,
			PS_UXB_Helpers::to_bool( $atts['round_cap'] ) ? 'round' : 'butt',
			esc_attr( round( $circumference, 3 ) ),
			$value,
			$duration
		);
		$html .= '</svg>';

		if ( 'value' === $center ) {
			$html .= sprintf(
				'<span class="ps-uxb-circle__center"><span class="ps-uxb-circle__number" data-ps-count-to="%1$d" data-ps-count-suffix="%%" data-ps-duration="%2$d">0%%</span></span>',
				$value,
				$duration
			);
		} elseif ( 'icon' === $center && ! empty( $atts['icon'] ) ) {
			$html .= '<span class="ps-uxb-circle__center">' . PS_UXB_Helpers::icon( $atts['icon'], 'ps-uxb-circle__icon' ) . '</span>';
		}

		$html .= '</div>';

		if ( '' !== trim( (string) $atts['title'] ) ) {
			$html .= '<h4 class="ps-uxb-circle__title">' . esc_html( $atts['title'] ) . '</h4>';
		}

		if ( '' !== trim( (string) $atts['subtitle'] ) ) {
			$html .= '<p class="ps-uxb-circle__subtitle">' . esc_html( $atts['subtitle'] ) . '</p>';
		}

		$html .= '</div>';

		return $html;
	}
}

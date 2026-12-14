<?php
/**
 * Element: Advanced Heading / Fancy Text.
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Element_Advanced_Heading
 */
class PS_UXB_Element_Advanced_Heading extends PS_UXB_Element {

	/**
	 * Shortcode tag.
	 *
	 * @var string
	 */
	protected $tag = 'ps_uxb_advanced_heading';

	/**
	 * Tên element.
	 *
	 * @return string
	 */
	public function get_name() {
		return __( 'Advanced Heading', 'ps-boost-elements-for-ux-builder' );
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
		return '{{ text_before }} {{ text_fancy }}';
	}

	/**
	 * CSS.
	 *
	 * @return array
	 */
	public function get_styles() {
		return array( 'advanced-heading' => array() );
	}

	/**
	 * JS.
	 *
	 * @return array
	 */
	public function get_scripts() {
		return array( 'heading' => array( 'animation' ) );
	}

	/**
	 * Field cấu hình.
	 *
	 * @return array
	 */
	public function get_fields() {
		return array(
			'text_before'  => array(
				'type'    => 'textfield',
				'heading' => __( 'Prefix text', 'ps-boost-elements-for-ux-builder' ),
				'default' => __( 'We create', 'ps-boost-elements-for-ux-builder' ),
			),
			'text_fancy'   => array(
				'type'    => 'textfield',
				'heading' => __( 'Highlighted text', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'text_after'   => array(
				'type'    => 'textfield',
				'heading' => __( 'Suffix text', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'effect'       => array(
				'type'    => 'select',
				'heading' => __( 'Highlight effect', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'gradient',
				'options' => array(
					'none'      => __( 'Color change only', 'ps-boost-elements-for-ux-builder' ),
					'gradient'  => __( 'Gradient text', 'ps-boost-elements-for-ux-builder' ),
					'highlight' => __( 'Drawn background', 'ps-boost-elements-for-ux-builder' ),
					'underline' => __( 'Draw underline', 'ps-boost-elements-for-ux-builder' ),
					'typing'    => __( 'Typing', 'ps-boost-elements-for-ux-builder' ),
					'rotator'   => __( 'Rotating text', 'ps-boost-elements-for-ux-builder' ),
					'outline'   => __( 'Outline text', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'rotator_list' => array(
				'type'       => 'textfield',
				'heading'    => __( 'Rotating text list (comma-separated)', 'ps-boost-elements-for-ux-builder' ),
				'default'    => __( 'creative, effective, sustainable', 'ps-boost-elements-for-ux-builder' ),
				'conditions' => 'effect === "rotator"',
			),
			'rotator_speed' => array(
				'type'       => 'slider',
				'heading'    => __( 'Time per word (ms)', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 2200,
				'config'     => array(
					'min'  => 600,
					'max'  => 8000,
					'step' => 100,
				),
				'conditions' => 'effect === "rotator"',
			),
			'rotator_anim' => array(
				'type'       => 'select',
				'heading'    => __( 'Text transition', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 'slide',
				'options'    => array(
					'slide' => __( 'Slide up', 'ps-boost-elements-for-ux-builder' ),
					'fade'  => __( 'Fade', 'ps-boost-elements-for-ux-builder' ),
					'flip'  => __( 'Flip', 'ps-boost-elements-for-ux-builder' ),
				),
				'conditions' => 'effect === "rotator"',
			),
			'tag'          => array(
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
					'p'   => 'P',
				),
			),
			'subtitle'     => array(
				'type'    => 'textfield',
				'heading' => __( 'Eyebrow text', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'description'  => array(
				'type'    => 'textarea',
				'heading' => __( 'Description below', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'align'        => array(
				'type'    => 'select',
				'heading' => __( 'Alignment', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'left',
				'options' => array(
					'left'   => __( 'Left', 'ps-boost-elements-for-ux-builder' ),
					'center' => __( 'Center', 'ps-boost-elements-for-ux-builder' ),
					'right'  => __( 'Right', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'size'         => array(
				'type'    => 'slider',
				'heading' => __( 'Font size (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 40,
				'config'  => array(
					'min'  => 12,
					'max'  => 120,
					'step' => 1,
				),
			),
			'weight'       => array(
				'type'    => 'select',
				'heading' => __( 'Font weight', 'ps-boost-elements-for-ux-builder' ),
				'default' => '700',
				'options' => array(
					'300' => __( 'Light', 'ps-boost-elements-for-ux-builder' ),
					'400' => __( 'Normal', 'ps-boost-elements-for-ux-builder' ),
					'600' => __( 'Medium', 'ps-boost-elements-for-ux-builder' ),
					'700' => __( 'Bold', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'color'        => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Main text color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'accent'       => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Accent color 1', 'ps-boost-elements-for-ux-builder' ),
				'default' => '#446084',
			),
			'accent_2'     => array(
				'type'       => 'colorpicker',
				'heading'    => __( 'Accent color 2 (gradient)', 'ps-boost-elements-for-ux-builder' ),
				'default'    => '#7c5cff',
				'conditions' => 'effect === "gradient"',
			),
			'divider'      => array(
				'type'    => 'select',
				'heading' => __( 'Decorative line', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'none',
				'options' => array(
					'none'   => __( 'None', 'ps-boost-elements-for-ux-builder' ),
					'short'  => __( 'Short underline', 'ps-boost-elements-for-ux-builder' ),
					'double' => __( 'Double underline', 'ps-boost-elements-for-ux-builder' ),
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
		$effect  = PS_UXB_Helpers::one_of( $atts['effect'], array( 'none', 'gradient', 'highlight', 'underline', 'typing', 'rotator', 'outline' ), 'gradient' );
		$tag     = PS_UXB_Helpers::one_of( $atts['tag'], array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'p' ), 'h2' );
		$align   = PS_UXB_Helpers::one_of( $atts['align'], array( 'left', 'center', 'right' ), 'left' );
		$weight  = PS_UXB_Helpers::one_of( $atts['weight'], array( '300', '400', '600', '700' ), '700' );
		$divider = PS_UXB_Helpers::one_of( $atts['divider'], array( 'none', 'short', 'double' ), 'none' );

		$accent   = PS_UXB_Helpers::sanitize_color( $atts['accent'], '#446084' );
		$accent_2 = PS_UXB_Helpers::sanitize_color( $atts['accent_2'], $accent );

		$wrapper_class = PS_UXB_Helpers::class_names(
			array(
				'ps-uxb-heading',
				'ps-uxb-heading--align-' . $align,
				'ps-uxb-heading--divider-' . $divider,
				$this->animation_class( $atts ),
				$atts['class'],
			)
		);

		$wrapper_style = PS_UXB_Helpers::style_attr(
			array(
				'--ps-hd-size'     => PS_UXB_Helpers::sanitize_int( $atts['size'], 12, 120, 40 ) . 'px',
				'--ps-hd-weight'   => $weight,
				'--ps-hd-color'    => PS_UXB_Helpers::sanitize_color( $atts['color'], '' ),
				'--ps-hd-accent'   => $accent,
				'--ps-hd-accent-2' => $accent_2,
			)
		);

		$fancy = $this->render_fancy( $effect, $atts );

		$html = '<div class="' . esc_attr( $wrapper_class ) . '"' . $wrapper_style . $this->animation_attrs( $atts ) . '>';

		if ( '' !== trim( (string) $atts['subtitle'] ) ) {
			$html .= '<span class="ps-uxb-heading__subtitle">' . esc_html( $atts['subtitle'] ) . '</span>';
		}

		$html .= '<' . $tag . ' class="ps-uxb-heading__title"><span class="ps-uxb-heading__line">';

		if ( '' !== trim( (string) $atts['text_before'] ) ) {
			$html .= '<span class="ps-uxb-heading__before">' . esc_html( $atts['text_before'] ) . '</span> ';
		}

		$html .= $fancy;

		if ( '' !== trim( (string) $atts['text_after'] ) ) {
			$html .= ' <span class="ps-uxb-heading__after">' . esc_html( $atts['text_after'] ) . '</span>';
		}

		$html .= '</span></' . $tag . '>';

		if ( 'none' !== $divider ) {
			$html .= '<span class="ps-uxb-heading__divider" aria-hidden="true"></span>';
		}

		if ( '' !== trim( (string) $atts['description'] ) ) {
			$html .= '<div class="ps-uxb-heading__desc">' . wp_kses_post( wpautop( $atts['description'] ) ) . '</div>';
		}

		$html .= '</div>';

		return $html;
	}

	/**
	 * Render phần chữ nhấn mạnh.
	 *
	 * @param string $effect Hiệu ứng.
	 * @param array  $atts Thuộc tính.
	 * @return string
	 */
	protected function render_fancy( $effect, $atts ) {
		$text = (string) $atts['text_fancy'];

		if ( 'rotator' === $effect ) {
			$words = PS_UXB_Helpers::split_list( $atts['rotator_list'] );

			if ( ! $words ) {
				$words = array( $text );
			}

			$anim = PS_UXB_Helpers::one_of( $atts['rotator_anim'], array( 'slide', 'fade', 'flip' ), 'slide' );

			return sprintf(
				'<span class="ps-uxb-heading__fancy ps-uxb-heading__fancy--rotator ps-uxb-rotator ps-uxb-rotator--%1$s" data-ps-rotate="%2$s" data-ps-rotate-speed="%3$d"><span class="ps-uxb-rotator__item is-active">%4$s</span></span>',
				esc_attr( $anim ),
				esc_attr( wp_json_encode( array_map( 'wp_strip_all_tags', $words ) ) ),
				PS_UXB_Helpers::sanitize_int( $atts['rotator_speed'], 600, 8000, 2200 ),
				esc_html( $words[0] )
			);
		}

		if ( 'typing' === $effect ) {
			return sprintf(
				'<span class="ps-uxb-heading__fancy ps-uxb-heading__fancy--typing" data-ps-text="typing" data-ps-text-speed="70" data-ps-offset="20">%1$s</span>',
				esc_html( $text )
			);
		}

		if ( 'highlight' === $effect || 'underline' === $effect ) {
			$mode = 'highlight' === $effect ? 'highlight' : 'underline-draw';

			return sprintf(
				'<span class="ps-uxb-heading__fancy ps-uxb-heading__fancy--%1$s" data-ps-text="%2$s" data-ps-offset="20">%3$s</span>',
				esc_attr( $effect ),
				esc_attr( $mode ),
				esc_html( $text )
			);
		}

		return sprintf(
			'<span class="ps-uxb-heading__fancy ps-uxb-heading__fancy--%1$s">%2$s</span>',
			esc_attr( $effect ),
			esc_html( $text )
		);
	}
}

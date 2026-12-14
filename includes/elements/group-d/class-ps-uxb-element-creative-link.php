<?php
/**
 * Element: Creative Link.
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Element_Creative_Link
 */
class PS_UXB_Element_Creative_Link extends PS_UXB_Element {

	/**
	 * Shortcode tag.
	 *
	 * @var string
	 */
	protected $tag = 'ps_uxb_creative_link';

	/**
	 * Tên element.
	 *
	 * @return string
	 */
	public function get_name() {
		return __( 'Creative Link', 'ps-boost-elements-for-ux-builder' );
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
		return array( 'creative-link' => array() );
	}

	/**
	 * Field cấu hình.
	 *
	 * @return array
	 */
	public function get_fields() {
		return array(
			'text'        => array(
				'type'    => 'textfield',
				'heading' => __( 'Display text', 'ps-boost-elements-for-ux-builder' ),
				'default' => __( 'Learn more', 'ps-boost-elements-for-ux-builder' ),
			),
			'link'        => array(
				'type'    => 'textfield',
				'heading' => __( 'Link', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'new_tab'     => array(
				'type'    => 'checkbox',
				'heading' => __( 'Open in a new tab', 'ps-boost-elements-for-ux-builder' ),
				'default' => false,
			),
			'nofollow'    => array(
				'type'    => 'checkbox',
				'heading' => __( 'Add rel="nofollow"', 'ps-boost-elements-for-ux-builder' ),
				'default' => false,
			),
			'effect'      => array(
				'type'    => 'select',
				'heading' => __( 'Hover effect', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'draw-left',
				'options' => array(
					'draw-left'   => __( 'Underline drawn from left', 'ps-boost-elements-for-ux-builder' ),
					'draw-center' => __( 'Underline drawn from center', 'ps-boost-elements-for-ux-builder' ),
					'draw-cross'  => __( 'Underline passes through and returns', 'ps-boost-elements-for-ux-builder' ),
					'strike'      => __( 'Strikethrough', 'ps-boost-elements-for-ux-builder' ),
					'fill'        => __( 'Slide-up color background', 'ps-boost-elements-for-ux-builder' ),
					'slide-text'  => __( 'Slide-up color text', 'ps-boost-elements-for-ux-builder' ),
					'bracket'     => __( 'Show brackets', 'ps-boost-elements-for-ux-builder' ),
					'arrow'       => __( 'Right-sliding arrow', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'icon'        => array(
				'type'    => 'icon',
				'heading' => __( 'Icon (optional)', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'icon_pos'    => array(
				'type'       => 'select',
				'heading'    => __( 'Icon position', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 'after',
				'options'    => array(
					'before' => __( 'Before text', 'ps-boost-elements-for-ux-builder' ),
					'after'  => __( 'After text', 'ps-boost-elements-for-ux-builder' ),
				),
				'conditions' => 'icon !== ""',
			),
			'color'       => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Text color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'hover_color' => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Hover color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '#446084',
			),
			'line_color'  => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Line / effect background color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '#446084',
			),
			'size'        => array(
				'type'    => 'slider',
				'heading' => __( 'Font size (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 16,
				'config'  => array(
					'min'  => 10,
					'max'  => 60,
					'step' => 1,
				),
			),
			'weight'      => array(
				'type'    => 'select',
				'heading' => __( 'Font weight', 'ps-boost-elements-for-ux-builder' ),
				'default' => '600',
				'options' => array(
					'400' => __( 'Normal', 'ps-boost-elements-for-ux-builder' ),
					'600' => __( 'Medium', 'ps-boost-elements-for-ux-builder' ),
					'700' => __( 'Bold', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'thickness'   => array(
				'type'    => 'slider',
				'heading' => __( 'Line thickness (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 2,
				'config'  => array(
					'min'  => 1,
					'max'  => 10,
					'step' => 1,
				),
			),
			'uppercase'   => array(
				'type'    => 'checkbox',
				'heading' => __( 'Uppercase', 'ps-boost-elements-for-ux-builder' ),
				'default' => false,
			),
			'align'       => array(
				'type'    => 'select',
				'heading' => __( 'Alignment', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'left',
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
		$text = (string) $atts['text'];

		if ( '' === trim( $text ) ) {
			return '';
		}

		$effect = PS_UXB_Helpers::one_of(
			$atts['effect'],
			array( 'draw-left', 'draw-center', 'draw-cross', 'strike', 'fill', 'slide-text', 'bracket', 'arrow' ),
			'draw-left'
		);

		$align    = PS_UXB_Helpers::one_of( $atts['align'], array( 'left', 'center', 'right' ), 'left' );
		$icon_pos = PS_UXB_Helpers::one_of( $atts['icon_pos'], array( 'before', 'after' ), 'after' );

		$wrapper_class = PS_UXB_Helpers::class_names(
			array(
				'ps-uxb-clink-wrap',
				'ps-uxb-clink-wrap--' . $align,
				$this->animation_class( $atts ),
				$atts['class'],
			)
		);

		$link_class = PS_UXB_Helpers::class_names(
			array(
				'ps-uxb-clink',
				'ps-uxb-clink--' . $effect,
				PS_UXB_Helpers::to_bool( $atts['uppercase'] ) ? 'ps-uxb-clink--upper' : '',
			)
		);

		$style = PS_UXB_Helpers::style_attr(
			array(
				'--ps-cl-color'     => PS_UXB_Helpers::sanitize_color( $atts['color'], '' ),
				'--ps-cl-hover'     => PS_UXB_Helpers::sanitize_color( $atts['hover_color'], '#446084' ),
				'--ps-cl-line'      => PS_UXB_Helpers::sanitize_color( $atts['line_color'], '#446084' ),
				'--ps-cl-size'      => PS_UXB_Helpers::sanitize_int( $atts['size'], 10, 60, 16 ) . 'px',
				'--ps-cl-weight'    => PS_UXB_Helpers::one_of( $atts['weight'], array( '400', '600', '700' ), '600' ),
				'--ps-cl-thickness' => PS_UXB_Helpers::sanitize_int( $atts['thickness'], 1, 10, 2 ) . 'px',
			)
		);

		$icon = '' !== trim( (string) $atts['icon'] )
			? '<span class="ps-uxb-clink__icon ps-uxb-clink__icon--' . esc_attr( $icon_pos ) . '">' . PS_UXB_Helpers::icon( $atts['icon'] ) . '</span>'
			: '';

		$inner = '';

		if ( 'before' === $icon_pos ) {
			$inner .= $icon;
		}

		if ( 'slide-text' === $effect ) {
			$inner .= '<span class="ps-uxb-clink__text" data-ps-text="' . esc_attr( $text ) . '"><span>' . esc_html( $text ) . '</span><span aria-hidden="true">' . esc_html( $text ) . '</span></span>';
		} else {
			$inner .= '<span class="ps-uxb-clink__text">' . esc_html( $text ) . '</span>';
		}

		if ( 'after' === $icon_pos ) {
			$inner .= $icon;
		}

		if ( 'arrow' === $effect ) {
			$inner .= '<span class="ps-uxb-clink__arrow" aria-hidden="true"></span>';
		}

		$link_attrs = PS_UXB_Helpers::link_attrs(
			$atts['link'],
			PS_UXB_Helpers::to_bool( $atts['new_tab'] ),
			PS_UXB_Helpers::to_bool( $atts['nofollow'] )
		);

		$tag  = $link_attrs ? 'a' : 'span';
		$html = '<' . $tag . ' class="' . esc_attr( $link_class ) . '"' . PS_UXB_Helpers::attrs( $link_attrs ) . $style . '>' . $inner . '</' . $tag . '>';

		return '<div class="' . esc_attr( $wrapper_class ) . '"' . $this->animation_attrs( $atts ) . '>' . $html . '</div>';
	}
}

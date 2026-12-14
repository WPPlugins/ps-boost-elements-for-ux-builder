<?php
/**
 * Element: Highlight Box (callout / lưu ý).
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Element_Highlight_Box
 */
class PS_UXB_Element_Highlight_Box extends PS_UXB_Element {

	/**
	 * Shortcode tag.
	 *
	 * @var string
	 */
	protected $tag = 'ps_uxb_highlight_box';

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
		return __( 'Highlight Box', 'ps-boost-elements-for-ux-builder' );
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
		return '{{ title }}';
	}

	/**
	 * CSS.
	 *
	 * @return array
	 */
	public function get_styles() {
		return array( 'highlight-box' => array() );
	}

	/**
	 * Bảng màu theo loại.
	 *
	 * @return array<string,array<string,string>>
	 */
	protected function presets() {
		return array(
			'info'    => array(
				'accent' => '#2b7cd3',
				'bg'     => '#eef5fd',
				'icon'   => 'icon-chat',
			),
			'success' => array(
				'accent' => '#1f9d55',
				'bg'     => '#ecf8f1',
				'icon'   => 'icon-checkmark',
			),
			'warning' => array(
				'accent' => '#d98a06',
				'bg'     => '#fdf5e6',
				'icon'   => 'icon-star',
			),
			'danger'  => array(
				'accent' => '#d64545',
				'bg'     => '#fdeeee',
				'icon'   => 'icon-cross',
			),
			'neutral' => array(
				'accent' => '#5b6b7c',
				'bg'     => '#f3f5f7',
				'icon'   => '',
			),
		);
	}

	/**
	 * Field cấu hình.
	 *
	 * @return array
	 */
	public function get_fields() {
		return array(
			'type'      => array(
				'type'    => 'select',
				'heading' => __( 'Notice type', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'info',
				'options' => array(
					'info'    => __( 'Information', 'ps-boost-elements-for-ux-builder' ),
					'success' => __( 'Success', 'ps-boost-elements-for-ux-builder' ),
					'warning' => __( 'Warning', 'ps-boost-elements-for-ux-builder' ),
					'danger'  => __( 'Danger', 'ps-boost-elements-for-ux-builder' ),
					'neutral' => __( 'Neutral', 'ps-boost-elements-for-ux-builder' ),
					'custom'  => __( 'Custom color', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'border'    => array(
				'type'    => 'select',
				'heading' => __( 'Accent border style', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'left',
				'options' => array(
					'left'   => __( 'Left stripe', 'ps-boost-elements-for-ux-builder' ),
					'top'    => __( 'Top stripe', 'ps-boost-elements-for-ux-builder' ),
					'around' => __( 'Box border', 'ps-boost-elements-for-ux-builder' ),
					'none'   => __( 'No border', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'icon'      => array(
				'type'    => 'icon',
				'heading' => __( 'Icon (leave blank to use the type default)', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'title'     => array(
				'type'    => 'textfield',
				'heading' => __( 'Title', 'ps-boost-elements-for-ux-builder' ),
				'default' => __( 'Important note', 'ps-boost-elements-for-ux-builder' ),
			),
			'text'      => array(
				'type'    => 'textarea',
				'heading' => __( 'Content', 'ps-boost-elements-for-ux-builder' ),
				'default' => __( 'Enter the content you want to highlight here.', 'ps-boost-elements-for-ux-builder' ),
			),
			'accent'    => array(
				'type'       => 'colorpicker',
				'heading'    => __( 'Accent color', 'ps-boost-elements-for-ux-builder' ),
				'default'    => '#446084',
				'conditions' => 'type === "custom"',
			),
			'bg'        => array(
				'type'       => 'colorpicker',
				'heading'    => __( 'Background color', 'ps-boost-elements-for-ux-builder' ),
				'default'    => '#f3f5f7',
				'conditions' => 'type === "custom"',
			),
			'text_color' => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Text color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'radius'    => array(
				'type'    => 'slider',
				'heading' => __( 'Radius (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 8,
				'config'  => array(
					'min'  => 0,
					'max'  => 40,
					'step' => 1,
				),
			),
			'padding'   => array(
				'type'    => 'slider',
				'heading' => __( 'Padding (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 20,
				'config'  => array(
					'min'  => 4,
					'max'  => 60,
					'step' => 2,
				),
			),
			'size'      => array(
				'type'    => 'select',
				'heading' => __( 'Font size', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'normal',
				'options' => array(
					'small'  => __( 'Small', 'ps-boost-elements-for-ux-builder' ),
					'normal' => __( 'Normal', 'ps-boost-elements-for-ux-builder' ),
					'large'  => __( 'Large', 'ps-boost-elements-for-ux-builder' ),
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
		$presets = $this->presets();
		$type    = PS_UXB_Helpers::one_of( $atts['type'], array_merge( array_keys( $presets ), array( 'custom' ) ), 'info' );
		$border  = PS_UXB_Helpers::one_of( $atts['border'], array( 'left', 'top', 'around', 'none' ), 'left' );
		$size    = PS_UXB_Helpers::one_of( $atts['size'], array( 'small', 'normal', 'large' ), 'normal' );

		if ( 'custom' === $type ) {
			$accent = PS_UXB_Helpers::sanitize_color( $atts['accent'], '#446084' );
			$bg     = PS_UXB_Helpers::sanitize_color( $atts['bg'], '#f3f5f7' );
			$icon   = (string) $atts['icon'];
		} else {
			$accent = $presets[ $type ]['accent'];
			$bg     = $presets[ $type ]['bg'];
			$icon   = '' !== trim( (string) $atts['icon'] ) ? (string) $atts['icon'] : $presets[ $type ]['icon'];
		}

		$wrapper_class = PS_UXB_Helpers::class_names(
			array(
				'ps-uxb-highlight',
				'ps-uxb-highlight--' . $type,
				'ps-uxb-highlight--border-' . $border,
				'ps-uxb-highlight--' . $size,
				$this->animation_class( $atts ),
				$atts['class'],
			)
		);

		$wrapper_style = PS_UXB_Helpers::style_attr(
			array(
				'--ps-hl-accent' => $accent,
				'--ps-hl-bg'     => $bg,
				'--ps-hl-color'  => PS_UXB_Helpers::sanitize_color( $atts['text_color'], '' ),
				'--ps-hl-radius' => PS_UXB_Helpers::sanitize_int( $atts['radius'], 0, 40, 8 ) . 'px',
				'--ps-hl-pad'    => PS_UXB_Helpers::sanitize_int( $atts['padding'], 4, 60, 20 ) . 'px',
			)
		);

		$html = '<div class="' . esc_attr( $wrapper_class ) . '"' . $wrapper_style . $this->animation_attrs( $atts ) . ' role="note">';

		if ( '' !== trim( $icon ) ) {
			$html .= '<span class="ps-uxb-highlight__icon">' . PS_UXB_Helpers::icon( $icon ) . '</span>';
		}

		$html .= '<div class="ps-uxb-highlight__body">';

		if ( '' !== trim( (string) $atts['title'] ) ) {
			$html .= '<strong class="ps-uxb-highlight__title">' . esc_html( $atts['title'] ) . '</strong>';
		}

		if ( '' !== trim( (string) $atts['text'] ) ) {
			$html .= '<div class="ps-uxb-highlight__text">' . wp_kses_post( wpautop( $atts['text'] ) ) . '</div>';
		}

		if ( '' !== trim( (string) $content ) ) {
			$html .= '<div class="ps-uxb-highlight__content">' . $this->inner_html( $content ) . '</div>';
		}

		$html .= '</div></div>';

		return $html;
	}
}

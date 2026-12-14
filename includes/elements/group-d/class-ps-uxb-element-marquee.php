<?php
/**
 * Element: Marquee Animation — text ticker và gallery ảnh trong một element.
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Element_Marquee
 */
class PS_UXB_Element_Marquee extends PS_UXB_Element {

	protected $tag = 'ps_uxb_marquee';
	protected $priority = 44;

	public function get_name() {
		return __( 'Marquee Animation', 'ps-boost-elements-for-ux-builder' );
	}

	public function get_info() {
		return '{{ label }}';
	}

	public function get_styles() {
		return array( 'marquee' => array() );
	}

	public function get_fields() {
		$fields        = array(
			'label'      => array( 'type' => 'textfield', 'heading' => __( 'Fixed label', 'ps-boost-elements-for-ux-builder' ), 'default' => '', 'group' => __( 'Content', 'ps-boost-elements-for-ux-builder' ) ),
			'label_icon' => array( 'type' => 'icon', 'heading' => __( 'Label icon', 'ps-boost-elements-for-ux-builder' ), 'default' => '', 'group' => __( 'Content', 'ps-boost-elements-for-ux-builder' ) ),
			'mode'       => array(
				'type'    => 'select',
				'heading' => __( 'Content type', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'text',
				'options' => array( 'text' => __( 'Text ticker', 'ps-boost-elements-for-ux-builder' ), 'image' => __( 'Image gallery', 'ps-boost-elements-for-ux-builder' ) ),
				'group'   => __( 'Content', 'ps-boost-elements-for-ux-builder' ),
			),
			'items'      => array(
				'type'       => 'textarea',
				'heading'    => __( 'Items (one per line)', 'ps-boost-elements-for-ux-builder' ),
				'default'    => "SOFTWARE DEVELOPER\nAPP DEVELOPER\nUI UX DESIGNER",
				'conditions' => 'mode === "text"',
				'group'      => __( 'Content', 'ps-boost-elements-for-ux-builder' ),
			),
			'links'      => array(
				'type'       => 'textarea',
				'heading'    => __( 'Links (one per line, optional)', 'ps-boost-elements-for-ux-builder' ),
				'default'    => '',
				'conditions' => 'mode === "text"',
				'group'      => __( 'Content', 'ps-boost-elements-for-ux-builder' ),
			),
			'separator' => array(
				'type'       => 'select',
				'heading'    => __( 'Item separator', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 'dot',
				'options'    => array(
					'dot'   => __( 'Dot', 'ps-boost-elements-for-ux-builder' ),
					'slash' => __( 'Slash', 'ps-boost-elements-for-ux-builder' ),
					'star'  => __( 'Star', 'ps-boost-elements-for-ux-builder' ),
					'line'  => __( 'Line', 'ps-boost-elements-for-ux-builder' ),
					'none'  => __( 'None', 'ps-boost-elements-for-ux-builder' ),
				),
				'conditions' => 'mode === "text"',
				'group'     => __( 'Content', 'ps-boost-elements-for-ux-builder' ),
			),
		);

		// UX Builder's native gallery controller is deliberately keyed as `ids`:
		// it opens the WordPress media grid and writes selected attachment IDs
		// back through the gallery shortcode. The public Marquee attribute remains
		// `images`; the builder parse/save hooks below bridge the two names.
		$fields['ids'] = array(
			'type'       => 'gallery',
			'heading'    => __( 'Images', 'ps-boost-elements-for-ux-builder' ),
			'full_width' => true,
			'default'    => '',
			'conditions' => 'mode === "image"',
			'group'      => __( 'Content', 'ps-boost-elements-for-ux-builder' ),
		);

		$fields['direction'] = array(
			'type'    => 'select',
			'heading' => __( 'Direction', 'ps-boost-elements-for-ux-builder' ),
			'default' => 'horizontal',
			'options' => array( 'horizontal' => __( 'Horizontal', 'ps-boost-elements-for-ux-builder' ), 'vertical' => __( 'Vertical', 'ps-boost-elements-for-ux-builder' ) ),
			'group'   => __( 'Marquee', 'ps-boost-elements-for-ux-builder' ),
		);
		$fields['speed'] = array( 'type' => 'slider', 'heading' => __( 'Speed (seconds per loop)', 'ps-boost-elements-for-ux-builder' ), 'default' => 30, 'config' => array( 'min' => 5, 'max' => 120, 'step' => 1 ), 'group' => __( 'Marquee', 'ps-boost-elements-for-ux-builder' ) );
		$fields['gap'] = array( 'type' => 'slider', 'heading' => __( 'Gap (px)', 'ps-boost-elements-for-ux-builder' ), 'default' => 40, 'config' => array( 'min' => 8, 'max' => 160, 'step' => 4 ), 'group' => __( 'Marquee', 'ps-boost-elements-for-ux-builder' ) );
		$fields['reverse'] = array( 'type' => 'checkbox', 'heading' => __( 'Reverse direction', 'ps-boost-elements-for-ux-builder' ), 'default' => false, 'group' => __( 'Marquee', 'ps-boost-elements-for-ux-builder' ) );
		$fields['pause'] = array( 'type' => 'checkbox', 'heading' => __( 'Pause on hover', 'ps-boost-elements-for-ux-builder' ), 'default' => true, 'group' => __( 'Marquee', 'ps-boost-elements-for-ux-builder' ) );
		$fields['uppercase'] = array( 'type' => 'checkbox', 'heading' => __( 'Uppercase text', 'ps-boost-elements-for-ux-builder' ), 'default' => false, 'conditions' => 'mode === "text"', 'group' => __( 'Marquee', 'ps-boost-elements-for-ux-builder' ) );
		$fields['font_size'] = array( 'type' => 'slider', 'heading' => __( 'Font size (px)', 'ps-boost-elements-for-ux-builder' ), 'default' => 16, 'config' => array( 'min' => 10, 'max' => 90, 'step' => 1 ), 'conditions' => 'mode === "text"', 'group' => __( 'Marquee', 'ps-boost-elements-for-ux-builder' ) );
		$fields['weight'] = array( 'type' => 'select', 'heading' => __( 'Font weight', 'ps-boost-elements-for-ux-builder' ), 'default' => '600', 'options' => array( '400' => __( 'Normal', 'ps-boost-elements-for-ux-builder' ), '600' => __( 'Semi bold', 'ps-boost-elements-for-ux-builder' ), '700' => __( 'Bold', 'ps-boost-elements-for-ux-builder' ) ), 'conditions' => 'mode === "text"', 'group' => __( 'Marquee', 'ps-boost-elements-for-ux-builder' ) );
		$fields['height'] = array( 'type' => 'slider', 'heading' => __( 'Viewport height (px)', 'ps-boost-elements-for-ux-builder' ), 'default' => 56, 'config' => array( 'min' => 32, 'max' => 320, 'step' => 4 ), 'group' => __( 'Style', 'ps-boost-elements-for-ux-builder' ) );
		$fields['padding'] = array( 'type' => 'slider', 'heading' => __( 'Vertical padding (px)', 'ps-boost-elements-for-ux-builder' ), 'default' => 12, 'config' => array( 'min' => 0, 'max' => 60, 'step' => 2 ), 'group' => __( 'Style', 'ps-boost-elements-for-ux-builder' ) );
		$fields['bg'] = array( 'type' => 'colorpicker', 'heading' => __( 'Background color', 'ps-boost-elements-for-ux-builder' ), 'default' => '', 'group' => __( 'Style', 'ps-boost-elements-for-ux-builder' ) );
		$fields['color'] = array( 'type' => 'colorpicker', 'heading' => __( 'Text color', 'ps-boost-elements-for-ux-builder' ), 'default' => '', 'conditions' => 'mode === "text"', 'group' => __( 'Style', 'ps-boost-elements-for-ux-builder' ) );
		$fields['accent'] = array( 'type' => 'colorpicker', 'heading' => __( 'Accent color', 'ps-boost-elements-for-ux-builder' ), 'default' => '#446084', 'conditions' => 'mode === "text"', 'group' => __( 'Style', 'ps-boost-elements-for-ux-builder' ) );
		$fields['fade_edge'] = array( 'type' => 'checkbox', 'heading' => __( 'Fade both edges', 'ps-boost-elements-for-ux-builder' ), 'default' => false, 'group' => __( 'Style', 'ps-boost-elements-for-ux-builder' ) );
		$fields['radius'] = array( 'type' => 'slider', 'heading' => __( 'Radius (px)', 'ps-boost-elements-for-ux-builder' ), 'default' => 0, 'config' => array( 'min' => 0, 'max' => 40, 'step' => 1 ), 'group' => __( 'Style', 'ps-boost-elements-for-ux-builder' ) );

		$fields['image_width'] = array( 'type' => 'slider', 'heading' => __( 'Image width (px)', 'ps-boost-elements-for-ux-builder' ), 'default' => 160, 'config' => array( 'min' => 40, 'max' => 600, 'step' => 10 ), 'conditions' => 'mode === "image" && image_fit !== "cover"', 'group' => __( 'Image mode', 'ps-boost-elements-for-ux-builder' ) );
		$fields['image_fit'] = array( 'type' => 'select', 'heading' => __( 'Image fit', 'ps-boost-elements-for-ux-builder' ), 'default' => 'contain', 'options' => array( 'contain' => __( 'Contain (fixed width)', 'ps-boost-elements-for-ux-builder' ), 'cover' => __( 'Cover (height based)', 'ps-boost-elements-for-ux-builder' ) ), 'conditions' => 'mode === "image"', 'group' => __( 'Image mode', 'ps-boost-elements-for-ux-builder' ) );

		return $fields + $this->css_class_field();
	}

	/**
	 * Map the public `images` attribute to the internal native gallery field.
	 *
	 * Flatsome's gallery control only understands the gallery shortcode's
	 * `ids` attribute. Keeping that internal name lets the original media
	 * modal round-trip selected thumbnails, while the plugin continues to
	 * expose and render the backwards-compatible `images` attribute.
	 *
	 * @param array  $options Parsed shortcode attributes.
	 * @param string $tag Shortcode tag.
	 * @return array
	 */
	public static function preprocess_builder_options( $options, $tag = '' ) {
		if ( 'ps_uxb_marquee' !== $tag || ! is_array( $options ) ) {
			return $options;
		}

		if ( isset( $options['images'] ) && ! isset( $options['ids'] ) ) {
			$options['ids'] = $options['images'];
		}

		unset( $options['images'] );
		return $options;
	}

	/**
	 * Store the public attribute name after UX Builder serializes the native
	 * gallery option. This is intentionally limited to Marquee shortcodes.
	 *
	 * @param array $post Post data prepared by UX Builder.
	 * @return array
	 */
	public static function normalize_saved_post( $post ) {
		if ( ! is_array( $post ) || empty( $post['post_content'] ) || ! is_string( $post['post_content'] ) ) {
			return $post;
		}

		$post['post_content'] = preg_replace_callback(
			'/\[ps_uxb_marquee\b([^\]]*)\]/i',
			static function ( $matches ) {
				$attributes = $matches[1];
				if ( preg_match( '/\simages\s*=\s*(["\'])(.*?)\1/i', $attributes ) || ! preg_match( '/\sids\s*=\s*(["\'])(.*?)\1/i', $attributes ) ) {
					return $matches[0];
				}

				$attributes = preg_replace( '/\sids\s*=\s*(["\'])(.*?)\1/i', ' images="$2"', $attributes, 1 );
				return '[ps_uxb_marquee' . $attributes . ']';
			},
			$post['post_content']
		);

		return $post;
	}

	/**
	 * Keep the public `images` shortcode attribute alive on the frontend.
	 *
	 * The native UX Builder gallery field is intentionally named `ids`, but
	 * existing pages (and the save bridge above) use `images`.  The base class
	 * runs this normalizer immediately before `shortcode_atts()`, so mapping the
	 * legacy/public name here prevents that value from being discarded because
	 * it is not one of the native field defaults.
	 *
	 * @param array $atts Raw shortcode attributes.
	 * @return array
	 */
	protected function normalize_legacy_atts( $atts ) {
		$atts = parent::normalize_legacy_atts( $atts );

		if ( 'ps_uxb_marquee' === $this->tag && array_key_exists( 'images', $atts ) && ! array_key_exists( 'ids', $atts ) ) {
			$atts['ids'] = $atts['images'];
		}

		return $atts;
	}

	/**
	 * Register old ticker tags without exposing another Builder element.
	 *
	 * @return void
	 */
	public function register_shortcodes() {
		parent::register_shortcodes();
		add_shortcode( 'ps_uxb_ticker', array( $this, 'render_legacy_ticker' ) );
		add_shortcode( 'ps_uxb_content_ticker', array( $this, 'render_legacy_ticker' ) );
	}

	/**
	 * Render saved Content Ticker shortcodes through the merged element.
	 *
	 * @param array|string $atts Attributes.
	 * @param string       $content Content.
	 * @return string
	 */
	public function render_legacy_ticker( $atts, $content = '' ) {
		$atts      = (array) $atts;
		$direction = isset( $atts['direction'] ) ? sanitize_key( $atts['direction'] ) : 'left';
		$atts['mode']      = 'text';
		$atts['direction'] = 'horizontal';
		$atts['reverse']   = 'right' === $direction;

		return $this->do_shortcode( $atts, $content );
	}

	protected function text_items( $value ) {
		return PS_UXB_Helpers::split_lines( $value );
	}

	protected function render_text_items( $atts ) {
		$items     = $this->text_items( isset( $atts['items'] ) ? $atts['items'] : '' );
		$links     = PS_UXB_Helpers::split_lines( isset( $atts['links'] ) ? $atts['links'] : '' );
		$separator = PS_UXB_Helpers::one_of( isset( $atts['separator'] ) ? $atts['separator'] : 'dot', array( 'dot', 'slash', 'star', 'line', 'none' ), 'dot' );
		$html      = '';

		foreach ( $items as $index => $item ) {
			$url   = isset( $links[ $index ] ) ? $links[ $index ] : '';
			$attrs = PS_UXB_Helpers::link_attrs( $url );
			$html .= '<span class="ps-uxb-marquee__item">';
			$html .= $attrs ? '<a class="ps-uxb-marquee__link"' . PS_UXB_Helpers::attrs( $attrs ) . '>' . esc_html( $item ) . '</a>' : esc_html( $item );
			$html .= '</span>';
			if ( 'none' !== $separator ) {
				$html .= '<span class="ps-uxb-marquee__separator" aria-hidden="true"></span>';
			}
		}

		return $html;
	}

	protected function render_image_items( $atts ) {
		$html = '';
		$image_ids = isset( $atts['images'] ) ? $atts['images'] : ( isset( $atts['ids'] ) ? $atts['ids'] : '' );
		foreach ( PS_UXB_Product_Helper::parse_ids( $image_ids ) as $id ) {
			if ( function_exists( 'wp_get_attachment_image' ) ) {
				$html .= '<span class="ps-uxb-marquee__item ps-uxb-marquee__item--image">' . wp_get_attachment_image( $id, 'medium', false, array( 'loading' => 'lazy' ) ) . '</span>';
			}
		}
		return $html;
	}

	public function render( $atts, $content = '' ) {
		$mode          = PS_UXB_Helpers::one_of( isset( $atts['mode'] ) ? $atts['mode'] : 'text', array( 'text', 'image' ), 'text' );
		$direction     = PS_UXB_Helpers::one_of( isset( $atts['direction'] ) ? $atts['direction'] : 'horizontal', array( 'horizontal', 'vertical' ), 'horizontal' );
		$items         = 'image' === $mode ? $this->render_image_items( $atts ) : $this->render_text_items( $atts );

		if ( '' === $items ) {
			return '';
		}

		$separator = PS_UXB_Helpers::one_of( isset( $atts['separator'] ) ? $atts['separator'] : 'dot', array( 'dot', 'slash', 'star', 'line', 'none' ), 'dot' );
		$classes   = PS_UXB_Helpers::class_names(
			array(
				'ps-uxb-marquee',
				'ps-uxb-marquee--' . $mode,
				'ps-uxb-marquee--' . $direction,
				'ps-uxb-marquee--sep-' . $separator,
				PS_UXB_Helpers::to_bool( isset( $atts['reverse'] ) ? $atts['reverse'] : false ) ? 'is-reversed' : '',
				PS_UXB_Helpers::to_bool( isset( $atts['pause'] ) ? $atts['pause'] : true ) ? 'is-pause-on-hover' : '',
				PS_UXB_Helpers::to_bool( isset( $atts['uppercase'] ) ? $atts['uppercase'] : false ) ? 'is-uppercase' : '',
				PS_UXB_Helpers::to_bool( isset( $atts['fade_edge'] ) ? $atts['fade_edge'] : false ) ? 'has-fade-edge' : '',
				'image' === $mode && 'cover' === ( isset( $atts['image_fit'] ) ? $atts['image_fit'] : 'contain' ) ? 'ps-uxb-marquee--fit-cover' : '',
				$this->animation_class( $atts ),
				isset( $atts['class'] ) ? $atts['class'] : '',
			)
		);
		$style = PS_UXB_Helpers::style_attr(
			array(
				'--ps-marquee-duration'    => PS_UXB_Helpers::sanitize_int( isset( $atts['speed'] ) ? $atts['speed'] : 30, 5, 120, 30 ) . 's',
				'--ps-marquee-gap'         => PS_UXB_Helpers::sanitize_int( isset( $atts['gap'] ) ? $atts['gap'] : 40, 8, 160, 40 ) . 'px',
				'--ps-marquee-height'      => PS_UXB_Helpers::sanitize_int( isset( $atts['height'] ) ? $atts['height'] : 56, 32, 320, 56 ) . 'px',
				'--ps-marquee-padding'     => PS_UXB_Helpers::sanitize_int( isset( $atts['padding'] ) ? $atts['padding'] : 12, 0, 60, 12 ) . 'px',
				'--ps-marquee-size'        => PS_UXB_Helpers::sanitize_int( isset( $atts['font_size'] ) ? $atts['font_size'] : 16, 10, 90, 16 ) . 'px',
				'--ps-marquee-weight'      => PS_UXB_Helpers::one_of( isset( $atts['weight'] ) ? $atts['weight'] : '600', array( '400', '600', '700' ), '600' ),
				'--ps-marquee-bg'          => PS_UXB_Helpers::sanitize_color( isset( $atts['bg'] ) ? $atts['bg'] : '', '' ),
				'--ps-marquee-color'       => PS_UXB_Helpers::sanitize_color( isset( $atts['color'] ) ? $atts['color'] : '', '' ),
				'--ps-marquee-accent'      => PS_UXB_Helpers::sanitize_color( isset( $atts['accent'] ) ? $atts['accent'] : '', '#446084' ),
				'--ps-marquee-radius'      => PS_UXB_Helpers::sanitize_int( isset( $atts['radius'] ) ? $atts['radius'] : 0, 0, 40, 0 ) . 'px',
				'--ps-marquee-image-width' => PS_UXB_Helpers::sanitize_int( isset( $atts['image_width'] ) ? $atts['image_width'] : 160, 40, 600, 160 ) . 'px',
			)
		);
		$label = '';
		if ( '' !== trim( (string) ( isset( $atts['label'] ) ? $atts['label'] : '' ) ) || '' !== trim( (string) ( isset( $atts['label_icon'] ) ? $atts['label_icon'] : '' ) ) ) {
			$label .= '<div class="ps-uxb-marquee__label">';
			if ( '' !== trim( (string) ( isset( $atts['label_icon'] ) ? $atts['label_icon'] : '' ) ) ) {
				$label .= PS_UXB_Helpers::icon( $atts['label_icon'] );
			}
			if ( '' !== trim( (string) ( isset( $atts['label'] ) ? $atts['label'] : '' ) ) ) {
				$label .= '<span>' . esc_html( $atts['label'] ) . '</span>';
			}
			$label .= '</div>';
		}

		return '<div class="' . esc_attr( $classes ) . '"' . $style . $this->animation_attrs( $atts ) . '>' . $label . '<div class="ps-uxb-marquee__viewport"><div class="ps-uxb-marquee__track"><div class="ps-uxb-marquee__group">' . $items . '</div><div class="ps-uxb-marquee__group" aria-hidden="true">' . $items . '</div></div></div></div>';
	}
}

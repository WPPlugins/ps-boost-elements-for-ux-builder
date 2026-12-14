<?php
/**
 * Element: Info Box / Info Banner.
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Element_Info_Box
 */
class PS_UXB_Element_Info_Box extends PS_UXB_Element {

	/**
	 * Shortcode tag.
	 *
	 * @var string
	 */
	protected $tag = 'ps_uxb_info_box';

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
		return __( 'Info Box', 'ps-boost-elements-for-ux-builder' );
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
		return array( 'info-box' => array() );
	}

	/**
	 * Field cấu hình.
	 *
	 * @return array
	 */
	public function get_fields() {
		return array(
			'media_type'    => array(
				'type'    => 'select',
				'heading' => __( 'Representative type', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'icon',
				'options' => array(
					'icon'   => __( 'Icon', 'ps-boost-elements-for-ux-builder' ),
					'image'  => __( 'Image', 'ps-boost-elements-for-ux-builder' ),
					'number' => __( 'Number', 'ps-boost-elements-for-ux-builder' ),
					'none'   => __( 'None', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'icon'          => array(
				'type'       => 'icon',
				'heading'    => __( 'Icon', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 'icon-checkmark',
				'conditions' => 'media_type === "icon"',
			),
			'image'         => array(
				'type'       => 'image',
				'heading'    => __( 'Image', 'ps-boost-elements-for-ux-builder' ),
				'default'    => '',
				'conditions' => 'media_type === "image"',
			),
			'number'        => array(
				'type'       => 'textfield',
				'heading'    => __( 'Displayed number / text', 'ps-boost-elements-for-ux-builder' ),
				'default'    => '01',
				'conditions' => 'media_type === "number"',
			),
			'layout'        => array(
				'type'    => 'select',
				'heading' => __( 'Representative position', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'top',
				'options' => array(
					'top'   => __( 'Top', 'ps-boost-elements-for-ux-builder' ),
					'left'  => __( 'Left', 'ps-boost-elements-for-ux-builder' ),
					'right' => __( 'Right', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'icon_style'    => array(
				'type'    => 'select',
				'heading' => __( 'Icon frame style', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'plain',
				'options' => array(
					'plain'   => __( 'No frame', 'ps-boost-elements-for-ux-builder' ),
					'circle'  => __( 'Circle background', 'ps-boost-elements-for-ux-builder' ),
					'square'  => __( 'Rounded background', 'ps-boost-elements-for-ux-builder' ),
					'outline' => __( 'Circle outline', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'icon_size'     => array(
				'type'    => 'slider',
				'heading' => __( 'Icon size (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 32,
				'config'  => array(
					'min'  => 12,
					'max'  => 120,
					'step' => 2,
				),
			),
			'title'         => array(
				'type'    => 'textfield',
				'heading' => __( 'Title', 'ps-boost-elements-for-ux-builder' ),
				'default' => __( 'Fast delivery', 'ps-boost-elements-for-ux-builder' ),
			),
			'title_tag'     => array(
				'type'    => 'select',
				'heading' => __( 'Heading tag', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'h4',
				'options' => array(
					'h2'  => 'H2',
					'h3'  => 'H3',
					'h4'  => 'H4',
					'h5'  => 'H5',
					'div' => 'DIV',
				),
			),
			'text'          => array(
				'type'    => 'textarea',
				'heading' => __( 'Content', 'ps-boost-elements-for-ux-builder' ),
				'default' => __( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 'ps-boost-elements-for-ux-builder' ),
			),
			'button_text'   => array(
				'type'    => 'textfield',
				'heading' => __( 'CTA button text', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'button_style'  => array(
				'type'       => 'select',
				'heading'    => __( 'Button style', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 'link',
				'options'    => array(
					'link'    => __( 'Link', 'ps-boost-elements-for-ux-builder' ),
					'solid'   => __( 'Solid background', 'ps-boost-elements-for-ux-builder' ),
					'outline' => __( 'Outline', 'ps-boost-elements-for-ux-builder' ),
				),
				'conditions' => 'button_text !== ""',
			),
			'link'          => array(
				'type'    => 'textfield',
				'heading' => __( 'Link', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'link_whole'    => array(
				'type'    => 'checkbox',
				'heading' => __( 'Make the entire box clickable', 'ps-boost-elements-for-ux-builder' ),
				'default' => false,
			),
			'new_tab'       => array(
				'type'    => 'checkbox',
				'heading' => __( 'Open in a new tab', 'ps-boost-elements-for-ux-builder' ),
				'default' => false,
			),
			'align'         => array(
				'type'    => 'select',
				'heading' => __( 'Alignment', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'left',
				'options' => array(
					'left'   => __( 'Left', 'ps-boost-elements-for-ux-builder' ),
					'center' => __( 'Center', 'ps-boost-elements-for-ux-builder' ),
					'right'  => __( 'Right', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'box_style'     => array(
				'type'    => 'select',
				'heading' => __( 'Box style', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'plain',
				'options' => array(
					'plain'  => __( 'No frame', 'ps-boost-elements-for-ux-builder' ),
					'card'   => __( 'Card with shadow', 'ps-boost-elements-for-ux-builder' ),
					'border' => __( 'Thin border', 'ps-boost-elements-for-ux-builder' ),
					'fill'   => __( 'Colored background', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'accent'        => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Accent color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '#446084',
			),
			'bg'            => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Box background color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'title_color'   => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Heading color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'text_color'    => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Content color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'padding'       => array(
				'type'    => 'slider',
				'heading' => __( 'Padding (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 24,
				'config'  => array(
					'min'  => 0,
					'max'  => 80,
					'step' => 2,
				),
			),
			'radius'        => array(
				'type'    => 'slider',
				'heading' => __( 'Radius (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 10,
				'config'  => array(
					'min'  => 0,
					'max'  => 40,
					'step' => 1,
				),
			),
			'hover_lift'    => array(
				'type'    => 'checkbox',
				'heading' => __( 'Lift on hover', 'ps-boost-elements-for-ux-builder' ),
				'default' => true,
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
		$media      = PS_UXB_Helpers::one_of( $atts['media_type'], array( 'icon', 'image', 'number', 'none' ), 'icon' );
		$layout     = PS_UXB_Helpers::one_of( $atts['layout'], array( 'top', 'left', 'right' ), 'top' );
		$icon_style = PS_UXB_Helpers::one_of( $atts['icon_style'], array( 'plain', 'circle', 'square', 'outline' ), 'plain' );
		$box_style  = PS_UXB_Helpers::one_of( $atts['box_style'], array( 'plain', 'card', 'border', 'fill' ), 'plain' );
		$align      = PS_UXB_Helpers::one_of( $atts['align'], array( 'left', 'center', 'right' ), 'left' );
		$title_tag  = PS_UXB_Helpers::one_of( $atts['title_tag'], array( 'h2', 'h3', 'h4', 'h5', 'div' ), 'h4' );
		$btn_style  = PS_UXB_Helpers::one_of( $atts['button_style'], array( 'link', 'solid', 'outline' ), 'link' );

		$wrapper_class = PS_UXB_Helpers::class_names(
			array(
				'ps-uxb-infobox',
				'ps-uxb-infobox--' . $layout,
				'ps-uxb-infobox--icon-' . $icon_style,
				'ps-uxb-infobox--box-' . $box_style,
				'ps-uxb-infobox--align-' . $align,
				PS_UXB_Helpers::to_bool( $atts['hover_lift'] ) ? 'ps-uxb-infobox--lift' : '',
				$this->animation_class( $atts ),
				$atts['class'],
			)
		);

		$wrapper_style = PS_UXB_Helpers::style_attr(
			array(
				'--ps-ibx-accent'  => PS_UXB_Helpers::sanitize_color( $atts['accent'], '#446084' ),
				'--ps-ibx-bg'      => PS_UXB_Helpers::sanitize_color( $atts['bg'], '' ),
				'--ps-ibx-title'   => PS_UXB_Helpers::sanitize_color( $atts['title_color'], '' ),
				'--ps-ibx-text'    => PS_UXB_Helpers::sanitize_color( $atts['text_color'], '' ),
				'--ps-ibx-pad'     => PS_UXB_Helpers::sanitize_int( $atts['padding'], 0, 80, 24 ) . 'px',
				'--ps-ibx-radius'  => PS_UXB_Helpers::sanitize_int( $atts['radius'], 0, 40, 10 ) . 'px',
				'--ps-ibx-iconsz'  => PS_UXB_Helpers::sanitize_int( $atts['icon_size'], 12, 120, 32 ) . 'px',
			)
		);

		$media_html = '';

		if ( 'icon' === $media && ! empty( $atts['icon'] ) ) {
			$media_html = PS_UXB_Helpers::icon( $atts['icon'] );
		} elseif ( 'image' === $media && ! empty( $atts['image'] ) ) {
			$media_html = PS_UXB_Helpers::image( $atts['image'], 'medium', $atts['title'] );
		} elseif ( 'number' === $media && '' !== trim( (string) $atts['number'] ) ) {
			$media_html = '<span class="ps-uxb-infobox__number">' . esc_html( $atts['number'] ) . '</span>';
		}

		$link_attrs  = PS_UXB_Helpers::link_attrs( $atts['link'], PS_UXB_Helpers::to_bool( $atts['new_tab'] ) );
		$whole_link  = $link_attrs && PS_UXB_Helpers::to_bool( $atts['link_whole'] );
		$wrapper_tag = $whole_link ? 'a' : 'div';

		$html = '<' . $wrapper_tag . ' class="' . esc_attr( $wrapper_class ) . '"' . ( $whole_link ? PS_UXB_Helpers::attrs( $link_attrs ) : '' ) . $wrapper_style . $this->animation_attrs( $atts ) . '>';

		if ( $media_html ) {
			$html .= '<div class="ps-uxb-infobox__media">' . $media_html . '</div>';
		}

		$html .= '<div class="ps-uxb-infobox__body">';

		if ( '' !== trim( (string) $atts['title'] ) ) {
			$html .= '<' . $title_tag . ' class="ps-uxb-infobox__title">' . esc_html( $atts['title'] ) . '</' . $title_tag . '>';
		}

		if ( '' !== trim( (string) $atts['text'] ) ) {
			$html .= '<div class="ps-uxb-infobox__text">' . wp_kses_post( wpautop( $atts['text'] ) ) . '</div>';
		}

		if ( '' !== trim( (string) $content ) ) {
			$html .= '<div class="ps-uxb-infobox__content">' . $this->inner_html( $content ) . '</div>';
		}

		if ( '' !== trim( (string) $atts['button_text'] ) && ! $whole_link ) {
			$button_class = 'ps-uxb-infobox__button ps-uxb-infobox__button--' . $btn_style;

			$html .= $link_attrs
				? '<a class="' . esc_attr( $button_class ) . '"' . PS_UXB_Helpers::attrs( $link_attrs ) . '>' . esc_html( $atts['button_text'] ) . '</a>'
				: '<span class="' . esc_attr( $button_class ) . '">' . esc_html( $atts['button_text'] ) . '</span>';
		}

		$html .= '</div></' . $wrapper_tag . '>';

		return $html;
	}
}

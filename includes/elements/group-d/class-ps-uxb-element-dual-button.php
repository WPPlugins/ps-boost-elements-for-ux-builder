<?php
/**
 * Element: Dual Button (2 nút cạnh nhau, hover liên kết).
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Element_Dual_Button
 */
class PS_UXB_Element_Dual_Button extends PS_UXB_Element {

	/**
	 * Shortcode tag.
	 *
	 * @var string
	 */
	protected $tag = 'ps_uxb_dual_button';

	/**
	 * Tên element.
	 *
	 * @return string
	 */
	public function get_name() {
		return __( 'Dual Button', 'ps-boost-elements-for-ux-builder' );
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
		return '{{ text_1 }} / {{ text_2 }}';
	}

	/**
	 * CSS.
	 *
	 * @return array
	 */
	public function get_styles() {
		return array( 'dual-button' => array() );
	}

	/**
	 * Field cho một nút.
	 *
	 * @param int    $index Số thứ tự.
	 * @param string $text Chữ mặc định.
	 * @param string $bg Màu nền mặc định.
	 * @param string $color Màu chữ mặc định.
	 * @return array
	 */
	protected function button_fields( $index, $text, $bg, $color ) {
		$group = sprintf( /* translators: %d: số thứ tự nút. */ __( 'Button %d', 'ps-boost-elements-for-ux-builder' ), $index );

		return array(
			'text_' . $index    => array(
				'type'    => 'textfield',
				'heading' => __( 'Button text', 'ps-boost-elements-for-ux-builder' ),
				'default' => $text,
				'group'   => $group,
			),
			'link_' . $index    => array(
				'type'    => 'textfield',
				'heading' => __( 'Link', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
				'group'   => $group,
			),
			'icon_' . $index    => array(
				'type'    => 'icon',
				'heading' => __( 'Icon', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
				'group'   => $group,
			),
			'new_tab_' . $index => array(
				'type'    => 'checkbox',
				'heading' => __( 'Open in a new tab', 'ps-boost-elements-for-ux-builder' ),
				'default' => false,
				'group'   => $group,
			),
			'bg_' . $index      => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Background color', 'ps-boost-elements-for-ux-builder' ),
				'default' => $bg,
				'group'   => $group,
			),
			'color_' . $index   => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Text color', 'ps-boost-elements-for-ux-builder' ),
				'default' => $color,
				'group'   => $group,
			),
			'hover_bg_' . $index => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Hover background color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
				'group'   => $group,
			),
		);
	}

	/**
	 * Field cấu hình.
	 *
	 * @return array
	 */
	public function get_fields() {
		return array_merge(
			array(
				'connector'   => array(
					'type'    => 'select',
					'heading' => __( 'Button connector', 'ps-boost-elements-for-ux-builder' ),
					'default' => 'text',
					'options' => array(
						'text' => __( 'Text (for example, "or")', 'ps-boost-elements-for-ux-builder' ),
						'icon' => __( 'Icon', 'ps-boost-elements-for-ux-builder' ),
						'none' => __( 'None', 'ps-boost-elements-for-ux-builder' ),
					),
				),
				'connector_text' => array(
					'type'       => 'textfield',
					'heading'    => __( 'Centered text', 'ps-boost-elements-for-ux-builder' ),
					'default'    => __( 'or', 'ps-boost-elements-for-ux-builder' ),
					'conditions' => 'connector === "text"',
				),
				'connector_icon' => array(
					'type'       => 'icon',
					'heading'    => __( 'Center icon', 'ps-boost-elements-for-ux-builder' ),
					'default'    => '',
					'conditions' => 'connector === "icon"',
				),
				'style'       => array(
					'type'    => 'select',
					'heading' => __( 'Type', 'ps-boost-elements-for-ux-builder' ),
					'default' => 'joined',
					'options' => array(
						'joined'   => __( 'Joined', 'ps-boost-elements-for-ux-builder' ),
						'separate' => __( 'Separated', 'ps-boost-elements-for-ux-builder' ),
						'stacked'  => __( 'Stacked vertically', 'ps-boost-elements-for-ux-builder' ),
					),
				),
				'hover_effect' => array(
					'type'    => 'select',
					'heading' => __( 'Linked hover effect', 'ps-boost-elements-for-ux-builder' ),
					'default' => 'shrink',
					'options' => array(
						'none'   => __( 'None', 'ps-boost-elements-for-ux-builder' ),
						'shrink' => __( 'Shrink the other button', 'ps-boost-elements-for-ux-builder' ),
						'fade'   => __( 'Fade the other button', 'ps-boost-elements-for-ux-builder' ),
						'grow'   => __( 'Expand the hovered button', 'ps-boost-elements-for-ux-builder' ),
						'swap'   => __( 'Crossfade colors', 'ps-boost-elements-for-ux-builder' ),
					),
				),
				'size'        => array(
					'type'    => 'select',
					'heading' => __( 'Size', 'ps-boost-elements-for-ux-builder' ),
					'default' => 'medium',
					'options' => array(
						'small'  => __( 'Small', 'ps-boost-elements-for-ux-builder' ),
						'medium' => __( 'Medium', 'ps-boost-elements-for-ux-builder' ),
						'large'  => __( 'Large', 'ps-boost-elements-for-ux-builder' ),
					),
				),
				'radius'      => array(
					'type'    => 'slider',
					'heading' => __( 'Radius (px)', 'ps-boost-elements-for-ux-builder' ),
					'default' => 6,
					'config'  => array(
						'min'  => 0,
						'max'  => 50,
						'step' => 1,
					),
				),
				'gap'         => array(
					'type'       => 'slider',
					'heading'    => __( 'Button gap (px)', 'ps-boost-elements-for-ux-builder' ),
					'default'    => 12,
					'config'     => array(
						'min'  => 0,
						'max'  => 60,
						'step' => 2,
					),
					'conditions' => 'style !== "joined"',
				),
				'align'       => array(
					'type'    => 'select',
					'heading' => __( 'Alignment', 'ps-boost-elements-for-ux-builder' ),
					'default' => 'left',
					'options' => array(
						'left'    => __( 'Left', 'ps-boost-elements-for-ux-builder' ),
						'center'  => __( 'Center', 'ps-boost-elements-for-ux-builder' ),
						'right'   => __( 'Right', 'ps-boost-elements-for-ux-builder' ),
						'stretch' => __( 'Fill available width', 'ps-boost-elements-for-ux-builder' ),
					),
				),
			),
			$this->button_fields( 1, __( 'Buy now', 'ps-boost-elements-for-ux-builder' ), '#446084', '#ffffff' ),
			$this->button_fields( 2, __( 'Get advice', 'ps-boost-elements-for-ux-builder' ), '#f2f4f7', '#1f2933' ),
			$this->css_class_field()
		);
	}

	/**
	 * Render một nút.
	 *
	 * @param int   $index Số thứ tự.
	 * @param array $atts Thuộc tính.
	 * @return string
	 */
	protected function render_button( $index, $atts ) {
		$text = (string) $atts[ 'text_' . $index ];

		if ( '' === trim( $text ) ) {
			return '';
		}

		$style = PS_UXB_Helpers::style_attr(
			array(
				'--ps-db-bg'       => PS_UXB_Helpers::sanitize_color( $atts[ 'bg_' . $index ], '' ),
				'--ps-db-color'    => PS_UXB_Helpers::sanitize_color( $atts[ 'color_' . $index ], '' ),
				'--ps-db-hover-bg' => PS_UXB_Helpers::sanitize_color( $atts[ 'hover_bg_' . $index ], '' ),
			)
		);

		$inner = '';

		if ( '' !== trim( (string) $atts[ 'icon_' . $index ] ) ) {
			$inner .= '<span class="ps-uxb-dualbtn__icon">' . PS_UXB_Helpers::icon( $atts[ 'icon_' . $index ] ) . '</span>';
		}

		$inner .= '<span class="ps-uxb-dualbtn__label">' . esc_html( $text ) . '</span>';

		$link_attrs = PS_UXB_Helpers::link_attrs(
			$atts[ 'link_' . $index ],
			PS_UXB_Helpers::to_bool( $atts[ 'new_tab_' . $index ] )
		);

		$class = 'ps-uxb-dualbtn__button ps-uxb-dualbtn__button--' . $index;

		if ( $link_attrs ) {
			return '<a class="' . esc_attr( $class ) . '"' . PS_UXB_Helpers::attrs( $link_attrs ) . $style . '>' . $inner . '</a>';
		}

		return '<span class="' . esc_attr( $class ) . '"' . $style . '>' . $inner . '</span>';
	}

	/**
	 * Render.
	 *
	 * @param array  $atts Thuộc tính.
	 * @param string $content Nội dung.
	 * @return string
	 */
	public function render( $atts, $content = '' ) {
		$style     = PS_UXB_Helpers::one_of( $atts['style'], array( 'joined', 'separate', 'stacked' ), 'joined' );
		$hover     = PS_UXB_Helpers::one_of( $atts['hover_effect'], array( 'none', 'shrink', 'fade', 'grow', 'swap' ), 'shrink' );
		$size      = PS_UXB_Helpers::one_of( $atts['size'], array( 'small', 'medium', 'large' ), 'medium' );
		$align     = PS_UXB_Helpers::one_of( $atts['align'], array( 'left', 'center', 'right', 'stretch' ), 'left' );
		$connector = PS_UXB_Helpers::one_of( $atts['connector'], array( 'text', 'icon', 'none' ), 'text' );

		$wrapper_class = PS_UXB_Helpers::class_names(
			array(
				'ps-uxb-dualbtn',
				'ps-uxb-dualbtn--' . $style,
				'ps-uxb-dualbtn--hover-' . $hover,
				'ps-uxb-dualbtn--' . $size,
				'ps-uxb-dualbtn--align-' . $align,
				$this->animation_class( $atts ),
				$atts['class'],
			)
		);

		$wrapper_style = PS_UXB_Helpers::style_attr(
			array(
				'--ps-db-radius' => PS_UXB_Helpers::sanitize_int( $atts['radius'], 0, 50, 6 ) . 'px',
				'--ps-db-gap'    => 'joined' === $style ? '0px' : PS_UXB_Helpers::sanitize_int( $atts['gap'], 0, 60, 12 ) . 'px',
			)
		);

		$middle = '';

		if ( 'text' === $connector && '' !== trim( (string) $atts['connector_text'] ) ) {
			$middle = '<span class="ps-uxb-dualbtn__connector">' . esc_html( $atts['connector_text'] ) . '</span>';
		} elseif ( 'icon' === $connector && '' !== trim( (string) $atts['connector_icon'] ) ) {
			$middle = '<span class="ps-uxb-dualbtn__connector">' . PS_UXB_Helpers::icon( $atts['connector_icon'] ) . '</span>';
		}

		return '<div class="' . esc_attr( $wrapper_class ) . '"' . $wrapper_style . $this->animation_attrs( $atts ) . '>'
			. $this->render_button( 1, $atts )
			. $middle
			. $this->render_button( 2, $atts )
			. '</div>';
	}
}

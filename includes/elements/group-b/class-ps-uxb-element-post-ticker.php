<?php
/**
 * Element: Post Ticker / Breaking News bar.
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Element_Post_Ticker
 */
class PS_UXB_Element_Post_Ticker extends PS_UXB_Element_Post_Base {

	/**
	 * Shortcode tag.
	 *
	 * @var string
	 */
	protected $tag = 'ps_uxb_post_ticker';

	/**
	 * Tên element.
	 *
	 * @return string
	 */
	public function get_name() {
		return __( 'Post Ticker / Breaking News', 'ps-boost-elements-for-ux-builder' );
	}

	/**
	 * CSS riêng (dùng lại ticker.css của Content Ticker cho chế độ chạy ngang).
	 *
	 * @return array
	 */
	protected function get_extra_styles() {
		return array(
			'ticker'      => array(),
			'post-ticker' => array( 'post-common', 'ticker' ),
		);
	}

	/**
	 * JS.
	 *
	 * @return array
	 */
	public function get_scripts() {
		return array( 'post-ticker' => array( 'animation' ) );
	}

	/**
	 * Nhãn cây layout.
	 *
	 * @return string
	 */
	public function get_info() {
		return '{{ label }}';
	}

	/**
	 * Field cấu hình.
	 *
	 * @return array
	 */
	public function get_fields() {
		$own = array(
			'mode'       => array(
				'type'    => 'select',
				'heading' => __( 'Animation mode', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'marquee',
				'options' => array(
					'marquee'  => __( 'Continuous horizontal scroll', 'ps-boost-elements-for-ux-builder' ),
					'vertical' => __( 'Flip each item vertically', 'ps-boost-elements-for-ux-builder' ),
					'fade'     => __( 'Fade each item', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'label'      => array(
				'type'    => 'textfield',
				'heading' => __( 'Fixed label', 'ps-boost-elements-for-ux-builder' ),
				'default' => __( 'BREAKING NEWS', 'ps-boost-elements-for-ux-builder' ),
			),
			'label_icon' => array(
				'type'    => 'icon',
				'heading' => __( 'Label icon', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'speed'      => array(
				'type'       => 'slider',
				'heading'    => __( 'Cycle duration (seconds)', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 35,
				'config'     => array(
					'min'  => 5,
					'max'  => 120,
					'step' => 1,
				),
				'conditions' => 'mode === "marquee"',
			),
			'interval'   => array(
				'type'       => 'slider',
				'heading'    => __( 'Time per item (ms)', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 4000,
				'config'     => array(
					'min'  => 1500,
					'max'  => 15000,
					'step' => 500,
				),
				'conditions' => 'mode !== "marquee"',
			),
			'pause'      => array(
				'type'    => 'checkbox',
				'heading' => __( 'Pause on hover', 'ps-boost-elements-for-ux-builder' ),
				'default' => true,
			),
			'show_thumb' => array(
				'type'       => 'checkbox',
				'heading'    => __( 'Show thumbnail before title', 'ps-boost-elements-for-ux-builder' ),
				'default'    => false,
				'conditions' => 'mode !== "marquee"',
			),
			'show_time'  => array(
				'type'    => 'checkbox',
				'heading' => __( 'Show published time', 'ps-boost-elements-for-ux-builder' ),
				'default' => false,
			),
			'separator'  => array(
				'type'       => 'select',
				'heading'    => __( 'Separator', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 'dot',
				'options'    => array(
					'dot'   => __( 'Dots', 'ps-boost-elements-for-ux-builder' ),
					'slash' => __( 'Slash', 'ps-boost-elements-for-ux-builder' ),
					'star'  => __( 'Asterisk', 'ps-boost-elements-for-ux-builder' ),
					'line'  => __( 'Vertical bar', 'ps-boost-elements-for-ux-builder' ),
					'none'  => __( 'None', 'ps-boost-elements-for-ux-builder' ),
				),
				'conditions' => 'mode === "marquee"',
			),
			'font_size'  => array(
				'type'    => 'slider',
				'heading' => __( 'Font size (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 15,
				'config'  => array(
					'min'  => 10,
					'max'  => 40,
					'step' => 1,
				),
			),
			'bar_bg'     => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Bar background color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '#f6f7f9',
			),
			'text_color' => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Text color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'label_bg'   => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Label background color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '#d64545',
			),
			'padding'    => array(
				'type'    => 'slider',
				'heading' => __( 'Vertical padding (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 10,
				'config'  => array(
					'min'  => 0,
					'max'  => 40,
					'step' => 2,
				),
			),
			'radius'     => array(
				'type'    => 'slider',
				'heading' => __( 'Bar radius (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 4,
				'config'  => array(
					'min'  => 0,
					'max'  => 30,
					'step' => 1,
				),
			),
		);

		$fields = $this->standard_fields( array( 'count' => 8 ), array(), $own );

		// Ticker không dùng phần lớn field thẻ bài viết.
		unset(
			$fields['heading_size'],
			$fields['feature_title_size'],
			$fields['card_title_size'],
			$fields['show_image'],
			$fields['image_size'],
			$fields['ratio'],
			$fields['show_category'],
			$fields['category_pos'],
			$fields['title_tag'],
			$fields['title_clamp'],
			$fields['title_size'],
			$fields['show_date'],
			$fields['date_format'],
			$fields['show_author'],
			$fields['show_avatar'],
			$fields['show_comments'],
			$fields['show_views'],
			$fields['show_excerpt'],
			$fields['excerpt_length'],
			$fields['show_readmore'],
			$fields['readmore_text'],
			$fields['title_color'],
			$fields['meta_color'],
			$fields['card_bg'],
			$fields['card_radius'],
			$fields['gap']
		);

		return $fields;
	}

	/**
	 * Render.
	 *
	 * @param array  $atts Thuộc tính.
	 * @param string $content Nội dung.
	 * @return string
	 */
	public function render( $atts, $content = '' ) {
		$ids = $this->post_ids( $atts );

		if ( ! $ids ) {
			return PS_UXB_Post_Helper::render_empty( $atts );
		}

		$mode      = PS_UXB_Helpers::one_of( $atts['mode'], array( 'marquee', 'vertical', 'fade' ), 'marquee' );
		$separator = PS_UXB_Helpers::one_of( $atts['separator'], array( 'dot', 'slash', 'star', 'line', 'none' ), 'dot' );
		$show_time = PS_UXB_Helpers::to_bool( $atts['show_time'] );
		$show_thumb = 'marquee' !== $mode && PS_UXB_Helpers::to_bool( $atts['show_thumb'] );

		$wrapper_class = PS_UXB_Helpers::class_names(
			array(
				'ps-uxb-newsticker',
				'ps-uxb-newsticker--' . $mode,
				'marquee' === $mode ? 'ps-uxb-ticker ps-uxb-ticker--left ps-uxb-ticker--sep-' . $separator : '',
				PS_UXB_Helpers::to_bool( $atts['pause'] ) ? 'ps-uxb-ticker--pause' : '',
				$this->animation_class( $atts ),
				$atts['class'],
			)
		);

		$style = PS_UXB_Helpers::style_attr(
			array(
				'--ps-ticker-speed'   => PS_UXB_Helpers::sanitize_int( $atts['speed'], 5, 120, 35 ) . 's',
				'--ps-ticker-gap'     => '40px',
				'--ps-ticker-size'    => PS_UXB_Helpers::sanitize_int( $atts['font_size'], 10, 40, 15 ) . 'px',
				'--ps-ticker-weight'  => '600',
				'--ps-ticker-color'   => PS_UXB_Helpers::sanitize_color( $atts['text_color'], '' ),
				'--ps-ticker-bg'      => PS_UXB_Helpers::sanitize_color( $atts['bar_bg'], '#f6f7f9' ),
				'--ps-ticker-accent'  => PS_UXB_Helpers::sanitize_color( $atts['label_bg'], '#d64545' ),
				'--ps-ticker-padding' => PS_UXB_Helpers::sanitize_int( $atts['padding'], 0, 40, 10 ) . 'px',
				'--ps-nt-radius'      => PS_UXB_Helpers::sanitize_int( $atts['radius'], 0, 30, 4 ) . 'px',
			)
		);

		$data = PS_UXB_Helpers::attrs(
			array(
				'data-ps-newsticker' => $mode,
				'data-ps-interval'   => (string) PS_UXB_Helpers::sanitize_int( $atts['interval'], 1500, 15000, 4000 ),
				'data-ps-pause'      => PS_UXB_Helpers::to_bool( $atts['pause'] ) ? '1' : '0',
			)
		);

		$items = '';

		foreach ( $ids as $post_id ) {
			$items .= $this->render_item( $post_id, $show_thumb, $show_time, $mode, $separator );
		}

		$html = '<div class="' . esc_attr( $wrapper_class ) . '"' . $style . $data . $this->animation_attrs( $atts ) . '>';

		$label = trim( (string) $atts['label'] );

		if ( '' !== $label || '' !== trim( (string) $atts['label_icon'] ) ) {
			$html .= '<div class="ps-uxb-ticker__label">';

			if ( '' !== trim( (string) $atts['label_icon'] ) ) {
				$html .= PS_UXB_Helpers::icon( $atts['label_icon'] );
			}

			if ( '' !== $label ) {
				$html .= '<span>' . esc_html( $label ) . '</span>';
			}

			$html .= '</div>';
		}

		if ( 'marquee' === $mode ) {
			$html .= '<div class="ps-uxb-ticker__viewport"><div class="ps-uxb-ticker__track">';
			$html .= '<div class="ps-uxb-ticker__group">' . $items . '</div>';
			$html .= '<div class="ps-uxb-ticker__group" aria-hidden="true">' . $items . '</div>';
			$html .= '</div></div>';
		} else {
			$html .= '<div class="ps-uxb-newsticker__viewport">' . $items . '</div>';
			$html .= '<div class="ps-uxb-newsticker__nav">'
				. '<button type="button" class="ps-uxb-newsticker__arrow" data-ps-dir="prev" aria-label="' . esc_attr__( 'Previous item', 'ps-boost-elements-for-ux-builder' ) . '">' . PS_UXB_Helpers::icon( 'icon-angle-up', 'ps-uxb-newsticker__arrow-icon' ) . '</button>'
				. '<button type="button" class="ps-uxb-newsticker__arrow ps-uxb-newsticker__arrow--next" data-ps-dir="next" aria-label="' . esc_attr__( 'Next item', 'ps-boost-elements-for-ux-builder' ) . '">' . PS_UXB_Helpers::icon( 'icon-angle-down', 'ps-uxb-newsticker__arrow-icon' ) . '</button>'
				. '</div>';
		}

		$html .= '</div>';

		return $html;
	}

	/**
	 * Render một tin trong ticker.
	 *
	 * @param int    $post_id Bài viết.
	 * @param bool   $show_thumb Hiện ảnh nhỏ.
	 * @param bool   $show_time Hiện thời gian.
	 * @param string $mode Kiểu chạy.
	 * @param string $separator Ký hiệu ngăn cách.
	 * @return string
	 */
	protected function render_item( $post_id, $show_thumb, $show_time, $mode, $separator ) {
		$has_thumb = $show_thumb && has_post_thumbnail( $post_id );
		$class     = 'marquee' === $mode ? 'ps-uxb-ticker__item' : 'ps-uxb-newsticker__item';

		if ( 'marquee' !== $mode && ! $has_thumb ) {
			$class .= ' ps-uxb-newsticker__item--no-thumb';
		}

		$html = '<span class="' . esc_attr( $class ) . '">';

		if ( $has_thumb ) {
			$html .= '<span class="ps-uxb-newsticker__thumb">' . get_the_post_thumbnail(
				$post_id,
				'thumbnail',
				array(
					'alt'     => get_the_title( $post_id ),
					'loading' => 'lazy',
				)
			) . '</span>';
		}

		$html .= '<a class="ps-uxb-ticker__link" href="' . esc_url( get_permalink( $post_id ) ) . '">' . esc_html( get_the_title( $post_id ) ) . '</a>';

		if ( $show_time ) {
			$html .= '<time class="ps-uxb-newsticker__time" datetime="' . esc_attr( get_the_date( 'c', $post_id ) ) . '">' . esc_html( PS_UXB_Post_Helper::get_date( $post_id, 'human' ) ) . '</time>';
		}

		$html .= '</span>';

		if ( 'marquee' === $mode && 'none' !== $separator ) {
			$html .= '<span class="ps-uxb-ticker__sep" aria-hidden="true"></span>';
		}

		return $html;
	}
}

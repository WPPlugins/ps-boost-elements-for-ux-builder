<?php
/**
 * Element: Sidebar widget kiểu Newspaper — quảng cáo, đăng ký newsletter,
 * bộ đếm theo dõi mạng xã hội.
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Element_News_Widget
 */
class PS_UXB_Element_News_Widget extends PS_UXB_Element {

	/**
	 * Shortcode tag.
	 *
	 * @var string
	 */
	protected $tag = 'ps_uxb_news_widget';

	/**
	 * Nhóm.
	 *
	 * @return string
	 */
	public function get_category() {
		return __( 'PS Addons — Content', 'ps-boost-elements-for-ux-builder' );
	}

	/**
	 * Tên element.
	 *
	 * @return string
	 */
	public function get_name() {
		return __( 'Sidebar Blocks — Newsletter / Ads / Social', 'ps-boost-elements-for-ux-builder' );
	}

	/**
	 * Nhãn cây layout.
	 *
	 * @return string
	 */
	public function get_info() {
		return '{{ type }} — {{ heading }}';
	}

	/**
	 * CSS.
	 *
	 * @return array
	 */
	public function get_styles() {
		return array(
			'post-common' => array(),
			'news-widget' => array( 'post-common' ),
		);
	}

	/**
	 * JS (đếm số theo dõi).
	 *
	 * @return array
	 */
	public function get_scripts() {
		return array( 'counters' => array( 'animation' ) );
	}

	/**
	 * Danh sách mạng xã hội hỗ trợ.
	 *
	 * @return array<string,array{label:string,icon:string,color:string}>
	 */
	public static function networks() {
		return array(
			'facebook'  => array(
				'label' => 'Facebook',
				'icon'  => 'icon-facebook',
				'color' => '#1877f2',
			),
			'youtube'   => array(
				'label' => 'YouTube',
				'icon'  => 'icon-youtube',
				'color' => '#ff0000',
			),
			'instagram' => array(
				'label' => 'Instagram',
				'icon'  => 'icon-instagram',
				'color' => '#c13584',
			),
			'tiktok'    => array(
				'label' => 'TikTok',
				'icon'  => 'icon-tiktok',
				'color' => '#010101',
			),
			'twitter'   => array(
				'label' => 'X (Twitter)',
				'icon'  => 'icon-x',
				'color' => '#0f1419',
			),
			'linkedin'  => array(
				'label' => 'LinkedIn',
				'icon'  => 'icon-linkedin',
				'color' => '#0a66c2',
			),
			'pinterest' => array(
				'label' => 'Pinterest',
				'icon'  => 'icon-heart',
				'color' => '#e60023',
			),
			'telegram'  => array(
				'label' => 'Telegram',
				'icon'  => '',
				'color' => '#229ed9',
			),
			'zalo'      => array(
				'label' => 'Zalo',
				'icon'  => '',
				'color' => '#0068ff',
			),
			'threads'   => array(
				'label' => 'Threads',
				'icon'  => 'icon-chat',
				'color' => '#101010',
			),
		);
	}

	/**
	 * Field cấu hình.
	 *
	 * @return array
	 */
	public function get_fields() {
		$network_choices = array();

		foreach ( self::networks() as $key => $network ) {
			$network_choices[ $key ] = $network['label'];
		}

		$social_fields = array();
		$group_social  = __( 'Social networks', 'ps-boost-elements-for-ux-builder' );
		$defaults      = array( 'facebook', 'youtube', 'instagram', 'tiktok', 'twitter', 'linkedin' );

		for ( $i = 1; $i <= 6; $i++ ) {
			$condition = 'type === "social" && social_count >= "' . $i . '"';

			$social_fields[ 'network_' . $i ] = array(
				'type'       => 'select',
				'heading'    => sprintf( /* translators: %d: số thứ tự. */ __( 'Social network %d', 'ps-boost-elements-for-ux-builder' ), $i ),
				'default'    => $defaults[ $i - 1 ],
				'options'    => $network_choices,
				'conditions' => $condition,
				'group'      => $group_social,
			);

			$social_fields[ 'url_' . $i ] = array(
				'type'       => 'textfield',
				'heading'    => sprintf( /* translators: %d: số thứ tự. */ __( 'Link %d', 'ps-boost-elements-for-ux-builder' ), $i ),
				'default'    => '',
				'conditions' => $condition,
				'group'      => $group_social,
			);

			$social_fields[ 'count_' . $i ] = array(
				'type'       => 'textfield',
				'heading'    => sprintf( /* translators: %d: số thứ tự. */ __( 'Follower count %d', 'ps-boost-elements-for-ux-builder' ), $i ),
				'default'    => '',
				'conditions' => $condition,
				'group'      => $group_social,
			);
		}

		return array_merge(
			array(
				'type'          => array(
					'type'    => 'select',
					'heading' => __( 'Widget type', 'ps-boost-elements-for-ux-builder' ),
					'default' => 'newsletter',
					'options' => array(
						'newsletter' => __( 'Newsletter signup', 'ps-boost-elements-for-ux-builder' ),
						'ad'         => __( 'Advertisement block', 'ps-boost-elements-for-ux-builder' ),
						'social'     => __( 'Social follower counter', 'ps-boost-elements-for-ux-builder' ),
					),
				),
				'heading'       => array(
					'type'    => 'textfield',
					'heading' => __( 'Widget title', 'ps-boost-elements-for-ux-builder' ),
					'default' => __( 'Newsletter signup', 'ps-boost-elements-for-ux-builder' ),
				),
				'heading_style' => array(
					'type'       => 'select',
					'heading'    => __( 'Title style', 'ps-boost-elements-for-ux-builder' ),
					'default'    => 'fill',
					'options'    => array(
						'bar'   => __( 'Left color bar', 'ps-boost-elements-for-ux-builder' ),
						'under' => __( 'Underline', 'ps-boost-elements-for-ux-builder' ),
						'fill'  => __( 'Colored background', 'ps-boost-elements-for-ux-builder' ),
						'plain' => __( 'Simple', 'ps-boost-elements-for-ux-builder' ),
					),
					'conditions' => 'heading !== ""',
				),
				'heading_size'  => array(
					'type'       => 'slider',
					'heading'    => __( 'Main widget title size (px, 0 = use layout)', 'ps-boost-elements-for-ux-builder' ),
					'default'    => 0,
					'config'     => array(
						'min'  => 0,
						'max'  => 40,
						'step' => 1,
					),
					'conditions' => 'heading !== ""',
					'group'      => __( 'Style', 'ps-boost-elements-for-ux-builder' ),
				),
				'box_style'     => array(
					'type'    => 'select',
					'heading' => __( 'Frame style', 'ps-boost-elements-for-ux-builder' ),
					'default' => 'border',
					'options' => array(
						'plain'  => __( 'No frame', 'ps-boost-elements-for-ux-builder' ),
						'card'   => __( 'Card with shadow', 'ps-boost-elements-for-ux-builder' ),
						'border' => __( 'Thin border', 'ps-boost-elements-for-ux-builder' ),
						'fill'   => __( 'Light background', 'ps-boost-elements-for-ux-builder' ),
					),
				),

				// Newsletter.
				'text'          => array(
					'type'       => 'textarea',
					'heading'    => __( 'Short description', 'ps-boost-elements-for-ux-builder' ),
					'default'    => __( 'Get new posts every week, no spam.', 'ps-boost-elements-for-ux-builder' ),
					'conditions' => 'type === "newsletter"',
					'group'      => __( 'Newsletter', 'ps-boost-elements-for-ux-builder' ),
				),
				'form_action'   => array(
					'type'       => 'textfield',
					'heading'    => __( 'Form submission URL (Mailchimp, GetResponse, etc.)', 'ps-boost-elements-for-ux-builder' ),
					'default'    => '',
					'conditions' => 'type === "newsletter"',
					'group'      => __( 'Newsletter', 'ps-boost-elements-for-ux-builder' ),
				),
				'field_name'    => array(
					'type'       => 'textfield',
					'heading'    => __( 'Email field name (Mailchimp uses EMAIL)', 'ps-boost-elements-for-ux-builder' ),
					'default'    => 'EMAIL',
					'conditions' => 'type === "newsletter"',
					'group'      => __( 'Newsletter', 'ps-boost-elements-for-ux-builder' ),
				),
				'placeholder'   => array(
					'type'       => 'textfield',
					'heading'    => __( 'Input placeholder', 'ps-boost-elements-for-ux-builder' ),
					'default'    => __( 'Your email address', 'ps-boost-elements-for-ux-builder' ),
					'conditions' => 'type === "newsletter"',
					'group'      => __( 'Newsletter', 'ps-boost-elements-for-ux-builder' ),
				),
				'button_text'   => array(
					'type'       => 'textfield',
					'heading'    => __( 'Button text', 'ps-boost-elements-for-ux-builder' ),
					'default'    => __( 'Subscribe', 'ps-boost-elements-for-ux-builder' ),
					'conditions' => 'type === "newsletter"',
					'group'      => __( 'Newsletter', 'ps-boost-elements-for-ux-builder' ),
				),
				'form_layout'   => array(
					'type'       => 'select',
					'heading'    => __( 'Form layout', 'ps-boost-elements-for-ux-builder' ),
					'default'    => 'stack',
					'options'    => array(
						'stack'  => __( 'Input above, button below', 'ps-boost-elements-for-ux-builder' ),
						'inline' => __( 'Input and button on one line', 'ps-boost-elements-for-ux-builder' ),
					),
					'conditions' => 'type === "newsletter"',
					'group'      => __( 'Newsletter', 'ps-boost-elements-for-ux-builder' ),
				),
				'consent'       => array(
					'type'       => 'textfield',
					'heading'    => __( 'Small note below the form', 'ps-boost-elements-for-ux-builder' ),
					'default'    => '',
					'conditions' => 'type === "newsletter"',
					'group'      => __( 'Newsletter', 'ps-boost-elements-for-ux-builder' ),
				),

				// Quảng cáo.
				'ad_image'      => array(
					'type'       => 'image',
					'heading'    => __( 'Advertisement image', 'ps-boost-elements-for-ux-builder' ),
					'default'    => '',
					'conditions' => 'type === "ad"',
					'group'      => __( 'Advertisement', 'ps-boost-elements-for-ux-builder' ),
				),
				'ad_link'       => array(
					'type'       => 'textfield',
					'heading'    => __( 'Link', 'ps-boost-elements-for-ux-builder' ),
					'default'    => '',
					'conditions' => 'type === "ad"',
					'group'      => __( 'Advertisement', 'ps-boost-elements-for-ux-builder' ),
				),
				'ad_new_tab'    => array(
					'type'       => 'checkbox',
					'heading'    => __( 'Open in a new tab', 'ps-boost-elements-for-ux-builder' ),
					'default'    => true,
					'conditions' => 'type === "ad"',
					'group'      => __( 'Advertisement', 'ps-boost-elements-for-ux-builder' ),
				),
				'ad_nofollow'   => array(
					'type'       => 'checkbox',
					'heading'    => __( 'Add rel="nofollow sponsored"', 'ps-boost-elements-for-ux-builder' ),
					'default'    => true,
					'conditions' => 'type === "ad"',
					'group'      => __( 'Advertisement', 'ps-boost-elements-for-ux-builder' ),
				),
				'ad_label'      => array(
					'type'       => 'textfield',
					'heading'    => __( 'Small eyebrow label (leave blank to hide)', 'ps-boost-elements-for-ux-builder' ),
					'default'    => __( 'Advertisement', 'ps-boost-elements-for-ux-builder' ),
					'conditions' => 'type === "ad"',
					'group'      => __( 'Advertisement', 'ps-boost-elements-for-ux-builder' ),
				),
				'ad_code'       => array(
					'type'       => 'textarea',
					'heading'    => __( 'Or paste ad HTML (takes priority over the image)', 'ps-boost-elements-for-ux-builder' ),
					'default'    => '',
					'conditions' => 'type === "ad"',
					'group'      => __( 'Advertisement', 'ps-boost-elements-for-ux-builder' ),
				),

				// Mạng xã hội.
				'social_count'  => array(
					'type'       => 'slider',
					'heading'    => __( 'Number of social networks', 'ps-boost-elements-for-ux-builder' ),
					'default'    => 4,
					'config'     => array(
						'min'  => 1,
						'max'  => 6,
						'step' => 1,
					),
					'conditions' => 'type === "social"',
					'group'      => $group_social,
				),
				'social_layout' => array(
					'type'       => 'select',
					'heading'    => __( 'Layout', 'ps-boost-elements-for-ux-builder' ),
					'default'    => 'grid',
					'options'    => array(
						'grid' => __( 'Square grid', 'ps-boost-elements-for-ux-builder' ),
						'list' => __( 'Horizontal list', 'ps-boost-elements-for-ux-builder' ),
					),
					'conditions' => 'type === "social"',
					'group'      => $group_social,
				),
				'social_columns' => array(
					'type'       => 'slider',
					'heading'    => __( 'Number of columns', 'ps-boost-elements-for-ux-builder' ),
					'default'    => 2,
					'config'     => array(
						'min'  => 1,
						'max'  => 3,
						'step' => 1,
					),
					'conditions' => 'type === "social" && social_layout === "grid"',
					'group'      => $group_social,
				),
				'social_suffix' => array(
					'type'       => 'textfield',
					'heading'    => __( 'Text after the number (for example, "followers")', 'ps-boost-elements-for-ux-builder' ),
					'default'    => __( 'followers', 'ps-boost-elements-for-ux-builder' ),
					'conditions' => 'type === "social"',
					'group'      => $group_social,
				),
				'social_brand'  => array(
					'type'       => 'checkbox',
					'heading'    => __( 'Use each network\'s brand color', 'ps-boost-elements-for-ux-builder' ),
					'default'    => true,
					'conditions' => 'type === "social"',
					'group'      => $group_social,
				),
				'animate'       => array(
					'type'       => 'checkbox',
					'heading'    => __( 'Animate numbers on scroll', 'ps-boost-elements-for-ux-builder' ),
					'default'    => true,
					'conditions' => 'type === "social"',
					'group'      => $group_social,
				),

				// Kiểu dáng chung.
				'accent'        => array(
					'type'    => 'colorpicker',
					'heading' => __( 'Accent color', 'ps-boost-elements-for-ux-builder' ),
					'default' => '#446084',
					'group'   => __( 'Style', 'ps-boost-elements-for-ux-builder' ),
				),
				'bg'            => array(
					'type'    => 'colorpicker',
					'heading' => __( 'Frame background color', 'ps-boost-elements-for-ux-builder' ),
					'default' => '',
					'group'   => __( 'Style', 'ps-boost-elements-for-ux-builder' ),
				),
				'radius'        => array(
					'type'    => 'slider',
					'heading' => __( 'Radius (px)', 'ps-boost-elements-for-ux-builder' ),
					'default' => 8,
					'config'  => array(
						'min'  => 0,
						'max'  => 30,
						'step' => 1,
					),
					'group'   => __( 'Style', 'ps-boost-elements-for-ux-builder' ),
				),
				'padding'       => array(
					'type'    => 'slider',
					'heading' => __( 'Padding (px)', 'ps-boost-elements-for-ux-builder' ),
					'default' => 20,
					'config'  => array(
						'min'  => 0,
						'max'  => 60,
						'step' => 2,
					),
					'group'   => __( 'Style', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			$social_fields,
			$this->css_class_field()
		);
	}

	/**
	 * Chuẩn hoá cỡ chữ tuỳ chọn cho tiêu đề widget.
	 *
	 * @param mixed $value Giá trị từ UX Builder.
	 * @return string
	 */
	protected function size_var( $value ) {
		$size = PS_UXB_Helpers::sanitize_int( $value, 0, 40, 0 );

		return $size > 0 ? $size . 'px' : '';
	}

	/**
	 * Render.
	 *
	 * @param array  $atts Thuộc tính.
	 * @param string $content Nội dung.
	 * @return string
	 */
	public function render( $atts, $content = '' ) {
		$type      = PS_UXB_Helpers::one_of( $atts['type'], array( 'newsletter', 'ad', 'social' ), 'newsletter' );
		$box_style = PS_UXB_Helpers::one_of( $atts['box_style'], array( 'plain', 'card', 'border', 'fill' ), 'border' );

		$wrapper_class = PS_UXB_Helpers::class_names(
			array(
				'ps-uxb-newswidget',
				'ps-uxb-newswidget--' . $type,
				'ps-uxb-newswidget--box-' . $box_style,
				$this->animation_class( $atts ),
				$atts['class'],
			)
		);

		$style = PS_UXB_Helpers::style_attr(
			array(
				'--ps-nw-accent' => PS_UXB_Helpers::sanitize_color( $atts['accent'], '#446084' ),
				'--ps-nw-heading-size' => $this->size_var( isset( $atts['heading_size'] ) ? $atts['heading_size'] : 0 ),
				'--ps-nw-bg'     => PS_UXB_Helpers::sanitize_color( $atts['bg'], '' ),
				'--ps-nw-radius' => PS_UXB_Helpers::sanitize_int( $atts['radius'], 0, 30, 8 ) . 'px',
				'--ps-nw-pad'    => PS_UXB_Helpers::sanitize_int( $atts['padding'], 0, 60, 20 ) . 'px',
			)
		);

		$body = '';

		if ( 'newsletter' === $type ) {
			$body = $this->render_newsletter( $atts );
		} elseif ( 'ad' === $type ) {
			$body = $this->render_ad( $atts );
		} else {
			$body = $this->render_social( $atts );
		}

		if ( '' === trim( $body ) ) {
			return '';
		}

		$html    = '<div class="' . esc_attr( $wrapper_class ) . '"' . $style . $this->animation_attrs( $atts ) . '>';
		$heading = trim( (string) $atts['heading'] );

		if ( '' !== $heading ) {
			$html .= sprintf(
				'<div class="ps-uxb-post-heading ps-uxb-post-heading--%1$s"><span>%2$s</span></div>',
				esc_attr( PS_UXB_Helpers::one_of( $atts['heading_style'], array( 'bar', 'under', 'fill', 'plain' ), 'fill' ) ),
				esc_html( $heading )
			);
		}

		$html .= '<div class="ps-uxb-newswidget__body">' . $body . '</div></div>';

		return $html;
	}

	/**
	 * Render form đăng ký nhận tin.
	 *
	 * @param array $atts Thuộc tính.
	 * @return string
	 */
	protected function render_newsletter( $atts ) {
		$action = esc_url( (string) $atts['form_action'] );
		$layout = PS_UXB_Helpers::one_of( $atts['form_layout'], array( 'stack', 'inline' ), 'stack' );
		$name   = preg_replace( '/[^A-Za-z0-9_\-\[\]]/', '', (string) $atts['field_name'] );
		$name   = '' !== $name ? $name : 'EMAIL';

		$html = '';

		if ( '' !== trim( (string) $atts['text'] ) ) {
			$html .= '<p class="ps-uxb-newswidget__text">' . esc_html( $atts['text'] ) . '</p>';
		}

		if ( '' === $action ) {
			if ( PS_UXB_Helpers::is_ux_builder() ) {
				$html .= '<p class="ps-uxb-newswidget__note ps-uxb-newswidget__note--warn">' . esc_html__( 'Add a form submission URL to enable newsletter signups.', 'ps-boost-elements-for-ux-builder' ) . '</p>';
			}

			return $html;
		}

		$html .= sprintf(
			'<form class="ps-uxb-newswidget__form ps-uxb-newswidget__form--%1$s" action="%2$s" method="post" target="_blank" rel="noopener noreferrer">',
			esc_attr( $layout ),
			$action
		);

		$html .= sprintf(
			'<label class="screen-reader-text" for="%1$s">%2$s</label><input class="ps-uxb-newswidget__input" id="%1$s" type="email" name="%3$s" placeholder="%4$s" required />',
			esc_attr( PS_UXB_Helpers::uid( 'ps-uxb-email' ) ),
			esc_attr__( 'Email', 'ps-boost-elements-for-ux-builder' ),
			esc_attr( $name ),
			esc_attr( $atts['placeholder'] )
		);

		$html .= '<button class="ps-uxb-newswidget__button" type="submit">' . esc_html( $atts['button_text'] ) . '</button>';
		$html .= '</form>';

		if ( '' !== trim( (string) $atts['consent'] ) ) {
			$html .= '<p class="ps-uxb-newswidget__note">' . esc_html( $atts['consent'] ) . '</p>';
		}

		return $html;
	}

	/**
	 * Render khối quảng cáo.
	 *
	 * @param array $atts Thuộc tính.
	 * @return string
	 */
	protected function render_ad( $atts ) {
		$html = '';

		if ( '' !== trim( (string) $atts['ad_label'] ) ) {
			$html .= '<span class="ps-uxb-newswidget__adlabel">' . esc_html( $atts['ad_label'] ) . '</span>';
		}

		$code = trim( (string) $atts['ad_code'] );

		if ( '' !== $code ) {
			// Chỉ người có quyền unfiltered_html mới được nhúng mã tuỳ ý.
			$html .= '<div class="ps-uxb-newswidget__adcode">' . wp_kses_post( $code ) . '</div>';

			return $html;
		}

		if ( empty( $atts['ad_image'] ) ) {
			return $html ? $html . '<p class="ps-uxb-newswidget__note">' . esc_html__( 'No advertisement image has been selected.', 'ps-boost-elements-for-ux-builder' ) . '</p>' : '';
		}

		$image = PS_UXB_Helpers::image( $atts['ad_image'], 'large', (string) $atts['ad_label'], 'ps-uxb-newswidget__adimage' );

		$link_attrs = PS_UXB_Helpers::link_attrs(
			$atts['ad_link'],
			PS_UXB_Helpers::to_bool( $atts['ad_new_tab'] ),
			PS_UXB_Helpers::to_bool( $atts['ad_nofollow'] )
		);

		if ( $link_attrs ) {
			if ( PS_UXB_Helpers::to_bool( $atts['ad_nofollow'] ) ) {
				$link_attrs['rel'] = trim( ( isset( $link_attrs['rel'] ) ? $link_attrs['rel'] : '' ) . ' sponsored' );
			}

			$html .= '<a class="ps-uxb-newswidget__adlink"' . PS_UXB_Helpers::attrs( $link_attrs ) . '>' . $image . '</a>';
		} else {
			$html .= $image;
		}

		return $html;
	}

	/**
	 * Render bộ đếm mạng xã hội.
	 *
	 * @param array $atts Thuộc tính.
	 * @return string
	 */
	protected function render_social( $atts ) {
		$networks = self::networks();
		$total    = PS_UXB_Helpers::sanitize_int( $atts['social_count'], 1, 6, 4 );
		$layout   = PS_UXB_Helpers::one_of( $atts['social_layout'], array( 'grid', 'list' ), 'grid' );
		$brand    = PS_UXB_Helpers::to_bool( $atts['social_brand'] );
		$animate  = PS_UXB_Helpers::to_bool( $atts['animate'] );
		$suffix   = (string) $atts['social_suffix'];

		$items = '';

		for ( $i = 1; $i <= $total; $i++ ) {
			$key = PS_UXB_Helpers::one_of( $atts[ 'network_' . $i ], array_keys( $networks ), 'facebook' );
			$net = $networks[ $key ];
			$url = (string) $atts[ 'url_' . $i ];
			$raw = preg_replace( '/[^0-9]/', '', (string) $atts[ 'count_' . $i ] );

			$item_style = PS_UXB_Helpers::style_attr(
				array(
					'--ps-nw-brand' => $brand ? $net['color'] : '',
				)
			);

			$icon = $net['icon']
				? PS_UXB_Helpers::icon( $net['icon'] )
				: '<span class="ps-uxb-newswidget__initial">' . esc_html( mb_substr( $net['label'], 0, 1 ) ) . '</span>';

			$number = '';

			if ( '' !== $raw ) {
				$number = $animate
					? sprintf(
						'<span class="ps-uxb-newswidget__count" data-ps-count-to="%1$d" data-ps-count-sep="." data-ps-duration="1600">0</span>',
						(int) $raw
					)
					: '<span class="ps-uxb-newswidget__count">' . esc_html( number_format_i18n( (int) $raw ) ) . '</span>';
			}

			$inner = '<span class="ps-uxb-newswidget__icon">' . $icon . '</span>'
				. '<span class="ps-uxb-newswidget__info">' . $number
				. '<span class="ps-uxb-newswidget__network">' . esc_html( '' !== trim( $suffix ) ? $suffix : $net['label'] ) . '</span>'
				. '</span>';

			$link_attrs = PS_UXB_Helpers::link_attrs( $url, true );

			if ( $link_attrs ) {
				$items .= '<a class="ps-uxb-newswidget__social ps-uxb-newswidget__social--' . esc_attr( $key ) . '"' . PS_UXB_Helpers::attrs( $link_attrs ) . $item_style . '>' . $inner . '</a>';
			} else {
				$items .= '<span class="ps-uxb-newswidget__social ps-uxb-newswidget__social--' . esc_attr( $key ) . '"' . $item_style . '>' . $inner . '</span>';
			}
		}

		$grid_style = PS_UXB_Helpers::style_attr(
			array(
				'--ps-nw-cols' => (string) PS_UXB_Helpers::sanitize_int( $atts['social_columns'], 1, 3, 2 ),
			)
		);

		return '<div class="ps-uxb-newswidget__socials ps-uxb-newswidget__socials--' . esc_attr( $layout ) . ' ps-uxb-countup"' . $grid_style . '>' . $items . '</div>';
	}
}

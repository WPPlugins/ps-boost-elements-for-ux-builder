<?php
/**
 * Element: Sale Countdown Badge — đếm ngược khuyến mãi WooCommerce.
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Element_Sale_Countdown
 */
class PS_UXB_Element_Sale_Countdown extends PS_UXB_Element {

	/**
	 * Shortcode tag.
	 *
	 * @var string
	 */
	protected $tag = 'ps_uxb_sale_countdown';

	/**
	 * Thứ tự trong panel UX Builder.
	 *
	 * @var int
	 */
	protected $priority = 20;

	/**
	 * Tên element.
	 *
	 * @return string
	 */
	public function get_name() {
		return __( 'Sale Countdown Badge', 'ps-boost-elements-for-ux-builder' );
	}

	/**
	 * Nhóm WooCommerce.
	 *
	 * @return string
	 */
	public function get_category() {
		return __( 'PS Addons — WooCommerce', 'ps-boost-elements-for-ux-builder' );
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
	 * Chỉ hiện khi WooCommerce đã được nạp.
	 *
	 * @return bool
	 */
	public function is_available() {
		return parent::is_available() && class_exists( 'WooCommerce' ) && function_exists( 'wc_get_product' );
	}

	/**
	 * CSS của element.
	 *
	 * @return array
	 */
	public function get_styles() {
		return array( 'sale-countdown' => array() );
	}

	/**
	 * JavaScript của element.
	 *
	 * @return array
	 */
	public function get_scripts() {
		return array( 'sale-countdown' => array() );
	}

	/**
	 * Field cấu hình.
	 *
	 * @return array
	 */
	public function get_fields() {
		return array(
			'product_id'   => array(
				'type'       => 'select',
				'heading'    => __( 'Product', 'ps-boost-elements-for-ux-builder' ),
				'param_name' => 'product_id',
				'full_width' => true,
				'config'     => array(
					'multiple'    => false,
					'placeholder' => 'Select..',
					'postSelect'  => array(
						'post_type' => array( 'product' ),
					),
				),
			),
			'end_source'  => array(
				'type'    => 'select',
				'heading' => __( 'End date source', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'sale_end',
				'options' => array(
					'sale_end' => __( 'Product sale end date', 'ps-boost-elements-for-ux-builder' ),
					'custom'   => __( 'Custom campaign date', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'end_at'      => array(
				'type'       => 'textfield',
				'heading'    => __( 'Custom end date (YYYY-MM-DD HH:MM:SS)', 'ps-boost-elements-for-ux-builder' ),
				'default'    => '2026-12-31 23:59:59',
				'conditions' => 'end_source === "custom"',
			),
			'style'       => array(
				'type'    => 'select',
				'heading' => __( 'Display style', 'ps-boost-elements-for-ux-builder' ),
				'default' => 'card',
				'options' => array(
					'card'    => __( 'Product card', 'ps-boost-elements-for-ux-builder' ),
					'inline'  => __( 'Horizontal banner', 'ps-boost-elements-for-ux-builder' ),
					'minimal' => __( 'Minimal', 'ps-boost-elements-for-ux-builder' ),
				),
			),
			'show_product' => array(
				'type'    => 'checkbox',
				'heading' => __( 'Show product details', 'ps-boost-elements-for-ux-builder' ),
				'default' => true,
			),
			'show_price'   => array(
				'type'    => 'checkbox',
				'heading' => __( 'Show product price', 'ps-boost-elements-for-ux-builder' ),
				'default' => true,
			),
			'label'        => array(
				'type'    => 'textfield',
				'heading' => __( 'Label above countdown', 'ps-boost-elements-for-ux-builder' ),
				'default' => __( 'OFFER ENDS IN', 'ps-boost-elements-for-ux-builder' ),
			),
			'title'        => array(
				'type'    => 'textfield',
				'heading' => __( 'Campaign title', 'ps-boost-elements-for-ux-builder' ),
				'default' => __( 'Offer ending soon', 'ps-boost-elements-for-ux-builder' ),
			),
			'title_size'   => array(
				'type'    => 'slider',
				'heading' => __( 'Main element title size (px, 0 = use layout)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 0,
				'config'  => array(
					'min'  => 0,
					'max'  => 56,
					'step' => 1,
				),
			),
			'product_title_size' => array(
				'type'    => 'slider',
				'heading' => __( 'Product title size (px, 0 = use layout)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 0,
				'config'  => array(
					'min'  => 0,
					'max'  => 32,
					'step' => 1,
				),
			),
			'subtitle'     => array(
				'type'    => 'textarea',
				'heading' => __( 'Short description', 'ps-boost-elements-for-ux-builder' ),
				'default' => __( 'Choose your favorite products before the best prices disappear.', 'ps-boost-elements-for-ux-builder' ),
			),
			'button_text'  => array(
				'type'    => 'textfield',
				'heading' => __( 'Button text', 'ps-boost-elements-for-ux-builder' ),
				'default' => __( 'View product', 'ps-boost-elements-for-ux-builder' ),
			),
			'button_link'  => array(
				'type'    => 'textfield',
				'heading' => __( 'Button link (leave blank to link to the product)', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
			),
			'expired_text' => array(
				'type'    => 'textfield',
				'heading' => __( 'Expired message', 'ps-boost-elements-for-ux-builder' ),
				'default' => __( 'This offer has ended.', 'ps-boost-elements-for-ux-builder' ),
			),
			'accent'       => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Accent color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '#d64545',
			),
			'bg'           => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Background color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '#fff8f6',
			),
			'text_color'   => array(
				'type'    => 'colorpicker',
				'heading' => __( 'Text color', 'ps-boost-elements-for-ux-builder' ),
				'default' => '#1c2738',
			),
			'radius'       => array(
				'type'    => 'slider',
				'heading' => __( 'Radius (px)', 'ps-boost-elements-for-ux-builder' ),
				'default' => 22,
				'config'  => array(
					'min'  => 0,
					'max'  => 40,
					'step' => 1,
				),
			),
		) + $this->css_class_field();
	}

	/**
	 * Keep the old multi-product ID attribute available to the renderer without
	 * exposing that field in the Sale Countdown panel anymore.
	 *
	 * @return array
	 */
	public function get_defaults() {
		$defaults = parent::get_defaults();

		if ( ! array_key_exists( 'product_ids', $defaults ) ) {
			$defaults['product_ids'] = '';
		}

		return $defaults;
	}

	/**
	 * Preset để UX Builder chèn vào là có ngay hai cách dùng rõ ràng.
	 *
	 * @return array
	 */
	public function get_presets() {
		return array(
			array(
				'name'    => __( 'A1 — Product sale end date', 'ps-boost-elements-for-ux-builder' ),
				'content' => '[ps_uxb_sale_countdown display="single" end_source="sale_end" style="card"]',
			),
			array(
				'name'    => __( 'A2 — Product campaign banner', 'ps-boost-elements-for-ux-builder' ),
				'content' => __( '[ps_uxb_sale_countdown display="single" end_source="custom" end_at="2026-12-31 23:59:59" style="inline" show_product="false" label="FLASH SALE · LIMITED TIME" title="Special offers for today" subtitle="Create urgency while keeping the interface refined." accent="#5d55e8" bg="#f2f1ff" button_text="Buy now"]', 'ps-boost-elements-for-ux-builder' ),
			),
		);
	}

	/**
	 * Trong builder, nếu site chưa có sản phẩm sale có ngày kết thúc thì vẫn
	 * hiển thị khung mẫu để người dùng kéo thả và chỉnh field thuận tiện.
	 *
	 * @param array  $atts Thuộc tính.
	 * @param string $content Nội dung.
	 * @return string
	 */
	public function render_builder( $atts, $content = '' ) {
		$product = $this->resolve_product( $atts, 'sale_end' === (string) $atts['end_source'] );

		if ( ! $this->get_end_timestamp( $atts['end_source'], $product, $atts['end_at'] ) ) {
			$atts['end_source'] = 'custom';
			$atts['end_at']     = gmdate( 'Y-m-d H:i:s', time() + ( 7 * DAY_IN_SECONDS ) );
		}

		return $this->render( $atts, $content );
	}

	/**
	 * Render frontend.
	 *
	 * @param array  $atts Thuộc tính.
	 * @param string $content Nội dung.
	 * @return string
	 */
	public function render( $atts, $content = '' ) {
		$style         = PS_UXB_Helpers::one_of( $atts['style'], array( 'card', 'inline', 'minimal' ), 'card' );

		$source        = PS_UXB_Helpers::one_of( $atts['end_source'], array( 'sale_end', 'custom' ), 'sale_end' );
		$show_product  = PS_UXB_Helpers::to_bool( $atts['show_product'] );
		$show_price    = PS_UXB_Helpers::to_bool( $atts['show_price'] );
		$prefer_sale   = 'sale_end' === $source;
		$product       = $this->resolve_product( $atts, $prefer_sale );
		$end_timestamp = $this->get_end_timestamp( $source, $product, $atts['end_at'] );

		if ( ! $end_timestamp && ! PS_UXB_Helpers::is_ux_builder() ) {
			return '';
		}

		$is_expired    = $end_timestamp && $end_timestamp <= time();
		$product_link  = $product && method_exists( $product, 'get_permalink' ) ? $product->get_permalink() : '';
		$button_link   = trim( (string) $atts['button_link'] ) ? $atts['button_link'] : $product_link;

		$wrapper_class = PS_UXB_Helpers::class_names(
			array(
				'ps-uxb-sale-countdown',
				'ps-uxb-sale-countdown--' . $style,
				$show_product && $product ? 'ps-uxb-sale-countdown--has-product' : '',
				! $end_timestamp ? 'ps-uxb-sale-countdown--empty' : '',
				$is_expired ? 'is-expired' : '',
				$this->animation_class( $atts ),
				$atts['class'],
			)
		);

		$wrapper_style = PS_UXB_Helpers::style_attr(
			array(
				'--ps-sc-accent' => PS_UXB_Helpers::sanitize_color( $atts['accent'], '#d64545' ),
				'--ps-sc-bg'     => PS_UXB_Helpers::sanitize_color( $atts['bg'], '#fff8f6' ),
				'--ps-sc-color'  => PS_UXB_Helpers::sanitize_color( $atts['text_color'], '#1c2738' ),
				'--ps-sc-radius' => PS_UXB_Helpers::sanitize_int( $atts['radius'], 0, 40, 22 ) . 'px',
				'--ps-sc-title-size' => $this->size_var( isset( $atts['title_size'] ) ? $atts['title_size'] : 0, 56 ),
				'--ps-sc-product-title-size' => $this->size_var( isset( $atts['product_title_size'] ) ? $atts['product_title_size'] : 0, 32 ),
			)
		);

		$html = '<div class="' . esc_attr( $wrapper_class ) . '"' . $wrapper_style . $this->animation_attrs( $atts ) . '>';

		if ( $show_product && $product ) {
			$html .= '<div class="ps-uxb-sale-countdown__product">';

			$image = method_exists( $product, 'get_image' ) ? $product->get_image( 'woocommerce_single' ) : '';
			if ( $image ) {
				$html .= '<div class="ps-uxb-sale-countdown__product-image">';
				$html .= $product_link
					? '<a href="' . esc_url( $product_link ) . '" aria-label="' . esc_attr( $product->get_name() ) . '">' . wp_kses_post( $image ) . '</a>'
					: wp_kses_post( $image );
				$html .= '</div>';
			}

			$html .= '<div class="ps-uxb-sale-countdown__product-meta">';
			$html .= '<span class="ps-uxb-sale-countdown__product-kicker">' . esc_html__( 'SALE', 'ps-boost-elements-for-ux-builder' ) . '</span>';
			$html .= '<span class="ps-uxb-sale-countdown__product-name">' . esc_html( $product->get_name() ) . '</span>';

			if ( $show_price && method_exists( $product, 'get_price_html' ) ) {
				$html .= '<span class="ps-uxb-sale-countdown__price">' . wp_kses_post( $product->get_price_html() ) . '</span>';
			}

			$html .= '</div></div>';
		}

		$html .= '<div class="ps-uxb-sale-countdown__body">';
		$html .= '<div class="ps-uxb-sale-countdown__copy">';

		if ( '' !== trim( (string) $atts['label'] ) ) {
			$html .= '<span class="ps-uxb-sale-countdown__label">' . esc_html( $atts['label'] ) . '</span>';
		}

		if ( '' !== trim( (string) $atts['title'] ) ) {
			$html .= '<h3 class="ps-uxb-sale-countdown__title">' . esc_html( $atts['title'] ) . '</h3>';
		}

		if ( '' !== trim( (string) $atts['subtitle'] ) ) {
			$html .= '<p class="ps-uxb-sale-countdown__subtitle">' . esc_html( $atts['subtitle'] ) . '</p>';
		}

		$html .= '</div>';

		if ( $end_timestamp ) {
			$timer_attrs = PS_UXB_Helpers::attrs(
				array(
					'class'             => 'ps-uxb-sale-countdown__timer',
					'role'              => 'timer',
					'aria-live'         => 'polite',
					'aria-label'        => __( 'Time remaining in the promotion', 'ps-boost-elements-for-ux-builder' ),
					'data-ps-countdown' => gmdate( 'c', $end_timestamp ),
				)
			);

			$html .= '<div' . $timer_attrs . '>';
			$html .= $this->render_unit( 'days', '00', __( 'Days', 'ps-boost-elements-for-ux-builder' ) );
			$html .= $this->render_unit( 'hours', '00', __( 'Hours', 'ps-boost-elements-for-ux-builder' ) );
			$html .= $this->render_unit( 'minutes', '00', __( 'Minutes', 'ps-boost-elements-for-ux-builder' ) );
			$html .= $this->render_unit( 'seconds', '00', __( 'Seconds', 'ps-boost-elements-for-ux-builder' ) );
			$html .= '</div>';
			$html .= '<p class="ps-uxb-sale-countdown__expired">' . esc_html( $atts['expired_text'] ) . '</p>';
		} else {
			$html .= '<p class="ps-uxb-sale-countdown__notice">' . esc_html__( 'This product has no promotion end date.', 'ps-boost-elements-for-ux-builder' ) . '</p>';
		}

		if ( '' !== trim( (string) $atts['button_text'] ) ) {
			$link_attrs = PS_UXB_Helpers::link_attrs( $button_link );
			$button     = '<span class="ps-uxb-sale-countdown__button">' . esc_html( $atts['button_text'] ) . '</span>';

			if ( $link_attrs ) {
				$button = '<a class="ps-uxb-sale-countdown__button"' . PS_UXB_Helpers::attrs( $link_attrs ) . '>' . esc_html( $atts['button_text'] ) . '</a>';
			}

			$html .= '<div class="ps-uxb-sale-countdown__action">' . $button . '</div>';
		}

		$html .= '</div></div>';

		return $html;
	}

	/**
	 * Lấy mốc kết thúc dùng chung cho grid/slider.
	 *
	 * Với ngày sale riêng theo sản phẩm, bộ đếm đại diện cho deal sắp hết hạn
	 * đầu tiên để không tạo ra nhiều đồng hồ lặp lại trên từng card.
	 *
	 * @param array  $products     Danh sách sản phẩm.
	 * @param string $source       Nguồn ngày kết thúc.
	 * @param string $custom_date  Ngày kết thúc tuỳ chọn.
	 * @return int
	 */
	protected function get_products_end_timestamp( $products, $source, $custom_date ) {
		if ( 'custom' === $source ) {
			return $this->get_end_timestamp( $source, null, $custom_date );
		}

		$timestamps = array();
		foreach ( (array) $products as $product ) {
			$timestamp = $this->get_end_timestamp( $source, $product, $custom_date );
			if ( $timestamp ) {
				$timestamps[] = $timestamp;
			}
		}

		return $timestamps ? min( $timestamps ) : 0;
	}

	/**
	 * Render một ô thời gian.
	 *
	 * @param string $unit Đơn vị.
	 * @param string $value Giá trị ban đầu.
	 * @param string $label Nhãn.
	 * @return string
	 */
	protected function render_unit( $unit, $value, $label ) {
		return '<div class="ps-uxb-sale-countdown__unit" data-ps-unit="' . esc_attr( $unit ) . '">'
			. '<span class="ps-uxb-sale-countdown__value">' . esc_html( $value ) . '</span>'
			. '<span class="ps-uxb-sale-countdown__unit-label">' . esc_html( $label ) . '</span>'
			. '</div>';
	}

	/**
	 * Chuẩn hoá cỡ chữ tuỳ chọn của tiêu đề Sale Countdown.
	 *
	 * @param mixed $value Giá trị từ UX Builder.
	 * @param int   $max   Giá trị tối đa.
	 * @return string
	 */
	protected function size_var( $value, $max ) {
		$size = PS_UXB_Helpers::sanitize_int( $value, 0, $max, 0 );

		return $size > 0 ? $size . 'px' : '';
	}

	/**
	 * Lấy sản phẩm explicit, sản phẩm hiện tại hoặc sản phẩm gần nhất.
	 *
	 * @param array $atts Thuộc tính.
	 * @param bool  $prefer_sale Ưu tiên sản phẩm đang sale có ngày kết thúc.
	 * @return object|null
	 */
	protected function resolve_product( $atts, $prefer_sale = false ) {
		if ( ! function_exists( 'wc_get_product' ) ) {
			return null;
		}

		$product_id = absint( isset( $atts['product_id'] ) ? $atts['product_id'] : 0 );
		if ( $product_id ) {
			$product = wc_get_product( $product_id );
			if ( $product ) {
				return $product;
			}
		}

		/*
		 * Backward compatibility for content saved before the element became
		 * single-product only: use the first legacy ID when product_id is empty
		 * or no longer resolves to a product.
		 */
		$legacy_ids = PS_UXB_Helpers::split_list( isset( $atts['product_ids'] ) ? $atts['product_ids'] : '' );
		foreach ( $legacy_ids as $legacy_id ) {
			$legacy_product = wc_get_product( absint( $legacy_id ) );
			if ( $legacy_product ) {
				return $legacy_product;
			}
		}

		$queried_id = function_exists( 'get_queried_object_id' ) ? absint( get_queried_object_id() ) : 0;
		if ( $queried_id ) {
			$current = wc_get_product( $queried_id );
			if ( $current && ( ! $prefer_sale || $this->has_sale_end( $current ) ) ) {
				return $current;
			}
		}

		if ( ! function_exists( 'wc_get_products' ) ) {
			return null;
		}

		$products = wc_get_products(
			array(
				'status'  => 'publish',
				'limit'   => 24,
				'orderby' => 'date',
				'order'   => 'DESC',
			)
		);

		foreach ( (array) $products as $product ) {
			if ( ! is_object( $product ) ) {
				continue;
			}

			if ( ! $prefer_sale || $this->has_sale_end( $product ) ) {
				return $product;
			}
		}

		return null;
	}

	/**
	 * Kiểm tra sản phẩm có ngày kết thúc sale hay không.
	 *
	 * @param object $product Sản phẩm.
	 * @return bool
	 */
	protected function has_sale_end( $product ) {
		return method_exists( $product, 'get_date_on_sale_to' ) && (bool) $product->get_date_on_sale_to();
	}

	/**
	 * Lấy timestamp kết thúc từ WooCommerce hoặc ngày tuỳ chọn.
	 *
	 * @param string      $source Nguồn ngày.
	 * @param object|null $product Sản phẩm.
	 * @param string      $custom_date Ngày tuỳ chọn.
	 * @return int
	 */
	protected function get_end_timestamp( $source, $product, $custom_date ) {
		if ( 'custom' === $source ) {
			$date = sanitize_text_field( $custom_date );

			if ( '' === $date ) {
				return 0;
			}

			if ( function_exists( 'get_gmt_from_date' ) ) {
				$gmt = get_gmt_from_date( $date, 'Y-m-d H:i:s' );
				if ( $gmt ) {
					return max( 0, (int) strtotime( $gmt . ' UTC' ) );
				}
			}

			return max( 0, (int) strtotime( $date ) );
		}

		if ( ! $product || ! method_exists( $product, 'get_date_on_sale_to' ) ) {
			return 0;
		}

		$date = $product->get_date_on_sale_to();
		if ( ! $date ) {
			return 0;
		}

		if ( method_exists( $date, 'getTimestamp' ) ) {
			return max( 0, (int) $date->getTimestamp() );
		}

		if ( method_exists( $date, 'date' ) ) {
			return max( 0, (int) strtotime( $date->date( 'c' ) ) );
		}

		return max( 0, (int) strtotime( (string) $date ) );
	}
}

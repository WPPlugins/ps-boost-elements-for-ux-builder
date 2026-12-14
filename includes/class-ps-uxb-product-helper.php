<?php
/**
 * Các tiện ích dùng chung cho những element sản phẩm mới.
 *
 * Element không dựng lại product card của Flatsome: khi shortcode gốc có mặt,
 * dữ liệu được chuyển lại cho [ux_products] để giữ đúng markup, hook và style
 * của theme. Lớp này chỉ lo truy vấn ID và đóng gói nhiều hàng thành các slide.
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Product_Helper
 */
class PS_UXB_Product_Helper {

	/**
	 * Keep the effective sale-state fallback bounded per query and cache it
	 * briefly because the same tab is often requested by several visitors.
	 */
	const SALE_CACHE_TTL   = 60;
	const SALE_SCAN_BATCH  = 100;
	const SALE_SCAN_MAX    = 500;

	/**
	 * Native Flatsome post selector cho sản phẩm.
	 *
	 * @param bool $multiple Cho phép chọn nhiều sản phẩm.
	 * @return array
	 */
	public static function product_selector( $multiple = true ) {
		return array(
			'type'       => 'select',
			'heading'    => $multiple ? __( 'Products', 'ps-boost-elements-for-ux-builder' ) : __( 'Product', 'ps-boost-elements-for-ux-builder' ),
			'param_name' => $multiple ? 'product_ids' : 'product_id',
			'full_width' => true,
			'default'    => '',
			'config'     => array(
				'multiple'    => (bool) $multiple,
				'placeholder' => 'Select..',
				'postSelect'  => array(
					'post_type' => array( 'product' ),
				),
			),
		);
	}

	/**
	 * Parse danh sách ID theo thứ tự người dùng đã nhập/chọn.
	 *
	 * @param mixed $value Giá trị thô.
	 * @param int   $limit Giới hạn, 0 = không giới hạn.
	 * @return int[]
	 */
	public static function parse_ids( $value, $limit = 0 ) {
		$items = is_array( $value ) ? $value : preg_split( '/\s*,\s*/', (string) $value );
		$ids   = array();

		foreach ( (array) $items as $item ) {
			$id = absint( $item );
			if ( ! $id || in_array( $id, $ids, true ) ) {
				continue;
			}
			$ids[] = $id;
		}

		return $limit > 0 ? array_slice( $ids, 0, $limit ) : $ids;
	}

	/**
	 * Lấy ID sản phẩm theo nguồn của element.
	 *
	 * @param array $args Các tham số: source, ids, category, limit, orderby, order.
	 * @return int[]
	 */
	public static function query_ids( $args = array() ) {
		$source  = isset( $args['source'] ) ? sanitize_key( $args['source'] ) : 'latest';
		$limit   = isset( $args['limit'] ) ? max( 1, min( 48, absint( $args['limit'] ) ) ) : 12;
		$orderby = isset( $args['orderby'] ) ? sanitize_key( $args['orderby'] ) : 'date';
		$order   = isset( $args['order'] ) ? strtoupper( (string) $args['order'] ) : 'DESC';
		$order   = in_array( $order, array( 'ASC', 'DESC' ), true ) ? $order : 'DESC';

		if ( 'ids' === $source ) {
			return self::parse_ids( isset( $args['ids'] ) ? $args['ids'] : '', $limit );
		}

		if ( ! function_exists( 'wc_get_products' ) ) {
			return array();
		}

		$query = array(
			'status'  => 'publish',
			'limit'   => $limit,
			'orderby' => in_array( $orderby, array( 'date', 'title', 'menu_order', 'rand', 'popularity' ), true ) ? $orderby : 'date',
			'order'   => $order,
		);

		if ( 'category' === $source && ! empty( $args['category'] ) ) {
			$query['category'] = array( sanitize_title( $args['category'] ) );
		}

		if ( 'sale' === $source ) {
			$query['on_sale'] = true;
		}

		if ( 'featured' === $source ) {
			$query['featured'] = true;
		}

		if ( 'sale' === $source ) {
			// Prefer WooCommerce's indexed sale query. It is bounded and is correct
			// for normal stores. Some older WooCommerce/database combinations can
			// leave the lookup flag stale, so keep the effective-state fallback below.
			$collect_sale_ids = static function ( $items, $collected = array() ) {
				foreach ( (array) $items as $product ) {
					if ( ! is_object( $product ) || ! method_exists( $product, 'get_id' ) ) {
						continue;
					}
					if ( method_exists( $product, 'is_on_sale' ) && ! $product->is_on_sale() ) {
						continue;
					}
					$id = absint( $product->get_id() );
					if ( $id && ! in_array( $id, $collected, true ) ) {
						$collected[] = $id;
					}
				}
				return $collected;
			};

			$ids = $collect_sale_ids( wc_get_products( $query ) );

			if ( count( $ids ) >= $limit ) {
				return array_slice( $ids, 0, $limit );
			}

			$cache_key = 'ps_uxb_sale_ids_' . md5(
				(string) wp_json_encode(
					array(
						'orderby' => $query['orderby'],
						'order'   => $query['order'],
					)
				)
			);
			$cached = function_exists( 'get_transient' ) ? get_transient( $cache_key ) : false;

			if ( is_array( $cached ) ) {
				return array_slice( array_map( 'absint', $cached ), 0, $limit );
			}

			// Do not use limit=-1. Scan in small batches so one public request
			// cannot force WooCommerce to materialize the entire catalogue at once.
			$fallback_query          = $query;
			$fallback_query['limit'] = self::SALE_SCAN_BATCH;
			$fallback_query['offset'] = 0;
			unset( $fallback_query['on_sale'] );

			$effective_ids = array();
			$scanned       = 0;
			do {
				$remaining = self::SALE_SCAN_MAX - $scanned;
				if ( $remaining <= 0 ) {
					break;
				}

				$fallback_query['limit'] = min( self::SALE_SCAN_BATCH, $remaining );
				$batch = wc_get_products( $fallback_query );
				$effective_ids = $collect_sale_ids( $batch, $effective_ids );
				$received      = count( (array) $batch );
				$scanned      += $received;
				$fallback_query['offset'] += $received;
			} while ( $received >= self::SALE_SCAN_BATCH && count( $effective_ids ) < $limit && $scanned < self::SALE_SCAN_MAX );

			$ids = array_values( array_unique( array_merge( $ids, $effective_ids ) ) );
			if ( function_exists( 'set_transient' ) ) {
				set_transient( $cache_key, $ids, self::SALE_CACHE_TTL );
			}

			return array_slice( $ids, 0, $limit );
		}

		$products = wc_get_products( $query );
		$ids      = array();

		foreach ( (array) $products as $product ) {
			if ( is_object( $product ) && method_exists( $product, 'get_id' ) ) {
				$ids[] = absint( $product->get_id() );
			}
		}

		return array_values( array_filter( $ids ) );
	}

	/**
	 * Gọi renderer native của Flatsome cho một tập ID.
	 *
	 * @param int[] $ids     Product IDs.
	 * @param array $options Native shortcode attributes.
	 * @return string
	 */
	public static function render_native( $ids, $options = array() ) {
		$ids = self::parse_ids( $ids );
		$nested_static = ! empty( $options['nested_static'] );
		unset( $options['nested_static'] );

		if ( ! $ids ) {
			return '';
		}

		if ( shortcode_exists( 'ux_products' ) ) {
			$defaults = array(
				'type'       => 'row',
				'columns'    => '4',
				'products'   => (string) count( $ids ),
				'show_cat'   => 'true',
				'show_title' => 'true',
				'show_price' => 'true',
				'show_rating' => 'true',
			);
			$atts = array_merge( $defaults, (array) $options, array( 'ids' => implode( ',', $ids ) ) );
			$parts = array();

			foreach ( $atts as $name => $value ) {
				if ( '' === (string) $value || is_array( $value ) ) {
					continue;
				}
				$parts[] = sanitize_key( $name ) . '="' . esc_attr( (string) $value ) . '"';
			}

			$html = (string) do_shortcode( '[ux_products ' . implode( ' ', $parts ) . ']' );

			return $nested_static ? self::strip_native_slider_markup( $html ) : $html;
		}

		return self::render_fallback( $ids, $options );
	}

	/**
	 * Gọi renderer native của Flatsome cho một tập category ID.
	 *
	 * @param int[]  $ids     Category IDs.
	 * @param array  $options Native shortcode attributes.
	 * @return string
	 */
	public static function render_native_categories( $ids, $options = array() ) {
		$ids = self::parse_ids( $ids );
		$nested_static = ! empty( $options['nested_static'] );
		unset( $options['nested_static'] );

		if ( ! $ids ) {
			return '';
		}

		if ( shortcode_exists( 'ux_product_categories' ) ) {
			$defaults = array(
				'type'       => 'row',
				'columns'    => '4',
				'style'      => 'badge',
				'show_count' => 'true',
			);
			$atts = array_merge( $defaults, (array) $options, array( 'ids' => implode( ',', $ids ) ) );
			$parts = array();

			foreach ( $atts as $name => $value ) {
				if ( '' === (string) $value || is_array( $value ) ) {
					continue;
				}
				$parts[] = sanitize_key( $name ) . '="' . esc_attr( (string) $value ) . '"';
			}

			$html = (string) do_shortcode( '[ux_product_categories ' . implode( ' ', $parts ) . ']' );

			return $nested_static ? self::strip_native_slider_markup( $html ) : $html;
		}

		$html = '<div class="row ps-uxb-product-categories-fallback">';
		foreach ( $ids as $id ) {
			$term = function_exists( 'get_term' ) ? get_term( $id, 'product_cat' ) : null;
			$name = is_object( $term ) && isset( $term->name ) ? $term->name : sprintf( __( 'Category #%d', 'ps-boost-elements-for-ux-builder' ), $id );
			$html .= '<div class="product-category col"><div class="col-inner"><h5>' . esc_html( $name ) . '</h5></div></div>';
		}
		return $html . '</div>';
	}

	/**
	 * Chuẩn hoá vị trí nút điều hướng của vỏ multislider.
	 *
	 * @param mixed $value Giá trị thô.
	 * @param bool  $has_title Vỏ có tiêu đề để đặt nút cạnh phải hay không.
	 * @return string
	 */
	public static function multislider_arrow_mode( $value, $has_title = false ) {
		$mode = PS_UXB_Helpers::one_of( $value, array( 'sides', 'title', 'bottom' ), 'sides' );

		return 'title' === $mode && ! $has_title ? 'sides' : $mode;
	}

	/**
	 * Markup nút điều hướng dùng chung cho mọi vỏ multislider.
	 *
	 * @param string $previous_label Nhãn nút lùi.
	 * @param string $next_label Nhãn nút tiến.
	 * @return string
	 */
	public static function multislider_arrows( $previous_label, $next_label, $external = false ) {
		$marker = $external ? ' data-ps-multislider-external="1"' : '';

		return '<button type="button" class="ps-uxb-multislider__arrow ps-uxb-multislider__arrow--prev" data-ps-multislider-prev' . $marker . ' aria-label="' . esc_attr( $previous_label ) . '"><i class="icon-angle-left" aria-hidden="true"></i></button>'
			. '<button type="button" class="ps-uxb-multislider__arrow ps-uxb-multislider__arrow--next" data-ps-multislider-next' . $marker . ' aria-label="' . esc_attr( $next_label ) . '"><i class="icon-angle-right" aria-hidden="true"></i></button>';
	}

	/**
	 * Các field điều khiển chung của slider nhiều hàng.
	 *
	 * Giữ các field cũ (columns, arrows...) ở từng element để shortcode cũ
	 * không đổi, còn các breakpoint và kiểu điều hướng được chuẩn hoá ở đây.
	 *
	 * @param string $condition Điều kiện hiển thị trong UX Builder.
	 * @return array
	 */
	public static function multislider_fields( $condition = '' ) {
		$fields = array(
			'columns_tablet' => array(
				'type'       => 'slider',
				'heading'    => __( 'Tablet columns', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 3,
				'config'     => array( 'min' => 1, 'max' => 6, 'step' => 1 ),
				'conditions' => $condition,
			),
			'columns_mobile' => array(
				'type'       => 'slider',
				'heading'    => __( 'Mobile columns', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 2,
				'config'     => array( 'min' => 1, 'max' => 6, 'step' => 1 ),
				'conditions' => $condition,
			),
			'arrow_style' => array(
				'type'       => 'select',
				'heading'    => __( 'Arrow style', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 'circle-filled',
				'options'    => array(
					'circle-outline' => __( 'Circle outline', 'ps-boost-elements-for-ux-builder' ),
					'circle-filled'  => __( 'Circle filled', 'ps-boost-elements-for-ux-builder' ),
					'chevron'       => __( 'Square', 'ps-boost-elements-for-ux-builder' ),
				),
				'conditions' => $condition,
			),
			'dot_style' => array(
				'type'       => 'select',
				'heading'    => __( 'Pagination style', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 'dot',
				'options'    => array(
					'dot'      => __( 'Dots', 'ps-boost-elements-for-ux-builder' ),
					'bar'      => __( 'Bars', 'ps-boost-elements-for-ux-builder' ),
					'fraction' => __( 'Fraction', 'ps-boost-elements-for-ux-builder' ),
				),
				'conditions' => $condition,
			),
			'show_dots' => array(
				'type'       => 'checkbox',
				'heading'    => __( 'Show pagination', 'ps-boost-elements-for-ux-builder' ),
				'default'    => true,
				'conditions' => $condition,
			),
			'peek_mobile' => array(
				'type'       => 'checkbox',
				'heading'    => __( 'Show next slide on mobile', 'ps-boost-elements-for-ux-builder' ),
				'default'    => false,
				'conditions' => $condition,
			),
		);

		if ( '' === $condition ) {
			foreach ( $fields as &$field ) {
				unset( $field['conditions'] );
			}
			unset( $field );
		}

		return $fields;
	}

	/**
	 * Chuẩn hoá thuộc tính vỏ multislider cho cả element native và custom.
	 *
	 * @param string $class Class ngoài.
	 * @param int    $columns Số cột desktop.
	 * @param int    $rows Số hàng.
	 * @param array  $options Tuỳ chọn shell.
	 * @return string
	 */
	public static function multislider_shell( $class, $columns, $rows, $options = array() ) {
		$columns = max( 1, min( 8, absint( $columns ) ) );
		$rows    = max( 1, min( 6, absint( $rows ) ) );
		$tablet  = isset( $options['columns_tablet'] ) ? max( 1, min( 8, absint( $options['columns_tablet'] ) ) ) : min( 3, $columns );
		$mobile  = isset( $options['columns_mobile'] ) ? max( 1, min( 8, absint( $options['columns_mobile'] ) ) ) : min( 2, $tablet );
		$arrow   = PS_UXB_Helpers::one_of( isset( $options['arrow_style'] ) ? $options['arrow_style'] : 'circle-filled', array( 'circle-outline', 'circle-filled', 'chevron' ), 'circle-filled' );
		$dot     = PS_UXB_Helpers::one_of( isset( $options['dot_style'] ) ? $options['dot_style'] : 'dot', array( 'dot', 'bar', 'fraction' ), 'dot' );
		$classes = PS_UXB_Helpers::class_names(
			array(
				$class,
				'ps-uxb-multislider--arrow-style-' . $arrow,
				! empty( $options['peek'] ) ? 'ps-uxb-multislider--peek' : '',
				! empty( $options['peek_mobile'] ) ? 'ps-uxb-multislider--peek-mobile' : '',
			)
		);
		$attrs = array(
			'class'                   => $classes,
			'data-ps-multislider'     => '1',
			'data-ps-autoplay'        => ! empty( $options['autoplay'] ) ? '1' : '0',
			'data-ps-interval'        => isset( $options['interval'] ) ? (string) absint( $options['interval'] ) : '5000',
			'data-ps-ms-cols'          => (string) $columns,
			'data-ps-ms-cols-tablet'   => (string) $tablet,
			'data-ps-ms-cols-mobile'   => (string) $mobile,
			'data-ps-ms-rows'          => (string) $rows,
			'data-ps-ms-dot-style'     => $dot,
			'data-ps-ms-show-dots'     => ! array_key_exists( 'show_dots', $options ) || ! empty( $options['show_dots'] ) ? '1' : '0',
		);
		if ( ! empty( $options['id'] ) ) {
			$attrs['id'] = $options['id'];
		}

		$style = array(
				'--ps-ms-cols'        => (string) $columns,
				'--ps-ms-cols-tablet' => (string) $tablet,
				'--ps-ms-cols-mobile' => (string) $mobile,
				'--ps-ms-rows'        => (string) $rows,
				'--ps-ms-speed'       => isset( $options['speed'] ) ? absint( $options['speed'] ) . 'ms' : '450ms',
		);
		if ( isset( $options['extra_style'] ) && is_array( $options['extra_style'] ) ) {
			$style = array_merge( $style, $options['extra_style'] );
		}

		return PS_UXB_Helpers::attrs( $attrs ) . PS_UXB_Helpers::style_attr( $style );
	}

	/**
	 * Vùng pagination được JS điền theo số slide sau khi responsive reflow.
	 *
	 * @return string
	 */
	public static function multislider_dots() {
		return '<div class="ps-uxb-multislider__dots" data-ps-multislider-dots role="tablist" aria-label="' . esc_attr__( 'Slider pagination', 'ps-boost-elements-for-ux-builder' ) . '"></div>';
	}

	/**
	 * Dựng nhiều slide, mỗi slide chứa nhiều hàng sản phẩm.
	 *
	 * @param int[]  $ids       Product IDs.
	 * @param int    $columns   Số cột.
	 * @param int    $rows      Số hàng.
	 * @param string $class     Class ngoài.
	 * @param array  $options   Native product attributes.
	 * @return string
	 */
	public static function render_multirow_slider( $ids, $columns, $rows, $class = '', $options = array() ) {
		$ids     = self::parse_ids( $ids );
		$columns = max( 1, min( 8, absint( $columns ) ) );
		$rows    = max( 1, min( 6, absint( $rows ) ) );
		$size    = $columns * $rows;

		if ( ! $ids ) {
			return '';
		}

		$slides       = array_chunk( $ids, $size );
		$title        = isset( $options['title'] ) ? trim( (string) $options['title'] ) : '';
		$title_class  = isset( $options['title_class'] ) ? PS_UXB_Helpers::class_names( array( $options['title_class'] ) ) : 'ps-uxb-multislider__title';
		$external_controls = ! empty( $options['external_controls'] );
		$arrow_mode   = self::multislider_arrow_mode( isset( $options['arrows'] ) ? $options['arrows'] : 'sides', '' !== $title || $external_controls );
		$title_arrows = 'title' === $arrow_mode && '' !== $title;
		$native_options = $options;
		unset( $native_options['title'], $native_options['title_class'], $native_options['arrows'], $native_options['peek'], $native_options['peek_mobile'], $native_options['external_controls'], $native_options['columns_tablet'], $native_options['columns_mobile'], $native_options['arrow_style'], $native_options['dot_style'], $native_options['show_dots'], $native_options['speed'] );
		$uid     = PS_UXB_Helpers::uid( 'ps-uxb-product-slider' );
		$attrs   = self::multislider_shell(
			PS_UXB_Helpers::class_names( array( 'ps-uxb-multislider', 'ps-uxb-multislider--arrows-' . $arrow_mode, $class ) ),
			$columns,
			$rows,
			array_merge( $options, array( 'id' => $uid ) )
		);
		$html   = '<div' . $attrs . '>';
		if ( '' !== $title ) {
			if ( $title_arrows ) {
				$html .= '<div class="ps-uxb-multislider__titlebar"><h2 class="' . esc_attr( $title_class ) . '">' . esc_html( $title ) . '</h2><div class="ps-uxb-multislider__arrow-group">' . self::multislider_arrows( __( 'Previous products', 'ps-boost-elements-for-ux-builder' ), __( 'Next products', 'ps-boost-elements-for-ux-builder' ) ) . '</div></div>';
			} else {
				$html .= '<h2 class="' . esc_attr( $title_class ) . '">' . esc_html( $title ) . '</h2>';
			}
		}
		$html  .= '<div class="ps-uxb-multislider__viewport"><div class="ps-uxb-multislider__track">';

		foreach ( $slides as $index => $slide_ids ) {
			$html .= '<div class="ps-uxb-multislider__slide" data-ps-slide="' . esc_attr( (string) $index ) . '">';
			$html .= self::render_native( $slide_ids, array_merge( $native_options, array( 'type' => 'row', 'columns' => (string) $columns, 'col_spacing' => 'normal', 'nested_static' => true ) ) );
			$html .= '</div>';
		}

		$html .= '</div></div>';
		if ( ! $title_arrows && ! ( 'title' === $arrow_mode && $external_controls ) ) {
			$html .= self::multislider_arrows( __( 'Previous products', 'ps-boost-elements-for-ux-builder' ), __( 'Next products', 'ps-boost-elements-for-ux-builder' ) );
		}
		if ( ! array_key_exists( 'show_dots', $options ) || ! empty( $options['show_dots'] ) ) {
			$html .= self::multislider_dots();
		}
		$html .= '</div>';

		return $html;
	}

	/**
	 * Tước cơ chế Flickity của renderer native khi nó nằm trong slider riêng.
	 *
	 * @param string $html Markup native.
	 * @return string
	 */
	protected static function strip_native_slider_markup( $html ) {
		$html = preg_replace( '/\sdata-flickity(?:-options)?\s*=\s*(?:"[^"]*"|\'[^\']*\')/i', '', (string) $html );
		$html = preg_replace_callback(
			'/\sclass=(["\'])(.*?)\1/i',
			static function ( $matches ) {
				$classes = preg_split( '/\s+/', trim( $matches[2] ) );
				$classes = array_values( array_filter( (array) $classes, static function ( $class ) {
					return ! in_array( $class, array( 'slider', 'row-slider', 'row-small', 'row-xsmall', 'row-large', 'flickity-enabled', 'is-draggable' ), true ) && 0 !== strpos( $class, 'slider-nav-' );
				} ) );

				return ' class=' . $matches[1] . implode( ' ', $classes ) . $matches[1];
			},
			(string) $html
		);

		return (string) $html;
	}

	/**
	 * Fallback rất nhẹ khi Flatsome chưa đăng ký [ux_products] (chủ yếu để
	 * preview/test không bị lộ shortcode nguyên văn).
	 *
	 * @param int[]  $ids     Product IDs.
	 * @param array  $options Options.
	 * @return string
	 */
	protected static function render_fallback( $ids, $options = array() ) {
		$html = '<div class="products row ps-uxb-products-fallback">';

		foreach ( self::parse_ids( $ids ) as $id ) {
			$name = function_exists( 'get_the_title' ) ? get_the_title( $id ) : sprintf( __( 'Product #%d', 'ps-boost-elements-for-ux-builder' ), $id );
			$url  = function_exists( 'get_permalink' ) ? get_permalink( $id ) : '#';
			$html .= '<div class="product col"><div class="col-inner"><div class="product-small"><div class="box-text"><h3 class="name product-title"><a href="' . esc_url( $url ) . '">' . esc_html( $name ) . '</a></h3></div></div></div></div>';
		}

		return $html . '</div>';
	}
}

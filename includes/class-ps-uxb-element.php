<?php
/**
 * Abstract class cho mọi element của plugin.
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Element
 */
abstract class PS_UXB_Element {

	/**
	 * Shortcode tag, bắt buộc ghi đè.
	 *
	 * @var string
	 */
	protected $tag = '';

	/**
	 * Nhóm hiển thị trong panel UX Builder.
	 *
	 * @var string
	 */
	protected $category = 'PS Addons';

	/**
	 * Thứ tự ưu tiên trong panel.
	 *
	 * @var int
	 */
	protected $priority = 10;

	/**
	 * UX Builder có bọc element trong div riêng hay không.
	 *
	 * Mặc định của Flatsome là true; chỉ những element tự dựng đủ khung bao
	 * (như [tab]) mới đặt false. Element của plugin xuất HTML tự do nên để true,
	 * nếu không trình dựng không có nút DOM để chọn / kéo thả.
	 *
	 * @var bool
	 */
	protected $wrap = true;

	/**
	 * Element có chứa element con hay không.
	 *
	 * @var bool
	 */
	protected $nested = false;

	/**
	 * Element nhận nội dung bên trong (kéo thả element khác vào), dù không có element con riêng.
	 *
	 * @var bool
	 */
	protected $container = false;

	/**
	 * Số mục mẫu sinh ra trong preset mặc định của element chứa element con.
	 *
	 * @var int
	 */
	protected $preset_children = 3;

	/**
	 * Cache mảng giá trị mặc định.
	 *
	 * @var array|null
	 */
	protected $defaults = null;

	/**
	 * Element có hỗ trợ tab Animation dùng chung hay không.
	 *
	 * @var bool
	 */
	protected $supports_animation = true;

	/**
	 * Tên hiển thị của element.
	 *
	 * @return string
	 */
	abstract public function get_name();

	/**
	 * Danh sách field cấu hình cho UX Builder.
	 *
	 * @return array
	 */
	abstract public function get_fields();

	/**
	 * Render ra HTML frontend.
	 *
	 * @param array  $atts Thuộc tính đã được chuẩn hoá.
	 * @param string $content Nội dung bên trong shortcode.
	 * @return string
	 */
	abstract public function render( $atts, $content = '' );

	/**
	 * Render khi đang ở trong trình dựng UX Builder.
	 *
	 * Mặc định giống hệt frontend. Element chứa element con phải ghi đè: trong
	 * trình dựng chúng không nhận được shortcode con, chỉ nhận thẻ <content/>.
	 *
	 * @param array  $atts Thuộc tính đã chuẩn hoá.
	 * @param string $content Nội dung bên trong shortcode.
	 * @return string
	 */
	public function render_builder( $atts, $content = '' ) {
		return $this->render( $atts, $content );
	}

	/**
	 * Shortcode tag.
	 *
	 * @return string
	 */
	public function get_tag() {
		return $this->tag;
	}

	/**
	 * Nhóm hiển thị.
	 *
	 * @return string
	 */
	public function get_category() {
		return $this->category;
	}

	/**
	 * Điều kiện để element được nạp (ví dụ cần WooCommerce).
	 *
	 * @return bool
	 */
	public function is_available() {
		return '' !== $this->tag;
	}

	/**
	 * Danh sách stylesheet của element: slug => mảng dependency.
	 *
	 * @return array<string,array>
	 */
	public function get_styles() {
		return array();
	}

	/**
	 * Danh sách script của element: slug => mảng dependency.
	 *
	 * @return array<string,array>
	 */
	public function get_scripts() {
		return array();
	}

	/**
	 * Element con (nếu có): tag => array( name, options, render, info ).
	 *
	 * @return array<string,array>
	 */
	public function get_children() {
		return array();
	}

	/**
	 * Ảnh thumbnail hiển thị trong panel (URL).
	 *
	 * @return string
	 */
	public function get_thumbnail() {
		$tag       = sanitize_key( $this->tag );
		$thumbnail = 'presentation';
		$thumbnails = array(
			'ps_uxb_sale_countdown'     => 'sale-countdown',
			'ps_uxb_before_after'       => 'before-after',
			'ps_uxb_flash_sale'         => 'flash-sale',
			'ps_uxb_product_ajax_tabs'  => 'product-ajax-tabs',
			'ps_uxb_product_category_slider' => 'product-category-slider',
			'ps_uxb_product_slider_rows' => 'product-slider-rows',
			'ps_uxb_coupon_showcase'     => 'coupon-showcase',
			'ps_uxb_brand_showcase'       => 'brand-showcase',
			'ps_uxb_marquee'             => 'marquee',
			'ps_uxb_table'               => 'table',
			'ps_uxb_news_widget'        => 'news-widget',
			'ps_uxb_post_carousel'      => 'post-carousel',
			'ps_uxb_post_list'          => 'post-list',
			'ps_uxb_post_magazine'      => 'post-magazine',
			'ps_uxb_post_masonry'       => 'post-masonry',
			'ps_uxb_post_tabs'          => 'post-tabs',
			'ps_uxb_post_ticker'        => 'post-ticker',
			'ps_uxb_post_trending'      => 'post-trending',
			'ps_uxb_tabs'               => 'advanced-tabs',
			'ps_uxb_chart'              => 'chart',
			'ps_uxb_circle_counter'     => 'circle-counter',
			'ps_uxb_info_circle'        => 'info-circle',
			'ps_uxb_progress_bar'       => 'progress-bar',
			'ps_uxb_stat_counter'       => 'stat-counter',
			'ps_uxb_carousel'           => 'advanced-carousel',
			'ps_uxb_advanced_heading'   => 'advanced-heading',
			'ps_uxb_creative_link'      => 'creative-link',
			'ps_uxb_dual_button'        => 'dual-button',
			'ps_uxb_dual_heading'       => 'dual-heading',
			'ps_uxb_expandable'         => 'expandable',
			'ps_uxb_flip_box'           => 'flip-box',
			'ps_uxb_highlight_box'      => 'highlight-box',
			'ps_uxb_image_separator'    => 'image-separator',
			'ps_uxb_info_box'            => 'info-box',
			'ps_uxb_interactive_banner' => 'interactive-banner',
			'ps_uxb_modal'               => 'modal',
			'ps_uxb_pricing_table'       => 'pricing-table',
			'ps_uxb_ribbon'               => 'ribbon',
			'ps_uxb_row_separator'        => 'row-separator',
			'ps_uxb_timeline'              => 'timeline',
			'ps_uxb_fullpage'              => 'fullpage',
		);

		if ( isset( $thumbnails[ $tag ] ) ) {
			$thumbnail = $thumbnails[ $tag ];
		} elseif ( 'ps_uxb_sale_countdown' === $tag ) {
			$thumbnail = 'commerce';
		} elseif ( 0 === strpos( $tag, 'ps_uxb_post_' ) || 'ps_uxb_news_widget' === $tag ) {
			$thumbnail = 'content';
		} elseif ( in_array( $tag, array( 'ps_uxb_progress_bar', 'ps_uxb_circle_counter', 'ps_uxb_stat_counter', 'ps_uxb_chart', 'ps_uxb_tabs', 'ps_uxb_info_circle' ), true ) ) {
			$thumbnail = 'data';
		}

		/**
		 * Lets integrators replace the UX Builder preview per element.
		 *
		 * @param string          $url       Preview image URL.
		 * @param string          $tag       Shortcode tag.
		 * @param PS_UXB_Element  $element   Element instance.
		 */
		return apply_filters(
			'ps_uxb_element_thumbnail',
			PS_UXB_URL . 'assets/images/ux-builder/' . $thumbnail . '.svg',
			$tag,
			$this
		);
	}

	/**
	 * Tên tiếng Anh nhất quán trong UX Builder.
	 *
	 * Nội dung frontend vẫn có thể được bản địa hoá bằng text domain; nhãn trong
	 * thư viện element ưu tiên tên sản phẩm dễ tìm kiếm cho người dùng quốc tế.
	 *
	 * @return string
	 */
	public function get_builder_name() {
		$tag   = sanitize_key( $this->tag );
		$names = array(
			'ps_uxb_chart'         => 'Chart',
			'ps_uxb_news_widget'   => 'News Widget',
			'ps_uxb_post_carousel' => 'Featured Post Carousel',
			'ps_uxb_post_list'     => 'Numbered Post List',
			'ps_uxb_post_tabs'     => 'Post Category Tabs',
		);

		return apply_filters(
			'ps_uxb_element_builder_name',
			isset( $names[ $tag ] ) ? $names[ $tag ] : $this->get_name(),
			$tag,
			$this
		);
	}

	/**
	 * Nhóm UX Builder bằng tiếng Anh, độc lập với ngôn ngữ frontend.
	 *
	 * @return string
	 */
	public function get_builder_category() {
		$tag      = sanitize_key( $this->tag );
		$category = 'PS Addons — Content & Interaction';

		if ( in_array( $tag, array( 'ps_uxb_sale_countdown', 'ps_uxb_flash_sale', 'ps_uxb_product_ajax_tabs', 'ps_uxb_product_category_slider', 'ps_uxb_product_slider_rows', 'ps_uxb_coupon_showcase', 'ps_uxb_brand_showcase' ), true ) ) {
			$category = 'PS Addons — WooCommerce';
		} elseif ( 0 === strpos( $tag, 'ps_uxb_post_' ) || 'ps_uxb_news_widget' === $tag ) {
			$category = 'PS Addons — Posts';
		} elseif ( in_array( $tag, array( 'ps_uxb_progress_bar', 'ps_uxb_circle_counter', 'ps_uxb_stat_counter', 'ps_uxb_chart', 'ps_uxb_tabs', 'ps_uxb_info_circle' ), true ) ) {
			$category = 'PS Addons — Data & Visualization';
		}

		return apply_filters( 'ps_uxb_element_builder_category', $category, $tag, $this );
	}

	/**
	 * Template hiển thị tên element trong cây layout của UX Builder.
	 *
	 * @return string
	 */
	public function get_info() {
		return '';
	}

	/**
	 * Preset dựng sẵn.
	 *
	 * @return array
	 */
	public function get_presets() {
		return array();
	}

	/**
	 * Mảng giá trị mặc định lấy từ định nghĩa field.
	 *
	 * @return array
	 */
	public function get_defaults() {
		if ( null !== $this->defaults ) {
			return $this->defaults;
		}

		$this->defaults = self::extract_defaults( $this->get_all_fields() );

		return $this->defaults;
	}

	/**
	 * Lấy toàn bộ field, gồm cả field của Animation Engine.
	 *
	 * @return array
	 */
	public function get_all_fields() {
		$fields = $this->get_fields();

		if ( $this->supports_animation && class_exists( 'PS_UXB_Animation' ) ) {
			$fields = array_merge( $fields, PS_UXB_Animation::get_fields() );
		}

		/**
		 * Cho phép chỉnh sửa field của element.
		 *
		 * @param array            $fields  Danh sách field.
		 * @param PS_UXB_Element   $element Element hiện tại.
		 */
		return apply_filters( 'ps_uxb_element_fields', $fields, $this );
	}

	/**
	 * Trích giá trị mặc định từ cấu trúc field (đệ quy qua group).
	 *
	 * @param array $fields Danh sách field.
	 * @return array
	 */
	public static function extract_defaults( $fields ) {
		$defaults = array();

		foreach ( (array) $fields as $key => $field ) {
			if ( ! is_array( $field ) ) {
				continue;
			}

			if ( isset( $field['options'] ) && isset( $field['type'] ) && 'group' === $field['type'] ) {
				$defaults = array_merge( $defaults, self::extract_defaults( $field['options'] ) );
				continue;
			}

			$defaults[ $key ] = isset( $field['default'] ) ? $field['default'] : '';
		}

		return $defaults;
	}

	/**
	 * Map attributes from the first demo schema to the current field names.
	 *
	 * Shortcode attributes are intentionally normalized before
	 * `shortcode_atts()` runs. This keeps existing field names and tags stable
	 * while allowing pages created with the earlier demo schema to continue to
	 * render after the fields were renamed for the public builder UI.
	 *
	 * @param array $atts Raw shortcode attributes.
	 * @return array
	 */
	protected function normalize_legacy_atts( $atts ) {
		$maps = array(
			'ps_uxb_sale_countdown'     => array(
				'variant' => 'display',
				'date'    => 'end_at',
			),
			'ps_uxb_stat_counter'       => array(
				'value' => 'number',
				'size'  => 'number_size',
			),
			'ps_uxb_dual_button'         => array(
				'first_text'    => 'text_1',
				'first_link'    => 'link_1',
				'first_icon'    => 'icon_1',
				'first_bg'      => 'bg_1',
				'first_color'   => 'color_1',
				'second_text'   => 'text_2',
				'second_link'   => 'link_2',
				'second_icon'   => 'icon_2',
				'second_bg'     => 'bg_2',
				'second_color'  => 'color_2',
			),
			'ps_uxb_pricing_table'       => array(
				'plan' => 'title',
			),
			'ps_uxb_timeline'            => array(
				'dot_color' => 'accent',
				'dot_size'  => 'marker_size',
			),
			'ps_uxb_modal'               => array(
				'button_text' => 'trigger_text',
				'backdrop'    => 'overlay_color',
			),
			'ps_uxb_info_circle'         => array(
				'center_title' => 'center_text',
				'center_bg'    => 'accent',
			),
			'ps_uxb_flip_box'            => array(
				'title'    => 'front_title',
				'subtitle' => 'front_text',
				'flip'     => 'direction',
			),
			'ps_uxb_image_separator'     => array(
				'overlay_color'   => 'line_color',
				'overlay_opacity' => 'opacity',
			),
			'ps_uxb_interactive_banner'  => array(
				'overlay_color' => 'overlay',
				'effect'        => 'image_effect',
				'align'         => 'position',
				'button_link'   => 'link',
			),
		);

		if ( isset( $maps[ $this->tag ] ) ) {
			foreach ( $maps[ $this->tag ] as $legacy => $current ) {
				if ( array_key_exists( $legacy, $atts ) && ! array_key_exists( $current, $atts ) ) {
					$atts[ $current ] = $atts[ $legacy ];
				}
			}
		}

		if ( 0 === strpos( $this->tag, 'ps_uxb_post_' ) ) {
			if ( array_key_exists( 'category', $atts ) && ! array_key_exists( 'categories', $atts ) ) {
				$atts['categories'] = $atts['category'];
			}

			if ( array_key_exists( 'limit', $atts ) && ! array_key_exists( 'count', $atts ) ) {
				$atts['count'] = $atts['limit'];
			}
		}

		if ( 'ps_uxb_timeline' === $this->tag && isset( $atts['layout'] ) ) {
			$atts['layout'] = array(
				'horizontal' => 'horizontal',
				'vertical'   => 'vertical',
				'alternate'  => 'alternate',
				'center'     => 'vertical',
				'left'       => 'alternate',
			)[ sanitize_key( $atts['layout'] ) ] ?? $atts['layout'];
		}

		if ( 'ps_uxb_sale_countdown' === $this->tag && isset( $atts['display'] ) ) {
			$display = sanitize_key( $atts['display'] );
			$atts['display'] = array(
				'cards'  => 'grid',
				'product' => 'single',
				'slider' => 'slider',
			)[ $display ] ?? $atts['display'];
		}

		if ( 'ps_uxb_image_separator' === $this->tag && ! array_key_exists( 'image', $atts ) && isset( $atts['caption'] ) ) {
			$caption = trim( (string) $atts['caption'] );
			if ( is_numeric( $caption ) || preg_match( '#^https?://#i', $caption ) ) {
				$atts['image'] = $caption;
			}
		}

		return $atts;
	}

	/**
	 * Đăng ký shortcode frontend (gồm cả element con).
	 *
	 * @return void
	 */
	public function register_shortcodes() {
		add_shortcode( $this->tag, array( $this, 'do_shortcode' ) );

		foreach ( $this->get_children() as $child_tag => $child ) {
			$callback = isset( $child['render'] ) ? $child['render'] : null;

			if ( ! is_callable( $callback ) ) {
				continue;
			}

			add_shortcode(
				$child_tag,
				function ( $atts, $content = '' ) use ( $child, $callback, $child_tag ) {
					$defaults = self::extract_defaults( isset( $child['options'] ) ? $child['options'] : array() );
					$atts     = shortcode_atts( $defaults, (array) $atts, $child_tag );

					return call_user_func( $callback, $atts, $content );
				}
			);
		}
	}

	/**
	 * Callback shortcode chính.
	 *
	 * @param array|string $atts Thuộc tính thô.
	 * @param string       $content Nội dung.
	 * @return string
	 */
	public function do_shortcode( $atts, $content = '' ) {
		try {
			$atts = $this->normalize_legacy_atts( (array) $atts );
			$atts = shortcode_atts( $this->get_defaults(), $atts, $this->tag );

			$this->enqueue_assets();

			$output = self::is_builder()
				? $this->render_builder( $atts, $content )
				: $this->render( $atts, $content );
		} catch ( Throwable $e ) {
			// Lỗi của một element không được phép làm trắng cả trang.
			// Keep element failures isolated without writing arbitrary exception data
			// to the site's PHP error log.

			if ( current_user_can( 'edit_posts' ) ) {
				return sprintf(
					'<div class="ps-uxb-error" style="padding:12px 16px;border:1px solid #d64545;border-radius:6px;color:#b34747;font-size:13px">%s</div>',
					esc_html(
						sprintf(
							/* translators: 1: shortcode tag, 2: thông báo lỗi. */
							__( 'PS Boost Elements for UX Builder — element [%1$s] encountered an error: %2$s', 'ps-boost-elements-for-ux-builder' ),
							$this->tag,
							$e->getMessage()
						)
					)
				);
			}

			return '<!-- ps-uxb: ' . esc_html( $this->tag ) . ' error -->';
		}

		/**
		 * Lọc HTML đầu ra của element.
		 *
		 * @param string         $output  HTML.
		 * @param array          $atts    Thuộc tính.
		 * @param PS_UXB_Element $element Element.
		 */
		return apply_filters( 'ps_uxb_element_output', $output, $atts, $this );
	}

	/**
	 * Enqueue asset của element khi thực sự render.
	 *
	 * @return void
	 */
	public function enqueue_assets() {
		if ( ! class_exists( 'PS_UXB_Assets' ) ) {
			return;
		}

		PS_UXB_Assets::enqueue_style( 'base' );

		foreach ( array_keys( $this->get_styles() ) as $slug ) {
			PS_UXB_Assets::enqueue_style( $slug );
		}

		foreach ( array_keys( $this->get_scripts() ) as $slug ) {
			PS_UXB_Assets::enqueue_script( $slug );
		}

		if ( $this->supports_animation ) {
			PS_UXB_Assets::enqueue_style( 'animation' );
			PS_UXB_Assets::enqueue_script( 'animation' );
		}
	}

	/**
	 * Cấu hình đầy đủ gửi cho UX Builder.
	 *
	 * @return array
	 */
	public function get_config() {
		$config = array(
			'name'     => $this->get_builder_name(),
			'category' => $this->get_builder_category(),
			'priority' => $this->priority,
			'wrap'     => $this->wrap,
			'options'  => PS_UXB_Compat::prepare_options( $this->get_all_fields() ),
		);

		$thumbnail = $this->get_thumbnail();
		if ( $thumbnail ) {
			$config['thumbnail'] = $thumbnail;
		}

		$info = $this->get_info();
		if ( $info ) {
			$config['info'] = $info;
		}

		$children = $this->get_children();

		// UX Builder nhận biết element chứa nội dung qua 'type' => 'container'
		// (xem UxBuilder\Collections\Elements::set) chứ không phải khoá 'nested'.
		if ( $this->nested && $children ) {
			$config['type']  = 'container';
			$config['allow'] = array_keys( $children );
		} elseif ( $this->container ) {
			$config['type'] = 'container';
		}

		$presets = $this->get_presets();

		if ( ! $presets && $this->nested && $children ) {
			$presets = $this->build_default_preset( $children );
		}

		if ( $presets ) {
			$config['presets'] = $presets;
		}

		/**
		 * Cho phép chỉnh cấu hình element trước khi đăng ký với UX Builder.
		 *
		 * @param array          $config  Cấu hình.
		 * @param PS_UXB_Element $element Element.
		 */
		return apply_filters( 'ps_uxb_element_config', $config, $this );
	}

	/**
	 * Preset mặc định cho element chứa element con: tạo sẵn vài mục mẫu
	 * để khi kéo element vào trang không phải một khung rỗng.
	 *
	 * @param array $children Element con.
	 * @return array
	 */
	protected function build_default_preset( $children ) {
		$child_tag = key( $children );
		$single    = self::child_is_container( $children[ $child_tag ] )
			? '[' . $child_tag . '][/' . $child_tag . ']'
			: '[' . $child_tag . ']';
		$inner     = str_repeat( $single, max( 1, (int) $this->preset_children ) );

		return array(
			array(
				'name'    => __( 'Default', 'ps-boost-elements-for-ux-builder' ),
				'content' => '[' . $this->tag . ']' . $inner . '[/' . $this->tag . ']',
			),
		);
	}

	/**
	 * Đăng ký element (và element con) với UX Builder.
	 *
	 * @return void
	 */
	public function register_ux_builder() {
		add_ux_builder_shortcode( $this->tag, $this->get_config() );

		foreach ( $this->get_children() as $child_tag => $child ) {
			// Giống hệt cách Flatsome khai báo [tab] cho [tabgroup]:
			// container + require cha + ẩn khỏi danh sách thêm element.
			$child_config = array(
				'name'     => isset( $child['name'] ) ? $child['name'] : __( 'Item', 'ps-boost-elements-for-ux-builder' ),
				'category' => $this->get_builder_category(),
				'wrap'     => false,
				'hidden'   => true,
				'require'  => array( $this->tag ),
				'options'  => PS_UXB_Compat::prepare_options( isset( $child['options'] ) ? $child['options'] : array() ),
			);

			// Mục chỉ có dữ liệu (không nhận element bên trong) phải là element
			// thường: Flatsome dựa vào khoá 'type' để quyết định shortcode có
			// thẻ đóng hay không.
			if ( self::child_is_container( $child ) ) {
				$child_config['type'] = 'container';
			}

			if ( ! empty( $child['info'] ) ) {
				$child_config['info'] = $child['info'];
			}

			if ( ! empty( $child['template'] ) ) {
				$child_config['template'] = $child['template'];
			}

			add_ux_builder_shortcode( $child_tag, $child_config );
		}
	}

	/**
	 * Lấy chuỗi thuộc tính animation cho phần tử gốc của element.
	 *
	 * @param array $atts Thuộc tính element.
	 * @return string
	 */
	protected function animation_attrs( $atts ) {
		if ( ! $this->supports_animation || ! class_exists( 'PS_UXB_Animation' ) ) {
			return '';
		}

		return PS_UXB_Animation::build_attributes( $atts );
	}

	/**
	 * Lấy class animation cho phần tử gốc.
	 *
	 * @param array $atts Thuộc tính element.
	 * @return string
	 */
	protected function animation_class( $atts ) {
		if ( ! $this->supports_animation || ! class_exists( 'PS_UXB_Animation' ) ) {
			return '';
		}

		return PS_UXB_Animation::build_class( $atts );
	}

	/**
	 * Element con có nhận nội dung (kéo element khác vào) hay không.
	 *
	 * Mặc định là có; khai báo 'container' => false cho mục chỉ chứa dữ liệu.
	 *
	 * @param array $child Khai báo element con.
	 * @return bool
	 */
	public static function child_is_container( $child ) {
		return ! isset( $child['container'] ) || $child['container'];
	}

	/**
	 * Đang render bên trong trình dựng UX Builder hay không.
	 *
	 * UxBuilder\Ajax\DoShortcode định nghĩa hằng số này khi render từng element
	 * trong khung soạn thảo. Lúc đó element con KHÔNG được truyền vào element cha
	 * — cha chỉ nhận thẻ đánh dấu <content></content> để trình dựng gắn con vào.
	 *
	 * @return bool
	 */
	public static function is_builder() {
		return defined( 'UX_BUILDER_AJAX_REQUEST' ) && UX_BUILDER_AJAX_REQUEST;
	}

	/**
	 * Render nội dung con của shortcode (giữ nguyên shortcode lồng nhau).
	 *
	 * @param string $content Nội dung.
	 * @return string
	 */
	protected function content( $content ) {
		$content = (string) $content;

		if ( self::is_builder() ) {
			return do_shortcode( $content );
		}

		return do_shortcode( $this->sanitize_inner_html( $content ) );
	}

	/**
	 * Nội dung bên trong đã render, sẵn sàng để in ra.
	 *
	 * Không dùng wp_kses_post ở đây: chuỗi này là HTML do element khác sinh ra
	 * (đã tự escape), và trong trình dựng nó chứa thẻ đánh dấu <content></content>
	 * mà kses sẽ xoá mất, khiến không kéo thả được element con.
	 *
	 * @param string $content Nội dung thô.
	 * @return string
	 */
	protected function inner_html( $content ) {
		return $this->content( $content );
	}

	/**
	 * Lọc HTML literal của nội dung container trước khi chạy shortcode con.
	 *
	 * Shortcode con được giữ nguyên để WordPress render tiếp, còn output do
	 * chính shortcode con sinh ra không bị lọc lại ở lớp cha. Vì vậy markup
	 * hợp lệ của element con vẫn giữ nguyên, trong khi HTML literal nguy hiểm
	 * không thể chui qua frontend.
	 *
	 * @param string $content Nội dung thô.
	 * @return string
	 */
	protected function sanitize_inner_html( $content ) {
		if ( ! function_exists( 'wp_kses' ) || ! function_exists( 'wp_kses_allowed_html' ) ) {
			return strip_tags( (string) $content );
		}

		$allowed = wp_kses_allowed_html( 'post' );
		$global  = array(
			'class'    => true,
			'id'       => true,
			'style'    => true,
			'title'    => true,
			'role'     => true,
			'tabindex' => true,
			'dir'      => true,
			'lang'     => true,
			'hidden'   => true,
			'data-*'   => true,
			'aria-*'   => true,
		);

		foreach ( array_keys( $allowed ) as $tag ) {
			$allowed[ $tag ] = array_merge( $global, (array) $allowed[ $tag ] );
		}

		$allowed['div'] = array_merge( $global, array( 'align' => true ) );
		foreach ( array( 'span', 'section', 'article', 'header', 'footer', 'main', 'nav', 'aside', 'figure', 'figcaption', 'details', 'summary' ) as $tag ) {
			$allowed[ $tag ] = $global;
		}
		$allowed['button'] = array_merge(
			$global,
			array(
				'type'     => true,
				'name'     => true,
				'value'    => true,
				'disabled' => true,
			)
		);
		$allowed['a'] = array_merge(
			$global,
			array(
				'href'     => true,
				'target'   => true,
				'rel'      => true,
				'download' => true,
			)
		);
		$allowed['img'] = array_merge(
			$global,
			array(
				'src'      => true,
				'srcset'   => true,
				'sizes'    => true,
				'alt'      => true,
				'width'    => true,
				'height'   => true,
				'loading'  => true,
				'decoding' => true,
			)
		);
		$allowed['table'] = array_merge( $global, array( 'border' => true, 'cellpadding' => true, 'cellspacing' => true ) );
		$allowed['th'] = array_merge( $global, array( 'colspan' => true, 'rowspan' => true, 'scope' => true ) );
		$allowed['td'] = array_merge( $global, array( 'colspan' => true, 'rowspan' => true ) );

		foreach ( array( 'script', 'iframe', 'object', 'embed', 'form', 'style', 'meta', 'link', 'base', 'applet' ) as $tag ) {
			unset( $allowed[ $tag ] );
		}

		return wp_kses( (string) $content, $allowed );
	}

	/**
	 * Field "Class CSS bổ sung" dùng chung cho mọi element.
	 *
	 * @return array
	 */
	protected function css_class_field() {
		return array(
			'class' => array(
				'type'    => 'textfield',
				'heading' => __( 'Additional CSS class', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
				'group'   => __( 'Advanced', 'ps-boost-elements-for-ux-builder' ),
			),
		);
	}
}

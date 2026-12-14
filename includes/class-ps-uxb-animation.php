<?php
/**
 * Animation Engine — module dùng chung cho mọi element (kể cả element gốc của UX Builder).
 *
 * Toàn bộ hiệu ứng chạy trên 1 file JS duy nhất dùng IntersectionObserver,
 * và 1 file CSS chứa keyframes đã tối ưu (không nạp trọn bộ Animate.css).
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Animation
 */
class PS_UXB_Animation {

	/**
	 * Đã khởi tạo hay chưa.
	 *
	 * @var bool
	 */
	protected static $booted = false;

	/**
	 * Gắn hook.
	 *
	 * @return void
	 */
	public static function init() {
		if ( self::$booted ) {
			return;
		}

		self::$booted = true;

		// Thêm tab Animation vào các element gốc của UX Builder.
		//
		// Tên hook lấy từ UxBuilder\Collections\Elements::set(): khi một element
		// được đăng ký, Flatsome chạy "ux_builder_shortcode_data" (kèm tag) rồi
		// "ux_builder_shortcode_data_{$tag}". Đây là hai hook duy nhất cho phép
		// chỉnh cấu hình element gốc.
		add_filter( 'ux_builder_shortcode_data', array( __CLASS__, 'filter_core_options_generic' ), 20, 2 );

		foreach ( self::get_core_tags() as $tag ) {
			add_filter( 'ux_builder_shortcode_data_' . $tag, array( __CLASS__, 'filter_core_options' ), 20 );
		}

		// Section có thêm một bộ hiệu ứng nền riêng, chỉ xuất hiện trong

		// Áp animation vào HTML đầu ra của element gốc.
		add_filter( 'do_shortcode_tag', array( __CLASS__, 'filter_shortcode_output' ), 20, 3 );
	}

	/**
	 * Danh sách shortcode gốc của UX Builder được bổ sung tab Animation.
	 *
	 * @return string[]
	 */
	public static function get_core_tags() {
		$tags = array(
			'section',
			'row',
			'col',
			'ux_banner',
			'ux_banner_grid',
			'ux_image',
			'ux_text',
			'text',
			'title',
			'ux_html',
			'ux_video',
			'ux_slider',
			'ux_gallery',
			'ux_stack',
			'ux_price_table',
			'ux_countdown',
			'ux_menu',
			'ux_products',
			'ux_product_categories',
			'ux_product_flip',
			'blog_posts',
			'button',
			'divider',
			'gap',
			'featured_box',
			'message_box',
			'accordion',
			'tabgroup',
			'testimonial',
			'team_member',
			'ux_countup',
			'ux_payment_icons',
			'social_links',
			'ux_search_form',
			'scroll_to',
			'lightbox',
		);

		/**
		 * Cho phép thêm/bớt element gốc nhận tab Animation.
		 *
		 * @param string[] $tags Danh sách shortcode tag.
		 */
		return apply_filters( 'ps_uxb_animation_core_tags', $tags );
	}

	/**
	 * Bổ sung field Animation vào cấu hình element gốc.
	 *
	 * @param array $options Cấu hình element.
	 * @return array
	 */
	public static function filter_core_options( $options ) {
		if ( ! is_array( $options ) ) {
			return $options;
		}

		if ( ! isset( $options['options'] ) || ! is_array( $options['options'] ) ) {
			$options['options'] = array();
		}

		// Field Animation có thể đã nằm sẵn trong một option 'group', nên phải dò đệ quy.
		if ( self::has_option( $options['options'], 'ps_anim' ) ) {
			return $options;
		}

		// Field chèn vào element gốc cũng phải đi qua bộ làm sạch, vì chúng
		// được UX Builder xử lý y hệt field của element plugin.
		$options['options'] = array_merge( $options['options'], PS_UXB_Compat::prepare_options( self::get_fields() ) );

		return $options;
	}

	/**
	 * Tìm một option theo tên, kể cả khi nó nằm trong option loại 'group'.
	 *
	 * @param array  $options Mảng option.
	 * @param string $needle Tên option cần tìm.
	 * @return bool
	 */
	public static function has_option( $options, $needle ) {
		if ( ! is_array( $options ) ) {
			return false;
		}

		if ( isset( $options[ $needle ] ) ) {
			return true;
		}

		foreach ( $options as $option ) {
			if ( is_array( $option ) && ! empty( $option['options'] ) && self::has_option( $option['options'], $needle ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Biến thể generic (một số phiên bản UX Builder dùng filter chung kèm tag).
	 *
	 * @param array  $options Cấu hình element.
	 * @param string $tag Shortcode tag.
	 * @return array
	 */
	public static function filter_core_options_generic( $options, $tag = '' ) {
		if ( ! in_array( $tag, self::get_core_tags(), true ) ) {
			return $options;
		}

		$options = self::filter_core_options( $options );
        return $options;
	}

	

	

	/**
	 * Danh sách hiệu ứng entrance.
	 *
	 * @return array<string,string>
	 */
	public static function get_entrance_choices() {
		$choices = array(
			''             => __( 'None', 'ps-boost-elements-for-ux-builder' ),
			'fade'         => __( 'Fade', 'ps-boost-elements-for-ux-builder' ),
			'fade-up'      => __( 'Fade up', 'ps-boost-elements-for-ux-builder' ),
			'fade-down'    => __( 'Fade down', 'ps-boost-elements-for-ux-builder' ),
			'fade-left'    => __( 'Fade from left', 'ps-boost-elements-for-ux-builder' ),
			'fade-right'   => __( 'Fade from right', 'ps-boost-elements-for-ux-builder' ),
			'slide-up'     => __( 'Slide up', 'ps-boost-elements-for-ux-builder' ),
			'slide-down'   => __( 'Slide down', 'ps-boost-elements-for-ux-builder' ),
			'slide-left'   => __( 'Slide from left', 'ps-boost-elements-for-ux-builder' ),
			'slide-right'  => __( 'Slide from right', 'ps-boost-elements-for-ux-builder' ),
			'zoom-in'      => __( 'Zoom in', 'ps-boost-elements-for-ux-builder' ),
			'zoom-out'     => __( 'Zoom out', 'ps-boost-elements-for-ux-builder' ),
			'flip-x'       => __( 'Flip horizontal', 'ps-boost-elements-for-ux-builder' ),
			'flip-y'       => __( 'Flip vertical', 'ps-boost-elements-for-ux-builder' ),
			'rotate-in'    => __( 'Rotate in', 'ps-boost-elements-for-ux-builder' ),
			'rotate-left'  => __( 'Rotate from left', 'ps-boost-elements-for-ux-builder' ),
			'rotate-right' => __( 'Rotate from right', 'ps-boost-elements-for-ux-builder' ),
			'bounce-in'    => __( 'Bounce in', 'ps-boost-elements-for-ux-builder' ),
			'bounce-up'    => __( 'Bounce up', 'ps-boost-elements-for-ux-builder' ),
			'blur-in'      => __( 'Blur in', 'ps-boost-elements-for-ux-builder' ),
			'skew-in'      => __( 'Skew in', 'ps-boost-elements-for-ux-builder' ),
		);



		return $choices;
	}

	/**
	 * Danh sách hiệu ứng hover.
	 *
	 * @return array<string,string>
	 */
	public static function get_hover_choices() {
		$choices = array(
			''           => __( 'None', 'ps-boost-elements-for-ux-builder' ),
			'grow'       => __( 'Grow', 'ps-boost-elements-for-ux-builder' ),
			'shrink'     => __( 'Shrink', 'ps-boost-elements-for-ux-builder' ),
			'float'      => __( 'Float', 'ps-boost-elements-for-ux-builder' ),
			'sink'       => __( 'Sink', 'ps-boost-elements-for-ux-builder' ),
			'pulse'      => __( 'Pulse', 'ps-boost-elements-for-ux-builder' ),
			'wobble'     => __( 'Wobble', 'ps-boost-elements-for-ux-builder' ),
			'rotate'     => __( 'Rotate', 'ps-boost-elements-for-ux-builder' ),
			'tilt'       => __( '3D tilt', 'ps-boost-elements-for-ux-builder' ),
			'shadow'     => __( 'Shadow', 'ps-boost-elements-for-ux-builder' ),
			'shine'      => __( 'Shine', 'ps-boost-elements-for-ux-builder' ),
		);



		return $choices;
	}

	

	/**
	 * Danh sách hiệu ứng chữ.
	 *
	 * @return array<string,string>
	 */
	public static function get_text_choices() {
		return array(
			''                => __( 'None', 'ps-boost-elements-for-ux-builder' ),
			'typing'          => __( 'Typing', 'ps-boost-elements-for-ux-builder' ),
			'split-chars'     => __( 'Characters fly in', 'ps-boost-elements-for-ux-builder' ),
			'split-words'     => __( 'Words fly in', 'ps-boost-elements-for-ux-builder' ),
			'split-lines-up'  => __( 'Words slide up', 'ps-boost-elements-for-ux-builder' ),
			'highlight'       => __( 'Draw highlight', 'ps-boost-elements-for-ux-builder' ),
			'underline-draw'  => __( 'Draw underline', 'ps-boost-elements-for-ux-builder' ),
		);
	}

	/**
	 * Danh sách field của tab Animation.
	 *
	 * @return array
	 */
	public static function get_fields() {
		$group = __( 'Animation', 'ps-boost-elements-for-ux-builder' );
		$hover_group = $group;
		$fields = array(
			'ps_anim'            => array(
				'type'    => 'select',
				'heading' => __( 'Entrance effect', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
				'options' => self::get_entrance_choices(),
				'group'   => $group,
			),
			'ps_anim_duration'   => array(
				'type'      => 'slider',
				'heading'   => __( 'Duration (ms)', 'ps-boost-elements-for-ux-builder' ),
				'default'   => 700,
				'config'    => array(
					'min'  => 100,
					'max'  => 3000,
					'step' => 50,
				),
				'conditions' => 'ps_anim !== ""',
				'group'      => $group,
			),
			'ps_anim_delay'      => array(
				'type'       => 'slider',
				'heading'    => __( 'Delay (ms)', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 0,
				'config'     => array(
					'min'  => 0,
					'max'  => 3000,
					'step' => 50,
				),
				'conditions' => 'ps_anim !== ""',
				'group'      => $group,
			),
			'ps_anim_easing'     => array(
				'type'       => 'select',
				'heading'    => __( 'Easing', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 'ease-out',
				'options'    => array(
					'ease-out'     => 'ease-out',
					'ease-in'      => 'ease-in',
					'ease-in-out'  => 'ease-in-out',
					'linear'       => 'linear',
					'back-out'     => __( 'Back out (gentle bounce)', 'ps-boost-elements-for-ux-builder' ),
					'expo-out'     => __( 'Expo out (smooth)', 'ps-boost-elements-for-ux-builder' ),
					'spring'       => __( 'Spring (elastic)', 'ps-boost-elements-for-ux-builder' ),
				),
				'conditions' => 'ps_anim !== ""',
				'group'      => $group,
			),
			'ps_anim_offset'     => array(
				'type'       => 'slider',
				'heading'    => __( 'Trigger when visible (%)', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 20,
				'config'     => array(
					'min'  => 0,
					'max'  => 100,
					'step' => 5,
				),
				'conditions' => 'ps_anim !== "" || ps_anim_text !== ""',
				'group'      => $group,
			),
			'ps_anim_repeat'     => array(
				'type'       => 'checkbox',
				'heading'    => __( 'Repeat each time scrolled into view', 'ps-boost-elements-for-ux-builder' ),
				'default'    => false,
				'conditions' => 'ps_anim !== "" || ps_anim_text !== ""',
				'group'      => $group,
			),
			'ps_anim_hover'      => array(
				'type'    => 'select',
				'heading' => __( 'Hover effect', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
				'options' => self::get_hover_choices(),
				'group'   => $hover_group,
			),
			'ps_anim_text'       => array(
				'type'    => 'select',
				'heading' => __( 'Text effect', 'ps-boost-elements-for-ux-builder' ),
				'default' => '',
				'options' => self::get_text_choices(),
				'group'   => $group,
			),
			'ps_anim_text_speed' => array(
				'type'       => 'slider',
				'heading'    => __( 'Text effect speed (ms)', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 60,
				'config'     => array(
					'min'  => 10,
					'max'  => 400,
					'step' => 10,
				),
				'conditions' => 'ps_anim_text !== ""',
				'group'      => $group,
			),
			'ps_parallax'        => array(
				'type'    => 'slider',
				'heading' => __( 'Parallax intensity', 'ps-boost-elements-for-ux-builder' ),
				'default' => 0,
				'config'  => array(
					'min'  => -100,
					'max'  => 100,
					'step' => 5,
				),
				'group'   => $group,
			),
			'ps_parallax_dir'    => array(
				'type'       => 'select',
				'heading'    => __( 'Parallax type', 'ps-boost-elements-for-ux-builder' ),
				'default'    => 'vertical',
				'options'    => array(
					'vertical'   => __( 'Vertical', 'ps-boost-elements-for-ux-builder' ),
					'horizontal' => __( 'Horizontal', 'ps-boost-elements-for-ux-builder' ),
					'zoom'       => __( 'Zoom in', 'ps-boost-elements-for-ux-builder' ),
					'rotate'     => __( 'Rotate', 'ps-boost-elements-for-ux-builder' ),
				),
				'conditions' => 'ps_parallax != "0"',
				'group'      => $group,
			),
		);

		// Các tuỳ chỉnh tốc độ/cường độ/easing của hover là phần nâng cao.
		// Free/WP.org vẫn giữ hover cơ bản đã có từ trước nhưng không nhận các


		/**
		 * Cho phép chỉnh danh sách field của Animation Engine.
		 *
		 * @param array $fields Field.
		 */
		return apply_filters( 'ps_uxb_animation_fields', $fields );
	}

	/**
	 * Kiểm tra shortcode có bật animation hay không.
	 *
	 * @param array $atts Thuộc tính.
	 * @return bool
	 */
	public static function is_active( $atts ) {
		// Trong trình dựng không chạy animation: element chờ cuộn tới sẽ bị ẩn,
		// người dùng tưởng element hỏng và không chọn được.
		if ( class_exists( 'PS_UXB_Helpers' ) && PS_UXB_Helpers::is_ux_builder() ) {
			return false;
		}

		$keys = array( 'ps_anim', 'ps_anim_hover', 'ps_anim_text' );

		foreach ( $keys as $key ) {
			if ( ! empty( $atts[ $key ] ) ) {
				return true;
			}
		}

		return ! empty( $atts['ps_parallax'] ) && 0 !== (int) $atts['ps_parallax'];
	}

	/**
	 * Dựng class cho phần tử có animation.
	 *
	 * @param array $atts Thuộc tính.
	 * @return string
	 */
	public static function build_class( $atts ) {
		if ( ! self::is_active( $atts ) ) {
			return '';
		}

		$classes = array( 'ps-uxb-anim' );

		if ( ! empty( $atts['ps_anim'] ) ) {
			$classes[] = 'ps-uxb-anim--pending';
		}

		if ( ! empty( $atts['ps_anim_hover'] ) ) {
			$hover = PS_UXB_Helpers::one_of( $atts['ps_anim_hover'], array_keys( self::get_hover_choices() ), '' );

			if ( $hover ) {
				$classes[] = 'ps-uxb-hover-' . $hover;
			}
		}

		return PS_UXB_Helpers::class_names( $classes );
	}

	/**
	 * Dựng chuỗi data-attribute cho phần tử có animation.
	 *
	 * @param array $atts Thuộc tính.
	 * @return string
	 */
	public static function build_attributes( $atts ) {
		if ( ! self::is_active( $atts ) ) {
			return '';
		}

		$data = self::build_data( $atts );

		return PS_UXB_Helpers::attrs( $data );
	}

	/**
	 * Mảng data-attribute.
	 *
	 * @param array $atts Thuộc tính.
	 * @return array<string,string>
	 */
	public static function build_data( $atts ) {
		$data = array();

		$entrance = isset( $atts['ps_anim'] )
			? PS_UXB_Helpers::one_of( $atts['ps_anim'], array_keys( self::get_entrance_choices() ), '' )
			: '';

		$text = isset( $atts['ps_anim_text'] )
			? PS_UXB_Helpers::one_of( $atts['ps_anim_text'], array_keys( self::get_text_choices() ), '' )
			: '';
		$hover = isset( $atts['ps_anim_hover'] )
			? PS_UXB_Helpers::one_of( $atts['ps_anim_hover'], array_keys( self::get_hover_choices() ), '' )
			: '';

		$parallax = isset( $atts['ps_parallax'] )
			? PS_UXB_Helpers::sanitize_int( $atts['ps_parallax'], -100, 100, 0 )
			: 0;

		if ( $entrance ) {
			$data['data-ps-anim'] = $entrance;
		}

		if ( $text ) {
			$data['data-ps-text']       = $text;
			$data['data-ps-text-speed'] = (string) PS_UXB_Helpers::sanitize_int(
				isset( $atts['ps_anim_text_speed'] ) ? $atts['ps_anim_text_speed'] : 60,
				10,
				400,
				60
			);
		}

		if ( $entrance || $text ) {
			$data['data-ps-duration'] = (string) PS_UXB_Helpers::sanitize_int(
				isset( $atts['ps_anim_duration'] ) ? $atts['ps_anim_duration'] : 700,
				100,
				3000,
				700
			);
			$data['data-ps-delay']    = (string) PS_UXB_Helpers::sanitize_int(
				isset( $atts['ps_anim_delay'] ) ? $atts['ps_anim_delay'] : 0,
				0,
				3000,
				0
			);
			$data['data-ps-easing']   = PS_UXB_Helpers::one_of(
				isset( $atts['ps_anim_easing'] ) ? $atts['ps_anim_easing'] : 'ease-out',
				array( 'ease-out', 'ease-in', 'ease-in-out', 'linear', 'back-out', 'expo-out', 'spring' ),
				'ease-out'
			);
			$data['data-ps-offset']   = (string) PS_UXB_Helpers::sanitize_int(
				isset( $atts['ps_anim_offset'] ) ? $atts['ps_anim_offset'] : 20,
				0,
				100,
				20
			);

			if ( ! empty( $atts['ps_anim_repeat'] ) && PS_UXB_Helpers::to_bool( $atts['ps_anim_repeat'] ) ) {
				$data['data-ps-repeat'] = '1';
			}
		}

		if ( $hover ) {
			$data['data-ps-hover'] = $hover;


		}

		if ( 0 !== $parallax ) {
			$data['data-ps-parallax']     = (string) $parallax;
			$data['data-ps-parallax-dir'] = PS_UXB_Helpers::one_of(
				isset( $atts['ps_parallax_dir'] ) ? $atts['ps_parallax_dir'] : 'vertical',
				array( 'vertical', 'horizontal', 'zoom', 'rotate' ),
				'vertical'
			);
		}

		return $data;
	}

	

	

	

	/**
	 * Áp animation lên HTML của element gốc UX Builder.
	 *
	 * @param string $output HTML đầu ra.
	 * @param string $tag Shortcode tag.
	 * @param array  $attr Thuộc tính thô.
	 * @return string
	 */
	public static function filter_shortcode_output( $output, $tag, $attr ) {
		// Một số shortcode trả về mảng/đối tượng — không đụng vào để tránh lỗi ép kiểu.
		if ( ! is_string( $output ) || '' === trim( $output ) ) {
			return $output;
		}

		if ( ! is_array( $attr ) || ! is_string( $tag ) ) {
			return $output;
		}

		// Element của plugin đã tự xử lý animation.
		if ( 0 === strpos( $tag, 'ps_uxb_' ) ) {
			return $output;
		}


		if ( ! self::is_active( $attr ) ) {
			return $output;
		}

		PS_UXB_Assets::enqueue_style( 'animation' );
		PS_UXB_Assets::enqueue_script( 'animation' );

		$class = self::build_class( $attr );
		$data  = self::build_data( $attr );



		return self::apply_to_html( $output, $class, $data );
	}

	/**
	 * Gắn class + data-attribute vào thẻ HTML đầu tiên của chuỗi.
	 *
	 * Nếu không tìm được thẻ mở hợp lệ thì bọc bằng 1 thẻ span/div trung tính.
	 *
	 * @param string $html HTML gốc.
	 * @param string $class Class cần thêm.
	 * @param array  $data Data-attribute cần thêm.
	 * @return string
	 */
	public static function apply_to_html( $html, $class, $data ) {
		$attr_string = PS_UXB_Helpers::attrs( $data );
		$done        = false;

		$result = preg_replace_callback(
			'/^(\s*)<([a-z][a-z0-9]*)((?:\s+[^<>]*)?)(\/?)>/i',
			function ( $matches ) use ( $class, $attr_string, &$done ) {
				$done       = true;
				$attributes = $matches[3];

				if ( preg_match( '/\sclass\s*=\s*("|\')(.*?)\1/i', $attributes, $class_match ) ) {
					$merged     = trim( $class_match[2] . ' ' . $class );
					$attributes = str_replace(
						$class_match[0],
						' class="' . esc_attr( $merged ) . '"',
						$attributes
					);
				} else {
					$attributes .= ' class="' . esc_attr( $class ) . '"';
				}

				return $matches[1] . '<' . $matches[2] . $attributes . $attr_string . $matches[4] . '>';
			},
			$html,
			1
		);

		if ( $done && null !== $result ) {
			return $result;
		}

		return '<div class="' . esc_attr( PS_UXB_Helpers::class_names( array( 'ps-uxb-anim-wrap', $class ) ) ) . '"' . $attr_string . '>' . $html . '</div>';
	}
}

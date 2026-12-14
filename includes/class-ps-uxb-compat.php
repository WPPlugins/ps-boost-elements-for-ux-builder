<?php
/**
 * Lớp tương thích với UX Builder.
 *
 * UxBuilder\Options\Options::create() làm thế này:
 *
 *     $option_data  = self::$types[ $data['type'] ];
 *     $option_class = $option_data['class'];
 *     new $option_class( ... );
 *
 * Nếu 'type' không có trong bảng đăng ký thì $option_data là null và Flatsome
 * nổ "Class name must be a valid object or a string" ngay trong
 * ux_builder_editor_data() — sau khi code của plugin đã chạy xong, nên
 * try/catch phía plugin không đỡ được.
 *
 * Giải pháp: nghe filter 'ux_builder_option_type' (được gọi trong
 * Options::register()) để biết CHÍNH XÁC bản Flatsome hiện tại hỗ trợ loại
 * option nào, thay vì đoán. Loại không có thì hạ xuống loại tương đương.
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Compat
 */
class PS_UXB_Compat {

	/**
	 * Loại option do UX Builder đăng ký, phát hiện lúc chạy.
	 *
	 * @var array<string,bool>
	 */
	protected static $registered = array();

	/**
	 * Loại option chắc chắn có ở mọi bản UX Builder — dùng khi không phát hiện được gì.
	 *
	 * @var string[]
	 */
	protected static $fallback_types = array(
		'textfield',
		'textarea',
		'select',
		'checkbox',
		'slider',
		'colorpicker',
		'image',
		'gallery',
	);

	/**
	 * Tên có thể có của bộ chọn icon, theo thứ tự ưu tiên.
	 *
	 * @var string[]
	 */
	protected static $icon_candidates = array( 'icon', 'iconpicker', 'icon-picker', 'ux_icon' );

	/**
	 * Loại option đã bị hạ cấp, để báo cho quản trị viên.
	 *
	 * @var array<string,string>
	 */
	protected static $downgraded = array();

	/**
	 * Bắt đầu lắng nghe đăng ký loại option.
	 *
	 * Phải gọi lúc plugin nạp (trước khi theme nạp) để bắt trọn.
	 *
	 * @return void
	 */
	public static function init() {
		add_filter( 'ux_builder_option_type', array( __CLASS__, 'detect_type' ), 1, 2 );
	}

	/**
	 * Ghi nhận một loại option mà UX Builder đăng ký.
	 *
	 * @param array  $data Cấu hình loại option.
	 * @param string $type Tên loại.
	 * @return array
	 */
	public static function detect_type( $data, $type = '' ) {
		if ( is_string( $type ) && '' !== $type ) {
			self::$registered[ $type ] = true;
		}

		return $data;
	}

	/**
	 * Danh sách loại option UX Builder thực sự hỗ trợ.
	 *
	 * @return string[]
	 */
	public static function get_registered_types() {
		return array_keys( self::$registered );
	}

	/**
	 * Một loại option có dùng được không.
	 *
	 * @param string $type Tên loại.
	 * @return bool
	 */
	public static function supports( $type ) {
		// Chưa phát hiện được gì (theme nạp kiểu khác) → dùng danh sách an toàn.
		if ( ! self::$registered ) {
			return in_array( $type, self::$fallback_types, true );
		}

		return isset( self::$registered[ $type ] );
	}

	/**
	 * Tên loại dùng cho bộ chọn icon, hoặc chuỗi rỗng nếu bản Flatsome này không có.
	 *
	 * @return string
	 */
	public static function icon_type() {
		if ( defined( 'PS_UXB_ICON_PICKER' ) && ! PS_UXB_ICON_PICKER ) {
			return '';
		}

		foreach ( self::$icon_candidates as $candidate ) {
			if ( self::supports( $candidate ) ) {
				return $candidate;
			}
		}

		return '';
	}

	/**
	 * Có gom field thành nhóm theo API 'type' => 'group' của UX Builder không.
	 *
	 * @return bool
	 */
	public static function groups_enabled() {
		if ( defined( 'PS_UXB_OPTION_GROUPS' ) && ! PS_UXB_OPTION_GROUPS ) {
			return false;
		}

		return self::supports( 'group' );
	}

	/**
	 * Danh sách loại option đã bị hạ cấp trên site này.
	 *
	 * @return array<string,string>
	 */
	public static function get_downgraded() {
		return self::$downgraded;
	}

	/**
	 * Icon phổ biến bổ sung ngoài danh sách mặc định của Flatsome.
	 *
	 * Các class này dùng cùng tiền tố icon- để giữ nguyên format giá trị icon
	 * trong shortcode, nhưng được render bằng thư viện Font Awesome Free cục bộ.
	 *
	 * @return array<string,string>
	 */
	protected static function extended_icon_options() {
		return array(
			'icon-address-book'        => 'Address Book',
			'icon-address-card'        => 'Address Card',
			'icon-alarm-clock'         => 'Alarm Clock',
			'icon-anchor'              => 'Anchor',
			'icon-arrow-down'          => 'Arrow Down',
			'icon-arrow-left'          => 'Arrow Left',
			'icon-arrow-right'         => 'Arrow Right',
			'icon-arrow-up'            => 'Arrow Up',
			'icon-arrows-rotate'       => 'Arrows Rotate',
			'icon-at'                  => 'At',
			'icon-award'               => 'Award',
			'icon-bars'                => 'Bars',
			'icon-bell'                => 'Bell',
			'icon-bolt'                => 'Bolt',
			'icon-bookmark'            => 'Bookmark',
			'icon-briefcase'           => 'Briefcase',
			'icon-building'            => 'Building',
			'icon-calendar'            => 'Calendar',
			'icon-calendar-days'       => 'Calendar Days',
			'icon-camera'              => 'Camera',
			'icon-cart-shopping'       => 'Cart Shopping',
			'icon-chart-column'        => 'Chart Column',
			'icon-chart-line'          => 'Chart Line',
			'icon-chart-pie'           => 'Chart Pie',
			'icon-check'               => 'Check',
			'icon-check-double'        => 'Check Double',
			'icon-chevron-down'        => 'Chevron Down',
			'icon-chevron-left'        => 'Chevron Left',
			'icon-chevron-right'       => 'Chevron Right',
			'icon-chevron-up'          => 'Chevron Up',
			'icon-circle-check'        => 'Circle Check',
			'icon-circle-exclamation'  => 'Circle Exclamation',
			'icon-circle-info'         => 'Circle Info',
			'icon-circle-minus'        => 'Circle Minus',
			'icon-circle-plus'         => 'Circle Plus',
			'icon-circle-question'     => 'Circle Question',
			'icon-circle-xmark'        => 'Circle Xmark',
			'icon-clipboard'           => 'Clipboard',
			'icon-cloud'               => 'Cloud',
			'icon-code'                => 'Code',
			'icon-comment'             => 'Comment',
			'icon-comments'            => 'Comments',
			'icon-compass'             => 'Compass',
			'icon-copy'                => 'Copy',
			'icon-credit-card'         => 'Credit Card',
			'icon-cube'                => 'Cube',
			'icon-database'            => 'Database',
			'icon-desktop'             => 'Desktop',
			'icon-download'            => 'Download',
			'icon-ellipsis'            => 'Ellipsis',
			'icon-ellipsis-vertical'   => 'Ellipsis Vertical',
			'icon-envelope'            => 'Envelope',
			'icon-eye'                 => 'Eye',
			'icon-eye-slash'           => 'Eye Slash',
			'icon-file'                => 'File',
			'icon-file-lines'          => 'File Lines',
			'icon-filter'              => 'Filter',
			'icon-flag'                => 'Flag',
			'icon-folder'              => 'Folder',
			'icon-gear'                => 'Gear',
			'icon-globe'               => 'Globe',
			'icon-graduation-cap'      => 'Graduation Cap',
			'icon-hand-pointer'        => 'Hand Pointer',
			'icon-headphones'          => 'Headphones',
			'icon-house'               => 'House',
			'icon-image'               => 'Image',
			'icon-inbox'               => 'Inbox',
			'icon-key'                 => 'Key',
			'icon-laptop'              => 'Laptop',
			'icon-link'                => 'Link',
			'icon-list'                => 'List',
			'icon-location-dot'        => 'Location Dot',
			'icon-magnet'              => 'Magnet',
			'icon-map'                 => 'Map',
			'icon-map-location-dot'    => 'Map Location Dot',
			'icon-microphone'          => 'Microphone',
			'icon-mobile-screen-button' => 'Mobile Screen Button',
			'icon-money-bill'          => 'Money Bill',
			'icon-music'               => 'Music',
			'icon-paper-plane'         => 'Paper Plane',
			'icon-pause'               => 'Pause',
			'icon-pen'                 => 'Pen',
			'icon-pencil'              => 'Pencil',
			'icon-people-group'        => 'People Group',
			'icon-person'              => 'Person',
			'icon-phone-volume'        => 'Phone Volume',
			'icon-photo-film'          => 'Photo Film',
			'icon-print'               => 'Print',
			'icon-rocket'              => 'Rocket',
			'icon-rotate'              => 'Rotate',
			'icon-magnifying-glass'    => 'Magnifying Glass',
			'icon-share'               => 'Share',
			'icon-shield'              => 'Shield',
			'icon-bag-shopping'        => 'Bag Shopping',
			'icon-spinner'             => 'Spinner',
			'icon-stop'                => 'Stop',
			'icon-thumbs-up'           => 'Thumbs Up',
			'icon-ticket'              => 'Ticket',
			'icon-trash'               => 'Trash',
			'icon-truck'               => 'Truck',
			'icon-unlock'              => 'Unlock',
			'icon-upload'              => 'Upload',
			'icon-user-group'          => 'User Group',
			'icon-user-plus'           => 'User Plus',
			'icon-video'               => 'Video',
			'icon-wand-magic-sparkles' => 'Wand Magic Sparkles',
			'icon-wifi'                => 'Wifi',
			'icon-window-maximize'     => 'Window Maximize',
			'icon-wrench'              => 'Wrench',
			'icon-xmark'               => 'Xmark',
		);
	}

	/**
	 * Làm sạch mảng option của một element trước khi giao cho UX Builder.
	 *
	 * @param array $fields Mảng field thô.
	 * @return array
	 */
	public static function prepare_options( $fields ) {
		$flat = array();

		foreach ( (array) $fields as $name => $field ) {
			if ( ! is_array( $field ) || ! isset( $field['type'] ) ) {
				continue;
			}

			$flat[ $name ] = self::prepare_field( $field );
		}

		$output = self::groups_enabled() ? self::build_groups( $flat ) : self::strip_group_keys( $flat );

		/**
		 * Cho phép can thiệp lần cuối vào mảng option gửi cho UX Builder.
		 *
		 * @param array $output Mảng đã xử lý.
		 * @param array $fields Mảng gốc.
		 */
		return apply_filters( 'ps_uxb_prepare_options', $output, $fields );
	}

	/**
	 * Danh sách icon của Flatsome, đọc thẳng từ theme để luôn khớp phiên bản.
	 *
	 * @return array<string,string>
	 */
	public static function icon_options() {
		static $icons = null;

		if ( null !== $icons ) {
			return $icons;
		}

		$icons = array();

		if ( function_exists( 'get_template_directory' ) ) {
			$file = get_template_directory() . '/inc/builder/shortcodes/values/icons.php';

			if ( is_readable( $file ) ) {
				$loaded = include $file;

				if ( is_array( $loaded ) ) {
					$icons = $loaded;
				}
			}
		}

		if ( ! $icons ) {
			// Bản dự phòng khi theme đặt danh sách ở chỗ khác.
			$icons = array(
				''                   => __( 'None', 'ps-boost-elements-for-ux-builder' ),
				'icon-checkmark'     => 'Checkmark',
				'icon-star'          => 'Star',
				'icon-heart'         => 'Heart',
				'icon-clock'         => 'Clock',
				'icon-phone'         => 'Phone',
				'icon-envelop'       => 'Envelope',
				'icon-chat'          => 'Chat',
				'icon-gift'          => 'Gift',
				'icon-tag'           => 'Tag',
				'icon-shopping-cart' => 'Shopping Cart',
				'icon-user'          => 'User',
				'icon-search'        => 'Search',
				'icon-play'          => 'Play',
				'icon-angle-right'   => 'Arrow Right',
				'icon-facebook'      => 'Facebook',
				'icon-instagram'     => 'Instagram',
				'icon-youtube'       => 'Youtube',
				'icon-x'             => 'X / Twitter',
				'icon-linkedin'      => 'LinkedIn',
				'icon-tiktok'        => 'TikTok',
			);
		}

		// Giữ nguyên thứ tự và nhãn của Flatsome; icon mới được nối thêm phía sau.
		$icons += self::extended_icon_options();

		/**
		 * Cho phép chỉnh danh sách icon dùng trong panel.
		 *
		 * @param array $icons Mảng class icon => nhãn.
		 */
		return apply_filters( 'ps_uxb_icon_options', $icons );
	}

	/**
	 * Chuẩn hoá một field: bảo đảm 'type' là loại UX Builder hiểu được.
	 *
	 * @param array $field Field.
	 * @return array
	 */
	protected static function prepare_field( $field ) {
		$field = self::normalize_conditions( $field );
		$type  = (string) $field['type'];

		// Flatsome stores checkbox values as the strings "true" / "false".
		// Matching that shape keeps the UX Builder model and the shortcode renderer
		// in sync from the very first preview render.
		if ( 'checkbox' === $type ) {
			if ( array_key_exists( 'default', $field ) ) {
				$field['default'] = self::checkbox_value( $field['default'] );
			}

			if ( array_key_exists( 'value', $field ) ) {
				$field['value'] = self::checkbox_value( $field['value'] );
			}
		}

		if ( 'icon' === $type ) {
			$icon_type = self::icon_type();

			if ( $icon_type ) {
				$field['type'] = $icon_type;

				return self::normalize_slider( $field );
			}

			// UX Builder không có loại 'icon'. Flatsome lại có sẵn danh sách icon,
			// nên dùng select với đúng danh sách đó — vẫn trả về class icon như cũ.
			if ( self::supports( 'select' ) ) {
				self::$downgraded['icon'] = 'select';
				$field['type']            = 'select';
				$field['options']         = self::icon_options();

				return $field;
			}

			self::$downgraded['icon'] = 'textfield';
			$field['type']            = 'textfield';

			if ( ! isset( $field['description'] ) ) {
				$field['description'] = __( 'Enter a Flatsome icon name, for example icon-star.', 'ps-boost-elements-for-ux-builder' );
			}

			return $field;
		}

		// Flatsome's gallery option is a native media control. It stores the
		// selected attachment IDs directly in the option model and deliberately
		// has no static options/config payload. Keep the field intact just like
		// native postSelect/termSelect fields so Apply can serialize its value
		// back to the shortcode attribute.
		if ( 'gallery' === $type ) {
			$field['type'] = 'gallery';
			return $field;
		}

		if ( self::supports( $type ) ) {
			// Native postSelect fields receive their choices from UX Builder's AJAX
			// control, so they intentionally do not have a static options array.
			if ( 'select' === $type && ! self::is_native_selector_field( $field ) && ( empty( $field['options'] ) || ! is_array( $field['options'] ) ) ) {
				$field['type'] = 'textfield';
				unset( $field['options'] );
			}

			return self::normalize_slider( $field );
		}

		self::$downgraded[ $type ] = ! empty( $field['options'] ) && self::supports( 'select' ) ? 'select' : 'textfield';
		$field['type']             = self::$downgraded[ $type ];

		return $field;
	}

	/**
	 * Bọc mọi số trần trong chuỗi 'conditions' vào dấu nháy.
	 *
	 * UxBuilder\Options\Option::prefix_options_string() thêm tiền tố
	 * "$ctrl.model." vào MỌI token chữ-số nằm ngoài dấu nháy (chỉ chừa
	 * true/false/null/undefined). Vì vậy `ps_parallax !== 0` bị đổi thành
	 * `$ctrl.model.psParallax !== $ctrl.model.0` — AngularJS không phân tích
	 * được, ném lỗi ngay trong $digest và làm hỏng cả trình dựng: không chọn
	 * được element, bấm Update không lưu.
	 *
	 * Bọc số vào dấu nháy giữ nguyên ý nghĩa: toán tử so sánh của JavaScript
	 * (>, >=, <, <=) tự ép chuỗi số về số, còn == / != so sánh lỏng nên "0"
	 * vẫn bằng 0.
	 *
	 * @param array $field Field.
	 * @return array
	 */
	protected static function normalize_conditions( $field ) {
		if ( empty( $field['conditions'] ) || ! is_string( $field['conditions'] ) ) {
			return $field;
		}

		$field['conditions'] = preg_replace( '/(===|!==|==|!=)\s*(true|false)\b/', '$1 "$2"', $field['conditions'] );
		$field['conditions'] = self::quote_numbers( $field['conditions'] );

		return $field;
	}

	/**
	 * Chuẩn hoá giá trị checkbox theo quy ước của Flatsome.
	 *
	 * @param mixed $value Giá trị checkbox.
	 * @return string
	 */
	protected static function checkbox_value( $value ) {
		return PS_UXB_Helpers::to_bool( $value ) ? 'true' : 'false';
	}

	/**
	 * Bọc số nằm ngoài dấu nháy của một biểu thức điều kiện.
	 *
	 * @param string $expression Biểu thức.
	 * @return string
	 */
	public static function quote_numbers( $expression ) {
		// Tách theo phần nằm trong dấu nháy để không đụng vào giá trị chuỗi.
		$parts = preg_split( '/("[^"]*"|\'[^\']*\')/', (string) $expression, -1, PREG_SPLIT_DELIM_CAPTURE );

		if ( ! is_array( $parts ) ) {
			return (string) $expression;
		}

		foreach ( $parts as $index => $part ) {
			if ( '' === $part || '"' === $part[0] || "'" === $part[0] ) {
				continue;
			}

			$parts[ $index ] = preg_replace( '/(?<![\w.$])(\d+(?:\.\d+)?)(?![\w.])/', '"$1"', $part );
		}

		return implode( '', $parts );
	}

	/**
	 * UX Builder đọc min/max/step của slider ở cấp cao nhất, không nằm trong 'config'.
	 *
	 * @param array $field Field.
	 * @return array
	 */
	protected static function normalize_slider( $field ) {
		if ( self::is_native_selector_field( $field ) ) {
			return $field;
		}

		if ( 'slider' !== $field['type'] || empty( $field['config'] ) || ! is_array( $field['config'] ) ) {
			unset( $field['config'] );

			return $field;
		}

		foreach ( array( 'min', 'max', 'step', 'unit' ) as $key ) {
			if ( isset( $field['config'][ $key ] ) && ! isset( $field[ $key ] ) ) {
				$field[ $key ] = $field['config'][ $key ];
			}
		}

		unset( $field['config'] );

		return $field;
	}

	/**
	 * Detect a native UX Builder postSelect field.
	 *
	 * @param array $field Field.
	 * @return bool
	 */
	protected static function is_post_select_field( $field ) {
		return 'select' === ( isset( $field['type'] ) ? $field['type'] : '' )
			&& isset( $field['config'] )
			&& is_array( $field['config'] )
			&& array_key_exists( 'postSelect', $field['config'] );
	}

	/**
	 * Detect native UX Builder postSelect/termSelect fields.
	 *
	 * Both selectors receive choices from Builder AJAX and therefore must keep
	 * their config object even though they have no static options array.
	 *
	 * @param array $field Field.
	 * @return bool
	 */
	protected static function is_native_selector_field( $field ) {
		if ( 'select' !== ( isset( $field['type'] ) ? $field['type'] : '' ) || empty( $field['config'] ) || ! is_array( $field['config'] ) ) {
			return false;
		}

		return array_key_exists( 'postSelect', $field['config'] ) || array_key_exists( 'termSelect', $field['config'] );
	}

	/**
	 * Bỏ khoá 'group' khi không dựng nhóm (khoá thừa vô hại nhưng không cần gửi đi).
	 *
	 * @param array $fields Field đã chuẩn hoá.
	 * @return array
	 */
	protected static function strip_group_keys( $fields ) {
		foreach ( $fields as $name => $field ) {
			unset( $fields[ $name ]['group'] );
		}

		return $fields;
	}

	/**
	 * Chuyển khoá 'group' của plugin thành option 'type' => 'group' đúng chuẩn UX Builder.
	 *
	 * UX Builder gom field bằng một option loại 'group' chứa mảng 'options' con,
	 * chứ không phải bằng khoá 'group' trên từng field.
	 *
	 * @param array $fields Field đã chuẩn hoá.
	 * @return array
	 */
	protected static function build_groups( $fields ) {
		$plain  = array();
		$groups = array();

		foreach ( $fields as $name => $field ) {
			$label = isset( $field['group'] ) ? trim( (string) $field['group'] ) : '';
			unset( $field['group'] );

			if ( '' === $label ) {
				$plain[ $name ] = $field;
				continue;
			}

			$key = 'ps_uxb_group_' . substr( md5( $label ), 0, 8 );

			if ( ! isset( $groups[ $key ] ) ) {
				$groups[ $key ] = array(
					'type'    => 'group',
					'heading' => $label,
					'options' => array(),
				);
			}

			$groups[ $key ]['options'][ $name ] = $field;
		}

		return array_merge( $plain, $groups );
	}
}

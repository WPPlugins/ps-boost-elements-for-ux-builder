<?php
/**
 * Class khởi tạo chính của plugin.
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Plugin
 */
final class PS_UXB_Plugin {

	/**
	 * Tên option lưu các element bị tắt trong trang quản trị.
	 *
	 * @var string
	 */
	const DISABLED_ELEMENTS_OPTION = 'ps_uxb_disabled_elements';

	/**
	 * Instance duy nhất.
	 *
	 * @var PS_UXB_Plugin|null
	 */
	protected static $instance = null;

	/**
	 * Danh sách object element đã khởi tạo, key là shortcode tag.
	 *
	 * @var array<string,PS_UXB_Element>
	 */
	protected $elements = array();

	/**
	 * Element bị bỏ qua vì gây lỗi, key là tên class.
	 *
	 * @var array<string,string>
	 */
	protected $failures = array();

	/**
	 * Quản lý asset.
	 *
	 * @var PS_UXB_Assets|null
	 */
	protected $assets = null;

	/**
	 * Các element không được đăng ký vì đang tắt hoặc thiếu dependency.
	 *
	 * @var array<string,PS_UXB_Element>
	 */
	protected $disabled_elements = array();

	/**
	 *
	 */

	/**
	 * Bản mô tả element dùng cho trang quản trị.
	 *
	 * @var array<string,array>|null
	 */
	protected $element_catalog = null;

	/**
	 * Lấy instance duy nhất.
	 *
	 * @return PS_UXB_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	protected function __construct() {
		// Phải lắng nghe ngay lúc plugin nạp — trước khi theme đăng ký loại option.
		PS_UXB_Compat::init();
		add_action( 'after_setup_theme', array( $this, 'bootstrap' ), 20 );
		add_action( 'admin_notices', array( $this, 'dependency_notice' ) );
		add_filter( 'plugin_action_links_' . PS_UXB_BASENAME, array( $this, 'action_links' ) );

		$admin = new PS_UXB_Admin( $this );
		$admin->init();
	}

	/**
	 * Không cho phép clone.
	 *
	 * @return void
	 */
	private function __clone() {}

	/**
	 * Không cho phép unserialize.
	 *
	 * @throws Exception Luôn ném lỗi.
	 * @return void
	 */
	public function __wakeup() {
		throw new Exception( 'Cannot unserialize PS_UXB_Plugin.' );
	}

	/**
	 * Nạp file ngôn ngữ.
	 *
	 * @return void
	 */

	/**
	 * Kiểm tra Flatsome / UX Builder đã sẵn sàng chưa.
	 *
	 * QUAN TRỌNG: Flatsome KHÔNG định nghĩa hằng số FLATSOME_VERSION (xem
	 * flatsome/functions.php và inc/init.php — chỉ có UXTHEMES_API_URL và
	 * UX_BUILDER_VERSION). Và add_ux_builder_shortcode() chỉ tồn tại khi trình
	 * dựng đang mở, vì inc/builder/core/ux-builder.php return sớm nếu
	 * ux_builder_is_active() sai. Nếu chỉ dựa vào hai dấu hiệu đó thì ngoài
	 * frontend plugin sẽ không nạp, shortcode không được đăng ký và trang hiển
	 * thị nguyên chuỗi [ps_uxb_...].
	 *
	 * @return bool
	 */
	public function has_ux_builder() {
		// Trình dựng đang chạy.
		if ( function_exists( 'add_ux_builder_shortcode' ) ) {
			return true;
		}

		// ux-builder.php định nghĩa hằng số này TRƯỚC khi kiểm tra trình dựng
		// có đang mở hay không, nên nó luôn có mặt khi theme Flatsome hoạt động.
		if ( defined( 'UX_BUILDER_VERSION' ) ) {
			return true;
		}

		// flatsome() do inc/classes/class-flatsome.php khai báo, luôn được nạp.
		if ( function_exists( 'flatsome' ) ) {
			return true;
		}

		// Dự phòng cho các bản Flatsome cũ.
		if ( defined( 'FLATSOME_VERSION' ) || defined( 'FLATSOME_THEME_DIR' ) ) {
			return true;
		}

		return function_exists( 'get_template' ) && 'flatsome' === strtolower( (string) get_template() );
	}

	/**
	 * Kiểm tra WooCommerce.
	 *
	 * @return bool
	 */
	public function has_woocommerce() {
		return class_exists( 'WooCommerce' );
	}

	/**
	 * Khởi tạo các thành phần của plugin.
	 *
	 * @return void
	 */
	public function bootstrap() {
		if ( ! $this->has_ux_builder() ) {
			return;
		}

		$this->assets = new PS_UXB_Assets();

		// Animation Engine phải khởi tạo trước khi element đăng ký field.
		PS_UXB_Animation::init();

		foreach ( $this->get_element_classes() as $class_name ) {
			if ( ! class_exists( $class_name ) ) {
				continue;
			}

			try {
				/**
				 * Instance element.
				 *
				 * @var PS_UXB_Element $element
				 */
				$element = new $class_name();

				if ( ! $element->is_available() ) {
					$this->disabled_elements[ $element->get_tag() ] = $element;
					continue;
				}


				if ( ! $this->is_element_enabled( $element->get_tag() ) ) {
					$this->disabled_elements[ $element->get_tag() ] = $element;
					continue;
				}

				$this->elements[ $element->get_tag() ] = $element;
			} catch ( Throwable $e ) {
				// Một element hỏng không được phép làm sập cả site.
				$this->record_failure( $class_name, $e );
			}
		}


		// Chỉ gắn các hook phụ trợ khi element tương ứng đang được bật.
		if ( isset( $this->elements['ps_uxb_post_trending'] ) ) {
			PS_UXB_Views::init();
		}

		if ( isset( $this->elements['ps_uxb_post_tabs'] ) || isset( $this->elements['ps_uxb_product_ajax_tabs'] ) ) {
			PS_UXB_Ajax::init();
		}

		// The native Flatsome gallery control is hard-wired to the gallery
		// shortcode's `ids` attribute. Marquee keeps its public `images` name,
		// so bridge the name only while parsing builder content and saving it.
		if ( isset( $this->elements['ps_uxb_marquee'] ) && class_exists( 'PS_UXB_Element_Marquee' ) ) {
			add_filter( 'ux_builder_preprocess_array_options', array( 'PS_UXB_Element_Marquee', 'preprocess_builder_options' ), 20, 2 );
			add_filter( 'ux_builder_save_post', array( 'PS_UXB_Element_Marquee', 'normalize_saved_post' ), 20 );
		}

		$this->assets->set_elements( $this->elements );
		$this->assets->init();

		add_action( 'init', array( $this, 'register_shortcodes' ) );
		// Ưu tiên 20: Flatsome đăng ký các loại option ở ưu tiên 10 của cùng hook
		// (xem inc/builder/core/server/setup.php), nên phải chạy sau để dò được đủ.
		add_action( 'ux_builder_setup', array( $this, 'register_ux_builder_elements' ), 20 );

		do_action( 'ps_uxb_loaded', $this );
	}

	/**
	 * Ghi nhận một element lỗi: bỏ qua nó, ghi log và báo cho quản trị viên.
	 *
	 * @param string    $class_name Tên class.
	 * @param Throwable $e Lỗi.
	 * @return void
	 */
	protected function record_failure( $class_name, $e ) {
		$this->failures[ $class_name ] = sprintf(
			'%1$s @ %2$s:%3$d',
			$e->getMessage(),
			basename( $e->getFile() ),
			$e->getLine()
		);

	}

	/**
	 * Danh sách element bị bỏ qua vì lỗi.
	 *
	 * @return array<string,string>
	 */
	public function get_failures() {
		return $this->failures;
	}

	/**
	 * Danh sách class element được nạp, theo thứ tự hiển thị.
	 *
	 * @return string[]
	 */
	protected function get_element_classes() {
		$groups = $this->get_element_groups();

		// Cho phép tắt nhanh một nhóm để khoanh vùng sự cố:
		// define( 'PS_UXB_DISABLE_GROUPS', 'b,c' ); trong wp-config.php.
		if ( defined( 'PS_UXB_DISABLE_GROUPS' ) && PS_UXB_DISABLE_GROUPS ) {
			foreach ( explode( ',', strtolower( (string) PS_UXB_DISABLE_GROUPS ) ) as $group ) {
				unset( $groups[ trim( $group ) ] );
			}
		}

		$classes = array();

		foreach ( $groups as $group_classes ) {
			$classes = array_merge( $classes, $group_classes );
		}

		/**
		 * Cho phép thêm / bớt element.
		 *
		 * @param string[] $classes Danh sách tên class.
		 */
		return apply_filters( 'ps_uxb_element_classes', $classes );
	}

	/**
	 * Danh sách class element theo từng nhóm.
	 *
	 * @return array<string,string[]>
	 */
	protected function get_element_groups() {
		return array(
			'a' => array(
				'PS_UXB_Element_Sale_Countdown',
			),
			'b' => array(
				'PS_UXB_Element_Post_Ticker',
				'PS_UXB_Element_News_Widget',
			),
			'c' => array(
				'PS_UXB_Element_Progress_Bar',
				'PS_UXB_Element_Circle_Counter',
			),
			'd' => array(
				'PS_UXB_Element_Advanced_Heading',
				'PS_UXB_Element_Dual_Color_Heading',
				'PS_UXB_Element_Marquee',
				'PS_UXB_Element_Info_Box',
				'PS_UXB_Element_Highlight_Box',
				'PS_UXB_Element_Dual_Button',
				'PS_UXB_Element_Ribbon',
				'PS_UXB_Element_Expandable_Section',
				'PS_UXB_Element_Creative_Link',
				'PS_UXB_Element_Row_Separator',
				'PS_UXB_Element_Image_Separator',
			),
		);
	}

	/**
	 * Đăng ký shortcode ra frontend.
	 *
	 * @return void
	 */
	public function register_shortcodes() {
		foreach ( $this->elements as $tag => $element ) {
			try {
				$element->register_shortcodes();
			} catch ( Throwable $e ) {
				$this->record_failure( $tag, $e );
				unset( $this->elements[ $tag ] );
			}
		}

		// Không để shortcode của element đã tắt bị in nguyên văn ra frontend.
		// asset và chỉ render thông báo nâng cấp trong preview cho người sửa bài.
		foreach ( $this->disabled_elements as $tag => $element ) {
			if ( ! shortcode_exists( $tag ) ) {
				add_shortcode( $tag, array( $this, 'render_disabled_shortcode' ) );
			}
		}
	}

	/**
	 * Render rỗng cho shortcode của element bị tắt hoặc thiếu dependency.
	 *
	 * @return string
	 */
	public function render_disabled_shortcode( $atts = array(), $content = '', $tag = '' ) {
		return '';
	}

	/**
	 * Đăng ký element vào panel UX Builder.
	 *
	 * @return void
	 */
	public function register_ux_builder_elements() {
		if ( ! function_exists( 'add_ux_builder_shortcode' ) ) {
			return;
		}

		foreach ( $this->elements as $tag => $element ) {
			try {
				$element->register_ux_builder();
			} catch ( Throwable $e ) {
				$this->record_failure( $tag, $e );
			}
		}

	}



	/**
	 * Lấy toàn bộ element đã nạp.
	 *
	 * @return array<string,PS_UXB_Element>
	 */
	public function get_elements() {
		return $this->elements;
	}

	/**
	 * Lấy danh sách element đang bị tắt hoặc không khả dụng.
	 *
	 * @return array<string,PS_UXB_Element>
	 */
	public function get_disabled_elements() {
		return $this->disabled_elements;
	}

	/**
	 * Kiểm tra một element có được phép nạp hay không.
	 *
	 * Element mới sẽ mặc định bật vì chỉ những tag được lưu trong option mới bị
	 * tắt. Cách này giúp cập nhật plugin không vô tình làm mất element mới.
	 *
	 * @param string $tag Shortcode tag.
	 * @return bool
	 */
	public function is_element_enabled( $tag ) {
		$disabled = get_option( self::DISABLED_ELEMENTS_OPTION, array() );

		if ( ! is_array( $disabled ) ) {
			return true;
		}

		$disabled = array_map( 'sanitize_key', $disabled );

		return ! in_array( sanitize_key( $tag ), $disabled, true );
	}

	/**
	 * Danh sách tag element đang bị tắt.
	 *
	 * @return string[]
	 */
	public function get_disabled_element_tags() {
		$disabled = get_option( self::DISABLED_ELEMENTS_OPTION, array() );

		if ( ! is_array( $disabled ) ) {
			return array();
		}

		return array_values( array_unique( array_filter( array_map( 'sanitize_key', $disabled ) ) ) );
	}

	/**
	 * Catalog element dùng cho màn hình quản trị.
	 *
	 * Catalog được dựng từ cùng danh sách class với bootstrap để không có màn
	 * hình quản trị nào bị lệch so với thư viện UX Builder.
	 *
	 * @return array<string,array>
	 */
	public function get_element_catalog() {
		if ( null !== $this->element_catalog ) {
			return $this->element_catalog;
		}

		$this->element_catalog = array();

		foreach ( $this->get_element_classes() as $class_name ) {
			if ( ! class_exists( $class_name ) ) {
				continue;
			}

			try {
				$element = new $class_name();

				if ( ! $element instanceof PS_UXB_Element || '' === $element->get_tag() ) {
					continue;
				}

				$tag = sanitize_key( $element->get_tag() );
				$this->element_catalog[ $tag ] = array(
					'tag'       => $tag,
					'class'     => $class_name,
					'name'      => $element->get_builder_name(),
					'category'  => $element->get_builder_category(),
					'thumbnail' => $element->get_thumbnail(),
					'available' => (bool) $element->is_available(),
					'styles'    => array_keys( $element->get_styles() ),
					'scripts'   => array_keys( $element->get_scripts() ),
				);
			} catch ( Throwable $e ) {
				$this->record_failure( $class_name, $e );
			}
		}

		return $this->element_catalog;
	}

	/**
	 * Lấy quản lý asset.
	 *
	 * @return PS_UXB_Assets|null
	 */
	public function assets() {
		return $this->assets;
	}

	/**
	 * Thông báo khi thiếu Flatsome / UX Builder.
	 *
	 * @return void
	 */
	public function dependency_notice() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		if ( ! $this->has_ux_builder() ) {
			printf(
				'<div class="notice notice-warning"><p><strong>%1$s</strong> %2$s</p></div>',
				esc_html__( 'PS Boost Elements for UX Builder:', 'ps-boost-elements-for-ux-builder' ),
				esc_html__( 'The Flatsome theme (with UX Builder) must be active. Elements will not be registered until UX Builder is available.', 'ps-boost-elements-for-ux-builder' )
			);
		}

		$downgraded = PS_UXB_Compat::get_downgraded();

		if ( $downgraded ) {
			echo '<div class="notice notice-info"><p>' . esc_html__( 'PS Boost Elements for UX Builder: this site\'s UX Builder does not provide some field types, so the plugin replaced them with compatible alternatives:', 'ps-boost-elements-for-ux-builder' ) . ' ';

			$parts = array();

			foreach ( $downgraded as $from => $to ) {
				$parts[] = sprintf( '<code>%1$s</code> → <code>%2$s</code>', esc_html( $from ), esc_html( $to ) );
			}

			echo wp_kses_post( implode( ', ', $parts ) ) . '</p></div>';
		}

		if ( ! $this->failures ) {
			return;
		}

		echo '<div class="notice notice-error"><p><strong>' . esc_html__( 'PS Boost Elements for UX Builder — skipped an element due to an error:', 'ps-boost-elements-for-ux-builder' ) . '</strong></p><ul style="margin-left:1.4em;list-style:disc">';

		foreach ( $this->failures as $class_name => $message ) {
			printf( '<li><code>%1$s</code> — %2$s</li>', esc_html( $class_name ), esc_html( $message ) );
		}

		echo '</ul></div>';
	}

	/**
	 * Thêm link ở màn hình Plugins.
	 *
	 * @param string[] $links Danh sách link hiện có.
	 * @return string[]
	 */
	public function action_links( $links ) {
		array_unshift(
			$links,
			sprintf(
				'<a href="%1$s">%2$s</a>',
				esc_url( admin_url( 'options-general.php?page=ps-uxb-elements' ) ),
				esc_html__( 'Element management', 'ps-boost-elements-for-ux-builder' )
			)
		);
		return $links;
	}
}

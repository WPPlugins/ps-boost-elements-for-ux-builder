<?php
/**
 * Quản lý CSS/JS: đăng ký tất cả, nhưng chỉ enqueue khi element thực sự xuất hiện.
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Assets
 */
class PS_UXB_Assets {

	/**
	 * Tiền tố handle.
	 */
	const PREFIX = 'ps-uxb-';

	/**
	 * URL thư viện Chart.js (CDN).
	 */

	/**
	 * SRI hash for the exact pinned Chart.js bundle above.
	 */
	const CHARTJS_INTEGRITY = 'sha384-9nhczxUqK87bcKHh20fSQcTGD4qq5GhayNYSYWqwBkINBhOfQLg/P5HG5lF1urn4';

	/**
	 * Danh sách element đang hoạt động.
	 *
	 * @var array<string,PS_UXB_Element>
	 */
	protected $elements = array();

	/**
	 * Slug style đã đăng ký.
	 *
	 * @var array<string,bool>
	 */
	protected static $registered_styles = array();

	/**
	 * Slug script đã đăng ký.
	 *
	 * @var array<string,bool>
	 */
	protected static $registered_scripts = array();

	/**
	 * Handle chờ enqueue (khi được gọi quá sớm).
	 *
	 * @var array{style:string[],script:string[]}
	 */
	protected static $queued = array(
		'style'  => array(),
		'script' => array(),
	);

	/**
	 * Đã chạy wp_enqueue_scripts hay chưa.
	 *
	 * @var bool
	 */
	protected static $ready = false;

	/**
	 * Gán danh sách element.
	 *
	 * @param array<string,PS_UXB_Element> $elements Element.
	 * @return void
	 */
	public function set_elements( $elements ) {
		$this->elements = $elements;
	}

	/**
	 * Gắn hook.
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'wp_enqueue_scripts', array( $this, 'register' ), 5 );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_detected' ), 20 );
		add_action( 'ux_builder_enqueue_scripts', array( $this, 'enqueue_builder_style' ), 20 );
	}

	/**
	 * Nạp CSS tinh chỉnh riêng cho panel editor của UX Builder.
	 *
	 * @param string $context Context của UX Builder (editor hoặc content).
	 * @return void
	 */
	public function enqueue_builder_style( $context ) {
		if ( 'editor' !== $context ) {
			return;
		}

		wp_enqueue_style(
			self::PREFIX . 'builder-editor',
			PS_UXB_URL . 'assets/css/builder-editor.css',
			array( 'ux-builder-core' ),
			PS_UXB_VERSION
		);
	}

	/**
	 * Đăng ký toàn bộ asset (chưa enqueue).
	 *
	 * @return void
	 */
	public function register() {
		self::$ready = true;
		add_filter( 'script_loader_tag', array( __CLASS__, 'add_chart_integrity' ), 10, 2 );
		wp_register_script(
			self::PREFIX . 'js-flag',
			PS_UXB_URL . 'assets/js/js-flag.js',
			array(),
			PS_UXB_VERSION,
			false
		);
		wp_enqueue_script( self::PREFIX . 'js-flag' );
		wp_add_inline_script(
			self::PREFIX . 'js-flag',
			'document.documentElement.classList.add( "ps-uxb-js" );',
			'before'
		);

		$this->register_style( 'base', array() );
		$this->register_style( 'icon-library', array() );
		$this->register_style( 'animation', array() );
		$this->register_script( 'animation', array() );

		foreach ( $this->elements as $element ) {
			foreach ( $element->get_styles() as $slug => $deps ) {
				$this->register_style( $slug, $deps );
			}

			foreach ( $element->get_scripts() as $slug => $deps ) {
				$this->register_script( $slug, $deps );
			}
		}

		// Xử lý các handle đã được yêu cầu trước khi đăng ký xong.
		foreach ( self::$queued['style'] as $slug ) {
			self::enqueue_style( $slug );
		}

		foreach ( self::$queued['script'] as $slug ) {
			self::enqueue_script( $slug );
		}

		self::$queued = array(
			'style'  => array(),
			'script' => array(),
		);
	}

	/**
	 * Add SRI and anonymous CORS attributes to the pinned external bundle.
	 *
	 * @param string $tag    Script tag.
	 * @param string $handle Script handle.
	 * @return string
	 */
	public static function add_chart_integrity( $tag, $handle ) {
		if ( self::PREFIX . 'chartjs' !== $handle || false !== strpos( $tag, ' integrity=' ) ) {
			return $tag;
		}

		return str_replace(
			'<script ',
			'<script integrity="' . esc_attr( self::CHARTJS_INTEGRITY ) . '" crossorigin="anonymous" ',
			$tag
		);
	}

	/**
	 * Đăng ký một stylesheet.
	 *
	 * @param string $slug Slug file (không kèm .css).
	 * @param array  $deps Dependency (slug nội bộ hoặc handle đầy đủ).
	 * @return void
	 */
	protected function register_style( $slug, $deps = array() ) {
		if ( isset( self::$registered_styles[ $slug ] ) ) {
			return;
		}

		$path = PS_UXB_PATH . 'assets/css/' . $slug . '.css';

		if ( ! file_exists( $path ) ) {
			return;
		}

		wp_register_style(
			self::PREFIX . $slug,
			PS_UXB_URL . 'assets/css/' . $slug . '.css',
			$this->normalize_deps( $deps ),
			PS_UXB_VERSION
		);

		self::$registered_styles[ $slug ] = true;
	}

	/**
	 * Đăng ký một script.
	 *
	 * @param string $slug Slug file (không kèm .js).
	 * @param array  $deps Dependency.
	 * @return void
	 */
	protected function register_script( $slug, $deps = array() ) {
		if ( isset( self::$registered_scripts[ $slug ] ) ) {
			return;
		}

		$path = PS_UXB_PATH . 'assets/js/' . $slug . '.js';

		if ( ! file_exists( $path ) ) {
			return;
		}

		wp_register_script(
			self::PREFIX . $slug,
			PS_UXB_URL . 'assets/js/' . $slug . '.js',
			$this->normalize_deps( $deps ),
			PS_UXB_VERSION,
			true
		);

		self::$registered_scripts[ $slug ] = true;
	}

	/**
	 * Chuẩn hoá dependency: slug nội bộ được thêm tiền tố.
	 *
	 * @param array $deps Danh sách dependency.
	 * @return array
	 */
	protected function normalize_deps( $deps ) {
		$normalized = array();

		foreach ( (array) $deps as $dep ) {
			$normalized[] = ( 0 === strpos( $dep, self::PREFIX ) || in_array( $dep, array( 'jquery' ), true ) )
				? $dep
				: self::PREFIX . $dep;
		}

		return $normalized;
	}

	/**
	 * Enqueue stylesheet theo slug.
	 *
	 * @param string $slug Slug.
	 * @return void
	 */
	public static function enqueue_style( $slug ) {
		if ( ! self::$ready ) {
			self::$queued['style'][ $slug ] = $slug;
			return;
		}

		if ( isset( self::$registered_styles[ $slug ] ) ) {
			wp_enqueue_style( self::PREFIX . $slug );
		}
	}

	/**
	 * Enqueue script theo slug.
	 *
	 * @param string $slug Slug.
	 * @return void
	 */
	public static function enqueue_script( $slug ) {
		if ( ! self::$ready ) {
			self::$queued['script'][ $slug ] = $slug;
			return;
		}

		if ( isset( self::$registered_scripts[ $slug ] ) ) {
			wp_enqueue_script( self::PREFIX . $slug );
		}
	}

	/**
	 * Quét nội dung trang, enqueue trước ở <head> để tránh nháy giao diện.
	 *
	 * @return void
	 */
	public function enqueue_detected() {
		if ( is_admin() ) {
			return;
		}

		// Trong trình dựng, element được thêm bằng AJAX sau khi trang đã tải nên
		// không thể quét trước. Nạp hết để element mới kéo vào hiển thị đúng ngay.
		if ( PS_UXB_Helpers::is_ux_builder() ) {
			$this->enqueue_all();
			return;
		}

		$content = $this->get_scan_content();

		if ( '' === $content ) {
			return;
		}

		if ( false !== strpos( $content, 'icon-' ) ) {
			self::enqueue_style( 'icon-library' );
		}

		foreach ( $this->elements as $tag => $element ) {
			$tags = array_merge( array( $tag ), array_keys( $element->get_children() ) );
			$hit  = false;

			foreach ( $tags as $single_tag ) {
				if ( false !== strpos( $content, '[' . $single_tag ) ) {
					$hit = true;
					break;
				}
			}

			if ( $hit ) {
				$element->enqueue_assets();
			}
		}

		// Element gốc của UX Builder có bật tab Animation.
		if (
			false !== strpos( $content, 'ps_anim' ) ||
			false !== strpos( $content, 'ps_parallax' )
		) {
			self::enqueue_style( 'animation' );
			self::enqueue_script( 'animation' );
		}
	}

	/**
	 * Nạp toàn bộ CSS/JS của plugin (dùng trong trình dựng).
	 *
	 * @return void
	 */
	public function enqueue_all() {
		self::enqueue_style( 'icon-library' );
		self::enqueue_style( 'animation' );
		self::enqueue_script( 'animation' );

		foreach ( $this->elements as $element ) {
			$element->enqueue_assets();
		}
	}

	/**
	 * Gom nội dung cần quét shortcode.
	 *
	 * @return string
	 */
	protected function get_scan_content() {
		$content = '';
		$object  = get_queried_object();

		if ( $object instanceof WP_Post ) {
			$content .= $object->post_content;
		} elseif ( is_home() ) {
			$page_id = (int) get_option( 'page_for_posts' );

			if ( $page_id ) {
				$post     = get_post( $page_id );
				$content .= $post ? $post->post_content : '';
			}
		}

		/**
		 * Cho phép bổ sung nội dung được quét (global block, header/footer builder...).
		 *
		 * @param string $content Nội dung.
		 */
		return (string) apply_filters( 'ps_uxb_scan_content', $content );
	}
}

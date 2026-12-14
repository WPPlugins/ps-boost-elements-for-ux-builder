<?php
/**
 * Xử lý AJAX cho các element bài viết (lọc theo tab chuyên mục, tải thêm bài).
 *
 * Cấu hình element được ký bằng wp_hash() trước khi gửi xuống trình duyệt,
 * nên client không thể sửa tham số truy vấn tuỳ ý.
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Ajax
 */
class PS_UXB_Ajax {

	/**
	 * Tên action AJAX.
	 */
	const ACTION = 'ps_uxb_posts';

	/**
	 * Tên nonce.
	 */
	const NONCE = 'ps_uxb_ajax';

	/**
	 * Maximum public pagination depth for AJAX post requests.
	 *
	 * The signed payload protects the query shape, but page is supplied by the
	 * browser. Keep an attacker from forcing arbitrarily large database offsets.
	 */
	const MAX_PAGE = 50;

	/**
	 * Maximum public AJAX requests per IP during the rate-limit window.
	 */
	const RATE_LIMIT = 30;

	/**
	 * Public AJAX rate-limit window in seconds.
	 */
	const RATE_LIMIT_WINDOW = 60;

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

		add_action( 'wp_ajax_' . self::ACTION, array( __CLASS__, 'handle' ) );
		add_action( 'wp_ajax_nopriv_' . self::ACTION, array( __CLASS__, 'handle' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'attach_config' ), 6 );
	}

	/**
	 * Gắn cấu hình AJAX vào các script cần dùng.
	 *
	 * Dùng wp_add_inline_script ở thời điểm script đã được register:
	 * đoạn mã chỉ thực sự in ra khi script được enqueue.
	 *
	 * @return void
	 */
	public static function attach_config() {
		/**
		 * Danh sách handle script cần biến cấu hình AJAX.
		 *
		 * @param string[] $handles Handle đầy đủ.
		 */
		$handles = apply_filters( 'ps_uxb_ajax_script_handles', array( 'ps-uxb-post-tabs', 'ps-uxb-product-ajax-tabs' ) );

		$config = wp_json_encode(
			array(
				'url'    => admin_url( 'admin-ajax.php' ),
				'action' => self::ACTION,
				'nonce'  => wp_create_nonce( self::NONCE ),
			)
		);

		foreach ( (array) $handles as $handle ) {
			if ( wp_script_is( $handle, 'registered' ) ) {
				wp_add_inline_script( $handle, 'window.PS_UXB_AJAX = ' . $config . ';', 'before' );
			}
		}
	}

	/**
	 * Ký một payload cấu hình để gửi xuống client.
	 *
	 * @param array $payload Dữ liệu.
	 * @return array{data:string,sig:string}
	 */
	public static function sign( $payload ) {
		$data = base64_encode( (string) wp_json_encode( $payload ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode

		return array(
			'data' => $data,
			'sig'  => wp_hash( $data ),
		);
	}

	/**
	 * Dựng chuỗi thuộc tính data-* mang payload đã ký.
	 *
	 * @param array $payload Dữ liệu.
	 * @return string
	 */
	public static function payload_attrs( $payload ) {
		$signed = self::sign( $payload );

		return PS_UXB_Helpers::attrs(
			array(
				'data-ps-payload' => $signed['data'],
				'data-ps-sig'     => $signed['sig'],
			)
		);
	}

	/**
	 * Kiểm tra chữ ký và giải mã payload.
	 *
	 * @param string $data Chuỗi base64.
	 * @param string $sig Chữ ký.
	 * @return array|null
	 */
	public static function verify( $data, $sig ) {
		$data = (string) $data;
		$sig  = (string) $sig;

		if ( '' === $data || '' === $sig || ! hash_equals( wp_hash( $data ), $sig ) ) {
			return null;
		}

		$json = base64_decode( $data, true ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode

		if ( false === $json ) {
			return null;
		}

		$payload = json_decode( $json, true );

		return is_array( $payload ) ? $payload : null;
	}

	/**
	 * Parse the small set of values supplied by the AJAX browser request.
	 *
	 * @return array{term_id:int,page:int}
	 */
	protected static function request_args() {
		return array(
			// Product Ajax Tabs reserves -1/-2/-3 for Featured/On sale/Best selling.
			// Do not use absint() here: it turns those sentinels into category IDs.
			'term_id' => isset( $_POST['term_id'] ) ? (int) wp_unslash( $_POST['term_id'] ) : 0,
			'page'    => isset( $_POST['page'] ) ? min( self::MAX_PAGE, max( 1, absint( wp_unslash( $_POST['page'] ) ) ) ) : 1,
		);
	}

	/**
	 * Xử lý request AJAX.
	 *
	 * @return void
	 */
	public static function handle() {
		check_ajax_referer( self::NONCE, 'nonce' );

		if ( ! self::rate_limit_allows() ) {
			wp_send_json_error( array( 'message' => __( 'Too many requests. Please try again later.', 'ps-boost-elements-for-ux-builder' ) ), 429 );
		}

		$data = isset( $_POST['payload'] ) ? wp_unslash( $_POST['payload'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$sig  = isset( $_POST['sig'] ) ? sanitize_text_field( wp_unslash( $_POST['sig'] ) ) : '';

		$payload = self::verify( $data, $sig );

		if ( ! $payload || empty( $payload['tag'] ) || ! isset( $payload['atts'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid request.', 'ps-boost-elements-for-ux-builder' ) ), 400 );
		}

		$elements = ps_uxb()->get_elements();
		$tag      = sanitize_key( $payload['tag'] );

		if ( ! isset( $elements[ $tag ] ) || ! method_exists( $elements[ $tag ], 'ajax_render' ) ) {
			wp_send_json_error( array( 'message' => __( 'This element does not support AJAX.', 'ps-boost-elements-for-ux-builder' ) ), 400 );
		}

		$request = self::request_args();

		$html = $elements[ $tag ]->ajax_render( (array) $payload['atts'], $request );

		wp_send_json_success( array( 'html' => $html ) );
	}

	/**
	 * Apply a small per-IP throttle before rendering public, database-backed tabs.
	 *
	 * The nonce and signed payload protect request integrity, but both are
	 * necessarily visible on public pages. They are not an abuse-control layer.
	 *
	 * @return bool
	 */
	protected static function rate_limit_allows() {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';

		if ( '' === $ip ) {
			return true;
		}

		$key   = 'ps_uxb_ajax_rl_' . md5( $ip );
		$count = get_transient( $key );

		if ( false === $count ) {
			set_transient( $key, 1, self::RATE_LIMIT_WINDOW );
			return true;
		}

		if ( absint( $count ) >= self::RATE_LIMIT ) {
			return false;
		}

		set_transient( $key, absint( $count ) + 1, self::RATE_LIMIT_WINDOW );

		return true;
	}
}

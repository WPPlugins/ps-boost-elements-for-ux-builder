<?php
/**
 * Bộ đếm lượt xem bài viết cho element Trending / Most Viewed.
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Views
 */
class PS_UXB_Views {

	/**
	 * Khoá post meta lưu lượt xem.
	 */
	const META_KEY = 'ps_uxb_views';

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

		add_action( 'wp', array( __CLASS__, 'maybe_count' ) );
	}

	/**
	 * Bật/tắt việc đếm.
	 *
	 * @return bool
	 */
	public static function is_enabled() {
		/**
		 * Cho phép tắt hoàn toàn bộ đếm lượt xem.
		 *
		 * @param bool $enabled Mặc định bật.
		 */
		return (bool) apply_filters( 'ps_uxb_count_views', true );
	}

	/**
	 * Tăng lượt xem khi đang ở trang chi tiết.
	 *
	 * @return void
	 */
	public static function maybe_count() {
		if ( is_admin() || wp_doing_ajax() || ! self::is_enabled() ) {
			return;
		}

		if ( ! is_singular() || is_preview() || is_feed() ) {
			return;
		}

		$post_id = get_queried_object_id();

		if ( ! $post_id ) {
			return;
		}

		/**
		 * Cho phép bỏ qua một lượt xem cụ thể (ví dụ bỏ qua quản trị viên, bot...).
		 *
		 * @param bool $should  Có đếm hay không.
		 * @param int  $post_id Bài viết.
		 */
		if ( ! apply_filters( 'ps_uxb_should_count_view', true, $post_id ) ) {
			return;
		}

		/*
		 * A singular page is public, so a bot can otherwise force a database write
		 * on every request. Throttle one visitor/post pair for 30 minutes while
		 * keeping the existing filter available for sites with custom analytics.
		 */
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		if ( '' !== $ip ) {
			$throttle_key = 'ps_uxb_view_' . md5( $post_id . '|' . $ip );
			if ( get_transient( $throttle_key ) ) {
				return;
			}

			set_transient( $throttle_key, 1, 30 * MINUTE_IN_SECONDS );
		}

		self::increment( $post_id );
	}

	/**
	 * Tăng bộ đếm cho một bài viết.
	 *
	 * @param int $post_id Bài viết.
	 * @return int Giá trị mới.
	 */
	public static function increment( $post_id ) {
		$post_id = (int) $post_id;
		$views   = self::get( $post_id ) + 1;

		update_post_meta( $post_id, self::META_KEY, $views );

		return $views;
	}

	/**
	 * Lấy số lượt xem.
	 *
	 * @param int $post_id Bài viết.
	 * @return int
	 */
	public static function get( $post_id ) {
		return (int) get_post_meta( (int) $post_id, self::META_KEY, true );
	}
}

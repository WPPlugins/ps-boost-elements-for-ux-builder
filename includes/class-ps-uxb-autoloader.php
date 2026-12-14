<?php
/**
 * Autoloader theo chuẩn đặt tên file của WordPress.
 *
 * PS_UXB_Element_Flip_Box  ->  includes/elements/**\/class-ps-uxb-element-flip-box.php
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Autoloader
 */
class PS_UXB_Autoloader {

	/**
	 * Danh sách thư mục được quét, cache lại sau lần dựng đầu tiên.
	 *
	 * @var array<string,string>|null
	 */
	protected static $map = null;

	/**
	 * Đăng ký autoloader.
	 *
	 * @return void
	 */
	public static function register() {
		spl_autoload_register( array( __CLASS__, 'load' ) );
	}

	/**
	 * Nạp class.
	 *
	 * @param string $class_name Tên class được yêu cầu.
	 * @return void
	 */
	public static function load( $class_name ) {
		if ( 0 !== strpos( $class_name, 'PS_UXB_' ) ) {
			return;
		}

		$map = self::get_map();

		if ( isset( $map[ $class_name ] ) && is_readable( $map[ $class_name ] ) ) {
			require_once $map[ $class_name ];
		}
	}

	/**
	 * Dựng bản đồ class => đường dẫn file.
	 *
	 * @return array<string,string>
	 */
	protected static function get_map() {
		if ( null !== self::$map ) {
			return self::$map;
		}

		self::$map = array();

		$directories = array(
			PS_UXB_PATH . 'includes/',
			PS_UXB_PATH . 'includes/elements/',
		);

		// Tự động nhận mọi thư mục nhóm element (group-a, group-b, ...).
		foreach ( (array) glob( PS_UXB_PATH . 'includes/elements/*', GLOB_ONLYDIR ) as $group_dir ) {
			$directories[] = trailingslashit( $group_dir );
		}

		/**
		 * Cho phép thêm thư mục chứa element của bên thứ ba.
		 *
		 * @param array $directories Danh sách thư mục kết thúc bằng dấu /.
		 */
		$directories = apply_filters( 'ps_uxb_autoload_directories', $directories );

		foreach ( $directories as $directory ) {
			if ( ! is_dir( $directory ) ) {
				continue;
			}

			foreach ( (array) glob( $directory . 'class-ps-uxb-*.php' ) as $file ) {
				$slug  = basename( $file, '.php' );
				$slug  = substr( $slug, strlen( 'class-' ) );
				$class = str_replace( '-', '_', $slug );
				$class = strtoupper( substr( $class, 0, 6 ) ) . self::studly( substr( $class, 6 ) );

				self::$map[ $class ] = $file;
			}
		}

		return self::$map;
	}

	/**
	 * Chuyển "_element_flip_box" thành "_Element_Flip_Box".
	 *
	 * @param string $value Chuỗi cần chuyển.
	 * @return string
	 */
	protected static function studly( $value ) {
		$parts = explode( '_', $value );
		$parts = array_map( 'ucfirst', $parts );

		return implode( '_', $parts );
	}
}

PS_UXB_Autoloader::register();

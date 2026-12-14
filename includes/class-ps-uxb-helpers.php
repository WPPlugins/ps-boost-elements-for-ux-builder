<?php
/**
 * Hàm tiện ích dùng chung cho toàn bộ element.
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Helpers
 */
class PS_UXB_Helpers {

	/**
	 * Bộ đếm cho id duy nhất.
	 *
	 * @var int
	 */
	protected static $uid_counter = 0;

	/**
	 * Sinh id duy nhất, an toàn khi dùng làm HTML id.
	 *
	 * @param string $prefix Tiền tố.
	 * @return string
	 */
	public static function uid( $prefix = 'ps-uxb' ) {
		self::$uid_counter++;

		return sanitize_html_class( $prefix . '-' . self::$uid_counter . '-' . wp_rand( 1000, 9999 ) );
	}

	/**
	 * Chuẩn hoá giá trị boolean đến từ shortcode.
	 *
	 * @param mixed $value Giá trị đầu vào.
	 * @return bool
	 */
	public static function to_bool( $value ) {
		if ( is_bool( $value ) ) {
			return $value;
		}

		return in_array( strtolower( (string) $value ), array( '1', 'true', 'yes', 'on' ), true );
	}

	/**
	 * Làm sạch mã màu (hex, rgb, rgba, hsl, tên màu CSS).
	 *
	 * @param string $color Giá trị màu.
	 * @param string $fallback Giá trị trả về khi không hợp lệ.
	 * @return string
	 */
	public static function sanitize_color( $color, $fallback = '' ) {
		$color = trim( (string) $color );

		if ( '' === $color ) {
			return $fallback;
		}

		if ( preg_match( '/^#([0-9a-f]{3}|[0-9a-f]{4}|[0-9a-f]{6}|[0-9a-f]{8})$/i', $color ) ) {
			return $color;
		}

		if ( preg_match( '/^(rgb|rgba|hsl|hsla)\(\s*[0-9%.,\s\/deg-]+\)$/i', $color ) ) {
			return $color;
		}

		if ( preg_match( '/^[a-z]{3,20}$/i', $color ) ) {
			return strtolower( $color );
		}

		return $fallback;
	}

	/**
	 * Làm sạch giá trị kích thước CSS (20px, 2rem, 50%, calc(...) bị loại).
	 *
	 * @param mixed  $value Giá trị.
	 * @param string $fallback Giá trị mặc định.
	 * @param string $default_unit Đơn vị mặc định khi chỉ nhập số.
	 * @return string
	 */
	public static function sanitize_length( $value, $fallback = '', $default_unit = 'px' ) {
		$value = trim( (string) $value );

		if ( '' === $value ) {
			return $fallback;
		}

		if ( is_numeric( $value ) ) {
			return $value . $default_unit;
		}

		if ( preg_match( '/^-?\d*\.?\d+(px|em|rem|%|vh|vw|vmin|vmax|ch|pt)$/i', $value ) ) {
			return strtolower( $value );
		}

		return $fallback;
	}

	/**
	 * Làm sạch số nguyên trong khoảng cho phép.
	 *
	 * @param mixed $value Giá trị.
	 * @param int   $min Nhỏ nhất.
	 * @param int   $max Lớn nhất.
	 * @param int   $fallback Mặc định.
	 * @return int
	 */
	public static function sanitize_int( $value, $min, $max, $fallback ) {
		if ( ! is_numeric( $value ) ) {
			return $fallback;
		}

		return (int) max( $min, min( $max, (int) $value ) );
	}

	/**
	 * Làm sạch số thực.
	 *
	 * @param mixed $value Giá trị.
	 * @param float $min Nhỏ nhất.
	 * @param float $max Lớn nhất.
	 * @param float $fallback Mặc định.
	 * @return float
	 */
	public static function sanitize_float( $value, $min, $max, $fallback ) {
		if ( ! is_numeric( $value ) ) {
			return $fallback;
		}

		return (float) max( $min, min( $max, (float) $value ) );
	}

	/**
	 * Chỉ cho phép giá trị nằm trong danh sách.
	 *
	 * @param mixed    $value Giá trị.
	 * @param string[] $allowed Danh sách hợp lệ.
	 * @param string   $fallback Mặc định.
	 * @return string
	 */
	public static function one_of( $value, $allowed, $fallback ) {
		$value = (string) $value;

		return in_array( $value, $allowed, true ) ? $value : $fallback;
	}

	/**
	 * Ghép mảng class thành chuỗi đã escape.
	 *
	 * @param array $classes Danh sách class, giá trị rỗng/false bị bỏ qua.
	 * @return string
	 */
	public static function class_names( $classes ) {
		$clean = array();

		foreach ( (array) $classes as $class_name ) {
			if ( empty( $class_name ) || ! is_string( $class_name ) ) {
				continue;
			}

			foreach ( preg_split( '/\s+/', trim( $class_name ) ) as $single ) {
				$single = sanitize_html_class( $single );

				if ( '' !== $single ) {
					$clean[ $single ] = $single;
				}
			}
		}

		return implode( ' ', $clean );
	}

	/**
	 * Dựng chuỗi inline style từ mảng thuộc tính => giá trị.
	 *
	 * Giá trị rỗng bị loại bỏ. Kết quả đã được escape bằng esc_attr().
	 *
	 * @param array $rules Mảng property => value.
	 * @return string
	 */
	public static function inline_style( $rules ) {
		$css = '';

		foreach ( (array) $rules as $property => $value ) {
			if ( '' === $value || null === $value || false === $value ) {
				continue;
			}

			$property = preg_replace( '/[^a-z0-9\-]/i', '', (string) $property );
			$value    = str_replace( array( ';', '}', '{', '<', '>' ), '', (string) $value );
			$value    = preg_replace( '/expression\s*\(|javascript\s*:|url\s*\(\s*[\'"]?\s*javascript/i', '', $value );

			if ( '' === $property || '' === trim( $value ) ) {
				continue;
			}

			$css .= $property . ':' . trim( $value ) . ';';
		}

		return $css;
	}

	/**
	 * Dựng thuộc tính style="" hoàn chỉnh (đã escape) hoặc chuỗi rỗng.
	 *
	 * @param array $rules Mảng property => value.
	 * @return string
	 */
	public static function style_attr( $rules ) {
		$css = self::inline_style( $rules );

		return '' === $css ? '' : ' style="' . esc_attr( $css ) . '"';
	}

	/**
	 * Dựng chuỗi thuộc tính HTML đã escape.
	 *
	 * @param array $attributes Mảng tên => giá trị. Giá trị true xuất ra thuộc tính rỗng.
	 * @return string
	 */
	public static function attrs( $attributes ) {
		$html = '';

		foreach ( (array) $attributes as $name => $value ) {
			if ( false === $value || null === $value || '' === $value ) {
				continue;
			}

			$name = preg_replace( '/[^a-z0-9\-_]/i', '', (string) $name );

			if ( '' === $name ) {
				continue;
			}

			if ( true === $value ) {
				$html .= ' ' . $name;
				continue;
			}

			$html .= ' ' . $name . '="' . esc_attr( $value ) . '"';
		}

		return $html;
	}

	/**
	 * Xuất markup icon. Ưu tiên icon set của Flatsome, fallback sang class tuỳ ý.
	 *
	 * @param string $icon Tên icon (ví dụ icon-heart) hoặc class icon đầy đủ.
	 * @param string $extra_class Class bổ sung.
	 * @return string
	 */
	public static function icon( $icon, $extra_class = '' ) {
		$icon = trim( (string) $icon );
		$icon = self::normalize_icon( $icon );

		if ( '' === $icon ) {
			return '';
		}

		if ( function_exists( 'get_flatsome_icon' ) && 0 === strpos( $icon, 'icon-' ) ) {
			$markup = get_flatsome_icon( $icon );

			if ( $markup ) {
				if ( '' !== $extra_class ) {
					$markup = '<span class="' . esc_attr( self::class_names( array( $extra_class ) ) ) . '">' . $markup . '</span>';
				}

				return $markup;
			}
		}

		return '<i class="' . esc_attr( self::class_names( array( $icon, $extra_class ) ) ) . '" aria-hidden="true"></i>';
	}

	/**
	 * Map legacy/common icon names to glyphs that exist in Flatsome's icon font.
	 *
	 * @param string $icon Icon class/name.
	 * @return string
	 */
	public static function normalize_icon( $icon ) {
		$icon = trim( (string) $icon );

		$aliases = array(
			'icon-info'      => 'icon-chat',
			'icon-close'     => 'icon-cross',
			'icon-envelope'  => 'icon-envelop',
			'icon-twitter'   => 'icon-x',
			'icon-pinterest' => 'icon-heart',
		);

		return isset( $aliases[ $icon ] ) ? $aliases[ $icon ] : $icon;
	}

	/**
	 * Lấy URL ảnh từ id attachment hoặc URL trực tiếp.
	 *
	 * @param mixed  $image Id attachment hoặc URL.
	 * @param string $size Kích thước ảnh.
	 * @return string
	 */
	public static function image_url( $image, $size = 'large' ) {
		if ( is_numeric( $image ) && (int) $image > 0 ) {
			$src = wp_get_attachment_image_src( (int) $image, $size );

			return $src ? esc_url_raw( $src[0] ) : '';
		}

		$image = (string) $image;

		return $image ? esc_url_raw( $image ) : '';
	}

	/**
	 * Xuất thẻ img responsive từ id attachment hoặc URL.
	 *
	 * @param mixed  $image Id attachment hoặc URL.
	 * @param string $size Kích thước.
	 * @param string $alt Văn bản thay thế.
	 * @param string $class_name Class.
	 * @return string
	 */
	public static function image( $image, $size = 'large', $alt = '', $class_name = '' ) {
		if ( is_numeric( $image ) && (int) $image > 0 ) {
			return wp_get_attachment_image(
				(int) $image,
				$size,
				false,
				array(
					'class'   => self::class_names( array( $class_name ) ),
					'alt'     => $alt,
					'loading' => 'lazy',
				)
			);
		}

		$url = self::image_url( $image, $size );

		if ( ! $url ) {
			return '';
		}

		return sprintf(
			'<img src="%1$s" alt="%2$s" class="%3$s" loading="lazy" />',
			esc_url( $url ),
			esc_attr( $alt ),
			esc_attr( self::class_names( array( $class_name ) ) )
		);
	}

	/**
	 * Dựng thuộc tính cho thẻ <a> từ các field link chuẩn của plugin.
	 *
	 * @param string $url URL.
	 * @param bool   $new_tab Mở tab mới.
	 * @param bool   $nofollow Thêm rel nofollow.
	 * @return array<string,string>
	 */
	public static function link_attrs( $url, $new_tab = false, $nofollow = false ) {
		$url = trim( (string) $url );

		if ( '' === $url ) {
			return array();
		}

		$attributes = array( 'href' => esc_url( $url ) );
		$rel        = array();

		if ( $new_tab ) {
			$attributes['target'] = '_blank';
			$rel[]                = 'noopener';
			$rel[]                = 'noreferrer';
		}

		if ( $nofollow ) {
			$rel[] = 'nofollow';
		}

		if ( $rel ) {
			$attributes['rel'] = implode( ' ', array_unique( $rel ) );
		}

		return $attributes;
	}

	/**
	 * Escape nội dung rich text từ editor field.
	 *
	 * @param string $content Nội dung.
	 * @return string
	 */
	public static function kses( $content ) {
		return wp_kses_post( (string) $content );
	}

	/**
	 * Chuyển chuỗi phân tách bằng dấu phẩy thành mảng đã trim.
	 *
	 * @param string $value Chuỗi đầu vào.
	 * @return string[]
	 */
	public static function split_list( $value ) {
		$items = array_map( 'trim', explode( ',', (string) $value ) );

		return array_values( array_filter( $items, 'strlen' ) );
	}

	/**
	 * Split a shortcode list entered as real/newline text, HTML breaks,
	 * literal "\\n", pipe separators, or (optionally) commas.
	 *
	 * @param mixed $value Raw list.
	 * @param bool  $allow_comma Whether commas should also separate items.
	 * @return string[]
	 */
	public static function split_lines( $value, $allow_comma = false ) {
		$value = html_entity_decode( (string) $value, ENT_QUOTES, 'UTF-8' );
		$value = preg_replace( '/<br\s*\/?>/i', "\n", $value );
		$value = preg_replace( '/\\\\r\\\\n|\\\\r|\\\\n/', "\n", (string) $value );
		$value = str_replace( '|', "\n", (string) $value );

		if ( $allow_comma && false === strpos( (string) $value, "\n" ) ) {
			$value = str_replace( ',', "\n", (string) $value );
		}

		$items = preg_split( '/\r\n|\r|\n/', (string) $value );
		$items = array_map( 'wp_strip_all_tags', (array) $items );
		$items = array_map( 'trim', $items );

		return array_values( array_filter( $items, 'strlen' ) );
	}

	/**
	 * Format a numeric price while preserving intentionally custom strings.
	 *
	 * @param mixed $value Price value.
	 * @return string
	 */
	public static function format_price( $value ) {
		$value = trim( (string) $value );

		if ( '' === $value || ! preg_match( '/^[0-9.,]+$/', $value ) ) {
			return $value;
		}

		// Keep values already written as a grouped amount, for example 990.000.
		if ( preg_match( '/^\d{1,3}(?:[.,]\d{3})+$/', $value ) ) {
			return $value;
		}

		if ( preg_match( '/^\d+$/', $value ) ) {
			return number_format_i18n( (int) $value, 0 );
		}

		return $value;
	}

	/**
	 * Có đang ở trong trình dựng UX Builder hay không (khung iframe soạn thảo
	 * hoặc request AJAX render từng element).
	 *
	 * Dùng để: nạp toàn bộ CSS/JS (element mới thêm không có sẵn trong nội dung
	 * đã lưu) và tắt animation (nếu không element sẽ ẩn vì chờ cuộn tới).
	 *
	 * @return bool
	 */
	public static function is_ux_builder() {
		if ( defined( 'UX_BUILDER_AJAX_REQUEST' ) && UX_BUILDER_AJAX_REQUEST ) {
			return true;
		}

		if ( defined( 'UX_BUILDER_DOING_AJAX' ) && UX_BUILDER_DOING_AJAX ) {
			return true;
		}

		if ( function_exists( 'ux_builder_is_iframe' ) && ux_builder_is_iframe() ) {
			return true;
		}

		if ( function_exists( 'ux_builder_is_active' ) && ux_builder_is_active() ) {
			return true;
		}

		return false;
	}
}

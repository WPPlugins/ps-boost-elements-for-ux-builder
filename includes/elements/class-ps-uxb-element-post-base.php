<?php
/**
 * Lớp cơ sở cho mọi element bài viết (Nhóm B).
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Element_Post_Base
 */
abstract class PS_UXB_Element_Post_Base extends PS_UXB_Element {

	/**
	 * Nhóm hiển thị trong panel.
	 *
	 * @return string
	 */
	public function get_category() {
		return __( 'PS Addons — Posts', 'ps-boost-elements-for-ux-builder' );
	}

	/**
	 * CSS: luôn kèm bộ style thẻ bài viết dùng chung.
	 *
	 * @return array
	 */
	public function get_styles() {
		return array_merge( array( 'post-common' => array() ), $this->get_extra_styles() );
	}

	/**
	 * CSS riêng của element, nên khai báo dependency 'post-common'.
	 *
	 * @return array
	 */
	protected function get_extra_styles() {
		return array();
	}

	/**
	 * Lấy danh sách ID bài viết theo cấu hình.
	 *
	 * @param array $atts Thuộc tính.
	 * @param array $overrides Ghi đè truy vấn.
	 * @return int[]
	 */
	protected function post_ids( $atts, $overrides = array() ) {
		return PS_UXB_Post_Helper::get_post_ids( $atts, $overrides );
	}

	/**
	 * Thuộc tính style="" chứa biến CSS dùng chung.
	 *
	 * @param array $atts Thuộc tính.
	 * @param array $extra Biến bổ sung.
	 * @return string
	 */
	protected function wrapper_style( $atts, $extra = array() ) {
		return PS_UXB_Helpers::style_attr( array_merge( PS_UXB_Post_Helper::style_vars( $atts ), $extra ) );
	}

	/**
	 * Bộ field chuẩn: nguồn + thẻ bài + kiểu dáng + class CSS.
	 *
	 * @param array $query_overrides Ghi đè mặc định cho field nguồn.
	 * @param array $card_overrides Ghi đè mặc định cho field thẻ bài.
	 * @param array $own_fields Field riêng của element (đặt lên đầu).
	 * @return array
	 */
	protected function standard_fields( $query_overrides = array(), $card_overrides = array(), $own_fields = array() ) {
		return array_merge(
			$own_fields,
			PS_UXB_Post_Helper::query_fields( $query_overrides ),
			PS_UXB_Post_Helper::card_fields( $card_overrides ),
			PS_UXB_Post_Helper::style_fields(),
			$this->css_class_field()
		);
	}
}

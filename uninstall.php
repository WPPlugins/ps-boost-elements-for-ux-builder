<?php
/**
 * Dọn dẹp khi gỡ plugin.
 *
 * Xoá option quản trị khi người dùng gỡ plugin.
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'ps_uxb_disabled_elements' );

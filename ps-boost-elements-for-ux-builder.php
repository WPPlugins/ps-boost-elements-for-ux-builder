<?php
/**
 * Plugin Name:       PS Boost Elements for UX Builder
 * Plugin URI:        https://uxbuilderaddons.com/
 * Description:       Extends UX Builder for Flatsome with reusable animation, data visualization, content, post, and WooCommerce elements.
 * Version:           1.8.72
 * Requires at least: 5.6
 * Requires PHP:      7.2
 * Author:            Uxbuilderaddons
 * Author URI:        https://profiles.wordpress.org/psuxbuilderaddons/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       ps-boost-elements-for-ux-builder
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Chặn sớm nếu PHP quá cũ: thà không chạy còn hơn làm trắng site.
 */
if ( version_compare( PHP_VERSION, '7.2', '<' ) ) {
	add_action(
		'admin_notices',
		function () {
			printf(
				'<div class="notice notice-error"><p><strong>PS Boost Elements for UX Builder:</strong> %s</p></div>',
				esc_html(
					sprintf(
						/* translators: %s: phiên bản PHP hiện tại. */
						__( 'This plugin requires PHP 7.2 or later. The server is running PHP %s, so the plugin has been deactivated.', 'ps-boost-elements-for-ux-builder' ),
						PHP_VERSION
					)
				)
			);
		}
	);

	return;
}

define( 'PS_UXB_VERSION', '1.8.72' );
// The release build script changes this value for each package edition.
define( 'PS_UXB_FILE', __FILE__ );
define( 'PS_UXB_PATH', plugin_dir_path( __FILE__ ) );
define( 'PS_UXB_URL', plugin_dir_url( __FILE__ ) );
define( 'PS_UXB_BASENAME', plugin_basename( __FILE__ ) );

require_once PS_UXB_PATH . 'includes/class-ps-uxb-autoloader.php';
require_once PS_UXB_PATH . 'includes/class-ps-uxb-plugin.php';

/**
 * Truy cập instance chính của plugin.
 *
 * @return PS_UXB_Plugin
 */
function ps_uxb() {
	return PS_UXB_Plugin::instance();
}

ps_uxb();

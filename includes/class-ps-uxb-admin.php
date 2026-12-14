<?php
/**
 * Màn hình quản trị element và điều khiển tải asset.
 *
 * @package PS_UX_Builder_Addons
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PS_UXB_Admin
 */
class PS_UXB_Admin {

	/**
	 * Plugin chính.
	 *
	 * @var PS_UXB_Plugin
	 */
	protected $plugin;

	/**
	 * Constructor.
	 *
	 * @param PS_UXB_Plugin $plugin Plugin chính.
	 */
	public function __construct( $plugin ) {
		$this->plugin = $plugin;
	}

	/**
	 * Gắn các hook quản trị.
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'admin_post_ps_uxb_save_elements', array( $this, 'save_elements' ) );
	}

	/**
	 * Thêm trang dưới Settings.
	 *
	 * @return void
	 */
	public function add_menu() {
		$plugin_name = __( 'PS Boost Elements for UX Builder', 'ps-boost-elements-for-ux-builder' );

		add_options_page(
			$plugin_name,
			$plugin_name,
			'manage_options',
			'ps-uxb-elements',
			array( $this, 'render_page' )
		);
	}

	/**
	 * Chỉ nạp CSS/JS riêng ở trang cài đặt của plugin.
	 *
	 * @param string $hook_suffix Hậu tố hook màn hình.
	 * @return void
	 */
	public function enqueue_assets( $hook_suffix ) {
		if ( 'settings_page_ps-uxb-elements' !== $hook_suffix ) {
			return;
		}

		wp_enqueue_style(
			'ps-uxb-admin',
			PS_UXB_URL . 'assets/css/admin.css',
			array(),
			PS_UXB_VERSION
		);
		wp_enqueue_script(
			'ps-uxb-admin',
			PS_UXB_URL . 'assets/js/admin.js',
			array(),
			PS_UXB_VERSION,
			true
		);
	}

	/**
	 * Lưu trạng thái element.
	 *
	 * @return void
	 */
	public function save_elements() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to perform this action.', 'ps-boost-elements-for-ux-builder' ) );
		}

		check_admin_referer( 'ps_uxb_save_elements' );

		$catalog = $this->plugin->get_element_catalog();
		$valid   = array_keys( $catalog );
		$enabled = isset( $_POST['enabled'] ) ? (array) wp_unslash( $_POST['enabled'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$enabled = array_values( array_unique( array_filter( array_map( 'sanitize_key', $enabled ) ) ) );
		$enabled = array_values( array_intersect( $valid, $enabled ) );
		$disabled = array_values( array_diff( $valid, $enabled ) );



		update_option( PS_UXB_Plugin::DISABLED_ELEMENTS_OPTION, $disabled, false );

		$url = add_query_arg(
			array(
				'page'    => 'ps-uxb-elements',
				'updated' => '1',
			),
			admin_url( 'options-general.php' )
		);

		wp_safe_redirect( $url );
		exit;
	}





	/**
	 * In trang cài đặt.
	 *
	 * @return void
	 */
	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$catalog = $this->plugin->get_element_catalog();
		$disabled = $this->plugin->get_disabled_element_tags();
		$plugin_name = __( 'PS Boost Elements for UX Builder', 'ps-boost-elements-for-ux-builder' );
		$groups = array();

		foreach ( $catalog as $item ) {
			$category = isset( $item['category'] ) ? $item['category'] : __( 'PS Addons', 'ps-boost-elements-for-ux-builder' );
			if ( ! isset( $groups[ $category ] ) ) {
				$groups[ $category ] = array();
			}
			$groups[ $category ][] = $item;
		}

		$available_count = count( array_filter( $catalog, function ( $item ) {
			return ! empty( $item['available'] );
		} ) );
		$enabled_count = count( array_filter( $catalog, function ( $item ) use ( $disabled ) {
			return ! empty( $item['available'] ) && ! in_array( $item['tag'], $disabled, true );
		} ) );
		?>
		<div class="wrap ps-uxb-admin">
			<div class="ps-uxb-admin__hero">
				<div>
					<p class="ps-uxb-admin__eyebrow"><?php echo esc_html( strtoupper( $plugin_name ) ); ?></p>
					<h1><?php esc_html_e( 'Element management', 'ps-boost-elements-for-ux-builder' ); ?></h1>
					<p><?php esc_html_e( 'Choose which elements to use in UX Builder. Disabled elements will not appear in the Builder, and their CSS/JS assets will not load on the frontend.', 'ps-boost-elements-for-ux-builder' ); ?></p>
				</div>
				<div class="ps-uxb-admin__stat">
					<strong><?php echo esc_html( $enabled_count . ' / ' . $available_count ); ?></strong>
					<span><?php esc_html_e( 'elements enabled', 'ps-boost-elements-for-ux-builder' ); ?></span>
				</div>
			</div>
			<?php if ( isset( $_GET['updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Element settings saved.', 'ps-boost-elements-for-ux-builder' ); ?></p></div>
			<?php endif; ?>
<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="ps-uxb-elements" class="ps-uxb-admin__form">
				<input type="hidden" name="action" value="ps_uxb_save_elements" />
				<?php wp_nonce_field( 'ps_uxb_save_elements' ); ?>

				<div class="ps-uxb-admin__toolbar">
					<div>
						<strong><?php esc_html_e( 'Elements', 'ps-boost-elements-for-ux-builder' ); ?></strong>
						<span><?php esc_html_e( 'New elements are enabled by default.', 'ps-boost-elements-for-ux-builder' ); ?></span>
					</div>
					<div class="ps-uxb-admin__bulk-actions">
						<button type="button" class="button ps-uxb-admin__bulk" data-ps-uxb-state="on"><?php esc_html_e( 'Enable all', 'ps-boost-elements-for-ux-builder' ); ?></button>
						<button type="button" class="button ps-uxb-admin__bulk" data-ps-uxb-state="off"><?php esc_html_e( 'Disable all', 'ps-boost-elements-for-ux-builder' ); ?></button>
					</div>
				</div>

				<?php foreach ( $groups as $category => $items ) : ?>
					<section class="ps-uxb-admin__group">
						<div class="ps-uxb-admin__group-head">
							<h2><?php echo esc_html( $category ); ?></h2>
							<span><?php echo esc_html( count( $items ) . ' elements' ); ?></span>
						</div>
						<div class="ps-uxb-admin__grid">
							<?php foreach ( $items as $item ) : ?>
								<?php
								$is_available = ! empty( $item['available'] );

						$is_locked = false;
								$is_enabled   = $is_available && ! in_array( $item['tag'], $disabled, true );
								?>
								<article class="ps-uxb-admin__card<?php echo $is_enabled ? ' is-enabled' : ''; ?><?php echo $is_available ? '' : ' is-unavailable'; ?>">
									<div class="ps-uxb-admin__card-main">
										<div class="ps-uxb-admin__thumb"><img src="<?php echo esc_url( isset( $item['thumbnail'] ) ? $item['thumbnail'] : '' ); ?>" alt="" /></div>
										<div>
											<h3><?php echo esc_html( $item['name'] ); ?></h3>
											<code><?php echo esc_html( '[' . $item['tag'] . ']' ); ?></code>
										</div>
									</div>
									<label class="ps-uxb-admin__switch">
										<span class="screen-reader-text"><?php echo esc_html( $item['name'] ); ?></span>
										<?php if ( ! $is_available ) : ?>
											<input type="hidden" name="enabled[]" value="<?php echo esc_attr( $item['tag'] ); ?>" />
										<?php endif; ?>
										<input type="checkbox" name="enabled[]" value="<?php echo esc_attr( $item['tag'] ); ?>" <?php checked( $is_enabled, true ); ?> <?php disabled( ! $is_available, true ); ?> />
										<span class="ps-uxb-admin__switch-ui" aria-hidden="true"></span>
									</label>
								<?php if ( ! $is_available ) : ?>
									<p class="ps-uxb-admin__unavailable"><?php esc_html_e( 'WooCommerce required', 'ps-boost-elements-for-ux-builder' ); ?></p>
<?php endif; ?>
								</article>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endforeach; ?>

				<div class="ps-uxb-admin__submit">
					<?php submit_button( __( 'Save settings', 'ps-boost-elements-for-ux-builder' ), 'primary', 'submit', false ); ?>
				</div>
			</form>

		</div>
		<?php
	}

	/**
	 * Render the edition/license status card.
	 *
	 * @return void
	 */

}

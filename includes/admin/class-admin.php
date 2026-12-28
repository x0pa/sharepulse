<?php
/**
 * WordPress admin settings page (all features included free).
 */

declare(strict_types=1);

namespace SharePulse\Admin;

use SharePulse\Networks;
use SharePulse\Settings;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Admin {

	public function register(): void {
		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( SHAREPULSE_FILE ), array( $this, 'action_links' ) );
	}

	public function add_menu(): void {
		add_options_page(
			__( 'SharePulse Settings', 'sharepulse' ),
			__( 'SharePulse', 'sharepulse' ),
			'manage_options',
			'sharepulse',
			array( $this, 'render_page' )
		);
	}

	public function register_settings(): void {
		register_setting(
			'sharepulse_group',
			Settings::OPTION_KEY,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( Settings::class, 'sanitize' ),
				'default'           => Settings::defaults(),
			)
		);
	}

	public function enqueue_assets( string $hook ): void {
		if ( 'settings_page_sharepulse' !== $hook ) {
			return;
		}

		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style(
			'sharepulse-admin',
			SHAREPULSE_URL . 'assets/css/admin.css',
			array(),
			SHAREPULSE_VERSION
		);

		wp_enqueue_script(
			'sharepulse-admin',
			SHAREPULSE_URL . 'assets/js/admin.js',
			array( 'jquery', 'wp-color-picker' ),
			SHAREPULSE_VERSION,
			true
		);
	}

	/**
	 * @param array<int,string> $links Existing links.
	 * @return array<int,string>
	 */
	public function action_links( array $links ): array {
		$settings_link = '<a href="' . esc_url( admin_url( 'options-general.php?page=sharepulse' ) ) . '">' . esc_html__( 'Settings', 'sharepulse' ) . '</a>';
		array_unshift( $links, $settings_link );
		return $links;
	}

	public function render_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$s        = Settings::get();
		$opt      = Settings::OPTION_KEY;
		$all_nets = Networks::all();
		$enabled  = $s['networks'];
		$types    = get_post_types( array( 'public' => true ), 'objects' );
		?>
		<div class="wrap sp-admin-wrap">
			<h1><?php esc_html_e( 'SharePulse', 'sharepulse' ); ?> <span class="sp-free-badge"><?php esc_html_e( '100% Free — All Features Unlocked', 'sharepulse' ); ?></span></h1>
			<p class="description"><?php esc_html_e( 'Configure inline, floating sidebar, on-media, popup, and fly-in share buttons. No paywalls, no tracking scripts.', 'sharepulse' ); ?></p>

			<h2 class="nav-tab-wrapper sp-tabs" role="tablist">
				<a href="#tab-networks" class="nav-tab nav-tab-active" data-tab="networks"><?php esc_html_e( 'Networks', 'sharepulse' ); ?></a>
				<a href="#tab-positions" class="nav-tab" data-tab="positions"><?php esc_html_e( 'Positions', 'sharepulse' ); ?></a>
				<a href="#tab-design" class="nav-tab" data-tab="design"><?php esc_html_e( 'Design', 'sharepulse' ); ?></a>
				<a href="#tab-advanced" class="nav-tab" data-tab="advanced"><?php esc_html_e( 'Targeting & Counts', 'sharepulse' ); ?></a>
			</h2>

			<form method="post" action="options.php">
				<?php settings_fields( 'sharepulse_group' ); ?>

				<div class="sp-tab-panel is-active" data-panel="networks">
					<h2><?php esc_html_e( 'Select Social Networks', 'sharepulse' ); ?></h2>
					<div class="sp-network-grid">
						<?php foreach ( $all_nets as $slug => $net ) : ?>
							<label class="sp-network-card">
								<input type="checkbox" name="<?php echo esc_attr( $opt ); ?>[networks][]" value="<?php echo esc_attr( $slug ); ?>" <?php checked( in_array( $slug, $enabled, true ) ); ?> />
								<span class="sp-network-swatch" style="background:<?php echo esc_attr( $net['color'] ); ?>"><?php echo $net['svg']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<span><?php echo esc_html( $net['label'] ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="sp-tab-panel" data-panel="positions">
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><?php esc_html_e( 'Inline Content', 'sharepulse' ); ?></th>
							<td>
								<label><input type="checkbox" name="<?php echo esc_attr( $opt ); ?>[positions][inline][enabled]" value="1" <?php checked( ! empty( $s['positions']['inline']['enabled'] ) ); ?> /> <?php esc_html_e( 'Enable', 'sharepulse' ); ?></label>
								<select name="<?php echo esc_attr( $opt ); ?>[positions][inline][placement]">
									<option value="above" <?php selected( $s['positions']['inline']['placement'], 'above' ); ?>><?php esc_html_e( 'Above content', 'sharepulse' ); ?></option>
									<option value="below" <?php selected( $s['positions']['inline']['placement'], 'below' ); ?>><?php esc_html_e( 'Below content', 'sharepulse' ); ?></option>
									<option value="both" <?php selected( $s['positions']['inline']['placement'], 'both' ); ?>><?php esc_html_e( 'Above & below', 'sharepulse' ); ?></option>
								</select>
								<label><input type="checkbox" name="<?php echo esc_attr( $opt ); ?>[positions][inline][hide_on_mobile]" value="1" <?php checked( ! empty( $s['positions']['inline']['hide_on_mobile'] ) ); ?> /> <?php esc_html_e( 'Hide on mobile', 'sharepulse' ); ?></label>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Floating Sidebar', 'sharepulse' ); ?></th>
							<td>
								<label><input type="checkbox" name="<?php echo esc_attr( $opt ); ?>[positions][sidebar][enabled]" value="1" <?php checked( ! empty( $s['positions']['sidebar']['enabled'] ) ); ?> /> <?php esc_html_e( 'Enable', 'sharepulse' ); ?></label>
								<select name="<?php echo esc_attr( $opt ); ?>[positions][sidebar][side]">
									<option value="left" <?php selected( $s['positions']['sidebar']['side'], 'left' ); ?>><?php esc_html_e( 'Left side', 'sharepulse' ); ?></option>
									<option value="right" <?php selected( $s['positions']['sidebar']['side'], 'right' ); ?>><?php esc_html_e( 'Right side', 'sharepulse' ); ?></option>
								</select>
								<label><input type="checkbox" name="<?php echo esc_attr( $opt ); ?>[positions][sidebar][hide_on_mobile]" value="1" <?php checked( ! empty( $s['positions']['sidebar']['hide_on_mobile'] ) ); ?> /> <?php esc_html_e( 'Hide on mobile', 'sharepulse' ); ?></label>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Fly-In Box', 'sharepulse' ); ?></th>
							<td>
								<label><input type="checkbox" name="<?php echo esc_attr( $opt ); ?>[positions][flyin][enabled]" value="1" <?php checked( ! empty( $s['positions']['flyin']['enabled'] ) ); ?> /> <?php esc_html_e( 'Enable', 'sharepulse' ); ?></label>
								<select name="<?php echo esc_attr( $opt ); ?>[positions][flyin][side]">
									<option value="right" <?php selected( $s['positions']['flyin']['side'], 'right' ); ?>><?php esc_html_e( 'Bottom right', 'sharepulse' ); ?></option>
									<option value="left" <?php selected( $s['positions']['flyin']['side'], 'left' ); ?>><?php esc_html_e( 'Bottom left', 'sharepulse' ); ?></option>
								</select>
								<label><?php esc_html_e( 'Scroll %:', 'sharepulse' ); ?> <input type="number" min="5" max="100" class="small-text" name="<?php echo esc_attr( $opt ); ?>[positions][flyin][scroll_percent]" value="<?php echo esc_attr( (string) $s['positions']['flyin']['scroll_percent'] ); ?>" /></label>
								<label><input type="checkbox" name="<?php echo esc_attr( $opt ); ?>[positions][flyin][hide_on_mobile]" value="1" <?php checked( ! empty( $s['positions']['flyin']['hide_on_mobile'] ) ); ?> /> <?php esc_html_e( 'Hide on mobile', 'sharepulse' ); ?></label>
								<p><input type="text" class="regular-text" name="<?php echo esc_attr( $opt ); ?>[positions][flyin][title]" value="<?php echo esc_attr( (string) $s['positions']['flyin']['title'] ); ?>" placeholder="<?php esc_attr_e( 'Fly-in title', 'sharepulse' ); ?>" /></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Popup Modal', 'sharepulse' ); ?></th>
							<td>
								<label><input type="checkbox" name="<?php echo esc_attr( $opt ); ?>[positions][popup][enabled]" value="1" <?php checked( ! empty( $s['positions']['popup']['enabled'] ) ); ?> /> <?php esc_html_e( 'Enable', 'sharepulse' ); ?></label>
								<select name="<?php echo esc_attr( $opt ); ?>[positions][popup][trigger]">
									<option value="exit" <?php selected( $s['positions']['popup']['trigger'], 'exit' ); ?>><?php esc_html_e( 'Exit intent', 'sharepulse' ); ?></option>
									<option value="scroll" <?php selected( $s['positions']['popup']['trigger'], 'scroll' ); ?>><?php esc_html_e( 'Scroll trigger', 'sharepulse' ); ?></option>
								</select>
								<label><?php esc_html_e( 'Scroll %:', 'sharepulse' ); ?> <input type="number" min="5" max="100" class="small-text" name="<?php echo esc_attr( $opt ); ?>[positions][popup][scroll_percent]" value="<?php echo esc_attr( (string) $s['positions']['popup']['scroll_percent'] ); ?>" /></label>
								<label><input type="checkbox" name="<?php echo esc_attr( $opt ); ?>[positions][popup][hide_on_mobile]" value="1" <?php checked( ! empty( $s['positions']['popup']['hide_on_mobile'] ) ); ?> /> <?php esc_html_e( 'Hide on mobile', 'sharepulse' ); ?></label>
								<p><input type="text" class="regular-text" name="<?php echo esc_attr( $opt ); ?>[positions][popup][title]" value="<?php echo esc_attr( (string) $s['positions']['popup']['title'] ); ?>" placeholder="<?php esc_attr_e( 'Popup title', 'sharepulse' ); ?>" /></p>
								<p><input type="text" class="large-text" name="<?php echo esc_attr( $opt ); ?>[positions][popup][message]" value="<?php echo esc_attr( (string) $s['positions']['popup']['message'] ); ?>" placeholder="<?php esc_attr_e( 'Popup message', 'sharepulse' ); ?>" /></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'On Media (Images)', 'sharepulse' ); ?></th>
							<td>
								<label><input type="checkbox" name="<?php echo esc_attr( $opt ); ?>[positions][media][enabled]" value="1" <?php checked( ! empty( $s['positions']['media']['enabled'] ) ); ?> /> <?php esc_html_e( 'Enable', 'sharepulse' ); ?></label>
								<select name="<?php echo esc_attr( $opt ); ?>[positions][media][position]">
									<option value="top-left" <?php selected( $s['positions']['media']['position'], 'top-left' ); ?>><?php esc_html_e( 'Top left', 'sharepulse' ); ?></option>
									<option value="top-right" <?php selected( $s['positions']['media']['position'], 'top-right' ); ?>><?php esc_html_e( 'Top right', 'sharepulse' ); ?></option>
									<option value="bottom-left" <?php selected( $s['positions']['media']['position'], 'bottom-left' ); ?>><?php esc_html_e( 'Bottom left', 'sharepulse' ); ?></option>
									<option value="bottom-right" <?php selected( $s['positions']['media']['position'], 'bottom-right' ); ?>><?php esc_html_e( 'Bottom right', 'sharepulse' ); ?></option>
								</select>
								<label><?php esc_html_e( 'Min W:', 'sharepulse' ); ?> <input type="number" class="small-text" name="<?php echo esc_attr( $opt ); ?>[positions][media][min_width]" value="<?php echo esc_attr( (string) $s['positions']['media']['min_width'] ); ?>" /></label>
								<label><?php esc_html_e( 'Min H:', 'sharepulse' ); ?> <input type="number" class="small-text" name="<?php echo esc_attr( $opt ); ?>[positions][media][min_height]" value="<?php echo esc_attr( (string) $s['positions']['media']['min_height'] ); ?>" /></label>
								<label><input type="checkbox" name="<?php echo esc_attr( $opt ); ?>[positions][media][hide_on_mobile]" value="1" <?php checked( ! empty( $s['positions']['media']['hide_on_mobile'] ) ); ?> /> <?php esc_html_e( 'Hide on mobile', 'sharepulse' ); ?></label>
							</td>
						</tr>
					</table>
				</div>

				<div class="sp-tab-panel" data-panel="design">
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><?php esc_html_e( 'Button Style', 'sharepulse' ); ?></th>
							<td>
								<select name="<?php echo esc_attr( $opt ); ?>[design][style]">
									<option value="rounded" <?php selected( $s['design']['style'], 'rounded' ); ?>><?php esc_html_e( 'Rounded', 'sharepulse' ); ?></option>
									<option value="flat" <?php selected( $s['design']['style'], 'flat' ); ?>><?php esc_html_e( 'Flat (Square)', 'sharepulse' ); ?></option>
									<option value="outline" <?php selected( $s['design']['style'], 'outline' ); ?>><?php esc_html_e( 'Outline', 'sharepulse' ); ?></option>
									<option value="circle" <?php selected( $s['design']['style'], 'circle' ); ?>><?php esc_html_e( 'Pill / Circle', 'sharepulse' ); ?></option>
								</select>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Size & Spacing', 'sharepulse' ); ?></th>
							<td>
								<select name="<?php echo esc_attr( $opt ); ?>[design][size]">
									<option value="sm" <?php selected( $s['design']['size'], 'sm' ); ?>><?php esc_html_e( 'Small', 'sharepulse' ); ?></option>
									<option value="md" <?php selected( $s['design']['size'], 'md' ); ?>><?php esc_html_e( 'Medium', 'sharepulse' ); ?></option>
									<option value="lg" <?php selected( $s['design']['size'], 'lg' ); ?>><?php esc_html_e( 'Large', 'sharepulse' ); ?></option>
								</select>
								<label><?php esc_html_e( 'Gap (px):', 'sharepulse' ); ?> <input type="number" min="0" max="32" class="small-text" name="<?php echo esc_attr( $opt ); ?>[design][spacing]" value="<?php echo esc_attr( (string) $s['design']['spacing'] ); ?>" /></label>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Alignment & Labels', 'sharepulse' ); ?></th>
							<td>
								<select name="<?php echo esc_attr( $opt ); ?>[design][alignment]">
									<option value="left" <?php selected( $s['design']['alignment'], 'left' ); ?>><?php esc_html_e( 'Left', 'sharepulse' ); ?></option>
									<option value="center" <?php selected( $s['design']['alignment'], 'center' ); ?>><?php esc_html_e( 'Center', 'sharepulse' ); ?></option>
									<option value="right" <?php selected( $s['design']['alignment'], 'right' ); ?>><?php esc_html_e( 'Right', 'sharepulse' ); ?></option>
								</select>
								<label><input type="checkbox" name="<?php echo esc_attr( $opt ); ?>[design][show_labels]" value="1" <?php checked( ! empty( $s['design']['show_labels'] ) ); ?> /> <?php esc_html_e( 'Show network labels', 'sharepulse' ); ?></label>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Hover Animation', 'sharepulse' ); ?></th>
							<td>
								<select name="<?php echo esc_attr( $opt ); ?>[design][animation]">
									<option value="none" <?php selected( $s['design']['animation'], 'none' ); ?>><?php esc_html_e( 'None', 'sharepulse' ); ?></option>
									<option value="lift" <?php selected( $s['design']['animation'], 'lift' ); ?>><?php esc_html_e( 'Lift', 'sharepulse' ); ?></option>
									<option value="scale" <?php selected( $s['design']['animation'], 'scale' ); ?>><?php esc_html_e( 'Scale', 'sharepulse' ); ?></option>
									<option value="fade" <?php selected( $s['design']['animation'], 'fade' ); ?>><?php esc_html_e( 'Fade', 'sharepulse' ); ?></option>
								</select>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Custom Brand Color', 'sharepulse' ); ?></th>
							<td>
								<input type="text" class="sp-color-picker" name="<?php echo esc_attr( $opt ); ?>[design][custom_color]" value="<?php echo esc_attr( (string) $s['design']['custom_color'] ); ?>" />
								<p class="description"><?php esc_html_e( 'Leave empty to use each network’s official brand color.', 'sharepulse' ); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Custom Hover Color', 'sharepulse' ); ?></th>
							<td>
								<input type="text" class="sp-color-picker" name="<?php echo esc_attr( $opt ); ?>[design][hover_color]" value="<?php echo esc_attr( (string) $s['design']['hover_color'] ); ?>" />
							</td>
						</tr>
					</table>
				</div>

				<div class="sp-tab-panel" data-panel="advanced">
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><?php esc_html_e( 'Post Types', 'sharepulse' ); ?></th>
							<td>
								<?php foreach ( $types as $pt_obj ) : ?>
									<?php if ( 'attachment' === $pt_obj->name ) { continue; } ?>
									<label style="display:inline-block;margin-right:16px;">
										<input type="checkbox" name="<?php echo esc_attr( $opt ); ?>[targeting][post_types][]" value="<?php echo esc_attr( $pt_obj->name ); ?>" <?php checked( in_array( $pt_obj->name, $s['targeting']['post_types'], true ) ); ?> />
										<?php echo esc_html( $pt_obj->labels->name ); ?>
									</label>
								<?php endforeach; ?>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'WooCommerce', 'sharepulse' ); ?></th>
							<td>
								<label><input type="checkbox" name="<?php echo esc_attr( $opt ); ?>[targeting][woocommerce_enabled]" value="1" <?php checked( ! empty( $s['targeting']['woocommerce_enabled'] ) ); ?> /> <?php esc_html_e( 'Show on WooCommerce product pages', 'sharepulse' ); ?></label>
								<select name="<?php echo esc_attr( $opt ); ?>[targeting][woocommerce_hook]">
									<option value="woocommerce_share" <?php selected( $s['targeting']['woocommerce_hook'], 'woocommerce_share' ); ?>>woocommerce_share</option>
									<option value="woocommerce_single_product_summary" <?php selected( $s['targeting']['woocommerce_hook'], 'woocommerce_single_product_summary' ); ?>>woocommerce_single_product_summary</option>
									<option value="woocommerce_after_single_product_summary" <?php selected( $s['targeting']['woocommerce_hook'], 'woocommerce_after_single_product_summary' ); ?>>woocommerce_after_single_product_summary</option>
								</select>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Share Counts (AJAX + Cached)', 'sharepulse' ); ?></th>
							<td>
								<label><input type="checkbox" name="<?php echo esc_attr( $opt ); ?>[counts][enabled]" value="1" <?php checked( ! empty( $s['counts']['enabled'] ) ); ?> /> <?php esc_html_e( 'Enable async share counts', 'sharepulse' ); ?></label><br />
								<label><input type="checkbox" name="<?php echo esc_attr( $opt ); ?>[counts][show_total]" value="1" <?php checked( ! empty( $s['counts']['show_total'] ) ); ?> /> <?php esc_html_e( 'Show total share count', 'sharepulse' ); ?></label><br />
								<label><?php esc_html_e( 'Cache TTL (seconds):', 'sharepulse' ); ?> <input type="number" min="300" max="86400" class="small-text" name="<?php echo esc_attr( $opt ); ?>[counts][cache_ttl]" value="<?php echo esc_attr( (string) $s['counts']['cache_ttl'] ); ?>" /></label>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Facebook API (Optional)', 'sharepulse' ); ?></th>
							<td>
								<input type="text" class="regular-text" name="<?php echo esc_attr( $opt ); ?>[counts][facebook_app_id]" value="<?php echo esc_attr( (string) $s['counts']['facebook_app_id'] ); ?>" placeholder="<?php esc_attr_e( 'Facebook App ID', 'sharepulse' ); ?>" /><br />
								<input type="password" class="regular-text" name="<?php echo esc_attr( $opt ); ?>[counts][facebook_app_secret]" value="<?php echo esc_attr( (string) $s['counts']['facebook_app_secret'] ); ?>" placeholder="<?php esc_attr_e( 'Facebook App Secret', 'sharepulse' ); ?>" style="margin-top:6px;" />
							</td>
						</tr>
					</table>
				</div>

				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}

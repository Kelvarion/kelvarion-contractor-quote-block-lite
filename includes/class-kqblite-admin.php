<?php
/**
 * Settings screen: Settings → Quote Calculator Lite.
 *
 * @package Kelvarion_Quote_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin screen.
 */
class KQBLite_Admin {

	const PAGE = 'kelvarion-contractor-quote-block-lite';

	/**
	 * Hook the screen.
	 *
	 * @return void
	 */
	public static function register_hooks() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'styles' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( KQBLITE_FILE ), array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Add the menu entry.
	 *
	 * @return void
	 */
	public static function menu() {
		add_options_page(
			__( 'Quote Calculator Lite', 'kelvarion-contractor-quote-block-lite' ),
			__( 'Quote Calculator Lite', 'kelvarion-contractor-quote-block-lite' ),
			'manage_options',
			self::PAGE,
			array( __CLASS__, 'render' )
		);
	}

	/**
	 * Register the option. The Settings API supplies the nonce and capability check on save.
	 *
	 * @return void
	 */
	public static function register() {
		register_setting(
			self::PAGE,
			KQBLITE_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( 'KQBLite_Settings', 'sanitize' ),
			)
		);
	}

	/**
	 * Stylesheet for the settings screen, loaded on that screen only.
	 *
	 * @param string $hook Current admin page hook.
	 * @return void
	 */
	public static function styles( $hook ) {
		if ( 'settings_page_' . self::PAGE !== $hook ) {
			return;
		}
		wp_enqueue_style( 'kqblite-admin', plugins_url( 'assets/css/admin.css', KQBLITE_FILE ), array(), KQBLITE_VERSION );
	}

	/**
	 * Settings link on the Plugins screen.
	 *
	 * @param string[] $links Links.
	 * @return string[]
	 */
	public static function action_links( $links ) {
		array_unshift(
			$links,
			sprintf( '<a href="%s">%s</a>', esc_url( admin_url( 'options-general.php?page=' . self::PAGE ) ), esc_html__( 'Settings', 'kelvarion-contractor-quote-block-lite' ) )
		);
		return $links;
	}

	/**
	 * One text input.
	 *
	 * @param string $name  Field name.
	 * @param mixed  $value Current value.
	 * @param string $label Accessible label.
	 * @param string $css   Class.
	 * @return void
	 */
	private static function input( $name, $value, $label, $css ) {
		printf(
			'<input type="text" class="%s" name="%s" value="%s" aria-label="%s">',
			esc_attr( $css ),
			esc_attr( $name ),
			esc_attr( (string) $value ),
			esc_attr( $label )
		);
	}

	/**
	 * Print the settings screen.
	 *
	 * @return void
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to open this page.', 'kelvarion-contractor-quote-block-lite' ) );
		}
		$settings = KQBLite_Settings::get();
		$option   = KQBLITE_OPTION;
		$number   = function ( $n ) use ( $settings ) {
			return str_replace( '.', $settings['decimal'], (string) (float) $n );
		};
		$live     = array_filter( array_column( $settings['trades'], 'live' ) );
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<?php if ( KQBLite_Renderer::pro_is_active() ) : ?>
				<div class="notice notice-info inline"><p><?php esc_html_e( 'The Pro estimator is active, so this Lite plugin adds nothing to your site. You can deactivate Lite.', 'kelvarion-contractor-quote-block-lite' ); ?></p></div>
			<?php elseif ( ! $live ) : ?>
				<div class="notice notice-warning inline"><p><strong><?php esc_html_e( 'Visitors cannot see any calculator yet.', 'kelvarion-contractor-quote-block-lite' ); ?></strong> <?php esc_html_e( 'The starting prices are samples, not market rates. Enter your own, tick “Show to visitors” for the trade you offer, then save.', 'kelvarion-contractor-quote-block-lite' ); ?></p></div>
			<?php endif; ?>
			<p>
				<?php esc_html_e( 'Add the “Instant Quote Calculator” block, or use a shortcode:', 'kelvarion-contractor-quote-block-lite' ); ?>
				<code>[kelvarion_quote trade="roofing"]</code>
				<code>[kelvarion_quote trade="painting"]</code>
			</p>
			<form method="post" action="options.php">
				<?php settings_fields( self::PAGE ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="kqblite-currency"><?php esc_html_e( 'Currency symbol', 'kelvarion-contractor-quote-block-lite' ); ?></label></th>
						<td><input id="kqblite-currency" type="text" class="small-text" name="<?php echo esc_attr( $option ); ?>[currency]" value="<?php echo esc_attr( $settings['currency'] ); ?>"></td>
					</tr>
					<tr>
						<th scope="row"><label for="kqblite-decimal"><?php esc_html_e( 'Decimal separator', 'kelvarion-contractor-quote-block-lite' ); ?></label></th>
						<td>
							<select id="kqblite-decimal" name="<?php echo esc_attr( $option ); ?>[decimal]">
								<option value="." <?php selected( $settings['decimal'], '.' ); ?>><?php esc_html_e( 'Dot: 1,234.50', 'kelvarion-contractor-quote-block-lite' ); ?></option>
								<option value="," <?php selected( $settings['decimal'], ',' ); ?>><?php esc_html_e( 'Comma: 1.234,50', 'kelvarion-contractor-quote-block-lite' ); ?></option>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="kqblite-phone"><?php esc_html_e( 'Phone shown under the calculator', 'kelvarion-contractor-quote-block-lite' ); ?></label></th>
						<td><input id="kqblite-phone" type="tel" class="regular-text" name="<?php echo esc_attr( $option ); ?>[phone]" value="<?php echo esc_attr( $settings['phone'] ); ?>"></td>
					</tr>
					<tr>
						<th scope="row"><label for="kqblite-disclaimer"><?php esc_html_e( 'Disclaimer', 'kelvarion-contractor-quote-block-lite' ); ?></label></th>
						<td><input id="kqblite-disclaimer" type="text" class="large-text" name="<?php echo esc_attr( $option ); ?>[disclaimer]" value="<?php echo esc_attr( $settings['disclaimer'] ); ?>"></td>
					</tr>
				</table>

				<?php foreach ( $settings['trades'] as $key => $trade ) : ?>
					<?php $base = $option . '[trades][' . $key . ']'; ?>
					<h2><?php echo esc_html( $trade['label'] ); ?></h2>
					<p><label><input type="checkbox" name="<?php echo esc_attr( $base ); ?>[live]" value="1" <?php checked( $trade['live'], 1 ); ?>> <strong><?php esc_html_e( 'Show to visitors', 'kelvarion-contractor-quote-block-lite' ); ?></strong> <?php esc_html_e( '(these are my own prices)', 'kelvarion-contractor-quote-block-lite' ); ?></label></p>
					<p>
						<label><?php esc_html_e( 'Minimum job fee', 'kelvarion-contractor-quote-block-lite' ); ?>
							<input type="text" class="small-text" name="<?php echo esc_attr( $base ); ?>[min_fee]" value="<?php echo esc_attr( $number( $trade['min_fee'] ) ); ?>">
						</label>
					</p>
					<div class="kqblite-table">
						<table class="widefat striped">
							<thead>
								<tr>
									<th><?php esc_html_e( 'Service', 'kelvarion-contractor-quote-block-lite' ); ?></th>
									<th><?php esc_html_e( 'Unit', 'kelvarion-contractor-quote-block-lite' ); ?></th>
									<th><?php esc_html_e( 'Price per unit', 'kelvarion-contractor-quote-block-lite' ); ?></th>
									<th><?php esc_html_e( 'Starting quantity', 'kelvarion-contractor-quote-block-lite' ); ?></th>
									<th><?php esc_html_e( 'Largest quantity', 'kelvarion-contractor-quote-block-lite' ); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php
								for ( $i = 0; $i < KQBLite_Settings::MAX_SERVICES; $i++ ) {
									$row  = isset( $trade['services'][ $i ] ) ? $trade['services'][ $i ] : null;
									$name = $base . '[services][' . $i . ']';
									echo '<tr><td>';
									self::input( $name . '[label]', $row ? $row['label'] : '', __( 'Service', 'kelvarion-contractor-quote-block-lite' ), 'regular-text' );
									echo '</td><td>';
									self::input( $name . '[unit]', $row ? $row['unit'] : '', __( 'Unit', 'kelvarion-contractor-quote-block-lite' ), '' );
									$numbers = array(
										'rate' => __( 'Price per unit', 'kelvarion-contractor-quote-block-lite' ),
										'qty'  => __( 'Starting quantity', 'kelvarion-contractor-quote-block-lite' ),
										'max'  => __( 'Largest quantity', 'kelvarion-contractor-quote-block-lite' ),
									);
									foreach ( $numbers as $field => $label ) {
										echo '</td><td>';
										self::input( $name . '[' . $field . ']', $row ? $number( $row[ $field ] ) : '', $label, 'kqblite-num' );
									}
									echo '</td></tr>';
								}
								?>
							</tbody>
						</table>
					</div>
				<?php endforeach; ?>
				<p class="description">
					<?php
					/* translators: %d: percentage. */
					echo esc_html( sprintf( __( 'Visitors see a range of %d%% either side of quantity × price. Clear a service name to delete the row.', 'kelvarion-contractor-quote-block-lite' ), KQBLite_Settings::SPREAD ) );
					?>
				</p>
				<?php submit_button(); ?>
			</form>
			<hr>
			<p>
				<?php esc_html_e( 'Need a quote request form, urgency pricing or more trades? Those are in the paid Pro plugin.', 'kelvarion-contractor-quote-block-lite' ); ?>
				<a href="<?php echo esc_url( 'https://kelvarionworks.com/plugins/' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'About the Pro estimator (opens kelvarionworks.com)', 'kelvarion-contractor-quote-block-lite' ); ?></a>
			</p>
		</div>
		<?php
	}
}

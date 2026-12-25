<?php
/**
 * Plugin Name:       Kelvarion Contractor Quote Block Lite
 * Plugin URI:        https://kelvarionworks.com/plugins/
 * Description:       A ballpark price calculator for roofing and painting jobs, as a block or shortcode, using your own prices.
 * Version:           1.0.4
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Kelvarion Works
 * Author URI:        https://kelvarionworks.com/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       kelvarion-contractor-quote-block-lite
 * Domain Path:       /languages
 *
 * @package Kelvarion_Quote_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KQBLITE_VERSION', '1.0.4' );
define( 'KQBLITE_FILE', __FILE__ );
define( 'KQBLITE_OPTION', 'kqblite_settings' );

require_once __DIR__ . '/includes/class-kqblite-calculator.php';
require_once __DIR__ . '/includes/class-kqblite-settings.php';
require_once __DIR__ . '/includes/class-kqblite-renderer.php';
require_once __DIR__ . '/includes/class-kqblite-admin.php';

KQBLite_Renderer::register_hooks();

if ( is_admin() ) {
	KQBLite_Admin::register_hooks();
}

<?php
/**
 * Plugin Name:       007AJ Security Scanner & Firewall
 * Plugin URI:        https://007aj.dev/downloads/007aj-security-scanner-firewall-suite/
 * Description:       Essential self-hosted WordPress security: Security Score, login brute-force lockout & honeypot, essential firewall rules, core integrity & basic malware scan, hardening switches, basic security headers, and activity log.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            007AJ
 * Author URI:        https://007aj.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       007aj-security-scanner-firewall
 * Domain Path:       /languages
 *
 * @package AjSec
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'AJSEC_VERSION' ) ) {
	define( 'AJSEC_VERSION', '1.0.0' );
}
if ( ! defined( 'AJSEC_FILE' ) ) {
	define( 'AJSEC_FILE', __FILE__ );
}
if ( ! defined( 'AJSEC_DIR' ) ) {
	define( 'AJSEC_DIR', plugin_dir_path( __FILE__ ) );
}
if ( ! defined( 'AJSEC_URL' ) ) {
	define( 'AJSEC_URL', plugin_dir_url( __FILE__ ) );
}
if ( ! defined( 'AJSEC_SLUG' ) ) {
	define( 'AJSEC_SLUG', '007aj-security-scanner-firewall' );
}

/*
 * Coexistence: the Suite build is a standalone plugin that already contains everything here.
 * When it is active this plugin stays idle so the two never register the same protections twice.
 */
$ajsec_active_plugins = (array) get_option( 'active_plugins', array() );
if ( is_multisite() ) {
	$ajsec_active_plugins = array_merge( $ajsec_active_plugins, array_keys( (array) get_site_option( 'active_sitewide_plugins', array() ) ) );
}
if ( defined( 'AJSECS_VERSION' ) || in_array( '007aj-security-scanner-firewall-suite/007aj-security-scanner-firewall-suite.php', $ajsec_active_plugins, true ) ) {
	add_action(
		'admin_notices',
		static function () {
			if ( current_user_can( 'activate_plugins' ) ) {
				echo '<div class="notice notice-warning"><p>' . esc_html__( '007AJ Security Scanner & Firewall is paused because 007AJ Security Scanner & Firewall Suite is active and already includes these features. You can deactivate this plugin.', '007aj-security-scanner-firewall' ) . '</p></div>';
			}
		}
	);
	unset( $ajsec_active_plugins );
	return;
}
unset( $ajsec_active_plugins );

require_once AJSEC_DIR . 'includes/autoload.php';

register_activation_hook( __FILE__, array( 'AjSec\\Activator', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'AjSec\\Activator', 'deactivate' ) );

add_action( 'plugins_loaded', array( 'AjSec\\Plugin', 'boot' ) );

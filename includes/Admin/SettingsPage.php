<?php
/**
 * Settings screen. One form for the single ajsec_settings option, saved through options.php.
 *
 * @package AjSec
 */

namespace AjSec\Admin;

use AjSec\Log;
use AjSec\Request;
use AjSec\Settings;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Settings screen.
 */
final class SettingsPage {

	const SLUG = 'ajsec-settings';

	/**
	 * Plain link to the free Starter Pack (opens only on click; nothing is requested by the plugin).
	 */
	const STARTER_PACK_URL = 'https://007aj.com/starter-pack/?utm_source=wporg&utm_medium=plugin&utm_campaign=007aj-security-scanner-firewall';

	/**
	 * Checkbox row.
	 *
	 * @param array  $s     Settings.
	 * @param string $key   Setting key.
	 * @param string $label Label.
	 * @param string $help  Help text.
	 */
	private static function checkbox( $s, $key, $label, $help = '' ) {
		$id = 'ajsec-' . $key;
		?>
		<tr>
			<th scope="row"><label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label></th>
			<td>
				<input type="checkbox" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( Settings::OPTION . '[' . $key . ']' ); ?>" value="1" <?php checked( 1, (int) $s[ $key ] ); ?> />
				<?php if ( '' !== $help ) : ?>
					<p class="description"><?php echo esc_html( $help ); ?></p>
				<?php endif; ?>
			</td>
		</tr>
		<?php
	}

	/**
	 * Number row.
	 *
	 * @param array  $s     Settings.
	 * @param string $key   Setting key.
	 * @param string $label Label.
	 * @param string $unit  Unit shown after the field.
	 */
	private static function number( $s, $key, $label, $unit ) {
		$id     = 'ajsec-' . $key;
		$ranges = Settings::ranges();
		?>
		<tr>
			<th scope="row"><label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label></th>
			<td>
				<input type="number" class="small-text" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( Settings::OPTION . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( (string) (int) $s[ $key ] ); ?>" min="<?php echo esc_attr( (string) $ranges[ $key ][0] ); ?>" max="<?php echo esc_attr( (string) $ranges[ $key ][1] ); ?>" step="1" />
				<?php echo esc_html( $unit ); ?>
			</td>
		</tr>
		<?php
	}

	/**
	 * Render.
	 */
	public static function render() {
		Menu::guard();
		$s  = Settings::all();
		$ip = Request::ip();
		?>
		<div class="wrap ajsec-wrap">
			<h1><?php esc_html_e( 'Security settings', '007aj-security-scanner-firewall' ); ?></h1>
			<?php settings_errors(); ?>
			<p>
				<?php
				/* translators: %s: the current visitor's IP address. */
				echo esc_html( sprintf( __( 'Your IP address, as this server sees it: %s. Lockouts and limits use this address (REMOTE_ADDR). If your site is behind a proxy or CDN, every visitor may share the proxy\'s address; check this before turning on lockouts.', '007aj-security-scanner-firewall' ), '' !== $ip ? $ip : __( 'unknown', '007aj-security-scanner-firewall' ) ) );
				?>
			</p>
			<form method="post" action="<?php echo esc_url( admin_url( 'options.php' ) ); ?>">
				<?php settings_fields( Settings::GROUP ); ?>

				<h2><?php esc_html_e( 'Login lockout', '007aj-security-scanner-firewall' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					self::checkbox( $s, 'login_lockout', __( 'Turn on login lockout', '007aj-security-scanner-firewall' ), __( 'Blocks logins from an IP address after too many failed attempts. Applies to the login form, XML-RPC and application passwords. A locked address cannot log in even with the right password until the lockout ends.', '007aj-security-scanner-firewall' ) );
					self::number( $s, 'lockout_attempts', __( 'Failed attempts allowed', '007aj-security-scanner-firewall' ), __( 'attempts', '007aj-security-scanner-firewall' ) );
					self::number( $s, 'lockout_window', __( 'Counted within', '007aj-security-scanner-firewall' ), __( 'minutes', '007aj-security-scanner-firewall' ) );
					self::number( $s, 'lockout_duration', __( 'Lockout length', '007aj-security-scanner-firewall' ), __( 'minutes', '007aj-security-scanner-firewall' ) );
					self::checkbox( $s, 'lockout_email', __( 'Email the site admin on lockout', '007aj-security-scanner-firewall' ), __( 'Sent to the address in Settings > General. At most one email every 15 minutes.', '007aj-security-scanner-firewall' ) );
					?>
				</table>

				<h2><?php esc_html_e( 'Firewall (lite)', '007aj-security-scanner-firewall' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					self::checkbox( $s, 'waf_lite', __( 'Block common attack patterns', '007aj-security-scanner-firewall' ), __( 'Checks the page address, query string and form field names for obvious SQL injection, script injection and path traversal probes, and answers 403. Administrators and editors are not checked, so normal editing is not affected. This is a small rule set, not a complete defence.', '007aj-security-scanner-firewall' ) );
					self::checkbox( $s, 'waf_xmlrpc_off', __( 'Turn off XML-RPC', '007aj-security-scanner-firewall' ), __( 'Refuses all requests to xmlrpc.php and turns off pingbacks. Leave this off if you use the WordPress mobile apps or a service that needs XML-RPC.', '007aj-security-scanner-firewall' ) );
					self::checkbox( $s, 'waf_login_rate', __( 'Limit login requests', '007aj-security-scanner-firewall' ), __( 'Limits form submissions to wp-login.php (log in, lost password, register) per IP address and answers 429 when the limit is passed.', '007aj-security-scanner-firewall' ) );
					self::number( $s, 'waf_login_rate_max', __( 'Login requests allowed', '007aj-security-scanner-firewall' ), __( 'requests', '007aj-security-scanner-firewall' ) );
					self::number( $s, 'waf_login_rate_win', __( 'Per', '007aj-security-scanner-firewall' ), __( 'minutes', '007aj-security-scanner-firewall' ) );
					?>
				</table>

				<h2><?php esc_html_e( 'Hardening', '007aj-security-scanner-firewall' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					self::checkbox( $s, 'harden_file_edit', __( 'Turn off the file editor', '007aj-security-scanner-firewall' ), defined( 'DISALLOW_FILE_EDIT' ) && ! $s['harden_file_edit'] ? __( 'Already turned off in wp-config.php.', '007aj-security-scanner-firewall' ) : __( 'Removes Appearance > Theme File Editor and Plugins > Plugin File Editor (sets DISALLOW_FILE_EDIT unless wp-config.php already sets it).', '007aj-security-scanner-firewall' ) );
					self::checkbox( $s, 'harden_user_enum', __( 'Limit username discovery', '007aj-security-scanner-firewall' ), __( 'For visitors who are not logged in: ?author=N requests go to the home page, the REST users endpoint answers 401, and the users sitemap is removed. Author archive pages themselves still work.', '007aj-security-scanner-firewall' ) );
					self::checkbox( $s, 'harden_generator', __( 'Hide the WordPress version tag', '007aj-security-scanner-firewall' ), __( 'Removes the generator meta tag from pages and feeds. Cosmetic: it does not make an outdated site safe.', '007aj-security-scanner-firewall' ) );
					self::checkbox( $s, 'harden_app_passwords', __( 'Turn off application passwords', '007aj-security-scanner-firewall' ) );
					self::checkbox( $s, 'harden_headers', __( 'Send basic HTTP security headers (nosniff, SAMEORIGIN, Referrer-Policy)', '007aj-security-scanner-firewall' ) );
					self::checkbox( $s, 'login_honeypot', __( 'Enable hidden login honeypot field', '007aj-security-scanner-firewall' ) );
					?>
				</table>

				<h2><?php esc_html_e( 'Activity log', '007aj-security-scanner-firewall' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					/* translators: %d: maximum number of entries. */
					self::checkbox( $s, 'activity_log', __( 'Turn on the activity log', '007aj-security-scanner-firewall' ), sprintf( __( 'Stores logins, failed logins, lockouts, firewall blocks, scans and setting changes with the IP address and username involved. Only the newest %d entries are kept.', '007aj-security-scanner-firewall' ), Log::MAX_ROWS ) );
					?>
				</table>

				<h2><?php esc_html_e( 'Data', '007aj-security-scanner-firewall' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php self::checkbox( $s, 'delete_data', __( 'Delete all plugin data when the plugin is deleted', '007aj-security-scanner-firewall' ), __( 'Off by default: settings and the log are kept if you delete and reinstall the plugin.', '007aj-security-scanner-firewall' ) ); ?>
				</table>

				<?php submit_button(); ?>
			</form>
			<p class="description ajsec-starter"><a href="<?php echo esc_url( self::STARTER_PACK_URL ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Get the free 007AJ Starter Pack', '007aj-security-scanner-firewall' ); ?></a></p>
		</div>
		<?php
	}
}

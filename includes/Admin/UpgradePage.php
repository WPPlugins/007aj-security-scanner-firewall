<?php
/**
 * Honest Free vs Full comparison page inside the plugin's own menu (WP.org Guideline compliant).
 *
 * @package AjSec
 */

namespace AjSec\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Full Version comparison screen.
 */
final class UpgradePage {

	const SLUG = 'ajsec-full-version';

	/**
	 * Render comparison page.
	 */
	public static function render() {
		Menu::guard();
		$rows = array(
			array( 'Essential WAF (SQLi, XSS, Traversal, XML-RPC)', 'Included', 'Included + 7 categories, Object Injection, Monitor mode & auto-block' ),
			array( 'Login Lockout & Honeypot', 'Included', 'Included + Progressive multiplier, WooCommerce, Math & Turnstile' ),
			array( 'Two-Factor Authentication (TOTP 2FA + QR + Backup Codes)', '—', 'Included (encrypted with AES-256-CBC + HMAC-SHA256)' ),
			array( 'Custom Login URL (Hide wp-login.php)', '—', 'Included (with recovery constant)' ),
			array( 'WordPress Core Integrity Check', 'Included', 'Included + Plugin checksums, Repair & Quarantine' ),
			array( 'Basic Malware & Uploads PHP Scan', 'Included', 'Deep resumable DB-backed scanner (plugins, themes, DB, cron, admins)' ),
			array( 'File Change Baseline Monitoring', '—', 'Included (generation-locked baseline diff)' ),
			array( 'HTTP Security Headers', 'Basic (3 headers)', 'Full (HSTS, CSP Report-Only/Enforce, Permissions-Policy, Apache/Nginx rules)' ),
			array( 'Strong Password Policy & Active Session Manager', '—', 'Included (idle timeout, revoke sessions, forced reset)' ),
			array( 'Security Activity Log', 'Included (paginated)', 'Included + Date/search filters, CSV & JSON export, retention days' ),
			array( 'Email, Slack, Discord & Webhook Alerts + Weekly Digest', 'Lockout email', 'Included (rate-limited + overlap-locked digest)' ),
			array( 'Live Traffic Viewer', '—', 'Included (optional IP masking & one-click block)' ),
		);
		?>
		<div class="wrap ajsec-wrap">
			<h1><?php esc_html_e( '007AJ Security Scanner & Firewall Suite (Full Version)', '007aj-security-scanner-firewall' ); ?></h1>
			<div class="ajsec-panel">
				<p><?php esc_html_e( 'This free Lite plugin stays 100% usable forever with no trial timers or locked buttons. If you want complete protection including built-in TOTP 2FA, resumable deep malware & database scanning, custom login URL, file change monitoring, quarantine/repair, live traffic, and webhook alerts, check out the standalone Full Suite.', '007aj-security-scanner-firewall' ); ?></p>
				<div class="ajsec-table-wrap">
					<table class="widefat striped ajsec-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Feature', '007aj-security-scanner-firewall' ); ?></th>
								<th><?php esc_html_e( 'Free Lite (v1.0.0)', '007aj-security-scanner-firewall' ); ?></th>
								<th><?php esc_html_e( 'Full Suite (v2.0.0)', '007aj-security-scanner-firewall' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $rows as $r ) : ?>
								<tr>
									<td><strong><?php echo esc_html( $r[0] ); ?></strong></td>
									<td><?php echo esc_html( $r[1] ); ?></td>
									<td><?php echo esc_html( $r[2] ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
				<p style="margin-top:16px;">
					<a class="button button-primary button-large" href="<?php echo esc_url( Notice::URL ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View Full Suite on 007aj.dev', '007aj-security-scanner-firewall' ); ?></a>
				</p>
			</div>
		</div>
		<?php
	}
}

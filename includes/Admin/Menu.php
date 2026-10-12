<?php
/**
 * Admin menu and Dashboard screen.
 *
 * @package AjSec
 */

namespace AjSec\Admin;

use AjSec\Features\Hardening;
use AjSec\Features\IntegrityScan;
use AjSec\Features\LoginLockout;
use AjSec\Log;
use AjSec\Plugin;
use AjSec\Settings;
use AjSec\Stats;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin menu.
 */
final class Menu {

	const SLUG = 'ajsec-dashboard';

	/**
	 * Hook suffix of the Dashboard screen.
	 *
	 * @var string
	 */
	private static $hook = '';

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'register' ) );
	}

	/**
	 * Register the menu.
	 */
	public static function register() {
		$cap        = Plugin::capability();
		self::$hook = (string) add_menu_page(
			__( '007AJ Security Scanner & Firewall', '007aj-security-scanner-firewall' ),
			__( '007AJ Security', '007aj-security-scanner-firewall' ),
			$cap,
			self::SLUG,
			array( __CLASS__, 'render' ),
			'dashicons-shield',
			80
		);
		add_submenu_page( self::SLUG, __( 'Dashboard', '007aj-security-scanner-firewall' ), __( 'Dashboard', '007aj-security-scanner-firewall' ), $cap, self::SLUG, array( __CLASS__, 'render' ) );
		add_submenu_page( self::SLUG, __( 'Settings', '007aj-security-scanner-firewall' ), __( 'Settings', '007aj-security-scanner-firewall' ), $cap, SettingsPage::SLUG, array( SettingsPage::class, 'render' ) );
		add_submenu_page( self::SLUG, __( 'Integrity scan', '007aj-security-scanner-firewall' ), __( 'Integrity scan', '007aj-security-scanner-firewall' ), $cap, ScanPage::SLUG, array( ScanPage::class, 'render' ) );
		add_submenu_page( self::SLUG, __( 'Activity log', '007aj-security-scanner-firewall' ), __( 'Activity log', '007aj-security-scanner-firewall' ), $cap, LogPage::SLUG, array( LogPage::class, 'render' ) );
	}

	/**
	 * Hook suffix of the Dashboard screen.
	 *
	 * @return string
	 */
	public static function hook() {
		return self::$hook;
	}

	/**
	 * Admin URL of one of the plugin's screens.
	 *
	 * @param string $slug Page slug.
	 * @param array  $args Extra query args.
	 * @return string
	 */
	public static function url( $slug = self::SLUG, $args = array() ) {
		return add_query_arg( array_merge( array( 'page' => $slug ), $args ), admin_url( 'admin.php' ) );
	}

	/**
	 * Stop unless the current user may manage the plugin.
	 */
	public static function guard() {
		if ( ! current_user_can( Plugin::capability() ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to access this page.', '007aj-security-scanner-firewall' ), 403 );
		}
	}

	/**
	 * Print the result message of a previous action (fixed messages chosen by key).
	 */
	public static function messages() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only; the key selects a fixed message.
		$key      = isset( $_GET['ajsec_msg'] ) ? sanitize_key( wp_unslash( $_GET['ajsec_msg'] ) ) : '';
		$messages = array(
			'unlocked'    => array( 'success', __( 'Lockout removed.', '007aj-security-scanner-firewall' ) ),
			'not_locked'  => array( 'warning', __( 'That IP address was not locked out.', '007aj-security-scanner-firewall' ) ),
			'log_cleared' => array( 'success', __( 'Activity log cleared.', '007aj-security-scanner-firewall' ) ),
			'scan_done'   => array( 'success', __( 'Integrity scan finished.', '007aj-security-scanner-firewall' ) ),
			'scan_error'  => array( 'error', __( 'The integrity scan could not run. See the details below.', '007aj-security-scanner-firewall' ) ),
		);
		if ( isset( $messages[ $key ] ) ) {
			printf( '<div class="notice notice-%1$s is-dismissible"><p>%2$s</p></div>', esc_attr( $messages[ $key ][0] ), esc_html( $messages[ $key ][1] ) );
		}
	}

	/**
	 * On/Off badge.
	 *
	 * @param bool $on State.
	 * @return string HTML.
	 */
	public static function badge( $on ) {
		return $on
			? '<span class="ajsec-status ajsec-status-on">' . esc_html__( 'On', '007aj-security-scanner-firewall' ) . '</span>'
			: '<span class="ajsec-status ajsec-status-off">' . esc_html__( 'Off', '007aj-security-scanner-firewall' ) . '</span>';
	}

	/**
	 * Format a Unix timestamp in the site's time zone.
	 *
	 * @param int $timestamp Timestamp.
	 * @return string
	 */
	public static function time( $timestamp ) {
		return wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $timestamp );
	}

	/**
	 * Render the Dashboard.
	 */
	public static function render() {
		self::guard();
		$stats  = Stats::today();
		$locks  = LoginLockout::locks();
		$scan   = IntegrityScan::last();
		$log_on = Log::enabled();
		$waf_on = (bool) Settings::get( 'waf_lite' );
		?>
		<div class="wrap ajsec-wrap">
			<h1><?php esc_html_e( '007AJ Security Scanner & Firewall', '007aj-security-scanner-firewall' ); ?></h1>
			<?php self::messages(); ?>
			<?php do_action( 'ajsec_dashboard_notices' ); ?>

			<div class="ajsec-cards">
				<div class="ajsec-card">
					<h2><?php esc_html_e( 'Login lockout', '007aj-security-scanner-firewall' ); ?> <?php echo wp_kses_post( self::badge( (bool) Settings::get( 'login_lockout' ) ) ); ?></h2>
					<p class="ajsec-big"><?php echo esc_html( number_format_i18n( $stats['lockouts'] ) ); ?></p>
					<p><?php esc_html_e( 'lockouts today', '007aj-security-scanner-firewall' ); ?></p>
					<p>
						<?php
						/* translators: 1: failed logins today, 2: IP addresses locked right now. */
						echo esc_html( sprintf( __( '%1$s failed logins today · %2$s locked now', '007aj-security-scanner-firewall' ), number_format_i18n( $stats['failed_logins'] ), number_format_i18n( count( $locks ) ) ) );
						?>
					</p>
				</div>
				<div class="ajsec-card">
					<h2><?php esc_html_e( 'Firewall', '007aj-security-scanner-firewall' ); ?> <?php echo wp_kses_post( self::badge( $waf_on ) ); ?></h2>
					<p class="ajsec-big"><?php echo esc_html( number_format_i18n( $stats['waf_blocks'] ) ); ?></p>
					<p><?php esc_html_e( 'requests blocked today', '007aj-security-scanner-firewall' ); ?></p>
					<p>
						<?php
						/* translators: 1: rate-limited login requests today, 2: XML-RPC requests blocked today. */
						echo esc_html( sprintf( __( '%1$s rate-limited login requests · %2$s XML-RPC requests blocked', '007aj-security-scanner-firewall' ), number_format_i18n( $stats['rate_limited'] ), number_format_i18n( $stats['xmlrpc_blocked'] ) ) );
						?>
					</p>
				</div>
				<div class="ajsec-card">
					<h2><?php esc_html_e( 'Integrity scan', '007aj-security-scanner-firewall' ); ?></h2>
					<?php if ( ! $scan ) : ?>
						<p class="ajsec-big">&ndash;</p>
						<p><?php esc_html_e( 'No scan has been run yet.', '007aj-security-scanner-firewall' ); ?></p>
					<?php elseif ( ! empty( $scan['error'] ) ) : ?>
						<p class="ajsec-big ajsec-warn">!</p>
						<p><?php echo esc_html( $scan['error'] ); ?></p>
					<?php else : ?>
						<?php $issues = (int) $scan['counts']['modified'] + (int) $scan['counts']['missing'] + (int) $scan['counts']['unknown']; ?>
						<p class="ajsec-big <?php echo $issues ? 'ajsec-warn' : 'ajsec-good'; ?>"><?php echo esc_html( number_format_i18n( $issues ) ); ?></p>
						<p><?php esc_html_e( 'files need review', '007aj-security-scanner-firewall' ); ?></p>
					<?php endif; ?>
					<p>
						<?php
						if ( $scan ) {
							/* translators: %s: date and time. */
							echo esc_html( sprintf( __( 'Last scan: %s', '007aj-security-scanner-firewall' ), self::time( $scan['time'] ) ) ) . ' · ';
						}
						?>
						<a href="<?php echo esc_url( self::url( ScanPage::SLUG ) ); ?>"><?php esc_html_e( 'Open scan', '007aj-security-scanner-firewall' ); ?></a>
					</p>
				</div>
				<div class="ajsec-card">
					<h2><?php esc_html_e( 'Hardening', '007aj-security-scanner-firewall' ); ?></h2>
					<p class="ajsec-big"><?php echo esc_html( Hardening::count_on() . ' / ' . count( Hardening::switches() ) ); ?></p>
					<p><?php esc_html_e( 'switches on', '007aj-security-scanner-firewall' ); ?></p>
				</div>
				<div class="ajsec-card">
					<h2><?php esc_html_e( 'Activity log', '007aj-security-scanner-firewall' ); ?> <?php echo wp_kses_post( self::badge( $log_on ) ); ?></h2>
					<p class="ajsec-big"><?php echo esc_html( number_format_i18n( Log::count() ) ); ?></p>
					<p>
						<?php
						/* translators: %d: maximum number of entries kept. */
						echo esc_html( sprintf( __( 'entries (newest %d kept)', '007aj-security-scanner-firewall' ), Log::MAX_ROWS ) );
						?>
						· <a href="<?php echo esc_url( self::url( LogPage::SLUG ) ); ?>"><?php esc_html_e( 'View log', '007aj-security-scanner-firewall' ); ?></a>
					</p>
				</div>
			</div>

			<h2><?php esc_html_e( 'Locked-out IP addresses', '007aj-security-scanner-firewall' ); ?></h2>
			<?php if ( ! $locks ) : ?>
				<p><?php esc_html_e( 'No IP address is locked out right now.', '007aj-security-scanner-firewall' ); ?></p>
			<?php else : ?>
				<table class="widefat striped ajsec-table">
					<thead><tr>
						<th scope="col"><?php esc_html_e( 'IP address', '007aj-security-scanner-firewall' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Last username tried', '007aj-security-scanner-firewall' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Attempts', '007aj-security-scanner-firewall' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Locked until', '007aj-security-scanner-firewall' ); ?></th>
						<th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Actions', '007aj-security-scanner-firewall' ); ?></span></th>
					</tr></thead>
					<tbody>
					<?php foreach ( $locks as $ip => $row ) : ?>
						<tr>
							<td><code><?php echo esc_html( $ip ); ?></code></td>
							<td><?php echo esc_html( $row['username'] ); ?></td>
							<td><?php echo esc_html( number_format_i18n( (int) $row['attempts'] ) ); ?></td>
							<td><?php echo esc_html( self::time( $row['until'] ) ); ?></td>
							<td>
								<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
									<input type="hidden" name="action" value="<?php echo esc_attr( Actions::UNLOCK ); ?>" />
									<input type="hidden" name="ip" value="<?php echo esc_attr( $ip ); ?>" />
									<?php wp_nonce_field( Actions::UNLOCK ); ?>
									<button type="submit" class="button button-small"><?php esc_html_e( 'Unlock', '007aj-security-scanner-firewall' ); ?></button>
								</form>
							</td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>

			<h2><?php esc_html_e( 'Modules', '007aj-security-scanner-firewall' ); ?></h2>
			<table class="widefat striped ajsec-table ajsec-modules">
				<thead>
					<tr>
						<th scope="col"><?php esc_html_e( 'Module', '007aj-security-scanner-firewall' ); ?></th>
						<th scope="col"><?php esc_html_e( 'What it does', '007aj-security-scanner-firewall' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Status', '007aj-security-scanner-firewall' ); ?></th>
					</tr>
				</thead>
				<tbody>
				<?php foreach ( Plugin::features() as $feature ) : ?>
					<tr>
						<td><strong><?php echo esc_html( $feature->label() ); ?></strong></td>
						<td><?php echo esc_html( $feature->description() ); ?></td>
						<td><?php echo wp_kses_post( self::badge( $feature->is_enabled() ) ); ?></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
			<p><a class="button button-primary" href="<?php echo esc_url( self::url( SettingsPage::SLUG ) ); ?>"><?php esc_html_e( 'Change settings', '007aj-security-scanner-firewall' ); ?></a></p>
		</div>
		<?php
	}
}

<?php
/**
 * Admin menu and Dashboard screen for 007AJ Security Scanner & Firewall (Lite v1.0.0).
 *
 * @package AjSec
 */

namespace AjSec\Admin;

use AjSec\Features\LoginLockout;
use AjSec\Features\MalwareLite;
use AjSec\Features\SecurityScoreLite;
use AjSec\Plugin;
use AjSec\Stats;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lite Admin menu & Dashboard.
 */
final class Menu {

	const SLUG = 'ajsec-dashboard';

	/**
	 * Dashboard hook suffix.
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
	 * Register menus.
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
		add_submenu_page( self::SLUG, __( 'Malware Scan', '007aj-security-scanner-firewall' ), __( 'Malware Scan', '007aj-security-scanner-firewall' ), $cap, MalwareLitePage::SLUG, array( MalwareLitePage::class, 'render' ) );
		add_submenu_page( self::SLUG, __( 'Integrity Scan', '007aj-security-scanner-firewall' ), __( 'Integrity Scan', '007aj-security-scanner-firewall' ), $cap, ScanPage::SLUG, array( ScanPage::class, 'render' ) );
		add_submenu_page( self::SLUG, __( 'Activity Log', '007aj-security-scanner-firewall' ), __( 'Activity Log', '007aj-security-scanner-firewall' ), $cap, LogPage::SLUG, array( LogPage::class, 'render' ) );
		add_submenu_page( self::SLUG, __( 'Settings', '007aj-security-scanner-firewall' ), __( 'Settings', '007aj-security-scanner-firewall' ), $cap, SettingsPage::SLUG, array( SettingsPage::class, 'render' ) );
		add_submenu_page( self::SLUG, __( 'Full Version', '007aj-security-scanner-firewall' ), __( 'Full Version', '007aj-security-scanner-firewall' ), $cap, UpgradePage::SLUG, array( UpgradePage::class, 'render' ) );
	}

	/**
	 * Hook suffix.
	 *
	 * @return string
	 */
	public static function hook() {
		return self::$hook;
	}

	/**
	 * URL helper.
	 *
	 * @param string $slug Slug.
	 * @param array  $args Query args.
	 * @return string
	 */
	public static function url( $slug = self::SLUG, $args = array() ) {
		return add_query_arg( array_merge( array( 'page' => $slug ), $args ), admin_url( 'admin.php' ) );
	}

	/**
	 * Enforce manage_options.
	 */
	public static function guard() {
		if ( ! current_user_can( Plugin::capability() ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to access this page.', '007aj-security-scanner-firewall' ), 403 );
		}
	}

	/**
	 * Badge helper.
	 *
	 * @param bool $on Enabled state.
	 * @return string
	 */
	public static function badge( $on ) {
		return $on
			? '<span class="ajsec-badge ajsec-badge-on">' . esc_html__( 'On', '007aj-security-scanner-firewall' ) . '</span>'
			: '<span class="ajsec-badge ajsec-badge-off">' . esc_html__( 'Off', '007aj-security-scanner-firewall' ) . '</span>';
	}

	/**
	 * Render Dashboard.
	 */
	public static function render() {
		self::guard();
		$score   = SecurityScoreLite::calculate();
		$stats   = Stats::today();
		$locks   = LoginLockout::locks();
		$malware = MalwareLite::last();
		$s_val   = $score['score'];
		$pct     = null === $s_val ? 0 : max( 0, min( 100, (int) $s_val ) );
		$color   = null === $s_val ? '#64748b' : ( $pct >= 80 ? '#10b981' : ( $pct >= 60 ? '#f59e0b' : '#ef4444' ) );
		$circ    = 2 * M_PI * 44;
		$offset  = $circ * ( 1 - ( $pct / 100 ) );
		?>
		<div class="wrap ajsec-wrap">
			<div class="ajsec-hero">
				<div>
					<h1><?php esc_html_e( '007AJ Security Scanner & Firewall', '007aj-security-scanner-firewall' ); ?> <span class="ajsec-ver">v<?php echo esc_html( AJSEC_VERSION ); ?></span></h1>
					<p><?php esc_html_e( 'Self-hosted login lockout, honeypot, essential firewall, core integrity & basic malware scanning, security headers, and activity log.', '007aj-security-scanner-firewall' ); ?></p>
					<div class="ajsec-hero-actions">
						<a class="button button-primary" href="<?php echo esc_url( self::url( MalwareLitePage::SLUG ) ); ?>"><?php esc_html_e( 'Run Basic Malware Scan', '007aj-security-scanner-firewall' ); ?></a>
						<a class="button" href="<?php echo esc_url( self::url( SettingsPage::SLUG ) ); ?>"><?php esc_html_e( 'Settings', '007aj-security-scanner-firewall' ); ?></a>
						<a class="button" href="<?php echo esc_url( self::url( UpgradePage::SLUG ) ); ?>"><?php esc_html_e( 'Compare Free vs Full', '007aj-security-scanner-firewall' ); ?></a>
					</div>
				</div>
				<div>
					<svg viewBox="0 0 100 100" width="98" height="98" aria-label="<?php esc_attr_e( 'Security Score', '007aj-security-scanner-firewall' ); ?>">
						<circle cx="50" cy="50" r="44" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="8"></circle>
						<circle cx="50" cy="50" r="44" fill="none" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="8" stroke-linecap="round" stroke-dasharray="<?php echo esc_attr( number_format( $circ, 2, '.', '' ) ); ?>" stroke-dashoffset="<?php echo esc_attr( number_format( $offset, 2, '.', '' ) ); ?>" transform="rotate(-90 50 50)"></circle>
						<text x="50" y="48" text-anchor="middle" fill="#fff" font-size="22" font-weight="700"><?php echo esc_html( null === $s_val ? '—' : (string) $s_val ); ?></text>
						<text x="50" y="65" text-anchor="middle" fill="#cbd5e1" font-size="11"><?php echo esc_html( null === $s_val ? 'N/A' : sprintf( 'GRADE %s', $score['grade'] ) ); ?></text>
					</svg>
				</div>
			</div>

			<?php if ( '' !== $score['reason'] ) : ?>
				<div class="notice notice-error"><p><?php echo esc_html( $score['reason'] ); ?></p></div>
			<?php endif; ?>

			<div class="ajsec-kpi-grid">
				<div class="ajsec-kpi"><span class="ajsec-kpi-num"><?php echo esc_html( (string) $stats['waf_blocks'] ); ?></span><span class="ajsec-kpi-lbl"><?php esc_html_e( 'Firewall Blocks Today', '007aj-security-scanner-firewall' ); ?></span></div>
				<div class="ajsec-kpi"><span class="ajsec-kpi-num"><?php echo esc_html( (string) $stats['failed_logins'] ); ?></span><span class="ajsec-kpi-lbl"><?php esc_html_e( 'Failed Logins Today', '007aj-security-scanner-firewall' ); ?></span></div>
				<div class="ajsec-kpi"><span class="ajsec-kpi-num"><?php echo esc_html( (string) count( $locks ) ); ?></span><span class="ajsec-kpi-lbl"><?php esc_html_e( 'Active Lockouts', '007aj-security-scanner-firewall' ); ?></span></div>
			</div>

			<div class="ajsec-panel">
				<h2><?php esc_html_e( 'Modules', '007aj-security-scanner-firewall' ); ?></h2>
				<div class="ajsec-table-wrap">
					<table class="widefat striped ajsec-table">
						<thead><tr><th><?php esc_html_e( 'Module', '007aj-security-scanner-firewall' ); ?></th><th><?php esc_html_e( 'Status', '007aj-security-scanner-firewall' ); ?></th><th><?php esc_html_e( 'Description', '007aj-security-scanner-firewall' ); ?></th></tr></thead>
						<tbody>
							<?php foreach ( Plugin::features() as $feature ) : ?>
								<tr>
									<td><strong><?php echo esc_html( $feature->label() ); ?></strong></td>
									<td><?php echo wp_kses_post( self::badge( $feature->is_enabled() ) ); ?></td>
									<td><?php echo esc_html( $feature->description() ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>

			<?php if ( ! empty( $malware['label'] ) ) : ?>
				<div class="ajsec-panel">
					<h2><?php esc_html_e( 'Latest Basic Malware Scan', '007aj-security-scanner-firewall' ); ?></h2>
					<p><strong><?php echo esc_html( $malware['label'] ); ?></strong> — <?php echo esc_html( sprintf( 'Checked: %d, Failed: %d', (int) $malware['checked'], (int) $malware['failed'] ) ); ?></p>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}

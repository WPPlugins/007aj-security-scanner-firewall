<?php
/**
 * Integrity scan screen.
 *
 * @package AjSec
 */

namespace AjSec\Admin;

use AjSec\Features\IntegrityScan;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Integrity scan screen.
 */
final class ScanPage {

	const SLUG = 'ajsec-scan';

	/**
	 * Render.
	 */
	public static function render() {
		Menu::guard();
		$scan = IntegrityScan::last();
		?>
		<div class="wrap ajsec-wrap">
			<h1><?php esc_html_e( 'Integrity scan', '007aj-security-scanner-firewall' ); ?></h1>
			<?php Menu::messages(); ?>
			<p class="ajsec-intro"><?php esc_html_e( 'Compares the WordPress core files on this server with the official checksums published by WordPress.org, and looks for files in wp-admin, wp-includes and the site root that are not part of WordPress. The scan only reports; it never changes or deletes files. Plugins, themes and uploads are not checked.', '007aj-security-scanner-firewall' ); ?></p>
			<p class="description"><?php esc_html_e( 'Running a scan sends your WordPress version and language to api.wordpress.org to download the checksum list. Nothing else is sent.', '007aj-security-scanner-firewall' ); ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="<?php echo esc_attr( IntegrityScan::ACTION ); ?>" />
				<?php wp_nonce_field( IntegrityScan::ACTION ); ?>
				<?php submit_button( __( 'Run scan now', '007aj-security-scanner-firewall' ), 'primary', 'submit', false ); ?>
			</form>

			<?php if ( ! $scan ) : ?>
				<p><?php esc_html_e( 'No scan has been run yet.', '007aj-security-scanner-firewall' ); ?></p>
			<?php else : ?>
				<h2><?php esc_html_e( 'Last result', '007aj-security-scanner-firewall' ); ?></h2>
				<p>
					<?php
					/* translators: 1: date and time, 2: WordPress version, 3: locale, 4: seconds taken. */
					echo esc_html( sprintf( __( 'Run %1$s · WordPress %2$s (%3$s) · %4$s s', '007aj-security-scanner-firewall' ), Menu::time( $scan['time'] ), $scan['version'], $scan['locale'], isset( $scan['seconds'] ) ? $scan['seconds'] : '-' ) );
					?>
				</p>
				<?php if ( ! empty( $scan['error'] ) ) : ?>
					<div class="notice notice-error inline"><p><?php echo esc_html( $scan['error'] ); ?></p></div>
				<?php else : ?>
					<p>
						<?php
						/* translators: 1: files checked, 2: modified, 3: missing, 4: unknown. */
						echo esc_html( sprintf( __( '%1$d core files checked: %2$d modified, %3$d missing, %4$d unknown.', '007aj-security-scanner-firewall' ), $scan['checked'], $scan['counts']['modified'], $scan['counts']['missing'], $scan['counts']['unknown'] ) );
						?>
					</p>
					<?php if ( ! empty( $scan['truncated'] ) ) : ?>
						<p class="description"><?php esc_html_e( 'Long lists are shortened to the first 200 entries.', '007aj-security-scanner-firewall' ); ?></p>
					<?php endif; ?>
					<?php
					$lists = array(
						'modified' => array( __( 'Modified core files', '007aj-security-scanner-firewall' ), __( 'These files differ from the official copy. Unless you changed them on purpose, reinstall WordPress from Dashboard > Updates ("Re-install version") and review the site.', '007aj-security-scanner-firewall' ) ),
						'missing'  => array( __( 'Missing core files', '007aj-security-scanner-firewall' ), __( 'These official files are not on the server. Reinstalling WordPress restores them.', '007aj-security-scanner-firewall' ) ),
						'unknown'  => array( __( 'Unknown files', '007aj-security-scanner-firewall' ), __( 'These files are not part of WordPress. Some are harmless (for example, left over from an older version or added by your host); unexpected PHP files deserve a closer look.', '007aj-security-scanner-firewall' ) ),
					);
					foreach ( $lists as $key => $text ) :
						if ( empty( $scan[ $key ] ) ) {
							continue;
						}
						?>
						<h3><?php echo esc_html( $text[0] . ' (' . number_format_i18n( (int) $scan['counts'][ $key ] ) . ')' ); ?></h3>
						<p class="description"><?php echo esc_html( $text[1] ); ?></p>
						<ul class="ajsec-files">
							<?php foreach ( $scan[ $key ] as $file ) : ?>
								<li><code><?php echo esc_html( $file ); ?></code></li>
							<?php endforeach; ?>
						</ul>
					<?php endforeach; ?>
					<?php if ( 0 === (int) $scan['counts']['modified'] + (int) $scan['counts']['missing'] + (int) $scan['counts']['unknown'] ) : ?>
						<div class="notice notice-success inline"><p><?php esc_html_e( 'All core files match the official checksums and no unknown files were found.', '007aj-security-scanner-firewall' ); ?></p></div>
					<?php endif; ?>
				<?php endif; ?>
			<?php endif; ?>
		</div>
		<?php
	}
}

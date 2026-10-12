<?php
/**
 * Activity log screen.
 *
 * @package AjSec
 */

namespace AjSec\Admin;

use AjSec\Log;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Activity log screen.
 */
final class LogPage {

	const SLUG     = 'ajsec-log';
	const PER_PAGE = 50;

	/**
	 * Render.
	 */
	public static function render() {
		Menu::guard();
		$labels = Log::event_labels();
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only list filters.
		$event = isset( $_GET['event'] ) ? sanitize_key( wp_unslash( $_GET['event'] ) ) : '';
		$paged = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
		// phpcs:enable
		if ( ! isset( $labels[ $event ] ) ) {
			$event = '';
		}
		$total = Log::count( $event );
		$pages = max( 1, (int) ceil( $total / self::PER_PAGE ) );
		$paged = min( $paged, $pages );
		$rows  = Log::rows( self::PER_PAGE, $paged, $event );
		?>
		<div class="wrap ajsec-wrap">
			<h1><?php esc_html_e( 'Activity log', '007aj-security-scanner-firewall' ); ?></h1>
			<?php Menu::messages(); ?>
			<?php if ( ! Log::enabled() ) : ?>
				<div class="notice notice-info inline"><p>
					<?php esc_html_e( 'The activity log is off, so no new entries are recorded.', '007aj-security-scanner-firewall' ); ?>
					<a href="<?php echo esc_url( Menu::url( SettingsPage::SLUG ) ); ?>"><?php esc_html_e( 'Turn it on in Settings', '007aj-security-scanner-firewall' ); ?></a>
				</p></div>
			<?php endif; ?>

			<form method="get" class="ajsec-log-filter">
				<input type="hidden" name="page" value="<?php echo esc_attr( self::SLUG ); ?>" />
				<label for="ajsec-event" class="screen-reader-text"><?php esc_html_e( 'Event', '007aj-security-scanner-firewall' ); ?></label>
				<select id="ajsec-event" name="event">
					<option value=""><?php esc_html_e( 'All events', '007aj-security-scanner-firewall' ); ?></option>
					<?php foreach ( $labels as $key => $label ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $event, $key ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
				<?php submit_button( __( 'Filter', '007aj-security-scanner-firewall' ), 'secondary', '', false ); ?>
				<span class="ajsec-count">
					<?php
					/* translators: %s: number of entries. */
					echo esc_html( sprintf( _n( '%s entry', '%s entries', $total, '007aj-security-scanner-firewall' ), number_format_i18n( $total ) ) );
					?>
				</span>
			</form>

			<table class="widefat striped ajsec-table">
				<thead><tr>
					<th scope="col"><?php esc_html_e( 'Time', '007aj-security-scanner-firewall' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Event', '007aj-security-scanner-firewall' ); ?></th>
					<th scope="col"><?php esc_html_e( 'User', '007aj-security-scanner-firewall' ); ?></th>
					<th scope="col"><?php esc_html_e( 'IP address', '007aj-security-scanner-firewall' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Detail', '007aj-security-scanner-firewall' ); ?></th>
				</tr></thead>
				<tbody>
				<?php if ( ! $rows ) : ?>
					<tr><td colspan="5"><?php esc_html_e( 'No entries.', '007aj-security-scanner-firewall' ); ?></td></tr>
				<?php endif; ?>
				<?php foreach ( $rows as $row ) : ?>
					<tr>
						<td><?php echo esc_html( get_date_from_gmt( $row['created_at'], get_option( 'date_format' ) . ' ' . get_option( 'time_format' ) ) ); ?></td>
						<td><span class="ajsec-event ajsec-event-<?php echo esc_attr( $row['event'] ); ?>"><?php echo esc_html( isset( $labels[ $row['event'] ] ) ? $labels[ $row['event'] ] : $row['event'] ); ?></span></td>
						<td><?php echo esc_html( '' !== $row['username'] ? $row['username'] : ( (int) $row['user_id'] ? '#' . (int) $row['user_id'] : '' ) ); ?></td>
						<td><code><?php echo esc_html( $row['ip'] ); ?></code></td>
						<td><?php echo esc_html( $row['detail'] ); ?></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>

			<?php if ( $pages > 1 ) : ?>
				<div class="tablenav"><div class="tablenav-pages">
					<?php
					echo wp_kses_post(
						paginate_links(
							array(
								'base'    => add_query_arg( 'paged', '%#%' ),
								'format'  => '',
								'current' => $paged,
								'total'   => $pages,
							)
						)
					);
					?>
				</div></div>
			<?php endif; ?>

			<?php if ( $total > 0 ) : ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="ajsec-clear-log">
					<input type="hidden" name="action" value="<?php echo esc_attr( Actions::CLEAR_LOG ); ?>" />
					<?php wp_nonce_field( Actions::CLEAR_LOG ); ?>
					<button type="submit" class="button ajsec-confirm" data-confirm="<?php esc_attr_e( 'Delete every entry in the activity log?', '007aj-security-scanner-firewall' ); ?>"><?php esc_html_e( 'Clear log', '007aj-security-scanner-firewall' ); ?></button>
				</form>
			<?php endif; ?>
		</div>
		<?php
	}
}

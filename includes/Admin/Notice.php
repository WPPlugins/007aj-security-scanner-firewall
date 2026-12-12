<?php
/**
 * The only promotion in this plugin: one plugin-row link and one dismissible notice on the
 * plugin's own Dashboard. Nothing is disabled or limited, and no remote requests are made.
 *
 * @package AjSec
 */

namespace AjSec\Admin;

use AjSec\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Suite notice and plugin-row link.
 */
final class Notice {

	const URL    = 'https://007aj.dev/downloads/007aj-security-scanner-firewall-suite/?utm_source=wporg&utm_medium=plugin&utm_campaign=007aj-security-scanner-firewall-suite';
	const META   = 'ajsec_notice_dismissed';
	const ACTION = 'ajsec_dismiss_notice';

	/**
	 * Hooks.
	 */
	public static function init() {
		add_filter( 'plugin_action_links_' . plugin_basename( AJSEC_FILE ), array( __CLASS__, 'row_link' ) );
		add_action( 'ajsec_dashboard_notices', array( __CLASS__, 'render' ) );
		add_action( 'admin_post_' . self::ACTION, array( __CLASS__, 'dismiss' ) );
	}

	/**
	 * Plugin-row link.
	 *
	 * @param array $links Existing links.
	 * @return array
	 */
	public static function row_link( $links ) {
		$links[] = '<a href="' . esc_url( self::URL ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Upgrade to Pro', '007aj-security-scanner-firewall' ) . '</a>';
		return $links;
	}

	/**
	 * Render the notice until the current user dismisses it.
	 */
	public static function render() {
		if ( ! current_user_can( Plugin::capability() ) || get_user_meta( get_current_user_id(), self::META, true ) ) {
			return;
		}
		$dismiss = wp_nonce_url( add_query_arg( 'action', self::ACTION, admin_url( 'admin-post.php' ) ), self::ACTION );
		echo '<div class="notice notice-info ajsec-suite-notice"><p>'
			. esc_html__( 'Want more protection? Upgrade to Pro: 007AJ Security Scanner & Firewall Suite is a separate paid plugin from 007AJ. This free plugin stays fully usable on its own.', '007aj-security-scanner-firewall' )
			. ' <a href="' . esc_url( self::URL ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Upgrade to Pro', '007aj-security-scanner-firewall' ) . '</a>'
			. ' &middot; <a href="' . esc_url( $dismiss ) . '">' . esc_html__( 'Dismiss', '007aj-security-scanner-firewall' ) . '</a>'
			. '</p></div>';
	}

	/**
	 * Remember the dismissal for this user.
	 */
	public static function dismiss() {
		if ( ! current_user_can( Plugin::capability() ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', '007aj-security-scanner-firewall' ), 403 );
		}
		check_admin_referer( self::ACTION );
		update_user_meta( get_current_user_id(), self::META, 1 );
		$back = wp_get_referer();
		wp_safe_redirect( $back ? $back : admin_url( 'admin.php?page=' . Menu::SLUG ) );
		exit;
	}
}

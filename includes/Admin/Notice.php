<?php
/**
 * WordPress.org-compliant promotion link: a single "Get Full Version" action link on the
 * Plugins screen pointing to 007aj.dev. Zero site-wide banners, zero pop-ups, zero locked features.
 *
 * @package AjSec
 */

namespace AjSec\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Full version link helper.
 */
final class Notice {

	const URL = 'https://007aj.dev/downloads/007aj-security-scanner-firewall-suite/?utm_source=wporg&utm_medium=plugin&utm_campaign=lite-v1';

	/**
	 * Hooks.
	 */
	public static function init() {
		add_filter( 'plugin_action_links_' . plugin_basename( AJSEC_FILE ), array( __CLASS__, 'row_link' ) );
	}

	/**
	 * Single clean action link on the Plugins list.
	 *
	 * @param array $links Existing links.
	 * @return array
	 */
	public static function row_link( $links ) {
		$links[] = '<a href="' . esc_url( self::URL ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Get Full Version', '007aj-security-scanner-firewall' ) . '</a>';
		return $links;
	}
}

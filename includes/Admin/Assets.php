<?php
/**
 * Admin CSS and JS, enqueued on the plugin's own screens only.
 *
 * @package AjSec
 */

namespace AjSec\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin assets.
 */
final class Assets {

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
	}

	/**
	 * Enqueue on this plugin's own screens only (their hook suffixes contain "ajsec-").
	 *
	 * @param string $hook_suffix Current admin screen.
	 */
	public static function enqueue( $hook_suffix ) {
		if ( ! is_string( $hook_suffix ) || false === strpos( $hook_suffix, 'ajsec-' ) ) {
			return;
		}
		wp_enqueue_style( 'ajsec-admin', AJSEC_URL . 'assets/css/admin.css', array(), AJSEC_VERSION );
		wp_enqueue_script( 'ajsec-admin', AJSEC_URL . 'assets/js/admin.js', array(), AJSEC_VERSION, true );
	}
}

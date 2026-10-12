<?php
/**
 * Activation, deactivation and schema updates.
 *
 * @package AjSec
 */

namespace AjSec;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Activation tasks.
 */
final class Activator {

	/**
	 * Runs on activation. Seeds default settings without overwriting saved ones and creates the
	 * log table. On a network activation the table for each other site is created on its first load.
	 */
	public static function activate() {
		if ( false === get_option( Settings::OPTION, false ) ) {
			add_option( Settings::OPTION, Settings::defaults(), '', false );
		}
		Log::install();
		update_option( 'ajsec_version', AJSEC_VERSION, false );
	}

	/**
	 * Create or update the table when the stored schema version is behind (plugin updates do not
	 * run the activation hook).
	 */
	public static function maybe_update_schema() {
		if ( get_option( 'ajsec_db_version' ) !== Log::DB_VERSION ) {
			Log::install();
		}
		if ( get_option( 'ajsec_version' ) !== AJSEC_VERSION ) {
			update_option( 'ajsec_version', AJSEC_VERSION, false );
		}
	}

	/**
	 * Runs on deactivation. Data is kept. Active lockouts are cleared so nobody stays locked out
	 * by a plugin that is no longer running. This plugin schedules no cron events.
	 */
	public static function deactivate() {
		delete_option( 'ajsec_lockouts' );
	}
}

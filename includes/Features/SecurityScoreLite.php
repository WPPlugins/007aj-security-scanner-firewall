<?php
/**
 * Security Score (0-100) calculator for 007AJ Security Scanner & Firewall (Lite).
 *
 * @package AjSec
 */

namespace AjSec\Features;

use AjSec\Settings;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lite Security Score.
 */
final class SecurityScoreLite {

	/**
	 * Calculate score (returns null if last basic malware scan failed completely).
	 *
	 * @return array
	 */
	public static function calculate() {
		$last = MalwareLite::last();
		if ( isset( $last['status'] ) && 'failed' === $last['status'] ) {
			return array(
				'score'  => null,
				'grade'  => 'N/A',
				'reason' => __( 'Latest basic malware scan failed — score withheld until a scan completes.', '007aj-security-scanner-firewall' ),
				'checks' => self::checks(),
			);
		}
		$checks = self::checks();
		$earned = 0;
		$total  = 0;
		foreach ( $checks as $c ) {
			$total += $c['weight'];
			if ( 'pass' === $c['status'] ) {
				$earned += $c['weight'];
			} elseif ( 'warn' === $c['status'] ) {
				$earned += (int) floor( $c['weight'] / 2 );
			}
		}
		$score = $total > 0 ? (int) round( ( $earned / $total ) * 100 ) : 0;
		$grade = $score >= 90 ? 'A' : ( $score >= 80 ? 'B' : ( $score >= 65 ? 'C' : ( $score >= 50 ? 'D' : 'F' ) ) );
		return array(
			'score'  => $score,
			'grade'  => $grade,
			'reason' => '',
			'checks' => $checks,
		);
	}

	/**
	 * Weighted audit checks.
	 *
	 * @return array
	 */
	public static function checks() {
		$ssl = is_ssl() || 0 === strpos( home_url(), 'https://' );
		return array(
			array( 'label' => 'Essential Firewall', 'weight' => 20, 'status' => Settings::get( 'waf_lite' ) ? 'pass' : 'fail' ),
			array( 'label' => 'Login Brute-Force Lockout', 'weight' => 20, 'status' => Settings::get( 'login_lockout' ) ? 'pass' : 'fail' ),
			array( 'label' => 'Login Honeypot Field', 'weight' => 10, 'status' => Settings::get( 'login_honeypot' ) ? 'pass' : 'warn' ),
			array( 'label' => 'Disable XML-RPC', 'weight' => 10, 'status' => Settings::get( 'waf_xmlrpc_off' ) ? 'pass' : 'warn' ),
			array( 'label' => 'Basic Security Headers', 'weight' => 10, 'status' => Settings::get( 'harden_headers' ) ? 'pass' : 'warn' ),
			array( 'label' => 'Disable File Editor', 'weight' => 10, 'status' => ( Settings::get( 'harden_file_edit' ) || ( defined( 'DISALLOW_FILE_EDIT' ) && DISALLOW_FILE_EDIT ) ) ? 'pass' : 'warn' ),
			array( 'label' => 'HTTPS / TLS Active', 'weight' => 10, 'status' => $ssl ? 'pass' : 'fail' ),
			array( 'label' => 'Supported PHP Version', 'weight' => 10, 'status' => version_compare( PHP_VERSION, '8.1', '>=' ) ? 'pass' : 'warn' ),
		);
	}
}

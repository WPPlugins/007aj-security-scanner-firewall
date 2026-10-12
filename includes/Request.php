<?php
/**
 * Request helpers.
 *
 * @package AjSec
 */

namespace AjSec;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Request helpers.
 */
final class Request {

	/**
	 * Visitor IP for security decisions.
	 *
	 * Uses REMOTE_ADDR only. Forwarded headers (X-Forwarded-For, Client-IP and similar) are set by
	 * the client and can be forged, so they are never trusted here.
	 *
	 * @return string Valid IP address, or an empty string.
	 */
	public static function ip() {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		return filter_var( $ip, FILTER_VALIDATE_IP ) ? $ip : '';
	}

	/**
	 * Request method in upper case.
	 *
	 * @return string
	 */
	public static function method() {
		return isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_key( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : 'GET';
	}

	/**
	 * Request path (no query string), for logging. Truncated to 200 characters.
	 *
	 * @return string
	 */
	public static function path() {
		$uri  = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
		$path = (string) wp_parse_url( $uri, PHP_URL_PATH );
		return Log::text( $path, 200 );
	}

	/**
	 * Short, non-reversible key for an IP, used in transient names.
	 *
	 * @param string $ip IP address.
	 * @return string
	 */
	public static function ip_key( $ip ) {
		return substr( md5( wp_salt( 'nonce' ) . '|' . $ip ), 0, 20 );
	}
}

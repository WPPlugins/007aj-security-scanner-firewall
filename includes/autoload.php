<?php
/**
 * Class map autoloader for the AjSec namespace.
 *
 * @package AjSec
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

spl_autoload_register(
	static function ( $class_name ) {
		static $map = array(
			'AjSec\Plugin'                      => 'Plugin.php',
			'AjSec\Activator'                   => 'Activator.php',
			'AjSec\Settings'                    => 'Settings.php',
			'AjSec\Privacy'                     => 'Privacy.php',
			'AjSec\Request'                     => 'Request.php',
			'AjSec\Stats'                       => 'Stats.php',
			'AjSec\Log'                         => 'Log.php',
			'AjSec\Waf\Rules'                  => 'Waf/Rules.php',
			'AjSec\Integrity\Scanner'          => 'Integrity/Scanner.php',
			'AjSec\Admin\SettingsPage'         => 'Admin/SettingsPage.php',
			'AjSec\Admin\ScanPage'             => 'Admin/ScanPage.php',
			'AjSec\Admin\MalwareLitePage'      => 'Admin/MalwareLitePage.php',
			'AjSec\Admin\LogPage'              => 'Admin/LogPage.php',
			'AjSec\Admin\UpgradePage'          => 'Admin/UpgradePage.php',
			'AjSec\Admin\Actions'              => 'Admin/Actions.php',
			'AjSec\Admin\Menu'                 => 'Admin/Menu.php',
			'AjSec\Admin\Assets'               => 'Admin/Assets.php',
			'AjSec\Admin\Notice'               => 'Admin/Notice.php',
			'AjSec\Features\Feature'           => 'Features/Feature.php',
			'AjSec\Features\LoginLockout'      => 'Features/LoginLockout.php',
			'AjSec\Features\WafLite'           => 'Features/WafLite.php',
			'AjSec\Features\IntegrityScan'     => 'Features/IntegrityScan.php',
			'AjSec\Features\MalwareLite'       => 'Features/MalwareLite.php',
			'AjSec\Features\SecurityScoreLite' => 'Features/SecurityScoreLite.php',
			'AjSec\Features\Hardening'         => 'Features/Hardening.php',
			'AjSec\Features\ActivityLog'       => 'Features/ActivityLog.php',
		);
		if ( isset( $map[ $class_name ] ) ) {
			require_once __DIR__ . '/' . $map[ $class_name ];
		}
	}
);

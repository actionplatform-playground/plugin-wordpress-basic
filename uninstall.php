<?php
/**
 * Removes the plugin's options on uninstall.
 *
 * @package Plugin_Wordpress_Basic
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

require_once __DIR__ . '/includes/class-plugin-wordpress-basic-settings.php';

( new Plugin_Wordpress_Basic_Settings() )->delete();

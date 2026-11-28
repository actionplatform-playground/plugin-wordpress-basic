<?php
/**
 * Plugin Name:       plugin-wordpress-basic
 * Plugin URI:        https://github.com/actionplatform-playground/plugin-wordpress-basic
 * Description:
 * Version:           0.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.2
 * Author:            actionplatform-playground
 * License:           GPL-2.0-or-later
 * Text Domain:       plugin-wordpress-basic
 *
 * @package Plugin_Wordpress_Basic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PLUGIN_WORDPRESS_BASIC_VERSION', '0.0.0' );
define( 'PLUGIN_WORDPRESS_BASIC_FILE', __FILE__ );

require_once __DIR__ . '/includes/class-plugin-wordpress-basic-settings.php';
require_once __DIR__ . '/includes/class-plugin-wordpress-basic.php';

( new Plugin_Wordpress_Basic( new Plugin_Wordpress_Basic_Settings() ) )->register();

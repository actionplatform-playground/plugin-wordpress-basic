<?php
/**
 * PHPUnit bootstrap.
 *
 * @package Plugin_Wordpress_Basic
 */

define( 'ABSPATH', __DIR__ . '/' );

require_once dirname( __DIR__ ) . '/vendor/autoload.php';
require_once dirname( __DIR__ ) . '/includes/class-plugin-wordpress-basic-settings.php';
require_once dirname( __DIR__ ) . '/includes/class-plugin-wordpress-basic.php';

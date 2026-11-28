<?php
/**
 * Plugin entry class.
 *
 * @package Plugin_Wordpress_Basic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Wires the plugin into WordPress.
 */
class Plugin_Wordpress_Basic {

	public const SHORTCODE = 'plugin_wordpress_basic_greeting';

	/**
	 * Settings page and option.
	 *
	 * @var Plugin_Wordpress_Basic_Settings
	 */
	private Plugin_Wordpress_Basic_Settings $settings;

	/**
	 * Constructor.
	 *
	 * @param Plugin_Wordpress_Basic_Settings $settings Settings page and option.
	 */
	public function __construct( Plugin_Wordpress_Basic_Settings $settings ) {
		$this->settings = $settings;
	}

	/**
	 * Hooks into WordPress.
	 */
	public function register(): void {
		add_action( 'admin_menu', array( $this->settings, 'add_page' ) );
		add_action( 'admin_init', array( $this->settings, 'register' ) );
		add_shortcode( self::SHORTCODE, array( $this, 'render_greeting' ) );
	}

	/**
	 * Shortcode output.
	 */
	public function render_greeting(): string {
		return esc_html( $this->settings->greeting() );
	}
}

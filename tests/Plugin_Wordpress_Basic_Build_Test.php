<?php
/**
 * Build script tests.
 *
 * @package Plugin_Wordpress_Basic
 */

use PHPUnit\Framework\TestCase;

/**
 * The distributable zip.
 */
final class Plugin_Wordpress_Basic_Build_Test extends TestCase {

	/**
	 * Output directory.
	 *
	 * @var string
	 */
	private string $out;

	protected function setUp(): void {
		parent::setUp();
		$this->out = sys_get_temp_dir() . '/plugin-wordpress-basic-build-' . uniqid();
	}

	protected function tearDown(): void {
		$files = glob( $this->out . '/*' );
		foreach ( false === $files ? array() : $files as $file ) {
			unlink( $file );
		}
		if ( is_dir( $this->out ) ) {
			rmdir( $this->out );
		}
		parent::tearDown();
	}

	public function test_build_writes_a_zip_with_the_plugin_files(): void {
		$root = dirname( __DIR__ );
		exec( 'php ' . escapeshellarg( $root . '/scripts/build.php' ) . ' ' . escapeshellarg( $this->out ), $lines, $code );

		$this->assertSame( 0, $code );

		$version = trim( (string) file_get_contents( $root . '/LAST_VERSION' ) );
		$zip     = new ZipArchive();
		$this->assertTrue( $zip->open( $this->out . '/plugin-wordpress-basic-' . $version . '.zip' ) );

		$main = (string) $zip->getFromName( 'plugin-wordpress-basic/plugin-wordpress-basic.php' );
		$this->assertStringContainsString( 'Version:           ' . $version, $main );
		$this->assertStringContainsString( "'PLUGIN_WORDPRESS_BASIC_VERSION', '" . $version . "'", $main );

		$this->assertNotFalse( $zip->locateName( 'plugin-wordpress-basic/includes/class-plugin-wordpress-basic.php' ) );
		$this->assertNotFalse( $zip->locateName( 'plugin-wordpress-basic/uninstall.php' ) );
		$this->assertNotFalse( $zip->locateName( 'plugin-wordpress-basic/readme.txt' ) );
		$this->assertFalse( $zip->locateName( 'plugin-wordpress-basic/tests/bootstrap.php' ) );
		$this->assertFalse( $zip->locateName( 'plugin-wordpress-basic/composer.json' ) );
		$zip->close();
	}
}

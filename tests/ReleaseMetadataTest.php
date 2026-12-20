<?php
/**
 * Every place that states the version or requirements agrees.
 *
 * @package BristleconeAdminStyles
 */

declare(strict_types=1);

namespace Bristlecone\AdminStyles\Tests;

use PHPUnit\Framework\TestCase;

final class ReleaseMetadataTest extends TestCase {

	private static function read( string $file ): string {
		return (string) file_get_contents( dirname( __DIR__ ) . '/' . $file );
	}

	private static function header( string $name ): string {
		preg_match( '/^ \* ' . preg_quote( $name, '/' ) . ':\s*(.+)$/m', self::read( 'bristlecone-admin-styles.php' ), $match );
		return trim( $match[1] ?? '' );
	}

	private static function readme_field( string $name ): string {
		preg_match( '/^' . preg_quote( $name, '/' ) . ':\s*(.+)$/m', self::read( 'readme.txt' ), $match );
		return trim( $match[1] ?? '' );
	}

	public function test_version_matches_everywhere(): void {
		$version = self::header( 'Version' );
		$this->assertMatchesRegularExpression( '/^\d+\.\d+\.\d+$/', $version );

		$this->assertStringContainsString( "define( 'BRISTLECONE_ADMIN_STYLES_VERSION', '" . $version . "' );", self::read( 'bristlecone-admin-styles.php' ) );
		$this->assertSame( $version, self::readme_field( 'Stable tag' ) );

		$readme = self::read( 'readme.txt' );
		$this->assertStringContainsString( "== Changelog ==\n\n= " . $version . " =\n", $readme, 'The changelog starts with this version.' );
		$this->assertStringContainsString( "== Upgrade Notice ==\n\n= " . $version . " =\n", $readme, 'The upgrade notice starts with this version.' );
	}

	public function test_requirements_match_everywhere(): void {
		$php = self::header( 'Requires PHP' );
		$wp  = self::header( 'Requires at least' );

		$this->assertSame( $php, self::readme_field( 'Requires PHP' ) );
		$this->assertSame( $wp, self::readme_field( 'Requires at least' ) );
		$this->assertStringContainsString( '- PHP ' . $php . '+', self::read( 'README.md' ) );
		$this->assertStringContainsString( '- WordPress ' . $wp . '+', self::read( 'README.md' ) );

		$composer = json_decode( self::read( 'composer.json' ), true );
		$this->assertSame( '>=' . $php, $composer['require']['php'] );
		$this->assertSame( $php . '.0', $composer['config']['platform']['php'] );
		$this->assertStringContainsString( '<config name="testVersion" value="' . $php . '-"/>', self::read( 'phpcs.xml.dist' ) );
		$this->assertStringContainsString( '<config name="minimum_wp_version" value="' . $wp . '"/>', self::read( 'phpcs.xml.dist' ) );
		$this->assertStringContainsString( "php: ['" . $php . "'", self::read( '.github/workflows/ci.yml' ), 'CI tests the lowest supported PHP.' );
	}

	public function test_public_text_names_no_old_repository(): void {
		foreach ( array( 'readme.txt', 'README.md', 'bristlecone-admin-styles.php', 'includes/Settings.php' ) as $file ) {
			$text = self::read( $file );
			$this->assertStringNotContainsString( 'Zyniker13', $text, $file );
			$this->assertStringNotContainsString( 'bits-markdown', $text, $file );
			$this->assertStringNotContainsString( 'ticket', $text, $file );
		}
	}
}

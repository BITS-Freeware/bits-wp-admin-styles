<?php
/**
 * Settings sanitization, defaults, and the settings page.
 *
 * @package BristleconeAdminStyles
 */

declare(strict_types=1);

namespace Bristlecone\AdminStyles\Tests;

use Bristlecone\AdminStyles\Fonts;
use Bristlecone\AdminStyles\Settings;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function Bristlecone\AdminStyles\Tests\Support\reset_wp;

final class SettingsTest extends TestCase {

	protected function setUp(): void {
		reset_wp();
	}

	public function test_defaults_are_off_with_the_posts_scope(): void {
		$this->assertSame(
			array(
				'enabled'     => false,
				'font_family' => Fonts::KEY_DEFAULT,
				'scopes'      => array( Settings::SCOPE_EDIT_POST ),
			),
			Settings::instance()->defaults()
		);
	}

	/**
	 * @return array<string, array{mixed}>
	 */
	public static function non_arrays(): array {
		return array(
			'null'   => array( null ),
			'string' => array( 'inter' ),
			'int'    => array( 1 ),
			'false'  => array( false ),
		);
	}

	#[DataProvider( 'non_arrays' )]
	public function test_sanitize_returns_defaults_for_non_arrays( mixed $value ): void {
		$this->assertSame( Settings::instance()->defaults(), Settings::instance()->sanitize( $value ) );
	}

	public function test_sanitize_keeps_allowlisted_values(): void {
		$this->assertSame(
			array(
				'enabled'     => true,
				'font_family' => Fonts::KEY_IBM_PLEX_MONO,
				'scopes'      => array( Settings::SCOPE_EDIT_POST ),
			),
			Settings::instance()->sanitize(
				array(
					'enabled'     => '1',
					'font_family' => Fonts::KEY_IBM_PLEX_MONO,
					'scopes'      => array( Settings::SCOPE_EDIT_POST ),
				)
			)
		);
	}

	/**
	 * @return array<string, array{mixed}>
	 */
	public static function bad_font_families(): array {
		return array(
			'unknown key'    => array( 'comic-sans' ),
			'css injection'  => array( 'inter;}body{display:none' ),
			'stack as value' => array( '"Inter", sans-serif' ),
			'array'          => array( array( 'inter' ) ),
			'int'            => array( 3 ),
			'case variant'   => array( 'Inter' ),
		);
	}

	#[DataProvider( 'bad_font_families' )]
	public function test_sanitize_rejects_unknown_font_families( mixed $family ): void {
		$clean = Settings::instance()->sanitize(
			array(
				'enabled'     => '1',
				'font_family' => $family,
			)
		);

		$this->assertSame( Fonts::KEY_DEFAULT, $clean['font_family'] );
	}

	public function test_sanitize_filters_scopes_to_known_unique_strings(): void {
		$clean = Settings::instance()->sanitize(
			array(
				'scopes' => array( 'dashboard', Settings::SCOPE_EDIT_POST, 7, Settings::SCOPE_EDIT_POST, array( 'x' ) ),
			)
		);

		$this->assertSame( array( Settings::SCOPE_EDIT_POST ), $clean['scopes'] );
	}

	public function test_sanitize_falls_back_to_default_scopes_when_none_are_known(): void {
		$this->assertSame( Settings::default_scopes(), Settings::instance()->sanitize( array( 'scopes' => array( 'dashboard' ) ) )['scopes'] );
		$this->assertSame( Settings::default_scopes(), Settings::instance()->sanitize( array( 'scopes' => 'edit-post' ) )['scopes'] );
	}

	public function test_sanitize_preserves_stored_scopes_when_the_form_omits_them(): void {
		reset_wp( array( 'options' => array( Settings::OPTION => array( 'scopes' => array( Settings::SCOPE_EDIT_POST ) ) ) ) );

		$this->assertSame( array( Settings::SCOPE_EDIT_POST ), Settings::instance()->sanitize( array( 'enabled' => '1' ) )['scopes'] );
	}

	public function test_unchecked_box_disables(): void {
		$this->assertFalse( Settings::instance()->sanitize( array( 'font_family' => Fonts::KEY_INTER ) )['enabled'] );
	}

	public function test_all_sanitizes_a_tampered_stored_option(): void {
		reset_wp(
			array(
				'options' => array(
					Settings::OPTION => array(
						'enabled'     => 1,
						'font_family' => '</style><script>',
						'scopes'      => 'nope',
					),
				),
			)
		);

		$this->assertSame(
			array(
				'enabled'     => true,
				'font_family' => Fonts::KEY_DEFAULT,
				'scopes'      => Settings::default_scopes(),
			),
			Settings::instance()->all()
		);
	}

	public function test_all_returns_defaults_when_the_option_is_missing_or_not_an_array(): void {
		$this->assertSame( Settings::instance()->defaults(), Settings::instance()->all() );

		reset_wp( array( 'options' => array( Settings::OPTION => 'garbage' ) ) );
		$this->assertSame( Settings::instance()->defaults(), Settings::instance()->all() );
	}

	public function test_ensure_defaults_adds_the_option_once(): void {
		Settings::instance()->ensure_defaults();
		$this->assertSame( Settings::instance()->defaults(), $GLOBALS['bas_test']['options'][ Settings::OPTION ] );

		$GLOBALS['bas_test']['options'][ Settings::OPTION ] = array( 'enabled' => true );
		Settings::instance()->ensure_defaults();
		$this->assertSame( array( 'enabled' => true ), $GLOBALS['bas_test']['options'][ Settings::OPTION ] );
	}

	public function test_page_shows_the_settings_saved_notice(): void {
		ob_start();
		Settings::instance()->render_page();
		$html = (string) ob_get_clean();

		$this->assertSame( 1, $GLOBALS['bas_test']['errors_shown'] );
		$this->assertLessThan(
			strpos( $html, '<form' ),
			strpos( $html, 'setting-error-settings_updated' ),
			'The notice prints above the form.'
		);
	}

	public function test_page_renders_nothing_without_the_capability(): void {
		reset_wp( array( 'can' => false ) );

		ob_start();
		Settings::instance()->render_page();
		$this->assertSame( '', ob_get_clean() );
		$this->assertSame( 0, $GLOBALS['bas_test']['errors_shown'] );
	}
}

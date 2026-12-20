<?php
/**
 * The font allowlist.
 *
 * @package BristleconeAdminStyles
 */

declare(strict_types=1);

namespace Bristlecone\AdminStyles\Tests;

use Bristlecone\AdminStyles\Fonts;
use PHPUnit\Framework\TestCase;

final class FontsTest extends TestCase {

	public function test_every_key_has_a_label(): void {
		$this->assertSame( Fonts::keys(), array_keys( Fonts::choices() ) );
	}

	public function test_default_emits_no_override(): void {
		$this->assertFalse( Fonts::applies_override( Fonts::KEY_DEFAULT ) );
		$this->assertSame( '', Fonts::stack( Fonts::KEY_DEFAULT ) );
	}

	public function test_unknown_keys_emit_nothing(): void {
		$this->assertFalse( Fonts::is_known( 'comic-sans' ) );
		$this->assertFalse( Fonts::applies_override( 'comic-sans' ) );
		$this->assertSame( '', Fonts::stack( 'comic-sans' ) );
	}

	public function test_every_override_has_a_safe_stack(): void {
		foreach ( Fonts::keys() as $key ) {
			if ( ! Fonts::applies_override( $key ) ) {
				continue;
			}

			$stack = Fonts::stack( $key );
			$this->assertNotSame( '', $stack, $key );
			$this->assertDoesNotMatchRegularExpression( '/[;{}<>\\\\]/', $stack, $key );
		}
	}

	public function test_every_webfont_is_declared_in_the_bundled_css(): void {
		$css = (string) file_get_contents( dirname( __DIR__ ) . '/assets/css/fonts.css' );

		foreach ( Fonts::keys() as $key ) {
			if ( ! Fonts::is_webfont( $key ) ) {
				continue;
			}

			$this->assertMatchesRegularExpression( '/^"([^"]+)"/', Fonts::stack( $key ) );
			preg_match( '/^"([^"]+)"/', Fonts::stack( $key ), $family );
			$this->assertStringContainsString( 'font-family: "' . $family[1] . '"', $css, $key );
		}
	}
}

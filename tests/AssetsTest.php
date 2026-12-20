<?php
/**
 * When the admin font CSS loads.
 *
 * @package BristleconeAdminStyles
 */

declare(strict_types=1);

namespace Bristlecone\AdminStyles\Tests;

use Bristlecone\AdminStyles\Assets;
use Bristlecone\AdminStyles\Fonts;
use Bristlecone\AdminStyles\Settings;
use PHPUnit\Framework\TestCase;

use function Bristlecone\AdminStyles\Tests\Support\reset_wp;

final class AssetsTest extends TestCase {

	/**
	 * @param array<string, mixed> $settings Stored option.
	 * @param array<string, mixed> $state    Other fake state.
	 */
	private function enqueue( array $settings, array $state = array(), string $hook = 'edit.php' ): void {
		reset_wp(
			array_merge(
				array(
					'options' => array( Settings::OPTION => $settings ),
					'screen'  => (object) array(
						'id'        => 'edit-post',
						'base'      => 'edit',
						'post_type' => 'post',
					),
				),
				$state
			)
		);
		Assets::instance()->enqueue( $hook );
	}

	public function test_loads_the_webfont_and_list_css_on_all_posts(): void {
		$this->enqueue(
			array(
				'enabled'     => true,
				'font_family' => Fonts::KEY_INTER,
			)
		);

		$this->assertSame( array( Fonts::HANDLE_FONTS, Fonts::HANDLE_LIST ), array_keys( $GLOBALS['bas_test']['styles'] ) );
		$this->assertSame( array( Fonts::HANDLE_FONTS ), $GLOBALS['bas_test']['styles'][ Fonts::HANDLE_LIST ]['deps'] );
		$this->assertSame(
			Fonts::list_table_selector() . '{font-family:' . Fonts::stack( Fonts::KEY_INTER ) . ';}',
			$GLOBALS['bas_test']['inline'][ Fonts::HANDLE_LIST ]
		);
	}

	public function test_system_stack_needs_no_webfont_css(): void {
		$this->enqueue(
			array(
				'enabled'     => true,
				'font_family' => Fonts::KEY_MONOSPACE,
			)
		);

		$this->assertSame( array( Fonts::HANDLE_LIST ), array_keys( $GLOBALS['bas_test']['styles'] ) );
	}

	/**
	 * @return array<string, array{array<string, mixed>, array<string, mixed>, string}>
	 */
	public static function screens_left_alone(): array {
		$on     = array(
			'enabled'     => true,
			'font_family' => Fonts::KEY_INTER,
		);
		$pages  = array(
			'screen' => (object) array(
				'id'        => 'edit-page',
				'base'      => 'edit',
				'post_type' => 'page',
			),
		);
		return array(
			'disabled'       => array( array( 'font_family' => Fonts::KEY_INTER ), array(), 'edit.php' ),
			'system default' => array( array( 'enabled' => true ), array(), 'edit.php' ),
			'editor'         => array( $on, array(), 'post.php' ),
			'dashboard'      => array( $on, array(), 'index.php' ),
			'pages list'     => array( $on, $pages, 'edit.php' ),
			'network admin'  => array( $on, array( 'network' => true ), 'edit.php' ),
			'no screen'      => array( $on, array( 'screen' => null ), 'edit.php' ),
		);
	}

	/**
	 * @param array<string, mixed> $settings Stored option.
	 * @param array<string, mixed> $state    Other fake state.
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider( 'screens_left_alone' )]
	public function test_loads_nothing_elsewhere( array $settings, array $state, string $hook ): void {
		$this->enqueue( $settings, $state, $hook );

		$this->assertSame( array(), $GLOBALS['bas_test']['styles'] );
		$this->assertSame( array(), $GLOBALS['bas_test']['inline'] );
	}
}

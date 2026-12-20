<?php
/**
 * The shared Bristlecone admin menu. Every Bristlecone plugin carries this
 * test with its own slug, labels, and priority, so the guard stays identical.
 *
 * @package BristleconeAdminStyles
 */

declare(strict_types=1);

namespace Bristlecone\AdminStyles\Tests;

use Bristlecone\AdminStyles\Settings;
use PHPUnit\Framework\TestCase;

use function Bristlecone\AdminStyles\Tests\Support\reset_wp;

final class MenuRegistrationTest extends TestCase {

	/**
	 * SHA-256 of the bold "B" SVG, the same in every Bristlecone plugin.
	 */
	private const ICON_SVG_SHA256 = '29be449f36db2b960e836b24c0c12a450e4d381b8812386be6d9ee1599c17635';

	protected function setUp(): void {
		reset_wp();
	}

	public function test_hooks_admin_menu_at_this_plugins_priority(): void {
		Settings::instance()->register();

		$menu_hooks = array_values( array_filter( $GLOBALS['bas_test']['actions'], static fn ( array $action ): bool => 'admin_menu' === $action['hook'] ) );
		$this->assertCount( 1, $menu_hooks );
		$this->assertSame( 9, $menu_hooks[0]['priority'] );
		$this->assertSame( array( Settings::instance(), 'register_menu' ), $menu_hooks[0]['callback'] );
	}

	public function test_creates_parent_when_missing(): void {
		Settings::instance()->register_menu();

		$log = $GLOBALS['bas_test'];
		$this->assertCount( 1, $log['menu'] );
		$parent = $log['menu'][0];
		$this->assertSame( 'bristlecone', $parent['menu_slug'] );
		$this->assertSame( 'Bristlecone', $parent['page_title'] );
		$this->assertSame( 'Bristlecone', $parent['menu_title'] );
		$this->assertSame( 'manage_options', $parent['capability'] );
		$this->assertSame( 58, $parent['position'] );

		$prefix = 'data:image/svg+xml;base64,';
		$this->assertStringStartsWith( $prefix, (string) $parent['icon_url'] );
		$svg = (string) base64_decode( substr( (string) $parent['icon_url'], strlen( $prefix ) ), true );
		$this->assertSame( self::ICON_SVG_SHA256, hash( 'sha256', $svg ) );

		$this->assertCount( 1, $log['submenu'] );
		$this->assertSame(
			array(
				'parent_slug' => 'bristlecone',
				'page_title'  => 'Bristlecone Admin Styles',
				'menu_title'  => 'Admin Styles',
				'capability'  => 'manage_options',
				'menu_slug'   => 'bristlecone-admin-styles',
			),
			array_diff_key( $log['submenu'][0], array( 'callback' => true ) )
		);

		$this->assertSame( array( array( 'bristlecone', 'bristlecone' ) ), $log['removed'] );
	}

	public function test_attaches_to_existing_parent_without_removing_its_items(): void {
		$GLOBALS['admin_page_hooks']['bristlecone'] = 'bristlecone';

		Settings::instance()->register_menu();

		$log = $GLOBALS['bas_test'];
		$this->assertSame( array(), $log['menu'] );
		$this->assertCount( 1, $log['submenu'] );
		$this->assertSame( 'bristlecone-admin-styles', $log['submenu'][0]['menu_slug'] );
		$this->assertSame( array(), $log['removed'] );
	}

	public function test_parent_title_is_not_translated(): void {
		// WordPress builds the `bristlecone_page_` screen-id prefix from the
		// parent's menu title, so translating it would change screen ids.
		$source = (string) file_get_contents( dirname( __DIR__ ) . '/includes/Settings.php' );
		$this->assertStringNotContainsString( "__( 'Bristlecone',", $source );
	}

	public function test_readme_records_the_shared_menu_priorities(): void {
		$readme = (string) file_get_contents( dirname( __DIR__ ) . '/README.md' );

		$this->assertStringContainsString( '| Bristlecone Admin Styles | 9 |', $readme );
		$this->assertStringContainsString( '| Bristlecone Markdown | 10 |', $readme );
		$this->assertStringContainsString( '| zFolio Connector | 11 |', $readme );
	}
}

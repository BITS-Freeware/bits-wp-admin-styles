<?php
/**
 * Uninstall removes the settings on every site.
 *
 * @package BristleconeAdminStyles
 */

declare(strict_types=1);

namespace Bristlecone\AdminStyles\Tests;

use Bristlecone\AdminStyles\Settings;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;

use function Bristlecone\AdminStyles\Tests\Support\reset_wp;

final class UninstallTest extends TestCase {

	private function uninstall(): void {
		if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
			define( 'WP_UNINSTALL_PLUGIN', 'bristlecone-admin-styles/bristlecone-admin-styles.php' );
		}
		require dirname( __DIR__ ) . '/uninstall.php';
	}

	#[RunInSeparateProcess]
	public function test_deletes_the_option_on_a_single_site(): void {
		reset_wp(
			array(
				'options' => array(
					Settings::OPTION => array( 'enabled' => true ),
					'other'          => 'kept',
				),
			)
		);

		$this->uninstall();

		$this->assertSame( array( 'other' => 'kept' ), $GLOBALS['bas_test']['options'] );
	}

	#[RunInSeparateProcess]
	public function test_deletes_the_option_on_every_site_of_a_network(): void {
		reset_wp(
			array(
				'multisite'    => true,
				'blog'         => 2,
				'site_options' => array(
					1 => array( Settings::OPTION => array( 'enabled' => true ) ),
					2 => array( Settings::OPTION => array( 'enabled' => true ), 'other' => 'kept' ),
					7 => array( Settings::OPTION => array() ),
				),
			)
		);

		$this->uninstall();

		$this->assertSame(
			array(
				1 => array(),
				2 => array( 'other' => 'kept' ),
				7 => array(),
			),
			$GLOBALS['bas_test']['site_options']
		);
		$this->assertSame( 2, $GLOBALS['bas_test']['blog'], 'The current site is restored.' );
		$this->assertSame( array(), $GLOBALS['bas_test']['blog_stack'] );
	}
}

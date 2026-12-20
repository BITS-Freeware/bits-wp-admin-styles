<?php
/**
 * Test bootstrap: loads the plugin's classes against small stand-ins for the
 * WordPress functions they call, without WordPress or a database.
 *
 * @package BristleconeAdminStyles
 */

declare(strict_types=1);

require dirname( __DIR__ ) . '/vendor/autoload.php';

define( 'ABSPATH', sys_get_temp_dir() . '/' );
define( 'BRISTLECONE_ADMIN_STYLES_VERSION', '0.0.0-test' );
define( 'BRISTLECONE_ADMIN_STYLES_FILE', dirname( __DIR__ ) . '/bristlecone-admin-styles.php' );
define( 'BRISTLECONE_ADMIN_STYLES_DIR', dirname( __DIR__ ) . '/' );
define( 'BRISTLECONE_ADMIN_STYLES_URL', 'http://example.test/wp-content/plugins/bristlecone-admin-styles/' );

require __DIR__ . '/Support/stubs.php';

foreach ( array( 'Fonts', 'Settings', 'Assets', 'Plugin' ) as $bristlecone_admin_styles_class ) {
	require BRISTLECONE_ADMIN_STYLES_DIR . 'includes/' . $bristlecone_admin_styles_class . '.php';
}

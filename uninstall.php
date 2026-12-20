<?php
/**
 * Uninstall Bristlecone Admin Styles: delete its settings on every site.
 *
 * @package BristleconeAdminStyles
 */

declare(strict_types=1);

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

if ( is_multisite() ) {
	// Each site of a network keeps its own copy of the option.
	foreach ( get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	) as $bristlecone_admin_styles_site_id ) {
		switch_to_blog( (int) $bristlecone_admin_styles_site_id );
		delete_option( 'bristlecone_admin_styles_settings' );
		restore_current_blog();
	}
} else {
	delete_option( 'bristlecone_admin_styles_settings' );
}

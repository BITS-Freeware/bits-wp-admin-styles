<?php
/**
 * Minimal stand-ins for the WordPress functions the tested code calls. Each
 * records what it was asked to do in $GLOBALS['bas_test'] so tests can check it.
 *
 * @package BristleconeAdminStyles
 */

declare(strict_types=1);

// phpcs:disable

namespace Bristlecone\AdminStyles\Tests\Support {

	/**
	 * Reset the recorded calls and the fake WordPress state.
	 *
	 * @param array<string, mixed> $state Overrides for the fake state.
	 */
	function reset_wp( array $state = array() ): void {
		$GLOBALS['admin_page_hooks'] = array();
		$GLOBALS['bas_test']         = array_merge(
			array(
				'options'      => array(),
				'actions'      => array(),
				'menu'         => array(),
				'submenu'      => array(),
				'removed'      => array(),
				'styles'       => array(),
				'inline'       => array(),
				'screen'       => null,
				'is_admin'     => true,
				'network'      => false,
				'multisite'    => false,
				'sites'        => array(),
				'blog'         => 1,
				'blog_stack'   => array(),
				'site_options' => array(),
				'can'          => true,
				'errors_shown' => 0,
			),
			$state
		);
	}
}

namespace {

	function __( $text, $domain = 'default' ) { return $text; }
	function esc_html__( $text, $domain = 'default' ) { return htmlspecialchars( $text, ENT_QUOTES ); }
	function esc_html( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES ); }
	function esc_attr( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES ); }
	function checked( $checked, $current = true, $display = true ) { $out = (string) $checked === (string) $current ? " checked='checked'" : ''; if ( $display ) { echo $out; } return $out; }
	function selected( $selected, $current = true, $display = true ) { $out = (string) $selected === (string) $current ? " selected='selected'" : ''; if ( $display ) { echo $out; } return $out; }
	function settings_fields( $group ) { echo '<input type="hidden" name="option_page" value="' . esc_attr( $group ) . '" />'; }
	function submit_button() { echo '<input type="submit" />'; }
	function settings_errors( $setting = '', $sanitize = false, $hide_on_update = false ) { ++$GLOBALS['bas_test']['errors_shown']; echo '<div id="setting-error-settings_updated"></div>'; }
	function current_user_can( $capability ) { return 'manage_options' === $capability && $GLOBALS['bas_test']['can']; }

	function wp_parse_args( $args, $defaults = array() ) { return array_merge( $defaults, (array) $args ); }

	function bas_test_blog_options(): array { return $GLOBALS['bas_test']['site_options'][ $GLOBALS['bas_test']['blog'] ] ?? $GLOBALS['bas_test']['options']; }
	function get_option( $name, $default = false ) { $options = $GLOBALS['bas_test']['multisite'] ? bas_test_blog_options() : $GLOBALS['bas_test']['options']; return array_key_exists( $name, $options ) ? $options[ $name ] : $default; }
	function add_option( $name, $value = '' ) { if ( false !== get_option( $name ) ) { return false; } $GLOBALS['bas_test']['options'][ $name ] = $value; return true; }
	function update_option( $name, $value ) { $GLOBALS['bas_test']['options'][ $name ] = $value; return true; }
	function delete_option( $name ) {
		if ( $GLOBALS['bas_test']['multisite'] ) {
			unset( $GLOBALS['bas_test']['site_options'][ $GLOBALS['bas_test']['blog'] ][ $name ] );
		} else {
			unset( $GLOBALS['bas_test']['options'][ $name ] );
		}
		return true;
	}

	function is_multisite() { return $GLOBALS['bas_test']['multisite']; }
	function get_sites( $args = array() ) { return array_keys( $GLOBALS['bas_test']['site_options'] ); }
	function switch_to_blog( $id ) { $GLOBALS['bas_test']['blog_stack'][] = $GLOBALS['bas_test']['blog']; $GLOBALS['bas_test']['blog'] = $id; return true; }
	function restore_current_blog() { $GLOBALS['bas_test']['blog'] = array_pop( $GLOBALS['bas_test']['blog_stack'] ); return true; }

	function add_action( $hook, $callback, $priority = 10, $accepted_args = 1 ) {
		$GLOBALS['bas_test']['actions'][] = array( 'hook' => $hook, 'callback' => $callback, 'priority' => $priority );
		return true;
	}

	function add_menu_page( $page_title, $menu_title, $capability, $menu_slug, $callback = '', $icon_url = '', $position = null ) {
		$GLOBALS['admin_page_hooks'][ $menu_slug ] = sanitize_title( $menu_title );
		$GLOBALS['bas_test']['menu'][]              = compact( 'page_title', 'menu_title', 'capability', 'menu_slug', 'callback', 'icon_url', 'position' );
		return 'toplevel_page_' . $menu_slug;
	}

	function add_submenu_page( $parent_slug, $page_title, $menu_title, $capability, $menu_slug, $callback = '', $position = null ) {
		$GLOBALS['bas_test']['submenu'][] = compact( 'parent_slug', 'page_title', 'menu_title', 'capability', 'menu_slug', 'callback' );
		return $GLOBALS['admin_page_hooks'][ $parent_slug ] . '_page_' . $menu_slug;
	}

	function remove_submenu_page( $menu_slug, $submenu_slug ) {
		$GLOBALS['bas_test']['removed'][] = array( $menu_slug, $submenu_slug );
		return array();
	}

	function sanitize_title( $title ) { return strtolower( preg_replace( '/[^A-Za-z0-9]+/', '-', (string) $title ) ); }

	function is_admin() { return $GLOBALS['bas_test']['is_admin']; }
	function is_network_admin() { return $GLOBALS['bas_test']['network']; }
	function get_current_screen() { return $GLOBALS['bas_test']['screen']; }
	function wp_enqueue_style( $handle, $src = '', $deps = array(), $ver = false ) { $GLOBALS['bas_test']['styles'][ $handle ] = compact( 'src', 'deps', 'ver' ); }
	function wp_add_inline_style( $handle, $data ) { $GLOBALS['bas_test']['inline'][ $handle ] = $data; return true; }
}

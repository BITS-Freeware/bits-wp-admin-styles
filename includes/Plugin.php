<?php
/**
 * Plugin bootstrap.
 *
 * @package BristleconeAdminStyles
 */

declare(strict_types=1);

namespace Bristlecone\AdminStyles;

/**
 * Plugin bootstrap.
 *
 * @package BristleconeAdminStyles
 */
final class Plugin {

	/**
	 * The shared instance.
	 *
	 * @var self|null
	 */
	private static ?self $instance = null;

	/**
	 * The shared instance, created on first use.
	 */
	public static function instance(): self {
		return self::$instance ??= new self();
	}

	/**
	 * Register the settings and the admin styles.
	 */
	public function init(): void {
		Settings::instance()->register();
		Assets::instance()->register();
	}

	/**
	 * Store the default settings on activation.
	 */
	public function activate(): void {
		Settings::instance()->ensure_defaults();
	}
}

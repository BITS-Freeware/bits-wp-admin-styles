=== Bristlecone Admin Styles ===
Contributors: bristleconeit
Tags: admin, fonts, typography, list-table, bristlecone
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 8.3
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Curated, self-hosted fonts for WordPress admin list tables. v1 styles Posts → All Posts.

== Description ==

Bristlecone Admin Styles lets site admins pick an allowlisted font family for dense WordPress admin list tables. Custom fonts are **off by default**.

The plugin is developed by [Bristlecone IT Services](https://bristleconeit.com). Plugin homepage: [bristleconeit.com/bristlecone-admin-styles](https://bristleconeit.com/bristlecone-admin-styles/). Source and issues are on [GitHub](https://github.com/BITS-Freeware/bits-wp-admin-styles).

= What It Styles =

* Applies only to **Posts → All Posts**
* Targets the posts `.wp-list-table` (headers, titles, cells, row actions)
* Does not change the admin menu, admin bar, Dashboard, Pages, the editor, or the front end
* Settings store a `scopes` list so more `/wp-admin/` screens can be added later

= Fonts =

Allowlisted presets only (no free-text CSS, no third-party font CDN on admin load):

* System default (no override)
* System monospace
* Inter, Source Sans 3, IBM Plex Sans, and IBM Plex Mono (bundled WOFF2, SIL OFL 1.1)

See `assets/fonts/NOTICE` in the plugin for font license notes.

= Settings =

Open **Bristlecone → Admin Styles** (`manage_options`). Enable the checkbox, choose a family, and save.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`.
2. Activate **Bristlecone Admin Styles**.
3. Open Bristlecone → Admin Styles.
4. Enable custom admin fonts and select a family. The default is off.

== Frequently Asked Questions ==

= Why is nothing different after I activate the plugin? =

Custom fonts default to off. Enable them under Bristlecone → Admin Styles and choose a family other than System default. v1 only changes Posts → All Posts.

= Does this load Google Fonts from the internet? =

No. Bundled faces are served from the plugin. System stacks use fonts already on the computer.

= Will this change my theme or the public site? =

No. Styles enqueue only in `wp-admin` on the posts list screen.

= How does this work with the other Bristlecone plugins? =

Bristlecone plugins share one top-level **Bristlecone** menu. Whichever plugin loads first creates it, and each adds its own page under it, such as **Admin Styles** and **Markdown**. Deactivating one plugin leaves the others' pages in place.

= Does it work on multisite? =

Yes. Settings are kept per site, and deleting the plugin removes them from every site in the network.

== Changelog ==

= 1.0.1 =
* Show the "Settings saved." notice after saving under Bristlecone → Admin Styles.
* Deleting the plugin on multisite now removes its settings from every site, not only the current one.
* Requires PHP 8.3 or later, down from 8.4, matching the other Bristlecone plugins.
* The Bristlecone menu title is no longer translated, so its admin screen addresses stay the same in every site language.
* Tested with WordPress 7.2.
* Ships a translation template (`languages/bristlecone-admin-styles.pot`).

= 1.0.0 =
* Initial release.
* Bristlecone → Admin Styles settings (off by default).
* Allowlisted system stacks plus bundled Inter, Source Sans 3, IBM Plex Sans, and IBM Plex Mono.
* Posts → All Posts list-table font override when enabled.

== Upgrade Notice ==

= 1.0.1 =
Shows a confirmation after saving, cleans up every site on multisite uninstall, and supports PHP 8.3.

= 1.0.0 =
Initial public release of Bristlecone Admin Styles.

# Bristlecone Admin Styles

WordPress plugin by [Bristlecone IT Services](https://bristleconeit.com). Curated, self-hosted fonts for WordPress admin list tables.

Plugin homepage: [https://bristleconeit.com/bristlecone-admin-styles/](https://bristleconeit.com/bristlecone-admin-styles/).

Development repository: [https://github.com/BITS-Freeware/bits-wp-admin-styles](https://github.com/BITS-Freeware/bits-wp-admin-styles).

The GitHub repo is `bits-wp-admin-styles`. The plugin folder / text domain / bootstrap slug is `bristlecone-admin-styles` (plural).

## Requirements

- WordPress 6.4+
- PHP 8.3+

## Install

1. Copy this directory into `wp-content/plugins/` (folder name can stay `bits-wp-admin-styles` or be `bristlecone-admin-styles`).
2. Activate **Bristlecone Admin Styles**.
3. Open **Bristlecone → Admin Styles**.
4. Enable custom admin fonts and choose a family. The default is **off**.

The plugin has no runtime dependencies, so a release needs no Composer install step. Composer is only for development (see Development below).

## What It Styles

When enabled and the family is not “System default”, the plugin enqueues CSS only on **Posts → All Posts** (`edit-post` / `edit.php` with `post_type=post`). It targets `.wp-list-table` text (headers, row titles, cells, row actions). It does **not** load on:

- Dashboard
- Pages list
- The post editor (`post.php` / `post-new.php`)
- The front end
- The admin menu or admin bar

The option `bristlecone_admin_styles_settings` stores `{ enabled, font_family, scopes }`. `scopes` defaults to `['edit-post']` and is the expansion point for later `/wp-admin/` coverage. Do not treat that list as permanently one screen.

## Fonts

Allowlisted keys only (no free-text CSS):

| Key | Label | Source |
|-----|--------|--------|
| `default` | System default (no override) | WordPress core fonts |
| `monospace` | System monospace | OS stack |
| `inter` | Inter | Bundled WOFF2 |
| `source-sans-3` | Source Sans 3 | Bundled WOFF2 |
| `ibm-plex-sans` | IBM Plex Sans | Bundled WOFF2 |
| `ibm-plex-mono` | IBM Plex Mono | Bundled WOFF2 |

License notes for bundled faces: [`assets/fonts/NOTICE`](assets/fonts/NOTICE).

## Shared Bristlecone Menu

Bristlecone plugins share one top-level **Bristlecone** menu (slug `bristlecone`, capability `manage_options`, position 58, custom bold **B** icon). Each plugin runs the same guard on `admin_menu`:

1. Create the parent with `add_menu_page()` only when `$GLOBALS['admin_page_hooks']['bristlecone']` is empty, so any one plugin can stand alone.
2. Add its own page with `add_submenu_page()`. This plugin's page is **Admin Styles** (slug `bristlecone-admin-styles`).
3. If it created the parent, remove the duplicate first submenu item WordPress adds (`remove_submenu_page( 'bristlecone', 'bristlecone' )`).

The parent's title is the brand name and is not translated: WordPress derives the `bristlecone_page_` screen-id prefix from it. The icon SVG is byte-identical in every plugin, and `tests/MenuRegistrationTest.php` checks its SHA-256 hash, the priority, and the guard.

Each plugin hooks `admin_menu` at its own priority, which fixes the order of the submenu items. A new Bristlecone plugin takes the next free number and adds itself to this table in every plugin's README.

| Plugin | `admin_menu` priority |
| --- | --- |
| Bristlecone Admin Styles | 9 |
| Bristlecone Markdown | 10 |
| zFolio Connector | 11 |

## Uninstall

Deleting the plugin via WordPress runs `uninstall.php`, which removes `bristlecone_admin_styles_settings`. On multisite it removes the option from every site in the network.

## Development

```sh
composer install
composer test       # PHPUnit
composer lint       # WordPress Coding Standards and PHP compatibility
composer make-pot   # regenerate languages/bristlecone-admin-styles.pot
```

CI runs the tests on every supported PHP version, the coding standards, a dependency audit, and a check that the translation template matches the source. Dependabot keeps the Composer dev dependencies and the pinned GitHub Actions current.

Development files (tests, Composer files, CI, and this README) are listed in `.distignore` and `.gitattributes`, so they stay out of the release zip.

## Releasing

1. In one pull request, bump the version in the plugin header, the `BRISTLECONE_ADMIN_STYLES_VERSION` constant, `Stable tag` in `readme.txt`, the changelog, and the upgrade notice, then run `composer make-pot`. `tests/ReleaseMetadataTest.php` fails if the versions disagree, and CI fails if the translation template is stale.
2. After it merges, tag the merge commit `vA.B.C`.
3. Build the zip from the tag with `git archive --format=zip --prefix=bristlecone-admin-styles/ -o bristlecone-admin-styles-A.B.C.zip vA.B.C`.
4. Commit the zip's contents to WordPress.org SVN `trunk` and copy `trunk` to `tags/A.B.C`.
5. The same day, bring every page under [Web Pages](#web-pages) current, with the release notes.

A weekly workflow compares the version WordPress.org serves with `Stable tag` on `main` and fails when they differ, so a release that never reached WordPress.org shows up as a failed run.

## Web Pages

Every public page about Bristlecone Admin Styles, site by site. After each release or any change a visitor can see, check every page on this list and bring it current in the same session, with the release's notes taken from the `readme.txt` changelog. Add a new page here when it is published.

| Site | Page | What It Carries |
| --- | --- | --- |
| bristleconeit.com | [https://bristleconeit.com/bristlecone-admin-styles/](https://bristleconeit.com/bristlecone-admin-styles/) | Product page: features, requirements, links, and release notes |
| bristleconeit.com | [https://bristleconeit.com/wordpress-plugins/](https://bristleconeit.com/wordpress-plugins/) | Plugins index: one card with summary, current version, and links |
| bristleconeit.com | [https://bristleconeit.com/freeware/](https://bristleconeit.com/freeware/) | Freeware list: one-line summary and link |
| WordPress.org | [https://wordpress.org/plugins/bristlecone-admin-styles/](https://wordpress.org/plugins/bristlecone-admin-styles/) | Directory listing, built from `readme.txt` by each release |

## License

GPL-2.0-or-later. See `LICENSE`. Bundled fonts keep their SIL OFL 1.1 terms.

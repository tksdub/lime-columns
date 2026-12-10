=== Lime Columns – Custom Columns for Admin List Tables ===
Contributors: takuma227
Tags: columns, list table, custom fields, acf, admin
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 0.1.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Configure admin list table columns: add, reorder, resize, sort, search and export, including custom fields, ACF / ACF PRO and WooCommerce products.

== Description ==

Lime Columns lets you manage the columns of the WordPress admin list tables from a single settings screen. It is written from scratch and does not reuse code or assets from other column-management plugins. Made in Japan.

**Features**

* **Column manager** - drag and drop to reorder; set a label and width (`%` or `px`) per column.
* **List tables** - per post type, the Media Library (list view) and the Users screen.
* **34 column types** - native WordPress columns, post fields, taxonomies, thumbnails, latest comment, custom fields, ACF fields, user fields, media fields (file name, size, dimensions, MIME type, alt text) and more. WooCommerce adds 10 product columns.
* **Sorting** - sort by any sortable column, including meta values. Empty values always sort last and rows are never dropped.
* **Search** - works with the native WordPress search box, so there is no separate search form to learn. Include selected columns in the built-in search: custom field / ACF values, the names of related items in ACF fields, author names, taxonomy term names and product SKUs. A "Search in" drop-down next to the search box narrows the search to all columns, the standard fields only, or a single column. Available on post, product and media list tables.
* **Default sort** - set the initial order per list screen.
* **CSV export** - export the list using the same query and filters. Only posts you are allowed to read are exported, and users who cannot edit others' posts export only their own.
* **Role restriction** - apply a configuration only to selected roles.
* **ACF integration** - every field of the field groups that apply to a screen is offered in the column-type list, formatted according to its field type. Post object, relationship, page link, user and taxonomy fields can be searched by the name of the related item. Requires Advanced Custom Fields (optional).
* **WooCommerce integration** - columns for the product list: image, product name, price, regular price, sale price, SKU, stock quantity, stock status, product type and featured. Prices, SKU and stock columns are sortable, and SKU is searchable. Requires WooCommerce (optional). The order and coupon lists are not supported yet.
* **Importer** - convert list-table settings saved by Admin Columns (Pro) into Lime Columns settings, with a dry-run preview. The source data is only read, never modified.

Lime Columns is not affiliated with, endorsed by, or sponsored by the developers of Admin Columns. The name is used only to refer to the source of the settings that the importer reads. Lime Columns is also not affiliated with the developers of Advanced Custom Fields or WooCommerce.

Note: Lime Columns is not applied to list screens while Admin Columns (Pro) is active. Deactivate it to switch over; the settings screen and the importer remain available meanwhile.

== Installation ==

1. Upload the `lime-columns` folder to the `/wp-content/plugins/` directory, or install the plugin through the Plugins screen.
2. Activate **Lime Columns** on the Plugins screen.
3. Open **Settings > Lime Columns**, choose a list screen in the sidebar, then add, reorder and save your columns.

== Frequently Asked Questions ==

= Does it work together with Admin Columns? =

No. While Admin Columns (Pro) is active, Lime Columns is not applied to list screens. Deactivate Admin Columns to switch over. You can import its settings first from the settings screen.

= Does it need Advanced Custom Fields? =

No. ACF fields are listed as column types only when ACF is active.

= Does it need WooCommerce? =

No. The product columns are available only when WooCommerce is active.

= Which list screens are supported? =

Post list tables of post types with an admin UI, including WooCommerce products, the Media Library (list view) and the Users list table. WooCommerce coupons, and orders stored in High-Performance Order Storage, are not supported yet. Comments and taxonomy list tables are planned.

= Does it change my data? =

Only its own settings are saved, in a dedicated database table. The importer reads Admin Columns data and never modifies it.

== Changelog ==

= 0.1.1 =
* Drop-down options in the column settings are now translatable.
* Updated the plugin name to describe what it does.
* Tested up to WordPress 7.2.

= 0.1.0 =
* Initial release: column manager, post, media and user list tables, 34 column types, sorting, search, default sort, CSV export, role restriction, ACF integration, WooCommerce product list integration, Admin Columns importer.

== Upgrade Notice ==

= 0.1.1 =
Column setting options can now be translated.

= 0.1.0 =
Initial release.

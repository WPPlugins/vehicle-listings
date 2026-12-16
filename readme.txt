=== Vehicle Listings ===
Contributors: meerimmo
Tags: vehicles, listings, automotive, catalog, classifieds
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Create and display a used vehicle catalog in WordPress, with vehicle pages, photo galleries, equipment lists and a contact form.

== Description ==

Vehicle Listings adds a vehicle catalog to your WordPress site. You enter your listings in the dashboard, with their specifications, photos, equipment and dealership contact details.

The plugin provides:

* a vehicle post type and three taxonomies (make, category, fuel type);
* a vehicle page with gallery, specification table, equipment, services and similar listings;
* a listing page with search by make, model, fuel type, price, mileage and year;
* a contact block on each vehicle page, or your own form shortcode;
* display settings: templates, colors, sidebar, dealership details.

Use the vehili_property shortcode to display the vehicle list on any page.

Listings are entered manually. Automatic feed import from automotive software is a separate product, AutoWP, sold outside wordpress.org on [autowp.fr](https://www.autowp.fr/). This plugin contains no code from it and no feature is locked.

To add your own CSS, use Appearance > Customize > Additional CSS, or Styles in the Site Editor.

== Installation ==

1. Upload the plugin folder to wp-content/plugins, or install the zip from Plugins > Add New.
2. Activate Vehicle Listings.
3. Configure the settings under Vehicles > Settings.
4. Add your vehicles under Vehicles > Add Vehicle.
5. Add the vehili_property shortcode to the page that should display the catalog.

== Frequently Asked Questions ==

= Can I import an automotive feed? =

No. This plugin is designed for manual entry. Feed import is provided by AutoWP, a separate plugin from the same publisher.

= Does the plugin load external resources? =

No. Stylesheets and scripts, including the Swiper library, are bundled with the plugin.

= Where is my data stored? =

Vehicles are a custom post type (vehili). Their details are post meta and the settings are options, all prefixed with vehili_. Makes, categories and fuel types are the vehili_marque, vehili_categorie and vehili_energie taxonomies.

== Screenshots ==

1. Vehicle list in the dashboard.
2. Vehicle page with gallery and specifications.
3. Listing page with search filters.
4. Display settings.

== Changelog ==

= 2.3.0 =
* Plugin renamed Vehicle Listings.
* Settings page shared with the professional edition.
* Empty "results per page" and "similar listings" settings keep their default values.
* All functions, classes, constants, options, vehicle details, taxonomies, hooks and the post type use the vehili prefix, so the plugin can run next to other plugins.
* Requires PHP and Requires at least are declared in the plugin header.
* The admin stylesheet is loaded only on the plugin's own screens, and front-end styles and scripts only on vehicle pages and pages using the shortcode.
* The plugin no longer checks for, or deactivates, any other plugin.
* The custom CSS setting is removed: use Additional CSS in the Customizer or the Site Editor.
* Colors are added with wp_add_inline_style().
* Swiper updated to 14.5.0. Leaflet, which was not used, is removed.
* Translations are loaded by WordPress from translate.wordpress.org.

= 2.2.5 =
* First release on wordpress.org.
* Fixed a reflected XSS issue in the search bar.

== Upgrade Notice ==

= 2.3.0 =
Storage names use the vehili_ prefix.

= 2.2.5 =
First wordpress.org release.

== External services ==

This plugin does not connect to any external service. It does not send data to its publisher or to any third party.

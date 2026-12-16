<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://www.autowp.fr/
 * @since             1.0.0
 * @package           Vehili
 *
 * @wordpress-plugin
 * Plugin Name:       Vehicle Listings
 * Description:       Used vehicle catalog with vehicle pages, photo galleries, specifications and a contact form.
 * Version:           2.3.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            MEERWEB
 * Author URI:        https://www.autowp.fr/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       vehicle-listings
 */

// If this file is called directly, abort.
if (! defined('WPINC')) {
    die;
}

/*
 * Éditions pro et lite : aucune garde de coexistence. Le paquet lite renomme
 * au build tous ses noms globaux (tools/lite-prefix.php : fonctions, classes,
 * constantes, options, type de contenu, hooks, handles), les deux éditions
 * peuvent donc être actives ensemble sans « Cannot redeclare ». L'ancienne
 * garde désactivait le lite en silence, ce que la revue wordpress.org du
 * 15/12/2026 a refusé.
 */

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define('Vehili_VERSION', '2.3.0');
define('vehili_VERSION', Vehili_VERSION);
define('VEHILI_TEXT_DOMAIN', 'vehicle-listings');

/**
 * Fonctions partagées (édition, champs, réglages, affichage).
 */
require_once plugin_dir_path(__FILE__) . 'includes/vehili-functions.php';


/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-vehili-activator.php
 */
function vehili_activate()
{
    require_once plugin_dir_path(__FILE__) . 'includes/class-vehili-activator.php';
    Vehili_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-vehili-deactivator.php
 */
function vehili_deactivate()
{
    require_once plugin_dir_path(__FILE__) . 'includes/class-vehili-deactivator.php';
    Vehili_Deactivator::deactivate();
}

register_activation_hook(__FILE__, 'vehili_activate');
register_deactivation_hook(__FILE__, 'vehili_deactivate');

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path(__FILE__) . 'includes/class-vehili.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function vehili_run()
{
    $plugin = new Vehili();
    $plugin->run();
}

vehili_run();

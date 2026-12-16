<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Fired during plugin deactivation
 *
 * @link       https://www.autowp.fr/
 * @since      1.0.0
 *
 * @package    Vehili
 * @subpackage Vehili/includes
 */

/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @since      1.0.0
 * @package    Vehili
 * @subpackage Vehili/includes
 * @author     Florian Lebrun <contact@autowp.com>
 */
class Vehili_Deactivator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function deactivate() {
		// Désactivation : WordPress reconstruit ses règles de réécriture au chargement
		// suivant, avec ou sans le type de contenu véhicule. Sans cela les
		// fiches répondent 404 jusqu'à l'enregistrement des permaliens.
		delete_option('rewrite_rules');
	}

}

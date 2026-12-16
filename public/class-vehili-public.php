<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://www.autowp.fr/
 * @since      1.0.0
 *
 * @package    Vehili
 * @subpackage Vehili/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Vehili
 * @subpackage Vehili/public
 * @author     Florian Lebrun <contact@autowp.com>
 */
class Vehili_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {


        wp_register_style('vehili-swiper', plugin_dir_url(__FILE__) . 'vendor/swiper/swiper-bundle.min.css', array(), '14.5.0', 'all');

        // Version indexée sur la date du fichier : une mise à jour du plugin
        // invalide le cache navigateur, alors qu'un numéro écrit en dur
        // laissait servir l'ancienne feuille indéfiniment.
        $css_path = plugin_dir_path(__FILE__) . 'css/vehili-public.min.css';
        $css_version = file_exists($css_path) ? filemtime($css_path) : $this->version;
        wp_register_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/vehili-public.min.css', array(), $css_version, 'all');

        // Couleurs choisies dans les réglages, en variables CSS.
        wp_add_inline_style($this->plugin_name, vehili_couleurs_css());

        // Enregistrées partout, mises en file seulement là où le catalogue
        // s'affiche (lite) ; le pro les charge sur toutes les pages.
        if (vehili_charger_assets_publics()) {
            wp_enqueue_style('vehili-swiper');
            wp_enqueue_style($this->plugin_name);
        }
	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

        $dependances = array('vehili-swiper');


        wp_register_script('vehili-swiper', plugin_dir_url(__FILE__) . 'vendor/swiper/swiper-bundle.min.js', array(), '14.5.0', true);
        wp_register_script($this->plugin_name, plugin_dir_url(__FILE__) . 'js/vehili-public.js', $dependances, $this->version, true);
        wp_register_script($this->plugin_name . '-searchbar', plugin_dir_url(__FILE__) . 'js/vehili-searchbar.js', array(), $this->version, true);
        wp_register_script($this->plugin_name . '-lightbox', plugin_dir_url(__FILE__) . 'js/vehili-lightbox.js', array(), $this->version, true);

        if (vehili_charger_assets_publics()) {
            vehili_enqueue_assets_publics();
        }
	}

	/**
	 * Traite l'envoi du formulaire de contact natif de la sidebar (admin-post.php).
	 *
	 * @since    2.5.0
	 */
	public function handle_contact_form() {

		$post_id  = isset($_POST['awp_post_id']) ? absint($_POST['awp_post_id']) : 0;
		$redirect = $post_id ? get_permalink($post_id) : wp_get_referer();
		if (! $redirect) {
			$redirect = home_url('/');
		}
		$fail = add_query_arg('awp_contact', 'error', $redirect) . '#awp-contact';

		if (! isset($_POST['awp_contact_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['awp_contact_nonce'])), 'awp_contact_' . $post_id)) {
			wp_safe_redirect($fail);
			exit;
		}

		// Honeypot : champ invisible que seuls les robots remplissent
		if (! empty($_POST['awp_website'])) {
			wp_safe_redirect($fail);
			exit;
		}

		$nom     = isset($_POST['awp_nom']) ? sanitize_text_field(wp_unslash($_POST['awp_nom'])) : '';
		$email   = isset($_POST['awp_email']) ? sanitize_email(wp_unslash($_POST['awp_email'])) : '';
		$tel     = isset($_POST['awp_tel']) ? sanitize_text_field(wp_unslash($_POST['awp_tel'])) : '';
		$message = isset($_POST['awp_message']) ? sanitize_textarea_field(wp_unslash($_POST['awp_message'])) : '';

		if (empty($nom) || ! is_email($email)) {
			wp_safe_redirect($fail);
			exit;
		}

		// Destinataire : les coordonnées affichées dans la sidebar (flux ou options),
		// sinon l'email agence des options, sinon l'admin du site.
		$agence = function_exists('vehili_agence_sidebar') ? vehili_agence_sidebar($post_id) : array();
		$to     = ! empty($agence['email']) ? $agence['email'] : '';
		if (empty($to) || ! is_email($to)) {
			$to = vehili_option('email_agence_sidebar');
		}
		if (empty($to) || ! is_email($to)) {
			$to = get_option('admin_email');
		}

		$titre = $post_id ? get_the_title($post_id) : '';
		$ref   = $post_id ? vehili_meta('reference', $post_id) : '';

		/* translators: %s: titre de l'annonce */
		$sujet = sprintf(__('Demande de contact — %s', 'vehicle-listings'), $titre ? $titre : get_bloginfo('name'));
		if ($ref) {
			/* translators: %s: référence de l'annonce */
			$sujet .= ' (' . sprintf(__('Réf. %s', 'vehicle-listings'), $ref) . ')';
		}

		/* translators: %s: URL du site */
		$corps = sprintf(__('Nouvelle demande de contact depuis %s', 'vehicle-listings'), home_url('/')) . "\n\n";
		if ($titre) {
			$corps .= __('Véhicule :', 'vehicle-listings') . ' ' . $titre . "\n";
		}
		if ($ref) {
			$corps .= __('Référence :', 'vehicle-listings') . ' ' . $ref . "\n";
		}
		if ($post_id) {
			$corps .= __('Annonce :', 'vehicle-listings') . ' ' . get_permalink($post_id) . "\n";
		}
		$corps .= "\n" . __('Nom :', 'vehicle-listings') . ' ' . $nom . "\n";
		$corps .= __('Email :', 'vehicle-listings') . ' ' . $email . "\n";
		if ($tel) {
			$corps .= __('Téléphone :', 'vehicle-listings') . ' ' . $tel . "\n";
		}
		if ($message) {
			$corps .= "\n" . __('Message :', 'vehicle-listings') . "\n" . $message . "\n";
		}

		$headers = array('Reply-To: ' . $nom . ' <' . $email . '>');
		$envoye  = wp_mail($to, $sujet, $corps, $headers);

		wp_safe_redirect(add_query_arg('awp_contact', $envoye ? 'ok' : 'error', $redirect) . '#awp-contact');
		exit;
	}
}

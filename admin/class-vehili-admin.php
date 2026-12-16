<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://www.autowp.fr/
 * @since      1.0.0
 *
 * @package    Vehili
 * @subpackage Vehili/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Vehili
 * @subpackage Vehili/admin
 * @author     Florian Lebrun <contact@autowp.com>
 */
class Vehili_Admin
{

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
     * @param      string    $plugin_name       The name of this plugin.
     * @param      string    $version    The version of this plugin.
     */
    public function __construct($plugin_name, $version)
    {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }

    /**
     * ADD the menu page
     *
     * @since    1.0.0
     */
    public function add_menu_page()
    {

        add_submenu_page(
            'edit.php?post_type=vehili',
            __('Version pro', 'vehicle-listings'),
            __('Version pro', 'vehicle-listings'),
            'manage_options',
            'vehili-pro',
            array($this, 'pro_panel')
        );
    }

    /**
     * Présentation de l'édition professionnelle (onglet du lite).
     *
     * Le lite couvre la saisie manuelle et l'affichage. L'import automatique,
     * les passerelles, les shortcodes supplémentaires, les mises à jour et le
     * support relèvent de l'édition pro, distribuée hors de wordpress.org.
     */
    public function pro_panel()
    {
        ?>
        <div class="wrap vehili-pro-page">
            <header class="vehili-hero">
                <div class="vehili-hero__brand">
                    <span class="vehili-logo" aria-hidden="true">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M5 11l1.5-4.5A2 2 0 018.4 5h7.2a2 2 0 011.9 1.5L19 11h1a1 1 0 011 1v5h-2a2 2 0 11-4 0H9a2 2 0 11-4 0H3v-5a1 1 0 011-1h1zm2.2 0h9.6l-1-3H8.2l-1 3zM7 15.5a1 1 0 100-2 1 1 0 000 2zm10 0a1 1 0 100-2 1 1 0 000 2z"/></svg>
                    </span>
                    <div>
                        <strong><?php esc_html_e('AutoWP', 'vehicle-listings'); ?></strong>
                        <small><?php esc_html_e("Édition professionnelle", 'vehicle-listings'); ?></small>
                    </div>
                </div>
                <div class="vehili-hero__status">
                    <span class="vehili-pill"><?php /* translators: %s: version du plugin */ echo esc_html(sprintf(__('Version %s', 'vehicle-listings'), Vehili_VERSION)); ?></span>
                    <span class="vehili-pill vehili-pill--info"><?php esc_html_e('Édition lite', 'vehicle-listings'); ?></span>
                </div>
            </header>

            <div class="vehili-features">
                <article class="vehili-feature">
                    <span class="vehili-feature-icon dashicons dashicons-update"></span>
                    <div>
                        <h2><?php esc_html_e('Import automatique', 'vehicle-listings'); ?></h2>
                        <p><?php esc_html_e('Vos annonces, photos et prix se synchronisent depuis votre logiciel automobile, en XML, FTP ou API.', 'vehicle-listings'); ?></p>
                    </div>
                </article>

                <article class="vehili-feature">
                    <span class="vehili-feature-icon dashicons dashicons-networking"></span>
                    <div>
                        <h2><?php esc_html_e('Passerelles', 'vehicle-listings'); ?></h2>
                        <p><?php esc_html_e('Cargest, PlanetVO, Bee2link, Imexso, SpiderVo, Ubiflow, TEC3H, Auto Gestion, AutoScout24, eShowroom et flux sur mesure, exécutés par le centraliseur AutoWP.', 'vehicle-listings'); ?></p>
                    </div>
                </article>

                <article class="vehili-feature">
                    <span class="vehili-feature-icon dashicons dashicons-layout"></span>
                    <div>
                        <h2><?php esc_html_e('Shortcodes supplémentaires', 'vehicle-listings'); ?></h2>
                        <p><?php esc_html_e('Liste, recherche autonome et carrousel pour composer vos pages.', 'vehicle-listings'); ?></p>
                    </div>
                </article>

                <article class="vehili-feature">
                    <span class="vehili-feature-icon dashicons dashicons-shield-alt"></span>
                    <div>
                        <h2><?php esc_html_e('Mises à jour et support', 'vehicle-listings'); ?></h2>
                        <p><?php esc_html_e('Mises à jour automatiques et support prioritaire pour votre installation.', 'vehicle-listings'); ?></p>
                    </div>
                </article>
            </div>

            <div class="vehili-cta">
                <div>
                    <h2><?php esc_html_e("Passer à l'automatisation", 'vehicle-listings'); ?></h2>
                    <p><?php esc_html_e("Le lite reste complet pour la saisie manuelle : type de contenu véhicule, fiches, liste, galerie, équipements, contact et réglages d'affichage.", 'vehicle-listings'); ?></p>
                    <p><?php esc_html_e("Vehicle Listings et AutoWP sont publiés par le même éditeur, MEERWEB SARL, qui publie aussi ImmoWP.", 'vehicle-listings'); ?></p>
                </div>
                <a class="vehili-btn" href="<?php echo esc_url('https://www.autowp.fr/'); ?>" target="_blank" rel="noopener noreferrer">
                    <?php esc_html_e("Découvrir l'édition pro", 'vehicle-listings'); ?>
                </a>
            </div>
        </div>
        <?php
    }


    /**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles($hook = '') {

        // La feuille ne se charge que sur les écrans du plugin (liste et
        // fiche véhicule, taxonomies, réglages, page pro) : ailleurs, le
        // tableau de bord reste tel que WordPress le dessine.
        if (! vehili_ecran_du_plugin($hook)) {
            return;
        }

        // Version indexée sur la date du fichier : sans cela le navigateur
        // garde l'ancienne feuille quand seul le CSS change à version égale.
        $css_path = plugin_dir_path(__FILE__) . 'css/vehili-admin.css';
        $css_version = file_exists($css_path) ? filemtime($css_path) : $this->version;
        wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/vehili-admin.css', array(), $css_version, 'all');
	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Vehili_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Vehili_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

	}

    

    /**
     * Create custom post type
     *
     * @since    1.0.0
     */
    public function create_post_type()
    {
        $cptName = 'vehili';

        // Libellés : marque AutoWP en pro ; le lite, publié sous le nom
        // Vehicle Listings, n'affiche pas ce nom dans le menu.
        $nom_menu = 'Véhicules';
        $nom_singulier = 'Véhicule';

        $labels = array(
            'name' => $nom_menu,
            'singular_name' => $nom_singulier,
            'add_new_item' => 'Ajouter un véhicule',
            'edit_item' => 'Editer un véhicule',
            'new_item' => 'Nouveau véhicule',
            'view_item' => "Voir le véhicule",
            'search_items' => 'Rechercher un véhicule',
            'not_found' =>  'Aucun véhicule trouvé',
            'not_found_in_trash' => 'Aucun véhicule trouvé dans la corbeille',
            'parent_item_colon' => '',
            'menu_name' => $nom_menu,
            'all_items' => 'Tous les véhicules',
            'add_new' => 'Ajouter un véhicule'
        );

        $args = array(
            'labels' => $labels,
            'description' => 'véhicule',
            'public' => true,
            'show_ui' => true,
            'show_in_menu' => true,
            'show_in_nav_menus'   => true,
            'publicly_queryable' => true,
            'exclude_from_search' => true,
            'rewrite' => array( 'slug' => vehili_option('iwp_slug', 'annonce')),
            'capability_type' => 'post',
            'has_archive' => false,
            'hierarchical' => false,
            'menu_position' => 3,
            'query_var' => $cptName,
            'menu_icon' => 'dashicons-admin-home',
            'supports' => array( 'title', 'editor', 'thumbnail')
        );

        register_post_type($cptName, $args);

        // Les taxonomies doivent couvrir aussi le type de contenu configuré :
        // rattachées au seul CPT du plugin, leurs compteurs de termes restent à
        // zéro et get_terms() vide les menus déroulants de la recherche.
        $cptTaxonomies = array_values(array_unique(array_merge(array($cptName), vehili_types_integres())));

        register_taxonomy(
            vehili_taxonomy('marque'),
            $cptTaxonomies,
            array(
                'label' => 'Marque',
                'labels' => array(
                'name' => 'Marque',
                'singular_name' => 'Marque',
                'all_items' => 'Toutes les marques',
                'edit_item' => 'Éditer la marque',
                'view_item' => 'Voir la marque',
                'update_item' => 'Mettre à jour la marque',
                'add_new_item' => 'Ajouter une marque',
                'new_item_name' => 'Nouvelle marque',
                'search_items' => 'Rechercher parmi les marques',
                'popular_items' => 'Marques les plus utilisées'
            ),
            'hierarchical' => true,
            'show_in_rest' => true
            )
        );
        foreach ($cptTaxonomies as $cptTaxonomie) {
            register_taxonomy_for_object_type(vehili_taxonomy('marque'), $cptTaxonomie);
        }

        register_taxonomy(
            vehili_taxonomy('categorie'),
            $cptTaxonomies,
            array(
                'label' => 'Catégorie',
                'labels' => array(
                'name' => 'Catégorie',
                'singular_name' => 'Catégorie',
                'all_items' => 'Toutes les categories',
                'edit_item' => 'Éditer la categorie',
                'view_item' => 'Voir la categorie',
                'update_item' => 'Mettre à jour la categorie',
                'add_new_item' => 'Ajouter une categorie',
                'new_item_name' => 'Nouvelle categorie',
                'search_items' => 'Rechercher parmi les categories',
                'popular_items' => 'Catégories les plus utilisées'
            ),
            'hierarchical' => true,
            'show_in_rest' => true
            )
        );
        foreach ($cptTaxonomies as $cptTaxonomie) {
            register_taxonomy_for_object_type(vehili_taxonomy('categorie'), $cptTaxonomie);
        }

        register_taxonomy(
            vehili_taxonomy('energie'),
            $cptTaxonomies,
            array(
                'label' => 'Energie',
                'labels' => array(
                'name' => 'Energie',
                'singular_name' => 'Energie',
                'all_items' => 'Toutes les energies',
                'edit_item' => 'Éditer la energie',
                'view_item' => 'Voir la energie',
                'update_item' => 'Mettre à jour la energie',
                'add_new_item' => 'Ajouter une energie',
                'new_item_name' => 'Nouvelle energie',
                'search_items' => 'Rechercher parmi les energies',
                'popular_items' => 'Energies les plus utilisées'
            ),
            'hierarchical' => true,
            'show_in_rest' => true
            )
        );
        foreach ($cptTaxonomies as $cptTaxonomie) {
            register_taxonomy_for_object_type(vehili_taxonomy('energie'), $cptTaxonomie);
        }

        // Les colonnes Version, Prix, Kilométrage et Énergie sont accrochées
        // ici et non au chargement du plugin : le type de contenu configuré
        // n'est lisible qu'une fois le type de contenu enregistré, donc au
        // plus tôt sur init.
        $cptListe = vehili_post_type();

        if ($cptListe !== $cptName && in_array($cptListe, vehili_types_integres(), true)) {
            add_filter('manage_' . $cptListe . '_posts_columns', array($this, 'set_custom_edit_post_type_columns'));
            add_action('manage_' . $cptListe . '_posts_custom_column', array($this, 'custom_post_type_column'), 10, 2);
        }
    }

    /**
     * Manage columns
     *
     * @since    1.0.0
     */
    public function set_custom_edit_post_type_columns($columns) 
    {
        unset($columns['date']);
        $columns['version'] = __('Version', 'vehicle-listings');
        $columns['prix'] = __('Prix', 'vehicle-listings');
        $columns['kilometrage'] = __('Kilométrage', 'vehicle-listings');
        $columns['energie'] = __('Energie', 'vehicle-listings');
        return $columns;
    }
        
    public function custom_post_type_column($column, $post_id)
    {
        switch ($column) {
            case 'version':
                $version = get_post_meta($post_id, vehili_meta_key('version'), true);
                echo esc_html($version);
            break;
            case 'prix':
                $prix = get_post_meta($post_id, vehili_meta_key('prix'), true);
                echo wp_kses_post(is_numeric($prix) ? vehili_prix(number_format((float) $prix, 0, "", " "), "") : $prix);
            break;
            case 'kilometrage':
                $kilometrage = get_post_meta($post_id, vehili_meta_key('kilometrage'), true);
                echo esc_html(is_numeric($kilometrage) ? number_format((float) $kilometrage, 0, "", " ") . " Km" : $kilometrage);
            break;
            case 'energie':
                $energie = get_post_meta($post_id, vehili_meta_key('energie'), true);
                echo esc_html($energie);
            break;
        }
    }


    /**
     * Manage single page
     *
     * @since    1.0.0
     */
    public function override_single_template($single)
    {
        global $post;

        // $post n'est pas garanti : un filtre single_template appelé hors
        // boucle déréférencerait null.
        if (!($post instanceof WP_Post)) {
            return $single;
        }

        // Le CPT du thème qui reçoit l'import n'a le plus souvent aucun modèle
        // de fiche : sans ce test, WordPress sert single.php et la fiche perd
        // la galerie, le tableau technique et les blocs équipements.
        if (in_array($post->post_type, vehili_types_integres(), true)) {
            switch (vehili_option('template_page_biens')) {
                case 'single-1': $single = (file_exists( get_stylesheet_directory() . '/vehili/single/single-1.php') ? get_stylesheet_directory() . '/vehili/single/single-1.php' : dirname(__DIR__) . '/public/partials/single/single-1.php'); break;
                default        : $single = dirname(__DIR__) . '/public/partials/single/single-1.php'; break;
            }
        }
        return $single;
    }

    function iwp_property ($atts, $content = null, $tag = '' ){

        // Shortcode placé hors du contenu de la page (widget, gabarit de
        // thème) : la détection de wp_enqueue_scripts ne l'a pas vu.
        vehili_enqueue_assets_publics();

        ob_start();

        $a = shortcode_atts( array(
            'marque' => '',
            'energie' => '',
            'categorie' => '',
        ), $atts );

        switch(vehili_option('template_archive')) {
            case 'archive-1' : $archive = (file_exists( get_stylesheet_directory() . '/vehili/archive/archive-1.php') ? get_stylesheet_directory() . '/vehili/archive/archive-1.php' : dirname(__DIR__) . '/public/partials/archive/archive-1.php'); break;
            default          : $archive = dirname(__DIR__) . '/public/partials/archive/archive-1.php'; break;
        }

        include($archive);

        $content = ob_get_clean();

        return $content;
    }

}

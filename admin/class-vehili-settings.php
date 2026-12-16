<?php

/**
 * Page de réglages native du plugin.
 *
 * Les réglages sont écrits dans wp_options sous vehili_option_name($clé) :
 * « options_<clé> » en pro (clés historiques du plugin), « vehili_<clé> » en
 * lite. L'édition pro ajoute les sections de synchronisation : thème,
 * passerelles, publication et cron.
 *
 * @package Vehili
 */

if (! defined('WPINC')) {
    die;
}

class Vehili_Settings
{
    /**
     * Branche les hooks.
     */
    public static function init()
    {
        add_action('admin_menu', array(__CLASS__, 'add_page'), 20);
        add_action('admin_init', array(__CLASS__, 'register'));
        add_action('admin_enqueue_scripts', array(__CLASS__, 'enqueue_assets'));
        add_action('update_option_' . vehili_option_name('iwp_slug'), array(__CLASS__, 'flush_slug'), 10, 2);
    }


    /**
     * Page des annonces : identifiant hérité d'ACF converti en adresse.
     *
     * @param mixed $valeur
     * @return string
     */
    public static function sanitize_page_annonces($valeur)
    {
        return esc_url_raw(vehili_option_url('page_annonces', $valeur));
    }

    /**
     * Logo de l'agence : identifiant hérité d'ACF converti en adresse.
     *
     * @param mixed $valeur
     * @return string
     */
    public static function sanitize_logo_agence($valeur)
    {
        return esc_url_raw(vehili_option_url('logo_agence_sidebar', $valeur));
    }

    /**
     * Nombre positif, ou vide : un champ laissé vide garde la valeur par
     * défaut du gabarit au lieu de devenir 0.
     *
     * @param mixed $valeur
     * @return int|string
     */
    public static function absint_ou_vide($valeur)
    {
        if ($valeur === null || (is_string($valeur) && trim($valeur) === '')) {
            return '';
        }

        return absint($valeur);
    }

    /**
     * Régénère les permaliens quand le slug des annonces change.
     *
     * @param string $old_value
     * @param string $new_value
     */
    public static function flush_slug($old_value, $new_value)
    {
        if ($old_value !== $new_value) {
            // Le type de contenu est déjà enregistré avec l’ancien slug dans
            // cette requête : on force WordPress à reconstruire ses règles au
            // prochain chargement, avec la nouvelle valeur.
            delete_option('rewrite_rules');
        }
    }


    /**
     * Ajoute la page sous le menu AutoWP.
     */
    public static function add_page()
    {
        add_submenu_page(
            'edit.php?post_type=vehili',
            __('Configuration', 'vehicle-listings'),
            __('Paramètres', 'vehicle-listings'),
            'manage_options',
            'vehili-configuration',
            array(__CLASS__, 'render')
        );
    }

    /**
     * Déclare les réglages.
     */
    public static function register()
    {
        $text = array(
            'template_archive'               => 'sanitize_text_field',
            'template_page_biens'            => 'sanitize_text_field',
            'iwp_slug'                       => 'sanitize_title',
            'devise'                         => 'sanitize_text_field',
            'ordre_par_default'              => 'sanitize_text_field',
            'gallery_swiper_grid'            => 'sanitize_text_field',
            'coordonnees_a_afficher'         => 'sanitize_text_field',
            'couleur_principale'             => 'sanitize_hex_color',
            'couleur_secondaire'             => 'sanitize_hex_color',
            'nom_agence_sidebar'             => 'sanitize_text_field',
            'adresse_agence_sidebar'         => 'sanitize_text_field',
            'cp_agence_sidebar'              => 'sanitize_text_field',
            'ville_agence_sidebar'           => 'sanitize_text_field',
            'telephone_agence_sidebar'       => 'sanitize_text_field',
            'formulaire_de_contact'          => 'sanitize_text_field',
        );

        $nombres = array(
            'image_par_default',
            'emplacement_sidebar',
            'gallery_contain_cover',
            'gallery_clic',
            'fil_dariane',
            'show_meta',
            'show_accroche',
            'show_equipements',
            'show_groupes_equipements',
            'show_services_revendeur',
            'show_observations',
            'show_sidebar',
            'vehicules_neufs',
            'afficher_les_annonces_similaires',
        );


        foreach ($text as $option => $sanitize) {
            register_setting('vehili_settings', vehili_option_name($option), array('sanitize_callback' => $sanitize));
        }

        register_setting('vehili_settings', vehili_option_name('page_annonces'), array('sanitize_callback' => array(__CLASS__, 'sanitize_page_annonces')));
        register_setting('vehili_settings', vehili_option_name('logo_agence_sidebar'), array('sanitize_callback' => array(__CLASS__, 'sanitize_logo_agence')));
        register_setting('vehili_settings', vehili_option_name('email_agence_sidebar'), array('sanitize_callback' => 'sanitize_email'));
        register_setting('vehili_settings', vehili_option_name('texte_no_resultats'), array('sanitize_callback' => 'wp_kses_post'));

        foreach (array('nombre_resultats', 'nombres_annonces_similaires') as $option) {
            register_setting('vehili_settings', vehili_option_name($option), array('sanitize_callback' => array(__CLASS__, 'absint_ou_vide')));
        }

        foreach ($nombres as $option) {
            register_setting('vehili_settings', vehili_option_name($option), array('sanitize_callback' => 'absint'));
        }
    }


    /**
     * Sections et champs de la page.
     *
     * @return array
     */
    public static function fields()
    {
        $sections = array();


        $sections['general'] = array(
            'title' => __('Réglages généraux', 'vehicle-listings'),
            'desc'  => __('Identité du catalogue, adresse des fiches et comportement général.', 'vehicle-listings'),
            'icon'  => 'admin-generic',
            'fields' => array(
                'iwp_slug' => array(__('Slug des annonces', 'vehicle-listings'), 'text', array(), __('Partie de l’adresse des fiches, par exemple /annonce/renault-clio/. À changer seulement si « annonce » entre en conflit avec une page existante.', 'vehicle-listings')),
                'devise' => array(__('Devise', 'vehicle-listings'), 'text', array(), __('Symbole affiché avec les prix (€, CHF, $). Avec CHF, le symbole est placé devant le montant.', 'vehicle-listings')),
                'page_annonces' => array(__('URL de la page des annonces', 'vehicle-listings'), 'url', array(), __('Adresse de la page qui contient [vehili_property]. Elle sert de cible aux formulaires de recherche et au fil d’Ariane.', 'vehicle-listings')),
                'vehicules_neufs' => array(__('Véhicules neufs uniquement', 'vehicle-listings'), 'checkbox', array(), __('Cochez si vous ne vendez que du neuf : les blocs contrôle technique, accident et pneus sont masqués, et l’état remonte dans les informations générales.', 'vehicle-listings')),
            ),
        );

        $sections['affichage'] = array(
            'title' => __('Affichage des annonces', 'vehicle-listings'),
            'desc'  => __('Choisissez ce que le visiteur voit sur la liste et sur la fiche du véhicule.', 'vehicle-listings'),
            'icon'  => 'visibility',
            'fields' => array(
                'template_archive' => array(__('Gabarit de la liste', 'vehicle-listings'), 'select', array('archive-1' => __('Template 1', 'vehicle-listings')), __('Gabarit utilisé par le shortcode [vehili_property] et la page des annonces.', 'vehicle-listings')),
                'template_page_biens' => array(__('Gabarit de la fiche', 'vehicle-listings'), 'select', array('single-1' => __('Template 1', 'vehicle-listings')), __('Gabarit de la page d’un véhicule.', 'vehicle-listings')),
                'ordre_par_default' => array(__('Ordre par défaut', 'vehicle-listings'), 'select', array('date' => __('Du plus récent au plus ancien', 'vehicle-listings'), 'rand' => __('Aléatoire', 'vehicle-listings')), __('Ordre initial de la liste quand le visiteur n’a pas encore choisi de tri.', 'vehicle-listings')),
                'nombre_resultats' => array(__('Résultats par page', 'vehicle-listings'), 'number', array(), __('Nombre de véhicules affichés avant la pagination.', 'vehicle-listings')),
                'image_par_default' => array(__('Image par défaut', 'vehicle-listings'), 'media_id', array(), __('Photo affichée sur les cartes d’un véhicule qui n’a aucune photo.', 'vehicle-listings')),
                'texte_no_resultats' => array(__('Texte sans résultat', 'vehicle-listings'), 'textarea', array(), __('Message affiché quand les filtres ne renvoient aucun véhicule.', 'vehicle-listings')),
                'emplacement_sidebar' => array(__('Sidebar à gauche', 'vehicle-listings'), 'checkbox', array(), __('Place la colonne prix et contact à gauche du contenu. Décoché, elle reste à droite.', 'vehicle-listings')),
                'gallery_swiper_grid' => array(__('Galerie', 'vehicle-listings'), 'select', array('grid' => 'Grid', 'swiper' => 'Swiper'), __('Grid affiche une mosaïque de photos ; Swiper un carrousel horizontal avec flèches et pagination.', 'vehicle-listings')),
                'gallery_contain_cover' => array(__('Images en cover', 'vehicle-listings'), 'checkbox', array(), __('Cover remplit le cadre en recadrant l’image. Décoché, la photo entière reste visible.', 'vehicle-listings')),
                'gallery_clic' => array(__('Agrandir les photos au clic', 'vehicle-listings'), 'checkbox', array(), __('Ouvre la photo en grand dans une lightbox au clic.', 'vehicle-listings')),
                'fil_dariane' => array(__('Fil d’Ariane', 'vehicle-listings'), 'checkbox', array(), __('Affiche Accueil / Annonces / Véhicule en haut de la fiche.', 'vehicle-listings')),
                'show_meta' => array(__('Mentions exclusivité / coup de cœur', 'vehicle-listings'), 'checkbox', array(), __('Affiche les pastilles exclusivité ou coup de cœur envoyées avec l’annonce, quand elles existent.', 'vehicle-listings')),
                'show_accroche' => array(__('Accroche commerciale', 'vehicle-listings'), 'checkbox', array(), __('Affiche le texte d’accroche sous le titre de la fiche.', 'vehicle-listings')),
                'show_equipements' => array(__('Équipements', 'vehicle-listings'), 'checkbox', array(), __('Affiche la liste des équipements standards et des options.', 'vehicle-listings')),
                'show_groupes_equipements' => array(__('Groupes d’équipements', 'vehicle-listings'), 'checkbox', array(), __('Affiche les équipements regroupés par section (série, options).', 'vehicle-listings')),
                'show_services_revendeur' => array(__('Services supplémentaires du revendeur', 'vehicle-listings'), 'checkbox', array(), __('Affiche garantie, droit d’échange et autres services envoyés avec l’annonce.', 'vehicle-listings')),
                'show_observations' => array(__('Observations', 'vehicle-listings'), 'checkbox', array(), __('Affiche le texte libre du vendeur : historique, remarques, état.', 'vehicle-listings')),
                'afficher_les_annonces_similaires' => array(__('Annonces similaires', 'vehicle-listings'), 'checkbox', array(), __('Ajoute d’autres véhicules du catalogue en bas de la fiche.', 'vehicle-listings')),
                'nombres_annonces_similaires' => array(__('Nombre d’annonces similaires', 'vehicle-listings'), 'number', array(), __('Nombre de véhicules suggérés sous la fiche.', 'vehicle-listings')),
            ),
        );

        // Coordonnées : celles de chaque véhicule (flux importé en pro, champs
        // « Contact et revendeur » de la fiche dans les deux éditions), celles
        // des réglages, ou aucune.
        $coordonnees_vehicule = __('Fiche du véhicule (Contact et revendeur)', 'vehicle-listings');
        $coordonnees_desc = __('Fiche du véhicule reprend les coordonnées saisies dans la section Contact et revendeur de chaque véhicule ; Personnalisées affiche celles saisies ci-dessous ; Aucune masque le bloc agence.', 'vehicle-listings');

        $coordonnees = array(
            'flux'   => $coordonnees_vehicule,
            'perso'  => __('Personnalisées', 'vehicle-listings'),
            'aucune' => __('Aucune', 'vehicle-listings'),
        );

        $sections['sidebar'] = array(
            'title' => __('Sidebar, agence et contact', 'vehicle-listings'),
            'desc'  => __('Coordonnées affichées sur la fiche et formulaire de contact.', 'vehicle-listings'),
            'icon'  => 'email-alt',
            'fields' => array(
                'show_sidebar' => array(__('Afficher la sidebar', 'vehicle-listings'), 'checkbox', array(), __('Ajoute la colonne prix, coordonnées et contact à côté de la fiche.', 'vehicle-listings')),
                'coordonnees_a_afficher' => array(__('Coordonnées à afficher', 'vehicle-listings'), 'select', $coordonnees, $coordonnees_desc),
                'logo_agence_sidebar' => array(__('Logo de l’agence', 'vehicle-listings'), 'media_url', array(), __('Logo affiché dans le bloc agence de la fiche.', 'vehicle-listings')),
                'nom_agence_sidebar' => array(__('Nom de l’agence', 'vehicle-listings'), 'text', array(), __('Nom affiché dans le bloc agence et utilisé comme destinataire du formulaire.', 'vehicle-listings')),
                'adresse_agence_sidebar' => array(__('Adresse', 'vehicle-listings'), 'text', array(), __('Adresse affichée sous le nom de l’agence.', 'vehicle-listings')),
                'cp_agence_sidebar' => array(__('Code postal', 'vehicle-listings'), 'text', array(), __('Complète l’adresse de l’agence.', 'vehicle-listings')),
                'ville_agence_sidebar' => array(__('Ville', 'vehicle-listings'), 'text', array(), __('Complète l’adresse de l’agence.', 'vehicle-listings')),
                'telephone_agence_sidebar' => array(__('Téléphone', 'vehicle-listings'), 'text', array(), __('Numéro cliquable dans le bloc agence.', 'vehicle-listings')),
                'email_agence_sidebar' => array(__('Email', 'vehicle-listings'), 'email', array(), __('Adresse qui reçoit les demandes de contact quand les coordonnées personnalisées sont choisies.', 'vehicle-listings')),
                'formulaire_de_contact' => array(__('Shortcode du formulaire', 'vehicle-listings'), 'text', array(), __('Shortcode d’un formulaire externe (Contact Form 7, WPForms…). Laissé vide, le formulaire natif du plugin est utilisé.', 'vehicle-listings')),
            ),
        );

        $couleurs = array(
            'couleur_principale' => array(__('Couleur principale', 'vehicle-listings'), 'color', array(), __('Couleur des boutons, liens et accents du catalogue.', 'vehicle-listings')),
            'couleur_secondaire' => array(__('Couleur secondaire', 'vehicle-listings'), 'color', array(), __('Couleur des fonds secondaires et des pastilles.', 'vehicle-listings')),
        );
        $couleurs_titre = __('Couleurs', 'vehicle-listings');


        $sections['couleurs'] = array(
            'title' => $couleurs_titre,
            'desc'  => __('Personnalisez l’apparence du catalogue sans modifier le thème.', 'vehicle-listings'),
            'icon'  => 'art',
            'fields' => $couleurs,
        );

        return $sections;
    }


    /**
     * Affiche un champ.
     *
     * @param array $args
     */
    public static function field($args)
    {
        $key = $args['key'];
        $name = vehili_option_name($key);
        $value = get_option($name, '');
        $id = 'vehili-' . $key;

        // Page ou image enregistrée par ACF sous forme d'identifiant : le
        // champ montre l'adresse, qui sera enregistrée telle quelle.
        if (array_key_exists($key, vehili_options_url())) {
            $value = vehili_option_url($key, $value);
        }

        switch ($args['type']) {
            case 'select':
                echo '<select class="vehili-input" name="' . esc_attr($name) . '" id="' . esc_attr($id) . '">';
                foreach ($args['choices'] as $choice_value => $choice_label) {
                    echo '<option value="' . esc_attr($choice_value) . '" ' . selected($value, $choice_value, false) . '>' . esc_html($choice_label) . '</option>';
                }
                echo '</select>';
                break;

            case 'checkbox':
                echo '<label class="vehili-switch"><input type="checkbox" name="' . esc_attr($name) . '" id="' . esc_attr($id) . '" value="1" ' . checked((bool) $value, true, false) . '><span></span><em>' . esc_html__('Activer', 'vehicle-listings') . '</em></label>';
                break;

            case 'number':
                echo '<input class="vehili-input vehili-input-small" type="number" min="0" name="' . esc_attr($name) . '" id="' . esc_attr($id) . '" value="' . esc_attr($value) . '">';
                break;

            case 'email':
                echo '<input class="vehili-input" type="email" name="' . esc_attr($name) . '" id="' . esc_attr($id) . '" value="' . esc_attr($value) . '">';
                break;

            case 'url':
                echo '<input class="vehili-input" type="url" name="' . esc_attr($name) . '" id="' . esc_attr($id) . '" value="' . esc_attr($value) . '">';
                break;

            case 'password':
                echo '<input class="vehili-input" type="password" name="' . esc_attr($name) . '" id="' . esc_attr($id) . '" value="' . esc_attr($value) . '" autocomplete="new-password">';
                break;

            case 'color':
                echo '<span class="vehili-color"><input type="color" class="vehili-color-picker" data-target="' . esc_attr($id) . '" value="' . esc_attr($value ? $value : '#003e70') . '"><input class="vehili-input vehili-input-small" type="text" name="' . esc_attr($name) . '" id="' . esc_attr($id) . '" value="' . esc_attr($value) . '" placeholder="#003e70"></span>';
                break;

            case 'textarea':
                echo '<textarea class="vehili-input" name="' . esc_attr($name) . '" id="' . esc_attr($id) . '" rows="5">' . esc_textarea($value) . '</textarea>';
                break;

            case 'media_id':
            case 'media_url':
                echo '<span class="vehili-media"><input class="vehili-input" type="text" name="' . esc_attr($name) . '" id="' . esc_attr($id) . '" value="' . esc_attr($value) . '">';
                echo '<button type="button" class="button vehili-media-select" data-target="' . esc_attr($id) . '" data-mode="' . esc_attr($args['type'] === 'media_id' ? 'id' : 'url') . '">' . esc_html__('Choisir', 'vehicle-listings') . '</button></span>';
                break;


            default:
                echo '<input class="vehili-input" type="text" name="' . esc_attr($name) . '" id="' . esc_attr($id) . '" value="' . esc_attr($value) . '">';
                break;
        }
    }


    /**
     * Affiche la page.
     */
    public static function render()
    {
        if (! current_user_can('manage_options')) {
            return;
        }

        $sections = self::fields();
        $couleurs = array(
            'import'    => '#0f766e',
            'cron'      => '#b45309',
            'general'   => '#2563eb',
            'affichage' => '#0891b2',
            'sidebar'   => '#7c3aed',
            'couleurs'  => '#db2777',
        );
        // reset() + key() plutôt qu'array_key_first(), absente avant PHP 7.3.
        reset($sections);
        $premiere = key($sections);
        ?>
        <div class="wrap vehili-settings-page">
            <header class="vehili-hero">
                <div class="vehili-hero__brand">
                    <span class="vehili-logo" aria-hidden="true">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M5 11l1.5-4.5A2 2 0 018.4 5h7.2a2 2 0 011.9 1.5L19 11h1a1 1 0 011 1v5h-2a2 2 0 11-4 0H9a2 2 0 11-4 0H3v-5a1 1 0 011-1h1zm2.2 0h9.6l-1-3H8.2l-1 3zM7 15.5a1 1 0 100-2 1 1 0 000 2zm10 0a1 1 0 100-2 1 1 0 000 2z"/></svg>
                    </span>
                    <div>
                        <strong>Vehicle Listings</strong>
                        <small><?php esc_html_e('Réglages du catalogue', 'vehicle-listings'); ?></small>
                    </div>
                </div>
                <div class="vehili-hero__status">
                    <span class="vehili-pill vehili-pill--info"><?php /* translators: %s: version du plugin */ echo esc_html(sprintf(__('Version %s', 'vehicle-listings'), Vehili_VERSION)); ?></span>
                    <span class="vehili-pill"><?php esc_html_e('Saisie manuelle', 'vehicle-listings'); ?></span>
                </div>
            </header>

            <nav class="vehili-tabs" role="tablist" aria-label="<?php esc_attr_e('Sections des réglages', 'vehicle-listings'); ?>">
                <?php foreach ($sections as $section_id => $section) : ?>
                    <button type="button"
                        class="vehili-tab <?php echo $section_id === $premiere ? 'is-active' : ''; ?>"
                        style="--awp-tab-color: <?php echo esc_attr(isset($couleurs[$section_id]) ? $couleurs[$section_id] : '#2563eb'); ?>"
                        data-vehili-tab="<?php echo esc_attr($section_id); ?>"
                        role="tab"
                        aria-selected="<?php echo $section_id === $premiere ? 'true' : 'false'; ?>"
                        aria-controls="vehili-panel-<?php echo esc_attr($section_id); ?>">
                        <span class="dashicons dashicons-<?php echo esc_attr($section['icon']); ?>"></span>
                        <?php echo esc_html($section['title']); ?>
                    </button>
                <?php endforeach; ?>
            </nav>

            <form action="options.php" method="post" class="vehili-settings-form">
                <?php settings_fields('vehili_settings'); ?>

                <?php foreach ($sections as $section_id => $section) : ?>
                    <section
                        id="vehili-panel-<?php echo esc_attr($section_id); ?>"
                        class="vehili-settings-card vehili-tabpanel <?php echo $section_id === $premiere ? 'is-active' : ''; ?>"
                        role="tabpanel"
                        data-vehili-panel="<?php echo esc_attr($section_id); ?>"
                        style="--awp-tab-color: <?php echo esc_attr(isset($couleurs[$section_id]) ? $couleurs[$section_id] : '#2563eb'); ?>"
                        <?php echo $section_id === $premiere ? '' : 'hidden'; ?>>
                        <header class="vehili-settings-card-header">
                            <span class="dashicons dashicons-<?php echo esc_attr($section['icon']); ?>"></span>
                            <div>
                                <h2><?php echo esc_html($section['title']); ?></h2>
                                <p><?php echo esc_html($section['desc']); ?></p>
                            </div>
                        </header>
                        <div class="vehili-settings-fields">
                            <?php foreach ($section['fields'] as $key => $field) : ?>
                                <?php
                                    $label = $field[0];
                                    $type = $field[1];
                                    $choices = $field[2];
                                    $desc = $field[3];
                                    $wide = in_array($type, array('textarea', 'passerelles'), true);
                                ?>
                                <div class="vehili-settings-field <?php echo $wide ? 'is-wide' : ''; ?>">
                                    <div class="vehili-settings-label">
                                        <label for="vehili-<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label>
                                        <?php if ($desc !== '') : ?>
                                            <p><?php echo esc_html($desc); ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="vehili-settings-control">
                                        <?php self::field(array('key' => $key, 'type' => $type, 'choices' => $choices)); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endforeach; ?>

                <div class="vehili-savebar">
                    <span><?php echo wp_kses_post(__('Besoin d’aide ? <a href="mailto:support@autowp.fr">support@autowp.fr</a>', 'vehicle-listings')); ?></span>
                        <a class="vehili-link" href="<?php echo esc_url(admin_url('edit.php?post_type=vehili&page=vehili-pro')); ?>">
                            <span class="dashicons dashicons-star-filled"></span>
                            <?php esc_html_e('Version pro', 'vehicle-listings'); ?>
                        </a>
                    <?php submit_button(__('Enregistrer les réglages', 'vehicle-listings'), 'primary', 'submit', true); ?>
                </div>
            </form>
        </div>
        <?php
    }

    /**
     * Script du sélecteur de médias et du répéteur sur la page de réglages.
     *
     * @param string $hook
     */
    public static function enqueue_assets($hook)
    {
        if (strpos($hook, 'vehili-configuration') === false) {
            return;
        }

        wp_enqueue_media();
        wp_enqueue_script(
            'vehili-admin-settings',
            plugin_dir_url(__FILE__) . 'js/vehili-settings.js',
            array('jquery'),
            file_exists(plugin_dir_path(__FILE__) . 'js/vehili-settings.js')
                ? (string) filemtime(plugin_dir_path(__FILE__) . 'js/vehili-settings.js')
                : Vehili_VERSION,
            true
        );
    }
}

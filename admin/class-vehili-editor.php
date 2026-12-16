<?php

/**
 * Métabox native d'édition des annonces.
 *
 * Les clés passent par vehili_meta_key() : en pro, ce sont celles de
 * l'import ; en lite, elles portent le préfixe vehili_.
 *
 * @package Vehili
 */

if (! defined('WPINC')) {
    die;
}

class Vehili_Editor
{
    /**
     * Champs texte simples : clé => libellé.
     *
     * @return array<string,string>
     */
    public static function champs()
    {
        return array(
            'reference'             => __('Référence', 'vehicle-listings'),
            'marque'                => __('Marque', 'vehicle-listings'),
            'modele'                => __('Modèle', 'vehicle-listings'),
            'version'               => __('Version', 'vehicle-listings'),
            'finition'              => __('Finition', 'vehicle-listings'),
            'carrosserie'           => __('Carrosserie', 'vehicle-listings'),
            'energie'               => __('Énergie', 'vehicle-listings'),
            'kilometrage'           => __('Kilométrage', 'vehicle-listings'),
            'garantie'              => __('Garantie', 'vehicle-listings'),
            'prix'                  => __('Prix', 'vehicle-listings'),
            'offre'                 => __('Offre (Disponible, Réservé…)', 'vehicle-listings'),
            'prix_tva'              => __('TVA', 'vehicle-listings'),
            'couleur'               => __('Couleur', 'vehicle-listings'),
            'couleur_interieure'    => __('Couleur intérieure', 'vehicle-listings'),
            'puissance_fiscale'     => __('Puissance fiscale', 'vehicle-listings'),
            'puissance_din'         => __('Puissance DIN', 'vehicle-listings'),
            'puissance_kw'          => __('Puissance (kW)', 'vehicle-listings'),
            'cylindree'             => __('Cylindrée', 'vehicle-listings'),
            'mise_en_circulation'   => __('Mise en circulation (année)', 'vehicle-listings'),
            'vehicule_date_1_mec'   => __('Première mise en circulation', 'vehicle-listings'),
            'boite'                 => __('Boîte', 'vehicle-listings'),
            'nombre_de_vitesse'     => __('Nombre de vitesses', 'vehicle-listings'),
            'nombre_de_portes'      => __('Nombre de portes', 'vehicle-listings'),
            'nombre_de_places'      => __('Nombre de places', 'vehicle-listings'),
            'transmission'          => __('Transmission', 'vehicle-listings'),
            'norme_antipollution'   => __('Norme antipollution', 'vehicle-listings'),
            'consommation'          => __('Consommation mixte', 'vehicle-listings'),
            'vehicule_co2'          => __('Émissions CO₂', 'vehicle-listings'),
            'accroche'              => __('Accroche', 'vehicle-listings'),
            'premiere_main'         => __('Première main', 'vehicle-listings'),
            'controle_technique'    => __('Contrôle technique', 'vehicle-listings'),
            'controle_technique_date' => __('Dernier contrôle technique', 'vehicle-listings'),
            'etat_vehicule'         => __('État du véhicule', 'vehicle-listings'),
            'vehicule_accidente'    => __('Véhicule accidenté', 'vehicle-listings'),
            'pneus_neufs'           => __('Pneus neufs', 'vehicle-listings'),
            'jeu_pneus_supplementaire' => __('Jeu de pneus supplémentaire', 'vehicle-listings'),
            'raison_sociale'        => __('Raison sociale', 'vehicle-listings'),
            'nom'                   => __('Nom du contact', 'vehicle-listings'),
            'prenom'                => __('Prénom du contact', 'vehicle-listings'),
            'adresse'               => __('Adresse', 'vehicle-listings'),
            'ville'                 => __('Ville', 'vehicle-listings'),
            'code_postal'           => __('Code postal', 'vehicle-listings'),
            'email'                 => __('Email', 'vehicle-listings'),
            'tel'                   => __('Téléphone', 'vehicle-listings'),
        );
    }

    /**
     * Sections de la fiche, dans l'ordre d'affichage.
     *
     * @return array
     */
    public static function sections()
    {
        return array(
            'identification' => array(
                'title' => __('Identification', 'vehicle-listings'),
                'desc'  => __('Référence, marque et version : ce que le visiteur lit en premier.', 'vehicle-listings'),
                'icon'  => 'id',
                'fields' => array('reference', 'marque', 'modele', 'version', 'finition', 'carrosserie'),
            ),
            'motorisation' => array(
                'title' => __('Motorisation et technique', 'vehicle-listings'),
                'desc'  => __('Énergie, boîte et caractéristiques techniques de la fiche.', 'vehicle-listings'),
                'icon'  => 'performance',
                'fields' => array('energie', 'boite', 'nombre_de_vitesse', 'transmission', 'puissance_fiscale', 'puissance_din', 'puissance_kw', 'cylindree', 'norme_antipollution', 'consommation', 'vehicule_co2'),
            ),
            'circulation' => array(
                'title' => __('Mise en circulation et état', 'vehicle-listings'),
                'desc'  => __('Dates, kilométrage et état du véhicule.', 'vehicle-listings'),
                'icon'  => 'calendar-alt',
                'fields' => array('kilometrage', 'mise_en_circulation', 'vehicule_date_1_mec', 'garantie', 'premiere_main', 'controle_technique', 'controle_technique_date', 'etat_vehicule', 'vehicule_accidente', 'pneus_neufs', 'jeu_pneus_supplementaire'),
            ),
            'prix' => array(
                'title' => __('Prix et présentation', 'vehicle-listings'),
                'desc'  => __('Prix affiché, TVA et couleurs du véhicule.', 'vehicle-listings'),
                'icon'  => 'money',
                'fields' => array('prix', 'prix_tva', 'offre', 'couleur', 'couleur_interieure', 'nombre_de_portes', 'nombre_de_places'),
            ),
            'contact' => array(
                'title' => __('Contact et revendeur', 'vehicle-listings'),
                'desc'  => __('Coordonnées du vendeur affichées sur la fiche, quand les réglages les prennent sur chaque véhicule (Coordonnées à afficher).', 'vehicle-listings'),
                'icon'  => 'admin-users',
                'fields' => array('raison_sociale', 'nom', 'prenom', 'adresse', 'ville', 'code_postal', 'email', 'tel'),
            ),
        );
    }

    /**
     * Mentions bicolores de la fiche (pastilles du bandeau).
     *
     * @return array<string,string>
     */
    public static function flags()
    {
        return array(
            'exclusivite' => __('Exclusivité', 'vehicle-listings'),
            'coup_coeur'  => __('Coup de cœur', 'vehicle-listings'),
        );
    }

    /**
     * Branche les hooks.
     */
    public static function init()
    {
        add_action('add_meta_boxes', array(__CLASS__, 'register'));
        add_action('save_post', array(__CLASS__, 'save'), 10, 2);
        add_action('admin_enqueue_scripts', array(__CLASS__, 'enqueue_media'));
    }

    /**
     * La métabox native est l'unique interface d'édition des annonces.
     */
    public static function register()
    {
        foreach (vehili_types_integres() as $post_type) {
            add_meta_box(
                'vehili-listing',
                __('Véhicule', 'vehicle-listings'),
                array(__CLASS__, 'render'),
                $post_type,
                'normal',
                'high'
            );
        }
    }

    /**
     * Charge la médiathèque sur les écrans d'édition concernés.
     *
     * @param string $hook
     */
    public static function enqueue_media($hook)
    {
        if (! in_array($hook, array('post.php', 'post-new.php'), true)) {
            return;
        }

        $screen = get_current_screen();
        if (! $screen || ! in_array($screen->post_type, vehili_types_integres(), true)) {
            return;
        }

        wp_enqueue_media();
        wp_enqueue_script(
            'vehili-admin-editor',
            plugin_dir_url(__FILE__) . 'js/vehili-editor.js',
            array('jquery'),
            file_exists(plugin_dir_path(__FILE__) . 'js/vehili-editor.js')
                ? (string) filemtime(plugin_dir_path(__FILE__) . 'js/vehili-editor.js')
                : Vehili_VERSION,
            true
        );
    }

    /**
     * Affiche la métabox.
     *
     * @param WP_Post $post
     */
    public static function render($post)
    {
        wp_nonce_field('vehili_save_listing', 'vehili_listing_nonce');

        $champs = self::champs();
        $sections = self::sections();

        $photos = array();
        $count = (int) get_post_meta($post->ID, vehili_meta_key('photos'), true);
        for ($i = 0; $i < $count; $i++) {
            $id = (int) get_post_meta($post->ID, vehili_meta_key('photos_' . $i . '_photo'), true);
            if ($id) {
                $photos[] = $id;
            }
        }

        $placeholders = array(
            'reference'           => 'REF-001',
            'prix'                => '15900',
            'prix_tva'            => '14500',
            'kilometrage'         => '42000',
            'mise_en_circulation' => '2021',
            'vehicule_date_1_mec' => '15/03/2021',
            'garantie'            => '12',
            'puissance_din'       => '110',
            'puissance_kw'        => '81',
            'cylindree'           => '1197',
            'consommation'        => '5.2',
            'vehicule_co2'        => '118',
        );

        echo '<div class="vehili-editor">';

        echo '<section class="vehili-editor-section vehili-editor-photos">';
        echo '<header class="vehili-editor-head"><span class="dashicons dashicons-format-gallery"></span><div><h2>' . esc_html__('Photos', 'vehicle-listings') . '</h2><p>' . esc_html__('La première photo sert de vignette sur la liste. Glissez vos images dans l’ordre d’affichage souhaité.', 'vehicle-listings') . '</p></div></header>';
        echo '<input type="hidden" id="vehili-photos-ids" name="vehili_photos_ids" value="' . esc_attr(implode(',', $photos)) . '">';
        echo '<div id="vehili-photos-preview" class="vehili-photos-preview">';
        foreach ($photos as $id) {
            $thumb = wp_get_attachment_image_url($id, 'thumbnail');
            if ($thumb) {
                echo '<span class="vehili-photo" data-id="' . esc_attr($id) . '"><img src="' . esc_url($thumb) . '" alt=""><button type="button" class="vehili-photo-remove" aria-label="' . esc_attr__('Retirer', 'vehicle-listings') . '">&times;</button></span>';
            }
        }
        echo '</div>';
        echo '<p><button type="button" class="button vehili-photos-add" id="vehili-photos-add"><span class="dashicons dashicons-plus-alt2"></span> ' . esc_html__('Ajouter des photos', 'vehicle-listings') . '</button></p>';
        echo '</section>';

        foreach ($sections as $section_id => $section) {
            echo '<section class="vehili-editor-section">';
            echo '<header class="vehili-editor-head"><span class="dashicons dashicons-' . esc_attr($section['icon']) . '"></span><div><h2>' . esc_html($section['title']) . '</h2><p>' . esc_html($section['desc']) . '</p></div></header>';
            echo '<div class="vehili-editor-grid">';
            foreach ($section['fields'] as $key) {
                if (! isset($champs[$key])) {
                    continue;
                }
                $value = get_post_meta($post->ID, vehili_meta_key($key), true);
                $placeholder = isset($placeholders[$key]) ? $placeholders[$key] : '';
                echo '<div class="vehili-editor-field">';
                echo '<label for="vehili-field-' . esc_attr($key) . '">' . esc_html($champs[$key]) . '</label>';
                echo '<input type="text" id="vehili-field-' . esc_attr($key) . '" name="vehili_field[' . esc_attr($key) . ']" value="' . esc_attr($value) . '" placeholder="' . esc_attr($placeholder) . '">';
                echo '</div>';
            }
            if ($section_id === 'prix') {
                echo '<div class="vehili-editor-checks">';
                foreach (self::flags() as $flag_key => $flag_label) {
                    $checked = get_post_meta($post->ID, vehili_meta_key($flag_key), true) === '1';
                    echo '<label><input type="checkbox" name="vehili_flag[' . esc_attr($flag_key) . ']" value="1" ' . checked($checked, true, false) . '> ' . esc_html($flag_label) . '</label>';
                }
                echo '</div>';
            }
            echo '</div>';
            echo '</section>';
        }

        echo '<section class="vehili-editor-section">';
        echo '<header class="vehili-editor-head"><span class="dashicons dashicons-editor-paragraph"></span><div><h2>' . esc_html__('Textes de la fiche', 'vehicle-listings') . '</h2><p>' . esc_html__('Accroche, équipements et observations affichés sur la page du véhicule.', 'vehicle-listings') . '</p></div></header>';
        echo '<div class="vehili-editor-grid">';
        $value = get_post_meta($post->ID, vehili_meta_key('accroche'), true);
        echo '<div class="vehili-editor-field is-wide"><label for="vehili-field-accroche">' . esc_html__('Accroche', 'vehicle-listings') . '</label><input type="text" id="vehili-field-accroche" name="vehili_field[accroche]" value="' . esc_attr($value) . '" placeholder="' . esc_attr__('Ex. Véhicule non fumeur, entretien complet', 'vehicle-listings') . '"></div>';
        foreach (array('equipements' => __('Équipements', 'vehicle-listings'), 'groupe_equipements' => __('Groupes équipements', 'vehicle-listings'), 'observations' => __('Observations', 'vehicle-listings')) as $key => $label) {
            $value = get_post_meta($post->ID, vehili_meta_key($key), true);
            echo '<div class="vehili-editor-field is-wide"><label for="vehili-field-' . esc_attr($key) . '">' . esc_html($label) . '</label>';
            echo '<textarea id="vehili-field-' . esc_attr($key) . '" name="vehili_field[' . esc_attr($key) . ']" rows="4" placeholder="' . esc_attr__('Une ligne par équipement ou par paragraphe.', 'vehicle-listings') . '">' . esc_textarea($value) . '</textarea></div>';
        }
        echo '</div>';
        echo '</section>';

        echo '</div>';
    }

    /**
     * Enregistre les champs et la galerie.
     *
     * @param int     $post_id
     * @param WP_Post $post
     */
    public static function save($post_id, $post)
    {
        if (! isset($_POST['vehili_listing_nonce']) || ! wp_verify_nonce(sanitize_key(wp_unslash($_POST['vehili_listing_nonce'])), 'vehili_save_listing')) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        if (! in_array($post->post_type, vehili_types_integres(), true) || ! current_user_can('edit_post', $post_id)) {
            return;
        }

        // Nettoyage d'office, puis par champ ci-dessous (texte ou zone de texte).
        $fields = isset($_POST['vehili_field']) && is_array($_POST['vehili_field']) ? map_deep(wp_unslash($_POST['vehili_field']), 'sanitize_textarea_field') : array();

        foreach (self::champs() as $key => $label) {
            if (isset($fields[$key])) {
                update_post_meta($post_id, vehili_meta_key($key), sanitize_text_field($fields[$key]));
            }
        }

        foreach (array('equipements', 'groupe_equipements', 'observations') as $key) {
            if (isset($fields[$key])) {
                update_post_meta($post_id, vehili_meta_key($key), sanitize_textarea_field($fields[$key]));
            }
        }

        $flags = isset($_POST['vehili_flag']) && is_array($_POST['vehili_flag']) ? map_deep(wp_unslash($_POST['vehili_flag']), 'sanitize_key') : array();
        foreach (self::flags() as $flag_key => $flag_label) {
            if (isset($flags[$flag_key])) {
                update_post_meta($post_id, vehili_meta_key($flag_key), '1');
            } else {
                delete_post_meta($post_id, vehili_meta_key($flag_key));
            }
        }

        if (isset($_POST['vehili_photos_ids'])) {
            $ids = array_filter(array_map('absint', explode(',', sanitize_text_field(wp_unslash($_POST['vehili_photos_ids'])))));

            $old_count = (int) get_post_meta($post_id, vehili_meta_key('photos'), true);
            for ($i = 0; $i < $old_count; $i++) {
                delete_post_meta($post_id, vehili_meta_key('photos_' . $i . '_photo'));
            }

            $count = 0;
            foreach ($ids as $attachment_id) {
                if (get_post_type($attachment_id) !== 'attachment') {
                    continue;
                }
                update_post_meta($post_id, vehili_meta_key('photos_' . $count . '_photo'), $attachment_id);
                $count++;
            }

            update_post_meta($post_id, vehili_meta_key('photos'), $count);

            if ($count > 0) {
                set_post_thumbnail($post_id, $ids[0]);
            } else {
                delete_post_thumbnail($post_id);
            }
        }
    }
}

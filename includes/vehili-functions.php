<?php

/**
 * Fonctions partagées entre l'édition pro et l'édition lite.
 *
 * Le dépôt est l'édition pro. tools/build.sh --edition lite retire les blocs
 * propres au pro et active ceux du lite (tools/lite-strip.php) : le paquet
 * wordpress.org ne contient aucun test d'édition.
 *
 * @package Vehili
 */

if (! defined('WPINC')) {
    die;
}

define('VEHILI_OPTION_PREFIX', 'vehili_');
define('VEHILI_META_PREFIX', 'vehili_');
define('VEHILI_TAXONOMY_PREFIX', 'vehili_');

/**
 * Nom de l'option qui stocke un réglage.
 *
 * @param string $key Clé du réglage (devise, page_annonces...)
 * @return string
 */
function vehili_option_name($key)
{
    return VEHILI_OPTION_PREFIX . $key;
}

/**
 * Clé de métadonnée d'un champ d'annonce.
 *
 * @param string $key Nom du champ (prix, kilometrage...)
 * @return string
 */
function vehili_meta_key($key)
{
    return VEHILI_META_PREFIX . $key;
}

/**
 * Nom d'une taxonomie du plugin.
 *
 * @param string $name marque|categorie|energie
 * @return string
 */
function vehili_taxonomy($name)
{
    return VEHILI_TAXONOMY_PREFIX . $name;
}

/**
 * Valeur d'un réglage du plugin.
 *
 * Les réglages sont stockés dans wp_options sous vehili_option_name($key) :
 * « options_<clé> » en pro, la clé historique du plugin (les sites repris
 * d'une version ACF retrouvent leurs valeurs sans migration).
 *
 * @param string $key     Nom du champ
 * @param mixed  $default Valeur retournée quand le réglage est vide
 * @return mixed
 */
function vehili_option($key, $default = '')
{
    $value = get_option(vehili_option_name($key), null);

    if ($value === null || $value === false || $value === '') {
        return $default;
    }

    return $value;
}

/**
 * Réglages qui désignent une page ou une image.
 *
 * ACF enregistrait l'identifiant (champ page_link, champ image) et rendait
 * l'adresse ; la page de réglages native enregistre l'adresse. Les deux
 * formes sont lues.
 *
 * @return array<string,string> clé => page|image
 */
function vehili_options_url()
{
    return array(
        'page_annonces'       => 'page',
        'logo_agence_sidebar' => 'image',
    );
}

/**
 * Adresse d'un réglage page ou image, quel que soit son stockage.
 *
 * @param string $key
 * @param mixed  $valeur Valeur brute ; lue dans les réglages si null
 * @return string URL brute, à échapper à l'affichage ; '' si introuvable
 */
function vehili_option_url($key, $valeur = null)
{
    if ($valeur === null) {
        $valeur = vehili_option($key);
    }

    if (is_array($valeur)) {
        // ACF image avec un format de retour tableau.
        $valeur = isset($valeur['url']) ? $valeur['url'] : (isset($valeur['ID']) ? $valeur['ID'] : '');
    }

    $valeur = is_scalar($valeur) ? trim((string) $valeur) : '';

    if ($valeur !== '' && ctype_digit($valeur)) {
        $types = vehili_options_url();
        $type = isset($types[$key]) ? $types[$key] : 'page';
        $url = $type === 'image'
            ? wp_get_attachment_image_url((int) $valeur, 'full')
            : get_permalink((int) $valeur);

        return $url ? (string) $url : '';
    }

    return $valeur;
}

/**
 * Valeur d'un champ d'une annonce.
 *
 * @param string   $key     Nom du champ
 * @param int|null $post_id Annonce, par défaut celle de la boucle
 * @param mixed    $default Valeur retournée quand le champ est vide
 * @return mixed
 */
function vehili_meta($key, $post_id = null, $default = '')
{
    if ($post_id === 'option') {
        return vehili_option($key, $default);
    }

    $post_id = ($post_id === null || $post_id === '') ? get_the_ID() : $post_id;

    if (! $post_id) {
        return $default;
    }

    $value = get_post_meta($post_id, vehili_meta_key($key), true);

    if ($value === null || $value === false || $value === '') {
        return $default;
    }

    return $value;
}

/**
 * Photos de l'annonce, dans l'ordre du flux.
 *
 * Le répéteur « photos » écrit « photos » (nombre) puis « photos_<i>_photo »
 * (identifiant de la pièce jointe) : la même structure que celle utilisée par
 * l'import et la métabox native.
 *
 * @param int|null $post_id Annonce, par défaut celle de la boucle
 * @return string[] URLs des photos
 */
function vehili_photos($post_id = null)
{
    $post_id = ($post_id === null || $post_id === '') ? get_the_ID() : $post_id;

    if (! $post_id) {
        return array();
    }

    $urls = array();
    $count = (int) get_post_meta($post_id, vehili_meta_key('photos'), true);

    for ($i = 0; $i < $count; $i++) {
        $attachment_id = (int) get_post_meta($post_id, vehili_meta_key('photos_' . $i . '_photo'), true);

        if (! $attachment_id) {
            continue;
        }

        $url = wp_get_attachment_image_url($attachment_id, 'full');

        if ($url) {
            $urls[] = $url;
        }
    }

    return array_values(array_filter($urls));
}


/**
 * Type de contenu qui reçoit les véhicules. Le réglage permet de déverser
 * l'import dans un CPT du thème plutôt que dans celui du plugin : tout ce
 * qui était écrit « vehili » en dur doit passer par ici, sans quoi les
 * taxonomies, les champs et le modèle de fiche restent attachés à un type
 * de contenu vide.
 * @return string
 */
function vehili_post_type()
{

    return 'vehili';
}

/**
 * Types de contenu auxquels AutoWP attache son interface : groupe de
 * champs, taxonomies Marque/Énergie, colonnes de la liste et modèle de
 * fiche. Le type configuré en fait partie, sauf si un bridge le refuse
 * par le filtre vehili_integrer_type_contenu : un thème auto (Vehica…)
 * a déjà ses propres champs et sa propre fiche, que le plugin ne doit
 * ni doubler ni remplacer.
 * @return string[]
 */
function vehili_types_integres()
{
    $types = array('vehili');
    $configure = vehili_post_type();

    if ($configure !== 'vehili' && apply_filters('vehili_integrer_type_contenu', true, $configure)) {
        $types[] = $configure;
    }

    return $types;
}

/**
 * Currency symbol chosen in the AutoWP settings (Euro by default).
 * @return string
 */
function vehili_devise()
{
    $devise = vehili_option('devise');

    return ! empty($devise) ? $devise : '€';
}

/**
 * True when the currency symbol has to be written before the amount (CHF 12 000).
 * @return bool
 */
function vehili_devise_avant()
{
    return strtoupper(trim(vehili_devise())) === 'CHF';
}

/**
 * True when the site only lists brand new vehicles: no roadworthiness test, no accident history.
 * @return bool
 */
function vehili_vehicules_neufs()
{
    return (bool) vehili_option('vehicules_neufs');
}

/**
 * Suffixe suisse « .- », ajouté aux seuls montants entiers (« Nous consulter » reste intact).
 * @param string $montant Amount, formatted for display
 * @return string
 */
function vehili_montant_suffixe($montant)
{
    $chiffres = str_replace(array('&nbsp;', ' ', "\xc2\xa0", "\xe2\x80\xaf", "'"), '', (string) $montant);

    if ($chiffres === '' || ! ctype_digit($chiffres)) {
        return $montant;
    }

    return $montant . '.-';
}

/**
 * Assemble an already formatted amount and the currency symbol, at the right place.
 * @param string $montant Amount, formatted for display
 * @param string $separateur Separator used when the symbol follows the amount
 * @param string $devise Symbol markup, defaults to the plain symbol
 * @return string
 */
function vehili_prix($montant, $separateur = ' ', $devise = null)
{
    $devise = ($devise === null) ? vehili_devise() : $devise;

    if (! vehili_devise_avant()) {
        return $montant . $separateur . $devise;
    }

    // Format suisse « CHF 164 900.- » : le symbole reste détaché du montant.
    return $devise . ($separateur !== '' ? $separateur : '&nbsp;') . vehili_montant_suffixe($montant);
}

/**
 * Extract a month and a year from the various date formats sent by the feeds.
 * @param string $valeur Raw date (2020-12-15, 15/12/2020, 12.2020, 2020...)
 * @return string « 12.2020 », or an empty string when no month can be read
 */
function vehili_mois_annee($valeur)
{
    $valeur = trim((string) $valeur);
    if ($valeur === '') {
        return '';
    }

    // Année en tête : 2020-12-15 (AutoScout24, TEC3H, Auto Gestion), 2020-12.
    if (preg_match('#^(\d{4})[/.\-](\d{1,2})#', $valeur, $m)) {
        $annee = $m[1];
        $mois = (int) $m[2];
    // Année en fin : 15/12/2020 (Ubiflow), 06-09-2022 (StockVO), 12/2020.
    } elseif (preg_match('#^(?:\d{1,2}[/.\-])?(\d{1,2})[/.\-](\d{4})$#', $valeur, $m)) {
        $annee = $m[2];
        $mois = (int) $m[1];
    } else {
        return '';
    }

    return ($mois >= 1 && $mois <= 12) ? sprintf('%02d.%s', $mois, $annee) : '';
}

/**
 * Full date, formatted for display: « 15.12.2020 » when the day is known,
 * « 12.2020 » when only the month is, and the raw value otherwise.
 * @param string $valeur Raw date (2020-12-15, 15/12/2020, 03-09-2025...)
 * @return string
 */
function vehili_date_flux($valeur)
{
    $valeur = trim((string) $valeur);
    if ($valeur === '') {
        return '';
    }

    // Année en tête : 2020-12-15 (AutoScout24, TEC3H, Auto Gestion).
    if (preg_match('#^(\d{4})[/.\-](\d{1,2})[/.\-](\d{1,2})#', $valeur, $m)) {
        list(, $annee, $mois, $jour) = $m;
    // Année en fin : 15/12/2020 (Ubiflow), 03-09-2025 (StockVO, PlanetVO).
    } elseif (preg_match('#^(\d{1,2})[/.\-](\d{1,2})[/.\-](\d{4})$#', $valeur, $m)) {
        list(, $jour, $mois, $annee) = $m;
    } else {
        // Jour absent ou format inconnu : mois et année, ou la saisie brute.
        $mois_annee = vehili_mois_annee($valeur);
        return ($mois_annee !== '') ? $mois_annee : $valeur;
    }

    if ($mois < 1 || $mois > 12 || $jour < 1 || $jour > 31) {
        return $valeur;
    }

    return sprintf('%02d.%02d.%s', $jour, $mois, $annee);
}

/**
 * First registration, formatted for display: « 01.2025 » when the month is
 * known, the year alone otherwise.
 * The month comes from the `vehicule_date_1_mec` meta (full date sent by the
 * feeds); `mise_en_circulation` stays the year, used by the filters and sorts.
 * @param int|null $post_id Listing, defaults to the current one
 * @return string
 */
function vehili_mise_en_circulation($post_id = null)
{
    $post_id = ($post_id === null) ? get_the_ID() : $post_id;

    $date = trim((string) get_post_meta($post_id, vehili_meta_key('vehicule_date_1_mec'), true));
    $annee = trim((string) get_post_meta($post_id, vehili_meta_key('mise_en_circulation'), true));

    foreach (array($date, $annee) as $valeur) {
        $mois_annee = vehili_mois_annee($valeur);
        if ($mois_annee !== '') {
            return $mois_annee;
        }
    }

    // Mois indisponible : on se rabat sur l'année trouvée dans l'une ou l'autre
    // des valeurs, et à défaut sur la saisie brute (libellé libre).
    if (preg_match('/(?<!\d)(\d{4})(?!\d)/', $annee !== '' ? $annee : $date, $m)) {
        return $m[1];
    }

    return ($annee !== '') ? $annee : $date;
}

/**
 * Durée de garantie prête à afficher. Les flux n'envoient parfois qu'un
 * nombre : il vaut alors des années, accordées et traduites (« 2 ans »,
 * « 2 years »). Une durée déjà rédigée est rendue telle quelle.
 * @param string $valeur Valeur brute du champ garantie
 * @return string
 */
if (! function_exists('vehili_garantie_libelle')) {
    function vehili_garantie_libelle($valeur)
    {
        $valeur = trim((string) $valeur);

        if ($valeur === '' || ! is_numeric($valeur)) {
            return $valeur;
        }

        /* translators: %s: nombre d'années de garantie */
        return sprintf(_n('%s an', '%s ans', (int) $valeur, 'vehicle-listings'), $valeur);
    }
}

/**
 * Rédige une prestation du bloc « Services supplémentaires du revendeur ».
 * Les passerelles n'enregistrent que des données (clé, durée, kilométrage) :
 * la phrase est composée ici, donc dans la langue du visiteur. Les annonces
 * importées avant ce changement portent une phrase déjà rédigée, rendue
 * telle quelle.
 * @param array $prestation Entrée du JSON services_revendeur
 * @return array{label:string,valeur:string}|null
 */
if (! function_exists('vehili_service_prestation')) {
    function vehili_service_prestation($prestation)
    {
        if (! is_array($prestation)) {
            return null;
        }

        if (empty($prestation['cle'])) {
            return (! empty($prestation['label']) && ! empty($prestation['valeur']))
                ? array('label' => (string) $prestation['label'], 'valeur' => (string) $prestation['valeur'])
                : null;
        }

        $jours = isset($prestation['jours']) ? (int) $prestation['jours'] : 0;

        switch ($prestation['cle']) {

            case 'garantie':
                $mois = isset($prestation['mois']) ? (int) $prestation['mois'] : 0;
                if ($mois <= 0) {
                    return null;
                }
                /* translators: %s: nombre de mois */
                $duree = sprintf(_n('%s mois', '%s mois', $mois, 'vehicle-listings'), number_format_i18n($mois));
                $kilometrage = isset($prestation['kilometrage']) ? (int) $prestation['kilometrage'] : 0;
                if ($kilometrage > 0) {
                    /* translators: 1: durée de garantie ; 2: kilométrage */
                    $duree = sprintf(__('%1$s ou %2$s km', 'vehicle-listings'), $duree, number_format_i18n($kilometrage));
                }
                if (! empty($prestation['minimum'])) {
                    /* translators: %s: durée de garantie */
                    $duree = sprintf(__('au moins %s', 'vehicle-listings'), $duree);
                }

                return array('label' => __('Garantie', 'vehicle-listings'), 'valeur' => $duree);

            case 'echange':
                if ($jours <= 0) {
                    return null;
                }

                return array(
                    'label'  => __("Droit d'échange", 'vehicle-listings'),
                    /* translators: %s: nombre de jours */
                    'valeur' => sprintf(_n('Oui, %s jour', 'Oui, %s jours', $jours, 'vehicle-listings'), number_format_i18n($jours)),
                );

            case 'retour':
                if ($jours <= 0) {
                    return null;
                }

                return array(
                    'label'  => __('Droit de retour', 'vehicle-listings'),
                    /* translators: %s: nombre de jours */
                    'valeur' => sprintf(_n('Oui, %s jour', 'Oui, %s jours', $jours, 'vehicle-listings'), number_format_i18n($jours)),
                );

            case 'prix_inclus':
                return array(
                    'label'  => __('Prix', 'vehicle-listings'),
                    'valeur' => __("Inclus dans le prix d'achat", 'vehicle-listings'),
                );

            case 'couverture':
                $valeur = isset($prestation['valeur']) ? trim((string) $prestation['valeur']) : '';

                return ($valeur !== '') ? array('label' => __('Couverture', 'vehicle-listings'), 'valeur' => $valeur) : null;

            case 'controle':
                $points = isset($prestation['points']) ? (int) $prestation['points'] : 0;
                if ($points <= 0) {
                    return null;
                }

                return array(
                    'label'  => __('Véhicule contrôlé', 'vehicle-listings'),
                    'valeur' => sprintf(
                        /* translators: %s: nombre de points de contrôle */
                        _n('Oui, %s point passé en revue', 'Oui, %s points passés en revue', $points, 'vehicle-listings'),
                        number_format_i18n($points)
                    ),
                );
        }

        return null;
    }
}

/**
 * Normalise un texte reçu d'un flux : les <br> et fins de paragraphe
 * redeviennent des retours à la ligne, le reste du HTML est retiré.
 * @param string $valeur Valeur brute du champ
 * @return string Texte nettoyé, retours à la ligne conservés
 */
if (! function_exists('vehili_texte_flux')) {
    function vehili_texte_flux($valeur)
    {
        $texte = preg_replace('#<br\s*/?>|</p>|</li>#i', "\n", (string) $valeur);

        return trim(wp_strip_all_tags($texte));
    }
}

/**
 * Texte libre saisi par le vendeur (observations) : il n'est jamais découpé
 * en liste, seuls les paragraphes et les retours à la ligne sont conservés.
 * @param string $valeur Valeur brute du champ
 * @return string HTML échappé, prêt à être affiché
 */
if (! function_exists('vehili_texte_libre')) {
    function vehili_texte_libre($valeur)
    {
        $texte = vehili_texte_flux($valeur);

        return ($texte !== '') ? wpautop(esc_html($texte)) : '';
    }
}

/**
 * Liste d'items (équipements) découpée sur les séparateurs réellement
 * utilisés par le flux. Quand la valeur contient déjà un séparateur de ligne
 * (<br> ou retour à la ligne), il fait foi : les virgules et les
 * points-virgules appartiennent alors au libellé (« Câble de recharge pour
 * wallbox, 5 m, 11 kW »). Les flux qui envoient tout sur une seule ligne
 * restent découpés sur « ; » et « , ».
 * @param string $valeur Valeur brute du champ
 * @return string[] Libellés nettoyés, sans entrée vide
 */
if (! function_exists('vehili_liste_items')) {
    function vehili_liste_items($valeur)
    {
        $texte = vehili_texte_flux($valeur);
        if ($texte === '') {
            return array();
        }

        $separateur = (strpos($texte, "\n") !== false) ? '/\R/' : '/;|, /';

        $items = array();
        foreach (preg_split($separateur, $texte) as $item) {
            $item = trim($item, " \t\r\n,;-");
            if ($item !== '') {
                $items[] = $item;
            }
        }

        return $items;
    }
}


/**
 * Identifiant de l'ancre posée sur le bloc annonces. La recherche, le tri et
 * la pagination y renvoient : le visiteur retombe sur les résultats plutôt
 * qu'en haut de la page.
 * @return string
 */
if (! function_exists('vehili_ancre_resultats')) {
    function vehili_ancre_resultats()
    {
        $ancre = apply_filters('vehili_ancre_resultats', 'vehili-resultats');

        return sanitize_html_class($ancre, 'vehili-resultats');
    }
}

/**
 * Action des formulaires de recherche et de tri : la page d'annonces choisie
 * dans les réglages, suffixée de l'ancre de résultats. Le fragment survit à
 * l'envoi en GET, le navigateur se positionne donc directement dessus.
 * @return string URL brute, à échapper avec esc_url() à l'affichage
 */
if (! function_exists('vehili_url_annonces')) {
    function vehili_url_annonces()
    {
        $url = vehili_option_url('page_annonces');

        // Page non renseignée : le fragment seul renvoie sur la page courante.
        return $url . '#' . vehili_ancre_resultats();
    }
}

/**
 * Inline SVG icons used by the listing sidebar (agency block, contact form).
 * @param string $icon location|mail|phone|user
 * @return string SVG markup, ready to print
 */
if (! function_exists('vehili_sidebar_icon')) {
    function vehili_sidebar_icon($icon = 'mail')
    {
        $icons = array(
            'location' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>',
            'mail'     => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25H4.5a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.072 1.916l-7.5 4.615a2.25 2.25 0 01-2.256 0L3.322 8.91a2.25 2.25 0 01-1.072-1.916V6.75" /></svg>',
            'phone'    => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h1.5a2.25 2.25 0 002.25-2.25v-1.1a1.125 1.125 0 00-.852-1.09l-4.423-1.106a1.125 1.125 0 00-1.173.417l-.97 1.293a.75.75 0 01-1.21.038l-1.47-1.838a11.25 11.25 0 01-2.682-5.27l-.21-1.26a.75.75 0 01.478-.82l1.708-.683a1.125 1.125 0 00.682-1.02V3.75A1.5 1.5 0 009.332 2.3l-3.478-.869a1.125 1.125 0 00-1.347.78l-.978 3.585a2.25 2.25 0 00-.079.634z" /></svg>',
            'user'     => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>',
        );

        return isset($icons[$icon]) ? $icons[$icon] : $icons['mail'];
    }
}

/**
 * Balises autorisées pour les SVG inline du plugin.
 *
 * @return array
 */
function vehili_svg_allowed_tags()
{
    $svg = array(
        'svg' => array('xmlns' => true, 'viewbox' => true, 'viewBox' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'width' => true, 'height' => true, 'class' => true, 'aria-hidden' => true, 'style' => true),
        'path' => array('d' => true, 'fill' => true, 'stroke' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true),
        'circle' => array('cx' => true, 'cy' => true, 'r' => true, 'fill' => true, 'stroke' => true),
        'rect' => array('x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true, 'ry' => true, 'fill' => true, 'stroke' => true),
        'line' => array('x1' => true, 'y1' => true, 'x2' => true, 'y2' => true, 'fill' => true, 'stroke' => true),
        'polyline' => array('points' => true, 'fill' => true, 'stroke' => true),
    );

    return $svg;
}

/**
 * Agency details shown in the listing sidebar.
 * « Flux » reads the dealer sent with the listing and falls back, field by
 * field, on the plugin options; « Personnalisé » always reads the options.
 * @param int|null $post_id Listing, defaults to the current one
 * @return array{name:string,address:string,zip:string,city:string,email:string,phone:string,logo:string}
 */
if (! function_exists('vehili_agence_sidebar')) {
    function vehili_agence_sidebar($post_id = null)
    {
        $post_id = ($post_id === null) ? get_the_ID() : $post_id;
        $source  = vehili_option('coordonnees_a_afficher');

        $agence = array(
            'name'    => '',
            'address' => '',
            'zip'     => '',
            'city'    => '',
            'email'   => '',
            'phone'   => '',
            'logo'    => '',
        );

        if ($source === 'flux' && $post_id) {
            $agence['name']    = (string) vehili_meta('raison_sociale', $post_id);
            if ($agence['name'] === '') {
                $agence['name'] = trim(vehili_meta('prenom', $post_id) . ' ' . vehili_meta('nom', $post_id));
            }
            $agence['address'] = (string) vehili_meta('adresse', $post_id);
            $agence['zip']     = (string) vehili_meta('code_postal', $post_id);
            $agence['city']    = (string) vehili_meta('ville', $post_id);
            $agence['email']   = (string) vehili_meta('email', $post_id);
            $agence['phone']   = (string) vehili_meta('tel', $post_id);
        }

        // Options : source unique en mode « Personnalisé », repli en mode « Flux ».
        $options = array(
            'name'    => 'nom_agence_sidebar',
            'address' => 'adresse_agence_sidebar',
            'zip'     => 'cp_agence_sidebar',
            'city'    => 'ville_agence_sidebar',
            'email'   => 'email_agence_sidebar',
            'phone'   => 'telephone_agence_sidebar',
        );

        foreach ($options as $cle => $champ) {
            if (trim($agence[$cle]) === '') {
                $agence[$cle] = (string) vehili_option($champ);
            }
        }

        $agence['logo'] = vehili_option_url('logo_agence_sidebar');

        return array_map('trim', $agence);
    }
}

/**
 * Couleurs des réglages en variables CSS, pour wp_add_inline_style().
 *
 * @return string
 */
function vehili_couleurs_css()
{
    $principale = sanitize_hex_color(vehili_option('couleur_principale', '#003e70'));
    $secondaire = sanitize_hex_color(vehili_option('couleur_secondaire', '#c7d3dd'));

    return ':root{'
        . '--couleur-principale:' . ($principale ? $principale : '#003e70') . ';'
        . '--couleur-secondaire:' . ($secondaire ? $secondaire : '#c7d3dd') . ';'
        . '}';
}

/**
 * Vrai sur les écrans d'administration du plugin : liste et fiche véhicule,
 * taxonomies Marque, Catégorie, Énergie, pages Paramètres et Version pro.
 *
 * Le lite ne charge sa feuille d'administration que là ; le pro la garde
 * partout, pour les icônes de son sous-menu.
 *
 * @param string $hook Suffixe de l'écran passé à admin_enqueue_scripts
 * @return bool
 */
function vehili_ecran_du_plugin($hook = '')
{
    foreach (array('vehili-configuration', 'vehili-pro') as $page) {
        if ($hook !== '' && substr($hook, -strlen('_page_' . $page)) === '_page_' . $page) {
            return true;
        }
    }

    $ecran = function_exists('get_current_screen') ? get_current_screen() : null;
    if (! $ecran) {
        return false;
    }

    if (in_array($ecran->post_type, vehili_types_integres(), true)) {
        return true;
    }

    $taxonomies = array(vehili_taxonomy('marque'), vehili_taxonomy('categorie'), vehili_taxonomy('energie'));

    return in_array($ecran->taxonomy, $taxonomies, true);
}

/**
 * Vrai quand la page publique affiche le catalogue : fiche véhicule, ou page
 * dont le contenu porte le shortcode de liste.
 *
 * Le lite ne charge ses feuilles et scripts publics que sur ces pages ; un
 * shortcode placé ailleurs (widget, gabarit) les demande lui-même au rendu.
 * Le pro les garde partout : ses shortcodes et les thèmes enfants des
 * clients s'en servent sur n'importe quelle page.
 *
 * @return bool
 */
function vehili_charger_assets_publics()
{
    if (is_singular(vehili_types_integres())) {
        return true;
    }

    $post = get_post();

    return is_singular() && $post instanceof WP_Post && has_shortcode($post->post_content, 'vehili_property');
}

/**
 * Met en file les feuilles et scripts publics enregistrés par Vehili_Public.
 *
 * @return void
 */
function vehili_enqueue_assets_publics()
{
    foreach (array('vehili-swiper', 'vehili') as $handle) {
        if (wp_style_is($handle, 'registered')) {
            wp_enqueue_style($handle);
        }
    }

    foreach (array('vehili-swiper', 'vehili', 'vehili-searchbar', 'vehili-lightbox') as $handle) {
        if (wp_script_is($handle, 'registered')) {
            wp_enqueue_script($handle);
        }
    }
}

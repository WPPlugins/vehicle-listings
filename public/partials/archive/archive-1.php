<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Filtres publics de la liste lus dans l'URL (GET) : simple lecture, aucune
// donnée n'est modifiée, un nonce casserait les liens partagés.
// phpcs:disable WordPress.Security.NonceVerification.Recommended

$vehili_orderby = 'date';
$vehili_order = 'desc';
$vehili_meta_key = '';

if(vehili_option('ordre_par_default') == 'rand') {
    $vehili_orderby = 'rand';
    $vehili_order = 'asc';
    $vehili_meta_key = '';
}

$vehili_energie = isset($_GET['energie']) ? sanitize_title(wp_unslash($_GET['energie'])) : "";
$vehili_marque = isset($_GET['marque']) ? absint(wp_unslash($_GET['marque'])) : "";
$vehili_modele = isset($_GET['modele']) ? absint(wp_unslash($_GET['modele'])) : "";
$vehili_categorie = isset($_GET['categorie']) ? sanitize_title(wp_unslash($_GET['categorie'])) : "";

$vehili_meta_query = $vehili_tax_query = [];
if($vehili_energie) {
    $vehili_tax_query[] =  array(
        'taxonomy' => vehili_taxonomy('energie'),
        'field'    => 'slug',
        'terms'    =>  $vehili_energie ,
    );
}
if($vehili_marque) {
    $vehili_tax_query[] =  array(
        'taxonomy' => vehili_taxonomy('marque'),
        'field'    => 'term_id',
        'terms'    =>  $vehili_marque,
    );
}
if($vehili_modele) {
    $vehili_tax_query[] =  array(
        'taxonomy' => vehili_taxonomy('marque'),
        'field'    => 'term_id',
        'terms'    =>  $vehili_modele,
    );
}
if($vehili_categorie) {
    $vehili_tax_query[] =  array(
        'taxonomy' => vehili_taxonomy('categorie'),
        'field'    => 'slug',
        'terms'    =>  $vehili_categorie,
    );
}

$vehili_prixMax = isset($_GET['prixMax']) ? (string) absint(wp_unslash($_GET['prixMax'])) : "" ;
if (isset($_GET['prixMax'])) {
    $vehili_min = 1;
    $vehili_max = ($vehili_prixMax !== '' && (int) $vehili_prixMax > 0) ? (int) $vehili_prixMax : 9999999;
    $vehili_meta_query[] = array(
        'key' => vehili_meta_key('prix'),
        'value' => array($vehili_min, $vehili_max),
        'compare' => 'BETWEEN',
        'type' => 'NUMERIC'
    );
}

$vehili_kilometrageMax = isset($_GET['kilometrageMax']) ? (string) absint(wp_unslash($_GET['kilometrageMax'])) : "" ;
if (isset($_GET['kilometrageMax'])) {
    $vehili_min = 1;
    $vehili_max = ($vehili_kilometrageMax !== '' && (int) $vehili_kilometrageMax > 0) ? (int) $vehili_kilometrageMax : 9999999;
    $vehili_meta_query[] = array(
        'key' => vehili_meta_key('kilometrage'),
        'value' => array($vehili_min, $vehili_max),
        'compare' => 'BETWEEN',
        'type' => 'NUMERIC'
    );
}

$vehili_anneeMin = isset($_GET['anneeMin']) ? (string) absint(wp_unslash($_GET['anneeMin'])) : "" ;
if (isset($_GET['anneeMin'])) {
    $vehili_min = ($vehili_anneeMin !== '' && (int) $vehili_anneeMin > 0) ? (int) $vehili_anneeMin : 1970;
    $vehili_max = 2030;
    $vehili_meta_query[] = array(
        'key' => vehili_meta_key('mise_en_circulation'),
        'value' => array($vehili_min, $vehili_max),
        'compare' => 'BETWEEN',
        'type' => 'NUMERIC'
    );
}

$vehili_vehiculeUtilitaire = isset($_GET['vehiculeUtilitaire']) ? sanitize_text_field(wp_unslash($_GET['vehiculeUtilitaire'])) : "" ;
if (isset($_GET['vehiculeUtilitaire']) && $vehili_vehiculeUtilitaire == 'Oui') {
    $vehili_meta_query[] = array(
        'key' => vehili_meta_key('vehiculeGenre'),
        'value' => "Utilitaires légers",
    );
}

$vehili_sort = isset($_GET['sort']) ? sanitize_key(wp_unslash($_GET['sort'])) : "";
if (!in_array($vehili_sort, array('prix-asc', 'prix-desc'), true)) {
    $vehili_sort = "";
}
if ($vehili_sort) {
    $vehili_sorte = explode('-', $vehili_sort);
    $vehili_orderby = 'meta_value_num';
    $vehili_order = $vehili_sorte[1];
    $vehili_meta_key = vehili_meta_key($vehili_sorte[0]);
}

$vehili_paged = (get_query_var('paged')) ? absint(get_query_var('paged')) : 1;

$vehili_args = array(
    'post_type'       => vehili_post_type(),
    'paged'           => $vehili_paged,
    'posts_per_page'  => (int) vehili_option('nombre_resultats', 12),
    'tax_query'       => $vehili_tax_query,
    'meta_query'      => $vehili_meta_query,
    'order'           => $vehili_order,
    'orderby'         => $vehili_orderby,
    'meta_key'        => $vehili_meta_key,
    'meta_type'       => 'NUMERIC',
);
$vehili_query = new WP_Query($vehili_args);

?>
 <div class="iwp__property iwp__columns" id="<?php echo esc_attr(vehili_ancre_resultats()); ?>">
    <?php include(dirname(__FILE__) . '/archive-parts/searchbar.php'); ?>
    <div class="iwp__property-listing">
        <div class="iwp__property-listing__header">
            <div class="header-left">
                <p><strong><?php echo absint($vehili_query->found_posts); ?></strong> <?php ($vehili_query->found_posts > 1 ? esc_html_e('véhicules disponibles', 'vehicle-listings') : esc_html_e('véhicule disponible', 'vehicle-listings')); ?></p>
            </div>
            <div class="header-right">
                <form action="<?php echo esc_url(vehili_url_annonces()); ?>" method="get">

                    <input type="hidden" name="marque" value="<?php echo esc_attr( $vehili_marque ); ?>" />
                    <input type="hidden" name="categorie" value="<?php echo esc_attr( $vehili_categorie ); ?>" />
                    <input type="hidden" name="energie" value="<?php echo esc_attr( $vehili_energie ); ?>" />
                    <input type="hidden" name="prixMax" value="<?php echo esc_attr( $vehili_prixMax ); ?>" />
                    <input type="hidden" name="kilometrageMax" value="<?php echo esc_attr( $vehili_kilometrageMax ); ?>" />

                    <div class="boxselect">
                        <select name="sort" class="multiple-select" onchange="this.form.submit()">
                            <option value=""><?php esc_html_e('Trier', 'vehicle-listings'); ?></option>
                            <option value="prix-asc" <?php echo($vehili_sort == "prix-asc" ? "selected" : ""); ?>><?php esc_html_e('Prix croissant', 'vehicle-listings'); ?></option>
                            <option value="prix-desc" <?php echo($vehili_sort == "prix-desc" ? "selected" : ""); ?>><?php esc_html_e('Prix décroissant', 'vehicle-listings'); ?></option>
                            </select>
                        <span class="arrowselect"></span>
                    </div>
                </form>
            </div>
        </div>
        <div class="iwp__property-listing__results">

            <?php if ($vehili_query->have_posts()) : ?>
                <div class="iwp__items">
                    <?php
                        while ($vehili_query->have_posts()) :
                            $vehili_query->the_post();
                            include(dirname(__FILE__) . '/archive-parts/property-item.php');
                        endwhile;
                ?>
                </div>
            <?php else : ?>
                <div class="iwp_noresults">
                    <?php echo wp_kses_post(vehili_option('texte_no_resultats', __('Aucun résultat pour cette recherche.', 'vehicle-listings'))); ?>
                </div>
            <?php endif; ?>

            <div class="iwp__property-pagination">
                <?php
                $vehili_big = 999999999;

$vehili_pagination = paginate_links(array(
    'base' => str_replace($vehili_big, '%#%', esc_url(get_pagenum_link($vehili_big))),
    'format' => '?paged=%#%',
    'current' => max(1, get_query_var('paged')),
    'total' => $vehili_query->max_num_pages,
    'prev_text' => '«',
    'next_text' => '»',
    // Changer de page renvoie sur les résultats, pas en haut du site.
    'add_fragment' => '#' . vehili_ancre_resultats()
));

if ($vehili_pagination) {
    echo wp_kses_post($vehili_pagination);
}
?>
            </div>
        </div>
    </div>
</div>
<?php wp_reset_postdata(); ?>

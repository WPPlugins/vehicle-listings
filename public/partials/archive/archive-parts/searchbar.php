<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Formulaire de recherche public en GET : les valeurs de l'URL ne servent
// qu'à présélectionner les filtres, rien n'est enregistré.
// phpcs:disable WordPress.Security.NonceVerification.Recommended

$vehili_marques = $vehili_parentCategories = get_categories('taxonomy=' . vehili_taxonomy('marque') . '&hide_empty=0&parent=0');

// Concession mono-marque : sa marque est choisie d'office, ce qui donne au
// passage la liste des modèles dès le premier affichage au lieu d'un menu vide.
// reset() et non $marques[0] : filtré par langue, WPML renvoie le tableau avec
// les clés d'origine, l'unique marque n'y est pas forcément à l'index 0.
$vehili_marqueUnique = (is_array($vehili_marques) && count($vehili_marques) == 1) ? reset($vehili_marques) : null;

// isset() et non empty() : l'internaute qui repasse sur « Marque » doit pouvoir
// vider le filtre.
$vehili_marqueSelection = isset($_GET['marque'])
    ? absint(wp_unslash($_GET['marque']))
    : (!empty($vehili_marqueUnique->term_id) ? (int) $vehili_marqueUnique->term_id : '');

$vehili_modeleget = !empty($vehili_marqueSelection) ? (int) $vehili_marqueSelection : 0;
$vehili_modeleSelection = isset($_GET['modele']) ? absint(wp_unslash($_GET['modele'])) : 0;
$vehili_categories = get_categories('taxonomy=' . vehili_taxonomy('marque') . '&hide_empty=0&parent=' . $vehili_modeleget);
$vehili_energies = get_categories('taxonomy=' . vehili_taxonomy('energie') . '&hide_empty=0');

// La searchbar peut être incluse hors du gabarit de liste (thème enfant) :
// on initialise depuis $_GET tout ce que le template parent n'a pas fourni.
$vehili_sort = isset($vehili_sort) ? $vehili_sort : (isset($_GET['sort']) ? sanitize_key(wp_unslash($_GET['sort'])) : "");
if (!in_array($vehili_sort, array('prix-asc', 'prix-desc'), true)) {
    $vehili_sort = '';
}
$vehili_energie = isset($vehili_energie) ? $vehili_energie : (isset($_GET['energie']) ? sanitize_title(wp_unslash($_GET['energie'])) : "");
$vehili_kilometrageMax = isset($vehili_kilometrageMax) ? $vehili_kilometrageMax : (isset($_GET['kilometrageMax']) ? absint(wp_unslash($_GET['kilometrageMax'])) : "");
$vehili_prixMax = isset($vehili_prixMax) ? $vehili_prixMax : (isset($_GET['prixMax']) ? absint(wp_unslash($_GET['prixMax'])) : "");
$vehili_anneeMin = isset($vehili_anneeMin) ? $vehili_anneeMin : (isset($_GET['anneeMin']) ? absint(wp_unslash($_GET['anneeMin'])) : "");
$vehili_vehiculeUtilitaire = isset($vehili_vehiculeUtilitaire) ? $vehili_vehiculeUtilitaire : (isset($_GET['vehiculeUtilitaire']) ? sanitize_text_field(wp_unslash($_GET['vehiculeUtilitaire'])) : "");
?>

<div class="iwp__searchbar">
    <aside class="iwp__searchbar-aside">
        <form action="<?php echo esc_url(vehili_url_annonces()); ?>" method="get">
            <input type="hidden" name="sort" value="<?php echo esc_attr( $vehili_sort ); ?>" />

            <div class="iwp__searchbar-aside__group">
                <?php
                $vehili_modeles_par_marque = array();
                foreach ($vehili_marques as $vehili_parent_marque) {
                    $vehili_enfants = array();
                    foreach (get_categories('taxonomy=' . vehili_taxonomy('marque') . '&hide_empty=0&parent=' . (int) $vehili_parent_marque->term_id) as $vehili_enfant) {
                        $vehili_enfants[] = array('id' => (int) $vehili_enfant->term_id, 'name' => $vehili_enfant->name);
                    }
                    $vehili_modeles_par_marque[(int) $vehili_parent_marque->term_id] = $vehili_enfants;
                }
            ?>
                <select name="marque" class="multiple-select" id="parentCategories" data-vehili-categories="<?php echo esc_attr(wp_json_encode($vehili_modeles_par_marque)); ?>" data-vehili-modele-label="<?php echo esc_attr__('Sélectionner un modèle', 'vehicle-listings'); ?>">
                    <option value=""><?php esc_html_e('Marque', 'vehicle-listings'); ?></option>
                    <?php foreach ($vehili_marques as $vehili_field) :  ?>
                        <option value="<?php echo absint($vehili_field->term_id); ?>" <?php echo($vehili_field->term_id == $vehili_marqueSelection ? "selected" : ""); ?>><?php echo esc_html(ucfirst($vehili_field->{"name"})); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="iwp__searchbar-aside__group">
                <select name="modele" class="multiple-select" id="childCategories">
                    <option value=""><?php esc_html_e('Modèle', 'vehicle-listings'); ?></option>
                    <?php if(!empty($vehili_marqueSelection)): ?>
                    <?php foreach ($vehili_categories as $vehili_field) : ?>
                        <option value="<?php echo absint($vehili_field->term_id); ?>" <?php echo($vehili_field->term_id == $vehili_modeleSelection ? "selected" : ""); ?>><?php echo esc_html(ucfirst($vehili_field->name)); ?></option>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="iwp__searchbar-aside__group">
                <select name="energie" class="multiple-select">
                    <option value=""><?php esc_html_e('Energie', 'vehicle-listings'); ?></option>
                    <?php foreach ($vehili_energies as $vehili_field) :  ?>
                        <option value="<?php echo esc_attr($vehili_field->{"slug"}); ?>" <?php echo($vehili_field->{"slug"} == $vehili_energie ? "selected" : ""); ?>><?php echo esc_html(ucfirst($vehili_field->{"name"})); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="iwp__searchbar-aside__group">
                <div>
                    <input type="text" name="kilometrageMax" value="<?php echo esc_attr( $vehili_kilometrageMax ); ?>" placeholder="<?php esc_attr_e('Km max.', 'vehicle-listings'); ?>">
                </div>
            </div>
            <div class="iwp__searchbar-aside__group">
                <div>
                    <input type="text" name="prixMax" value="<?php echo esc_attr( $vehili_prixMax ); ?>" placeholder="<?php esc_attr_e('Prix max.', 'vehicle-listings'); ?>">
                </div>
            </div>
            <div class="iwp__searchbar-aside__group">
                <div>
                    <input type="text" name="anneeMin" value="<?php echo esc_attr( $vehili_anneeMin ); ?>" placeholder="<?php esc_attr_e('Année min.', 'vehicle-listings'); ?>">
                </div>
            </div>
            <div class="iwp__searchbar-aside__group aside-group-btn">
                <button type="submit" name="submit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <span><?php esc_html_e('Rechercher', 'vehicle-listings'); ?></span>
                </button>
            </div>
            <div class="iwp__searchbar-check">
                <input type="checkbox" id="iwp-vehicule-utilitaire" name="vehiculeUtilitaire" value="Oui" <?php echo($vehili_vehiculeUtilitaire == "Oui" ? "checked" : ""); ?>>
                <label for="iwp-vehicule-utilitaire"><?php esc_html_e('Véhicule utilitaire', 'vehicle-listings'); ?></label>
            </div>


        </form>
    </aside>
</div>

<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Carte prix de la sidebar : montant, garantie, référence, puis coordonnées de
 * l'agence (bloc repris de la fiche ImmoWP).
 */

$vehili_iwp_prix     = vehili_meta('prix');
$vehili_iwp_prix_tva = get_post_meta(get_the_ID(), vehili_meta_key('prix_tva'), true);
$vehili_reference = vehili_meta('reference');

$vehili_iwp_garantie = vehili_garantie_libelle(vehili_meta('garantie'));

$vehili_agence = (vehili_option('coordonnees_a_afficher') != "aucune") ? vehili_agence_sidebar() : array();
$vehili_agence_lignes = !empty($vehili_agence) ? array_filter(array(
    $vehili_agence['name'],
    $vehili_agence['address'],
    $vehili_agence['city'],
    $vehili_agence['email'],
    $vehili_agence['phone'],
)) : array();
?>
<?php if(!empty($vehili_iwp_prix) || !empty($vehili_agence_lignes)) : ?>
    <div class="iwp__sidebar-price iwp__price-card">
        <?php if(!empty($vehili_iwp_prix)) : ?>
            <span class="iwp__sidebar-price__label"><?php esc_html_e('Prix du véhicule', 'vehicle-listings'); ?></span>
            <div class="iwp__sidebar-price__amount">
                <?php echo wp_kses_post(vehili_prix(is_numeric($vehili_iwp_prix) ? number_format((float) $vehili_iwp_prix, 0, ",", " ") : $vehili_iwp_prix, '&nbsp;')); ?>
            </div>
            <?php if(!empty($vehili_iwp_prix_tva) || !empty($vehili_iwp_garantie) || !empty($vehili_reference)) : ?>
                <ul class="iwp__sidebar-price__details">
                    <?php if(!empty($vehili_iwp_prix_tva)) : ?>
                        <li><?php /* translators: 1: libellé ; 2: montant */ echo wp_kses_post(sprintf(__('%1$s : %2$s', 'vehicle-listings'), __('TVA', 'vehicle-listings'), vehili_prix(is_numeric($vehili_iwp_prix_tva) ? number_format((float) $vehili_iwp_prix_tva, 0, ",", " ") : $vehili_iwp_prix_tva, '&nbsp;'))); ?></li>
                    <?php endif; ?>
                    <?php if(!empty($vehili_iwp_garantie)) : ?>
                        <li><?php /* translators: 1: libellé ; 2: durée de garantie */ echo wp_kses_post(sprintf(__('%1$s : %2$s', 'vehicle-listings'), __('Garantie', 'vehicle-listings'), esc_html($vehili_iwp_garantie))); ?></li>
                    <?php endif; ?>
                    <?php if(!empty($vehili_reference)) : ?>
                        <li><?php esc_html_e('Réf.', 'vehicle-listings'); ?> <?php echo esc_html($vehili_reference); ?></li>
                    <?php endif; ?>
                </ul>
            <?php endif; ?>
        <?php endif; ?>

        <?php if(!empty($vehili_agence_lignes)) : ?>
            <?php if(!empty($vehili_iwp_prix)) : ?><div class="iwp__price-separator"></div><?php endif; ?>

            <div class="iwp__sidebar-agence">
                <div class="iwp__sidebar-agence__header">
                    <?php if(!empty($vehili_agence['logo'])) : ?>
                        <div class="iwp__sidebar-agence__image">
                            <img src="<?php echo esc_url($vehili_agence['logo']); ?>" alt="<?php echo esc_attr($vehili_agence['name']); ?>" loading="lazy" />
                        </div>
                    <?php endif; ?>
                    <div class="iwp__sidebar-agence__content">
                        <?php if(!empty($vehili_agence['name'])) : ?>
                            <h3><?php echo esc_html($vehili_agence['name']); ?></h3>
                        <?php endif; ?>
                        <?php if(!empty($vehili_agence['address']) || !empty($vehili_agence['city'])) : ?>
                            <div class="iwp__contact-line">
                                <span class="iwp__contact-icon"><?php echo wp_kses(vehili_sidebar_icon('location'), vehili_svg_allowed_tags()); ?></span>
                                <span class="iwp__contact-text">
                                    <?php if(!empty($vehili_agence['address'])) : ?>
                                        <?php echo esc_html($vehili_agence['address']); ?><br>
                                    <?php endif; ?>
                                    <?php echo esc_html(trim($vehili_agence['zip'] . ' ' . $vehili_agence['city'])); ?>
                                </span>
                            </div>
                        <?php endif; ?>
                        <?php if(!empty($vehili_agence['email'])) : ?>
                            <div class="iwp__contact-line">
                                <span class="iwp__contact-icon"><?php echo wp_kses(vehili_sidebar_icon('mail'), vehili_svg_allowed_tags()); ?></span>
                                <a class="agent-email" href="mailto:<?php echo esc_attr($vehili_agence['email']); ?>"><?php echo esc_html($vehili_agence['email']); ?></a>
                            </div>
                        <?php endif; ?>
                        <?php if(!empty($vehili_agence['phone'])) : ?>
                            <div class="iwp__contact-line">
                                <span class="iwp__contact-icon"><?php echo wp_kses(vehili_sidebar_icon('phone'), vehili_svg_allowed_tags()); ?></span>
                                <a class="agent-tel" href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $vehili_agence['phone'])); ?>"><?php echo esc_html($vehili_agence['phone']); ?></a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

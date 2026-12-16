<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Programme qualité rattaché à l'annonce par le flux (« Mercedes-Benz
// Certified »...) : logo, description et prestations. Écrit en JSON par les
// passerelles qui le portent, AutoScout24 aujourd'hui.
$vehili_services = json_decode((string) get_post_meta(get_the_ID(), vehili_meta_key('services_revendeur'), true), true);
if (!is_array($vehili_services) || empty($vehili_services['nom'])) {
    return;
}

// Les prestations sont enregistrées sous forme de données : le libellé est
// rédigé ici, dans la langue du visiteur.
$vehili_prestations = array();
if (!empty($vehili_services['prestations']) && is_array($vehili_services['prestations'])) {
    foreach ($vehili_services['prestations'] as $vehili_prestation) {
        $vehili_ligne = vehili_service_prestation($vehili_prestation);
        if (!empty($vehili_ligne)) {
            $vehili_prestations[] = $vehili_ligne;
        }
    }
}

$vehili_avantages = array();
if (!empty($vehili_services['avantages']) && is_array($vehili_services['avantages'])) {
    $vehili_avantages = array_filter(array_map('strval', $vehili_services['avantages']));
}
?>
<div class="iwp__block iwp__block-services iwp__card">
    <div class="iwp__card-header">
        <h2><?php esc_html_e('Services supplémentaires du revendeur', 'vehicle-listings'); ?></h2>
    </div>
    <div class="iwp__card-body">
        <?php if (!empty($vehili_services['logo'])) : ?>
            <div class="iwp__services-logo">
                <img src="<?php echo esc_url($vehili_services['logo']); ?>" alt="<?php echo esc_attr($vehili_services['nom']); ?>" loading="lazy" />
            </div>
        <?php endif; ?>

        <h3 class="iwp__services-nom">
            <?php if (!empty($vehili_services['url'])) : ?>
                <a href="<?php echo esc_url($vehili_services['url']); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($vehili_services['nom']); ?></a>
            <?php else : ?>
                <?php echo esc_html($vehili_services['nom']); ?>
            <?php endif; ?>
        </h3>

        <?php if (!empty($vehili_services['description'])) : ?>
            <p class="iwp__services-description"><?php echo esc_html($vehili_services['description']); ?></p>
        <?php endif; ?>

        <?php if (!empty($vehili_prestations)) : ?>
            <ul class="iwp__services-list">
                <?php foreach ($vehili_prestations as $vehili_prestation) : ?>
                    <li>
                        <?php
                            // Le séparateur suit la langue : « Garantie : 24 mois »
                            // en français, « Warranty: 24 months » en anglais.
                            echo wp_kses_post(sprintf(
                                /* translators: 1: libellé de la prestation ; 2: valeur */
                                __('%1$s : %2$s', 'vehicle-listings'),
                                '<span class="iwp__services-label">' . esc_html($vehili_prestation['label']) . '</span>',
                                '<span class="iwp__services-valeur">' . esc_html($vehili_prestation['valeur']) . '</span>'
                            ));
                        ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php if (!empty($vehili_avantages)) : ?>
            <ul class="iwp__services-list">
                <?php foreach ($vehili_avantages as $vehili_avantage) : ?>
                    <li><?php echo esc_html($vehili_avantage); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>

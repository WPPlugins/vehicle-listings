<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Thème bloc (Twenty Twenty-Five...) : get_header() est déprécié et ne rend
// ni le <head> ni les styles. On imprime le document et on insère les parties
// du thème ; un thème classique garde get_header()/get_footer().
$vehili_block_theme = function_exists('wp_is_block_theme') && wp_is_block_theme();

if ($vehili_block_theme) {
    ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class('vehili-single'); ?>>
<?php wp_body_open(); ?>
<?php block_template_part('header'); ?>
<?php
} else {
    get_header();
}

$vehili_bonuses = array(
    'exclusivite' => get_post_meta(get_the_ID(), vehili_meta_key('exclusivite'), true) === '1',
    'coup_coeur'  => get_post_meta(get_the_ID(), vehili_meta_key('coup_coeur'), true) === '1',
);
$vehili_offre = (string) get_post_meta(get_the_ID(), vehili_meta_key('offre'), true);
$vehili_type  = (string) get_post_meta(get_the_ID(), vehili_meta_key('type_vehicule'), true);
$vehili_photos        = vehili_photos();
$vehili_photos_count  = count($vehili_photos);
$vehili_gallery_clic  = (bool) vehili_option('gallery_clic');
$vehili_show_sidebar  = (bool) vehili_option('show_sidebar');

?>

<div class="iwp__property iwp__property-full">
    <div class="iwp__header">
        <?php if(vehili_option('fil_dariane')) : ?>
            <div class="iwp__header-breadcrumb">
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Accueil', 'vehicle-listings'); ?></a></li>
                    <li><a href="<?php echo esc_url(vehili_option_url('page_annonces')); ?>"><?php esc_html_e('Occasion & neuf', 'vehicle-listings'); ?></a></li>
                    <li><span><?php echo esc_html(get_the_title()); ?></span></li>
                </ul>
            </div>
        <?php endif; ?>
        <?php if(vehili_option('show_meta')) : ?>
            <div class="iwp__header-meta">
                <ul>
                    <?php if(!empty($vehili_bonuses['exclusivite'])) : ?>
                        <li class="iwp__heart"><?php esc_html_e('Exclusivite', 'vehicle-listings'); ?></li>
                    <?php elseif(!empty($vehili_bonuses['coup_coeur'])) : ?>
                        <li class="iwp__heart"><?php esc_html_e('Coup de coeur', 'vehicle-listings'); ?></li>
                    <?php endif; ?>
                    <?php if(!empty($vehili_type)) : ?>
                        <li class="iwp_type"><?php echo esc_html($vehili_type); ?></li>
                    <?php endif; ?>
                    <?php if(!empty($vehili_offre)) : ?>
                        <li class="iwp_status"><?php echo esc_html($vehili_offre); ?></li>
                    <?php endif; ?>
                </ul>
            </div>
        <?php endif; ?>
        <div class="iwp__header-title">
            <div class="iwp__header-title__address">
                <h1><?php echo esc_html(get_the_title()); ?> </h1>
                <div class="iwp__header-title__caracteristiques">
                    <?php
                        $vehili_mise_en_circulation = vehili_mise_en_circulation();
                        $vehili_kilometrage         = vehili_meta('kilometrage');
                        $vehili_carrosserie         = vehili_meta('carrosserie');
                        $vehili_boite               = vehili_meta('boite');
                        $vehili_energie             = vehili_meta('energie');
                    ?>
                    <?php if($vehili_mise_en_circulation) : ?><div><?php echo esc_html($vehili_mise_en_circulation); ?></div><?php endif; ?>
                    <?php if($vehili_kilometrage) : ?><div><?php echo esc_html((is_numeric($vehili_kilometrage) ? number_format((float) $vehili_kilometrage, 0, '', ' ') : $vehili_kilometrage) . " Km"); ?></div><?php endif; ?>
                    <?php if($vehili_carrosserie) : ?><div><?php echo esc_html($vehili_carrosserie); ?></div><?php endif; ?>
                    <?php if($vehili_boite) : ?><div><?php echo esc_html($vehili_boite); ?></div><?php endif; ?>
                    <?php if($vehili_energie) : ?><div><?php echo esc_html($vehili_energie); ?></div><?php endif; ?>
                </div>
            </div>
            <?php // Avec la sidebar, le prix est porté par la carte prix, en face du slider. ?>
            <?php if(! $vehili_show_sidebar) : ?>
                <div class="iwp__header-title__price">
                    <span class="iwp_price"><?php $vehili_prix = vehili_meta('prix'); echo wp_kses_post(vehili_prix(is_numeric($vehili_prix) ? number_format((float) $vehili_prix, 0, ",", " ") : $vehili_prix, "")); ?></span>
                </div>
            <?php endif; ?>
        </div>
        <?php // Accroche commerciale envoyée par le flux, en bandeau sous le titre. ?>
        <?php $vehili_accroche = trim((string) get_post_meta(get_the_ID(), vehili_meta_key('accroche'), true)); ?>
        <?php if(vehili_option('show_accroche') && $vehili_accroche !== '') : ?>
            <div class="iwp__header-accroche"><?php echo esc_html($vehili_accroche); ?></div>
        <?php endif; ?>
    </div>

    <div class="iwp__content">
        <div class="iwp__row">
            <?php if($vehili_show_sidebar && vehili_option('emplacement_sidebar')) : ?>
                <?php include(dirname(__FILE__) . '/single-parts/sidebar.php'); ?>
            <?php endif; ?>

            <div class="iwp__main <?php echo(! $vehili_show_sidebar ? "iwp__full" : ""); ?>">
                <!-- Galerie -->

                    <?php if($vehili_photos) : ?>
                        <?php if(vehili_option('gallery_swiper_grid') == 'swiper') : ?>
                            <div class="iwp__header-swiper <?php echo(empty(vehili_option('gallery_contain_cover')) ? "swiper-contain" : ""); ?>" id="gallery--header-swipper" data-vehili-gallery>
                                <?php if($vehili_photos_count > 1) : ?>
                                    <div class="iwp__gallery-count">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                                        <?php echo esc_html($vehili_photos_count); ?> <?php esc_html_e('photos', 'vehicle-listings'); ?>
                                    </div>
                                <?php endif; ?>
                                <div class="swiper vehili-swiper">
                                    <div class="swiper-wrapper">
                                        <?php foreach($vehili_photos as $vehili_image) : ?>
                                            <?php
                                                $vehili_size = @getimagesize($vehili_image);
                                                $vehili_width = $vehili_size ? $vehili_size[0] : '';
                                                $vehili_height = $vehili_size ? $vehili_size[1] : '';
                                            ?>
                                            <div class="swiper-slide">
                                                <?php if($vehili_gallery_clic) : ?>
                                                    <a href="<?php echo esc_url($vehili_image); ?>"
                                                        data-pswp-src="<?php echo esc_url($vehili_image); ?>"
                                                        data-pswp-width="<?php echo esc_attr($vehili_width); ?>"
                                                        data-pswp-height="<?php echo esc_attr($vehili_height); ?>">
                                                        <img src="<?php echo esc_url($vehili_image); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" />
                                                    </a>
                                                <?php else : ?>
                                                    <img src="<?php echo esc_url($vehili_image); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" />
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="swiper-pagination"></div>
                                    <?php // Chevrons en SVG : certains thèmes masquent le glyphe ::after de Swiper. ?>
                                    <div class="swiper-button-prev"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg></div>
                                    <div class="swiper-button-next"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg></div>
                                </div>
                            </div>
                        <?php else : ?>
                            <div class="iwp__header-gallery" id="gallery--header-home">
                                <?php $vehili_count_images = 0; ?>
                                <?php foreach($vehili_photos as $vehili_image) : ?>
                                    <?php
                                        $vehili_count_images++;
                                        $vehili_size = @getimagesize($vehili_image);
                                        $vehili_width = $vehili_size ? $vehili_size[0] : '';
                                        $vehili_height = $vehili_size ? $vehili_size[1] : '';
                                    ?>
                                    <div class="figure-item">
                                        <?php if($vehili_gallery_clic) : ?>
                                            <a href="<?php echo esc_url($vehili_image); ?>"
                                                data-pswp-src="<?php echo esc_url($vehili_image); ?>"
                                                data-pswp-width="<?php echo esc_attr($vehili_width); ?>"
                                                data-pswp-height="<?php echo esc_attr($vehili_height); ?>">
                                                <img src="<?php echo esc_url($vehili_image); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" />
                                                <?php if($vehili_count_images == 5 && $vehili_photos_count > 5): ?>
                                                    <div class="hover_grid">+<?php echo esc_html($vehili_photos_count - $vehili_count_images); ?></div>
                                                <?php endif; ?>
                                            </a>
                                        <?php else : ?>
                                            <img src="<?php echo esc_url($vehili_image); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" />
                                            <?php if($vehili_count_images == 5 && $vehili_photos_count > 5): ?>
                                                <div class="hover_grid">+<?php echo esc_html($vehili_photos_count - $vehili_count_images); ?></div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                <!-- Résumé (plusieurs blocs thématiques) -->
                <?php include(dirname(__FILE__) . '/single-parts/resume.php'); ?>
                <!-- Equipements -->
                <?php if(vehili_option('show_equipements') && !empty(vehili_meta('equipements'))) : ?>
                    <?php include(dirname(__FILE__) . '/single-parts/equipements.php'); ?>
                <?php endif; ?>
                <!-- Groupes Equipements -->
                <?php if(vehili_option('show_groupes_equipements') && !empty(vehili_meta('groupe_equipements'))) : ?>
                    <?php include(dirname(__FILE__) . '/single-parts/groupes_equipements.php'); ?>
                <?php endif; ?>
                <!-- Observations -->
                <?php if(vehili_option('show_observations') && !empty(vehili_meta('observations'))) : ?>
                    <?php include(dirname(__FILE__) . '/single-parts/observations.php'); ?>
                <?php endif; ?>
                <!-- Services supplémentaires du revendeur -->
                <?php if(vehili_option('show_services_revendeur')) : ?>
                    <?php include(dirname(__FILE__) . '/single-parts/services_revendeur.php'); ?>
                <?php endif; ?>
            </div>

            <?php if($vehili_show_sidebar && !vehili_option('emplacement_sidebar')) : ?>
                <?php include(dirname(__FILE__) . '/single-parts/sidebar.php'); ?>
            <?php endif; ?>
        </div>
    </div>

    <?php include(dirname(__FILE__) . '/single-parts/similaires.php'); ?>
</div>
<?php
if ($vehili_block_theme) {
    block_template_part('footer');
    wp_footer();
    ?></body>
</html><?php
} else {
    get_footer();
}

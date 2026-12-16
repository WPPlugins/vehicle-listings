<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="iwp__item">
    <a href="<?php echo esc_url(get_permalink()); ?>">
        <div class="iwp__item-header">
            <div class="iwp__item-image">
                <?php
                    if (has_post_thumbnail(get_the_ID())) {
                        $vehili_image = get_the_post_thumbnail_url(get_the_ID(), 'post-thumbnail');
                    } else {
                        $vehili_image = wp_get_attachment_image_src((int) vehili_option('image_par_default'), 'medium');

                        if($vehili_image) {
                            $vehili_image = $vehili_image[0];
                        }
                    }
    ?>
                <?php if($vehili_image) : ?>
                    <img src="<?php echo esc_url($vehili_image); ?>" alt="<?php echo esc_html(get_the_title()); ?>" />
                <?php endif; ?>
            </div>
        </div>
        <div class="iwp__item-content">
            <div class="iwp__item-text">
                <h3> <?php echo esc_html(get_the_title()); ?> </h3>
                <p class="version">
                    <?php echo esc_html(get_post_meta(get_the_ID(), vehili_meta_key('version'), true)); ?>
                </p>
                <p class="price">
                    <?php $vehili_prix = get_post_meta(get_the_ID(), vehili_meta_key('prix'), true); echo wp_kses_post(vehili_prix(is_numeric($vehili_prix) ? number_format((float) $vehili_prix, 0, '', ' ') : $vehili_prix, ' ', '<span>' . vehili_devise() . '</span>')); ?>
                </p>
                <?php
                    // Certains flux n'envoient qu'un nombre (durée en années).
                    $vehili_garantie = vehili_garantie_libelle(vehili_meta('garantie'));
                    $vehili_garantie_mot = __('Garantie', 'vehicle-listings');
                    if($vehili_garantie && stripos($vehili_garantie, 'garantie') === false && stripos($vehili_garantie, $vehili_garantie_mot) === false) {
                        $vehili_garantie = $vehili_garantie_mot . ' ' . $vehili_garantie;
                    }
                ?>
                <?php if($vehili_garantie) : ?>
                    <p class="garantie">
                        <?php echo esc_html($vehili_garantie); ?>
                    </p>
                <?php endif; ?>
            </div>

            <div class="iwp__item-overview">
                <?php $vehili_mise_en_circulation = vehili_mise_en_circulation(); ?>
                <?php if($vehili_mise_en_circulation) : ?>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                        <span><?php echo esc_html($vehili_mise_en_circulation); ?></span>
                    </div>
                <?php endif; ?>
                <?php if(vehili_meta('kilometrage')) : ?>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 14 4-4"></path><path d="M3.34 19a10 10 0 1 1 17.32 0"></path></svg>
                        <span><?php $vehili_kilometrage = vehili_meta('kilometrage'); echo esc_html((is_numeric($vehili_kilometrage) ? number_format((float) $vehili_kilometrage, 0, '', ' ') : $vehili_kilometrage) . " Km"); ?></span>
                    </div>
                <?php endif; ?>
                <?php if(vehili_meta('energie')) : ?>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="3" y1="22" x2="15" y2="22"></line><line x1="4" y1="9" x2="14" y2="9"></line><path d="M14 22V4a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v18"></path><path d="M14 13h2a2 2 0 0 1 2 2v2a2 2 0 0 0 2 2 2 2 0 0 0 2-2V9.83a2 2 0 0 0-.59-1.42L18 5"></path></svg>
                        <span><?php echo esc_html(vehili_meta('energie')); ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </a>
</div>
<?php wp_reset_postdata(); ?>

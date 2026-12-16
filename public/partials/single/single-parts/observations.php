<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="iwp__block iwp__block-observations iwp__card iwp__close">
    <div class="iwp__card-header">
        <h2><?php esc_html_e('Observations', 'vehicle-listings'); ?></h2>
        <svg viewbox="0 0 24 24" height="24" width="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="min-width: 24px; min-height: 24px; width: 24px; height: 24px; transition-duration: 300ms;" class="toggle-icon"><path d="M7.41 15.41L12 10.83l4.59 4.58L18 14l-6-6-6 6 1.41 1.41z"></path></svg>
    </div>
    <div class="iwp__card-body">
        <?php
            // Texte libre rédigé par le vendeur : paragraphes et retours à la
            // ligne conservés, jamais découpé en liste.
            echo wp_kses_post(vehili_texte_libre(vehili_meta('observations')));
        ?>
    </div>
</div>

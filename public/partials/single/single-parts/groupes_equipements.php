<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="iwp__block iwp__block-details iwp__card iwp__close">
    <div class="iwp__card-header">
        <h2><?php esc_html_e('Groupes équipements', 'vehicle-listings'); ?></h2>
        <svg viewbox="0 0 24 24" height="24" width="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="min-width: 24px; min-height: 24px; width: 24px; height: 24px; transition-duration: 300ms;" class="toggle-icon"><path d="M7.41 15.41L12 10.83l4.59 4.58L18 14l-6-6-6 6 1.41 1.41z"></path></svg>
    </div>
    <div class="iwp__card-body ">
        <ul>
            <?php
                $vehili_equipements = preg_split('/<br\s*\/?>|\r\n|\r|\n|- /i', (string) vehili_meta('groupe_equipements'));
                foreach($vehili_equipements as $vehili_equipement) {
                    $vehili_equipement = trim(wp_strip_all_tags($vehili_equipement), " \t,;-");
                    if(empty($vehili_equipement))
                        continue;
                    echo "<li>" . esc_html($vehili_equipement) . "</li>";
                }
            ?>
        </ul>
    </div>
</div>

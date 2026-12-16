<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if(vehili_option('afficher_les_annonces_similaires')) :
?>
    <?php
        $vehili_nombre_annonces = (int) vehili_option('nombres_annonces_similaires', 3);

        $vehili_args = array(
            'post_type' => vehili_post_type(),
            'posts_per_page' => $vehili_nombre_annonces,
            'post__not_in' => array(get_the_ID()),
            'orderby' => 'rand',
        );

        $vehili_similaires_query = new WP_Query($vehili_args);
        if($vehili_similaires_query->have_posts()) :
    ?>
        <div class="iwp__similars">
            <div class="iwp__similars-head">
                <p class="iwp__similars-eyebrow"><?php esc_html_e('À découvrir aussi', 'vehicle-listings'); ?></p>
                <h2><?php esc_html_e('Annonces similaires', 'vehicle-listings'); ?></h2>
            </div>
            <div class="iwp__items">
                <?php
                    while ($vehili_similaires_query->have_posts()) {
                        $vehili_similaires_query->the_post();
                        include( dirname(__DIR__, 2) .'/archive/archive-parts/property-item.php');
                    }
                    wp_reset_postdata();
                ?>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>

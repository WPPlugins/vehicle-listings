<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Les flux qui distinguent la série des options écrivent le détail groupé dans
// `equipements_groupes` (JSON). Les autres n'ont que la liste à plat, affichée
// alors sans titre de section.
$vehili_groupes_equipements = json_decode((string) get_post_meta(get_the_ID(), vehili_meta_key('equipements_groupes'), true), true);
if (!is_array($vehili_groupes_equipements)) {
    $vehili_groupes_equipements = array();
}

// Les passerelles enregistrent une clé de section (« serie », « option ») :
// le titre est écrit ici, dans la langue du visiteur. Les annonces importées
// avant ce changement portent le titre rédigé, repris tel quel.
$vehili_titres_sections = array(
    'serie'  => __('Équipement standard', 'vehicle-listings'),
    'option' => __('Équipement en option', 'vehicle-listings'),
);

$vehili_sections = array();
foreach ($vehili_groupes_equipements as $vehili_groupe) {
    if (empty($vehili_groupe['items']) || !is_array($vehili_groupe['items'])) {
        continue;
    }

    $vehili_cle = !empty($vehili_groupe['cle']) ? (string) $vehili_groupe['cle'] : '';
    $vehili_titre = isset($vehili_titres_sections[$vehili_cle])
        ? $vehili_titres_sections[$vehili_cle]
        : (!empty($vehili_groupe['titre']) ? (string) $vehili_groupe['titre'] : '');

    if ($vehili_titre === '') {
        continue;
    }

    $vehili_sections[] = array(
        'titre' => $vehili_titre,
        'items' => array_filter(array_map('strval', $vehili_groupe['items'])),
    );
}

if (empty($vehili_sections)) {
    // Les flux fournissent la liste séparée par des <br>, des retours à la
    // ligne, des points-virgules ou des virgules selon les passerelles.
    $vehili_sections[] = array(
        'titre' => '',
        'items' => vehili_liste_items(vehili_meta('equipements')),
    );
}
?>
<div class="iwp__block iwp__block-details iwp__card iwp__close">
    <div class="iwp__card-header">
        <h2><?php esc_html_e('Équipements', 'vehicle-listings'); ?></h2>
        <svg viewbox="0 0 24 24" height="24" width="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="min-width: 24px; min-height: 24px; width: 24px; height: 24px; transition-duration: 300ms;" class="toggle-icon"><path d="M7.41 15.41L12 10.83l4.59 4.58L18 14l-6-6-6 6 1.41 1.41z"></path></svg>
    </div>
    <div class="iwp__card-body">
        <?php foreach ($vehili_sections as $vehili_section) : ?>
            <?php if ($vehili_section['titre'] !== '') : ?>
                <h3 class="iwp__equipements-titre"><?php echo esc_html($vehili_section['titre']); ?></h3>
            <?php endif; ?>
            <ul>
                <?php foreach ($vehili_section['items'] as $vehili_iwp_equipement) : ?>
                    <li><?php echo esc_html($vehili_iwp_equipement); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endforeach; ?>
    </div>
</div>

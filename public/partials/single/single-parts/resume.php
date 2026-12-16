<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$vehili_num = function ($vehili_valeur) {
    return is_numeric($vehili_valeur) ? number_format((float) $vehili_valeur, 0, ',', ' ') : $vehili_valeur;
};

// Mesure chiffrée suivie de son unité : les décimales inutiles sont retirées
// (66.5 => « 66,5 kWh », 100.0 => « 100 kW »), une saisie non numérique est
// rendue telle quelle et une valeur absente laisse la ligne vide.
$vehili_mesure = function ($vehili_valeur, $vehili_unite, $vehili_decimales = 1) {
    $vehili_valeur = trim((string) $vehili_valeur);
    if ($vehili_valeur === '') {
        return '';
    }
    if (!is_numeric($vehili_valeur)) {
        return $vehili_valeur;
    }
    $vehili_nombre = (float) $vehili_valeur;
    $vehili_decimales = (floor($vehili_nombre) == $vehili_nombre) ? 0 : $vehili_decimales;

    return number_format($vehili_nombre, $vehili_decimales, ',', ' ') . ' ' . $vehili_unite;
};

// Durée de recharge donnée en minutes : « 45 min », « 6 h 45 ».
$vehili_iwp_duree = function ($vehili_minutes) {
    $vehili_minutes = (int) $vehili_minutes;
    if ($vehili_minutes <= 0) {
        return '';
    }
    if ($vehili_minutes < 60) {
        return $vehili_minutes . ' min';
    }

    $vehili_reste = $vehili_minutes % 60;

    return intdiv($vehili_minutes, 60) . ' h' . ($vehili_reste ? ' ' . sprintf('%02d', $vehili_reste) : '');
};

// Ligne de recharge condensée : « 11 kW · Type 2 · 6 h 45 ».
$vehili_recharge = function ($vehili_puissance, $vehili_prise, $vehili_duree) use ($vehili_mesure, $vehili_iwp_duree) {
    $vehili_parties = array_filter(array(
        $vehili_mesure($vehili_puissance, 'kW'),
        trim((string) $vehili_prise),
        $vehili_iwp_duree($vehili_duree),
    ));

    return implode(' · ', $vehili_parties);
};

$vehili_prix = vehili_meta('prix');
$vehili_prix_tva = get_post_meta(get_the_ID(), vehili_meta_key('prix_tva'), true);
$vehili_kilometrage = vehili_meta('kilometrage');

// Certains flux n'envoient qu'un nombre (durée en années).
$vehili_garantie = vehili_garantie_libelle(vehili_meta('garantie'));

$vehili_puissance_kw = get_post_meta(get_the_ID(), vehili_meta_key('puissance_kw'), true);
$vehili_consommation = get_post_meta(get_the_ID(), vehili_meta_key('consommation'), true);
$vehili_controle_technique_date = get_post_meta(get_the_ID(), vehili_meta_key('controle_technique_date'), true);
// Le CO₂ vaut 0 sur une électrique : on teste la chaîne vide, pas le vide PHP.
$vehili_co2 = trim((string) get_post_meta(get_the_ID(), vehili_meta_key('vehicule_co2'), true));

$vehili_groupes = array(
    __('Informations générales', 'vehicle-listings') => array(
        __('Référence', 'vehicle-listings') => vehili_meta('reference'),
        __('Marque', 'vehicle-listings') => vehili_meta('marque'),
        __('Modèle', 'vehicle-listings') => vehili_meta('modele'),
        __('Version', 'vehicle-listings') => vehili_meta('version'),
        // Écrite par les bridges B2Link (Baldassari) ; la ligne disparaît quand elle est vide.
        __('Finition', 'vehicle-listings') => get_post_meta(get_the_ID(), vehili_meta_key('finition'), true),
        __('Carrosserie', 'vehicle-listings') => vehili_meta('carrosserie'),
        __('Mise en circulation', 'vehicle-listings') => vehili_mise_en_circulation(),
        __('Kilométrage', 'vehicle-listings') => ($vehili_kilometrage ? $vehili_num($vehili_kilometrage) . ' Km' : ''),
        __('Première main', 'vehicle-listings') => get_post_meta(get_the_ID(), vehili_meta_key('premiere_main'), true),
        // Site de véhicules neufs : l'état remonte ici, faute de bloc « Contrôle technique ».
        __('État du véhicule', 'vehicle-listings') => (vehili_vehicules_neufs() ? get_post_meta(get_the_ID(), vehili_meta_key('etat_vehicule'), true) : ''),
    ),
    __('Motorisation', 'vehicle-listings') => array(
        __('Énergie', 'vehicle-listings') => vehili_meta('energie'),
        __('Boîte', 'vehicle-listings') => vehili_meta('boite'),
        __('Nombre de vitesses', 'vehicle-listings') => vehili_meta('nombre_de_vitesse'),
        __('Puissance fiscale', 'vehicle-listings') => (vehili_meta('puissance_fiscale') ? vehili_meta('puissance_fiscale') . ' Cv' : ''),
        __('Puissance DIN', 'vehicle-listings') => (vehili_meta('puissance_din') ? vehili_meta('puissance_din') . ' Ch' : ''),
        __('Puissance (kW)', 'vehicle-listings') => ($vehili_puissance_kw ? $vehili_num($vehili_puissance_kw) . ' kW' : ''),
        __('Cylindrée', 'vehicle-listings') => (vehili_meta('cylindree') ? vehili_meta('cylindree') . ' cm³' : ''),
        __('Transmission', 'vehicle-listings') => get_post_meta(get_the_ID(), vehili_meta_key('transmission'), true),
        __('Puissance moteur thermique', 'vehicle-listings') => $vehili_mesure(get_post_meta(get_the_ID(), vehili_meta_key('puissance_moteur_thermique'), true), 'Ch', 0),
        __('Puissance moteur électrique', 'vehicle-listings') => $vehili_mesure(get_post_meta(get_the_ID(), vehili_meta_key('puissance_moteur_electrique'), true), 'Ch', 0),
    ),
    // Bloc énergie : consommations, émissions et données électriques. Les lignes
    // sans valeur disparaissent, donc un thermique n'affiche pas de batterie et
    // une électrique pas de consommation en litres.
    __('Données énergétiques', 'vehicle-listings') => array(
        __('Étiquette énergie', 'vehicle-listings') => get_post_meta(get_the_ID(), vehili_meta_key('etiquette_energie'), true),
        __('Consommation mixte', 'vehicle-listings') => $vehili_mesure($vehili_consommation, 'L/100 km'),
        __('Consommation urbaine', 'vehicle-listings') => $vehili_mesure(get_post_meta(get_the_ID(), vehili_meta_key('consommation_urbaine'), true), 'L/100 km'),
        __('Consommation extra-urbaine', 'vehicle-listings') => $vehili_mesure(get_post_meta(get_the_ID(), vehili_meta_key('consommation_extra_urbaine'), true), 'L/100 km'),
        __('Consommation électrique', 'vehicle-listings') => $vehili_mesure(get_post_meta(get_the_ID(), vehili_meta_key('consommation_electrique'), true), 'kWh/100 km'),
        // Une électrique annonce 0 g/km : la ligne doit rester affichée.
        __('Émissions CO₂', 'vehicle-listings') => ($vehili_co2 !== '' ? $vehili_num($vehili_co2) . ' g/km' : ''),
        __('Norme antipollution', 'vehicle-listings') => get_post_meta(get_the_ID(), vehili_meta_key('norme_antipollution'), true),
        __('Autonomie électrique', 'vehicle-listings') => $vehili_mesure(get_post_meta(get_the_ID(), vehili_meta_key('autonomie_electrique'), true), 'km', 0),
        __('Capacité de la batterie', 'vehicle-listings') => $vehili_mesure(get_post_meta(get_the_ID(), vehili_meta_key('capacite_batterie'), true), 'kWh'),
        __('Recharge (AC)', 'vehicle-listings') => $vehili_recharge(
            get_post_meta(get_the_ID(), vehili_meta_key('recharge_puissance'), true),
            get_post_meta(get_the_ID(), vehili_meta_key('recharge_prise'), true),
            get_post_meta(get_the_ID(), vehili_meta_key('recharge_duree'), true)
        ),
        __('Recharge rapide (DC)', 'vehicle-listings') => $vehili_recharge(
            get_post_meta(get_the_ID(), vehili_meta_key('recharge_rapide_puissance'), true),
            get_post_meta(get_the_ID(), vehili_meta_key('recharge_rapide_prise'), true),
            get_post_meta(get_the_ID(), vehili_meta_key('recharge_rapide_duree'), true)
        ),
    ),
    __('Habitacle & couleurs', 'vehicle-listings') => array(
        __('Couleur', 'vehicle-listings') => vehili_meta('couleur'),
        __('Couleur intérieure', 'vehicle-listings') => get_post_meta(get_the_ID(), vehili_meta_key('couleur_interieure'), true),
        __('Nombre de portes', 'vehicle-listings') => vehili_meta('nombre_de_portes'),
        __('Nombre de places', 'vehicle-listings') => vehili_meta('nombre_de_places'),
    ),
);

// Bloc renseigné par les flux qui portent l'information (AutoScout24 pour
// l'expertise suisse, PlanetVO pour la date de visite technique) : les lignes
// vides disparaissent, et le bloc entier avec elles. Un site de véhicules neufs
// n'a ni contrôle technique ni sinistre à annoncer : le bloc est retiré et
// l'état du véhicule remonte dans « Informations générales ».
if (!vehili_vehicules_neufs()) {
    $vehili_groupes[__('Contrôle technique & état', 'vehicle-listings')] = array(
        __('Contrôle technique', 'vehicle-listings') => get_post_meta(get_the_ID(), vehili_meta_key('controle_technique'), true),
        __('Dernier contrôle', 'vehicle-listings') => vehili_date_flux($vehili_controle_technique_date),
        __('État du véhicule', 'vehicle-listings') => get_post_meta(get_the_ID(), vehili_meta_key('etat_vehicule'), true),
        __('Véhicule accidenté', 'vehicle-listings') => get_post_meta(get_the_ID(), vehili_meta_key('vehicule_accidente'), true),
        __('Pneus neufs', 'vehicle-listings') => get_post_meta(get_the_ID(), vehili_meta_key('pneus_neufs'), true),
        __('Jeu de pneus supplémentaire', 'vehicle-listings') => get_post_meta(get_the_ID(), vehili_meta_key('jeu_pneus_supplementaire'), true),
    );
}

$vehili_groupes[__('Prix & garantie', 'vehicle-listings')] = array(
    __('Prix', 'vehicle-listings') => ($vehili_prix ? vehili_prix($vehili_num($vehili_prix)) : ''),
    __('TVA', 'vehicle-listings') => ($vehili_prix_tva ? vehili_prix($vehili_num($vehili_prix_tva)) : ''),
    __('Garantie', 'vehicle-listings') => $vehili_garantie,
);
?>
<?php foreach ($vehili_groupes as $vehili_titre => $vehili_champs) : ?>
    <?php $vehili_champs = array_filter($vehili_champs); ?>
    <?php if (!empty($vehili_champs)) : ?>
        <div class="iwp__block iwp__block-overview iwp__card">
            <div class="iwp__card-header">
                <h2><?php echo esc_html($vehili_titre); ?></h2>
            </div>
            <div class="iwp__card-body">
                <ul class="iwp__overview-list">
                    <?php foreach ($vehili_champs as $vehili_label => $vehili_iwp_valeur) : ?>
                        <li>
                            <div class="iwp__overview-item">
                                <div class="iwp__media-body">
                                    <span><?php echo esc_html($vehili_label); ?></span>
                                    <strong><?php echo esc_html($vehili_iwp_valeur); ?></strong>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>
<?php endforeach; ?>

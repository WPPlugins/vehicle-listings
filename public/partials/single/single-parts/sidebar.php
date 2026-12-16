<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Sidebar de la fiche véhicule : carte prix + coordonnées agence, puis carte
 * « Je veux être contacté ».
 */

$vehili_agence_contact = (vehili_option('coordonnees_a_afficher') != "aucune") ? vehili_agence_sidebar() : array();
$vehili_destinataire   = !empty($vehili_agence_contact['name']) ? $vehili_agence_contact['name'] : '';

$vehili_titre_vehicule = get_the_title();
$vehili_ref_vehicule   = vehili_meta('reference');

$vehili_message_defaut = sprintf(
    /* translators: 1: référence du véhicule suivie d'un tiret, ou chaîne vide ; 2: titre de l'annonce */
    __("Bonjour,\n\nJe suis intéressé(e) par le véhicule %1\$s%2\$s.\n\nMerci de me recontacter.", 'vehicle-listings'),
    $vehili_ref_vehicule ? $vehili_ref_vehicule . ' — ' : '',
    $vehili_titre_vehicule
);
?>
<div class="iwp__sidebar">
    <?php include(dirname(__FILE__) . '/prix.php'); ?>

    <?php if(vehili_option('coordonnees_a_afficher') != "aucune"): ?>
        <div class="iwp__sidebar-agent iwp__contact-card" id="awp-contact">
            <p class="iwp__sidebar-agent__heading iwp__contact-card__title"><?php esc_html_e('Je veux être contacté', 'vehicle-listings'); ?></p>

            <?php if(!empty($vehili_destinataire)): ?>
                <p class="iwp__contact-card__to">
                    <span class="iwp__contact-card__to-icon"><?php echo wp_kses(vehili_sidebar_icon('user'), vehili_svg_allowed_tags()); ?></span>
                    <span>
                        <?php
                            echo wp_kses(
                                sprintf(
                                    /* translators: %s: nom de l'agence */
                                    __('Votre message sera envoyé à %s', 'vehicle-listings'),
                                    '<strong>' . esc_html($vehili_destinataire) . '</strong>'
                                ),
                                array('strong' => array())
                            );
                        ?>
                    </span>
                </p>
            <?php endif; ?>

            <?php if(!empty($vehili_titre_vehicule)): ?>
                <p class="iwp__contact-card__ref">
                    <?php if(!empty($vehili_ref_vehicule)): ?>
                        <?php esc_html_e('Réf.', 'vehicle-listings'); ?> <strong><?php echo esc_html($vehili_ref_vehicule); ?></strong> —
                    <?php endif; ?>
                    <?php echo esc_html($vehili_titre_vehicule); ?>
                </p>
            <?php endif; ?>

            <?php // Statut affiché après la redirection de handle_contact_form(), qui vérifie le nonce de l'envoi ; ici simple lecture.
            $vehili_awp_contact = isset($_GET['awp_contact']) ? sanitize_key(wp_unslash($_GET['awp_contact'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
            <?php if($vehili_awp_contact !== ''): ?>
                <?php if($vehili_awp_contact === 'ok'): ?>
                    <p class="iwp__form-message iwp__form-message--ok"><?php esc_html_e('Merci, votre demande a bien été envoyée. Nous revenons vers vous rapidement.', 'vehicle-listings'); ?></p>
                <?php else: ?>
                    <p class="iwp__form-message iwp__form-message--error"><?php esc_html_e('Votre demande n\'a pas pu être envoyée. Merci de vérifier vos informations et de réessayer.', 'vehicle-listings'); ?></p>
                <?php endif; ?>
            <?php endif; ?>

            <div class="iwp__sidebar-agent__form">
                <?php if(vehili_option('formulaire_de_contact')): ?>
                    <?php echo do_shortcode(vehili_option('formulaire_de_contact')); ?>
                <?php else: ?>
                    <form class="iwp__contact-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <input type="hidden" name="action" value="vehili_contact">
                        <input type="hidden" name="awp_post_id" value="<?php echo absint(get_the_ID()); ?>">
                        <?php wp_nonce_field('awp_contact_' . get_the_ID(), 'awp_contact_nonce'); ?>
                        <p class="iwp__hp"><input type="text" name="awp_website" tabindex="-1" autocomplete="off"></p>

                        <div class="iwp__contact-field">
                            <label class="iwp__sr-only" for="awp-contact-nom"><?php esc_html_e('Votre nom', 'vehicle-listings'); ?></label>
                            <input type="text" id="awp-contact-nom" name="awp_nom" placeholder="<?php esc_attr_e('Votre nom *', 'vehicle-listings'); ?>" required>
                        </div>

                        <div class="iwp__contact-field-row">
                            <div class="iwp__contact-field">
                                <label class="iwp__sr-only" for="awp-contact-email"><?php esc_html_e('Votre email', 'vehicle-listings'); ?></label>
                                <input type="email" id="awp-contact-email" name="awp_email" placeholder="<?php esc_attr_e('Votre email *', 'vehicle-listings'); ?>" required>
                            </div>
                            <div class="iwp__contact-field">
                                <label class="iwp__sr-only" for="awp-contact-tel"><?php esc_html_e('Votre téléphone', 'vehicle-listings'); ?></label>
                                <input type="tel" id="awp-contact-tel" name="awp_tel" placeholder="<?php esc_attr_e('Votre téléphone', 'vehicle-listings'); ?>">
                            </div>
                        </div>

                        <div class="iwp__contact-field iwp__contact-field--message">
                            <label class="iwp__sr-only" for="awp-contact-message"><?php esc_html_e('Votre message', 'vehicle-listings'); ?></label>
                            <textarea id="awp-contact-message" name="awp_message" rows="5"><?php echo esc_textarea($vehili_message_defaut); ?></textarea>
                        </div>

                        <button type="submit" class="iwp__contact-submit"><?php esc_html_e('Envoyer ma demande', 'vehicle-listings'); ?></button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

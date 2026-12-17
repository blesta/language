<?php
/**
 * Stripe Payments
 *
 * @package blesta
 * @subpackage blesta.language.fr_fr
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['StripePayments.!error.account_customer_mismatch'] = 'Ce compte bancaire n\'est pas associé à votre compte et ne peut pas être utilisé.';
$lang['StripePayments.!error.ach.invalid_account'] = 'Le compte bancaire de ce client est introuvable.';
$lang['StripePayments.!error.ach.unverified'] = 'Le compte bancaire n\'a pas pu être vérifié. Veuillez vérifier les montants des versements et réessayer.';
$lang['StripePayments.!error.auth'] = 'La passerelle n\'a pas pu s\'authentifier.';
$lang['StripePayments.!error.bank_account_unverified'] = 'Vous devez vérifier votre compte bancaire avant de pouvoir l\'utiliser pour effectuer un paiement.';
$lang['StripePayments.!error.india_mandate_max_amount.format'] = 'Veuillez saisir un montant valide pour le montant maximal des prélèvements récurrents.';
$lang['StripePayments.!error.invalid_request_error'] = 'La passerelle de paiement a renvoyé une erreur lors du traitement de la demande.';
$lang['StripePayments.!error.oauth.account_check_failed'] = 'Impossible de vérifier le compte auquel appartiennent vos clés API ; rien n\'a donc été modifié. Veuillez réessayer.';
$lang['StripePayments.!error.oauth.account_mismatch'] = 'Ce n\'est pas le compte Stripe utilisé par vos clés API, donc rien n\'a changé. Pour basculer vers ce compte, sélectionnez « Utiliser un autre compte ».';
$lang['StripePayments.!error.oauth.convert_no_key'] = 'Il n\'y a pas de clés API à modifier, donc rien n\'a changé. Utilisez plutôt « Connect with Stripe ».';
$lang['StripePayments.!error.oauth.extras_invalid'] = 'Demande non reconnue. Actualisez la page et réessayez.';
$lang['StripePayments.!error.oauth.key_unrecognized'] = 'Cette clé ne peut pas être remplacée sans la retirer, donc rien n\'a changé. Choisissez plutôt « Utiliser un autre compte ».';
$lang['StripePayments.!error.oauth.keys_stored'] = 'Cette passerelle utilise des clés API ; il n\'y a donc aucun changement. Choisissez « Passer à Stripe Connect » ou « Utiliser un autre compte ».';
$lang['StripePayments.!error.oauth.mode_mismatch'] = 'Cette autorisation ne correspond pas au mode de vos clés API (production ou test) ; par conséquent, rien n\'a changé.';
$lang['StripePayments.!error.payment_method_microdeposit_failed'] = 'Nous n\'avons pas pu effectuer de virement sur ce compte bancaire. Veuillez vérifier les coordonnées bancaires et réessayer.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_attempts_exceeded'] = 'Vous avez dépassé le nombre de tentatives de vérification autorisées. Veuillez supprimer ce compte de paiement, puis l\'ajouter à nouveau.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_timeout'] = 'Ce compte bancaire n\'a pas été validé dans le délai imparti. Veuillez supprimer ce compte de paiement, puis l\'ajouter à nouveau.';
$lang['StripePayments.!error.publishable_key.empty'] = 'Veuillez saisir une clé publiable.';
$lang['StripePayments.!error.secret_key.empty'] = 'Veuillez saisir une clé secrète.';
$lang['StripePayments.!error.secret_key.valid'] = 'Impossible de se connecter à l\'API Stripe en utilisant la clé secrète donnée.';
$lang['StripePayments.!error.setup_intent_missing'] = 'La vérification du compte bancaire est introuvable. Veuillez supprimer ce compte de paiement, puis l\'ajouter à nouveau.';
$lang['StripePayments.!error.verification_incomplete'] = 'Ce compte bancaire n\'a pas pu être vérifié. Veuillez vérifier les informations que vous avez saisies et réessayer.';
$lang['StripePayments.ach_form.collect_button'] = 'Connecter un compte bancaire';
$lang['StripePayments.ach_form.collect_cancelled'] = 'Aucun compte bancaire n\'a été associé. Veuillez réessayer.';
$lang['StripePayments.ach_form.collect_notice'] = 'Associez votre compte bancaire pour autoriser les paiements. Vous pouvez vous connecter à votre banque pour l\'associer instantanément, ou saisir manuellement votre numéro de compte et votre code d\'identification bancaire.';
$lang['StripePayments.ach_form.collect_requirements'] = 'Saisissez votre nom et votre adresse de facturation ci-dessus pour associer un compte bancaire.';
$lang['StripePayments.ach_form.confirm_failed'] = 'Ce compte bancaire n\'a pas pu être validé. Veuillez réessayer de le connecter.';
$lang['StripePayments.ach_form.current_account'] = 'Compte bancaire actuel : %1$s se terminant par %2$s';
$lang['StripePayments.ach_form.field_account_number'] = 'Numéro de compte';
$lang['StripePayments.ach_form.field_first_deposit'] = 'Premier dépôt';
$lang['StripePayments.ach_form.field_holder_type'] = 'Type de support';
$lang['StripePayments.ach_form.field_holder_type_company'] = 'Entreprise';
$lang['StripePayments.ach_form.field_holder_type_individual'] = 'Individuel';
$lang['StripePayments.ach_form.field_routing_number'] = 'Numéro de routage';
$lang['StripePayments.ach_form.field_second_deposit'] = 'Deuxième dépôt';
$lang['StripePayments.ach_form.field_type'] = 'Type de compte';
$lang['StripePayments.ach_form.legacy_notice'] = 'Ce compte bancaire a été enregistré via une ancienne intégration qui n\'est plus prise en charge. Veuillez reconnecter votre compte bancaire pour pouvoir continuer à l\'utiliser pour vos paiements.';
$lang['StripePayments.ach_form.mandate_accept'] = 'Accepter et continuer';
$lang['StripePayments.ach_form.mandate_authorization'] = 'En cliquant sur « Accepter et continuer », vous autorisez %1$s à prélever sur le compte bancaire indiqué ci-dessus tout montant dû au titre des frais liés à votre utilisation des services de %1$s et/ou à l’achat de produits sur %1$s, conformément aux conditions générales du site %1$s, et ce jusqu’à révocation de la présente autorisation. Vous pouvez modifier ou annuler cette autorisation à tout moment en adressant un préavis de 30 (trente) jours à %1$s.';
$lang['StripePayments.ach_form.mandate_future_usage'] = 'Si vous utilisez les services de %1$s ou achetez périodiquement des produits supplémentaires conformément aux conditions de %1$s, vous autorisez %1$s à débiter périodiquement votre compte bancaire. Les paiements qui n\'entrent pas dans le cadre des débits réguliers autorisés ci-dessus ne seront débités qu\'après obtention de votre autorisation.';
$lang['StripePayments.ach_form.not_collected'] = 'Veuillez associer votre compte bancaire et accepter l\'autorisation avant de continuer.';
$lang['StripePayments.ach_form.pending_microdeposits'] = 'Votre compte bancaire a été associé. Nous y verserons un petit montant dans un délai de 1 à 2 jours ouvrés ; vous devrez confirmer ce versement avant de pouvoir utiliser le compte.';
$lang['StripePayments.ach_form.replace_button'] = 'Utilisez un autre compte bancaire';
$lang['StripePayments.ach_form.verification_notice'] = 'Le compte bancaire actuellement enregistré n\'a pas été vérifié. Si vous saisissez ci-dessous les coordonnées d\'un nouveau compte bancaire, celles-ci remplaceront les anciennes.';
$lang['StripePayments.ach_form.verified'] = 'Votre compte bancaire a été associé et validé.';
$lang['StripePayments.ach_form.working'] = 'Veuillez patienter...';
$lang['StripePayments.ach_verification_form.amounts_notice'] = 'Si votre banque affiche deux petits virements au lieu d\'un code de vérification, laissez le champ ci-dessus vide et indiquez ci-dessous les montants des virements en centimes.';
$lang['StripePayments.ach_verification_form.field_descriptor_code'] = 'Code de vérification';
$lang['StripePayments.ach_verification_form.field_first_deposit'] = 'Premier dépôt';
$lang['StripePayments.ach_verification_form.field_second_deposit'] = 'Deuxième dépôt';
$lang['StripePayments.ach_verification_form.notice'] = 'Nous avons effectué un petit virement sur votre compte bancaire. Saisissez le code à 6 chiffres figurant sur votre relevé bancaire pour valider le compte.';
$lang['StripePayments.ach_verification_form.placeholder_descriptor_code'] = 'SM11AA';
$lang['StripePayments.ach_verification_form.tooltip_descriptor_code'] = 'Ce code à 6 caractères commence par « SM » et figure dans la description d\'un virement de 0,01 $ sur votre relevé.';
$lang['StripePayments.charge_description'] = 'Frais pour %1$s';
$lang['StripePayments.charge_description_default'] = 'Facturation d\'un montant déterminé';
$lang['StripePayments.description'] = 'Utilise les éléments Stripe et l\'API de demande de paiement pour gérer automatiquement 3D Secure et SCA afin d\'envoyer des cartes de crédit directement via Stripe.';
$lang['StripePayments.heading_legacy_ach_accounts'] = 'Comptes bancaires hérités';
$lang['StripePayments.heading_migrate_accounts'] = 'Migrer les anciens comptes de paiement';
$lang['StripePayments.india_mandate_max_amount'] = 'Montant maximal des prélèvements récurrents (Inde)';
$lang['StripePayments.india_mandate_max_amount_note'] = 'Obligatoire pour activer les prélèvements automatiques récurrents sur les cartes émises en Inde. Il s\'agit du montant maximal pouvant être prélevé sur une telle carte lors de tout paiement futur effectué hors session, dans la devise concernée. Laissez ce champ vide pour permettre l\'enregistrement des cartes indiennes sans activation des prélèvements automatiques récurrents.';
$lang['StripePayments.migrate_accounts'] = 'Migrer les comptes';
$lang['StripePayments.name'] = 'Paiements Stripe';
$lang['StripePayments.oauth.api_keys'] = 'Utilisation des clés API';
$lang['StripePayments.oauth.badge_live'] = 'En direct';
$lang['StripePayments.oauth.badge_test'] = 'Test';
$lang['StripePayments.oauth.connect'] = 'Se connecter à Stripe';
$lang['StripePayments.oauth.connect_test'] = 'Configurez plutôt le mode « sandbox » / « test »';
$lang['StripePayments.oauth.connect_text'] = 'Connectez votre compte Stripe pour commencer à accepter des paiements. Vos identifiants sont gérés automatiquement ; vous n\'avez donc pas besoin de copier ni de renouveler de clés API.';
$lang['StripePayments.oauth.connected'] = 'Connecté à un compte Stripe %1$s';
$lang['StripePayments.oauth.convert'] = 'Passer à Stripe Connect';
$lang['StripePayments.oauth.convert_restricted'] = 'Les clés restreintes ne peuvent pas être basculées vers Stripe Connect sans modification.';
$lang['StripePayments.oauth.convert_text'] = 'Passez à Stripe Connect pour ne plus avoir à gérer vos clés. Votre compte et vos moyens de paiement enregistrés seront conservés.';
$lang['StripePayments.oauth.disconnect'] = 'Déconnecter';
$lang['StripePayments.oauth.modal_cancel'] = 'Annuler';
$lang['StripePayments.oauth.modal_disconnect_text'] = 'Cette action révoque l\'accès de Blesta à votre compte Stripe et laisse la passerelle non configurée ; par conséquent, aucun autre paiement ne pourra être traité tant qu\'elle n\'aura pas été reconfigurée. Les moyens de paiement enregistrés de vos clients restent dans votre compte Stripe et fonctionneront à nouveau si vous vous reconnectez au même compte.';
$lang['StripePayments.oauth.modal_disconnect_title'] = 'Se déconnecter de Stripe';
$lang['StripePayments.oauth.modal_reconnect_count'] = '%1$s Les moyens de paiement enregistrés ne fonctionnent qu\'avec le compte courant.';
$lang['StripePayments.oauth.modal_reconnect_count_one'] = 'Un seul moyen de paiement enregistré fonctionne avec le compte courant.';
$lang['StripePayments.oauth.modal_reconnect_submit'] = 'Continuer vers Stripe';
$lang['StripePayments.oauth.modal_reconnect_test'] = 'Utiliser le mode test';
$lang['StripePayments.oauth.modal_reconnect_text'] = 'Choisissez un compte sur Stripe. La connexion actuelle restera active jusqu\'à ce que vous ayez terminé.';
$lang['StripePayments.oauth.modal_reconnect_title'] = 'Se reconnecter à Stripe';
$lang['StripePayments.oauth.modal_replace_count'] = '%1$s Les moyens de paiement enregistrés cesseront de fonctionner.';
$lang['StripePayments.oauth.modal_replace_count_one'] = 'Un moyen de paiement enregistré cessera de fonctionner.';
$lang['StripePayments.oauth.modal_replace_submit'] = 'Continuer vers Stripe';
$lang['StripePayments.oauth.modal_replace_text'] = 'Vos clés API sont remplacées par celles du compte que vous autorisez. Les moyens de paiement enregistrés restent associés au compte actuel et ne fonctionneront pas avec le nouveau.';
$lang['StripePayments.oauth.modal_replace_title'] = 'Utiliser un autre compte Stripe';
$lang['StripePayments.oauth.pending'] = 'Une autorisation Stripe est en cours.';
$lang['StripePayments.oauth.pending_cancel'] = 'Annuler';
$lang['StripePayments.oauth.pending_connected'] = 'Une autorisation Stripe est en cours. La connexion actuelle reste active jusqu\'à ce qu\'elle soit terminée.';
$lang['StripePayments.oauth.reconnect'] = 'Se reconnecter';
$lang['StripePayments.oauth.recovery'] = 'Stripe n\'est plus connecté. Cliquez sur « Se connecter à Stripe » pour terminer la configuration. En vous reconnectant au même compte Stripe, vous récupérerez les modes de paiement enregistrés de vos clients.';
$lang['StripePayments.oauth.replace'] = 'Utiliser un autre compte';
$lang['StripePayments.oauth.revocation_pending'] = 'Impossible de déconnecter le compte Stripe précédemment associé %1$s. Veuillez réessayer ou le supprimer de votre tableau de bord Stripe.';
$lang['StripePayments.oauth.revocation_retry'] = 'Réessayer';
$lang['StripePayments.oauth.use_api_keys'] = 'Utilisez plutôt des clés API';
$lang['StripePayments.publishable_key'] = 'Clé publiable de l\'API';
$lang['StripePayments.request_three_d_secure'] = 'Flux d\'authentification 3D Secure';
$lang['StripePayments.request_three_d_secure_automatic'] = 'Permettre à Stripe de déterminer quand présenter un défi 3D Secure';
$lang['StripePayments.request_three_d_secure_challenge'] = 'Présenter un défi 3D Secure chaque fois qu\'un client enregistre une méthode de paiement ou traite une méthode de paiement (stockée ou non stockée).';
$lang['StripePayments.request_three_d_secure_frictionless'] = 'Présenter un défi 3D Secure chaque fois qu\'un client enregistre une méthode de paiement ou traite une méthode de paiement non stockée.';
$lang['StripePayments.request_three_d_secure_note'] = 'Si vous êtes un utilisateur Stripe basé en Inde, avant d\'enregistrer une nouvelle carte avec Stripe, vous devez toujours procéder à l\'authentification 3D Secure (3DS).';
$lang['StripePayments.secret_key'] = 'Clé secrète de l\'API';
$lang['StripePayments.text_accounts_remaining'] = 'Comptes restants : %1$s';
$lang['StripePayments.text_legacy_ach_accounts'] = 'Ces comptes continuent d\'être débités normalement et ne nécessitent aucune action immédiate. Ils ne peuvent pas être convertis automatiquement, car Stripe n\'autorise pas la réenregistrement d\'un compte bancaire déjà enregistré au nom d\'un client. Pour faire passer un client à l\'intégration actuelle, demandez-lui de supprimer son compte bancaire, puis de l\'ajouter à nouveau.';
$lang['StripePayments.text_migrate_accounts'] = 'Vous pouvez migrer automatiquement les comptes de paiement stockés hors site par l\'ancienne passerelle Stripe vers cette passerelle Stripe Payments. Les comptes qui ne sont pas stockés hors site doivent être migrés en créant manuellement de nouveaux comptes de paiement. Afin d\'éviter les dépassements de délais, les migrations seront effectuées par lots de %1$s. Exécutez cette commande autant de fois que nécessaire pour migrer tous les comptes de paiement.';
$lang['StripePayments.tooltip_india_mandate_max_amount'] = 'Conformément à la réglementation de la RBI, les prélèvements récurrents (hors session) effectués sur des cartes indiennes dont le montant dépasse ce seuil nécessiteront une authentification distincte du paiement par le client.';
$lang['StripePayments.tooltip_publishable_key'] = 'Votre clé API publiable est spécifique au mode live ou au mode test. Assurez-vous que vous utilisez la bonne clé.';
$lang['StripePayments.tooltip_secret_key'] = 'Votre clé secrète API est spécifique au mode live ou au mode test. Assurez-vous d\'utiliser la bonne clé.';
$lang['StripePayments.warning_legacy_ach_accounts'] = '%1$s Les comptes bancaires sont toujours enregistrés via une intégration que Stripe a dépréciée.';
$lang['StripePayments.warning_migrate_accounts'] = 'Ne désinstallez pas l\'ancienne passerelle Stripe avant d\'avoir fini d\'utiliser cet outil de migration. Cela rendrait l\'outil inaccessible.';
$lang['StripePayments.webhook'] = 'Webhook de Stripe';
$lang['StripePayments.webhook_note'] = 'Il est recommandé de configurer l\'url suivante en tant que Webhook pour les événements "payment_intent" et "charge" dans votre compte Stripe.';


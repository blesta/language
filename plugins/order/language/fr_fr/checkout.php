<?php
/**
 * Checkout
 *
 * @package blesta
 * @subpackage blesta.language.fr_fr
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Checkout.!error.empty_cart'] = 'Votre panier est vide, il n\'y a donc rien à commander.';
$lang['Checkout.!error.invalid_agree_recurring_consent'] = 'Vous devez consentir à la facturation récurrente pour continuer.';
$lang['Checkout.!error.invalid_agree_tos'] = 'Vous devez reconnaître que vous acceptez les conditions générales.';
$lang['Checkout.!error.no_payment_info'] = 'Vous devez sélectionner un mode de paiement pour continuer.';
$lang['Checkout.!error.not_client_owner'] = 'Vous devez être connecté en tant que propriétaire du client pour continuer.';
$lang['Checkout.!error.order_not_created'] = 'Votre commande n\'a pas pu être créée. Veuillez vérifier le contenu de votre panier et réessayer.';
$lang['Checkout.!error.payment_authorize'] = 'Le paiement n\'a pas pu être autorisé pour le compte de paiement sélectionné.  Veuillez sélectionner un autre compte ou réessayer.';
$lang['Checkout.!info.ach_verification'] = 'Vous devez vérifier ce compte avant de pouvoir l\'utiliser pour effectuer un paiement. Ce processus vous redirigera hors de la page actuelle.';
$lang['Checkout.!info.payment_in_progress'] = 'Ce paiement est déjà en cours de traitement. Veuillez patienter et réessayer.';
$lang['Checkout.!info.unverified_email'] = 'Un lien a été envoyé à l\'adresse électronique que vous avez fournie. Veuillez cliquer sur le lien contenu dans l\'e-mail pour vérifier votre adresse e-mail avant de procéder au paiement.';
$lang['Checkout.!info.unverified_email_button'] = 'Renvoyer l\'e-mail de vérification';
$lang['Checkout.ach_info.field_accountnum'] = 'Numéro de compte';
$lang['Checkout.ach_info.field_routingnum'] = 'Numéro de routage';
$lang['Checkout.ach_info.field_savedetails'] = 'Sauvegarder les détails du paiement';
$lang['Checkout.ach_info.field_type'] = 'Type';
$lang['Checkout.ach_info.tooltip_savedetails'] = 'Les données de paiement enregistrées peuvent être utilisées pour effectuer un paiement à l\'avenir sans avoir à les saisir à chaque fois.';
$lang['Checkout.cc_info.field_expiration'] = 'Date d\'expiration';
$lang['Checkout.cc_info.field_number'] = 'Nombre';
$lang['Checkout.cc_info.field_savedetails'] = 'Sauvegarder les détails du paiement';
$lang['Checkout.cc_info.field_security'] = 'Code de sécurité';
$lang['Checkout.cc_info.tooltip_code'] = 'Le code de sécurité à 3 ou 4 chiffres, qui se trouve généralement au dos de la carte.';
$lang['Checkout.cc_info.tooltip_savedetails'] = 'Les données de paiement enregistrées peuvent être utilisées pour effectuer un paiement à l\'avenir sans avoir à les saisir à chaque fois.';
$lang['Checkout.complete.almost_complete_description'] = 'Votre commande a été reçue, en attendant votre paiement ci-dessous.';
$lang['Checkout.complete.complete_description'] = 'Merci pour votre commande ! Votre commande est maintenant terminée.';
$lang['Checkout.complete.header_almost_complete'] = 'On y est presque...';
$lang['Checkout.complete.header_complete'] = 'Commande terminée';
$lang['Checkout.complete.next_invoices'] = 'Facturation';
$lang['Checkout.complete.next_invoices_link'] = 'Consulter les factures';
$lang['Checkout.complete.next_order'] = 'Vous avez besoin d\'autre chose ?';
$lang['Checkout.complete.next_services'] = 'Gérer les services';
$lang['Checkout.complete.next_services_link'] = 'Voir les services';
$lang['Checkout.complete.order_number'] = 'Commande #%1$s';
$lang['Checkout.complete.quantity'] = '%1$s @';
$lang['Checkout.complete.table_description'] = 'Description';
$lang['Checkout.complete.table_price'] = 'Prix unitaire';
$lang['Checkout.complete.table_qty'] = 'Quantité';
$lang['Checkout.complete.totals.subtotal'] = 'Sous-total :';
$lang['Checkout.complete.totals.tax'] = '%1$s (%2$s%%) :';
$lang['Checkout.complete.totals.total'] = 'Total dû :';
$lang['Checkout.complete.totals.total_paid'] = 'Total payé :';
$lang['Checkout.contact_info.field_address1'] = 'Adresse 1';
$lang['Checkout.contact_info.field_address2'] = 'Adresse 2';
$lang['Checkout.contact_info.field_city'] = 'Ville';
$lang['Checkout.contact_info.field_country'] = 'Pays';
$lang['Checkout.contact_info.field_email'] = 'Courriel';
$lang['Checkout.contact_info.field_first_name'] = 'Prénom';
$lang['Checkout.contact_info.field_last_name'] = 'Nom de famille';
$lang['Checkout.contact_info.field_state'] = 'État';
$lang['Checkout.contact_info.field_zip'] = 'Code postal';
$lang['Checkout.getpaymentaccounts.account_name'] = '%1$s %2$s - %3$s x%4$s';
$lang['Checkout.getpaymentaccounts.paymentaccount_ach'] = 'Comptes ACH';
$lang['Checkout.getpaymentaccounts.paymentaccount_cc'] = 'Comptes de cartes de crédit';
$lang['Checkout.index.description_invoice'] = 'Facture #%1$s';
$lang['Checkout.index.field_agree_recurring_consent'] = 'J\'autorise %1$s à conserver mon mode de paiement et à facturer %2$s à partir d\'aujourd\'hui, jusqu\'à ce que j\'annule. Je peux résilier à tout moment en ligne sur mon compte.';
$lang['Checkout.index.field_agree_recurring_consent_heading'] = 'Autorisation de prélèvement récurrent';
$lang['Checkout.index.field_agree_tos'] = 'J\'ai lu et j\'accepte les <a href="%1$s" target="_blank">Termes et conditions</a>';
$lang['Checkout.index.recurring_and'] = 'et';
$lang['Checkout.index.recurring_every'] = 'tous %1$s';
$lang['Checkout.index.recurring_every_term'] = 'chaque %1$s %2$s';
$lang['Checkout.index.secure_note'] = 'Vos informations de paiement sont transmises de manière sécurisée.';
$lang['Checkout.index.totals.credit'] = 'Crédit :';
$lang['Checkout.index.totals.discount'] = 'Remise :';
$lang['Checkout.index.totals.paid'] = 'Payé :';
$lang['Checkout.index.totals.setup_fee'] = 'Frais de mise en place :';
$lang['Checkout.index.totals.subtotal'] = 'Sous-total :';
$lang['Checkout.index.totals.tax'] = '%1$s (%2$s%%) :';
$lang['Checkout.index.totals.total'] = 'Total dû :';
$lang['Checkout.setcontactview.text_none'] = 'Aucun';


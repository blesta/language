<?php
/**
 * Square
 *
 * @package blesta
 * @subpackage blesta.language.fr_fr
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Square.!error.access_token.valid'] = 'Vous devez saisir un jeton d\'accès valide.';
$lang['Square.!error.application_id.valid'] = 'Vous devez saisir un numéro d\'identification valide.';
$lang['Square.!error.location_id.valid'] = 'Vous devez saisir un identifiant de lieu valide.';
$lang['Square.!error.webhook.order'] = 'La commande associée au paiement via le webhook n\'a pas pu être récupérée.';
$lang['Square.!error.webhook.payment'] = 'Le paiement auquel fait référence le webhook n\'a pas pu être récupéré.';
$lang['Square.!error.webhook.signature'] = 'La signature de la requête du webhook n\'a pas pu être vérifiée.';
$lang['Square.!tooltip.webhook_signature_key'] = 'Ce champ n\'est obligatoire que si vous configurez un webhook pour cette passerelle dans le tableau de bord de Square. Laissez ce champ vide si vous souhaitez vous fier uniquement à la vérification par redirection.';
$lang['Square.access_token'] = 'Jeton d\'accès';
$lang['Square.application_id'] = 'ID de l\'application';
$lang['Square.buildprocess.submit'] = 'Payer avec Square';
$lang['Square.description'] = 'Square, Inc. est une société de services financiers, d\'agrégation de services marchands et de paiement mobile basée à San Francisco, en Californie. La société a une forte base de consommateurs dans les petites entreprises';
$lang['Square.location_id'] = 'ID du lieu';
$lang['Square.name'] = 'Carré';
$lang['Square.webhook'] = 'Webhook Square';
$lang['Square.webhook_note'] = 'Facultatif. Pour vérifier les paiements même si le client ne revient jamais sur ce site, abonnez-vous à un webhook dans le tableau de bord Square pour les événements « payment.created » et « payment.updated » à l\'aide de l\'URL suivante, puis collez sa clé de signature ci-dessus. Laissez le champ « Clé de signature » vide pour continuer à utiliser la vérification par redirection uniquement.';
$lang['Square.webhook_signature_key'] = 'Clé de signature du webhook (facultatif)';


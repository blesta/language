<?php
/**
 * Square
 *
 * @package blesta
 * @subpackage blesta.language.nl_nl
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Square.!error.access_token.valid'] = 'U moet een geldig toegangskenmerk invoeren.';
$lang['Square.!error.application_id.valid'] = 'U moet een geldig aanvraag-ID invoeren.';
$lang['Square.!error.location_id.valid'] = 'U moet een geldige Locatie-ID invoeren.';
$lang['Square.!error.webhook.order'] = 'De bestelling waarnaar de webhook-betaling verwijst, kon niet worden opgehaald.';
$lang['Square.!error.webhook.payment'] = 'De betaling waarnaar de webhook verwijst, kon niet worden opgehaald.';
$lang['Square.!error.webhook.signature'] = 'De handtekening van het webhook-verzoek kon niet worden geverifieerd.';
$lang['Square.!tooltip.webhook_signature_key'] = 'Dit is alleen vereist als je in het dashboard van Square een webhook aan deze gateway koppelt. Laat dit veld leeg als je uitsluitend gebruikmaakt van verificatie via omleiding.';
$lang['Square.access_token'] = 'Toegangssleutel';
$lang['Square.application_id'] = 'Toepassing ID';
$lang['Square.buildprocess.submit'] = 'Betalen met Square';
$lang['Square.description'] = 'Square, Inc. is een bedrijf dat financiële diensten, merchant services en mobiele betalingen aanbiedt en gevestigd is in San Francisco, Californië. Ze hebben een sterke klantenbasis in kleine bedrijven';
$lang['Square.location_id'] = 'Locatie ID';
$lang['Square.name'] = 'Vierkant';
$lang['Square.webhook'] = 'Square Webhook';
$lang['Square.webhook_note'] = 'Optioneel. Om betalingen te verifiëren, zelfs als de klant nooit meer naar deze site terugkeert, kunt u in het dashboard van Square een webhook aanmelden voor de gebeurtenissen `payment.created` en `payment.updated` via de volgende URL, en vervolgens de bijbehorende handtekeningsleutel hierboven invoeren. Laat het veld voor de handtekeningsleutel leeg als u de verificatie via omleiding alleen wilt blijven gebruiken.';
$lang['Square.webhook_signature_key'] = 'Webhook-ondertekeningssleutel (optioneel)';


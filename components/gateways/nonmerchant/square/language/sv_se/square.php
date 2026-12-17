<?php
/**
 * Square
 *
 * @package blesta
 * @subpackage blesta.language.sv_se
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Square.!error.access_token.valid'] = 'Du måste ange ett giltigt åtkomsttoken.';
$lang['Square.!error.application_id.valid'] = 'Du måste ange ett giltigt applikations-ID.';
$lang['Square.!error.location_id.valid'] = 'Du måste ange ett giltigt plats-ID.';
$lang['Square.!error.webhook.order'] = 'Det gick inte att hämta den beställning som webhook-betalningen avsåg.';
$lang['Square.!error.webhook.payment'] = 'Den betalning som webhooken hänvisar till kunde inte hämtas.';
$lang['Square.!error.webhook.signature'] = 'Signaturen för webhook-förfrågan kunde inte verifieras.';
$lang['Square.!tooltip.webhook_signature_key'] = 'Detta krävs endast om du registrerar en webhook för denna gateway i Squares kontrollpanel. Lämna fältet tomt om du enbart vill använda verifiering via omdirigering.';
$lang['Square.access_token'] = 'Token för åtkomst';
$lang['Square.application_id'] = 'Applikations-ID';
$lang['Square.buildprocess.submit'] = 'Betala med Square';
$lang['Square.description'] = 'Square, Inc. är ett företag inom finansiella tjänster, sammanställning av handelstjänster och mobila betalningar med säte i San Francisco, Kalifornien. Företaget har en stark kundbas inom småföretag';
$lang['Square.location_id'] = 'ID för plats';
$lang['Square.name'] = 'Fyrkant';
$lang['Square.webhook'] = 'Square Webhook';
$lang['Square.webhook_note'] = 'Valfritt. För att verifiera betalningar även om kunden aldrig återvänder till den här webbplatsen kan du registrera en webhook i Squares kontrollpanel för händelserna `payment.created` och `payment.updated` med hjälp av följande URL och sedan klistra in signaturnyckeln ovan. Lämna fältet för signaturnyckeln tomt om du vill fortsätta använda verifiering enbart via omdirigering.';
$lang['Square.webhook_signature_key'] = 'Webhook-signaturnyckel (valfritt)';


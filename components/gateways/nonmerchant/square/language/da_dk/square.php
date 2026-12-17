<?php
/**
 * Square
 *
 * @package blesta
 * @subpackage blesta.language.da_dk
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Square.!error.access_token.valid'] = 'Du skal indtaste et gyldigt Access Token.';
$lang['Square.!error.application_id.valid'] = 'Du skal indtaste et gyldigt Application ID.';
$lang['Square.!error.location_id.valid'] = 'Du skal indtaste et gyldigt lokations-id.';
$lang['Square.!error.webhook.order'] = 'Den ordre, som webhook-betalingen henviser til, kunne ikke hentes.';
$lang['Square.!error.webhook.payment'] = 'Den betaling, som webhooken henviser til, kunne ikke hentes.';
$lang['Square.!error.webhook.signature'] = 'Det var ikke muligt at bekræfte signaturen på webhook-anmodningen.';
$lang['Square.!tooltip.webhook_signature_key'] = 'Dette er kun påkrævet, hvis du tilmelder en webhook til denne gateway i Squares kontrolpanel. Lad feltet være tomt, hvis du udelukkende vil benytte omdirigeringsbaseret verifikation.';
$lang['Square.access_token'] = 'Adgangstoken';
$lang['Square.application_id'] = 'Applikations-ID';
$lang['Square.buildprocess.submit'] = 'Betal med Square';
$lang['Square.description'] = 'Square, Inc. er en virksomhed inden for finansielle tjenester, handelstjenester og mobilbetaling med base i San Francisco, Californien. De har en stærk kundebase i små virksomheder';
$lang['Square.location_id'] = 'ID for placering';
$lang['Square.name'] = 'Square';
$lang['Square.webhook'] = 'Square Webhook';
$lang['Square.webhook_note'] = 'Valgfrit. For at bekræfte betalinger, selvom kunden aldrig vender tilbage til dette websted, skal du i Squares kontrolpanel tilmelde en webhook til begivenhederne »payment.created« og »payment.updated« ved hjælp af følgende URL og derefter indsætte dens signaturnøgle ovenfor. Lad signaturnøglen være tom, hvis du fortsat vil bruge bekræftelse udelukkende via omdirigering.';
$lang['Square.webhook_signature_key'] = 'Webhook-signaturnøgle (valgfri)';


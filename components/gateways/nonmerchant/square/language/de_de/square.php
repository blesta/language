<?php
/**
 * Square
 *
 * @package blesta
 * @subpackage blesta.language.de_de
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Square.!error.access_token.valid'] = 'Sie müssen ein gültiges Access Token eingeben.';
$lang['Square.!error.application_id.valid'] = 'Sie müssen eine gültige Anwendungs-ID eingeben.';
$lang['Square.!error.location_id.valid'] = 'Sie müssen eine gültige Standort-ID eingeben.';
$lang['Square.!error.webhook.order'] = 'Die Bestellung, auf die sich die Webhook-Zahlung bezieht, konnte nicht abgerufen werden.';
$lang['Square.!error.webhook.payment'] = 'Die vom Webhook angegebene Zahlung konnte nicht abgerufen werden.';
$lang['Square.!error.webhook.signature'] = 'Die Signatur der Webhook-Anfrage konnte nicht überprüft werden.';
$lang['Square.!tooltip.webhook_signature_key'] = 'Dies ist nur erforderlich, wenn Sie im Square-Dashboard einen Webhook für dieses Gateway abonnieren. Lassen Sie das Feld leer, wenn Sie sich ausschließlich auf die umleitungsbasierte Verifizierung verlassen möchten.';
$lang['Square.access_token'] = 'Zugangs-Token';
$lang['Square.application_id'] = 'ID der Anwendung';
$lang['Square.buildprocess.submit'] = 'Bezahlen mit Square';
$lang['Square.description'] = 'Square, Inc. ist ein Unternehmen für Finanzdienstleistungen, Händlerdienste und mobile Zahlungen mit Sitz in San Francisco, Kalifornien. Das Unternehmen hat eine starke Kundenbasis in kleinen Unternehmen';
$lang['Square.location_id'] = 'Standort-ID';
$lang['Square.name'] = 'Platz';
$lang['Square.webhook'] = 'Square Webhook';
$lang['Square.webhook_note'] = 'Optional: Um Zahlungen auch dann zu verifizieren, wenn der Kunde nie wieder auf diese Website zurückkehrt, abonnieren Sie im Square-Dashboard mithilfe der folgenden URL einen Webhook für die Ereignisse „payment.created“ und „payment.updated“ und fügen Sie anschließend den entsprechenden Signaturschlüssel oben ein. Lassen Sie das Feld für den Signaturschlüssel leer, um weiterhin die reine Weiterleitungsverifizierung zu verwenden.';
$lang['Square.webhook_signature_key'] = 'Webhook-Signaturschlüssel (optional)';


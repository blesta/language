<?php
/**
 * Square
 *
 * @package blesta
 * @subpackage blesta.language.pl_pl
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Square.!error.access_token.valid'] = 'Należy wprowadzić prawidłowy token dostępu.';
$lang['Square.!error.application_id.valid'] = 'Należy wprowadzić prawidłowy identyfikator aplikacji.';
$lang['Square.!error.location_id.valid'] = 'Należy wprowadzić prawidłowy identyfikator lokalizacji.';
$lang['Square.!error.webhook.order'] = 'Nie udało się pobrać zamówienia, do którego odnosi się płatność za pośrednictwem webhooka.';
$lang['Square.!error.webhook.payment'] = 'Nie udało się pobrać płatności, do której odnosi się webhook.';
$lang['Square.!error.webhook.signature'] = 'Nie udało się zweryfikować podpisu żądania webhooka.';
$lang['Square.!tooltip.webhook_signature_key'] = 'Wymagane tylko wtedy, gdy skonfigurujesz webhook dla tej bramki w panelu Square. Pozostaw to pole puste, aby korzystać wyłącznie z weryfikacji opartej na przekierowaniu.';
$lang['Square.access_token'] = 'Token dostępu';
$lang['Square.application_id'] = 'Identyfikator aplikacji';
$lang['Square.buildprocess.submit'] = 'Płać za pomocą Square';
$lang['Square.description'] = 'Square, Inc. to firma świadcząca usługi finansowe, agregator usług handlowych i płatności mobilnych z siedzibą w San Francisco w Kalifornii. Ma silną bazę konsumentów w małych firmach';
$lang['Square.location_id'] = 'Identyfikator lokalizacji';
$lang['Square.name'] = 'Kwadrat';
$lang['Square.webhook'] = 'Webhook Square';
$lang['Square.webhook_note'] = 'Opcjonalnie. Aby weryfikować płatności nawet wtedy, gdy klient nigdy nie powróci na tę stronę, należy w panelu administracyjnym Square zasubskrybować webhook dla zdarzeń „payment.created” i „payment.updated”, korzystając z poniższego adresu URL, a następnie wkleić powyżej jego klucz podpisu. Aby nadal korzystać z weryfikacji wyłącznie poprzez przekierowanie, należy pozostawić pole klucza podpisu puste.';
$lang['Square.webhook_signature_key'] = 'Klucz podpisu webhooka (opcjonalnie)';


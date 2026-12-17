<?php
/**
 * Square
 *
 * @package blesta
 * @subpackage blesta.language.ro_ro
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Square.!error.access_token.valid'] = 'Trebuie să introduceți un jeton de acces valabil.';
$lang['Square.!error.application_id.valid'] = 'Trebuie să introduceți un ID de aplicație valabil.';
$lang['Square.!error.location_id.valid'] = 'Trebuie să introduceți un ID de locație valabil.';
$lang['Square.!error.webhook.order'] = 'Comanda la care face referire plata prin webhook nu a putut fi recuperată.';
$lang['Square.!error.webhook.payment'] = 'Plata la care face referire webhook-ul nu a putut fi recuperată.';
$lang['Square.!error.webhook.signature'] = 'Nu s-a putut verifica semnătura cererii webhook.';
$lang['Square.!tooltip.webhook_signature_key'] = 'Este necesar doar dacă abonați un webhook la această poartă de acces în tabloul de bord Square. Lăsați câmpul necompletat dacă doriți să vă bazați exclusiv pe verificarea prin redirecționare.';
$lang['Square.access_token'] = 'Token de acces';
$lang['Square.application_id'] = 'ID-ul aplicației';
$lang['Square.buildprocess.submit'] = 'Plătiți cu Square';
$lang['Square.description'] = 'Square, Inc. este o companie de servicii financiare, agregator de servicii comerciale și de plăți mobile cu sediul în San Francisco, California. Au o bază de consumatori puternică în întreprinderile mici';
$lang['Square.location_id'] = 'ID-ul locației';
$lang['Square.name'] = 'Square';
$lang['Square.webhook'] = 'Webhook Square';
$lang['Square.webhook_note'] = 'Opțional. Pentru a verifica plățile chiar și în cazul în care clientul nu mai revine niciodată pe acest site, abonați-vă la un webhook în panoul de control Square pentru evenimentele „payment.created” și „payment.updated” folosind următoarea adresă URL, apoi introduceți cheia de semnătură mai sus. Lăsați câmpul „Cheie de semnătură” necompletat pentru a continua să utilizați verificarea exclusiv prin redirecționare.';
$lang['Square.webhook_signature_key'] = 'Cheia de semnătură pentru webhook (opțional)';


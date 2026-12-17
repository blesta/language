<?php
/**
 * Square
 *
 * @package blesta
 * @subpackage blesta.language.it_it
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Square.!error.access_token.valid'] = 'È necessario inserire un token di accesso valido.';
$lang['Square.!error.application_id.valid'] = 'È necessario inserire un ID applicazione valido.';
$lang['Square.!error.location_id.valid'] = 'È necessario inserire un ID località valido.';
$lang['Square.!error.webhook.order'] = 'Non è stato possibile recuperare l\'ordine a cui fa riferimento il pagamento tramite webhook.';
$lang['Square.!error.webhook.payment'] = 'Non è stato possibile recuperare il pagamento a cui fa riferimento il webhook.';
$lang['Square.!error.webhook.signature'] = 'Non è stato possibile verificare la firma della richiesta webhook.';
$lang['Square.!tooltip.webhook_signature_key'] = 'È richiesto solo se si configura un webhook per questo gateway nella dashboard di Square. Lasciare vuoto per affidarsi esclusivamente alla verifica basata sul reindirizzamento.';
$lang['Square.access_token'] = 'Gettone di accesso';
$lang['Square.application_id'] = 'ID applicazione';
$lang['Square.buildprocess.submit'] = 'Pagare con Square';
$lang['Square.description'] = 'Square, Inc. è un\'azienda di servizi finanziari, aggregatore di servizi commerciali e di pagamenti mobili con sede a San Francisco, California. Ha una forte base di consumatori nelle piccole imprese';
$lang['Square.location_id'] = 'ID posizione';
$lang['Square.name'] = 'Quadrato';
$lang['Square.webhook'] = 'Webhook Square';
$lang['Square.webhook_note'] = 'Facoltativo. Per verificare i pagamenti anche se il cliente non dovesse mai tornare su questo sito, iscriviti tramite un webhook nella dashboard di Square agli eventi `payment.created` e `payment.updated` utilizzando il seguente URL, quindi incolla la relativa chiave di firma qui sopra. Lascia vuota la chiave di firma per continuare a utilizzare la verifica tramite reindirizzamento.';
$lang['Square.webhook_signature_key'] = 'Chiave di firma del webhook (facoltativa)';


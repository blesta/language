<?php
/**
 * Square
 *
 * @package blesta
 * @subpackage blesta.language.cs_cz
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Square.!error.access_token.valid'] = 'Musíte zadat platný přístupový token.';
$lang['Square.!error.application_id.valid'] = 'Musíte zadat platné ID aplikace.';
$lang['Square.!error.location_id.valid'] = 'Musíte zadat platné ID umístění.';
$lang['Square.!error.webhook.order'] = 'Objednávku, na kterou odkazuje platba prostřednictvím webhooku, se nepodařilo načíst.';
$lang['Square.!error.webhook.payment'] = 'Platbu, na kterou odkazuje webhook, se nepodařilo načíst.';
$lang['Square.!error.webhook.signature'] = 'Nepodařilo se ověřit podpis požadavku webhooku.';
$lang['Square.!tooltip.webhook_signature_key'] = 'Toto pole je povinné pouze v případě, že v ovládacím panelu Square přihlásíte k této bráně webhook. Pokud chcete využívat výhradně ověření založené na přesměrování, ponechte toto pole prázdné.';
$lang['Square.access_token'] = 'Přístupový token';
$lang['Square.application_id'] = 'ID aplikace';
$lang['Square.buildprocess.submit'] = 'Plaťte pomocí služby Square';
$lang['Square.description'] = 'Square, Inc. je společnost poskytující finanční služby, agregátor obchodních služeb a mobilní platby se sídlem v San Franciscu v Kalifornii. Má silnou spotřebitelskou základnu v malých podnicích';
$lang['Square.location_id'] = 'ID lokality';
$lang['Square.name'] = 'Čtverec';
$lang['Square.webhook'] = 'Square Webhook';
$lang['Square.webhook_note'] = 'Volitelné. Chcete-li ověřovat platby i v případě, že se zákazník na tento web již nikdy nevrátí, přihlaste se v ovládacím panelu Square k odběru událostí „payment.created“ a „payment.updated“ pomocí následující URL adresy a poté sem vložte svůj podpisový klíč. Chcete-li i nadále používat ověřování pouze přes přesměrování, nechte pole pro podpisový klíč prázdné.';
$lang['Square.webhook_signature_key'] = 'Klíč pro podepisování webhooků (volitelné)';


<?php
/**
 * Square
 *
 * @package blesta
 * @subpackage blesta.language.es_es
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Square.!error.access_token.valid'] = 'Debe introducir un código de acceso válido.';
$lang['Square.!error.application_id.valid'] = 'Debe introducir un ID de solicitud válido.';
$lang['Square.!error.location_id.valid'] = 'Debe introducir un ID de ubicación válido.';
$lang['Square.!error.webhook.order'] = 'No se ha podido recuperar el pedido al que hace referencia el pago del webhook.';
$lang['Square.!error.webhook.payment'] = 'No se ha podido recuperar el pago al que hace referencia el webhook.';
$lang['Square.!error.webhook.signature'] = 'No se ha podido verificar la firma de la solicitud del webhook.';
$lang['Square.!tooltip.webhook_signature_key'] = 'Solo es necesario si configuras un webhook para esta pasarela en el panel de control de Square. Déjalo en blanco si deseas utilizar únicamente la verificación basada en redireccionamiento.';
$lang['Square.access_token'] = 'Ficha de acceso';
$lang['Square.application_id'] = 'Identificación de la solicitud';
$lang['Square.buildprocess.submit'] = 'Pagar con Square';
$lang['Square.description'] = 'Square, Inc. es una empresa de servicios financieros, agregadores de servicios comerciales y pagos móviles con sede en San Francisco, California. Tienen una fuerte base de consumidores en pequeñas empresas';
$lang['Square.location_id'] = 'Ubicación ID';
$lang['Square.name'] = 'Cuadrado';
$lang['Square.webhook'] = 'Webhook de Square';
$lang['Square.webhook_note'] = 'Opcional. Para verificar los pagos aunque el cliente nunca vuelva a este sitio web, suscríbete a un webhook en el panel de control de Square para los eventos «payment.created» y «payment.updated» utilizando la siguiente URL y, a continuación, pega su clave de firma más arriba. Deja la clave de firma en blanco para seguir utilizando la verificación solo por redirección.';
$lang['Square.webhook_signature_key'] = 'Clave de firma de webhook (opcional)';


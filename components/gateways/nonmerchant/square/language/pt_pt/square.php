<?php
/**
 * Square
 *
 * @package blesta
 * @subpackage blesta.language.pt_pt
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Square.!error.access_token.valid'] = 'Tem de introduzir um código de acesso válido.';
$lang['Square.!error.application_id.valid'] = 'Tem de introduzir um ID de aplicação válido.';
$lang['Square.!error.location_id.valid'] = 'É necessário introduzir um ID de local válido.';
$lang['Square.!error.webhook.order'] = 'Não foi possível recuperar a encomenda a que o pagamento via webhook se refere.';
$lang['Square.!error.webhook.payment'] = 'Não foi possível recuperar o pagamento a que o webhook se refere.';
$lang['Square.!error.webhook.signature'] = 'Não foi possível verificar a assinatura do pedido do webhook.';
$lang['Square.!tooltip.webhook_signature_key'] = 'Apenas necessário se subscrever um webhook para este gateway no painel de controlo da Square. Deixe em branco para recorrer exclusivamente à verificação baseada em redirecionamento.';
$lang['Square.access_token'] = 'Token de acesso';
$lang['Square.application_id'] = 'ID da aplicação';
$lang['Square.buildprocess.submit'] = 'Pagar com Square';
$lang['Square.description'] = 'A Square, Inc. é uma empresa de serviços financeiros, agregadora de serviços comerciais e de pagamentos móveis com sede em São Francisco, Califórnia. A empresa tem uma forte base de consumidores em pequenas empresas';
$lang['Square.location_id'] = 'ID de localização';
$lang['Square.name'] = 'Square';
$lang['Square.webhook'] = 'Webhook do Square';
$lang['Square.webhook_note'] = 'Opcional. Para verificar os pagamentos, mesmo que o cliente nunca volte a este site, subscreva um webhook no painel de controlo da Square para os eventos «payment.created» e «payment.updated» utilizando o URL seguinte e, em seguida, cole a respetiva chave de assinatura acima. Deixe a chave de assinatura em branco para continuar a utilizar a verificação apenas por redirecionamento.';
$lang['Square.webhook_signature_key'] = 'Chave de assinatura do Webhook (opcional)';


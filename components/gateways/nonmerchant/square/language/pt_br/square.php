<?php
/**
 * Square
 *
 * @package blesta
 * @subpackage blesta.language.pt_br
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Square.!error.access_token.valid'] = 'Você deve inserir um token de acesso válido.';
$lang['Square.!error.application_id.valid'] = 'Você deve inserir um ID de aplicativo válido.';
$lang['Square.!error.location_id.valid'] = 'Você deve inserir um ID de local válido.';
$lang['Square.!error.webhook.order'] = 'Não foi possível recuperar o pedido ao qual o pagamento via webhook se refere.';
$lang['Square.!error.webhook.payment'] = 'Não foi possível recuperar o pagamento mencionado pelo webhook.';
$lang['Square.!error.webhook.signature'] = 'Não foi possível verificar a assinatura da solicitação do webhook.';
$lang['Square.!tooltip.webhook_signature_key'] = 'Obrigatório apenas se você configurar um webhook para este gateway no painel do Square. Deixe em branco para utilizar exclusivamente a verificação por redirecionamento.';
$lang['Square.access_token'] = 'Token de acesso';
$lang['Square.application_id'] = 'ID do aplicativo';
$lang['Square.buildprocess.submit'] = 'Pagar com o Square';
$lang['Square.description'] = 'A Square, Inc. é uma empresa de serviços financeiros, agregadora de serviços comerciais e de pagamento móvel com sede em São Francisco, Califórnia. A empresa tem uma forte base de consumidores em pequenas empresas';
$lang['Square.location_id'] = 'ID do local';
$lang['Square.name'] = 'Square';
$lang['Square.webhook'] = 'Webhook do Square';
$lang['Square.webhook_note'] = 'Opcional. Para verificar os pagamentos mesmo que o cliente nunca mais volte a este site, inscreva um webhook no painel do Square para os eventos `payment.created` e `payment.updated` usando a URL a seguir e, em seguida, cole a chave de assinatura acima. Deixe o campo da chave de assinatura em branco para continuar usando a verificação apenas por redirecionamento.';
$lang['Square.webhook_signature_key'] = 'Chave de assinatura do webhook (opcional)';


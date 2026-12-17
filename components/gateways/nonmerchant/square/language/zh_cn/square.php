<?php
/**
 * Square
 *
 * @package blesta
 * @subpackage blesta.language.zh_cn
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Square.!error.access_token.valid'] = '您必须输入有效的访问令牌。';
$lang['Square.!error.application_id.valid'] = '您必须输入有效的应用程序 ID。';
$lang['Square.!error.location_id.valid'] = '您必须输入有效的位置 ID。';
$lang['Square.!error.webhook.order'] = '无法检索到 webhook 支付所引用的订单。';
$lang['Square.!error.webhook.payment'] = '无法检索到 webhook 所引用的付款信息。';
$lang['Square.!error.webhook.signature'] = '无法验证 webhook 请求的签名。';
$lang['Square.!tooltip.webhook_signature_key'] = '仅当您在 Square 控制台中为该网关订阅了 Webhook 时才需要填写此项。若留空，则仅依赖基于重定向的验证。';
$lang['Square.access_token'] = '访问令牌';
$lang['Square.application_id'] = '应用 ID';
$lang['Square.buildprocess.submit'] = '使用 Square 支付';
$lang['Square.description'] = 'Square, Inc. 是一家金融服务、商户服务聚合和移动支付公司，总部位于加利福尼亚州旧金山。该公司在小型企业中拥有强大的消费者基础';
$lang['Square.location_id'] = '地点标识';
$lang['Square.name'] = 'Square';
$lang['Square.webhook'] = 'Square Webhook';
$lang['Square.webhook_note'] = '可选。若要验证付款（即使客户不再访问本网站），请在 Square 控制台中使用以下 URL 订阅 payment.created 和 payment.updated 事件的 Webhook，然后将相应的签名密钥粘贴到上方。若要继续使用仅重定向验证，请将签名密钥留空。';
$lang['Square.webhook_signature_key'] = 'Webhook 签名密钥（可选）';


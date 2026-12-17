<?php
/**
 * Square
 *
 * @package blesta
 * @subpackage blesta.language.ru_ru
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Square.!error.access_token.valid'] = 'Вы должны ввести действительный токен доступа.';
$lang['Square.!error.application_id.valid'] = 'Вы должны ввести действительный идентификатор приложения.';
$lang['Square.!error.location_id.valid'] = 'Вы должны ввести действительный идентификатор местоположения.';
$lang['Square.!error.webhook.order'] = 'Не удалось найти заказ, на который ссылается платеж через веб-хук.';
$lang['Square.!error.webhook.payment'] = 'Не удалось получить данные о платеже, на который ссылается веб-хук.';
$lang['Square.!error.webhook.signature'] = 'Не удалось проверить подпись запроса веб-хука.';
$lang['Square.!tooltip.webhook_signature_key'] = 'Требуется только в том случае, если вы настроили веб-хук для этого шлюза в панели управления Square. Оставьте поле пустым, если хотите использовать исключительно проверку на основе перенаправления.';
$lang['Square.access_token'] = 'Токен доступа';
$lang['Square.application_id'] = 'Идентификатор приложения';
$lang['Square.buildprocess.submit'] = 'Платите с помощью Square';
$lang['Square.description'] = 'Square, Inc. - компания, предоставляющая финансовые услуги, агрегатор торговых услуг и мобильных платежей, расположенная в Сан-Франциско, штат Калифорния. Компания имеет сильную потребительскую базу в сфере малого бизнеса.';
$lang['Square.location_id'] = 'Идентификатор местоположения';
$lang['Square.name'] = 'Square';
$lang['Square.webhook'] = 'Square Webhook';
$lang['Square.webhook_note'] = 'Необязательно. Чтобы проверять платежи даже в том случае, если клиент больше не вернётся на этот сайт, подпишитесь в панели управления Square на события `payment.created` и `payment.updated` с помощью следующего URL-адреса, а затем вставьте его ключ подписи в поле выше. Оставьте поле «Ключ подписи» пустым, чтобы продолжить использовать проверку только с перенаправлением.';
$lang['Square.webhook_signature_key'] = 'Ключ подписи веб-хука (необязательно)';


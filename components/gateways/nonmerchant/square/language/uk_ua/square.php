<?php
/**
 * Square
 *
 * @package blesta
 * @subpackage blesta.language.uk_ua
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Square.!error.access_token.valid'] = 'Ви повинні ввести дійсний Токен доступу.';
$lang['Square.!error.application_id.valid'] = 'Ви повинні ввести дійсний ідентифікатор заявки.';
$lang['Square.!error.location_id.valid'] = 'Ви повинні ввести дійсний ідентифікатор місцезнаходження.';
$lang['Square.!error.webhook.order'] = 'Не вдалося отримати замовлення, на яке посилається платіж через веб-хук.';
$lang['Square.!error.webhook.payment'] = 'Не вдалося отримати дані про платіж, на який посилається веб-хук.';
$lang['Square.!error.webhook.signature'] = 'Не вдалося перевірити підпис запиту вебхука.';
$lang['Square.!tooltip.webhook_signature_key'] = 'Цей параметр необхідний лише в тому випадку, якщо ви підключили веб-хук до цього шлюзу в панелі управління Square. Залиште поле порожнім, якщо ви хочете використовувати виключно перевірку на основі перенаправлення.';
$lang['Square.access_token'] = 'Токен доступу';
$lang['Square.application_id'] = 'Ідентифікатор заявки';
$lang['Square.buildprocess.submit'] = 'Оплачуйте з Square';
$lang['Square.description'] = 'Square, Inc. - це компанія, що надає фінансові послуги, агрегатор торговельних послуг та мобільних платежів, що базується в Сан-Франциско, штат Каліфорнія. Компанія має потужну клієнтську базу в малому бізнесі';
$lang['Square.location_id'] = 'Ідентифікатор місцезнаходження';
$lang['Square.name'] = 'Square';
$lang['Square.webhook'] = 'Square Webhook';
$lang['Square.webhook_note'] = 'Необов’язково. Щоб перевіряти платежі навіть у тому випадку, якщо клієнт більше не повернеться на цей сайт, підпишіться на веб-хук у панелі управління Square для подій payment.created та payment.updated, використовуючи наведений нижче URL-адресу, а потім вставте його ключ підпису вище. Залиште поле «Ключ підпису» порожнім, щоб і надалі використовувати перевірку лише за допомогою перенаправлення.';
$lang['Square.webhook_signature_key'] = 'Ключ підпису вебхука (необов’язково)';


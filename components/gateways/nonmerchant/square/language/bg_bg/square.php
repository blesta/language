<?php
/**
 * Square
 *
 * @package blesta
 * @subpackage blesta.language.bg_bg
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Square.!error.access_token.valid'] = 'Трябва да въведете валиден токен за достъп.';
$lang['Square.!error.application_id.valid'] = 'Трябва да въведете валиден идентификационен номер на приложението.';
$lang['Square.!error.location_id.valid'] = 'Трябва да въведете валиден идентификатор на местоположението.';
$lang['Square.!error.webhook.order'] = 'Не беше възможно да се извлече поръчката, към която се отнася плащането чрез уебхук.';
$lang['Square.!error.webhook.payment'] = 'Плащането, към което се отнася уебхукът, не можа да бъде извлечено.';
$lang['Square.!error.webhook.signature'] = 'Не беше възможно да се провери подписът на заявката за уебхук.';
$lang['Square.!tooltip.webhook_signature_key'] = 'Това е задължително само ако сте абонирали уебхук за този шлюз в таблото за управление на Square. Оставете полето празно, ако искате да разчитате единствено на проверка чрез пренасочване.';
$lang['Square.access_token'] = 'Токен за достъп';
$lang['Square.application_id'] = 'Идентификатор на приложението';
$lang['Square.buildprocess.submit'] = 'Плащане със Square';
$lang['Square.description'] = 'Square, Inc. е компания за финансови услуги, агрегатор на търговски услуги и мобилни плащания, базирана в Сан Франциско, Калифорния. Тя има силна потребителска база в малкия бизнес';
$lang['Square.location_id'] = 'Идентификатор на местоположението';
$lang['Square.name'] = 'Square';
$lang['Square.webhook'] = 'Square Webhook';
$lang['Square.webhook_note'] = 'Незадължително. За да проверявате плащанията, дори ако клиентът никога не се върне на този сайт, абонирайте уебхук в таблото за управление на Square за събитията „payment.created“ и „payment.updated“, като използвате следния URL адрес, след което поставете ключа за подпис по-горе. Оставете полето за ключа за подпис празно, за да продължите да използвате проверка само чрез пренасочване.';
$lang['Square.webhook_signature_key'] = 'Ключ за подписване на уебхук (по избор)';


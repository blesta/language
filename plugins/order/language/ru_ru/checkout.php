<?php
/**
 * Checkout
 *
 * @package blesta
 * @subpackage blesta.language.ru_ru
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Checkout.!error.empty_cart'] = 'Ваша корзина пуста, поэтому заказывать нечего.';
$lang['Checkout.!error.invalid_agree_recurring_consent'] = 'Чтобы продолжить, вы должны дать согласие на периодическое выставление счетов.';
$lang['Checkout.!error.invalid_agree_tos'] = 'Вы должны подтвердить свое согласие с условиями и положениями.';
$lang['Checkout.!error.no_payment_info'] = 'Чтобы продолжить, необходимо выбрать способ оплаты.';
$lang['Checkout.!error.not_client_owner'] = 'Чтобы продолжить, вы должны войти в систему как владелец клиента.';
$lang['Checkout.!error.order_not_created'] = 'Ваш заказ не удалось оформить. Проверьте содержимое корзины и попробуйте ещё раз.';
$lang['Checkout.!error.payment_authorize'] = 'Не удалось авторизовать платеж для выбранного платежного счета.  Пожалуйста, выберите другой счет или повторите попытку.';
$lang['Checkout.!info.ach_verification'] = 'Прежде чем использовать эту учетную запись для совершения платежа, ее необходимо подтвердить. Этот процесс перенаправит вас с текущей страницы.';
$lang['Checkout.!info.payment_in_progress'] = 'Этот платеж уже обрабатывается. Пожалуйста, подождите и попробуйте ещё раз.';
$lang['Checkout.!info.unverified_email'] = 'На указанный вами адрес электронной почты была отправлена ссылка. Пожалуйста, перейдите по ссылке в письме, чтобы подтвердить свой адрес электронной почты, прежде чем приступить к оплате.';
$lang['Checkout.!info.unverified_email_button'] = 'Повторная отправка проверочного письма';
$lang['Checkout.ach_info.field_accountnum'] = 'Номер счета';
$lang['Checkout.ach_info.field_routingnum'] = 'Маршрутный номер';
$lang['Checkout.ach_info.field_savedetails'] = 'Сохранить реквизиты платежа';
$lang['Checkout.ach_info.field_type'] = 'Тип';
$lang['Checkout.ach_info.tooltip_savedetails'] = 'Сохраненные платежные реквизиты можно использовать для оплаты в будущем, не вводя их каждый раз.';
$lang['Checkout.cc_info.field_expiration'] = 'Дата истечения срока действия';
$lang['Checkout.cc_info.field_number'] = 'Номер';
$lang['Checkout.cc_info.field_savedetails'] = 'Сохранить реквизиты платежа';
$lang['Checkout.cc_info.field_security'] = 'Код безопасности';
$lang['Checkout.cc_info.tooltip_code'] = 'Трех- или четырехзначный код безопасности, обычно расположенный на обратной стороне карты.';
$lang['Checkout.cc_info.tooltip_savedetails'] = 'Сохраненные платежные реквизиты можно использовать для оплаты в будущем, не вводя их каждый раз.';
$lang['Checkout.complete.almost_complete_description'] = 'Ваш заказ получен, ожидается оплата, указанная ниже.';
$lang['Checkout.complete.complete_description'] = 'Спасибо за ваш заказ! Ваш заказ завершен.';
$lang['Checkout.complete.header_almost_complete'] = 'Уже почти готово...';
$lang['Checkout.complete.header_complete'] = 'Заказ выполнен';
$lang['Checkout.complete.next_invoices'] = 'Выставление счетов';
$lang['Checkout.complete.next_invoices_link'] = 'Просмотреть счета-фактуры';
$lang['Checkout.complete.next_order'] = 'Вам ещё что-нибудь нужно?';
$lang['Checkout.complete.next_services'] = 'Управление услугами';
$lang['Checkout.complete.next_services_link'] = 'Просмотреть услуги';
$lang['Checkout.complete.order_number'] = 'Заказ #%1$s';
$lang['Checkout.complete.quantity'] = '%1$s @';
$lang['Checkout.complete.table_description'] = 'Описание';
$lang['Checkout.complete.table_price'] = 'Цена за единицу';
$lang['Checkout.complete.table_qty'] = 'Количество';
$lang['Checkout.complete.totals.subtotal'] = 'Промежуточный итог:';
$lang['Checkout.complete.totals.tax'] = '%1$s (%2$s%%):';
$lang['Checkout.complete.totals.total'] = 'Итого:';
$lang['Checkout.complete.totals.total_paid'] = 'Всего оплачено:';
$lang['Checkout.contact_info.field_address1'] = 'Адрес 1';
$lang['Checkout.contact_info.field_address2'] = 'Адрес 2';
$lang['Checkout.contact_info.field_city'] = 'Город';
$lang['Checkout.contact_info.field_country'] = 'Страна';
$lang['Checkout.contact_info.field_email'] = 'Электронная почта';
$lang['Checkout.contact_info.field_first_name'] = 'Имя';
$lang['Checkout.contact_info.field_last_name'] = 'Фамилия';
$lang['Checkout.contact_info.field_state'] = 'Государство';
$lang['Checkout.contact_info.field_zip'] = 'Почтовый индекс';
$lang['Checkout.getpaymentaccounts.account_name'] = '%1$s %2$s - %3$s x%4$s';
$lang['Checkout.getpaymentaccounts.paymentaccount_ach'] = 'Счета ACH';
$lang['Checkout.getpaymentaccounts.paymentaccount_cc'] = 'Счета кредитных карт';
$lang['Checkout.index.description_invoice'] = 'Счет-фактура #%1$s';
$lang['Checkout.index.field_agree_recurring_consent'] = 'Я разрешаю %1$s хранить мой способ оплаты и взимать плату с %2$s начиная с сегодняшнего дня и до тех пор, пока я не отменю платеж. Я могу отменить платеж в любое время в режиме онлайн через свою учетную запись.';
$lang['Checkout.index.field_agree_recurring_consent_heading'] = 'Авторизация на регулярное списание средств';
$lang['Checkout.index.field_agree_tos'] = 'Я прочитал и согласен с <a href="%1$s" target="_blank">Терминами и условиями</a>.';
$lang['Checkout.index.recurring_and'] = 'и';
$lang['Checkout.index.recurring_every'] = 'каждый %1$s';
$lang['Checkout.index.recurring_every_term'] = 'каждый %1$s %2$s';
$lang['Checkout.index.secure_note'] = 'Ваши платежные данные передаются в защищённом виде.';
$lang['Checkout.index.totals.credit'] = 'Кредит:';
$lang['Checkout.index.totals.discount'] = 'Скидка:';
$lang['Checkout.index.totals.paid'] = 'Оплачивается:';
$lang['Checkout.index.totals.setup_fee'] = 'Плата за установку:';
$lang['Checkout.index.totals.subtotal'] = 'Промежуточный итог:';
$lang['Checkout.index.totals.tax'] = '%1$s (%2$s%%):';
$lang['Checkout.index.totals.total'] = 'Итого:';
$lang['Checkout.setcontactview.text_none'] = 'Нет';


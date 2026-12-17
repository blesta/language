<?php
/**
 * Client Accounts
 *
 * @package blesta
 * @subpackage blesta.language.ru_ru
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['ClientAccounts.!error.account_invalid'] = 'Указанный тип платежного счета отключен или недействителен.';
$lang['ClientAccounts.!error.payment_account_type_invalid'] = 'Неверный тип платежного счета.';
$lang['ClientAccounts.!info.account_info'] = 'Платежные счета позволяют хранить информацию о платежах в файле и могут использоваться для оплаты счетов. Счет оплаты, выбранный в качестве счета по умолчанию, будет использоваться для автоматических повторяющихся платежей.';
$lang['ClientAccounts.!info.ach_verification'] = 'Вам необходимо подтвердить эту учетную запись, прежде чем использовать ее для совершения платежа.';
$lang['ClientAccounts.!info.ach_verification_edit'] = 'После редактирования этой учетной записи вам нужно будет подтвердить ее, прежде чем использовать для совершения платежа.';
$lang['ClientAccounts.!info.no_accounts'] = 'В настоящее время у вас нет ни одного платежного счета. Добавьте свой первый платежный счет ниже.';
$lang['ClientAccounts.!notice.ach_disabled'] = 'В настоящее время счета ACH-платежей отключены и не могут быть обновлены.';
$lang['ClientAccounts.!notice.cc_disabled'] = 'Счета для оплаты кредитными картами в настоящее время отключены и не могут быть обновлены.';
$lang['ClientAccounts.!notice.disabled'] = 'Возможность добавления платежных счетов в настоящее время отключена.';
$lang['ClientAccounts.!notice.reenable_autodebit'] = 'Автоматические платежи были специально отключены для этой учетной записи, пожалуйста, свяжитесь с сотрудником для повторной активации. Вы можете выбрать платежный счет по умолчанию, но с него не будут автоматически списываться деньги до тех пор, пока он не будет активирован сотрудниками.';
$lang['ClientAccounts.!success.account_created'] = 'Платежный счет был успешно создан.';
$lang['ClientAccounts.!success.achaccount_deleted'] = 'Платежный счет был успешно удален.';
$lang['ClientAccounts.!success.achaccount_updated'] = 'Платежный счет был успешно обновлен.';
$lang['ClientAccounts.!success.achaccount_verified'] = 'Платежный счет был успешно проверен.';
$lang['ClientAccounts.!success.ccaccount_deleted'] = 'Платежный счет был успешно удален.';
$lang['ClientAccounts.!success.ccaccount_updated'] = 'Платежный счет был успешно обновлен.';
$lang['ClientAccounts.!success.credit_handling_updated'] = 'Настройки обработки кредитов были успешно обновлены.';
$lang['ClientAccounts.!success.defaultaccount_deleted'] = 'Платежный счет по умолчанию был удален.';
$lang['ClientAccounts.!success.defaultaccount_updated'] = 'Платежный счет по умолчанию был обновлен.';
$lang['ClientAccounts.ach_info.field_accountnum'] = 'Номер счета';
$lang['ClientAccounts.ach_info.field_routingnum'] = 'Маршрутный номер';
$lang['ClientAccounts.ach_info.field_savedetails'] = 'Сохранить счет';
$lang['ClientAccounts.ach_info.field_type'] = 'Тип';
$lang['ClientAccounts.ach_info.heading_ach'] = 'Информация о банковском счете';
$lang['ClientAccounts.add.boxtitle_create'] = 'Добавить платежный счет';
$lang['ClientAccounts.add.btn_back'] = 'Вернуться к платежным счетам';
$lang['ClientAccounts.add.field_accountsubmit'] = 'Создать аккаунт';
$lang['ClientAccounts.add.field_ach_type'] = 'ACH';
$lang['ClientAccounts.add.field_cc_type'] = 'Кредитная карта';
$lang['ClientAccounts.add.field_nextsubmit'] = 'Продолжить';
$lang['ClientAccounts.add.heading_account_type'] = 'Тип счета';
$lang['ClientAccounts.add.page_title'] = 'Клиент #%1$s Добавить счет для оплаты';
$lang['ClientAccounts.cc_info.field_expiration'] = 'Дата истечения срока действия';
$lang['ClientAccounts.cc_info.field_number'] = 'Номер';
$lang['ClientAccounts.cc_info.field_savedetails'] = 'Сохранить счет';
$lang['ClientAccounts.cc_info.field_security'] = 'Код безопасности';
$lang['ClientAccounts.cc_info.heading_cc'] = 'Информация о кредитной карте';
$lang['ClientAccounts.cc_info.tooltip_code'] = 'Трех- или четырехзначный код безопасности, обычно расположенный на обратной стороне карты.';
$lang['ClientAccounts.contact_info.field_address1'] = 'Адрес 1';
$lang['ClientAccounts.contact_info.field_address2'] = 'Адрес 2';
$lang['ClientAccounts.contact_info.field_city'] = 'Город';
$lang['ClientAccounts.contact_info.field_company'] = 'Компания';
$lang['ClientAccounts.contact_info.field_contact_id'] = 'Скопируйте контактную информацию из';
$lang['ClientAccounts.contact_info.field_country'] = 'Страна';
$lang['ClientAccounts.contact_info.field_email'] = 'Электронная почта';
$lang['ClientAccounts.contact_info.field_first_name'] = 'Имя';
$lang['ClientAccounts.contact_info.field_last_name'] = 'Фамилия';
$lang['ClientAccounts.contact_info.field_state'] = 'Государство';
$lang['ClientAccounts.contact_info.field_title'] = 'Название';
$lang['ClientAccounts.contact_info.field_zip'] = 'Почтовый индекс';
$lang['ClientAccounts.contact_info.heading_contact'] = 'Контактная информация';
$lang['ClientAccounts.contact_info.text_select_contact'] = 'Вы можете выбрать существующий контакт для предварительного заполнения этой формы.';
$lang['ClientAccounts.credithandling.boxtitle_credithandling'] = 'Работа с кредитами';
$lang['ClientAccounts.credithandling.field_submit'] = 'Обновление настроек';
$lang['ClientAccounts.credithandling.heading_currency'] = 'Валюта';
$lang['ClientAccounts.credithandling.heading_threshold'] = 'Порог уведомления';
$lang['ClientAccounts.credithandling.text_description'] = 'Настройте уведомления о низком балансе. Вы будете ежедневно получать электронное письмо, когда ваш кредитный баланс опускается ниже пороговой суммы для любой валюты.';
$lang['ClientAccounts.editach.boxtitle_editach'] = 'Редактировать счет ACH';
$lang['ClientAccounts.editach.field_accountsubmit'] = 'Редактировать учетную запись';
$lang['ClientAccounts.editach.page_title'] = 'Клиент #%1$s Редактировать счет ACH';
$lang['ClientAccounts.editcc.boxtitle_editcc'] = 'Редактировать счет кредитной карты';
$lang['ClientAccounts.editcc.field_accountsubmit'] = 'Редактировать учетную запись';
$lang['ClientAccounts.editcc.page_title'] = 'Клиент #%1$s Редактирование счета кредитной карты';
$lang['ClientAccounts.index.badge_autodebit'] = 'Автоматическое списание';
$lang['ClientAccounts.index.badge_expired'] = 'Срок действия истек';
$lang['ClientAccounts.index.badge_expiring'] = 'Срок действия скоро истекает';
$lang['ClientAccounts.index.boxtitle_accounts'] = 'Платежные счета';
$lang['ClientAccounts.index.boxtitle_credithandling'] = 'Уведомления об остатке на счете';
$lang['ClientAccounts.index.confirm_delete'] = 'Вы уверены, что хотите удалить этот платежный счет?';
$lang['ClientAccounts.index.create_account'] = 'Добавить платежный счет';
$lang['ClientAccounts.index.credit_description'] = 'Получайте уведомления, когда остаток средств на вашем счете опускается ниже заданного порога.';
$lang['ClientAccounts.index.credit_notify_label'] = 'Сообщите мне, когда мой баланс опустится ниже';
$lang['ClientAccounts.index.credit_save'] = 'Сохранить';
$lang['ClientAccounts.index.field_accountsubmit'] = 'Установить счет для оплаты по умолчанию';
$lang['ClientAccounts.index.field_removeautodebit'] = 'Удалить автодебит';
$lang['ClientAccounts.index.heading_last4'] = 'Последние 4';
$lang['ClientAccounts.index.heading_name'] = 'Имя';
$lang['ClientAccounts.index.heading_options'] = 'Действия';
$lang['ClientAccounts.index.heading_type'] = 'Тип';
$lang['ClientAccounts.index.no_results'] = 'У вас нет платежных счетов.';
$lang['ClientAccounts.index.option_delete'] = 'Удалить';
$lang['ClientAccounts.index.option_edit'] = 'Редактировать';
$lang['ClientAccounts.index.option_verify'] = 'Проверьте';
$lang['ClientAccounts.index.page_title'] = 'Счета клиентов #%1$s';
$lang['ClientAccounts.index.type_ach'] = '%1$s - %2$s';
$lang['ClientAccounts.index.type_cc'] = '%1$s - %2$s';
$lang['ClientAccounts.navigation.nav_credithandling'] = 'Работа с кредитами';
$lang['ClientAccounts.navigation.nav_dashboard'] = 'Приборная панель';
$lang['ClientAccounts.navigation.nav_paymentaccounts'] = 'Платежные счета';
$lang['ClientAccounts.navigation.nav_paymentaccounts_add'] = 'Добавить платежный счет';
$lang['ClientAccounts.navigation.nav_return'] = 'Вернуться к приборной панели';
$lang['ClientAccounts.setcontactview.text_none'] = 'Нет';
$lang['ClientAccounts.verifyach.boxtitle_verifyach'] = 'Проверка счета ACH';
$lang['ClientAccounts.verifyach.field_accountsubmit'] = 'Подтвердить учетную запись';
$lang['ClientAccounts.verifyach.field_firstdeposit'] = 'Первый депозит';
$lang['ClientAccounts.verifyach.field_seconddeposit'] = 'Второй депозит';
$lang['ClientAccounts.verifyach.page_title'] = 'Клиент #%1$s Верифицируйте счет ACH';


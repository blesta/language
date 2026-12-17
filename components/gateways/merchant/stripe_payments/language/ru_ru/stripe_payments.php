<?php
/**
 * Stripe Payments
 *
 * @package blesta
 * @subpackage blesta.language.ru_ru
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['StripePayments.!error.account_customer_mismatch'] = 'Этот банковский счет не привязан к вашей учетной записи и не может использоваться.';
$lang['StripePayments.!error.ach.invalid_account'] = 'Банковский счет этого клиента не найден.';
$lang['StripePayments.!error.ach.unverified'] = 'Не удалось подтвердить банковский счет. Пожалуйста, проверьте суммы пополнения и попробуйте ещё раз.';
$lang['StripePayments.!error.auth'] = 'Шлюз не смог пройти аутентификацию.';
$lang['StripePayments.!error.bank_account_unverified'] = 'Прежде чем использовать банковский счет для совершения платежа, необходимо его верифицировать.';
$lang['StripePayments.!error.india_mandate_max_amount.format'] = 'Пожалуйста, введите допустимую сумму для максимального периодического списания.';
$lang['StripePayments.!error.invalid_request_error'] = 'Платежный шлюз вернул ошибку при обработке запроса.';
$lang['StripePayments.!error.oauth.account_check_failed'] = 'Не удалось подтвердить учетную запись, к которой относятся ваши ключи API, поэтому ничего не изменилось. Пожалуйста, попробуйте ещё раз.';
$lang['StripePayments.!error.oauth.account_mismatch'] = 'Это не та учетная запись Stripe, с которой связаны ваши ключи API, поэтому ничего не изменилось. Чтобы перейти к ней, выберите «Использовать другую учетную запись».';
$lang['StripePayments.!error.oauth.convert_no_key'] = 'Переключаться на другие API-ключи не нужно, поэтому ничего не изменилось. Вместо этого воспользуйтесь функцией «Подключиться к Stripe».';
$lang['StripePayments.!error.oauth.extras_invalid'] = 'Запрос не распознан. Обновите страницу и попробуйте ещё раз.';
$lang['StripePayments.!error.oauth.key_unrecognized'] = 'Этот ключ нельзя заменить на месте, поэтому ничего не изменилось. Вместо этого выберите «Использовать другую учетную запись».';
$lang['StripePayments.!error.oauth.keys_stored'] = 'Этот шлюз использует ключи API, поэтому ничего не изменилось. Выберите «Перейти на Stripe Connect» или «Использовать другую учетную запись».';
$lang['StripePayments.!error.oauth.mode_mismatch'] = 'Это разрешение не соответствует режиму ваших ключей API (производственный или тестовый), поэтому ничего не изменилось.';
$lang['StripePayments.!error.payment_method_microdeposit_failed'] = 'Нам не удалось перечислить средства на этот банковский счет. Пожалуйста, проверьте реквизиты счета и попробуйте ещё раз.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_attempts_exceeded'] = 'Вы превысили допустимое количество попыток подтверждения. Пожалуйста, удалите этот платежный счет и добавьте его заново.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_timeout'] = 'Этот банковский счет не был подтвержден в установленный срок. Пожалуйста, удалите этот платежный счет и добавьте его заново.';
$lang['StripePayments.!error.publishable_key.empty'] = 'Пожалуйста, введите ключ для публикации.';
$lang['StripePayments.!error.secret_key.empty'] = 'Введите секретный ключ.';
$lang['StripePayments.!error.secret_key.valid'] = 'Невозможно подключиться к API Stripe, используя указанный секретный ключ.';
$lang['StripePayments.!error.setup_intent_missing'] = 'Не удалось найти подтверждение банковского счета. Пожалуйста, удалите этот платежный счет и добавьте его заново.';
$lang['StripePayments.!error.verification_incomplete'] = 'Не удалось подтвердить этот банковский счет. Проверьте введенные данные и попробуйте ещё раз.';
$lang['StripePayments.ach_form.collect_button'] = 'Подключить банковский счет';
$lang['StripePayments.ach_form.collect_cancelled'] = 'Банковский счет не был подключен. Пожалуйста, попробуйте ещё раз.';
$lang['StripePayments.ach_form.collect_notice'] = 'Подключите свой банковский счет для авторизации платежей. Вы можете войти в личный кабинет своего банка, чтобы подключить счет мгновенно, или ввести номер счета и код банка вручную.';
$lang['StripePayments.ach_form.collect_requirements'] = 'Введите выше своё имя и адрес для выставления счетов, чтобы привязать банковский счёт.';
$lang['StripePayments.ach_form.confirm_failed'] = 'Авторизация этого банковского счета не удалась. Пожалуйста, попробуйте подключить его ещё раз.';
$lang['StripePayments.ach_form.current_account'] = 'Текущий банковский счет: %1$s, заканчивающийся на %2$s';
$lang['StripePayments.ach_form.field_account_number'] = 'Номер счета';
$lang['StripePayments.ach_form.field_first_deposit'] = 'Первый депозит';
$lang['StripePayments.ach_form.field_holder_type'] = 'Тип держателя';
$lang['StripePayments.ach_form.field_holder_type_company'] = 'Компания';
$lang['StripePayments.ach_form.field_holder_type_individual'] = 'Индивидуалка';
$lang['StripePayments.ach_form.field_routing_number'] = 'Маршрутный номер';
$lang['StripePayments.ach_form.field_second_deposit'] = 'Второй депозит';
$lang['StripePayments.ach_form.field_type'] = 'Тип счета';
$lang['StripePayments.ach_form.legacy_notice'] = 'Этот банковский счет был сохранен с помощью устаревшей интеграции, которая больше не поддерживается. Пожалуйста, подключите свой банковский счет заново, чтобы продолжить оплату с его помощью.';
$lang['StripePayments.ach_form.mandate_accept'] = 'Принять и продолжить';
$lang['StripePayments.ach_form.mandate_authorization'] = 'Нажимая кнопку «Принять и продолжить», вы разрешаете компании %1$s списывать с указанного выше банковского счета любую сумму, причитающуюся в связи с использованием вами услуг сайта %1$s и/или покупкой товаров на сайте %1$s, в соответствии с условиями использования сайта %1$s, до тех пор, пока данное разрешение не будет отозвано. Вы можете изменить или отменить данное разрешение в любое время, направив уведомление на адрес %1$s за 30 (тридцать) дней до вступления изменения или отмены в силу.';
$lang['StripePayments.ach_form.mandate_future_usage'] = 'Если вы пользуетесь услугами %1$s или периодически приобретаете дополнительные продукты в соответствии с условиями %1$s, вы разрешаете %1$s периодически списывать средства с вашего банковского счета. Платежи, выходящие за рамки разрешенных выше регулярных списаний, будут списываться только после получения вашего разрешения.';
$lang['StripePayments.ach_form.not_collected'] = 'Прежде чем продолжить, подключите свой банковский счет и подтвердите авторизацию.';
$lang['StripePayments.ach_form.pending_microdeposits'] = 'Ваш банковский счет подключен. В течение 1–2 рабочих дней мы перечислим на него небольшую сумму, которую вам необходимо будет подтвердить, прежде чем вы сможете начать пользоваться счетом.';
$lang['StripePayments.ach_form.replace_button'] = 'Используйте другой банковский счет';
$lang['StripePayments.ach_form.verification_notice'] = 'Указанные в системе данные банковского счета пока не подтверждены. Ввод новых реквизитов банковского счета ниже приведет к их замене.';
$lang['StripePayments.ach_form.verified'] = 'Ваш банковский счет подключен и подтвержден.';
$lang['StripePayments.ach_form.working'] = 'Пожалуйста, подождите...';
$lang['StripePayments.ach_verification_form.amounts_notice'] = 'Если в выписке из банка вместо проверочного кода указаны два небольших поступления, оставьте поле выше пустым и введите суммы поступлений в центах ниже.';
$lang['StripePayments.ach_verification_form.field_descriptor_code'] = 'Проверочный код';
$lang['StripePayments.ach_verification_form.field_first_deposit'] = 'Первый депозит';
$lang['StripePayments.ach_verification_form.field_second_deposit'] = 'Второй депозит';
$lang['StripePayments.ach_verification_form.notice'] = 'Мы перечислили небольшую сумму на ваш банковский счет. Введите 6-значный код из выписки из банка для подтверждения счета.';
$lang['StripePayments.ach_verification_form.placeholder_descriptor_code'] = 'SM11AA';
$lang['StripePayments.ach_verification_form.tooltip_descriptor_code'] = 'Этот 6-символьный код начинается с букв «SM» и указан в описании депозита на сумму $0,01 в вашей выписке.';
$lang['StripePayments.charge_description'] = 'Плата за %1$s';
$lang['StripePayments.charge_description_default'] = 'Взимание платы за указанную сумму';
$lang['StripePayments.description'] = 'Использует Stripe Elements и API запроса платежа для автоматической обработки 3D Secure и SCA для отправки кредитных карт непосредственно через Stripe.';
$lang['StripePayments.heading_legacy_ach_accounts'] = 'Устаревшие банковские счета';
$lang['StripePayments.heading_migrate_accounts'] = 'Перенос старых платежных счетов';
$lang['StripePayments.india_mandate_max_amount'] = 'Максимальная сумма периодического списания (Индия)';
$lang['StripePayments.india_mandate_max_amount_note'] = 'Требуется для включения функции автоматических периодических списаний с карт, выпущенных в Индии. Это максимальная сумма, которая может быть списана с такой карты в рамках любого отдельного будущего платежа, осуществляемого вне сеанса, в валюте, в которой осуществляется обработка. Оставьте поле пустым, чтобы разрешить сохранение индийских карт без регистрации для автоматических периодических списаний.';
$lang['StripePayments.migrate_accounts'] = 'Перенос учетных записей';
$lang['StripePayments.name'] = 'Stripe Payments';
$lang['StripePayments.oauth.api_keys'] = 'Использование ключей API';
$lang['StripePayments.oauth.badge_live'] = 'В прямом эфире';
$lang['StripePayments.oauth.badge_test'] = 'Тест';
$lang['StripePayments.oauth.connect'] = 'Подключиться к Stripe';
$lang['StripePayments.oauth.connect_test'] = 'Вместо этого настройте систему в режиме «песочницы»/тестовом режиме';
$lang['StripePayments.oauth.connect_text'] = 'Подключите свою учетную запись Stripe, чтобы начать принимать платежи. Ваши учетные данные управляются автоматически, поэтому вам не нужно копировать или обновлять ключи API.';
$lang['StripePayments.oauth.connected'] = 'Подключено к учетной записи Stripe %1$s';
$lang['StripePayments.oauth.convert'] = 'Перейти на Stripe Connect';
$lang['StripePayments.oauth.convert_restricted'] = 'Ключи с ограниченным доступом нельзя переключить на Stripe Connect без смены существующих настроек.';
$lang['StripePayments.oauth.convert_text'] = 'Перейдите на Stripe Connect, чтобы больше не заниматься управлением ключами. Ваша учетная запись и сохраненные способы оплаты останутся без изменений.';
$lang['StripePayments.oauth.disconnect'] = 'Отключить';
$lang['StripePayments.oauth.modal_cancel'] = 'Отменить';
$lang['StripePayments.oauth.modal_disconnect_text'] = 'В результате доступ Blesta к вашей учетной записи Stripe будет отменен, а платежный шлюз останется не настроенным, поэтому дальнейшая обработка платежей будет невозможна до тех пор, пока он не будет настроен заново. Сохраненные способы оплаты ваших клиентов останутся в вашей учетной записи Stripe и снова начнут работать, если вы вновь подключитесь к той же учетной записи.';
$lang['StripePayments.oauth.modal_disconnect_title'] = 'Отключить Stripe';
$lang['StripePayments.oauth.modal_reconnect_count'] = '%1$s Сохраненные способы оплаты доступны только для текущего счета.';
$lang['StripePayments.oauth.modal_reconnect_count_one'] = 'Сохраненный способ оплаты работает только с текущим счетом.';
$lang['StripePayments.oauth.modal_reconnect_submit'] = 'Перейти на Stripe';
$lang['StripePayments.oauth.modal_reconnect_test'] = 'Использовать тестовый режим';
$lang['StripePayments.oauth.modal_reconnect_text'] = 'Выберите учетную запись в Stripe. Текущее подключение будет действовать до тех пор, пока вы не завершите операцию.';
$lang['StripePayments.oauth.modal_reconnect_title'] = 'Повторно подключиться к Stripe';
$lang['StripePayments.oauth.modal_replace_count'] = '%1$s сохраненные способы оплаты перестанут работать.';
$lang['StripePayments.oauth.modal_replace_count_one'] = '1 сохраненный способ оплаты перестанет работать.';
$lang['StripePayments.oauth.modal_replace_submit'] = 'Перейти на Stripe';
$lang['StripePayments.oauth.modal_replace_text'] = 'Ваши ключи API будут заменены на ключи той учетной записи, которую вы авторизуете. Сохраненные способы оплаты останутся привязанными к текущей учетной записи и не будут работать с новой.';
$lang['StripePayments.oauth.modal_replace_title'] = 'Используйте другую учетную запись Stripe';
$lang['StripePayments.oauth.pending'] = 'В настоящее время выполняется авторизация через Stripe.';
$lang['StripePayments.oauth.pending_cancel'] = 'Отменить';
$lang['StripePayments.oauth.pending_connected'] = 'В настоящее время выполняется авторизация через Stripe. Текущее соединение будет оставаться активным до завершения этого процесса.';
$lang['StripePayments.oauth.reconnect'] = 'Восстановить соединение';
$lang['StripePayments.oauth.recovery'] = 'Stripe отключен. Нажмите «Подключиться к Stripe», чтобы завершить настройку. При повторном подключении к той же учетной записи Stripe будут восстановлены сохраненные способы оплаты ваших клиентов.';
$lang['StripePayments.oauth.replace'] = 'Используйте другую учетную запись';
$lang['StripePayments.oauth.revocation_pending'] = 'Не удалось отвязать ранее подключённую учётную запись Stripe %1$s. Попробуйте ещё раз или удалите её из панели управления Stripe.';
$lang['StripePayments.oauth.revocation_retry'] = 'Повторить попытку';
$lang['StripePayments.oauth.use_api_keys'] = 'Вместо этого используйте ключи API';
$lang['StripePayments.publishable_key'] = 'Публикуемый ключ API';
$lang['StripePayments.request_three_d_secure'] = 'Поток аутентификации 3D Secure';
$lang['StripePayments.request_three_d_secure_automatic'] = 'Позвольте Stripe определять, когда нужно представить вызов 3D Secure';
$lang['StripePayments.request_three_d_secure_challenge'] = 'Представляйте вызов 3D Secure каждый раз, когда клиент сохраняет метод оплаты или обрабатывает метод оплаты (сохраненный или несохраненный).';
$lang['StripePayments.request_three_d_secure_frictionless'] = 'Представляйте вызов 3D Secure каждый раз, когда клиент сохраняет метод оплаты или обрабатывает несохраненный метод оплаты';
$lang['StripePayments.request_three_d_secure_note'] = 'Если вы являетесь пользователем Stripe в Индии, перед сохранением новой карты в Stripe вы всегда должны выполнять аутентификацию 3D Secure (3DS).';
$lang['StripePayments.secret_key'] = 'Секретный ключ API';
$lang['StripePayments.text_accounts_remaining'] = 'Осталось счетов: %1$s';
$lang['StripePayments.text_legacy_ach_accounts'] = 'С этих счетов по-прежнему списываются средства в обычном режиме, и никаких немедленных действий не требуется. Их невозможно перенести автоматически, поскольку Stripe не позволяет повторно сохранять уже добавленный банковский счет от имени клиента. Чтобы перевести клиента на текущую интеграцию, попросите его удалить банковский счет и добавить его заново.';
$lang['StripePayments.text_migrate_accounts'] = 'Вы можете автоматически перенести счета платежей, хранящиеся за пределами сайта на старом шлюзе Stripe, на этот шлюз Stripe Payments. Счета, которые не хранятся за пределами сайта, должны быть перенесены путем ручного создания новых платежных счетов. Для предотвращения таймаутов миграция будет выполняться партиями по %1$s. Запустите эту процедуру столько раз, сколько потребуется для переноса всех платежных аккаунтов.';
$lang['StripePayments.tooltip_india_mandate_max_amount'] = 'В соответствии с правилами Резервного банка Индии (RBI) при регулярных (внесессионных) списаниях с индийских карт на сумму, превышающую указанный лимит, клиенту потребуется отдельно подтвердить платеж.';
$lang['StripePayments.tooltip_publishable_key'] = 'Ваш ключ публикации API предназначен для работы в реальном или тестовом режиме. Убедитесь, что вы используете правильный ключ.';
$lang['StripePayments.tooltip_secret_key'] = 'Секретный ключ API предназначен для живого или тестового режима. Убедитесь, что вы используете правильный ключ.';
$lang['StripePayments.warning_legacy_ach_accounts'] = '%1$s банковские счета по-прежнему хранятся с использованием интеграции, которую Stripe признала устаревшей.';
$lang['StripePayments.warning_migrate_accounts'] = 'Не удаляйте старый шлюз Stripe до завершения работы с этим инструментом миграции. В противном случае инструмент станет недоступным.';
$lang['StripePayments.webhook'] = 'Веб-крючок Stripe';
$lang['StripePayments.webhook_note'] = 'Рекомендуется настроить следующий url в качестве Webhook для событий "payment_intent" и "charge" в вашем аккаунте Stripe.';


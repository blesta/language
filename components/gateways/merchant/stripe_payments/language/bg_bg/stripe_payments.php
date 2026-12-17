<?php
/**
 * Stripe Payments
 *
 * @package blesta
 * @subpackage blesta.language.bg_bg
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['StripePayments.!error.account_customer_mismatch'] = 'Тази банкова сметка не е свързана с вашия акаунт и не може да се използва.';
$lang['StripePayments.!error.ach.invalid_account'] = 'Не беше намерена банкова сметка за този клиент.';
$lang['StripePayments.!error.ach.unverified'] = 'Не беше възможно да се потвърди банковата сметка. Моля, проверете сумите на депозитите и опитайте отново.';
$lang['StripePayments.!error.auth'] = 'Шлюзът не може да се удостовери.';
$lang['StripePayments.!error.bank_account_unverified'] = 'Преди да използвате банковата си сметка за извършване на плащане, трябва да я потвърдите.';
$lang['StripePayments.!error.india_mandate_max_amount.format'] = 'Моля, въведете валидна сума за максималната периодична такса.';
$lang['StripePayments.!error.invalid_request_error'] = 'Шлюзът за плащане е върнал грешка при обработката на заявката.';
$lang['StripePayments.!error.oauth.account_check_failed'] = 'Не успяхме да потвърдим профила, към който принадлежат вашите API ключове, затова нищо не се промени. Моля, опитайте отново.';
$lang['StripePayments.!error.oauth.account_mismatch'] = 'Това не е акаунтът в Stripe, който използват вашите API ключове, така че нищо не се е променило. За да преминете към него, изберете „Използвай друг акаунт“.';
$lang['StripePayments.!error.oauth.convert_no_key'] = 'Няма API ключове, от които да се превключи, така че нищо не се е променило. Вместо това използвайте „Свържи със Stripe“.';
$lang['StripePayments.!error.oauth.extras_invalid'] = 'Заявката не беше разпозната. Презаредете страницата и опитайте отново.';
$lang['StripePayments.!error.oauth.key_unrecognized'] = 'Този ключ не може да бъде сменен на място, така че нищо не се промени. Вместо това изберете „Използвай друг акаунт“.';
$lang['StripePayments.!error.oauth.keys_stored'] = 'Този шлюз използва API ключове, така че нищо не се е променило. Изберете „Преминаване към Stripe Connect“ или „Използване на друг акаунт“.';
$lang['StripePayments.!error.oauth.mode_mismatch'] = 'Това разрешение не съответства на режима на вашите API ключове (производствен или тестов), затова нищо не се е променило.';
$lang['StripePayments.!error.payment_method_microdeposit_failed'] = 'Не успяхме да преведем сумата по тази банкова сметка. Моля, проверете данните за сметката и опитайте отново.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_attempts_exceeded'] = 'Превишили сте броя на допустимите опити за потвърждение. Моля, премахнете тази платежна сметка и я добавете отново.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_timeout'] = 'Тази банкова сметка не беше потвърдена в рамките на разрешения срок. Моля, премахнете тази сметка за плащания и я добавете отново.';
$lang['StripePayments.!error.publishable_key.empty'] = 'Моля, въведете ключ за публикуване.';
$lang['StripePayments.!error.secret_key.empty'] = 'Моля, въведете секретен ключ.';
$lang['StripePayments.!error.secret_key.valid'] = 'Невъзможно е да се свържете с API на Stripe, като използвате дадения секретен ключ.';
$lang['StripePayments.!error.setup_intent_missing'] = 'Не беше намерена потвърждението за банковата сметка. Моля, премахнете тази сметка за плащания и я добавете отново.';
$lang['StripePayments.!error.verification_incomplete'] = 'Тази банкова сметка не можа да бъде потвърдена. Моля, проверете въведените данни и опитайте отново.';
$lang['StripePayments.ach_form.collect_button'] = 'Свързване на банкова сметка';
$lang['StripePayments.ach_form.collect_cancelled'] = 'Не е свързана банкова сметка. Моля, опитайте отново.';
$lang['StripePayments.ach_form.collect_notice'] = 'Свържете банковата си сметка, за да разрешите плащанията. Можете да влезете в профила си в банката, за да я свържете незабавно, или да въведете номера на сметката и маршрутния номер ръчно.';
$lang['StripePayments.ach_form.collect_requirements'] = 'Въведете името си и адреса за фактуриране по-горе, за да свържете банкова сметка.';
$lang['StripePayments.ach_form.confirm_failed'] = 'Тази банкова сметка не можа да бъде одобрена. Моля, опитайте да я свържете отново.';
$lang['StripePayments.ach_form.current_account'] = 'Текуща банкова сметка: %1$s, завършваща на %2$s';
$lang['StripePayments.ach_form.field_account_number'] = 'Номер на сметката';
$lang['StripePayments.ach_form.field_first_deposit'] = 'Първи депозит';
$lang['StripePayments.ach_form.field_holder_type'] = 'Тип на държача';
$lang['StripePayments.ach_form.field_holder_type_company'] = 'Компания';
$lang['StripePayments.ach_form.field_holder_type_individual'] = 'Индивидуално';
$lang['StripePayments.ach_form.field_routing_number'] = 'Номер на рутинга';
$lang['StripePayments.ach_form.field_second_deposit'] = 'Втори депозит';
$lang['StripePayments.ach_form.field_type'] = 'Тип на сметката';
$lang['StripePayments.ach_form.legacy_notice'] = 'Тази банкова сметка е била добавена чрез по-стара интеграция, която вече не се поддържа. Моля, свържете отново банковата си сметка, за да продължите да плащате чрез нея.';
$lang['StripePayments.ach_form.mandate_accept'] = 'Приеми и продължи';
$lang['StripePayments.ach_form.mandate_authorization'] = 'Като кликнете върху „Приемам и продължавам“, Вие упълномощавате %1$s да дебитира посочената по-горе банкова сметка за всяка дължима сума, свързана с такси, възникнали в резултат на използването от Ваша страна на услугите на %1$s и/или закупуването на продукти от %1$s, в съответствие с уебсайта %1$s и неговите условия, до отмяната на настоящото упълномощение. Можете да промените или отмените настоящото упълномощение по всяко време, като изпратите уведомление на %1$s с 30 (тридесет) дни предизвестие.';
$lang['StripePayments.ach_form.mandate_future_usage'] = 'Ако използвате услугите на %1$s или периодично закупувате допълнителни продукти в съответствие с условията на %1$s, Вие упълномощавате %1$s периодично да дебитира Вашата банкова сметка. Плащания, които не попадат в обхвата на разрешените по-горе редовни дебити, ще бъдат дебитирани само след получаване на вашето разрешение.';
$lang['StripePayments.ach_form.not_collected'] = 'Моля, свържете банковата си сметка и потвърдете разрешението, преди да продължите.';
$lang['StripePayments.ach_form.pending_microdeposits'] = 'Вашата банкова сметка е свързана. В рамките на 1–2 работни дни ще преведем към нея малък депозит, който ще трябва да потвърдите, преди да можете да използвате сметката.';
$lang['StripePayments.ach_form.replace_button'] = 'Използвайте друга банкова сметка';
$lang['StripePayments.ach_form.verification_notice'] = 'Наличната в момента банкова сметка не е потвърдена. Ако въведете новите данни за банковата сметка по-долу, те ще заменят старите.';
$lang['StripePayments.ach_form.verified'] = 'Вашата банкова сметка е свързана и потвърдена.';
$lang['StripePayments.ach_form.working'] = 'Моля, изчакайте...';
$lang['StripePayments.ach_verification_form.amounts_notice'] = 'Ако банката Ви показва два малки депозита вместо код за потвърждение, оставете горното поле празно и въведете сумите на депозитите в центове по-долу.';
$lang['StripePayments.ach_verification_form.field_descriptor_code'] = 'Код за потвърждение';
$lang['StripePayments.ach_verification_form.field_first_deposit'] = 'Първи депозит';
$lang['StripePayments.ach_verification_form.field_second_deposit'] = 'Втори депозит';
$lang['StripePayments.ach_verification_form.notice'] = 'Изпратихме малък депозит по банковата ви сметка. Въведете 6-цифрения код от банковото ви извлечение, за да потвърдите сметката.';
$lang['StripePayments.ach_verification_form.placeholder_descriptor_code'] = 'SM11AA';
$lang['StripePayments.ach_verification_form.tooltip_descriptor_code'] = 'Този 6-символен код започва с „SM“ и фигурира в описанието на депозит в размер на $0,01 във вашия извлечение.';
$lang['StripePayments.charge_description'] = 'Такса за %1$s';
$lang['StripePayments.charge_description_default'] = 'Заплащане на определена сума';
$lang['StripePayments.description'] = 'Използва елементите на Stripe и API за заявки за плащане, за да обработва автоматично 3D Secure и SCA за изпращане на кредитни карти директно през Stripe';
$lang['StripePayments.heading_legacy_ach_accounts'] = 'Стари банкови сметки';
$lang['StripePayments.heading_migrate_accounts'] = 'Мигриране на стари сметки за плащане';
$lang['StripePayments.india_mandate_max_amount'] = 'Максимална сума на периодичните такси (Индия)';
$lang['StripePayments.india_mandate_max_amount_note'] = 'Необходимо е, за да се активират автоматичните периодични плащания за карти, издадени в Индия. Това е максималната сума, която може да бъде начислена по такава карта при всяко бъдещо плащане извън сесия, във валутата, в която се извършва транзакцията. Оставете полето празно, за да позволите запазването на индийски карти без регистриране за автоматични периодични плащания.';
$lang['StripePayments.migrate_accounts'] = 'Мигриране на акаунти';
$lang['StripePayments.name'] = 'Stripe Payments';
$lang['StripePayments.oauth.api_keys'] = 'Използване на API ключове';
$lang['StripePayments.oauth.badge_live'] = 'На живо';
$lang['StripePayments.oauth.badge_test'] = 'Тест';
$lang['StripePayments.oauth.connect'] = 'Свържете се със Stripe';
$lang['StripePayments.oauth.connect_test'] = 'Вместо това настройте системата в режим „пясъчник“/тестов режим';
$lang['StripePayments.oauth.connect_text'] = 'Свържете своя акаунт в Stripe, за да започнете да приемате плащания. Вашите данни за достъп се управляват автоматично, така че не е необходимо да копирате или да сменяте API ключове.';
$lang['StripePayments.oauth.connected'] = 'Свързано с акаунт в Stripe %1$s';
$lang['StripePayments.oauth.convert'] = 'Преминаване към Stripe Connect';
$lang['StripePayments.oauth.convert_restricted'] = 'Ключовете с ограничен достъп не могат да бъдат прехвърлени към Stripe Connect на място.';
$lang['StripePayments.oauth.convert_text'] = 'Преминете към Stripe Connect, за да не се налага повече да управлявате ключове. Акаунтът ви и запазените начини на плащане ще бъдат запазени.';
$lang['StripePayments.oauth.disconnect'] = 'Изключване';
$lang['StripePayments.oauth.modal_cancel'] = 'Отмяна';
$lang['StripePayments.oauth.modal_disconnect_text'] = 'Това отменя достъпа на Blesta до вашия акаунт в Stripe и оставя платежния шлюз в неконфигурирано състояние, така че няма да могат да се обработват по-нататъшни плащания, докато не бъде настроен отново. Запазените начини на плащане на вашите клиенти остават в акаунта ви в Stripe и ще заработят отново, ако се свържете отново със същия акаунт.';
$lang['StripePayments.oauth.modal_disconnect_title'] = 'Прекъсване на връзката със Stripe';
$lang['StripePayments.oauth.modal_reconnect_count'] = '%1$s Запазените начини на плащане функционират само с текущата сметка.';
$lang['StripePayments.oauth.modal_reconnect_count_one'] = 'Запазеният начин на плащане работи само с текущата сметка.';
$lang['StripePayments.oauth.modal_reconnect_submit'] = 'Продължи към Stripe';
$lang['StripePayments.oauth.modal_reconnect_test'] = 'Използвайте тестов режим';
$lang['StripePayments.oauth.modal_reconnect_text'] = 'Изберете акаунт в Stripe. Настоящата връзка ще продължи да функционира, докато не приключите.';
$lang['StripePayments.oauth.modal_reconnect_title'] = 'Възстановете връзката със Stripe';
$lang['StripePayments.oauth.modal_replace_count'] = '%1$s запазените начини на плащане ще престанат да функционират.';
$lang['StripePayments.oauth.modal_replace_count_one'] = '1 запазен начин на плащане ще престане да функционира.';
$lang['StripePayments.oauth.modal_replace_submit'] = 'Продължи към Stripe';
$lang['StripePayments.oauth.modal_replace_text'] = 'Вашите API ключове се заменят с тези на профила, който оторизирате. Запазените начини на плащане остават свързани с текущия профил и няма да функционират с новия.';
$lang['StripePayments.oauth.modal_replace_title'] = 'Използвайте друг акаунт в Stripe';
$lang['StripePayments.oauth.pending'] = 'В момента се извършва авторизация чрез Stripe.';
$lang['StripePayments.oauth.pending_cancel'] = 'Отмяна';
$lang['StripePayments.oauth.pending_connected'] = 'В момента се извършва авторизация чрез Stripe. Настоящата връзка ще продължи да функционира, докато процесът приключи.';
$lang['StripePayments.oauth.reconnect'] = 'Възстановяване на връзката';
$lang['StripePayments.oauth.recovery'] = 'Stripe е изключен. Кликнете върху „Свържи със Stripe“, за да завършите настройката. При повторно свързване със същия акаунт в Stripe запазените начини на плащане на вашите клиенти ще бъдат възстановени.';
$lang['StripePayments.oauth.replace'] = 'Използвайте друг акаунт';
$lang['StripePayments.oauth.revocation_pending'] = 'Не успяхте да прекъснете връзката с вече свързания акаунт в Stripe %1$s. Опитайте отново или го премахнете от таблото за управление на Stripe.';
$lang['StripePayments.oauth.revocation_retry'] = 'Опитай отново';
$lang['StripePayments.oauth.use_api_keys'] = 'Вместо това използвайте API ключове';
$lang['StripePayments.publishable_key'] = 'Ключ за публикуване на API';
$lang['StripePayments.request_three_d_secure'] = 'Поток за удостоверяване с 3D Secure';
$lang['StripePayments.request_three_d_secure_automatic'] = 'Позволете на Stripe да определи кога да представи 3D Secure предизвикателство';
$lang['StripePayments.request_three_d_secure_challenge'] = 'Представяне на 3D Secure предизвикателство всеки път, когато клиентът запазва метод на плащане или обработва метод на плащане (съхранен или не).';
$lang['StripePayments.request_three_d_secure_frictionless'] = 'Представяне на 3D Secure предизвикателство всеки път, когато клиентът запазва метод за плащане или обработва нерегистриран метод за плащане.';
$lang['StripePayments.request_three_d_secure_note'] = 'Ако сте потребител на Stripe, базиран в Индия, преди да запазите нова карта в Stripe, винаги трябва да извършвате 3D Secure (3DS) удостоверяване.';
$lang['StripePayments.secret_key'] = 'Секретен ключ на API';
$lang['StripePayments.text_accounts_remaining'] = 'Оставащи сметки: %1$s';
$lang['StripePayments.text_legacy_ach_accounts'] = 'Тези сметки продължават да се таксуват по обичайния начин и не изискват незабавни действия. Те не могат да бъдат прехвърлени автоматично, тъй като Stripe не позволява съхранената банкова сметка да бъде запазена отново от името на клиента. За да прехвърлите клиент към настоящата интеграция, помолете го да премахне банковата сметка и да я добави отново.';
$lang['StripePayments.text_migrate_accounts'] = 'Можете автоматично да мигрирате платежните сметки, съхранявани извън сайта от стария шлюз на Stripe, към този шлюз на Stripe Payments. Сметките, които не се съхраняват извън сайта, трябва да бъдат мигрирани чрез ръчно създаване на нови платежни сметки. За да се предотвратят прекъсвания, миграциите ще се извършват на партиди от %1$s. Изпълнете това толкова пъти, колкото е необходимо, за да мигрират всички платежни сметки.';
$lang['StripePayments.tooltip_india_mandate_max_amount'] = 'Съгласно разпоредбите на RBI, при периодични (извън сесия) транзакции с индийски карти, надвишаващи тази сума, клиентът ще трябва да удостовери плащането отделно.';
$lang['StripePayments.tooltip_publishable_key'] = 'Ключът за публикуване на API е специфичен за режим на работа в реално време или за режим на тестване. Уверете се, че използвате правилния ключ.';
$lang['StripePayments.tooltip_secret_key'] = 'Секретният ключ на API е специфичен за режим на работа в реално време или за режим на тестване. Уверете се, че използвате правилния ключ.';
$lang['StripePayments.warning_legacy_ach_accounts'] = '%1$s банковите сметки все още се съхраняват чрез интеграция, която Stripe вече не поддържа.';
$lang['StripePayments.warning_migrate_accounts'] = 'Не деинсталирайте стария шлюз на Stripe, докато не завършите използването на този инструмент за миграция. По този начин инструментът ще стане недостъпен.';
$lang['StripePayments.webhook'] = 'Stripe Webhook';
$lang['StripePayments.webhook_note'] = 'Препоръчително е да конфигурирате следния URL адрес като Webhook за събитията "payment_intent" и "charge" в профила си в Stripe.';


<?php
/**
 * Stripe Payments
 *
 * @package blesta
 * @subpackage blesta.language.uk_ua
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['StripePayments.!error.account_customer_mismatch'] = 'Цей банківський рахунок не пов’язаний з вашим обліковим записом і не може використовуватися.';
$lang['StripePayments.!error.ach.invalid_account'] = 'Банківський рахунок цього клієнта не вдалося знайти.';
$lang['StripePayments.!error.ach.unverified'] = 'Не вдалося підтвердити банківський рахунок. Будь ласка, перевірте суми поповнення та спробуйте ще раз.';
$lang['StripePayments.!error.auth'] = 'Шлюз не зміг пройти автентифікацію.';
$lang['StripePayments.!error.bank_account_unverified'] = 'Вам необхідно підтвердити свій банківський рахунок, перш ніж ви зможете використовувати його для здійснення платежу.';
$lang['StripePayments.!error.india_mandate_max_amount.format'] = 'Будь ласка, введіть дійсну суму для максимального періодичного списання.';
$lang['StripePayments.!error.invalid_request_error'] = 'Платіжний шлюз повернув помилку при обробці запиту.';
$lang['StripePayments.!error.oauth.account_check_failed'] = 'Не вдалося підтвердити обліковий запис, до якого належать ваші ключі API, тому нічого не змінилося. Спробуйте ще раз.';
$lang['StripePayments.!error.oauth.account_mismatch'] = 'Це не той обліковий запис Stripe, який використовують ваші API-ключі, тому нічого не змінилося. Щоб перейти до нього, виберіть «Використовувати інший обліковий запис».';
$lang['StripePayments.!error.oauth.convert_no_key'] = 'Немає API-ключів, з яких можна було б перейти, тому нічого не змінилося. Замість цього скористайтеся функцією «Підключити до Stripe».';
$lang['StripePayments.!error.oauth.extras_invalid'] = 'Запит не розпізнано. Оновіть сторінку та спробуйте ще раз.';
$lang['StripePayments.!error.oauth.key_unrecognized'] = 'Цей ключ неможливо замінити на місці, тому нічого не змінилося. Натомість виберіть «Використати інший обліковий запис».';
$lang['StripePayments.!error.oauth.keys_stored'] = 'Цей шлюз використовує ключі API, тому нічого не змінилося. Оберіть «Перейти на Stripe Connect» або «Використовувати інший обліковий запис».';
$lang['StripePayments.!error.oauth.mode_mismatch'] = 'Цей дозвіл не відповідає режиму ваших API-ключів (робочий або тестовий), тому нічого не змінилося.';
$lang['StripePayments.!error.payment_method_microdeposit_failed'] = 'Ми не змогли переказати кошти на цей банківський рахунок. Будь ласка, перевірте реквізити рахунку та спробуйте ще раз.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_attempts_exceeded'] = 'Ви перевищили дозволену кількість спроб підтвердження. Будь ласка, видаліть цей платіжний рахунок і додайте його знову.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_timeout'] = 'Цей банківський рахунок не було підтверджено у встановлений термін. Будь ласка, видаліть цей платіжний рахунок і додайте його знову.';
$lang['StripePayments.!error.publishable_key.empty'] = 'Будь ласка, введіть ключ для публікації.';
$lang['StripePayments.!error.secret_key.empty'] = 'Будь ласка, введіть секретний ключ.';
$lang['StripePayments.!error.secret_key.valid'] = 'Не вдається підключитися до Stripe API за допомогою вказаного секретного ключа.';
$lang['StripePayments.!error.setup_intent_missing'] = 'Не вдалося знайти підтвердження банківського рахунку. Будь ласка, видаліть цей платіжний рахунок і додайте його знову.';
$lang['StripePayments.!error.verification_incomplete'] = 'Цей банківський рахунок не вдалося підтвердити. Будь ласка, перевірте введені дані та спробуйте ще раз.';
$lang['StripePayments.ach_form.collect_button'] = 'Підключити банківський рахунок';
$lang['StripePayments.ach_form.collect_cancelled'] = 'Банківський рахунок не підключено. Спробуйте ще раз.';
$lang['StripePayments.ach_form.collect_notice'] = 'Підключіть свій банківський рахунок для авторизації платежів. Ви можете увійти в систему свого банку, щоб підключити рахунок миттєво, або ввести номер рахунку та код банку вручну.';
$lang['StripePayments.ach_form.collect_requirements'] = 'Введіть вище своє ім’я та платіжну адресу, щоб підключити банківський рахунок.';
$lang['StripePayments.ach_form.confirm_failed'] = 'Цей банківський рахунок не вдалося авторизувати. Спробуйте підключити його ще раз.';
$lang['StripePayments.ach_form.current_account'] = 'Поточний банківський рахунок: %1$s, що закінчується на %2$s';
$lang['StripePayments.ach_form.field_account_number'] = 'Номер рахунку';
$lang['StripePayments.ach_form.field_first_deposit'] = 'Перший депозит';
$lang['StripePayments.ach_form.field_holder_type'] = 'Тип тримача';
$lang['StripePayments.ach_form.field_holder_type_company'] = 'Компанія';
$lang['StripePayments.ach_form.field_holder_type_individual'] = 'Фізична особа';
$lang['StripePayments.ach_form.field_routing_number'] = 'Номер маршруту';
$lang['StripePayments.ach_form.field_second_deposit'] = 'Другий депозит';
$lang['StripePayments.ach_form.field_type'] = 'Тип рахунку';
$lang['StripePayments.ach_form.legacy_notice'] = 'Цей банківський рахунок було збережено за допомогою застарілої інтеграції, яка більше не підтримується. Будь ласка, підключіть свій банківський рахунок ще раз, щоб і надалі здійснювати оплату за його допомогою.';
$lang['StripePayments.ach_form.mandate_accept'] = 'Погодитися та продовжити';
$lang['StripePayments.ach_form.mandate_authorization'] = 'Натискаючи кнопку «Прийняти та продовжити», ви надаєте %1$s дозвіл на списання з зазначеного вище банківського рахунку будь-якої суми, що підлягає сплаті за послуги, пов’язані з використанням вами ресурсу %1$s, та/або за придбання товарів на сайті %1$s, відповідно до умов використання веб-сайту %1$s, до моменту скасування цього дозволу. Ви можете змінити або скасувати цей дозвіл у будь-який час, надіславши відповідне повідомлення на адресу %1$s за 30 (тридцять) днів до набрання чинності скасуванням.';
$lang['StripePayments.ach_form.mandate_future_usage'] = 'Якщо ви користуєтеся послугами %1$s або періодично купуєте додаткові продукти відповідно до умов, викладених на сайті %1$s, ви надаєте %1$s дозвіл на періодичне списання коштів з вашого банківського рахунку. Платежі, що виходять за межі зазначених вище регулярних списань, будуть списані лише після отримання вашого дозволу.';
$lang['StripePayments.ach_form.not_collected'] = 'Будь ласка, підключіть свій банківський рахунок і надайте дозвіл, перш ніж продовжувати.';
$lang['StripePayments.ach_form.pending_microdeposits'] = 'Ваш банківський рахунок підключено. Протягом 1–2 робочих днів ми перерахуємо на нього невелику суму, яку вам потрібно буде підтвердити, перш ніж ви зможете користуватися рахунком.';
$lang['StripePayments.ach_form.replace_button'] = 'Скористайтеся іншим банківським рахунком';
$lang['StripePayments.ach_form.verification_notice'] = 'Поточні дані банківського рахунку, що містяться в системі, не пройшли перевірку. Введення нових реквізитів банківського рахунку нижче призведе до їх заміни.';
$lang['StripePayments.ach_form.verified'] = 'Ваш банківський рахунок було підключено та підтверджено.';
$lang['StripePayments.ach_form.working'] = 'Будь ласка, зачекайте...';
$lang['StripePayments.ach_verification_form.amounts_notice'] = 'Якщо у вашому банківському виписці замість верифікаційного коду вказано два невеликі депозити, залиште поле вище порожнім і введіть суми депозитів у центах нижче.';
$lang['StripePayments.ach_verification_form.field_descriptor_code'] = 'Код підтвердження';
$lang['StripePayments.ach_verification_form.field_first_deposit'] = 'Перший депозит';
$lang['StripePayments.ach_verification_form.field_second_deposit'] = 'Другий депозит';
$lang['StripePayments.ach_verification_form.notice'] = 'Ми переказали невелику суму на ваш банківський рахунок. Введіть 6-значний код із вашої банківської виписки, щоб підтвердити рахунок.';
$lang['StripePayments.ach_verification_form.placeholder_descriptor_code'] = 'SM11AA';
$lang['StripePayments.ach_verification_form.tooltip_descriptor_code'] = 'Цей 6-символьний код починається з літер SM і вказаний у описі депозиту на суму $0,01 у вашій виписці.';
$lang['StripePayments.charge_description'] = 'Стягнення за %1$s';
$lang['StripePayments.charge_description_default'] = 'Списання на вказану суму';
$lang['StripePayments.description'] = 'Використовує Stripe Elements та API запиту на оплату для автоматичної обробки 3D Secure та SCA для надсилання кредитних карток безпосередньо через Stripe';
$lang['StripePayments.heading_legacy_ach_accounts'] = 'Старі банківські рахунки';
$lang['StripePayments.heading_migrate_accounts'] = 'Перенести старі платіжні рахунки';
$lang['StripePayments.india_mandate_max_amount'] = 'Максимальна сума періодичного списання (Індія)';
$lang['StripePayments.india_mandate_max_amount_note'] = 'Необхідно для увімкнення автоматичних періодичних списань з карток, випущених в Індії. Це максимальна сума, яка може бути списана з такої картки під час будь-якого окремого майбутнього платежу поза сесією в валюті, що обробляється. Залиште поле порожнім, щоб дозволити збереження індійських карток без реєстрації для автоматичних періодичних списань.';
$lang['StripePayments.migrate_accounts'] = 'Перенесення облікових записів';
$lang['StripePayments.name'] = 'Stripe Payments';
$lang['StripePayments.oauth.api_keys'] = 'Використання ключів API';
$lang['StripePayments.oauth.badge_live'] = 'Наживо';
$lang['StripePayments.oauth.badge_test'] = 'Тест';
$lang['StripePayments.oauth.connect'] = 'Підключіться до Stripe';
$lang['StripePayments.oauth.connect_test'] = 'Замість цього налаштуйте систему в режимі «пісочниці»/тестовому режимі';
$lang['StripePayments.oauth.connect_text'] = 'Підключіть свій обліковий запис Stripe, щоб почати приймати платежі. Ваші облікові дані управляються автоматично, тому не потрібно копіювати чи оновлювати API-ключі.';
$lang['StripePayments.oauth.connected'] = 'Підключено до облікового запису Stripe %1$s';
$lang['StripePayments.oauth.convert'] = 'Перейти на Stripe Connect';
$lang['StripePayments.oauth.convert_restricted'] = 'Ключі з обмеженим доступом не можна перевести на Stripe Connect без заміни.';
$lang['StripePayments.oauth.convert_text'] = 'Перейдіть на Stripe Connect, щоб більше не займатися управлінням ключами. Ваш обліковий запис та збережені способи оплати залишаться незмінними.';
$lang['StripePayments.oauth.disconnect'] = 'Відключити';
$lang['StripePayments.oauth.modal_cancel'] = 'Скасувати';
$lang['StripePayments.oauth.modal_disconnect_text'] = 'Це скасовує доступ Blesta до вашого облікового запису Stripe і залишає платіжний шлюз не налаштованим, тому подальші платежі не зможуть оброблятися, доки його не налаштують знову. Збережені способи оплати ваших клієнтів залишаються у вашому обліковому записі Stripe і знову почнуть працювати, якщо ви знову підключитеся до того самого облікового запису.';
$lang['StripePayments.oauth.modal_disconnect_title'] = 'Від\'єднатися від Stripe';
$lang['StripePayments.oauth.modal_reconnect_count'] = '%1$s Збережені способи оплати діють лише для поточного рахунку.';
$lang['StripePayments.oauth.modal_reconnect_count_one'] = '1 збережений спосіб оплати діє лише для поточного рахунку.';
$lang['StripePayments.oauth.modal_reconnect_submit'] = 'Перейти до Stripe';
$lang['StripePayments.oauth.modal_reconnect_test'] = 'Використовувати тестовий режим';
$lang['StripePayments.oauth.modal_reconnect_text'] = 'Оберіть обліковий запис у Stripe. Поточне з’єднання залишатиметься активним, доки ви не завершите операцію.';
$lang['StripePayments.oauth.modal_reconnect_title'] = 'Повторно підключитися до Stripe';
$lang['StripePayments.oauth.modal_replace_count'] = '%1$s Збережені способи оплати перестануть працювати.';
$lang['StripePayments.oauth.modal_replace_count_one'] = '1 збережений спосіб оплати перестане працювати.';
$lang['StripePayments.oauth.modal_replace_submit'] = 'Перейти до Stripe';
$lang['StripePayments.oauth.modal_replace_text'] = 'Ваші ключі API замінюються на ключі того облікового запису, який ви авторизуєте. Збережені способи оплати залишаються прив’язаними до поточного облікового запису і не працюватимуть із новим.';
$lang['StripePayments.oauth.modal_replace_title'] = 'Використовуйте інший обліковий запис Stripe';
$lang['StripePayments.oauth.pending'] = 'Зараз відбувається авторизація через Stripe.';
$lang['StripePayments.oauth.pending_cancel'] = 'Скасувати';
$lang['StripePayments.oauth.pending_connected'] = 'Зараз відбувається авторизація через Stripe. Поточне з’єднання залишається активним до завершення цього процесу.';
$lang['StripePayments.oauth.reconnect'] = 'Відновити з\'єднання';
$lang['StripePayments.oauth.recovery'] = 'Stripe відключено. Натисніть «Підключити Stripe», щоб завершити налаштування. Повторне підключення до того самого облікового запису Stripe дозволить відновити збережені способи оплати ваших клієнтів.';
$lang['StripePayments.oauth.replace'] = 'Використовуйте інший обліковий запис';
$lang['StripePayments.oauth.revocation_pending'] = 'Не вдалося від\'єднати раніше підключений обліковий запис Stripe %1$s. Спробуйте ще раз або видаліть його з панелі управління Stripe.';
$lang['StripePayments.oauth.revocation_retry'] = 'Спробувати ще раз';
$lang['StripePayments.oauth.use_api_keys'] = 'Замість цього використовуйте ключі API';
$lang['StripePayments.publishable_key'] = 'Публікабельний ключ API';
$lang['StripePayments.request_three_d_secure'] = 'Потік безпечної автентифікації 3D';
$lang['StripePayments.request_three_d_secure_automatic'] = 'Дозвольте Stripe визначати, коли надсилати виклик 3D Secure';
$lang['StripePayments.request_three_d_secure_challenge'] = 'Виникає проблема з 3D Secure щоразу, коли клієнт зберігає спосіб оплати або обробляє спосіб оплати (збережений або незбережений)';
$lang['StripePayments.request_three_d_secure_frictionless'] = 'Виникає проблема з 3D Secure щоразу, коли клієнт зберігає спосіб оплати або обробляє незбережений спосіб оплати';
$lang['StripePayments.request_three_d_secure_note'] = 'Якщо ви користувач Stripe, який проживає в Індії, перед тим, як зберегти нову картку за допомогою Stripe, ви повинні обов\'язково виконати автентифікацію 3D Secure (3DS).';
$lang['StripePayments.secret_key'] = 'Секретний ключ API';
$lang['StripePayments.text_accounts_remaining'] = 'Залишок на рахунку: %1$s';
$lang['StripePayments.text_legacy_ach_accounts'] = 'З цих рахунків продовжують знімати кошти у звичайному режимі, і вони не вимагають жодних негайних дій. Їх неможливо перевести автоматично, оскільки Stripe не дозволяє повторно зберігати банківський рахунок від імені клієнта. Щоб перевести клієнта на поточну інтеграцію, попросіть його видалити банківський рахунок і додати його знову.';
$lang['StripePayments.text_migrate_accounts'] = 'Ви можете автоматично перенести платіжні рахунки, які зберігаються поза сервером за допомогою старого шлюзу Stripe, на цей шлюз Stripe Payments. Рахунки, які не зберігаються поза сервером, необхідно перенести вручну, створивши нові платіжні рахунки. Щоб уникнути перевищення ліміту часу очікування, перенесення буде здійснюватися партіями за посиланням %1$s. Виконуйте цю команду стільки разів, скільки потрібно, щоб перенести всі платіжні рахунки.';
$lang['StripePayments.tooltip_india_mandate_max_amount'] = 'Відповідно до правил Резервного банку Індії (RBI), у разі здійснення повторних (позасесійних) списань з індійських карток на суму, що перевищує зазначену, клієнт повинен буде окремо підтвердити платіж.';
$lang['StripePayments.tooltip_publishable_key'] = 'Ваш ключ для публікації API призначений для роботи в реальному або тестовому режимі. Переконайтеся, що ви використовуєте правильний ключ.';
$lang['StripePayments.tooltip_secret_key'] = 'Ваш секретний ключ API призначений для роботи в реальному або тестовому режимі. Переконайтеся, що ви використовуєте правильний ключ.';
$lang['StripePayments.warning_legacy_ach_accounts'] = '%1$s банківські рахунки досі зберігаються за допомогою інтеграції, яку компанія Stripe визнала застарілою.';
$lang['StripePayments.warning_migrate_accounts'] = 'Не видаляйте старий шлюз Stripe, поки не завершите використання цього інструменту міграції. Це зробить інструмент недоступним.';
$lang['StripePayments.webhook'] = 'Смугастий павутинний гачок';
$lang['StripePayments.webhook_note'] = 'Рекомендується налаштувати наступний URL як веб-хук для подій "payment_intent" і "charge" у вашому акаунті Stripe.';


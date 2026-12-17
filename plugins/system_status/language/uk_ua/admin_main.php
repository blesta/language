<?php
/**
 * Admin Main
 *
 * @package blesta
 * @subpackage blesta.language.uk_ua
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminMain.index.backup_minor'] = 'За останні 7 днів резервне копіювання не виконувалося.';
$lang['AdminMain.index.boxtitle_feed'] = 'Стан системи';
$lang['AdminMain.index.category_cron'] = 'Cron';
$lang['AdminMain.index.category_database'] = 'База даних';
$lang['AdminMain.index.category_security'] = 'Безпека';
$lang['AdminMain.index.category_system'] = 'Система';
$lang['AdminMain.index.cron_configure'] = 'Налаштувати?';
$lang['AdminMain.index.cron_minor'] = 'Cron не виконувався за останні 24 години.';
$lang['AdminMain.index.cron_serious'] = 'Крон ніколи не бігав.';
$lang['AdminMain.index.cron_task_stalled_automation'] = 'Перегляд автоматизованих завдань';
$lang['AdminMain.index.cron_task_stalled_minor'] = 'Існує одне або декілька завдань cron, які виконуються вже більше %1$s хвилин.';
$lang['AdminMain.index.db_version_serious'] = 'Версія бази даних не збігається з версією системи.';
$lang['AdminMain.index.db_version_upgrade'] = 'Оновлення?';
$lang['AdminMain.index.docroot_minor'] = 'Виявлений кореневий шлях до документа не відповідає параметру Root Web Directory.';
$lang['AdminMain.index.docroot_setting'] = 'Оновлення?';
$lang['AdminMain.index.error_reporting'] = 'errorReporting або System.debug увімкнено у файлі /config/blesta.php. Якщо ви не займаєтеся активним усуненням проблем, їх слід вимкнути. errorReporting має бути 0, System.debug має бути false.';
$lang['AdminMain.index.health_excellent'] = 'Система знаходиться в доброму стані і, схоже, працює нормально.';
$lang['AdminMain.index.health_fair'] = 'Існують деякі проблеми, які впливають на здатність системи нормально функціонувати.';
$lang['AdminMain.index.health_good'] = 'Загалом система знаходиться в доброму стані, але є деякі моменти, які можуть потребувати вашої уваги.';
$lang['AdminMain.index.health_poor'] = 'Існують серйозні проблеми, які впливають на здатність системи нормально функціонувати. Вони повинні бути вирішені якомога швидше.';
$lang['AdminMain.index.invoices_configure'] = 'Налаштувати?';
$lang['AdminMain.index.invoices_minor'] = 'Інвойси не створювалися автоматично через cron протягом останніх 24 годин.';
$lang['AdminMain.index.log_dir_docroot'] = 'Каталог журналів (%1$s) знаходиться в кореневому каталозі веб-сайту, що може призвести до публічного доступу до файлів журналів. Налаштування системи не можна зберегти, доки цей каталог не буде переміщено за межі кореневого каталогу веб-сайту.';
$lang['AdminMain.index.log_dir_invalid'] = 'Каталог журналів (%1$s) повинен містити абсолютний шлях без сегментів «.» або «..». Налаштування системи не можна зберегти, доки це не буде виправлено.';
$lang['AdminMain.index.log_files_owner_minor'] = 'Деякі файли журналів не належать тому ж користувачеві, що і веб-сервер.  Зазвичай це пов\'язано з тим, що cron запущено від імені іншого користувача, ніж веб-сервер.';
$lang['AdminMain.index.php_version_requirements'] = 'Дивіться мінімальні вимоги';
$lang['AdminMain.index.php_version_serious'] = 'Версія PHP не відповідає мінімальним системним вимогам.';
$lang['AdminMain.index.sql_mariadb_version_requirements'] = 'Дивіться мінімальні вимоги';
$lang['AdminMain.index.sql_mariadb_version_serious'] = 'Версія MariaDB не відповідає мінімальним системним вимогам.';
$lang['AdminMain.index.sql_mysql_version_requirements'] = 'Дивіться мінімальні вимоги';
$lang['AdminMain.index.sql_mysql_version_serious'] = 'Версія MySQL не відповідає мінімальним системним вимогам.';
$lang['AdminMain.index.storage_dir_configure'] = 'Налаштувати?';
$lang['AdminMain.index.system_dir_writable_minor'] = 'Системний каталог є недоступним для запису.';
$lang['AdminMain.index.system_dir_writable_setting'] = 'Оновлення?';
$lang['AdminMain.index.temp_dir_docroot'] = 'Тимчасовий каталог (%1$s) знаходиться всередині кореневого каталогу веб-сайту. Запис файлів у цей каталог завершиться помилкою, а системні налаштування не вдасться зберегти, доки його не буде переміщено за межі кореневого каталогу веб-сайту.';
$lang['AdminMain.index.temp_dir_invalid'] = 'Тимчасовий каталог (%1$s) повинен мати абсолютний шлях без сегментів «.» або «..». Запис файлів у цей каталог не відбуватиметься, а системні налаштування не можна буде зберегти, доки це не буде виправлено.';
$lang['AdminMain.index.text_error'] = 'Помилка.';
$lang['AdminMain.index.text_info'] = 'Інформація';
$lang['AdminMain.index.text_success'] = 'Успіх';
$lang['AdminMain.index.text_warning'] = 'Попередження';
$lang['AdminMain.index.trial_buy'] = 'Купити зараз?';
$lang['AdminMain.index.trial_minor'] = 'Термін дії вашої пробної ліцензії закінчується %1$s.';
$lang['AdminMain.index.updates_buy'] = 'Додати підтримку та оновлення?';
$lang['AdminMain.index.updates_forever'] = 'Ваша підтримка та оновлення - це назавжди.';
$lang['AdminMain.index.updates_minor'] = 'Звертатися за підтримкою та оновленнями можна за адресою %1$s.';
$lang['AdminMain.index.updates_serious'] = 'Термін дії вашої підтримки та оновлень закінчився %1$s.';
$lang['AdminMain.index.upload_dir'] = 'Шлях до каталогу завантаження у ваших налаштуваннях знаходиться в кореневому веб-каталозі.  Він повинен бути розміщений над кореневим веб-каталогом, щоб гарантувати, що ніколи не виникне проблем з його загальнодоступністю.';
$lang['AdminMain.index.upload_dir_configure'] = 'Налаштувати?';
$lang['AdminMain.index.upload_dir_docroot'] = 'Каталог для завантаження (%1$s) знаходиться всередині кореневого каталогу веб-сайту. Завантаження файлів не вдаватиметься, доки цей каталог не буде переміщено за межі кореневого каталогу веб-сайту.';
$lang['AdminMain.index.upload_dir_invalid'] = 'Каталог для завантаження (%1$s) повинен містити абсолютний шлях без сегментів «.» або «..». Завантаження файлів не відбуватиметься, доки це не буде виправлено.';


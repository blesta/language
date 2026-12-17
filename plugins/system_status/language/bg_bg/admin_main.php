<?php
/**
 * Admin Main
 *
 * @package blesta
 * @subpackage blesta.language.bg_bg
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminMain.index.backup_minor'] = 'През последните 7 дни не са правени резервни копия.';
$lang['AdminMain.index.boxtitle_feed'] = 'Състояние на системата';
$lang['AdminMain.index.category_cron'] = 'Cron';
$lang['AdminMain.index.category_database'] = 'База данни';
$lang['AdminMain.index.category_security'] = 'Защита';
$lang['AdminMain.index.category_system'] = 'Система';
$lang['AdminMain.index.cron_configure'] = 'Конфигуриране?';
$lang['AdminMain.index.cron_minor'] = 'Cron не е бил стартиран през последните 24 часа.';
$lang['AdminMain.index.cron_serious'] = 'Cron никога не се е стартирал.';
$lang['AdminMain.index.cron_task_stalled_automation'] = 'Преглед на автоматизираните задачи';
$lang['AdminMain.index.cron_task_stalled_minor'] = 'Има една или повече задачи cron, които се изпълняват от повече от %1$s минути.';
$lang['AdminMain.index.db_version_serious'] = 'Версията на базата данни не съвпада с версията на системата.';
$lang['AdminMain.index.db_version_upgrade'] = 'Надграждане?';
$lang['AdminMain.index.docroot_minor'] = 'Откритият път до корена на документа не съответства на настройката Root Web Directory.';
$lang['AdminMain.index.docroot_setting'] = 'Актуализация?';
$lang['AdminMain.index.error_reporting'] = 'errorReporting или System.debug са разрешени в /config/blesta.php. Освен ако не се занимавате активно с отстраняване на проблеми, те трябва да бъдат деактивирани. errorReporting трябва да бъде 0, System.debug трябва да бъде false.';
$lang['AdminMain.index.health_excellent'] = 'Системата е в добро състояние и изглежда функционира нормално.';
$lang['AdminMain.index.health_fair'] = 'Съществуват някои проблеми, които влияят на нормалната работа на системата.';
$lang['AdminMain.index.health_good'] = 'Като цяло системата е в добро състояние, но има някои елементи, които може да изискват вашето внимание.';
$lang['AdminMain.index.health_poor'] = 'Съществуват сериозни проблеми, които засягат способността на системата да функционира нормално. Те трябва да бъдат отстранени възможно най-скоро.';
$lang['AdminMain.index.invoices_configure'] = 'Конфигуриране?';
$lang['AdminMain.index.invoices_minor'] = 'Фактурите не са били създавани автоматично чрез cron през последните 24 часа.';
$lang['AdminMain.index.log_dir_docroot'] = 'Директорията с логовете (%1$s) се намира в кореновата директория на уебсайта, което може да доведе до публично разкриване на лог файловете. Системните настройки не могат да бъдат запазени, докато тя не бъде преместена извън кореновата директория на уебсайта.';
$lang['AdminMain.index.log_dir_invalid'] = 'Директорията с логовете (%1$s) трябва да бъде абсолютен път без сегменти „.“ или „..“. Системните настройки не могат да бъдат запазени, докато това не бъде коригирано.';
$lang['AdminMain.index.log_files_owner_minor'] = 'Има някои регистрационни файлове, които не са собственост на същия потребител като уеб сървъра.  Обикновено това се дължи на това, че cron се изпълнява като потребител, различен от този на уеб сървъра.';
$lang['AdminMain.index.php_version_requirements'] = 'Вижте минималните изисквания';
$lang['AdminMain.index.php_version_serious'] = 'Версията на PHP не отговаря на минималните системни изисквания.';
$lang['AdminMain.index.sql_mariadb_version_requirements'] = 'Вижте минималните изисквания';
$lang['AdminMain.index.sql_mariadb_version_serious'] = 'Версията на MariaDB не отговаря на минималните системни изисквания.';
$lang['AdminMain.index.sql_mysql_version_requirements'] = 'Вижте минималните изисквания';
$lang['AdminMain.index.sql_mysql_version_serious'] = 'Версията на MySQL не отговаря на минималните системни изисквания.';
$lang['AdminMain.index.storage_dir_configure'] = 'Да се конфигурира ли?';
$lang['AdminMain.index.system_dir_writable_minor'] = 'Системна директория не може да се записва.';
$lang['AdminMain.index.system_dir_writable_setting'] = 'Актуализация?';
$lang['AdminMain.index.temp_dir_docroot'] = 'Временната директория (%1$s) се намира в кореновата директория на уебсайта. Записването на файлове в нея ще се провали, а системните настройки няма да могат да бъдат запазени, докато тя не бъде преместена извън кореновата директория на уебсайта.';
$lang['AdminMain.index.temp_dir_invalid'] = 'Временната директория (%1$s) трябва да бъде абсолютен път без сегменти „.“ или „..“. Записването на файлове в нея няма да се осъществи, а системните настройки няма да могат да бъдат запазени, докато това не бъде коригирано.';
$lang['AdminMain.index.text_error'] = 'Грешка';
$lang['AdminMain.index.text_info'] = 'Информация';
$lang['AdminMain.index.text_success'] = 'Успех';
$lang['AdminMain.index.text_warning'] = 'Предупреждение';
$lang['AdminMain.index.trial_buy'] = 'Купи сега?';
$lang['AdminMain.index.trial_minor'] = 'Пробният ви лиценз изтича на %1$s.';
$lang['AdminMain.index.updates_buy'] = 'Добавяне на поддръжка и актуализации?';
$lang['AdminMain.index.updates_forever'] = 'Подкрепата и актуализациите ви са добри завинаги.';
$lang['AdminMain.index.updates_minor'] = 'Поддръжката и актуализациите ви са добри чрез %1$s.';
$lang['AdminMain.index.updates_serious'] = 'Вашата поддръжка и актуализации изтекоха на %1$s.';
$lang['AdminMain.index.upload_dir'] = 'Пътят до директорията за качване в настройките е в главната уеб директория.  Тя трябва да бъде поставена над главната уеб директория, за да се гарантира, че никога няма да възникне проблем с публичния достъп до нея.';
$lang['AdminMain.index.upload_dir_configure'] = 'Конфигуриране?';
$lang['AdminMain.index.upload_dir_docroot'] = 'Директорията за качване (%1$s) се намира в кореновата директория на уебсайта. Качването на файлове няма да се осъществи, докато тя не бъде преместена извън кореновата директория на уебсайта.';
$lang['AdminMain.index.upload_dir_invalid'] = 'Директорията за качване (%1$s) трябва да бъде абсолютен път без сегменти „.“ или „..“. Качването на файлове няма да се осъществи, докато това не бъде коригирано.';


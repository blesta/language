<?php
/**
 * Admin Main
 *
 * @package blesta
 * @subpackage blesta.language.ru_ru
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminMain.index.backup_minor'] = 'За последние 7 дней резервные копии не выполнялись.';
$lang['AdminMain.index.boxtitle_feed'] = 'Состояние системы';
$lang['AdminMain.index.category_cron'] = 'Cron';
$lang['AdminMain.index.category_database'] = 'База данных';
$lang['AdminMain.index.category_security'] = 'Безопасность';
$lang['AdminMain.index.category_system'] = 'Система';
$lang['AdminMain.index.cron_configure'] = 'Настроить?';
$lang['AdminMain.index.cron_minor'] = 'Cron не запускался в течение последних 24 часов.';
$lang['AdminMain.index.cron_serious'] = 'Cron никогда не запускался.';
$lang['AdminMain.index.cron_task_stalled_automation'] = 'Просмотр автоматизированных заданий';
$lang['AdminMain.index.cron_task_stalled_minor'] = 'Существует одно или несколько заданий cron, которые выполняются более %1$s минут.';
$lang['AdminMain.index.db_version_serious'] = 'Версия базы данных не совпадает с версией системы.';
$lang['AdminMain.index.db_version_upgrade'] = 'Обновление?';
$lang['AdminMain.index.docroot_minor'] = 'Обнаруженный путь к корню документа не соответствует настройке Root Web Directory.';
$lang['AdminMain.index.docroot_setting'] = 'Обновить?';
$lang['AdminMain.index.error_reporting'] = 'errorReporting или System.debug включены в файле /config/blesta.php. Если вы не занимаетесь активным устранением неполадок, их следует отключить. errorReporting должен быть равен 0, System.debug должен быть равен false.';
$lang['AdminMain.index.health_excellent'] = 'Система находится в хорошем состоянии и, судя по всему, работает нормально.';
$lang['AdminMain.index.health_fair'] = 'Есть некоторые проблемы, которые влияют на способность системы работать нормально.';
$lang['AdminMain.index.health_good'] = 'В целом система находится в хорошем состоянии, но есть некоторые моменты, которые могут потребовать вашего внимания.';
$lang['AdminMain.index.health_poor'] = 'Существуют серьезные проблемы, которые влияют на способность системы работать нормально. Их следует устранить как можно скорее.';
$lang['AdminMain.index.invoices_configure'] = 'Настроить?';
$lang['AdminMain.index.invoices_minor'] = 'Счета-фактуры не создавались автоматически через cron в течение последних 24 часов.';
$lang['AdminMain.index.log_dir_docroot'] = 'Каталог журналов (%1$s) находится внутри корневого каталога веб-сайта, что может привести к общедоступности файлов журналов. Настройки системы не могут быть сохранены, пока этот каталог не будет перемещен за пределы корневого каталога веб-сайта.';
$lang['AdminMain.index.log_dir_invalid'] = 'Каталог журналов (%1$s) должен быть указан в виде абсолютного пути без сегментов «.» или «..». Настройки системы не могут быть сохранены, пока это не будет исправлено.';
$lang['AdminMain.index.log_files_owner_minor'] = 'Некоторые файлы журналов не принадлежат тому же пользователю, что и веб-сервер.  Обычно это происходит из-за того, что cron работает от имени пользователя, отличного от веб-сервера.';
$lang['AdminMain.index.php_version_requirements'] = 'См. минимальные требования';
$lang['AdminMain.index.php_version_serious'] = 'Версия PHP не соответствует минимальным системным требованиям.';
$lang['AdminMain.index.sql_mariadb_version_requirements'] = 'См. минимальные требования';
$lang['AdminMain.index.sql_mariadb_version_serious'] = 'Версия MariaDB не соответствует минимальным системным требованиям.';
$lang['AdminMain.index.sql_mysql_version_requirements'] = 'См. минимальные требования';
$lang['AdminMain.index.sql_mysql_version_serious'] = 'Версия MySQL не соответствует минимальным системным требованиям.';
$lang['AdminMain.index.storage_dir_configure'] = 'Настроить?';
$lang['AdminMain.index.system_dir_writable_minor'] = 'Системный каталог недоступен для записи.';
$lang['AdminMain.index.system_dir_writable_setting'] = 'Обновить?';
$lang['AdminMain.index.temp_dir_docroot'] = 'Временный каталог (%1$s) находится внутри корневого каталога веб-сайта. Запись файлов в него завершится с ошибкой, а настройки системы не удастся сохранить, пока этот каталог не будет перемещен за пределы корневого каталога веб-сайта.';
$lang['AdminMain.index.temp_dir_invalid'] = 'Временный каталог (%1$s) должен иметь абсолютный путь без сегментов «.» или «..». Запись файлов в него завершится с ошибкой, а настройки системы не удастся сохранить, пока эта проблема не будет устранена.';
$lang['AdminMain.index.text_error'] = 'Ошибка';
$lang['AdminMain.index.text_info'] = 'Информация';
$lang['AdminMain.index.text_success'] = 'Успех';
$lang['AdminMain.index.text_warning'] = 'Внимание';
$lang['AdminMain.index.trial_buy'] = 'Купить сейчас?';
$lang['AdminMain.index.trial_minor'] = 'Срок действия вашей пробной лицензии истекает в %1$s.';
$lang['AdminMain.index.updates_buy'] = 'Добавить поддержку и обновления?';
$lang['AdminMain.index.updates_forever'] = 'Ваша поддержка и обновления хороши всегда.';
$lang['AdminMain.index.updates_minor'] = 'Ваша поддержка и обновления действуют до %1$s.';
$lang['AdminMain.index.updates_serious'] = 'Срок действия вашей поддержки и обновлений истек на %1$s.';
$lang['AdminMain.index.upload_dir'] = 'Путь к директории загрузки в настройках находится в корневом веб-каталоге.  Он должен быть расположен выше корневого веб-каталога, чтобы никогда не возникало проблем с его публичным доступом.';
$lang['AdminMain.index.upload_dir_configure'] = 'Настроить?';
$lang['AdminMain.index.upload_dir_docroot'] = 'Каталог для загрузки файлов (%1$s) находится внутри корневого каталога веб-сайта. Загрузка файлов будет завершаться с ошибкой, пока этот каталог не будет перемещен за пределы корневого каталога веб-сайта.';
$lang['AdminMain.index.upload_dir_invalid'] = 'Каталог для загрузки файлов (%1$s) должен представлять собой абсолютный путь без сегментов «.» или «..». Загрузка файлов будет завершаться с ошибкой, пока это не будет исправлено.';


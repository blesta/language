<?php
/**
 * Admin Main
 *
 * @package blesta
 * @subpackage blesta.language.de_de
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminMain.index.backup_minor'] = 'In den letzten 7 Tagen wurden keine Sicherungen durchgeführt.';
$lang['AdminMain.index.boxtitle_feed'] = 'System Status';
$lang['AdminMain.index.category_cron'] = 'Cron';
$lang['AdminMain.index.category_database'] = 'Datenbank';
$lang['AdminMain.index.category_security'] = 'Sicherheit';
$lang['AdminMain.index.category_system'] = 'System';
$lang['AdminMain.index.cron_configure'] = 'Konfigurieren?';
$lang['AdminMain.index.cron_minor'] = 'Cron wurde in den letzten 24 Stunden nicht ausgeführt.';
$lang['AdminMain.index.cron_serious'] = 'Cron wurde noch nie ausgeführt.';
$lang['AdminMain.index.cron_task_stalled_automation'] = 'Automatisierte Aufgaben anzeigen';
$lang['AdminMain.index.cron_task_stalled_minor'] = 'Es gibt eine oder mehrere Cron-Aufgaben, die seit mehr als %1$s Minuten ausgeführt werden.';
$lang['AdminMain.index.db_version_serious'] = 'Die Datenbankversion stimmt nicht mit der Systemversion überein.';
$lang['AdminMain.index.db_version_upgrade'] = 'Aufrüsten?';
$lang['AdminMain.index.docroot_minor'] = 'Der ermittelte Wurzelpfad des Dokuments stimmt nicht mit der Einstellung für das Root-Webverzeichnis überein.';
$lang['AdminMain.index.docroot_setting'] = 'Aktualisieren?';
$lang['AdminMain.index.error_reporting'] = 'errorReporting oder System.debug sind in /config/blesta.php aktiviert. Solange Sie nicht aktiv an der Fehlersuche arbeiten, sollten sie deaktiviert sein. errorReporting sollte 0 sein, System.debug sollte false sein.';
$lang['AdminMain.index.health_excellent'] = 'Das System ist in gutem Zustand und scheint normal zu funktionieren.';
$lang['AdminMain.index.health_fair'] = 'Es gibt einige Probleme, die die Fähigkeit des Systems, normal zu funktionieren, beeinträchtigen.';
$lang['AdminMain.index.health_good'] = 'Insgesamt ist das System in einem guten Zustand, aber es gibt einige Punkte, die Ihre Aufmerksamkeit erfordern könnten.';
$lang['AdminMain.index.health_poor'] = 'Es gibt ernsthafte Probleme, die die Fähigkeit des Systems, normal zu funktionieren, beeinträchtigen. Diese sollten so schnell wie möglich behoben werden.';
$lang['AdminMain.index.invoices_configure'] = 'Konfigurieren?';
$lang['AdminMain.index.invoices_minor'] = 'Die Rechnungen wurden in den letzten 24 Stunden nicht automatisch über Cron erstellt.';
$lang['AdminMain.index.log_dir_docroot'] = 'Das Protokollverzeichnis (%1$s) befindet sich im Web-Stammverzeichnis, wodurch Protokolldateien öffentlich zugänglich sein könnten. Die Systemeinstellungen können erst gespeichert werden, wenn das Verzeichnis aus dem Web-Stammverzeichnis verschoben wurde.';
$lang['AdminMain.index.log_dir_invalid'] = 'Das Protokollverzeichnis (%1$s) muss ein absoluter Pfad ohne die Segmente „.“ oder „..“ sein. Die Systemeinstellungen können erst gespeichert werden, wenn dies korrigiert wurde.';
$lang['AdminMain.index.log_files_owner_minor'] = 'Es gibt einige Protokolldateien, die nicht demselben Benutzer gehören wie der Webserver.  Dies wird in der Regel dadurch verursacht, dass der Cron unter einem anderen Benutzer als der Webserver läuft.';
$lang['AdminMain.index.php_version_requirements'] = 'Siehe Mindestanforderungen';
$lang['AdminMain.index.php_version_serious'] = 'Die PHP-Version entspricht nicht den Mindestsystemanforderungen.';
$lang['AdminMain.index.sql_mariadb_version_requirements'] = 'Siehe Mindestanforderungen';
$lang['AdminMain.index.sql_mariadb_version_serious'] = 'Die MariaDB-Version erfüllt nicht die Mindestsystemanforderungen.';
$lang['AdminMain.index.sql_mysql_version_requirements'] = 'Siehe Mindestanforderungen';
$lang['AdminMain.index.sql_mysql_version_serious'] = 'Die MySQL-Version entspricht nicht den Mindestsystemanforderungen.';
$lang['AdminMain.index.storage_dir_configure'] = 'Konfigurieren?';
$lang['AdminMain.index.system_dir_writable_minor'] = 'Ein Systemverzeichnis ist nicht beschreibbar.';
$lang['AdminMain.index.system_dir_writable_setting'] = 'Aktualisieren?';
$lang['AdminMain.index.temp_dir_docroot'] = 'Das temporäre Verzeichnis (%1$s) befindet sich im Web-Stammverzeichnis. Das Schreiben von Dateien in dieses Verzeichnis schlägt fehl, und Systemeinstellungen können erst gespeichert werden, wenn das Verzeichnis aus dem Web-Stammverzeichnis verschoben wurde.';
$lang['AdminMain.index.temp_dir_invalid'] = 'Das temporäre Verzeichnis (%1$s) muss einen absoluten Pfad ohne „.“- oder „..“-Segmente enthalten. Das Schreiben von Dateien in dieses Verzeichnis schlägt fehl, und Systemeinstellungen können erst gespeichert werden, wenn dieser Fehler behoben ist.';
$lang['AdminMain.index.text_error'] = 'Fehler';
$lang['AdminMain.index.text_info'] = 'Informationen';
$lang['AdminMain.index.text_success'] = 'Erfolg';
$lang['AdminMain.index.text_warning'] = 'Warnung';
$lang['AdminMain.index.trial_buy'] = 'Jetzt kaufen?';
$lang['AdminMain.index.trial_minor'] = 'Ihre Testlizenz läuft am %1$s ab.';
$lang['AdminMain.index.updates_buy'] = 'Unterstützung und Updates hinzufügen?';
$lang['AdminMain.index.updates_forever'] = 'Ihre Unterstützung und Aktualisierungen sind für immer gut.';
$lang['AdminMain.index.updates_minor'] = 'Ihr Support und Ihre Updates sind bis %1$s gültig.';
$lang['AdminMain.index.updates_serious'] = 'Ihr Support und Ihre Updates sind am %1$s abgelaufen.';
$lang['AdminMain.index.upload_dir'] = 'Der Pfad für das Upload-Verzeichnis in Ihren Einstellungen befindet sich innerhalb des Web-Stammverzeichnisses.  Es sollte oberhalb des Root-Webverzeichnisses liegen, um sicherzustellen, dass es nie ein Problem mit öffentlichem Zugriff gibt.';
$lang['AdminMain.index.upload_dir_configure'] = 'Konfigurieren?';
$lang['AdminMain.index.upload_dir_docroot'] = 'Das Upload-Verzeichnis (%1$s) befindet sich innerhalb des Web-Stammverzeichnisses. Das Hochladen von Dateien schlägt fehl, solange es nicht aus dem Web-Stammverzeichnis heraus verschoben wird.';
$lang['AdminMain.index.upload_dir_invalid'] = 'Das Upload-Verzeichnis (%1$s) muss ein absoluter Pfad ohne „.“- oder „..“-Segmente sein. Solange dies nicht korrigiert wird, schlagen Datei-Uploads fehl.';


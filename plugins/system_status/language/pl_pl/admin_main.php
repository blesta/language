<?php
/**
 * Admin Main
 *
 * @package blesta
 * @subpackage blesta.language.pl_pl
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminMain.index.backup_minor'] = 'W ciągu ostatnich 7 dni nie wykonano żadnych kopii zapasowych.';
$lang['AdminMain.index.boxtitle_feed'] = 'Status systemu';
$lang['AdminMain.index.category_cron'] = 'Cron';
$lang['AdminMain.index.category_database'] = 'Baza danych';
$lang['AdminMain.index.category_security'] = 'Bezpieczeństwo';
$lang['AdminMain.index.category_system'] = 'System';
$lang['AdminMain.index.cron_configure'] = 'Konfigurować?';
$lang['AdminMain.index.cron_minor'] = 'Cron nie był uruchamiany w ciągu ostatnich 24 godzin.';
$lang['AdminMain.index.cron_serious'] = 'Cron nigdy nie został uruchomiony.';
$lang['AdminMain.index.cron_task_stalled_automation'] = 'Wyświetlanie zadań automatycznych';
$lang['AdminMain.index.cron_task_stalled_minor'] = 'Istnieje jedno lub więcej zadań cron, które są wykonywane od ponad %1$s minut.';
$lang['AdminMain.index.db_version_serious'] = 'Wersja bazy danych nie jest zgodna z wersją systemu.';
$lang['AdminMain.index.db_version_upgrade'] = 'Aktualizacja?';
$lang['AdminMain.index.docroot_minor'] = 'Wykryta ścieżka główna dokumentu nie jest zgodna z ustawieniem głównego katalogu sieci Web.';
$lang['AdminMain.index.docroot_setting'] = 'Aktualizacja?';
$lang['AdminMain.index.error_reporting'] = 'errorReporting lub System.debug są włączone w /config/blesta.php. O ile nie zajmujesz się aktywnym rozwiązywaniem problemów, powinny one być wyłączone. errorReporting powinno mieć wartość 0, System.debug powinno mieć wartość false.';
$lang['AdminMain.index.health_excellent'] = 'System jest w dobrym stanie i wydaje się działać normalnie.';
$lang['AdminMain.index.health_fair'] = 'Istnieją pewne kwestie, które wpływają na zdolność systemu do normalnego działania.';
$lang['AdminMain.index.health_good'] = 'Ogólnie system jest w dobrym stanie, ale są pewne elementy, które mogą wymagać uwagi.';
$lang['AdminMain.index.health_poor'] = 'Istnieją poważne problemy, które wpływają na zdolność systemu do normalnego działania. Należy je jak najszybciej rozwiązać.';
$lang['AdminMain.index.invoices_configure'] = 'Konfigurować?';
$lang['AdminMain.index.invoices_minor'] = 'Faktury nie były automatycznie tworzone przez cron w ciągu ostatnich 24 godzin.';
$lang['AdminMain.index.log_dir_docroot'] = 'Katalog logów (%1$s) znajduje się w katalogu głównym serwisu, co może spowodować publiczne udostępnienie plików logów. Ustawienia systemowe nie mogą zostać zapisane, dopóki katalog ten nie zostanie przeniesiony poza katalog główny serwisu.';
$lang['AdminMain.index.log_dir_invalid'] = 'Katalog dziennika (%1$s) musi być ścieżką bezwzględną, bez segmentów „.” ani „..”. Ustawienia systemowe nie mogą zostać zapisane, dopóki nie zostanie to poprawione.';
$lang['AdminMain.index.log_files_owner_minor'] = 'Niektóre pliki dziennika nie należą do tego samego użytkownika co serwer WWW.  Zwykle jest to spowodowane przez cron działający jako inny użytkownik niż serwer WWW.';
$lang['AdminMain.index.php_version_requirements'] = 'Zobacz minimalne wymagania';
$lang['AdminMain.index.php_version_serious'] = 'Wersja PHP nie spełnia minimalnych wymagań systemowych.';
$lang['AdminMain.index.sql_mariadb_version_requirements'] = 'Zobacz minimalne wymagania';
$lang['AdminMain.index.sql_mariadb_version_serious'] = 'Wersja MariaDB nie spełnia minimalnych wymagań systemowych.';
$lang['AdminMain.index.sql_mysql_version_requirements'] = 'Zobacz minimalne wymagania';
$lang['AdminMain.index.sql_mysql_version_serious'] = 'Wersja MySQL nie spełnia minimalnych wymagań systemowych.';
$lang['AdminMain.index.storage_dir_configure'] = 'Skonfigurować?';
$lang['AdminMain.index.system_dir_writable_minor'] = 'Katalog systemowy nie jest zapisywalny.';
$lang['AdminMain.index.system_dir_writable_setting'] = 'Aktualizacja?';
$lang['AdminMain.index.temp_dir_docroot'] = 'Katalog tymczasowy (%1$s) znajduje się w katalogu głównym serwisu. Zapisywanie plików w tym katalogu zakończy się niepowodzeniem, a ustawienia systemowe nie będą mogły zostać zapisane, dopóki katalog ten nie zostanie przeniesiony poza katalog główny serwisu.';
$lang['AdminMain.index.temp_dir_invalid'] = 'Katalog tymczasowy (%1$s) musi być ścieżką bezwzględną, niezawierającą segmentów „.” ani „..”. Zapisywanie plików w tym katalogu zakończy się niepowodzeniem, a ustawienia systemowe nie będą mogły zostać zapisane, dopóki nie zostanie to skorygowane.';
$lang['AdminMain.index.text_error'] = 'Błąd';
$lang['AdminMain.index.text_info'] = 'Informacje';
$lang['AdminMain.index.text_success'] = 'Sukces';
$lang['AdminMain.index.text_warning'] = 'Ostrzeżenie';
$lang['AdminMain.index.trial_buy'] = 'Kupić teraz?';
$lang['AdminMain.index.trial_minor'] = 'Licencja próbna wygasa w dniu %1$s.';
$lang['AdminMain.index.updates_buy'] = 'Dodać wsparcie i aktualizacje?';
$lang['AdminMain.index.updates_forever'] = 'Twoje wsparcie i aktualizacje są dobre na zawsze.';
$lang['AdminMain.index.updates_minor'] = 'Wsparcie i aktualizacje są dostępne przez %1$s.';
$lang['AdminMain.index.updates_serious'] = 'Wsparcie i aktualizacje wygasły w dniu %1$s.';
$lang['AdminMain.index.upload_dir'] = 'Ścieżka katalogu przesyłania w ustawieniach znajduje się w głównym katalogu internetowym.  Powinien być umieszczony powyżej głównego katalogu internetowego, aby zapewnić, że nigdy nie będzie problemu z jego publicznym dostępem.';
$lang['AdminMain.index.upload_dir_configure'] = 'Konfigurować?';
$lang['AdminMain.index.upload_dir_docroot'] = 'Katalog do przesyłania plików (%1$s) znajduje się w katalogu głównym serwisu. Przesyłanie plików nie będzie działać, dopóki katalog ten nie zostanie przeniesiony poza katalog główny serwisu.';
$lang['AdminMain.index.upload_dir_invalid'] = 'Katalog przeznaczony do przesyłania plików (%1$s) musi być ścieżką bezwzględną, bez segmentów „.” ani „..”. Przesyłanie plików nie powiedzie się, dopóki nie zostanie to poprawione.';


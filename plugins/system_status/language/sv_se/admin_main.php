<?php
/**
 * Admin Main
 *
 * @package blesta
 * @subpackage blesta.language.sv_se
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminMain.index.backup_minor'] = 'Inga säkerhetskopior har körts under de senaste 7 dagarna.';
$lang['AdminMain.index.boxtitle_feed'] = 'Systemstatus';
$lang['AdminMain.index.category_cron'] = 'Cron';
$lang['AdminMain.index.category_database'] = 'Databas';
$lang['AdminMain.index.category_security'] = 'Säkerhet';
$lang['AdminMain.index.category_system'] = 'System';
$lang['AdminMain.index.cron_configure'] = 'Konfigurera?';
$lang['AdminMain.index.cron_minor'] = 'Cron har inte körts under de senaste 24 timmarna.';
$lang['AdminMain.index.cron_serious'] = 'Cron har aldrig körts.';
$lang['AdminMain.index.cron_task_stalled_automation'] = 'Visa automatiserade uppgifter';
$lang['AdminMain.index.cron_task_stalled_minor'] = 'Det finns en eller flera cron-uppgifter som har körts i mer än %1$s minuter.';
$lang['AdminMain.index.db_version_serious'] = 'Databasversionen stämmer inte överens med systemversionen.';
$lang['AdminMain.index.db_version_upgrade'] = 'Uppgradering?';
$lang['AdminMain.index.docroot_minor'] = 'Dokumentets rotsökväg överensstämmer inte med inställningen för Root Web Directory.';
$lang['AdminMain.index.docroot_setting'] = 'Uppdatering?';
$lang['AdminMain.index.error_reporting'] = 'errorReporting eller System.debug är aktiverade i /config/blesta.php. Om du inte aktivt felsöker ett problem bör dessa vara inaktiverade. errorReporting bör vara 0, System.debug bör vara false.';
$lang['AdminMain.index.health_excellent'] = 'Systemet är i gott skick och verkar fungera normalt.';
$lang['AdminMain.index.health_fair'] = 'Det finns några problem som påverkar systemets förmåga att fungera normalt.';
$lang['AdminMain.index.health_good'] = 'Överlag är systemet i gott skick, men det finns några saker som kan kräva din uppmärksamhet.';
$lang['AdminMain.index.health_poor'] = 'Det finns allvarliga problem som påverkar systemets förmåga att fungera normalt. Dessa bör lösas så snart som möjligt.';
$lang['AdminMain.index.invoices_configure'] = 'Konfigurera?';
$lang['AdminMain.index.invoices_minor'] = 'Fakturor har inte skapats automatiskt via cron under de senaste 24 timmarna.';
$lang['AdminMain.index.log_dir_docroot'] = 'Loggkatalogen (%1$s) ligger i webbrotkatalogen, vilket kan leda till att loggfilerna blir tillgängliga för allmänheten. Systeminställningarna kan inte sparas förrän katalogen har flyttats utanför webbrotkatalogen.';
$lang['AdminMain.index.log_dir_invalid'] = 'Loggkatalogen (%1$s) måste vara en absolut sökväg utan segmenten ”.” eller ”..”. Systeminställningarna kan inte sparas förrän detta har rättats till.';
$lang['AdminMain.index.log_files_owner_minor'] = 'Det finns några loggfiler som inte ägs av samma användare som webbservern.  Detta orsakas vanligtvis av att cron körs som en annan användare än webbservern.';
$lang['AdminMain.index.php_version_requirements'] = 'Se minimikrav';
$lang['AdminMain.index.php_version_serious'] = 'PHP-versionen uppfyller inte de lägsta systemkraven.';
$lang['AdminMain.index.sql_mariadb_version_requirements'] = 'Se minimikrav';
$lang['AdminMain.index.sql_mariadb_version_serious'] = 'MariaDB-versionen uppfyller inte de lägsta systemkraven.';
$lang['AdminMain.index.sql_mysql_version_requirements'] = 'Se minimikrav';
$lang['AdminMain.index.sql_mysql_version_serious'] = 'MySQL-versionen uppfyller inte de lägsta systemkraven.';
$lang['AdminMain.index.storage_dir_configure'] = 'Konfigurera?';
$lang['AdminMain.index.system_dir_writable_minor'] = 'En systemkatalog är inte skrivbar.';
$lang['AdminMain.index.system_dir_writable_setting'] = 'Uppdatering?';
$lang['AdminMain.index.temp_dir_docroot'] = 'Den tillfälliga katalogen (%1$s) ligger i webbrotkatalogen. Det går inte att spara filer där, och systeminställningarna kan inte sparas förrän katalogen flyttas utanför webbrotkatalogen.';
$lang['AdminMain.index.temp_dir_invalid'] = 'Den tillfälliga katalogen (%1$s) måste vara en absolut sökväg utan segmenten ”.” eller ”..”. Det går inte att spara filer i den, och systeminställningarna kan inte sparas förrän detta har rättats till.';
$lang['AdminMain.index.text_error'] = 'Fel';
$lang['AdminMain.index.text_info'] = 'Information om';
$lang['AdminMain.index.text_success'] = 'Framgång';
$lang['AdminMain.index.text_warning'] = 'Varning';
$lang['AdminMain.index.trial_buy'] = 'Köpa nu?';
$lang['AdminMain.index.trial_minor'] = 'Din testlicens upphör att gälla den %1$s.';
$lang['AdminMain.index.updates_buy'] = 'Lägg till support och uppdateringar?';
$lang['AdminMain.index.updates_forever'] = 'Ditt stöd och dina uppdateringar är för evigt.';
$lang['AdminMain.index.updates_minor'] = 'Din support och dina uppdateringar gäller till och med %1$s.';
$lang['AdminMain.index.updates_serious'] = 'Din support och dina uppdateringar upphörde den %1$s.';
$lang['AdminMain.index.upload_dir'] = 'Sökvägen till uppladdningskatalogen i dina inställningar finns i rotwebbkatalogen.  Den bör placeras ovanför rotwebbkatalogen för att säkerställa att det aldrig finns något problem med att den är allmänt tillgänglig.';
$lang['AdminMain.index.upload_dir_configure'] = 'Konfigurera?';
$lang['AdminMain.index.upload_dir_docroot'] = 'Uppladdningsmappen (%1$s) ligger inuti webbrotkatalogen. Filuppladdningar kommer att misslyckas tills mappen flyttas utanför webbrotkatalogen.';
$lang['AdminMain.index.upload_dir_invalid'] = 'Uppladdningskatalogen (%1$s) måste vara en absolut sökväg utan segmenten ”.” eller ”..”. Filuppladdningarna kommer att misslyckas tills detta har rättats till.';


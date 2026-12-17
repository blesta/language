<?php
/**
 * Admin Main
 *
 * @package blesta
 * @subpackage blesta.language.it_it
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminMain.index.backup_minor'] = 'Non sono stati eseguiti backup negli ultimi 7 giorni.';
$lang['AdminMain.index.boxtitle_feed'] = 'Stato del sistema';
$lang['AdminMain.index.category_cron'] = 'Cron';
$lang['AdminMain.index.category_database'] = 'Database';
$lang['AdminMain.index.category_security'] = 'Sicurezza';
$lang['AdminMain.index.category_system'] = 'Sistema';
$lang['AdminMain.index.cron_configure'] = 'Configurare?';
$lang['AdminMain.index.cron_minor'] = 'Cron non è stato eseguito nelle ultime 24 ore.';
$lang['AdminMain.index.cron_serious'] = 'Cron non ha mai funzionato.';
$lang['AdminMain.index.cron_task_stalled_automation'] = 'Visualizzazione delle attività automatizzate';
$lang['AdminMain.index.cron_task_stalled_minor'] = 'Ci sono uno o più task cron in esecuzione da più di %1$s minuti.';
$lang['AdminMain.index.db_version_serious'] = 'La versione del database non corrisponde alla versione del sistema.';
$lang['AdminMain.index.db_version_upgrade'] = 'Aggiornamento?';
$lang['AdminMain.index.docroot_minor'] = 'Il percorso radice del documento rilevato non corrisponde all\'impostazione Root Web Directory.';
$lang['AdminMain.index.docroot_setting'] = 'Aggiornamento?';
$lang['AdminMain.index.error_reporting'] = 'errorReporting o System.debug sono abilitati in /config/blesta.php. A meno che non si stia attivamente risolvendo un problema, questi dovrebbero essere disabilitati. errorReporting dovrebbe essere 0, System.debug dovrebbe essere false.';
$lang['AdminMain.index.health_excellent'] = 'Il sistema è in buona salute e sembra funzionare normalmente.';
$lang['AdminMain.index.health_fair'] = 'Ci sono alcuni problemi che influiscono sulla capacità del sistema di funzionare normalmente.';
$lang['AdminMain.index.health_good'] = 'Nel complesso il sistema è in buona salute, ma ci sono alcuni elementi che potrebbero richiedere la vostra attenzione.';
$lang['AdminMain.index.health_poor'] = 'Ci sono problemi seri che compromettono la capacità del sistema di funzionare normalmente. Questi problemi devono essere risolti il prima possibile.';
$lang['AdminMain.index.invoices_configure'] = 'Configurare?';
$lang['AdminMain.index.invoices_minor'] = 'Le fatture non sono state create automaticamente tramite cron nelle ultime 24 ore.';
$lang['AdminMain.index.log_dir_docroot'] = 'La directory dei log (%1$s) si trova all\'interno della radice del sito web, il che potrebbe rendere pubblici i file di log. Le impostazioni di sistema non possono essere salvate finché tale directory non viene spostata al di fuori della radice del sito web.';
$lang['AdminMain.index.log_dir_invalid'] = 'La directory dei log (%1$s) deve essere un percorso assoluto privo di segmenti "." o "..". Le impostazioni di sistema non possono essere salvate finché non viene corretta questa impostazione.';
$lang['AdminMain.index.log_files_owner_minor'] = 'Alcuni file di registro non sono di proprietà dello stesso utente del server web.  Questo è solitamente causato dall\'esecuzione di Cron come utente diverso dal server web.';
$lang['AdminMain.index.php_version_requirements'] = 'Vedere i requisiti minimi';
$lang['AdminMain.index.php_version_serious'] = 'La versione di PHP non soddisfa i requisiti minimi di sistema.';
$lang['AdminMain.index.sql_mariadb_version_requirements'] = 'Vedere i requisiti minimi';
$lang['AdminMain.index.sql_mariadb_version_serious'] = 'La versione di MariaDB non soddisfa i requisiti minimi di sistema.';
$lang['AdminMain.index.sql_mysql_version_requirements'] = 'Vedere i requisiti minimi';
$lang['AdminMain.index.sql_mysql_version_serious'] = 'La versione di MySQL non soddisfa i requisiti minimi di sistema.';
$lang['AdminMain.index.storage_dir_configure'] = 'Configurare?';
$lang['AdminMain.index.system_dir_writable_minor'] = 'Una directory di sistema non è scrivibile.';
$lang['AdminMain.index.system_dir_writable_setting'] = 'Aggiornamento?';
$lang['AdminMain.index.temp_dir_docroot'] = 'La directory temporanea (%1$s) si trova all\'interno della radice del sito web. I file salvati in questa directory non verranno salvati correttamente e le impostazioni di sistema non potranno essere salvate finché la directory non verrà spostata al di fuori della radice del sito web.';
$lang['AdminMain.index.temp_dir_invalid'] = 'La directory temporanea (%1$s) deve essere un percorso assoluto privo di segmenti "." o "..". La scrittura dei file in tale directory non andrà a buon fine e le impostazioni di sistema non potranno essere salvate finché il problema non sarà risolto.';
$lang['AdminMain.index.text_error'] = 'Errore';
$lang['AdminMain.index.text_info'] = 'Informazioni';
$lang['AdminMain.index.text_success'] = 'Il successo';
$lang['AdminMain.index.text_warning'] = 'Avvertenze';
$lang['AdminMain.index.trial_buy'] = 'Comprare ora?';
$lang['AdminMain.index.trial_minor'] = 'La licenza di prova scade il %1$s.';
$lang['AdminMain.index.updates_buy'] = 'Aggiungere supporto e aggiornamenti?';
$lang['AdminMain.index.updates_forever'] = 'Il vostro supporto e i vostri aggiornamenti sono validi per sempre.';
$lang['AdminMain.index.updates_minor'] = 'Il supporto e gli aggiornamenti sono validi fino a %1$s.';
$lang['AdminMain.index.updates_serious'] = 'Il supporto e gli aggiornamenti sono scaduti il %1$s.';
$lang['AdminMain.index.upload_dir'] = 'Il percorso della directory di caricamento nelle impostazioni è all\'interno della directory web principale.  Dovrebbe essere posizionato al di sopra della directory web principale per garantire che non ci sia mai un problema di accesso pubblico.';
$lang['AdminMain.index.upload_dir_configure'] = 'Configurare?';
$lang['AdminMain.index.upload_dir_docroot'] = 'La directory di caricamento (%1$s) si trova all\'interno della radice del sito web. Il caricamento dei file non funzionerà finché non verrà spostata al di fuori della radice del sito web.';
$lang['AdminMain.index.upload_dir_invalid'] = 'La directory di caricamento (%1$s) deve essere un percorso assoluto privo di segmenti "." o "..". Il caricamento dei file non andrà a buon fine finché non verrà corretta questa impostazione.';


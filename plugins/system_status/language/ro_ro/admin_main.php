<?php
/**
 * Admin Main
 *
 * @package blesta
 * @subpackage blesta.language.ro_ro
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminMain.index.backup_minor'] = 'În ultimele 7 zile nu a fost efectuată nicio copie de rezervă.';
$lang['AdminMain.index.boxtitle_feed'] = 'Starea sistemului';
$lang['AdminMain.index.category_cron'] = 'Cron';
$lang['AdminMain.index.category_database'] = 'Baza de date';
$lang['AdminMain.index.category_security'] = 'Securitate';
$lang['AdminMain.index.category_system'] = 'Sistemul';
$lang['AdminMain.index.cron_configure'] = 'Configurați?';
$lang['AdminMain.index.cron_minor'] = 'Cron nu a rulat în ultimele 24 de ore.';
$lang['AdminMain.index.cron_serious'] = 'Cron nu a funcționat niciodată.';
$lang['AdminMain.index.cron_task_stalled_automation'] = 'Vizualizați sarcinile automatizate';
$lang['AdminMain.index.cron_task_stalled_minor'] = 'Există una sau mai multe sarcini cron care se execută de mai mult de %1$s minute.';
$lang['AdminMain.index.db_version_serious'] = 'Versiunea bazei de date nu se potrivește cu versiunea sistemului.';
$lang['AdminMain.index.db_version_upgrade'] = 'Upgrade?';
$lang['AdminMain.index.docroot_minor'] = 'Calea rădăcină a documentului detectată nu corespunde cu setările directorului Web rădăcină.';
$lang['AdminMain.index.docroot_setting'] = 'Actualizare?';
$lang['AdminMain.index.error_reporting'] = 'errorReporting sau System.debug sunt activate în /config/blesta.php. Cu excepția cazului în care nu depanați în mod activ o problemă, acestea ar trebui dezactivate. errorReporting ar trebui să fie 0, System.debug ar trebui să fie false.';
$lang['AdminMain.index.health_excellent'] = 'Sistemul este sănătos și pare să funcționeze normal.';
$lang['AdminMain.index.health_fair'] = 'Există unele probleme care afectează capacitatea sistemului de a funcționa în mod normal.';
$lang['AdminMain.index.health_good'] = 'În general, sistemul este în stare bună, dar există unele elemente care ar putea necesita atenția dumneavoastră.';
$lang['AdminMain.index.health_poor'] = 'Există probleme grave care afectează capacitatea sistemului de a funcționa în mod normal. Acestea trebuie rezolvate cât mai curând posibil.';
$lang['AdminMain.index.invoices_configure'] = 'Configurați?';
$lang['AdminMain.index.invoices_minor'] = 'Facturile nu au fost create automat prin cron în ultimele 24 de ore.';
$lang['AdminMain.index.log_dir_docroot'] = 'Directorul de jurnale (%1$s) se află în directorul rădăcină al site-ului web, ceea ce ar putea duce la expunerea publică a fișierelor de jurnal. Setările sistemului nu pot fi salvate până când acesta nu este mutat în afara directorului rădăcină al site-ului web.';
$lang['AdminMain.index.log_dir_invalid'] = 'Directorul jurnalelor (%1$s) trebuie să fie o cale absolută, fără segmente de tip „.” sau „..”. Setările de sistem nu pot fi salvate până când această problemă nu este remediată.';
$lang['AdminMain.index.log_files_owner_minor'] = 'Există unele fișiere jurnal care nu sunt deținute de același utilizator ca și serverul web.  Acest lucru este cauzat, de obicei, de cron care rulează ca un utilizator diferit de cel al serverului web.';
$lang['AdminMain.index.php_version_requirements'] = 'A se vedea cerințele minime';
$lang['AdminMain.index.php_version_serious'] = 'Versiunea PHP nu îndeplinește cerințele minime de sistem.';
$lang['AdminMain.index.sql_mariadb_version_requirements'] = 'A se vedea cerințele minime';
$lang['AdminMain.index.sql_mariadb_version_serious'] = 'Versiunea MariaDB nu îndeplinește cerințele minime de sistem.';
$lang['AdminMain.index.sql_mysql_version_requirements'] = 'A se vedea cerințele minime';
$lang['AdminMain.index.sql_mysql_version_serious'] = 'Versiunea MySQL nu îndeplinește cerințele minime de sistem.';
$lang['AdminMain.index.storage_dir_configure'] = 'Configurare?';
$lang['AdminMain.index.system_dir_writable_minor'] = 'Un director de sistem nu este inscriptibil.';
$lang['AdminMain.index.system_dir_writable_setting'] = 'Actualizare?';
$lang['AdminMain.index.temp_dir_docroot'] = 'Directorul temporar (%1$s) se află în directorul rădăcină al site-ului web. Fișierele salvate în acesta nu vor fi înregistrate, iar setările sistemului nu pot fi salvate până când directorul nu este mutat în afara directorului rădăcină al site-ului web.';
$lang['AdminMain.index.temp_dir_invalid'] = 'Directorul temporar (%1$s) trebuie să fie o cale absolută, fără segmente de tip „.” sau „..”. Fișierele scrise în acest director nu vor fi salvate, iar setările sistemului nu pot fi salvate până când această problemă nu este remediată.';
$lang['AdminMain.index.text_error'] = 'Eroare';
$lang['AdminMain.index.text_info'] = 'Informații';
$lang['AdminMain.index.text_success'] = 'Succes';
$lang['AdminMain.index.text_warning'] = 'Avertisment';
$lang['AdminMain.index.trial_buy'] = 'Cumpărați acum?';
$lang['AdminMain.index.trial_minor'] = 'Licența dvs. de încercare expiră pe %1$s.';
$lang['AdminMain.index.updates_buy'] = 'Adăugați suport și actualizări?';
$lang['AdminMain.index.updates_forever'] = 'Sprijinul și actualizările tale sunt bune pentru totdeauna.';
$lang['AdminMain.index.updates_minor'] = 'Asistența și actualizările sunt valabile până la %1$s.';
$lang['AdminMain.index.updates_serious'] = 'Asistența și actualizările dvs. au expirat la %1$s.';
$lang['AdminMain.index.upload_dir'] = 'Calea directorului de încărcare din setările dvs. se află în directorul web rădăcină.  Ar trebui să fie plasat deasupra directorului web rădăcină pentru a vă asigura că nu există nicio problemă cu accesul public la acesta.';
$lang['AdminMain.index.upload_dir_configure'] = 'Configurare?';
$lang['AdminMain.index.upload_dir_docroot'] = 'Directorul de încărcare (%1$s) se află în interiorul directorului rădăcină al site-ului web. Încărcarea fișierelor va eșua până când acesta nu va fi mutat în afara directorului rădăcină al site-ului web.';
$lang['AdminMain.index.upload_dir_invalid'] = 'Directorul de încărcare (%1$s) trebuie să fie o cale absolută, fără segmente de tip „.” sau „..”. Încărcarea fișierelor va eșua până când această problemă va fi remediată.';


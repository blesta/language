<?php
/**
 * Admin Main
 *
 * @package blesta
 * @subpackage blesta.language.cs_cz
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminMain.index.backup_minor'] = 'V posledních 7 dnech nebyly provedeny žádné zálohy.';
$lang['AdminMain.index.boxtitle_feed'] = 'Stav systému';
$lang['AdminMain.index.category_cron'] = 'Cron';
$lang['AdminMain.index.category_database'] = 'Databáze';
$lang['AdminMain.index.category_security'] = 'Zabezpečení';
$lang['AdminMain.index.category_system'] = 'Systém';
$lang['AdminMain.index.cron_configure'] = 'Konfigurace?';
$lang['AdminMain.index.cron_minor'] = 'Funkce Cron nebyla v posledních 24 hodinách spuštěna.';
$lang['AdminMain.index.cron_serious'] = 'Systém Cron nebyl nikdy spuštěn.';
$lang['AdminMain.index.cron_task_stalled_automation'] = 'Zobrazení automatizovaných úloh';
$lang['AdminMain.index.cron_task_stalled_minor'] = 'Existuje jedna nebo více úloh cronu, které se provádějí déle než %1$s minut.';
$lang['AdminMain.index.db_version_serious'] = 'Verze databáze se neshoduje s verzí systému.';
$lang['AdminMain.index.db_version_upgrade'] = 'Upgrade?';
$lang['AdminMain.index.docroot_minor'] = 'Zjištěná kořenová cesta dokumentu neodpovídá nastavení Kořenový adresář webu.';
$lang['AdminMain.index.docroot_setting'] = 'Aktualizace?';
$lang['AdminMain.index.error_reporting'] = 'errorReporting nebo System.debug jsou povoleny v souboru /config/blesta.php. Pokud aktivně neřešíte nějaký problém, měly by být vypnuty. errorReporting by měl mít hodnotu 0, System.debug by měl mít hodnotu false.';
$lang['AdminMain.index.health_excellent'] = 'Systém je v dobrém stavu a zdá se, že funguje normálně.';
$lang['AdminMain.index.health_fair'] = 'Existují určité problémy, které ovlivňují schopnost systému normálně fungovat.';
$lang['AdminMain.index.health_good'] = 'Celkově je systém v dobrém stavu, ale jsou zde některé položky, které mohou vyžadovat vaši pozornost.';
$lang['AdminMain.index.health_poor'] = 'Existují závažné problémy, které ovlivňují schopnost systému normálně fungovat. Ty by měly být co nejdříve vyřešeny.';
$lang['AdminMain.index.invoices_configure'] = 'Konfigurace?';
$lang['AdminMain.index.invoices_minor'] = 'Faktury nebyly v posledních 24 hodinách automaticky vytvořeny prostřednictvím cronu.';
$lang['AdminMain.index.log_dir_docroot'] = 'Adresář s protokoly (%1$s) se nachází uvnitř kořenového adresáře webu, což může vést k veřejnému zpřístupnění protokolových souborů. Systémová nastavení nelze uložit, dokud nebude tento adresář přesunut mimo kořenový adresář webu.';
$lang['AdminMain.index.log_dir_invalid'] = 'Adresář protokolů (%1$s) musí být uveden jako absolutní cesta bez segmentů „.“ nebo „..“. Dokud nebude tato chyba opravena, nelze uložit nastavení systému.';
$lang['AdminMain.index.log_files_owner_minor'] = 'Některé soubory protokolu nepatří stejnému uživateli jako webový server.  To je obvykle způsobeno tím, že cron běží jako jiný uživatel než webový server.';
$lang['AdminMain.index.php_version_requirements'] = 'Viz minimální požadavky';
$lang['AdminMain.index.php_version_serious'] = 'Verze PHP nesplňuje minimální systémové požadavky.';
$lang['AdminMain.index.sql_mariadb_version_requirements'] = 'Viz minimální požadavky';
$lang['AdminMain.index.sql_mariadb_version_serious'] = 'Verze MariaDB nesplňuje minimální systémové požadavky.';
$lang['AdminMain.index.sql_mysql_version_requirements'] = 'Viz minimální požadavky';
$lang['AdminMain.index.sql_mysql_version_serious'] = 'Verze MySQL nesplňuje minimální systémové požadavky.';
$lang['AdminMain.index.storage_dir_configure'] = 'Nastavit?';
$lang['AdminMain.index.system_dir_writable_minor'] = 'Do systémového adresáře nelze zapisovat.';
$lang['AdminMain.index.system_dir_writable_setting'] = 'Aktualizace?';
$lang['AdminMain.index.temp_dir_docroot'] = 'Dočasný adresář (%1$s) se nachází uvnitř kořenového adresáře webu. Zápis souborů do tohoto adresáře selže a systémová nastavení nelze uložit, dokud nebude přesunut mimo kořenový adresář webu.';
$lang['AdminMain.index.temp_dir_invalid'] = 'Adresa dočasného adresáře (%1$s) musí být absolutní cestou bez segmentů „.“ nebo „..“. Zápis souborů do tohoto adresáře selže a systémová nastavení nelze uložit, dokud nebude tato chyba opravena.';
$lang['AdminMain.index.text_error'] = 'Chyba';
$lang['AdminMain.index.text_info'] = 'Informace';
$lang['AdminMain.index.text_success'] = 'Úspěch';
$lang['AdminMain.index.text_warning'] = 'Varování';
$lang['AdminMain.index.trial_buy'] = 'Koupit nyní?';
$lang['AdminMain.index.trial_minor'] = 'Platnost vaší zkušební licence vyprší dne %1$s.';
$lang['AdminMain.index.updates_buy'] = 'Přidat podporu a aktualizace?';
$lang['AdminMain.index.updates_forever'] = 'Vaše podpora a aktualizace jsou dobré navždy.';
$lang['AdminMain.index.updates_minor'] = 'Vaše podpora a aktualizace jsou dobré až do %1$s.';
$lang['AdminMain.index.updates_serious'] = 'Platnost vaší podpory a aktualizací vypršela dne %1$s.';
$lang['AdminMain.index.upload_dir'] = 'Cesta k adresáři pro nahrávání v nastavení je v kořenovém adresáři webu.  Měl by být umístěn nad kořenovým webovým adresářem, aby se nikdy nevyskytl problém s jeho veřejným přístupem.';
$lang['AdminMain.index.upload_dir_configure'] = 'Konfigurace?';
$lang['AdminMain.index.upload_dir_docroot'] = 'Adresář pro nahrávání souborů (%1$s) se nachází uvnitř kořenového adresáře webu. Nahrávání souborů nebude fungovat, dokud nebude tento adresář přesunut mimo kořenový adresář webu.';
$lang['AdminMain.index.upload_dir_invalid'] = 'Adresář pro nahrávání souborů (%1$s) musí být uveden jako absolutní cesta bez segmentů „.“ nebo „..“. Dokud nebude tato chyba opravena, nebude možné soubory nahrávat.';


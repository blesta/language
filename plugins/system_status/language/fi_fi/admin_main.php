<?php
/**
 * Admin Main
 *
 * @package blesta
 * @subpackage blesta.language.fi_fi
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminMain.index.backup_minor'] = 'Viimeisen 7 päivän aikana ei ole suoritettu varmuuskopioita.';
$lang['AdminMain.index.boxtitle_feed'] = 'Järjestelmän tila';
$lang['AdminMain.index.category_cron'] = 'Cron';
$lang['AdminMain.index.category_database'] = 'Tietokanta';
$lang['AdminMain.index.category_security'] = 'Turvallisuus';
$lang['AdminMain.index.category_system'] = 'Järjestelmä';
$lang['AdminMain.index.cron_configure'] = 'Määritetäänkö asetukset?';
$lang['AdminMain.index.cron_minor'] = 'Cron-tehtävää ei ole suoritettu viimeisen 24 tunnin aikana.';
$lang['AdminMain.index.cron_serious'] = 'Cron-tehtävää ei ole koskaan suoritettu.';
$lang['AdminMain.index.cron_task_stalled_automation'] = 'Näytä automatisoidut tehtävät';
$lang['AdminMain.index.cron_task_stalled_minor'] = 'On yksi tai useampi cron-tehtävä, joiden suoritusaika on kestänyt yli %1$s minuuttia.';
$lang['AdminMain.index.db_version_serious'] = 'Tietokannan versio ei vastaa järjestelmän versiota.';
$lang['AdminMain.index.db_version_upgrade'] = 'Päivitä?';
$lang['AdminMain.index.docroot_minor'] = 'Havaittu asiakirjojen juuripolku ei vastaa ”Root Web Directory” -asetusta.';
$lang['AdminMain.index.docroot_setting'] = 'Päivitys?';
$lang['AdminMain.index.error_reporting'] = 'errorReporting- tai System.debug-asetukset on otettu käyttöön tiedostossa /config/blesta.php. Ellei kyseessä ole aktiivinen vianetsintä, nämä asetukset tulisi poistaa käytöstä. errorReporting-asetuksen arvon tulisi olla 0 ja System.debug-asetuksen arvon false.';
$lang['AdminMain.index.health_excellent'] = 'Järjestelmä on kunnossa ja näyttää toimivan normaalisti.';
$lang['AdminMain.index.health_fair'] = 'On joitakin ongelmia, jotka vaikuttavat järjestelmän kykyyn toimia normaalisti.';
$lang['AdminMain.index.health_good'] = 'Yleisesti ottaen järjestelmä on kunnossa, mutta on joitakin seikkoja, jotka saattavat vaatia huomiotasi.';
$lang['AdminMain.index.health_poor'] = 'Järjestelmän normaalia toimintaa haittaavat vakavat ongelmat. Nämä tulisi ratkaista mahdollisimman pian.';
$lang['AdminMain.index.invoices_configure'] = 'Määritetäänkö asetukset?';
$lang['AdminMain.index.invoices_minor'] = 'Laskuja ei ole luotu automaattisesti cron-tehtävän avulla viimeisen 24 tunnin aikana.';
$lang['AdminMain.index.log_dir_docroot'] = 'Lokihakemisto (%1$s) sijaitsee verkkokansion juuressa, mikä saattaa altistaa lokitiedostot julkisuudelle. Järjestelmäasetuksia ei voida tallentaa, ennen kuin hakemisto on siirretty verkkokansion juuren ulkopuolelle.';
$lang['AdminMain.index.log_dir_invalid'] = 'Lokihakemiston (%1$s) polun on oltava absoluuttinen, eikä siinä saa olla ”.”- tai ”..”-osia. Järjestelmäasetuksia ei voida tallentaa, ennen kuin tämä on korjattu.';
$lang['AdminMain.index.log_files_owner_minor'] = 'Jotkin lokitiedostot eivät kuulu samalle käyttäjälle kuin verkkopalvelin.  Tämä johtuu yleensä siitä, että cron-tehtävä suoritetaan eri käyttäjänä kuin verkkopalvelin.';
$lang['AdminMain.index.php_version_requirements'] = 'Katso vähimmäisvaatimukset';
$lang['AdminMain.index.php_version_serious'] = 'PHP-versio ei täytä järjestelmän vähimmäisvaatimuksia.';
$lang['AdminMain.index.sql_mariadb_version_requirements'] = 'Katso vähimmäisvaatimukset';
$lang['AdminMain.index.sql_mariadb_version_serious'] = 'MariaDB-versio ei täytä järjestelmän vähimmäisvaatimuksia.';
$lang['AdminMain.index.sql_mysql_version_requirements'] = 'Katso vähimmäisvaatimukset';
$lang['AdminMain.index.sql_mysql_version_serious'] = 'MySQL-versio ei täytä järjestelmän vähimmäisvaatimuksia.';
$lang['AdminMain.index.storage_dir_configure'] = 'Määritetäänkö?';
$lang['AdminMain.index.system_dir_writable_minor'] = 'Järjestelmäkansioon ei voi kirjoittaa.';
$lang['AdminMain.index.system_dir_writable_setting'] = 'Päivitys?';
$lang['AdminMain.index.temp_dir_docroot'] = 'Väliaikainen kansio (%1$s) sijaitsee verkkokansion juuressa. Siihen tallennettavat tiedostot epäonnistuvat, eikä järjestelmäasetuksia voida tallentaa, ennen kuin kansio siirretään verkkokansion juuren ulkopuolelle.';
$lang['AdminMain.index.temp_dir_invalid'] = 'Väliaikaiskansion (%1$s) polun on oltava absoluuttinen, eikä siinä saa olla ”.”- tai ”..”-osia. Tähän kansioon tallennettavat tiedostot epäonnistuvat, eikä järjestelmäasetuksia voida tallentaa, ennen kuin asia on korjattu.';
$lang['AdminMain.index.text_error'] = 'Virhe';
$lang['AdminMain.index.text_info'] = 'Tiedot';
$lang['AdminMain.index.text_success'] = 'Menestys';
$lang['AdminMain.index.text_warning'] = 'Varoitus';
$lang['AdminMain.index.trial_buy'] = 'Ostaako nyt?';
$lang['AdminMain.index.trial_minor'] = 'Kokeilulisenssisi vanhenee %1$s.';
$lang['AdminMain.index.updates_buy'] = 'Lisätäänkö tuki ja päivitykset?';
$lang['AdminMain.index.updates_forever'] = 'Tukesi ja päivityksesi ovat voimassa ikuisesti.';
$lang['AdminMain.index.updates_minor'] = 'Tukea ja päivityksiä saat osoitteesta %1$s.';
$lang['AdminMain.index.updates_serious'] = 'Tukesi ja päivityksesi päättyivät osoitteessa %1$s.';
$lang['AdminMain.index.upload_dir'] = 'Asetuksissasi määritetty tiedostojen latauskansion polku sijaitsee verkkosivuston juurikansiossa.  Se tulisi sijoittaa verkkosivuston juurikansion yläpuolelle, jotta voidaan varmistaa, ettei sen julkinen saatavuus aiheuta koskaan ongelmia.';
$lang['AdminMain.index.upload_dir_configure'] = 'Määritetäänkö?';
$lang['AdminMain.index.upload_dir_docroot'] = 'Latauskansio (%1$s) sijaitsee verkkokansion juuressa. Tiedostojen lataaminen epäonnistuu, kunnes kansio siirretään verkkokansion juuren ulkopuolelle.';
$lang['AdminMain.index.upload_dir_invalid'] = 'Latauskansio (%1$s) on määritettävä absoluuttisena polkuna, jossa ei saa olla ”.”- tai ”..”-segmenttejä. Tiedostojen lataaminen epäonnistuu, kunnes asia on korjattu.';


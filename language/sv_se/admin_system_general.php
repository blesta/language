<?php
/**
 * Admin System General
 *
 * @package blesta
 * @subpackage blesta.language.sv_se
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminSystemGeneral.!error.cache_dir'] = 'Cachekatalogen måste vara en befintlig skrivbar katalog.';
$lang['AdminSystemGeneral.!error.cache_dir_marker'] = 'Ändringen av cachekatalogen kan inte tillämpas eftersom markörfilen i config/cache.dir.php inte kan skrivas eller tas bort. Ge skrivbehörighet till config-katalogen (och till markörfilen, om den finns) och försök igen.';
$lang['AdminSystemGeneral.!error.dir_not_canonical'] = 'Webbkatalogerna ”upload”, ”temp”, ”log”, ”cache” och ”root” måste vara absoluta sökvägar och får inte innehålla segmenten ”.” eller ”..”.';
$lang['AdminSystemGeneral.!error.geoip_mbstring_required'] = 'Tillägget mbstring krävs för denna funktion.';
$lang['AdminSystemGeneral.!error.log_dir'] = 'Loggkatalogen måste ligga utanför webbserverns dokumentrot och Blesta-installationskatalogen.';
$lang['AdminSystemGeneral.!error.root_web_dir'] = 'Webbkatalogen ”root” måste vara webbserverns dokumentrot som innehåller denna installation.';
$lang['AdminSystemGeneral.!error.root_web_dir_contains_dirs'] = 'Katalogerna ”upload”, ”temp” och ”log” måste ligga utanför webbrotkatalogen.';
$lang['AdminSystemGeneral.!error.temp_dir'] = 'Den tillfälliga katalogen måste ligga utanför webbserverns dokumentrot och Blesta-installationskatalogen.';
$lang['AdminSystemGeneral.!error.upload_dir'] = 'Uppladdningsmappen måste finnas och ligga utanför webbserverns dokumentrot och Blesta-installationsmappen.';
$lang['AdminSystemGeneral.!notice.text_open_basedir_description'] = 'PHP open_basedir är aktiverat. Filåtkomst är begränsad till: %1$s. Kataloger utanför dessa sökvägar är inte åtkomliga.';
$lang['AdminSystemGeneral.!paymenttypes.is_lang'] = 'Markera endast denna ruta om du har lagt till en språkdefinition för denna betalningstyp i den anpassade språkfilen.';
$lang['AdminSystemGeneral.!paymenttypes.type'] = 'När den är inställd på debet betraktas transaktioner som använder denna betalningstyp som inkomstbaserade medan kredit är icke-inkomstbaserad.';
$lang['AdminSystemGeneral.!success.addtype_created'] = 'Betalningstypen "%1$s" har skapats framgångsrikt!';
$lang['AdminSystemGeneral.!success.basic_updated'] = 'Grundinställningarna har uppdaterats framgångsrikt!';
$lang['AdminSystemGeneral.!success.deletetype_deleted'] = 'Betalningstypen "%1$s" har raderats framgångsrikt!';
$lang['AdminSystemGeneral.!success.edittype_updated'] = 'Betalningstypen "%1$s" har uppdaterats framgångsrikt!';
$lang['AdminSystemGeneral.!success.geoip_updated'] = 'GeoIP-inställningarna uppdaterades framgångsrikt!';
$lang['AdminSystemGeneral.!success.license_updated'] = 'Din licensnyckel har uppdaterats framgångsrikt!';
$lang['AdminSystemGeneral.!success.maintenance_updated'] = 'Underhållsinställningarna har uppdaterats framgångsrikt!';
$lang['AdminSystemGeneral.!tooltip.behind_proxy'] = 'När detta alternativ är markerat antar Blesta att den befinner sig bakom en proxy och fastställer IP-adresser från ett x-forwarded-for-huvud som tillhandahålls av proxyn. Du bör bara markera den här inställningen om x-forwarded-for-rubriken är tillförlitlig.';
$lang['AdminSystemGeneral.!tooltip.cache_dir'] = 'Detta värde representerar den fullständiga serversökvägen till den plats där Blesta ska skriva cachade filer. Den här katalogen måste vara skrivbar för serverns webbanvändare och cron-användare. Av säkerhetsskäl bör den här sökvägen ligga utanför webbroten; om den måste ligga i webbroten kommer Blesta att skriva en .htaccess-fil som en partiell begränsning, men serverkonfigurationer som ignorerar .htaccess (t.ex. Nginx) ger inget sådant skydd.';
$lang['AdminSystemGeneral.!tooltip.license_key'] = 'Detta är din licensnyckel till Blesta. Om du får en ny licensnyckel, ange den här.';
$lang['AdminSystemGeneral.!tooltip.log_days'] = 'Rotationspolicyn anger hur länge de flesta av företagets loggdata ska sparas. Systemkonfigurationsfilen kan ange ytterligare inställningar för lagring av loggar.';
$lang['AdminSystemGeneral.!tooltip.log_dir'] = 'Detta värde representerar den fullständiga serversökvägen till den plats där Blesta ska skriva loggfiler. Denna katalog måste vara skrivbar av serverns webbanvändare och cron-användare.';
$lang['AdminSystemGeneral.!tooltip.maintenance_mode'] = 'I underhållsläge får endast personalanvändare använda systemet. Alla andra användare kommer att omdirigeras till inloggningssidan och visas Orsak till underhåll.';
$lang['AdminSystemGeneral.!tooltip.maintenance_reason'] = 'Denna underhållsorsak kommer att visas för användare som inte tillhör personalen och som har åtkomst till systemet när underhållsläget är aktiverat.';
$lang['AdminSystemGeneral.!tooltip.root_web_dir'] = 'Detta värde representerar den fullständiga sökvägen till webbserverns dokumentrotkatalog (t.ex. /home/user/public_html/). Detta är inte nödvändigtvis sökvägen till den katalog som Blesta är installerat under.';
$lang['AdminSystemGeneral.!tooltip.temp_dir'] = 'Detta värde representerar den fullständiga serversökvägen till den plats där Blesta ska skriva temporära filer. Denna katalog måste vara skrivbar av serverns webbanvändare och cron-användare.';
$lang['AdminSystemGeneral.!tooltip.uploads_dir'] = 'Detta värde representerar den fullständiga serversökvägen till var Blesta ska skriva uppladdade filer. Denna katalog måste vara skrivbar av serverns webbanvändare och cron-användare.';
$lang['AdminSystemGeneral.addtype.boxtitle_addtype'] = 'Skapa betalningstyp';
$lang['AdminSystemGeneral.addtype.field_is_lang'] = 'Använd språk Definition';
$lang['AdminSystemGeneral.addtype.field_name'] = 'Namn';
$lang['AdminSystemGeneral.addtype.field_type'] = 'Typ';
$lang['AdminSystemGeneral.addtype.field_typesubmit'] = 'Skapa betalningstyp';
$lang['AdminSystemGeneral.addtype.page_title'] = 'Inställningar > System > Allmänt > Skapa betalningstyp';
$lang['AdminSystemGeneral.basic.boxtitle_basic'] = 'Grundläggande inställningar';
$lang['AdminSystemGeneral.basic.field.basicsubmit'] = 'Uppdatera inställningar';
$lang['AdminSystemGeneral.basic.field.behind_proxy'] = 'Min installation är bakom en proxy eller lastbalanserare';
$lang['AdminSystemGeneral.basic.field.cache_dir'] = 'Cache-katalog';
$lang['AdminSystemGeneral.basic.field.log_days'] = 'Rotationspolicy';
$lang['AdminSystemGeneral.basic.field.log_dir'] = 'Katalog över loggar';
$lang['AdminSystemGeneral.basic.field.root_web_dir'] = 'Root webbkatalog';
$lang['AdminSystemGeneral.basic.field.temp_dir'] = 'Temp-katalog';
$lang['AdminSystemGeneral.basic.field.uploads_dir'] = 'Katalog över uppladdningar';
$lang['AdminSystemGeneral.basic.page_title'] = 'Inställningar > System > Allmänt > Grundinställning';
$lang['AdminSystemGeneral.basic.text_day'] = 'Dag';
$lang['AdminSystemGeneral.basic.text_days'] = 'Dagar';
$lang['AdminSystemGeneral.basic.text_docroot'] = 'Förväntar sig "%1$s"';
$lang['AdminSystemGeneral.basic.text_no_log'] = 'Aldrig rotera logg';
$lang['AdminSystemGeneral.basic.text_unwritable'] = 'Ej skrivbar';
$lang['AdminSystemGeneral.basic.text_writable'] = 'Skrivbar';
$lang['AdminSystemGeneral.edittype.boxtitle_edittype'] = 'Redigera betalningstyp';
$lang['AdminSystemGeneral.edittype.field_is_lang'] = 'Använd språk Definition';
$lang['AdminSystemGeneral.edittype.field_name'] = 'Namn';
$lang['AdminSystemGeneral.edittype.field_type'] = 'Typ';
$lang['AdminSystemGeneral.edittype.field_typesubmit'] = 'Uppdatera betalningstyp';
$lang['AdminSystemGeneral.edittype.page_title'] = 'Inställningar > System > Allmänt > Redigera betalningstyp';
$lang['AdminSystemGeneral.geoip.boxtitle_geoip'] = 'GeoIP';
$lang['AdminSystemGeneral.geoip.field_geoip_enabled'] = 'Aktivera GeoIP';
$lang['AdminSystemGeneral.geoip.field_geoipsubmit'] = 'Uppdatera inställningar';
$lang['AdminSystemGeneral.geoip.page_title'] = 'Inställningar > System > Allmänt > GeoIP-inställningar';
$lang['AdminSystemGeneral.geoip.text_database_exists'] = '%1$s existerar.';
$lang['AdminSystemGeneral.geoip.text_database_not_exists'] = '%1$s existerar inte.';
$lang['AdminSystemGeneral.geoip.text_geolite'] = 'GeoIP kräver den binära databasen GeoLite City, som kan laddas ner från ditt konto på <a target="_blank" href="%1$s">%1$s</a>. Filen ska packas upp och laddas upp till:';
$lang['AdminSystemGeneral.geoip.text_geolite_step_1'] = 'Registrera dig för ett MaxMind-konto';
$lang['AdminSystemGeneral.geoip.text_geolite_step_2'] = 'Använd välkomstmail för att ange ditt lösenord';
$lang['AdminSystemGeneral.geoip.text_geolite_step_3'] = 'Logga in på ditt konto';
$lang['AdminSystemGeneral.geoip.text_geolite_step_4'] = 'Under "GeoIP2 / GeoLite2 > Ladda ner filer" ladda ner den binära filen GeoLite2-City';
$lang['AdminSystemGeneral.geoip.text_geolite_step_5'] = 'Ladda upp filen till din Blesta-installation på den sökväg som anges nedan';
$lang['AdminSystemGeneral.geoip.text_setup'] = 'GeoIP kan aktiveras här, vilket ger Blesta funktionalitet för GeoIP-lokaliseringstjänster. Om du aktiverar den kan vissa funktioner dra nytta av platstjänster.';
$lang['AdminSystemGeneral.license.boxtitle_license'] = 'Licensnyckel';
$lang['AdminSystemGeneral.license.field.license_key'] = 'Licensnyckel';
$lang['AdminSystemGeneral.license.field.licensesubmit'] = 'Uppdatera inställningar';
$lang['AdminSystemGeneral.license.page_title'] = 'Inställningar > System > Allmänt > Licensnyckel';
$lang['AdminSystemGeneral.maintenance.boxtitle_maintenance'] = 'Underhåll';
$lang['AdminSystemGeneral.maintenance.field.maintenance_mode'] = 'Aktivera underhållsläge';
$lang['AdminSystemGeneral.maintenance.field.maintenance_reason'] = 'Anledning till underhåll';
$lang['AdminSystemGeneral.maintenance.field.maintenancesubmit'] = 'Uppdatera inställningar';
$lang['AdminSystemGeneral.maintenance.page_title'] = 'Inställningar > System > Allmänt > Underhåll';
$lang['AdminSystemGeneral.paymenttypes.boxtitle_types'] = 'Typer av betalningar';
$lang['AdminSystemGeneral.paymenttypes.categorylink_addtype'] = 'Skapa betalningstyp';
$lang['AdminSystemGeneral.paymenttypes.heading_is_lang'] = 'Användningar Språk Definition';
$lang['AdminSystemGeneral.paymenttypes.heading_name'] = 'Namn';
$lang['AdminSystemGeneral.paymenttypes.heading_options'] = 'Åtgärder';
$lang['AdminSystemGeneral.paymenttypes.heading_type'] = 'Typ';
$lang['AdminSystemGeneral.paymenttypes.modal_delete'] = 'Om du tar bort denna betalningstyp kommer alla transaktioner som använder denna betalningstyp att sättas till "annan". Är du säker på att du vill ta bort denna betalningstyp?';
$lang['AdminSystemGeneral.paymenttypes.no_results'] = 'Det finns inga betalningstyper.';
$lang['AdminSystemGeneral.paymenttypes.option_delete'] = 'Radera';
$lang['AdminSystemGeneral.paymenttypes.option_edit'] = 'Redigera';
$lang['AdminSystemGeneral.paymenttypes.page_title'] = 'Inställningar > System > Allmänt > Betalningstyper';
$lang['AdminSystemGeneral.paymenttypes.text_no'] = 'Nej';
$lang['AdminSystemGeneral.paymenttypes.text_yes'] = 'Ja';


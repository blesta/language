<?php
/**
 * Admin System General
 *
 * @package blesta
 * @subpackage blesta.language.nl_nl
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminSystemGeneral.!error.cache_dir'] = 'De cache directory moet een bestaande schrijfbare directory zijn.';
$lang['AdminSystemGeneral.!error.cache_dir_marker'] = 'De cache directory verandering kan niet worden toegepast omdat het marker bestand in config/cache.dir.php niet kan worden geschreven of verwijderd. Geef schrijfrechten op de config directory (en op het marker bestand, als het bestaat) en probeer het opnieuw.';
$lang['AdminSystemGeneral.!error.dir_not_canonical'] = 'De webmappen ‘upload’, ‘temp’, ‘log’, ‘cache’ en ‘root’ moeten absolute paden zijn en mogen geen segmenten ‘.’ of ‘..’ bevatten.';
$lang['AdminSystemGeneral.!error.geoip_mbstring_required'] = 'De uitbreiding mbstring is vereist voor deze functie.';
$lang['AdminSystemGeneral.!error.log_dir'] = 'De logmap moet zich buiten de documentroot van de webserver en de installatiemap van Blesta bevinden.';
$lang['AdminSystemGeneral.!error.root_web_dir'] = 'De hoofdmap van de webserver moet de documentroot van de webserver zijn waarin deze installatie is opgenomen.';
$lang['AdminSystemGeneral.!error.root_web_dir_contains_dirs'] = 'De mappen ‘upload’, ‘temp’ en ‘log’ moeten buiten de hoofdmap van de website staan.';
$lang['AdminSystemGeneral.!error.temp_dir'] = 'De tijdelijke map moet zich buiten de documentroot van de webserver en de installatiemap van Blesta bevinden.';
$lang['AdminSystemGeneral.!error.upload_dir'] = 'De uploadmap moet bestaan en zich buiten de documentroot van de webserver en de Blesta-installatiemap bevinden.';
$lang['AdminSystemGeneral.!notice.text_open_basedir_description'] = 'PHP open_basedir is ingeschakeld. Bestandstoegang is beperkt tot: %1$s. Directories buiten deze paden zijn niet toegankelijk.';
$lang['AdminSystemGeneral.!paymenttypes.is_lang'] = 'Vink dit vakje alleen aan als je een taaldefinitie voor dit betalingstype hebt toegevoegd in het aangepaste taalbestand.';
$lang['AdminSystemGeneral.!paymenttypes.type'] = 'Indien ingesteld op debit, worden transacties met deze betaalsoort beschouwd als inkomengerelateerd, terwijl credit niet inkomengerelateerd is.';
$lang['AdminSystemGeneral.!success.addtype_created'] = 'De betalingstype "%1$s" is succesvol aangemaakt!';
$lang['AdminSystemGeneral.!success.basic_updated'] = 'De basisinstellingen zijn bijgewerkt!';
$lang['AdminSystemGeneral.!success.deletetype_deleted'] = 'De betalingstype "%1$s" is succesvol verwijderd!';
$lang['AdminSystemGeneral.!success.edittype_updated'] = 'De betalingstype "%1$s" is succesvol bijgewerkt!';
$lang['AdminSystemGeneral.!success.geoip_updated'] = 'De GeoIP-instellingen zijn succesvol bijgewerkt!';
$lang['AdminSystemGeneral.!success.license_updated'] = 'Je licentiesleutel is succesvol bijgewerkt!';
$lang['AdminSystemGeneral.!success.maintenance_updated'] = 'De onderhoudsinstellingen zijn succesvol bijgewerkt!';
$lang['AdminSystemGeneral.!tooltip.behind_proxy'] = 'Als deze optie is aangevinkt, gaat Blesta ervan uit dat het achter een proxy zit en zal het IP-adressen bepalen aan de hand van een x-forwarded-for header van de proxy. U moet deze instelling alleen aanvinken als de x-forwarded-for header te vertrouwen is.';
$lang['AdminSystemGeneral.!tooltip.cache_dir'] = 'Deze waarde geeft het volledige serverpad aan naar waar Blesta bestanden in de cache moet wegschrijven. Deze directory moet beschrijfbaar zijn door de webgebruiker en cron-gebruiker van de server. Voor de veiligheid moet dit pad zich buiten de web root bevinden; als het zich binnen de web root moet bevinden, zal Blesta een .htaccess bestand schrijven als gedeeltelijke beperking, maar serverconfiguraties die .htaccess negeren (zoals Nginx) bieden deze bescherming niet.';
$lang['AdminSystemGeneral.!tooltip.license_key'] = 'Dit is uw Blesta licentiesleutel. Als u een nieuwe licentiesleutel ontvangt, voer deze dan hier in.';
$lang['AdminSystemGeneral.!tooltip.log_days'] = 'Het rotatiebeleid bepaalt hoe lang de meeste bedrijfsloggegevens bewaard moeten worden. In het systeemconfiguratiebestand kunnen aanvullende instellingen voor logboekretentie worden ingesteld.';
$lang['AdminSystemGeneral.!tooltip.log_dir'] = 'Deze waarde staat voor het volledige serverpad naar waar Blesta logbestanden moet wegschrijven. Deze directory moet beschrijfbaar zijn door de webgebruiker en cron-gebruiker van de server.';
$lang['AdminSystemGeneral.!tooltip.maintenance_mode'] = 'In de onderhoudsmodus kunnen alleen medewerkers het systeem gebruiken. Alle andere gebruikers worden doorverwezen naar de inlogpagina en krijgen de reden van onderhoud te zien.';
$lang['AdminSystemGeneral.!tooltip.maintenance_reason'] = 'Deze onderhoudsreden wordt weergegeven voor niet-personeelsgebruikers die toegang hebben tot het systeem wanneer de onderhoudsmodus is ingeschakeld.';
$lang['AdminSystemGeneral.!tooltip.root_web_dir'] = 'Deze waarde staat voor het volledige serverpad naar de document root directory van de webserver (bijv. /home/user/public_html/). Dit is niet noodzakelijkerwijs het pad naar de map waaronder Blesta is geïnstalleerd.';
$lang['AdminSystemGeneral.!tooltip.temp_dir'] = 'Deze waarde staat voor het volledige serverpad naar waar Blesta tijdelijke bestanden moet wegschrijven. Deze directory moet beschrijfbaar zijn door de webgebruiker en cron-gebruiker van de server.';
$lang['AdminSystemGeneral.!tooltip.uploads_dir'] = 'Deze waarde geeft het volledige serverpad aan naar waar Blesta geüploade bestanden moet wegschrijven. Deze map moet beschrijfbaar zijn door de webgebruiker en cron-gebruiker van de server.';
$lang['AdminSystemGeneral.addtype.boxtitle_addtype'] = 'Betalingstype aanmaken';
$lang['AdminSystemGeneral.addtype.field_is_lang'] = 'Taalgebruik Definitie';
$lang['AdminSystemGeneral.addtype.field_name'] = 'Naam';
$lang['AdminSystemGeneral.addtype.field_type'] = 'Type';
$lang['AdminSystemGeneral.addtype.field_typesubmit'] = 'Betalingstype aanmaken';
$lang['AdminSystemGeneral.addtype.page_title'] = 'Instellingen > Systeem > Algemeen > Betalingstype aanmaken';
$lang['AdminSystemGeneral.basic.boxtitle_basic'] = 'Basisinstellingen';
$lang['AdminSystemGeneral.basic.field.basicsubmit'] = 'Instellingen bijwerken';
$lang['AdminSystemGeneral.basic.field.behind_proxy'] = 'Mijn installatie bevindt zich achter een proxy of loadbalancer';
$lang['AdminSystemGeneral.basic.field.cache_dir'] = 'Cache Directory';
$lang['AdminSystemGeneral.basic.field.log_days'] = 'Rotatiebeleid';
$lang['AdminSystemGeneral.basic.field.log_dir'] = 'Logboek Directory';
$lang['AdminSystemGeneral.basic.field.root_web_dir'] = 'Wortel web directory';
$lang['AdminSystemGeneral.basic.field.temp_dir'] = 'Tijdelijke directory';
$lang['AdminSystemGeneral.basic.field.uploads_dir'] = 'Uploads Directory';
$lang['AdminSystemGeneral.basic.page_title'] = 'Instellingen > Systeem > Algemeen > Basisinstelling';
$lang['AdminSystemGeneral.basic.text_day'] = 'Dag';
$lang['AdminSystemGeneral.basic.text_days'] = 'Dagen';
$lang['AdminSystemGeneral.basic.text_docroot'] = 'Verwacht "%1$s".';
$lang['AdminSystemGeneral.basic.text_no_log'] = 'Logboek nooit draaien';
$lang['AdminSystemGeneral.basic.text_unwritable'] = 'Niet beschrijfbaar';
$lang['AdminSystemGeneral.basic.text_writable'] = 'Beschrijfbaar';
$lang['AdminSystemGeneral.edittype.boxtitle_edittype'] = 'Betalingstype bewerken';
$lang['AdminSystemGeneral.edittype.field_is_lang'] = 'Taalgebruik Definitie';
$lang['AdminSystemGeneral.edittype.field_name'] = 'Naam';
$lang['AdminSystemGeneral.edittype.field_type'] = 'Type';
$lang['AdminSystemGeneral.edittype.field_typesubmit'] = 'Betalingstype bijwerken';
$lang['AdminSystemGeneral.edittype.page_title'] = 'Instellingen > Systeem > Algemeen > Betalingstype bewerken';
$lang['AdminSystemGeneral.geoip.boxtitle_geoip'] = 'GeoIP';
$lang['AdminSystemGeneral.geoip.field_geoip_enabled'] = 'GeoIP inschakelen';
$lang['AdminSystemGeneral.geoip.field_geoipsubmit'] = 'Instellingen bijwerken';
$lang['AdminSystemGeneral.geoip.page_title'] = 'Instellingen > Systeem > Algemeen > GeoIP-instellingen';
$lang['AdminSystemGeneral.geoip.text_database_exists'] = '%1$s bestaat.';
$lang['AdminSystemGeneral.geoip.text_database_not_exists'] = '%1$s bestaat niet.';
$lang['AdminSystemGeneral.geoip.text_geolite'] = 'GeoIP vereist de GeoLite City binaire database, die kan worden gedownload van je account op <a target="_blank" href="%1$s">%1$s</a>. Het bestand moet worden uitgepakt en geüpload naar:';
$lang['AdminSystemGeneral.geoip.text_geolite_step_1'] = 'Aanmelden voor een MaxMind-account';
$lang['AdminSystemGeneral.geoip.text_geolite_step_2'] = 'Gebruik de welkomstmail om uw wachtwoord in te stellen';
$lang['AdminSystemGeneral.geoip.text_geolite_step_3'] = 'Inloggen op je account';
$lang['AdminSystemGeneral.geoip.text_geolite_step_4'] = 'Download onder "GeoIP2 / GeoLite2 > Bestanden downloaden" het binaire bestand GeoLite2-City';
$lang['AdminSystemGeneral.geoip.text_geolite_step_5'] = 'Upload dat bestand naar uw Blesta-installatie op het onderstaande pad';
$lang['AdminSystemGeneral.geoip.text_setup'] = 'GeoIP kan hier worden ingeschakeld, zodat Blesta de functionaliteit van GeoIP-locatieservices krijgt. Als u dit inschakelt, kunnen bepaalde functies gebruikmaken van locatieservices.';
$lang['AdminSystemGeneral.license.boxtitle_license'] = 'Licentiesleutel';
$lang['AdminSystemGeneral.license.field.license_key'] = 'Licentiesleutel';
$lang['AdminSystemGeneral.license.field.licensesubmit'] = 'Instellingen bijwerken';
$lang['AdminSystemGeneral.license.page_title'] = 'Instellingen > Systeem > Algemeen > Licentiesleutel';
$lang['AdminSystemGeneral.maintenance.boxtitle_maintenance'] = 'Onderhoud';
$lang['AdminSystemGeneral.maintenance.field.maintenance_mode'] = 'Onderhoudsmodus inschakelen';
$lang['AdminSystemGeneral.maintenance.field.maintenance_reason'] = 'Reden voor onderhoud';
$lang['AdminSystemGeneral.maintenance.field.maintenancesubmit'] = 'Instellingen bijwerken';
$lang['AdminSystemGeneral.maintenance.page_title'] = 'Instellingen > Systeem > Algemeen > Onderhoud';
$lang['AdminSystemGeneral.paymenttypes.boxtitle_types'] = 'Soorten betalingen';
$lang['AdminSystemGeneral.paymenttypes.categorylink_addtype'] = 'Betalingstype aanmaken';
$lang['AdminSystemGeneral.paymenttypes.heading_is_lang'] = 'Taalgebruik Definitie';
$lang['AdminSystemGeneral.paymenttypes.heading_name'] = 'Naam';
$lang['AdminSystemGeneral.paymenttypes.heading_options'] = 'Acties';
$lang['AdminSystemGeneral.paymenttypes.heading_type'] = 'Type';
$lang['AdminSystemGeneral.paymenttypes.modal_delete'] = 'Als je deze betaalsoort verwijdert, worden alle transacties die deze betaalsoort gebruiken ingesteld op "overig". Weet je zeker dat je deze betaalsoort wilt verwijderen?';
$lang['AdminSystemGeneral.paymenttypes.no_results'] = 'Er zijn geen betalingswijzen.';
$lang['AdminSystemGeneral.paymenttypes.option_delete'] = 'Verwijder';
$lang['AdminSystemGeneral.paymenttypes.option_edit'] = 'Bewerk';
$lang['AdminSystemGeneral.paymenttypes.page_title'] = 'Instellingen > Systeem > Algemeen > Betalingswijzen';
$lang['AdminSystemGeneral.paymenttypes.text_no'] = 'Geen';
$lang['AdminSystemGeneral.paymenttypes.text_yes'] = 'Ja';


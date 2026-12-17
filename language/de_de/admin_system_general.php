<?php
/**
 * Admin System General
 *
 * @package blesta
 * @subpackage blesta.language.de_de
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminSystemGeneral.!error.cache_dir'] = 'Das Cache-Verzeichnis muss ein bestehendes beschreibbares Verzeichnis sein.';
$lang['AdminSystemGeneral.!error.cache_dir_marker'] = 'Die Änderung des Cache-Verzeichnisses kann nicht durchgeführt werden, da die Markierungsdatei unter config/cache.dir.php nicht geschrieben oder entfernt werden kann. Erteilen Sie Schreibrechte für das config-Verzeichnis (und für die Markierungsdatei, falls sie existiert) und versuchen Sie es erneut.';
$lang['AdminSystemGeneral.!error.dir_not_canonical'] = 'Die Webverzeichnisse „upload“, „temp“, „log“, „cache“ und „root“ müssen absolute Pfade sein und dürfen keine „.“- oder „..“-Segmente enthalten.';
$lang['AdminSystemGeneral.!error.geoip_mbstring_required'] = 'Die mbstring-Erweiterung ist für diese Funktion erforderlich.';
$lang['AdminSystemGeneral.!error.log_dir'] = 'Das Protokollverzeichnis muss sich außerhalb des Dokumentenstamms des Webservers und des Blesta-Installationsverzeichnisses befinden.';
$lang['AdminSystemGeneral.!error.root_web_dir'] = 'Das Stammverzeichnis des Webservers muss das Dokumentenstammverzeichnis des Webservers sein, das diese Installation enthält.';
$lang['AdminSystemGeneral.!error.root_web_dir_contains_dirs'] = 'Die Verzeichnisse „upload“, „temp“ und „log“ müssen sich außerhalb des Web-Stammverzeichnisses befinden.';
$lang['AdminSystemGeneral.!error.temp_dir'] = 'Das temporäre Verzeichnis muss sich außerhalb des Dokumentenstamms des Webservers und des Blesta-Installationsverzeichnisses befinden.';
$lang['AdminSystemGeneral.!error.upload_dir'] = 'Das Upload-Verzeichnis muss vorhanden sein und sich außerhalb des Dokumentenstamms des Webservers sowie des Blesta-Installationsverzeichnisses befinden.';
$lang['AdminSystemGeneral.!notice.text_open_basedir_description'] = 'PHP open_basedir ist aktiviert. Der Dateizugriff ist beschränkt auf: %1$s. Auf Verzeichnisse außerhalb dieser Pfade kann nicht zugegriffen werden.';
$lang['AdminSystemGeneral.!paymenttypes.is_lang'] = 'Markieren Sie dieses Feld nur, wenn Sie eine Sprachdefinition für diese Zahlungsart in der benutzerdefinierten Sprachdatei hinzugefügt haben.';
$lang['AdminSystemGeneral.!paymenttypes.type'] = 'Bei der Einstellung "Soll" werden Transaktionen mit dieser Zahlungsart als einkommensabhängig betrachtet, während "Haben" nicht einkommensabhängig ist.';
$lang['AdminSystemGeneral.!success.addtype_created'] = 'Die Zahlungsart "%1$s" wurde erfolgreich erstellt!';
$lang['AdminSystemGeneral.!success.basic_updated'] = 'Die Basic Setup-Einstellungen wurden erfolgreich aktualisiert!';
$lang['AdminSystemGeneral.!success.deletetype_deleted'] = 'Die Zahlungsart "%1$s" wurde erfolgreich gelöscht!';
$lang['AdminSystemGeneral.!success.edittype_updated'] = 'Die Zahlungsart "%1$s" wurde erfolgreich aktualisiert!';
$lang['AdminSystemGeneral.!success.geoip_updated'] = 'Die GeoIP-Einstellungen wurden erfolgreich aktualisiert!';
$lang['AdminSystemGeneral.!success.license_updated'] = 'Ihr Lizenzschlüssel wurde erfolgreich aktualisiert!';
$lang['AdminSystemGeneral.!success.maintenance_updated'] = 'Die Wartungseinstellungen wurden erfolgreich aktualisiert!';
$lang['AdminSystemGeneral.!tooltip.behind_proxy'] = 'Wenn diese Option aktiviert ist, geht Blesta davon aus, dass es sich hinter einem Proxy befindet, und ermittelt die IP-Adressen anhand eines vom Proxy bereitgestellten x-forwarded-for-Headers. Sie sollten diese Einstellung nur aktivieren, wenn dem x-forwarded-for-Header vertraut werden kann.';
$lang['AdminSystemGeneral.!tooltip.cache_dir'] = 'Dieser Wert stellt den vollständigen Serverpfad zu dem Verzeichnis dar, in das Blesta zwischengespeicherte Dateien schreiben soll. Dieses Verzeichnis muss für den Web-Benutzer und den Cron-Benutzer des Servers beschreibbar sein. Aus Sicherheitsgründen sollte sich dieser Pfad außerhalb des Web-Root-Verzeichnisses befinden. Wenn er sich innerhalb des Web-Root-Verzeichnisses befinden muss, schreibt Blesta eine .htaccess-Datei zur teilweisen Entschärfung, aber Serverkonfigurationen, die .htaccess ignorieren (wie Nginx), bieten keinen solchen Schutz.';
$lang['AdminSystemGeneral.!tooltip.license_key'] = 'Dies ist Ihr Blesta-Lizenzschlüssel. Wenn Sie einen neuen Lizenzschlüssel erhalten, geben Sie ihn hier ein.';
$lang['AdminSystemGeneral.!tooltip.log_days'] = 'Die Rotationsrichtlinie legt fest, wie lange die meisten Protokolldaten des Unternehmens aufbewahrt werden sollen. In der Systemkonfigurationsdatei können zusätzliche Einstellungen für die Protokollaufbewahrung festgelegt werden.';
$lang['AdminSystemGeneral.!tooltip.log_dir'] = 'Dieser Wert gibt den vollständigen Serverpfad an, in den Blesta die Protokolldateien schreiben soll. Dieses Verzeichnis muss für den Web- und den Cron-Benutzer des Servers beschreibbar sein.';
$lang['AdminSystemGeneral.!tooltip.maintenance_mode'] = 'Im Wartungsmodus können nur Mitarbeiter das System nutzen. Alle anderen Benutzer werden zur Anmeldeseite weitergeleitet und erhalten den Grund für die Wartung angezeigt.';
$lang['AdminSystemGeneral.!tooltip.maintenance_reason'] = 'Dieser Wartungsgrund wird Nicht-Personal-Benutzern angezeigt, die auf das System zugreifen, wenn der Wartungsmodus aktiviert ist.';
$lang['AdminSystemGeneral.!tooltip.root_web_dir'] = 'Dieser Wert steht für den vollständigen Serverpfad zum Dokument-Stammverzeichnis des Webservers (z. B. /home/user/public_html/). Dies ist nicht unbedingt der Pfad zu dem Verzeichnis, unter dem Blesta installiert ist.';
$lang['AdminSystemGeneral.!tooltip.temp_dir'] = 'Dieser Wert gibt den vollständigen Serverpfad an, in den Blesta temporäre Dateien schreiben soll. Dieses Verzeichnis muss für den Web- und den Cron-Benutzer des Servers beschreibbar sein.';
$lang['AdminSystemGeneral.!tooltip.uploads_dir'] = 'Dieser Wert gibt den vollständigen Serverpfad an, in den Blesta hochgeladene Dateien schreiben soll. Dieses Verzeichnis muss für den Web- und den Cron-Benutzer des Servers beschreibbar sein.';
$lang['AdminSystemGeneral.addtype.boxtitle_addtype'] = 'Zahlungsart erstellen';
$lang['AdminSystemGeneral.addtype.field_is_lang'] = 'Sprache verwenden Definition';
$lang['AdminSystemGeneral.addtype.field_name'] = 'Name';
$lang['AdminSystemGeneral.addtype.field_type'] = 'Typ';
$lang['AdminSystemGeneral.addtype.field_typesubmit'] = 'Zahlungsart erstellen';
$lang['AdminSystemGeneral.addtype.page_title'] = 'Einstellungen > System > Allgemein > Zahlungsart erstellen';
$lang['AdminSystemGeneral.basic.boxtitle_basic'] = 'Grundlegende Einrichtung';
$lang['AdminSystemGeneral.basic.field.basicsubmit'] = 'Einstellungen aktualisieren';
$lang['AdminSystemGeneral.basic.field.behind_proxy'] = 'Meine Installation befindet sich hinter einem Proxy oder Load Balancer';
$lang['AdminSystemGeneral.basic.field.cache_dir'] = 'Cache-Verzeichnis';
$lang['AdminSystemGeneral.basic.field.log_days'] = 'Rotationspolitik';
$lang['AdminSystemGeneral.basic.field.log_dir'] = 'Log-Verzeichnis';
$lang['AdminSystemGeneral.basic.field.root_web_dir'] = 'Root Webverzeichnis';
$lang['AdminSystemGeneral.basic.field.temp_dir'] = 'Temp-Verzeichnis';
$lang['AdminSystemGeneral.basic.field.uploads_dir'] = 'Uploads Verzeichnis';
$lang['AdminSystemGeneral.basic.page_title'] = 'Einstellungen > System > Allgemein > Grundeinstellungen';
$lang['AdminSystemGeneral.basic.text_day'] = 'Tag';
$lang['AdminSystemGeneral.basic.text_days'] = 'Tage';
$lang['AdminSystemGeneral.basic.text_docroot'] = 'Erwartet "%1$s"';
$lang['AdminSystemGeneral.basic.text_no_log'] = 'Log niemals drehen';
$lang['AdminSystemGeneral.basic.text_unwritable'] = 'Nicht beschreibbar';
$lang['AdminSystemGeneral.basic.text_writable'] = 'Beschreibbar';
$lang['AdminSystemGeneral.edittype.boxtitle_edittype'] = 'Zahlungsart bearbeiten';
$lang['AdminSystemGeneral.edittype.field_is_lang'] = 'Sprache verwenden Definition';
$lang['AdminSystemGeneral.edittype.field_name'] = 'Name';
$lang['AdminSystemGeneral.edittype.field_type'] = 'Typ';
$lang['AdminSystemGeneral.edittype.field_typesubmit'] = 'Zahlungsart aktualisieren';
$lang['AdminSystemGeneral.edittype.page_title'] = 'Einstellungen > System > Allgemein > Zahlungsart bearbeiten';
$lang['AdminSystemGeneral.geoip.boxtitle_geoip'] = 'GeoIP';
$lang['AdminSystemGeneral.geoip.field_geoip_enabled'] = 'GeoIP aktivieren';
$lang['AdminSystemGeneral.geoip.field_geoipsubmit'] = 'Einstellungen aktualisieren';
$lang['AdminSystemGeneral.geoip.page_title'] = 'Einstellungen > System > Allgemein > GeoIP-Einstellungen';
$lang['AdminSystemGeneral.geoip.text_database_exists'] = '%1$s existiert.';
$lang['AdminSystemGeneral.geoip.text_database_not_exists'] = '%1$s existiert nicht.';
$lang['AdminSystemGeneral.geoip.text_geolite'] = 'GeoIP benötigt die GeoLite City Binärdatenbank, die Sie von Ihrem Konto unter <a target="_blank" href="%1$s">%1$s</a> herunterladen können. Die Datei sollte entpackt und hochgeladen werden auf:';
$lang['AdminSystemGeneral.geoip.text_geolite_step_1'] = 'Registrieren Sie sich für ein MaxMind-Konto';
$lang['AdminSystemGeneral.geoip.text_geolite_step_2'] = 'Verwenden Sie die Willkommens-E-Mail, um Ihr Passwort festzulegen';
$lang['AdminSystemGeneral.geoip.text_geolite_step_3'] = 'Einloggen in Ihr Konto';
$lang['AdminSystemGeneral.geoip.text_geolite_step_4'] = 'Laden Sie unter "GeoIP2 / GeoLite2 > Download Files" die GeoLite2-City Binärdatei herunter';
$lang['AdminSystemGeneral.geoip.text_geolite_step_5'] = 'Laden Sie diese Datei in Ihre Blesta-Installation unter dem unten angegebenen Pfad hoch';
$lang['AdminSystemGeneral.geoip.text_setup'] = 'GeoIP kann hier aktiviert werden, so dass Blesta GeoIP-Standortdienste nutzen kann. Durch die Aktivierung dieser Funktion können bestimmte Funktionen die Vorteile von Standortdiensten nutzen.';
$lang['AdminSystemGeneral.license.boxtitle_license'] = 'Lizenzschlüssel';
$lang['AdminSystemGeneral.license.field.license_key'] = 'Lizenzschlüssel';
$lang['AdminSystemGeneral.license.field.licensesubmit'] = 'Einstellungen aktualisieren';
$lang['AdminSystemGeneral.license.page_title'] = 'Einstellungen > System > Allgemein > Lizenzschlüssel';
$lang['AdminSystemGeneral.maintenance.boxtitle_maintenance'] = 'Wartung';
$lang['AdminSystemGeneral.maintenance.field.maintenance_mode'] = 'Aktivieren des Wartungsmodus';
$lang['AdminSystemGeneral.maintenance.field.maintenance_reason'] = 'Grund für die Wartung';
$lang['AdminSystemGeneral.maintenance.field.maintenancesubmit'] = 'Einstellungen aktualisieren';
$lang['AdminSystemGeneral.maintenance.page_title'] = 'Einstellungen > System > Allgemein > Wartung';
$lang['AdminSystemGeneral.paymenttypes.boxtitle_types'] = 'Zahlungsarten';
$lang['AdminSystemGeneral.paymenttypes.categorylink_addtype'] = 'Zahlungsart erstellen';
$lang['AdminSystemGeneral.paymenttypes.heading_is_lang'] = 'Verwendet Sprache Definition';
$lang['AdminSystemGeneral.paymenttypes.heading_name'] = 'Name';
$lang['AdminSystemGeneral.paymenttypes.heading_options'] = 'Aktionen';
$lang['AdminSystemGeneral.paymenttypes.heading_type'] = 'Typ';
$lang['AdminSystemGeneral.paymenttypes.modal_delete'] = 'Wenn Sie diese Zahlungsart löschen, werden alle Transaktionen, die diese Zahlungsart verwenden, auf "Sonstige" gesetzt. Sind Sie sicher, dass Sie diese Zahlungsart löschen möchten?';
$lang['AdminSystemGeneral.paymenttypes.no_results'] = 'Es gibt keine Zahlungsarten.';
$lang['AdminSystemGeneral.paymenttypes.option_delete'] = 'Löschen';
$lang['AdminSystemGeneral.paymenttypes.option_edit'] = 'bearbeiten';
$lang['AdminSystemGeneral.paymenttypes.page_title'] = 'Einstellungen > System > Allgemein > Zahlungsarten';
$lang['AdminSystemGeneral.paymenttypes.text_no'] = 'Nein';
$lang['AdminSystemGeneral.paymenttypes.text_yes'] = 'Ja';


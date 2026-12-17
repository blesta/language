<?php
/**
 * Admin System General
 *
 * @package blesta
 * @subpackage blesta.language.ro_ro
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminSystemGeneral.!error.cache_dir'] = 'Directorul cache trebuie să fie un director existent care poate fi scris.';
$lang['AdminSystemGeneral.!error.cache_dir_marker'] = 'Modificarea directorului cache nu poate fi aplicată deoarece fișierul marker de la config/cache.dir.php nu poate fi scris sau eliminat. Acordați permisiunea de scriere în directorul config (și în fișierul marker, dacă există) și încercați din nou.';
$lang['AdminSystemGeneral.!error.dir_not_canonical'] = 'Directoarele web „upload”, „temp”, „log”, „cache” și „root” trebuie să fie căi absolute și nu trebuie să conțină segmente de tipul „.” sau „..”.';
$lang['AdminSystemGeneral.!error.geoip_mbstring_required'] = 'Extensia mbstring este necesară pentru această funcție.';
$lang['AdminSystemGeneral.!error.log_dir'] = 'Directorul de jurnale trebuie să se afle în afara directorului rădăcină al serverului web și a directorului de instalare Blesta.';
$lang['AdminSystemGeneral.!error.root_web_dir'] = 'Directorul rădăcină web trebuie să fie directorul rădăcină al serverului web care conține această instalare.';
$lang['AdminSystemGeneral.!error.root_web_dir_contains_dirs'] = 'Directoarele „upload”, „temp” și „log” trebuie să se afle în afara directorului rădăcină al site-ului web.';
$lang['AdminSystemGeneral.!error.temp_dir'] = 'Directorul temporar trebuie să se afle în afara directorului rădăcină al serverului web și a directorului de instalare Blesta.';
$lang['AdminSystemGeneral.!error.upload_dir'] = 'Directorul de încărcare trebuie să existe și să se afle în afara rădăcinii de documente a serverului web și a directorului de instalare Blesta.';
$lang['AdminSystemGeneral.!notice.text_open_basedir_description'] = 'PHP open_basedir este activat. Accesul la fișiere este restricționat la: %1$s. Directoarele din afara acestor căi nu pot fi accesate.';
$lang['AdminSystemGeneral.!paymenttypes.is_lang'] = 'Bifați această casetă numai dacă ați adăugat o definiție a limbii pentru acest tip de plată în fișierul de limbă personalizat.';
$lang['AdminSystemGeneral.!paymenttypes.type'] = 'Atunci când este setat la debit, tranzacțiile care utilizează acest tip de plată sunt considerate ca fiind bazate pe venit, în timp ce creditul este ne-bazat pe venit.';
$lang['AdminSystemGeneral.!success.addtype_created'] = 'Tipul de plată "%1$s" a fost creat cu succes!';
$lang['AdminSystemGeneral.!success.basic_updated'] = 'Setările Basic Setup au fost actualizate cu succes!';
$lang['AdminSystemGeneral.!success.deletetype_deleted'] = 'Tipul de plată "%1$s" a fost șters cu succes!';
$lang['AdminSystemGeneral.!success.edittype_updated'] = 'Tipul de plată "%1$s" a fost actualizat cu succes!';
$lang['AdminSystemGeneral.!success.geoip_updated'] = 'Setările GeoIP au fost actualizate cu succes!';
$lang['AdminSystemGeneral.!success.license_updated'] = 'Cheia dvs. de licență a fost actualizată cu succes!';
$lang['AdminSystemGeneral.!success.maintenance_updated'] = 'Setările de întreținere au fost actualizate cu succes!';
$lang['AdminSystemGeneral.!tooltip.behind_proxy'] = 'Atunci când este bifat, Blesta va presupune că se află în spatele unui proxy și va determina adresele IP dintr-un antet x-forwarded-for furnizat de proxy. Ar trebui să bifați această setare numai dacă se poate avea încredere în antetul x-forwarded-for.';
$lang['AdminSystemGeneral.!tooltip.cache_dir'] = 'Această valoare reprezintă calea completă a serverului către locul în care Blesta ar trebui să scrie fișierele în cache. Acest director trebuie să poată fi scris de către utilizatorul web și utilizatorul cron al serverului. Pentru securitate, această cale ar trebui să fie localizată în afara rădăcinii web; dacă trebuie să fie în interiorul rădăcinii web, Blesta va scrie un fișier .htaccess ca o atenuare parțială, dar configurațiile serverului care ignoră .htaccess (cum ar fi Nginx) nu oferă o astfel de protecție.';
$lang['AdminSystemGeneral.!tooltip.license_key'] = 'Aceasta este cheia dumneavoastră de licență Blesta. Dacă primiți o nouă cheie de licență, introduceți-o aici.';
$lang['AdminSystemGeneral.!tooltip.log_days'] = 'Politica de rotație stabilește perioada de timp în care se păstrează majoritatea datelor din jurnalul companiei. Fișierul de configurare a sistemului poate stabili setări suplimentare de păstrare a jurnalelor.';
$lang['AdminSystemGeneral.!tooltip.log_dir'] = 'Această valoare reprezintă calea completă a serverului în care Blesta ar trebui să scrie fișierele jurnal. Acest director trebuie să poată fi accesat de către utilizatorul web al serverului și de către utilizatorul cron.';
$lang['AdminSystemGeneral.!tooltip.maintenance_mode'] = 'Când se află în modul de întreținere, sistemul poate fi utilizat numai de către utilizatorii din personal. Toți ceilalți utilizatori vor fi direcționați către pagina de conectare și li se va afișa Motivul întreținerii.';
$lang['AdminSystemGeneral.!tooltip.maintenance_reason'] = 'Acest motiv de întreținere va fi afișat pentru utilizatorii care nu fac parte din personal și care accesează sistemul atunci când modul de întreținere este activat.';
$lang['AdminSystemGeneral.!tooltip.root_web_dir'] = 'Această valoare reprezintă calea completă a serverului către directorul rădăcină al documentului serverului web (de exemplu, /home/user/public_html/). Aceasta nu este neapărat calea către directorul în care este instalat Blesta.';
$lang['AdminSystemGeneral.!tooltip.temp_dir'] = 'Această valoare reprezintă calea completă a serverului unde Blesta ar trebui să scrie fișierele temporare. Acest director trebuie să poată fi accesat de către utilizatorul web al serverului și de către utilizatorul cron.';
$lang['AdminSystemGeneral.!tooltip.uploads_dir'] = 'Această valoare reprezintă calea completă a serverului unde Blesta ar trebui să scrie fișierele încărcate. Acest director trebuie să poată fi scris de către utilizatorul web al serverului și de către utilizatorul cron.';
$lang['AdminSystemGeneral.addtype.boxtitle_addtype'] = 'Creați tipul de plată';
$lang['AdminSystemGeneral.addtype.field_is_lang'] = 'Utilizați definiția limbii';
$lang['AdminSystemGeneral.addtype.field_name'] = 'Nume';
$lang['AdminSystemGeneral.addtype.field_type'] = 'Tip';
$lang['AdminSystemGeneral.addtype.field_typesubmit'] = 'Creați tipul de plată';
$lang['AdminSystemGeneral.addtype.page_title'] = 'Setări > Sistem > General > Creați tipul de plată';
$lang['AdminSystemGeneral.basic.boxtitle_basic'] = 'Configurație de bază';
$lang['AdminSystemGeneral.basic.field.basicsubmit'] = 'Actualizarea setărilor';
$lang['AdminSystemGeneral.basic.field.behind_proxy'] = 'Instalarea mea se află în spatele unui proxy sau a unui load balancer';
$lang['AdminSystemGeneral.basic.field.cache_dir'] = 'Director Cache';
$lang['AdminSystemGeneral.basic.field.log_days'] = 'Politica de rotație';
$lang['AdminSystemGeneral.basic.field.log_dir'] = 'Director de jurnal';
$lang['AdminSystemGeneral.basic.field.root_web_dir'] = 'Rădăcină Web Directory';
$lang['AdminSystemGeneral.basic.field.temp_dir'] = 'Director temporar';
$lang['AdminSystemGeneral.basic.field.uploads_dir'] = 'Încărcări Director';
$lang['AdminSystemGeneral.basic.page_title'] = 'Setări > Sistem > General > Configurare de bază';
$lang['AdminSystemGeneral.basic.text_day'] = 'Ziua';
$lang['AdminSystemGeneral.basic.text_days'] = 'Zile';
$lang['AdminSystemGeneral.basic.text_docroot'] = 'Așteptând "%1$s"';
$lang['AdminSystemGeneral.basic.text_no_log'] = 'Nu rotiți niciodată jurnalul';
$lang['AdminSystemGeneral.basic.text_unwritable'] = 'Nu se poate scrie';
$lang['AdminSystemGeneral.basic.text_writable'] = 'Scriptibil';
$lang['AdminSystemGeneral.edittype.boxtitle_edittype'] = 'Editați tipul de plată';
$lang['AdminSystemGeneral.edittype.field_is_lang'] = 'Utilizați definiția limbii';
$lang['AdminSystemGeneral.edittype.field_name'] = 'Nume';
$lang['AdminSystemGeneral.edittype.field_type'] = 'Tip';
$lang['AdminSystemGeneral.edittype.field_typesubmit'] = 'Actualizarea tipului de plată';
$lang['AdminSystemGeneral.edittype.page_title'] = 'Setări > Sistem > General > Editare tip de plată';
$lang['AdminSystemGeneral.geoip.boxtitle_geoip'] = 'GeoIP';
$lang['AdminSystemGeneral.geoip.field_geoip_enabled'] = 'Activați GeoIP';
$lang['AdminSystemGeneral.geoip.field_geoipsubmit'] = 'Actualizarea setărilor';
$lang['AdminSystemGeneral.geoip.page_title'] = 'Setări > Sistem > General > Setări GeoIP';
$lang['AdminSystemGeneral.geoip.text_database_exists'] = '%1$s există.';
$lang['AdminSystemGeneral.geoip.text_database_not_exists'] = '%1$s nu există.';
$lang['AdminSystemGeneral.geoip.text_geolite'] = 'GeoIP necesită baza de date binară GeoLite City, care poate fi descărcată din contul dvs. la adresa <a target="_blank" href="%1$s">%1$s</a>. Fișierul trebuie dezarhivat și încărcat la:';
$lang['AdminSystemGeneral.geoip.text_geolite_step_1'] = 'Înscrieți-vă pentru un cont MaxMind';
$lang['AdminSystemGeneral.geoip.text_geolite_step_2'] = 'Utilizați e-mailul de bun venit pentru a vă seta parola';
$lang['AdminSystemGeneral.geoip.text_geolite_step_3'] = 'Autentificați-vă în contul dvs.';
$lang['AdminSystemGeneral.geoip.text_geolite_step_4'] = 'Sub "GeoIP2 / GeoLite2 > Download Files" descărcați fișierul binar GeoLite2-City';
$lang['AdminSystemGeneral.geoip.text_geolite_step_5'] = 'Încărcați acest fișier în instalația Blesta la adresa indicată mai jos';
$lang['AdminSystemGeneral.geoip.text_setup'] = 'GeoIP poate fi activat aici, oferind funcționalitatea serviciilor de localizare GeoIP pentru Blesta. Activarea acesteia va permite anumitor caracteristici să profite de serviciile de localizare.';
$lang['AdminSystemGeneral.license.boxtitle_license'] = 'Cheia de licență';
$lang['AdminSystemGeneral.license.field.license_key'] = 'Cheia de licență';
$lang['AdminSystemGeneral.license.field.licensesubmit'] = 'Actualizarea setărilor';
$lang['AdminSystemGeneral.license.page_title'] = 'Setări > Sistem > General > Cheie de licență';
$lang['AdminSystemGeneral.maintenance.boxtitle_maintenance'] = 'Întreținere';
$lang['AdminSystemGeneral.maintenance.field.maintenance_mode'] = 'Activați modul de întreținere';
$lang['AdminSystemGeneral.maintenance.field.maintenance_reason'] = 'Motivul pentru întreținere';
$lang['AdminSystemGeneral.maintenance.field.maintenancesubmit'] = 'Actualizarea setărilor';
$lang['AdminSystemGeneral.maintenance.page_title'] = 'Setări > Sistem > General > Întreținere';
$lang['AdminSystemGeneral.paymenttypes.boxtitle_types'] = 'Tipuri de plăți';
$lang['AdminSystemGeneral.paymenttypes.categorylink_addtype'] = 'Creați tipul de plată';
$lang['AdminSystemGeneral.paymenttypes.heading_is_lang'] = 'Utilizări Limbajul Definiție';
$lang['AdminSystemGeneral.paymenttypes.heading_name'] = 'Nume';
$lang['AdminSystemGeneral.paymenttypes.heading_options'] = 'Acțiuni';
$lang['AdminSystemGeneral.paymenttypes.heading_type'] = 'Tip';
$lang['AdminSystemGeneral.paymenttypes.modal_delete'] = 'Eliminarea acestui tip de plată va face ca toate tranzacțiile care utilizează acest tip de plată să fie setate la "altele". Sunteți sigur că doriți să ștergeți acest tip de plată?';
$lang['AdminSystemGeneral.paymenttypes.no_results'] = 'Nu există tipuri de plată.';
$lang['AdminSystemGeneral.paymenttypes.option_delete'] = 'Ștergeți';
$lang['AdminSystemGeneral.paymenttypes.option_edit'] = 'Editați';
$lang['AdminSystemGeneral.paymenttypes.page_title'] = 'Setări > Sistem > General > Tipuri de plată';
$lang['AdminSystemGeneral.paymenttypes.text_no'] = 'Nu';
$lang['AdminSystemGeneral.paymenttypes.text_yes'] = 'Da';


<?php
/**
 * Admin System General
 *
 * @package blesta
 * @subpackage blesta.language.it_it
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminSystemGeneral.!error.cache_dir'] = 'La directory della cache deve essere una directory esistente scrivibile.';
$lang['AdminSystemGeneral.!error.cache_dir_marker'] = 'La modifica della cartella della cache non può essere applicata perché il file marker in config/cache.dir.php non può essere scritto o rimosso. Si conceda il permesso di scrittura alla cartella config (e al file marker, se esiste) e si riprovi.';
$lang['AdminSystemGeneral.!error.dir_not_canonical'] = 'Le directory web "upload", "temp", "log", "cache" e "root" devono essere percorsi assoluti e non devono contenere segmenti "." o "..".';
$lang['AdminSystemGeneral.!error.geoip_mbstring_required'] = 'Per questa funzione è necessaria l\'estensione mbstring.';
$lang['AdminSystemGeneral.!error.log_dir'] = 'La directory dei log deve trovarsi al di fuori della radice dei documenti del server web e della directory di installazione di Blesta.';
$lang['AdminSystemGeneral.!error.root_web_dir'] = 'La directory web principale deve essere la directory principale dei documenti del server web che ospita questa installazione.';
$lang['AdminSystemGeneral.!error.root_web_dir_contains_dirs'] = 'Le directory "upload", "temp" e "log" devono trovarsi al di fuori della directory principale del sito web.';
$lang['AdminSystemGeneral.!error.temp_dir'] = 'La directory temporanea deve trovarsi al di fuori della radice dei documenti del server web e della directory di installazione di Blesta.';
$lang['AdminSystemGeneral.!error.upload_dir'] = 'La directory di caricamento deve esistere e trovarsi al di fuori della radice dei documenti del server web e della directory di installazione di Blesta.';
$lang['AdminSystemGeneral.!notice.text_open_basedir_description'] = 'PHP open_basedir è abilitato. L\'accesso ai file è limitato a: %1$s. Non è possibile accedere alle directory al di fuori di questi percorsi.';
$lang['AdminSystemGeneral.!paymenttypes.is_lang'] = 'Selezionare questa casella solo se è stata aggiunta una definizione di lingua per questo tipo di pagamento nel file di lingua personalizzato.';
$lang['AdminSystemGeneral.!paymenttypes.type'] = 'Se impostato su addebito, le transazioni che utilizzano questo tipo di pagamento sono considerate basate sul reddito, mentre quelle a credito sono non basate sul reddito.';
$lang['AdminSystemGeneral.!success.addtype_created'] = 'Il tipo di pagamento "%1$s" è stato creato con successo!';
$lang['AdminSystemGeneral.!success.basic_updated'] = 'Le impostazioni del Basic Setup sono state aggiornate con successo!';
$lang['AdminSystemGeneral.!success.deletetype_deleted'] = 'Il tipo di pagamento "%1$s" è stato cancellato con successo!';
$lang['AdminSystemGeneral.!success.edittype_updated'] = 'Il tipo di pagamento "%1$s" è stato aggiornato con successo!';
$lang['AdminSystemGeneral.!success.geoip_updated'] = 'Le impostazioni GeoIP sono state aggiornate con successo!';
$lang['AdminSystemGeneral.!success.license_updated'] = 'La chiave di licenza è stata aggiornata con successo!';
$lang['AdminSystemGeneral.!success.maintenance_updated'] = 'Le impostazioni di manutenzione sono state aggiornate con successo!';
$lang['AdminSystemGeneral.!tooltip.behind_proxy'] = 'Se questa opzione è selezionata, Blesta presuppone di trovarsi dietro un proxy e determina gli indirizzi IP da un\'intestazione x-forwarded-for fornita dal proxy. Si dovrebbe selezionare questa impostazione solo se l\'intestazione x-forwarded-for può essere attendibile.';
$lang['AdminSystemGeneral.!tooltip.cache_dir'] = 'Questo valore rappresenta il percorso completo del server in cui Blesta deve scrivere i file della cache. Questa directory deve essere scrivibile dall\'utente web e dall\'utente cron del server. Per sicurezza, questo percorso dovrebbe essere situato al di fuori della radice web; se deve essere all\'interno della radice web, Blesta scriverà un file .htaccess come parziale attenuazione, ma le configurazioni di server che ignorano .htaccess (come Nginx) non forniscono tale protezione.';
$lang['AdminSystemGeneral.!tooltip.license_key'] = 'Questa è la chiave di licenza Blesta. Se si riceve una nuova chiave di licenza, inserirla qui.';
$lang['AdminSystemGeneral.!tooltip.log_days'] = 'Il criterio di rotazione stabilisce la durata di conservazione della maggior parte dei dati di registro aziendali. Il file di configurazione del sistema può definire ulteriori impostazioni di conservazione dei registri.';
$lang['AdminSystemGeneral.!tooltip.log_dir'] = 'Questo valore rappresenta il percorso completo del server in cui Blesta deve scrivere i file di log. Questa directory deve essere scrivibile dall\'utente web e dall\'utente cron del server.';
$lang['AdminSystemGeneral.!tooltip.maintenance_mode'] = 'In modalità manutenzione, solo gli utenti del personale possono utilizzare il sistema. Tutti gli altri utenti saranno indirizzati alla pagina di accesso e visualizzati come motivo della manutenzione.';
$lang['AdminSystemGeneral.!tooltip.maintenance_reason'] = 'Questo motivo di manutenzione verrà visualizzato dagli utenti non addetti che accedono al sistema quando la modalità di manutenzione è abilitata.';
$lang['AdminSystemGeneral.!tooltip.root_web_dir'] = 'Questo valore rappresenta il percorso completo del server alla directory principale del documento del server web (ad esempio, /home/user/public_html/). Non si tratta necessariamente del percorso della directory in cui è installato Blesta.';
$lang['AdminSystemGeneral.!tooltip.temp_dir'] = 'Questo valore rappresenta il percorso completo del server in cui Blesta deve scrivere i file temporanei. Questa directory deve essere scrivibile dall\'utente web e dall\'utente cron del server.';
$lang['AdminSystemGeneral.!tooltip.uploads_dir'] = 'Questo valore rappresenta il percorso completo del server in cui Blesta deve scrivere i file caricati. Questa directory deve essere scrivibile dall\'utente web e dall\'utente cron del server.';
$lang['AdminSystemGeneral.addtype.boxtitle_addtype'] = 'Creare un tipo di pagamento';
$lang['AdminSystemGeneral.addtype.field_is_lang'] = 'Definizione della lingua d\'uso';
$lang['AdminSystemGeneral.addtype.field_name'] = 'Nome';
$lang['AdminSystemGeneral.addtype.field_type'] = 'Tipo';
$lang['AdminSystemGeneral.addtype.field_typesubmit'] = 'Creare un tipo di pagamento';
$lang['AdminSystemGeneral.addtype.page_title'] = 'Impostazioni > Sistema > Generale > Crea tipo di pagamento';
$lang['AdminSystemGeneral.basic.boxtitle_basic'] = 'Impostazione di base';
$lang['AdminSystemGeneral.basic.field.basicsubmit'] = 'Aggiornamento delle impostazioni';
$lang['AdminSystemGeneral.basic.field.behind_proxy'] = 'La mia installazione è dietro un proxy o un bilanciatore di carico';
$lang['AdminSystemGeneral.basic.field.cache_dir'] = 'Elenco della cache';
$lang['AdminSystemGeneral.basic.field.log_days'] = 'Politica di rotazione';
$lang['AdminSystemGeneral.basic.field.log_dir'] = 'Elenco dei registri';
$lang['AdminSystemGeneral.basic.field.root_web_dir'] = 'Repertorio web delle radici';
$lang['AdminSystemGeneral.basic.field.temp_dir'] = 'Elenco temporaneo';
$lang['AdminSystemGeneral.basic.field.uploads_dir'] = 'Elenco dei caricamenti';
$lang['AdminSystemGeneral.basic.page_title'] = 'Impostazioni > Sistema > Generale > Impostazione di base';
$lang['AdminSystemGeneral.basic.text_day'] = 'Giorno';
$lang['AdminSystemGeneral.basic.text_days'] = 'Giorni';
$lang['AdminSystemGeneral.basic.text_docroot'] = 'Si aspetta "%1$s"';
$lang['AdminSystemGeneral.basic.text_no_log'] = 'Non ruotare mai il registro';
$lang['AdminSystemGeneral.basic.text_unwritable'] = 'Non scrivibile';
$lang['AdminSystemGeneral.basic.text_writable'] = 'Scrivibile';
$lang['AdminSystemGeneral.edittype.boxtitle_edittype'] = 'Modifica del tipo di pagamento';
$lang['AdminSystemGeneral.edittype.field_is_lang'] = 'Definizione della lingua d\'uso';
$lang['AdminSystemGeneral.edittype.field_name'] = 'Nome';
$lang['AdminSystemGeneral.edittype.field_type'] = 'Tipo';
$lang['AdminSystemGeneral.edittype.field_typesubmit'] = 'Aggiornare il tipo di pagamento';
$lang['AdminSystemGeneral.edittype.page_title'] = 'Impostazioni > Sistema > Generale > Modifica tipo di pagamento';
$lang['AdminSystemGeneral.geoip.boxtitle_geoip'] = 'GeoIP';
$lang['AdminSystemGeneral.geoip.field_geoip_enabled'] = 'Abilita GeoIP';
$lang['AdminSystemGeneral.geoip.field_geoipsubmit'] = 'Aggiornamento delle impostazioni';
$lang['AdminSystemGeneral.geoip.page_title'] = 'Impostazioni > Sistema > Generale > Impostazioni GeoIP';
$lang['AdminSystemGeneral.geoip.text_database_exists'] = '%1$s esiste.';
$lang['AdminSystemGeneral.geoip.text_database_not_exists'] = '%1$s non esiste.';
$lang['AdminSystemGeneral.geoip.text_geolite'] = 'GeoIP richiede il database binario GeoLite City, che può essere scaricato dal proprio account all\'indirizzo <a target="_blank" href="%1$s">%1$s</a>. Il file deve essere decompresso e caricato su:';
$lang['AdminSystemGeneral.geoip.text_geolite_step_1'] = 'Registrarsi per un account MaxMind';
$lang['AdminSystemGeneral.geoip.text_geolite_step_2'] = 'Utilizzare l\'e-mail di benvenuto per impostare la password';
$lang['AdminSystemGeneral.geoip.text_geolite_step_3'] = 'Accedere al proprio account';
$lang['AdminSystemGeneral.geoip.text_geolite_step_4'] = 'In "GeoIP2 / GeoLite2 > Download Files" scaricare il file binario di GeoLite2-City.';
$lang['AdminSystemGeneral.geoip.text_geolite_step_5'] = 'Caricare il file nell\'installazione di Blesta al percorso indicato di seguito';
$lang['AdminSystemGeneral.geoip.text_setup'] = 'GeoIP può essere abilitato qui, fornendo a Blesta la funzionalità dei servizi di localizzazione GeoIP. L\'abilitazione consentirà ad alcune funzioni di sfruttare i servizi di localizzazione.';
$lang['AdminSystemGeneral.license.boxtitle_license'] = 'Chiave di licenza';
$lang['AdminSystemGeneral.license.field.license_key'] = 'Chiave di licenza';
$lang['AdminSystemGeneral.license.field.licensesubmit'] = 'Aggiornamento delle impostazioni';
$lang['AdminSystemGeneral.license.page_title'] = 'Impostazioni > Sistema > Generale > Chiave di licenza';
$lang['AdminSystemGeneral.maintenance.boxtitle_maintenance'] = 'Manutenzione';
$lang['AdminSystemGeneral.maintenance.field.maintenance_mode'] = 'Abilita la modalità di manutenzione';
$lang['AdminSystemGeneral.maintenance.field.maintenance_reason'] = 'Motivo della manutenzione';
$lang['AdminSystemGeneral.maintenance.field.maintenancesubmit'] = 'Aggiornamento delle impostazioni';
$lang['AdminSystemGeneral.maintenance.page_title'] = 'Impostazioni > Sistema > Generale > Manutenzione';
$lang['AdminSystemGeneral.paymenttypes.boxtitle_types'] = 'Tipi di pagamento';
$lang['AdminSystemGeneral.paymenttypes.categorylink_addtype'] = 'Creare un tipo di pagamento';
$lang['AdminSystemGeneral.paymenttypes.heading_is_lang'] = 'Usi Linguistici Definizione';
$lang['AdminSystemGeneral.paymenttypes.heading_name'] = 'Nome';
$lang['AdminSystemGeneral.paymenttypes.heading_options'] = 'Azioni';
$lang['AdminSystemGeneral.paymenttypes.heading_type'] = 'Tipo';
$lang['AdminSystemGeneral.paymenttypes.modal_delete'] = 'L\'eliminazione di questo tipo di pagamento farà sì che tutte le transazioni che utilizzano questo tipo di pagamento siano impostate su "altro". Siete sicuri di voler eliminare questo tipo di pagamento?';
$lang['AdminSystemGeneral.paymenttypes.no_results'] = 'Non ci sono tipi di pagamento.';
$lang['AdminSystemGeneral.paymenttypes.option_delete'] = 'Cancellare';
$lang['AdminSystemGeneral.paymenttypes.option_edit'] = 'Modifica';
$lang['AdminSystemGeneral.paymenttypes.page_title'] = 'Impostazioni > Sistema > Generale > Tipi di pagamento';
$lang['AdminSystemGeneral.paymenttypes.text_no'] = 'No';
$lang['AdminSystemGeneral.paymenttypes.text_yes'] = 'Sì';


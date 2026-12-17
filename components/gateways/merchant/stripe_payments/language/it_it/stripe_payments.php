<?php
/**
 * Stripe Payments
 *
 * @package blesta
 * @subpackage blesta.language.it_it
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['StripePayments.!error.account_customer_mismatch'] = 'Questo conto corrente non è collegato al tuo account e non può essere utilizzato.';
$lang['StripePayments.!error.ach.invalid_account'] = 'Non è stato possibile individuare il conto corrente di questo cliente.';
$lang['StripePayments.!error.ach.unverified'] = 'Non è stato possibile verificare il conto corrente. Si prega di verificare gli importi dei versamenti e riprovare.';
$lang['StripePayments.!error.auth'] = 'Il gateway non è riuscito ad autenticarsi.';
$lang['StripePayments.!error.bank_account_unverified'] = 'È necessario verificare il conto bancario prima di poterlo utilizzare per effettuare un pagamento.';
$lang['StripePayments.!error.india_mandate_max_amount.format'] = 'Inserisci un importo valido per l\'addebito ricorrente massimo.';
$lang['StripePayments.!error.invalid_request_error'] = 'Il gateway di pagamento ha restituito un errore durante l\'elaborazione della richiesta.';
$lang['StripePayments.!error.oauth.account_check_failed'] = 'Non è stato possibile verificare l\'account a cui appartengono le tue chiavi API, quindi non è stato apportato alcun cambiamento. Ti preghiamo di riprovare.';
$lang['StripePayments.!error.oauth.account_mismatch'] = 'Quello non è l\'account Stripe utilizzato dalle tue chiavi API, quindi non è cambiato nulla. Per passare a quello, seleziona "Usa un account diverso".';
$lang['StripePayments.!error.oauth.convert_no_key'] = 'Non ci sono chiavi API da cui passare, quindi non è cambiato nulla. Utilizza invece "Connetti con Stripe".';
$lang['StripePayments.!error.oauth.extras_invalid'] = 'Richiesta non riconosciuta. Aggiorna la pagina e riprova.';
$lang['StripePayments.!error.oauth.key_unrecognized'] = 'Questa chiave non può essere sostituita direttamente, quindi non è cambiato nulla. Scegli invece "Usa un altro account".';
$lang['StripePayments.!error.oauth.keys_stored'] = 'Questo gateway utilizza chiavi API, quindi non è cambiato nulla. Scegli tra "Passa a Stripe Connect" o "Usa un altro account".';
$lang['StripePayments.!error.oauth.mode_mismatch'] = 'Tale autorizzazione non corrisponde alla modalità delle tue chiavi API (live o di prova), quindi non è cambiato nulla.';
$lang['StripePayments.!error.payment_method_microdeposit_failed'] = 'Non siamo riusciti a effettuare il versamento su questo conto corrente. Ti preghiamo di verificare i dati del conto e di riprovare.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_attempts_exceeded'] = 'Hai superato il numero massimo consentito di tentativi di verifica. Ti preghiamo di rimuovere questo conto di pagamento e di aggiungerlo nuovamente.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_timeout'] = 'Questo conto corrente non è stato verificato entro il termine previsto. Ti preghiamo di rimuovere questo conto di pagamento e di aggiungerlo nuovamente.';
$lang['StripePayments.!error.publishable_key.empty'] = 'Inserire una chiave pubblicabile.';
$lang['StripePayments.!error.secret_key.empty'] = 'Inserire una chiave segreta.';
$lang['StripePayments.!error.secret_key.valid'] = 'Impossibile connettersi all\'API di Stripe utilizzando la chiave segreta indicata.';
$lang['StripePayments.!error.setup_intent_missing'] = 'Non è stato possibile trovare la verifica del conto bancario. Si prega di rimuovere questo conto di pagamento e di aggiungerlo nuovamente.';
$lang['StripePayments.!error.verification_incomplete'] = 'Non è stato possibile verificare questo conto corrente. Controlla i dati inseriti e riprova.';
$lang['StripePayments.ach_form.collect_button'] = 'Collega il conto corrente';
$lang['StripePayments.ach_form.collect_cancelled'] = 'Non è stato collegato alcun conto corrente. Riprova.';
$lang['StripePayments.ach_form.collect_notice'] = 'Collega il tuo conto corrente per autorizzare i pagamenti. Puoi accedere al tuo conto corrente per collegarlo immediatamente oppure inserire manualmente il numero di conto e il codice di identificazione bancaria.';
$lang['StripePayments.ach_form.collect_requirements'] = 'Inserisci il tuo nome e l\'indirizzo di fatturazione qui sopra per collegare un conto corrente.';
$lang['StripePayments.ach_form.confirm_failed'] = 'Non è stato possibile autorizzare questo conto corrente. Prova a collegarlo di nuovo.';
$lang['StripePayments.ach_form.current_account'] = 'Conto corrente: %1$s che termina con %2$s';
$lang['StripePayments.ach_form.field_account_number'] = 'Numero di conto';
$lang['StripePayments.ach_form.field_first_deposit'] = 'Primo deposito';
$lang['StripePayments.ach_form.field_holder_type'] = 'Tipo di supporto';
$lang['StripePayments.ach_form.field_holder_type_company'] = 'Azienda';
$lang['StripePayments.ach_form.field_holder_type_individual'] = 'Individuale';
$lang['StripePayments.ach_form.field_routing_number'] = 'Numero di conto corrente';
$lang['StripePayments.ach_form.field_second_deposit'] = 'Secondo deposito';
$lang['StripePayments.ach_form.field_type'] = 'Tipo di conto';
$lang['StripePayments.ach_form.legacy_notice'] = 'Questo conto corrente è stato salvato tramite un\'integrazione precedente che non è più supportata. Ti preghiamo di ricollegare il tuo conto corrente per poter continuare a effettuare pagamenti con esso.';
$lang['StripePayments.ach_form.mandate_accept'] = 'Accetta e prosegui';
$lang['StripePayments.ach_form.mandate_authorization'] = 'Cliccando su “Accetta e continua”, autorizzi %1$s ad addebitare sul conto corrente sopra indicato qualsiasi importo dovuto a titolo di costi derivanti dall’utilizzo dei servizi di %1$s e/o dall’acquisto di prodotti su %1$s, in conformità con il sito web %1$s e i relativi termini e condizioni, fino alla revoca della presente autorizzazione. Puoi modificare o revocare la presente autorizzazione in qualsiasi momento inviando una comunicazione a %1$s con un preavviso di 30 (trenta) giorni.';
$lang['StripePayments.ach_form.mandate_future_usage'] = 'Se si utilizzano i servizi di %1$s o si acquistano periodicamente prodotti aggiuntivi in base alle condizioni di %1$s, si autorizza %1$s ad addebitare periodicamente il proprio conto bancario. I pagamenti che non rientrano negli addebiti regolari autorizzati sopra saranno addebitati solo dopo aver ottenuto l\'autorizzazione dell\'utente.';
$lang['StripePayments.ach_form.not_collected'] = 'Ti preghiamo di collegare il tuo conto corrente e di accettare l\'autorizzazione prima di proseguire.';
$lang['StripePayments.ach_form.pending_microdeposits'] = 'Il tuo conto corrente è stato collegato. Entro 1-2 giorni lavorativi verseremo sul conto un piccolo importo, che dovrai confermare prima di poter utilizzare il conto.';
$lang['StripePayments.ach_form.replace_button'] = 'Utilizza un conto corrente diverso';
$lang['StripePayments.ach_form.verification_notice'] = 'Il conto corrente attualmente registrato non è stato verificato. Inserendo qui di seguito i nuovi dati del conto corrente, quello attuale verrà sostituito.';
$lang['StripePayments.ach_form.verified'] = 'Il tuo conto corrente è stato collegato e verificato.';
$lang['StripePayments.ach_form.working'] = 'Attendere, per favore...';
$lang['StripePayments.ach_verification_form.amounts_notice'] = 'Se la tua banca riporta due piccoli versamenti invece di un codice di verifica, lascia vuoto il campo sopra e inserisci qui sotto gli importi dei versamenti in centesimi.';
$lang['StripePayments.ach_verification_form.field_descriptor_code'] = 'Codice di verifica';
$lang['StripePayments.ach_verification_form.field_first_deposit'] = 'Primo deposito';
$lang['StripePayments.ach_verification_form.field_second_deposit'] = 'Secondo deposito';
$lang['StripePayments.ach_verification_form.notice'] = 'Abbiamo effettuato un piccolo versamento sul tuo conto corrente. Inserisci il codice a 6 cifre riportato sull\'estratto conto per verificare il conto.';
$lang['StripePayments.ach_verification_form.placeholder_descriptor_code'] = 'SM11AA';
$lang['StripePayments.ach_verification_form.tooltip_descriptor_code'] = 'Questo codice di 6 caratteri inizia con SM e compare nella descrizione di un versamento di 0,01 $ sul tuo estratto conto.';
$lang['StripePayments.charge_description'] = 'Addebito per %1$s';
$lang['StripePayments.charge_description_default'] = 'Addebito per l\'importo specificato';
$lang['StripePayments.description'] = 'Utilizza Stripe Elements e l\'API di richiesta di pagamento per gestire automaticamente 3D Secure e SCA e inviare le carte di credito direttamente tramite Stripe.';
$lang['StripePayments.heading_legacy_ach_accounts'] = 'Conti bancari preesistenti';
$lang['StripePayments.heading_migrate_accounts'] = 'Migrare i vecchi conti di pagamento';
$lang['StripePayments.india_mandate_max_amount'] = 'Importo massimo degli addebiti ricorrenti (India)';
$lang['StripePayments.india_mandate_max_amount_note'] = 'Necessario per abilitare gli addebiti ricorrenti automatici per le carte emesse in India. Si tratta dell\'importo massimo che potrà essere addebitato su tale carta in ogni singolo pagamento futuro effettuato al di fuori della sessione, nella valuta oggetto dell\'operazione. Lasciare in bianco per consentire la registrazione delle carte indiane senza abilitare gli addebiti ricorrenti automatici.';
$lang['StripePayments.migrate_accounts'] = 'Migrare i conti';
$lang['StripePayments.name'] = 'Pagamenti con Stripe';
$lang['StripePayments.oauth.api_keys'] = 'Utilizzo delle chiavi API';
$lang['StripePayments.oauth.badge_live'] = 'In diretta';
$lang['StripePayments.oauth.badge_test'] = 'Test';
$lang['StripePayments.oauth.connect'] = 'Collegati a Stripe';
$lang['StripePayments.oauth.connect_test'] = 'Configuralo invece in modalità sandbox/test';
$lang['StripePayments.oauth.connect_text'] = 'Collega il tuo account Stripe per iniziare ad accettare pagamenti. Le tue credenziali vengono gestite automaticamente, quindi non è necessario copiare o aggiornare alcuna chiave API.';
$lang['StripePayments.oauth.connected'] = 'Collegato all\'account Stripe %1$s';
$lang['StripePayments.oauth.convert'] = 'Passa a Stripe Connect';
$lang['StripePayments.oauth.convert_restricted'] = 'Le chiavi con restrizioni non possono essere trasferite direttamente a Stripe Connect.';
$lang['StripePayments.oauth.convert_text'] = 'Passa a Stripe Connect per non dover più gestire le chiavi. Il tuo account e i metodi di pagamento salvati rimarranno invariati.';
$lang['StripePayments.oauth.disconnect'] = 'Disconnetti';
$lang['StripePayments.oauth.modal_cancel'] = 'Annulla';
$lang['StripePayments.oauth.modal_disconnect_text'] = 'Questa operazione revoca l\'accesso di Blesta al tuo account Stripe e lascia il gateway non configurato, pertanto non sarà possibile elaborare ulteriori pagamenti finché non verrà configurato nuovamente. I metodi di pagamento salvati dai tuoi clienti rimangono nel tuo account Stripe e funzioneranno nuovamente se ti ricollegherai allo stesso account.';
$lang['StripePayments.oauth.modal_disconnect_title'] = 'Disconnettiti da Stripe';
$lang['StripePayments.oauth.modal_reconnect_count'] = '%1$s I metodi di pagamento salvati funzionano solo con il conto corrente.';
$lang['StripePayments.oauth.modal_reconnect_count_one'] = 'È possibile utilizzare un solo metodo di pagamento salvato, associato al conto corrente corrente.';
$lang['StripePayments.oauth.modal_reconnect_submit'] = 'Vai a Stripe';
$lang['StripePayments.oauth.modal_reconnect_test'] = 'Utilizza la modalità di prova';
$lang['StripePayments.oauth.modal_reconnect_text'] = 'Scegli un account su Stripe. La connessione attuale rimane attiva fino al completamento dell\'operazione.';
$lang['StripePayments.oauth.modal_reconnect_title'] = 'Riconnetterti a Stripe';
$lang['StripePayments.oauth.modal_replace_count'] = '%1$s I metodi di pagamento salvati smetteranno di funzionare.';
$lang['StripePayments.oauth.modal_replace_count_one'] = 'Il metodo di pagamento salvato smetterà di funzionare.';
$lang['StripePayments.oauth.modal_replace_submit'] = 'Vai a Stripe';
$lang['StripePayments.oauth.modal_replace_text'] = 'Le tue chiavi API vengono sostituite da quelle dell\'account che autorizzi. I metodi di pagamento salvati rimangono associati all\'account attuale e non funzioneranno con quello nuovo.';
$lang['StripePayments.oauth.modal_replace_title'] = 'Utilizza un altro account Stripe';
$lang['StripePayments.oauth.pending'] = 'È in corso un\'autorizzazione Stripe.';
$lang['StripePayments.oauth.pending_cancel'] = 'Annulla';
$lang['StripePayments.oauth.pending_connected'] = 'È in corso un\'autorizzazione Stripe. La connessione attuale rimane attiva fino al completamento dell\'operazione.';
$lang['StripePayments.oauth.reconnect'] = 'Riconnettere';
$lang['StripePayments.oauth.recovery'] = 'Stripe non è connesso. Fai clic su "Connettiti a Stripe" per completare la configurazione. Riconnettendoti allo stesso account Stripe, verranno ripristinati i metodi di pagamento salvati dai tuoi clienti.';
$lang['StripePayments.oauth.replace'] = 'Utilizza un altro account';
$lang['StripePayments.oauth.revocation_pending'] = 'Non è stato possibile disconnettere l\'account Stripe precedentemente collegato %1$s. Riprova oppure rimuovilo dalla tua dashboard di Stripe.';
$lang['StripePayments.oauth.revocation_retry'] = 'Riprova';
$lang['StripePayments.oauth.use_api_keys'] = 'Utilizza invece le chiavi API';
$lang['StripePayments.publishable_key'] = 'Chiave API pubblicabile';
$lang['StripePayments.request_three_d_secure'] = 'Flusso di autenticazione 3D Secure';
$lang['StripePayments.request_three_d_secure_automatic'] = 'Consentire a Stripe di determinare quando presentare una sfida 3D Secure';
$lang['StripePayments.request_three_d_secure_challenge'] = 'Presentare la sfida 3D Secure ogni volta che un cliente salva un metodo di pagamento o elabora un metodo di pagamento (memorizzato o non memorizzato).';
$lang['StripePayments.request_three_d_secure_frictionless'] = 'Presentare la sfida 3D Secure ogni volta che un cliente salva un metodo di pagamento o elabora un metodo di pagamento non memorizzato.';
$lang['StripePayments.request_three_d_secure_note'] = 'Se siete utenti di Stripe con sede in India, prima di salvare una nuova carta con Stripe dovete sempre eseguire l\'autenticazione 3D Secure (3DS).';
$lang['StripePayments.secret_key'] = 'Chiave segreta API';
$lang['StripePayments.text_accounts_remaining'] = 'Conti rimanenti: %1$s';
$lang['StripePayments.text_legacy_ach_accounts'] = 'Questi conti continuano a essere addebitati normalmente e non richiedono alcun intervento immediato. Non è possibile convertirli automaticamente perché Stripe non consente di salvare nuovamente un conto bancario già registrato per conto di un cliente. Per trasferire un cliente all\'integrazione attuale, chiedigli di rimuovere il conto bancario e di aggiungerlo nuovamente.';
$lang['StripePayments.text_migrate_accounts'] = 'È possibile migrare automaticamente i conti di pagamento archiviati fuori sede dal vecchio gateway Stripe a questo gateway Stripe Payments. I conti non archiviati fuori sede devono essere migrati creando manualmente nuovi conti di pagamento. Per evitare timeout, le migrazioni saranno eseguite in lotti di %1$s. Eseguire questa operazione il numero di volte necessario per migrare tutti i conti di pagamento.';
$lang['StripePayments.tooltip_india_mandate_max_amount'] = 'In base alle norme della RBI, gli addebiti ricorrenti (fuori sessione) su carte indiane di importo superiore a tale cifra richiederanno al cliente di autenticare separatamente il pagamento.';
$lang['StripePayments.tooltip_publishable_key'] = 'La chiave API pubblicabile è specifica per la modalità live o test. Assicuratevi di utilizzare la chiave corretta.';
$lang['StripePayments.tooltip_secret_key'] = 'La chiave segreta API è specifica per la modalità live o test. Assicuratevi di utilizzare la chiave corretta.';
$lang['StripePayments.warning_legacy_ach_accounts'] = '%1$s I conti bancari sono ancora memorizzati tramite un\'integrazione che Stripe ha dichiarato obsoleta.';
$lang['StripePayments.warning_migrate_accounts'] = 'Non disinstallare il vecchio gateway Stripe prima di aver terminato di utilizzare questo strumento di migrazione. In questo modo lo strumento diventerà inaccessibile.';
$lang['StripePayments.webhook'] = 'Webhook di Stripe';
$lang['StripePayments.webhook_note'] = 'Si consiglia di configurare il seguente url come Webhook per gli eventi "payment_intent" e "charge" nel proprio account Stripe.';


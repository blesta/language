<?php
/**
 * Stripe Payments
 *
 * @package blesta
 * @subpackage blesta.language.ro_ro
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['StripePayments.!error.account_customer_mismatch'] = 'Acest cont bancar nu este asociat cu contul dumneavoastră și nu poate fi utilizat.';
$lang['StripePayments.!error.ach.invalid_account'] = 'Nu s-a găsit contul bancar al acestui client.';
$lang['StripePayments.!error.ach.unverified'] = 'Contul bancar nu a putut fi verificat. Vă rugăm să verificați sumele depuse și să încercați din nou.';
$lang['StripePayments.!error.auth'] = 'Poarta nu s-a putut autentifica.';
$lang['StripePayments.!error.bank_account_unverified'] = 'Trebuie să vă verificați contul bancar înainte de a-l putea utiliza pentru a efectua o plată.';
$lang['StripePayments.!error.india_mandate_max_amount.format'] = 'Vă rugăm să introduceți o sumă validă pentru suma maximă a plății recurente.';
$lang['StripePayments.!error.invalid_request_error'] = 'Poarta de plată a returnat o eroare la procesarea cererii.';
$lang['StripePayments.!error.oauth.account_check_failed'] = 'Nu s-a putut verifica contul căruia îi aparțin cheile tale API, așa că nu s-a schimbat nimic. Te rugăm să încerci din nou.';
$lang['StripePayments.!error.oauth.account_mismatch'] = 'Acesta nu este contul Stripe pe care îl utilizează cheile tale API, așa că nu s-a schimbat nimic. Pentru a trece la acesta, selectează opțiunea „Utilizează un alt cont”.';
$lang['StripePayments.!error.oauth.convert_no_key'] = 'Nu există chei API de la care să se poată face trecerea, așa că nu s-a schimbat nimic. Folosiți în schimb opțiunea „Conectare cu Stripe”.';
$lang['StripePayments.!error.oauth.extras_invalid'] = 'Solicitarea nu a fost recunoscută. Reîncarcă pagina și încearcă din nou.';
$lang['StripePayments.!error.oauth.key_unrecognized'] = 'Această cheie nu poate fi schimbată direct, așa că nu s-a modificat nimic. Alegeți în schimb opțiunea „Utilizați un alt cont”.';
$lang['StripePayments.!error.oauth.keys_stored'] = 'Această platformă utilizează chei API, așa că nu s-a schimbat nimic. Alegeți opțiunea „Treceți la Stripe Connect” sau „Utilizați un alt cont”.';
$lang['StripePayments.!error.oauth.mode_mismatch'] = 'Această autorizare nu corespunde modului cheilor tale API (live sau test), așa că nu s-a schimbat nimic.';
$lang['StripePayments.!error.payment_method_microdeposit_failed'] = 'Nu am putut efectua depuneri în acest cont bancar. Vă rugăm să verificați datele contului și să încercați din nou.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_attempts_exceeded'] = 'Ați depășit numărul maxim de încercări de verificare permise. Vă rugăm să ștergeți acest cont de plată și să îl adăugați din nou.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_timeout'] = 'Acest cont bancar nu a fost verificat în termenul permis. Vă rugăm să ștergeți acest cont de plată și să îl adăugați din nou.';
$lang['StripePayments.!error.publishable_key.empty'] = 'Vă rugăm să introduceți o cheie publicabilă.';
$lang['StripePayments.!error.secret_key.empty'] = 'Vă rugăm să introduceți o cheie secretă.';
$lang['StripePayments.!error.secret_key.valid'] = 'Nu se poate conecta la Stripe API folosind cheia secretă dată.';
$lang['StripePayments.!error.setup_intent_missing'] = 'Nu s-a găsit verificarea contului bancar. Vă rugăm să ștergeți acest cont de plată și să îl adăugați din nou.';
$lang['StripePayments.!error.verification_incomplete'] = 'Acest cont bancar nu a putut fi verificat. Vă rugăm să verificați datele introduse și să încercați din nou.';
$lang['StripePayments.ach_form.collect_button'] = 'Conectează contul bancar';
$lang['StripePayments.ach_form.collect_cancelled'] = 'Nu a fost conectat niciun cont bancar. Vă rugăm să încercați din nou.';
$lang['StripePayments.ach_form.collect_notice'] = 'Conectează-ți contul bancar pentru a autoriza plățile. Te poți autentifica în contul bancar pentru a-l conecta instantaneu sau poți introduce manual numărul contului și codul de rutare.';
$lang['StripePayments.ach_form.collect_requirements'] = 'Introduceți mai sus numele și adresa de facturare pentru a vă conecta un cont bancar.';
$lang['StripePayments.ach_form.confirm_failed'] = 'Acest cont bancar nu a putut fi autorizat. Vă rugăm să încercați să îl conectați din nou.';
$lang['StripePayments.ach_form.current_account'] = 'Cont bancar curent: %1$s care se termină cu %2$s';
$lang['StripePayments.ach_form.field_account_number'] = 'Număr de cont';
$lang['StripePayments.ach_form.field_first_deposit'] = 'Primul depozit';
$lang['StripePayments.ach_form.field_holder_type'] = 'Tipul de suport';
$lang['StripePayments.ach_form.field_holder_type_company'] = 'Compania';
$lang['StripePayments.ach_form.field_holder_type_individual'] = 'Individual';
$lang['StripePayments.ach_form.field_routing_number'] = 'Numărul de rutare';
$lang['StripePayments.ach_form.field_second_deposit'] = 'Al doilea depozit';
$lang['StripePayments.ach_form.field_type'] = 'Tipul de cont';
$lang['StripePayments.ach_form.legacy_notice'] = 'Acest cont bancar a fost salvat folosind o integrare mai veche, care nu mai este acceptată. Te rugăm să îți conectezi din nou contul bancar pentru a putea continua să efectuezi plăți prin intermediul acestuia.';
$lang['StripePayments.ach_form.mandate_accept'] = 'Accept și continui';
$lang['StripePayments.ach_form.mandate_authorization'] = 'Făcând clic pe „Accept și Continuă”, autorizați %1$s să debiteze contul bancar specificat mai sus cu orice sumă datorată pentru costurile rezultate din utilizarea serviciilor %1$s și/sau achiziționarea de produse de pe %1$s, în conformitate cu site-ul web %1$s și cu termenii și condițiile acestuia, până la revocarea acestei autorizații. Puteți modifica sau anula această autorizație în orice moment, prin trimiterea unei notificări la adresa %1$s, cu un preaviz de 30 (treizeci) de zile.';
$lang['StripePayments.ach_form.mandate_future_usage'] = 'Dacă utilizați serviciile %1$s sau achiziționați periodic produse suplimentare în conformitate cu termenii %1$s, autorizați %1$s să vă debiteze periodic contul bancar. Plățile care nu se încadrează în debitele periodice autorizate mai sus vor fi debitate numai după ce se obține autorizația dumneavoastră.';
$lang['StripePayments.ach_form.not_collected'] = 'Te rugăm să îți conectezi contul bancar și să accepți autorizarea înainte de a continua.';
$lang['StripePayments.ach_form.pending_microdeposits'] = 'Contul tău bancar a fost conectat. Îți vom transfera o mică sumă în cont în termen de 1-2 zile lucrătoare, pe care va trebui să o confirmi înainte ca contul să poată fi utilizat.';
$lang['StripePayments.ach_form.replace_button'] = 'Folosiți un alt cont bancar';
$lang['StripePayments.ach_form.verification_notice'] = 'Contul bancar înregistrat în prezent nu a fost verificat. Introducerea mai jos a datelor unui nou cont bancar îl va înlocui pe cel actual.';
$lang['StripePayments.ach_form.verified'] = 'Contul dvs. bancar a fost conectat și verificat.';
$lang['StripePayments.ach_form.working'] = 'Vă rugăm să așteptați...';
$lang['StripePayments.ach_verification_form.amounts_notice'] = 'Dacă banca ta afișează două depuneri de mică valoare în loc de un cod de verificare, lasă câmpul de mai sus necompletat și introdu mai jos sumele depunerilor, exprimate în cenți.';
$lang['StripePayments.ach_verification_form.field_descriptor_code'] = 'Cod de verificare';
$lang['StripePayments.ach_verification_form.field_first_deposit'] = 'Prima depunere';
$lang['StripePayments.ach_verification_form.field_second_deposit'] = 'A doua depunere';
$lang['StripePayments.ach_verification_form.notice'] = 'Am transferat o mică sumă în contul tău bancar. Introdu codul din extrasul de cont, format din 6 cifre, pentru a verifica contul.';
$lang['StripePayments.ach_verification_form.placeholder_descriptor_code'] = 'SM11AA';
$lang['StripePayments.ach_verification_form.tooltip_descriptor_code'] = 'Acest cod format din 6 caractere începe cu SM și apare în descrierea unei depuneri de 0,01 $ pe extrasul tău de cont.';
$lang['StripePayments.charge_description'] = 'Taxa pentru %1$s';
$lang['StripePayments.charge_description_default'] = 'Taxă pentru o sumă specificată';
$lang['StripePayments.description'] = 'Folosește elementele Stripe și API-ul de cerere de plată pentru a gestiona automat 3D Secure și SCA pentru a trimite carduri de credit direct prin Stripe.';
$lang['StripePayments.heading_legacy_ach_accounts'] = 'Conturi bancare vechi';
$lang['StripePayments.heading_migrate_accounts'] = 'Migrarea conturilor de plată vechi';
$lang['StripePayments.india_mandate_max_amount'] = 'Suma maximă a taxelor recurente (India)';
$lang['StripePayments.india_mandate_max_amount_note'] = 'Necesar pentru a activa debitări recurente automate pentru cardurile emise în India. Aceasta este suma maximă care poate fi debitată de pe un astfel de card în cadrul oricărei tranzacții viitoare efectuate în afara sesiunii, în moneda respectivă. Lăsați câmpul necompletat pentru a permite salvarea cardurilor indiene fără înregistrarea pentru debitări recurente automate.';
$lang['StripePayments.migrate_accounts'] = 'Migrarea conturilor';
$lang['StripePayments.name'] = 'Stripe Payments';
$lang['StripePayments.oauth.api_keys'] = 'Utilizarea cheilor API';
$lang['StripePayments.oauth.badge_live'] = 'În direct';
$lang['StripePayments.oauth.badge_test'] = 'Test';
$lang['StripePayments.oauth.connect'] = 'Conectează-te la Stripe';
$lang['StripePayments.oauth.connect_test'] = 'Configurați-l în modul sandbox/test în schimb';
$lang['StripePayments.oauth.connect_text'] = 'Conectează-ți contul Stripe pentru a începe să accepți plăți. Datele tale de autentificare sunt gestionate automat, așa că nu este nevoie să copiezi sau să schimbi cheile API.';
$lang['StripePayments.oauth.connected'] = 'Conectat la contul Stripe %1$s';
$lang['StripePayments.oauth.convert'] = 'Treceți la Stripe Connect';
$lang['StripePayments.oauth.convert_restricted'] = 'Cheile cu acces restricționat nu pot fi transferate direct către Stripe Connect.';
$lang['StripePayments.oauth.convert_text'] = 'Treceți la Stripe Connect pentru a nu mai gestiona cheile. Contul dvs. și metodele de plată salvate vor fi păstrate.';
$lang['StripePayments.oauth.disconnect'] = 'Deconectare';
$lang['StripePayments.oauth.modal_cancel'] = 'Anulează';
$lang['StripePayments.oauth.modal_disconnect_text'] = 'Această acțiune anulează accesul lui Blesta la contul tău Stripe și lasă gateway-ul neconfigurat, astfel încât nu se vor mai putea procesa plăți până când acesta nu va fi configurat din nou. Metodele de plată salvate ale clienților tăi rămân în contul tău Stripe și vor funcționa din nou dacă te reconectezi la același cont.';
$lang['StripePayments.oauth.modal_disconnect_title'] = 'Deconectare de la Stripe';
$lang['StripePayments.oauth.modal_reconnect_count'] = '%1$s metodele de plată salvate funcționează numai cu contul curent.';
$lang['StripePayments.oauth.modal_reconnect_count_one'] = 'O singură metodă de plată salvată funcționează doar cu contul curent.';
$lang['StripePayments.oauth.modal_reconnect_submit'] = 'Continuă către Stripe';
$lang['StripePayments.oauth.modal_reconnect_test'] = 'Utilizați modul de testare';
$lang['StripePayments.oauth.modal_reconnect_text'] = 'Alegeți un cont pe Stripe. Conexiunea actuală va rămâne activă până când veți finaliza operațiunea.';
$lang['StripePayments.oauth.modal_reconnect_title'] = 'Reconectează-te la Stripe';
$lang['StripePayments.oauth.modal_replace_count'] = '%1$s metodele de plată salvate nu vor mai funcționa.';
$lang['StripePayments.oauth.modal_replace_count_one'] = 'O metodă de plată salvată nu va mai funcționa.';
$lang['StripePayments.oauth.modal_replace_submit'] = 'Continuă către Stripe';
$lang['StripePayments.oauth.modal_replace_text'] = 'Cheile API vor fi înlocuite cu cele ale contului pe care îl autorizați. Metodele de plată salvate rămân asociate contului actual și nu vor funcționa cu cel nou.';
$lang['StripePayments.oauth.modal_replace_title'] = 'Folosiți un alt cont Stripe';
$lang['StripePayments.oauth.pending'] = 'Este în curs o autorizare prin Stripe.';
$lang['StripePayments.oauth.pending_cancel'] = 'Anulează';
$lang['StripePayments.oauth.pending_connected'] = 'Este în curs o autorizare Stripe. Conexiunea actuală va rămâne activă până la finalizarea acesteia.';
$lang['StripePayments.oauth.reconnect'] = 'Reconectare';
$lang['StripePayments.oauth.recovery'] = 'Stripe este deconectat. Fă clic pe „Conectează-te la Stripe” pentru a finaliza configurarea. Reconectarea la același cont Stripe va restabili metodele de plată salvate ale clienților tăi.';
$lang['StripePayments.oauth.replace'] = 'Folosește un alt cont';
$lang['StripePayments.oauth.revocation_pending'] = 'Nu s-a putut deconecta contul Stripe conectat anterior %1$s. Încercați din nou sau eliminați-l din panoul de control Stripe.';
$lang['StripePayments.oauth.revocation_retry'] = 'Reîncearcă';
$lang['StripePayments.oauth.use_api_keys'] = 'Folosiți în schimb cheile API';
$lang['StripePayments.publishable_key'] = 'Cheia API publicabilă';
$lang['StripePayments.request_three_d_secure'] = 'Fluxul de autentificare 3D Secure';
$lang['StripePayments.request_three_d_secure_automatic'] = 'Permiteți-i lui Stripe să determine când să prezinte o provocare 3D Secure';
$lang['StripePayments.request_three_d_secure_challenge'] = 'Prezentați provocarea 3D Secure ori de câte ori un client salvează o metodă de plată sau procesează o metodă de plată (stocată sau nestocată)';
$lang['StripePayments.request_three_d_secure_frictionless'] = 'Prezentați provocarea 3D Secure ori de câte ori un client salvează o metodă de plată sau procesează o metodă de plată nesalvată';
$lang['StripePayments.request_three_d_secure_note'] = 'Dacă sunteți un utilizator Stripe cu sediul în India, înainte de a salva un card nou cu Stripe trebuie să efectuați întotdeauna autentificarea 3D Secure (3DS).';
$lang['StripePayments.secret_key'] = 'Cheia secretă API';
$lang['StripePayments.text_accounts_remaining'] = 'Conturi rămase: %1$s';
$lang['StripePayments.text_legacy_ach_accounts'] = 'Aceste conturi continuă să fie debitate în mod normal și nu necesită nicio acțiune imediată. Ele nu pot fi convertite automat, deoarece Stripe nu permite reînregistrarea unui cont bancar salvat în numele unui client. Pentru a trece un client la integrarea actuală, rugați-l să elimine contul bancar și să îl adauge din nou.';
$lang['StripePayments.text_migrate_accounts'] = 'Puteți migra automat conturile de plată stocate în afara site-ului de către vechiul gateway Stripe către acest gateway Stripe Payments. Conturile care nu sunt stocate în afara site-ului trebuie migrate prin crearea manuală de noi conturi de plată. Pentru a preveni timeout-urile, migrările se vor face în loturi de %1$s. Rulați această operațiune de câte ori este necesar pentru a migra toate conturile de plată.';
$lang['StripePayments.tooltip_india_mandate_max_amount'] = 'Conform reglementărilor RBI, în cazul plăților recurente (în afara sesiunilor de tranzacționare) efectuate cu carduri indiene care depășesc această sumă, clientul va trebui să autentifice separat plata.';
$lang['StripePayments.tooltip_publishable_key'] = 'Cheia API publicabilă este specifică fie pentru modul live, fie pentru cel de testare. Asigurați-vă că folosiți cheia corectă.';
$lang['StripePayments.tooltip_secret_key'] = 'Cheia secretă API este specifică fie pentru modul live, fie pentru cel de testare. Asigurați-vă că folosiți cheia corectă.';
$lang['StripePayments.warning_legacy_ach_accounts'] = '%1$s contul (conturile) bancar(e) sunt încă stocate folosind o integrare pe care Stripe a declarat-o învechită.';
$lang['StripePayments.warning_migrate_accounts'] = 'Nu dezinstalați vechea poartă Stripe până când nu terminați de utilizat acest instrument de migrare. Dacă faceți acest lucru, instrumentul va deveni inaccesibil.';
$lang['StripePayments.webhook'] = 'Stripe Webhook';
$lang['StripePayments.webhook_note'] = 'Se recomandă să configurați următoarea adresă URL ca Webhook pentru evenimentele "payment_intent" și "charge" din contul dumneavoastră Stripe.';


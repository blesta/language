<?php
/**
 * Stripe Payments
 *
 * @package blesta
 * @subpackage blesta.language.nl_nl
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['StripePayments.!error.account_customer_mismatch'] = 'Deze bankrekening is niet gekoppeld aan uw account en kan niet worden gebruikt.';
$lang['StripePayments.!error.ach.invalid_account'] = 'De bankrekening van deze klant kon niet worden gevonden.';
$lang['StripePayments.!error.ach.unverified'] = 'De bankrekening kon niet worden geverifieerd. Controleer de stortingsbedragen en probeer het opnieuw.';
$lang['StripePayments.!error.auth'] = 'De gateway kon zich niet authentiseren.';
$lang['StripePayments.!error.bank_account_unverified'] = 'Je moet je bankrekening verifiëren voordat je deze kunt gebruiken om een betaling te doen.';
$lang['StripePayments.!error.india_mandate_max_amount.format'] = 'Voer een geldig bedrag in voor de maximale periodieke afschrijving.';
$lang['StripePayments.!error.invalid_request_error'] = 'De betalingsgateway heeft een fout geretourneerd bij het verwerken van de aanvraag.';
$lang['StripePayments.!error.oauth.account_check_failed'] = 'Het account waartoe je API-sleutels behoren, kon niet worden geverifieerd, dus er is niets gewijzigd. Probeer het nog eens.';
$lang['StripePayments.!error.oauth.account_mismatch'] = 'Dat is niet het Stripe-account dat je API-sleutels gebruiken, dus er is niets veranderd. Om naar dat account over te schakelen, kies je ‘Een ander account gebruiken’.';
$lang['StripePayments.!error.oauth.convert_no_key'] = 'Er zijn geen API-sleutels om tussen te wisselen, dus er is niets veranderd. Gebruik in plaats daarvan ‘Connect with Stripe’.';
$lang['StripePayments.!error.oauth.extras_invalid'] = 'Verzoek niet herkend. Laad de pagina opnieuw en probeer het nog eens.';
$lang['StripePayments.!error.oauth.key_unrecognized'] = 'Deze sleutel kan niet ter plekke worden verwisseld, dus er is niets veranderd. Kies in plaats daarvan voor ‘Een ander account gebruiken’.';
$lang['StripePayments.!error.oauth.keys_stored'] = 'Deze gateway maakt gebruik van API-sleutels, dus er is niets veranderd. Kies ‘Overschakelen naar Stripe Connect’ of ‘Een ander account gebruiken’.';
$lang['StripePayments.!error.oauth.mode_mismatch'] = 'Die autorisatie komt niet overeen met de modus van je API-sleutels (live of test), dus er is niets veranderd.';
$lang['StripePayments.!error.payment_method_microdeposit_failed'] = 'We konden geen stortingen naar deze bankrekening uitvoeren. Controleer de rekeninggegevens en probeer het nog eens.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_attempts_exceeded'] = 'Je hebt het toegestane aantal verificatiepogingen overschreden. Verwijder deze betaalrekening en voeg deze opnieuw toe.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_timeout'] = 'Deze bankrekening is niet binnen de toegestane termijn geverifieerd. Verwijder deze betaalrekening en voeg deze opnieuw toe.';
$lang['StripePayments.!error.publishable_key.empty'] = 'Voer een publiceerbare sleutel in.';
$lang['StripePayments.!error.secret_key.empty'] = 'Voer een geheime sleutel in.';
$lang['StripePayments.!error.secret_key.valid'] = 'Kan geen verbinding maken met de Stripe API met de opgegeven geheime sleutel.';
$lang['StripePayments.!error.setup_intent_missing'] = 'De verificatie van de bankrekening kon niet worden gevonden. Verwijder deze betaalrekening en voeg deze opnieuw toe.';
$lang['StripePayments.!error.verification_incomplete'] = 'Deze bankrekening kon niet worden geverifieerd. Controleer de gegevens die u hebt ingevoerd en probeer het opnieuw.';
$lang['StripePayments.ach_form.collect_button'] = 'Bankrekening koppelen';
$lang['StripePayments.ach_form.collect_cancelled'] = 'Er is geen bankrekening gekoppeld. Probeer het nog eens.';
$lang['StripePayments.ach_form.collect_notice'] = 'Koppel je bankrekening om betalingen te autoriseren. Je kunt inloggen bij je bank om de koppeling direct tot stand te brengen, of je rekeningnummer en routingnummer handmatig invoeren.';
$lang['StripePayments.ach_form.collect_requirements'] = 'Vul hierboven je naam en factuuradres in om een bankrekening te koppelen.';
$lang['StripePayments.ach_form.confirm_failed'] = 'Deze bankrekening kon niet worden geautoriseerd. Probeer deze opnieuw te koppelen.';
$lang['StripePayments.ach_form.current_account'] = 'Huidige bankrekening: %1$s eindigend op %2$s';
$lang['StripePayments.ach_form.field_account_number'] = 'Rekeningnummer';
$lang['StripePayments.ach_form.field_first_deposit'] = 'Eerste storting';
$lang['StripePayments.ach_form.field_holder_type'] = 'Type houder';
$lang['StripePayments.ach_form.field_holder_type_company'] = 'Bedrijf';
$lang['StripePayments.ach_form.field_holder_type_individual'] = 'Individueel';
$lang['StripePayments.ach_form.field_routing_number'] = 'Routing Nummer';
$lang['StripePayments.ach_form.field_second_deposit'] = 'Tweede storting';
$lang['StripePayments.ach_form.field_type'] = 'Type rekening';
$lang['StripePayments.ach_form.legacy_notice'] = 'Deze bankrekening is opgeslagen via een oudere integratie die niet langer wordt ondersteund. Koppel je bankrekening opnieuw om ermee te kunnen blijven betalen.';
$lang['StripePayments.ach_form.mandate_accept'] = 'Accepteren en doorgaan';
$lang['StripePayments.ach_form.mandate_authorization'] = 'Door op ‘Accepteren en doorgaan’ te klikken, machtigt u %1$s om het hierboven vermelde bankrekeningnummer te debiteren voor alle verschuldigde bedragen die voortvloeien uit uw gebruik van de diensten van %1$s en/of de aankoop van producten via %1$s, overeenkomstig de voorwaarden van de website %1$s, totdat deze machtiging wordt ingetrokken. U kunt deze machtiging te allen tijde wijzigen of intrekken door dit 30 (dertig) dagen van tevoren te melden aan %1$s.';
$lang['StripePayments.ach_form.mandate_future_usage'] = 'Als u %1$s diensten gebruikt of periodiek aanvullende producten koopt volgens de voorwaarden van %1$s, machtigt u %1$s om uw bankrekening periodiek te debiteren. Betalingen die buiten de hierboven geautoriseerde periodieke afschrijvingen vallen, worden alleen na uw toestemming afgeschreven.';
$lang['StripePayments.ach_form.not_collected'] = 'Koppel uw bankrekening en accepteer de machtiging voordat u verdergaat.';
$lang['StripePayments.ach_form.pending_microdeposits'] = 'Uw bankrekening is gekoppeld. Binnen 1 à 2 werkdagen sturen we een klein bedrag naar deze rekening, dat u moet bevestigen voordat u de rekening kunt gebruiken.';
$lang['StripePayments.ach_form.replace_button'] = 'Gebruik een andere bankrekening';
$lang['StripePayments.ach_form.verification_notice'] = 'De momenteel geregistreerde bankrekening is nog niet geverifieerd. Als u hieronder nieuwe bankgegevens invoert, worden deze in de plaats van de huidige gegevens geplaatst.';
$lang['StripePayments.ach_form.verified'] = 'Uw bankrekening is gekoppeld en geverifieerd.';
$lang['StripePayments.ach_form.working'] = 'Even geduld a.u.b...';
$lang['StripePayments.ach_verification_form.amounts_notice'] = 'Als je bank twee kleine stortingen weergeeft in plaats van een verificatiecode, laat het bovenstaande veld dan leeg en vul hieronder de stortingsbedragen in centen in.';
$lang['StripePayments.ach_verification_form.field_descriptor_code'] = 'Verificatiecode';
$lang['StripePayments.ach_verification_form.field_first_deposit'] = 'Eerste storting';
$lang['StripePayments.ach_verification_form.field_second_deposit'] = 'Tweede storting';
$lang['StripePayments.ach_verification_form.notice'] = 'We hebben een klein bedrag op je bankrekening gestort. Voer de 6-cijferige code van je bankafschrift in om de rekening te verifiëren.';
$lang['StripePayments.ach_verification_form.placeholder_descriptor_code'] = 'SM11AA';
$lang['StripePayments.ach_verification_form.tooltip_descriptor_code'] = 'Deze code van 6 tekens begint met SM en staat vermeld in de omschrijving van een storting van $0,01 op uw afschrift.';
$lang['StripePayments.charge_description'] = 'Kosten voor %1$s';
$lang['StripePayments.charge_description_default'] = 'Kosten voor gespecificeerd bedrag';
$lang['StripePayments.description'] = 'Gebruikt Stripe Elements en de Payment Request API om automatisch 3D Secure en SCA af te handelen om creditcards rechtstreeks via Stripe te versturen.';
$lang['StripePayments.heading_legacy_ach_accounts'] = 'Oude bankrekeningen';
$lang['StripePayments.heading_migrate_accounts'] = 'Oude betaalrekeningen migreren';
$lang['StripePayments.india_mandate_max_amount'] = 'Maximaal bedrag aan terugkerende kosten (India)';
$lang['StripePayments.india_mandate_max_amount_note'] = 'Vereist om automatische terugkerende afschrijvingen in te schakelen voor kaarten die in India zijn uitgegeven. Dit is het maximumbedrag dat in de toekomst bij elke afzonderlijke betaling buiten de sessie om van een dergelijke kaart mag worden afgeschreven, in de valuta waarin de transactie wordt verwerkt. Laat dit veld leeg om toe te staan dat Indiase kaarten worden opgeslagen zonder dat er een registratie voor automatische terugkerende afschrijvingen plaatsvindt.';
$lang['StripePayments.migrate_accounts'] = 'Accounts migreren';
$lang['StripePayments.name'] = 'Stripe Betalingen';
$lang['StripePayments.oauth.api_keys'] = 'API-sleutels gebruiken';
$lang['StripePayments.oauth.badge_live'] = 'Live';
$lang['StripePayments.oauth.badge_test'] = 'Test';
$lang['StripePayments.oauth.connect'] = 'Maak verbinding met Stripe';
$lang['StripePayments.oauth.connect_test'] = 'Stel het in plaats daarvan in de sandbox-/testmodus in';
$lang['StripePayments.oauth.connect_text'] = 'Koppel je Stripe-account om betalingen te kunnen accepteren. Je inloggegevens worden automatisch beheerd, dus je hoeft geen API-sleutels te kopiëren of te vernieuwen.';
$lang['StripePayments.oauth.connected'] = 'Gekoppeld aan Stripe-account %1$s';
$lang['StripePayments.oauth.convert'] = 'Overstappen naar Stripe Connect';
$lang['StripePayments.oauth.convert_restricted'] = 'Beperkte sleutels kunnen niet direct worden omgezet naar Stripe Connect.';
$lang['StripePayments.oauth.convert_text'] = 'Stap over naar Stripe Connect om niet langer sleutels te hoeven beheren. Je account en opgeslagen betaalmethoden blijven behouden.';
$lang['StripePayments.oauth.disconnect'] = 'Verbinding verbreken';
$lang['StripePayments.oauth.modal_cancel'] = 'Annuleren';
$lang['StripePayments.oauth.modal_disconnect_text'] = 'Hierdoor wordt de toegang van Blesta tot je Stripe-account ingetrokken en blijft de betalingsgateway niet geconfigureerd, waardoor er geen betalingen meer kunnen worden verwerkt totdat deze opnieuw is ingesteld. De opgeslagen betaalmethoden van je klanten blijven in je Stripe-account staan en werken weer zodra je opnieuw verbinding maakt met hetzelfde account.';
$lang['StripePayments.oauth.modal_disconnect_title'] = 'Ontkoppelen van Stripe';
$lang['StripePayments.oauth.modal_reconnect_count'] = '%1$s Opgeslagen betaalmethoden werken alleen bij de huidige rekening.';
$lang['StripePayments.oauth.modal_reconnect_count_one'] = 'Er kan slechts één opgeslagen betaalmethode worden gekoppeld aan de huidige rekening.';
$lang['StripePayments.oauth.modal_reconnect_submit'] = 'Ga verder naar Stripe';
$lang['StripePayments.oauth.modal_reconnect_test'] = 'Gebruik de testmodus';
$lang['StripePayments.oauth.modal_reconnect_text'] = 'Kies een account op Stripe. De huidige verbinding blijft actief totdat je klaar bent.';
$lang['StripePayments.oauth.modal_reconnect_title'] = 'Opnieuw verbinding maken met Stripe';
$lang['StripePayments.oauth.modal_replace_count'] = '%1$s Opgeslagen betaalmethoden zullen niet meer werken.';
$lang['StripePayments.oauth.modal_replace_count_one'] = '1 opgeslagen betaalmethode zal niet meer werken.';
$lang['StripePayments.oauth.modal_replace_submit'] = 'Ga verder naar Stripe';
$lang['StripePayments.oauth.modal_replace_text'] = 'Je API-sleutels worden vervangen door die van het account dat je autoriseert. Opgeslagen betaalmethoden blijven gekoppeld aan het huidige account en werken niet met het nieuwe account.';
$lang['StripePayments.oauth.modal_replace_title'] = 'Een ander Stripe-account gebruiken';
$lang['StripePayments.oauth.pending'] = 'Er wordt momenteel een Stripe-autorisatie uitgevoerd.';
$lang['StripePayments.oauth.pending_cancel'] = 'Annuleren';
$lang['StripePayments.oauth.pending_connected'] = 'Er wordt momenteel een Stripe-autorisatie uitgevoerd. De huidige verbinding blijft actief totdat dit proces is voltooid.';
$lang['StripePayments.oauth.reconnect'] = 'Opnieuw verbinden';
$lang['StripePayments.oauth.recovery'] = 'Stripe is niet meer gekoppeld. Klik op ‘Koppelen met Stripe’ om de installatie te voltooien. Als je opnieuw verbinding maakt met hetzelfde Stripe-account, worden de opgeslagen betaalmethoden van je klanten hersteld.';
$lang['StripePayments.oauth.replace'] = 'Gebruik een ander account';
$lang['StripePayments.oauth.revocation_pending'] = 'Het is niet gelukt om het eerder gekoppelde Stripe-account %1$s te ontkoppelen. Probeer het opnieuw of verwijder het uit je Stripe-dashboard.';
$lang['StripePayments.oauth.revocation_retry'] = 'Opnieuw proberen';
$lang['StripePayments.oauth.use_api_keys'] = 'Gebruik in plaats daarvan API-sleutels';
$lang['StripePayments.publishable_key'] = 'API publiceerbare sleutel';
$lang['StripePayments.request_three_d_secure'] = '3D Secure verificatiestroom';
$lang['StripePayments.request_three_d_secure_automatic'] = 'Stripe toestaan om te bepalen wanneer een 3D Secure uitdaging wordt aangeboden';
$lang['StripePayments.request_three_d_secure_challenge'] = '3D Secure uitdaging presenteren telkens wanneer een klant een betaalmethode opslaat of een betaalmethode verwerkt (opgeslagen of niet-opgeslagen)';
$lang['StripePayments.request_three_d_secure_frictionless'] = '3D Secure uitdaging presenteren wanneer een klant een betaalmethode opslaat of een niet-opgeslagen betaalmethode verwerkt';
$lang['StripePayments.request_three_d_secure_note'] = 'Als je een Stripe-gebruiker bent in India, moet je altijd 3D Secure (3DS)-authenticatie uitvoeren voordat je een nieuwe kaart opslaat bij Stripe.';
$lang['StripePayments.secret_key'] = 'API geheime sleutel';
$lang['StripePayments.text_accounts_remaining'] = 'Resterende rekeningen: %1$s';
$lang['StripePayments.text_legacy_ach_accounts'] = 'Deze rekeningen worden gewoon doorgeboekt en er hoeven geen onmiddellijke maatregelen te worden genomen. Ze kunnen niet automatisch worden omgezet, omdat Stripe niet toestaat dat een opgeslagen bankrekening namens een klant opnieuw wordt opgeslagen. Om een klant over te zetten naar de huidige integratie, vraag je hem of haar om de bankrekening te verwijderen en opnieuw toe te voegen.';
$lang['StripePayments.text_migrate_accounts'] = 'Je kunt betaalaccounts die offsite waren opgeslagen door de oude Stripe-gateway automatisch migreren naar deze Stripe Payments-gateway. Accounts die niet offsite zijn opgeslagen, moeten worden gemigreerd door handmatig nieuwe betaalaccounts aan te maken. Om time-outs te voorkomen worden migraties gedaan in batches van %1$s. Voer dit zo vaak uit als nodig is om alle betaalrekeningen te migreren.';
$lang['StripePayments.tooltip_india_mandate_max_amount'] = 'Volgens de voorschriften van de RBI moet de klant bij terugkerende (buiten de transactiesessie plaatsvindende) afschrijvingen op Indiase kaarten die dit bedrag overschrijden, de betaling afzonderlijk verifiëren.';
$lang['StripePayments.tooltip_publishable_key'] = 'Uw API publiceerbare sleutel is specifiek voor live of testmodus. Zorg ervoor dat u de juiste sleutel gebruikt.';
$lang['StripePayments.tooltip_secret_key'] = 'Je API geheime sleutel is specifiek voor live of testmodus. Zorg ervoor dat je de juiste sleutel gebruikt.';
$lang['StripePayments.warning_legacy_ach_accounts'] = '%1$s bankrekening(en) worden nog steeds opgeslagen via een integratie die Stripe niet langer ondersteunt.';
$lang['StripePayments.warning_migrate_accounts'] = 'Verwijder de oude Stripe-gateway niet voordat je klaar bent met deze migratietool. Hierdoor wordt de tool ontoegankelijk.';
$lang['StripePayments.webhook'] = 'Stripe Webhook';
$lang['StripePayments.webhook_note'] = 'Het wordt aanbevolen om de volgende url te configureren als een Webhook voor "payment_intent" en "charge" gebeurtenissen in je Stripe-account.';


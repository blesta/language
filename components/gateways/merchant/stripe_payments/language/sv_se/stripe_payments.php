<?php
/**
 * Stripe Payments
 *
 * @package blesta
 * @subpackage blesta.language.sv_se
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['StripePayments.!error.account_customer_mismatch'] = 'Detta bankkonto är inte kopplat till ditt konto och kan inte användas.';
$lang['StripePayments.!error.ach.invalid_account'] = 'Det gick inte att hitta något bankkonto för denna kund.';
$lang['StripePayments.!error.ach.unverified'] = 'Bankkontot kunde inte verifieras. Kontrollera insättningsbeloppen och försök igen.';
$lang['StripePayments.!error.auth'] = 'Gatewayen kunde inte autentisera.';
$lang['StripePayments.!error.bank_account_unverified'] = 'Du måste verifiera ditt bankkonto innan du kan använda det för att göra en betalning.';
$lang['StripePayments.!error.india_mandate_max_amount.format'] = 'Ange ett giltigt belopp för den högsta återkommande avgiften.';
$lang['StripePayments.!error.invalid_request_error'] = 'Betalningsgatewayen returnerade ett fel när begäran behandlades.';
$lang['StripePayments.!error.oauth.account_check_failed'] = 'Det gick inte att verifiera det konto som dina API-nycklar hör till, så ingenting har ändrats. Försök igen.';
$lang['StripePayments.!error.oauth.account_mismatch'] = 'Det är inte det Stripe-konto som dina API-nycklar använder, så ingenting har ändrats. För att byta till det kontot väljer du ”Använd ett annat konto”.';
$lang['StripePayments.!error.oauth.convert_no_key'] = 'Det finns inga API-nycklar att byta från, så ingenting har förändrats. Använd istället ”Connect with Stripe”.';
$lang['StripePayments.!error.oauth.extras_invalid'] = 'Begäran kändes inte igen. Ladda om sidan och försök igen.';
$lang['StripePayments.!error.oauth.key_unrecognized'] = 'Den här nyckeln går inte att byta ut på plats, så ingenting har ändrats. Välj istället ”Använd ett annat konto”.';
$lang['StripePayments.!error.oauth.keys_stored'] = 'Denna gateway använder API-nycklar, så ingenting har ändrats. Välj antingen ”Byt till Stripe Connect” eller ”Använd ett annat konto”.';
$lang['StripePayments.!error.oauth.mode_mismatch'] = 'Den behörigheten stämmer inte överens med läget för dina API-nycklar (produktions- eller testläge), så ingenting har ändrats.';
$lang['StripePayments.!error.payment_method_microdeposit_failed'] = 'Vi kunde inte överföra pengar till det här bankkontot. Kontrollera kontouppgifterna och försök igen.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_attempts_exceeded'] = 'Du har överskridit det tillåtna antalet verifieringsförsök. Ta bort detta betalningskonto och lägg till det igen.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_timeout'] = 'Detta bankkonto verifierades inte inom den tillåtna tiden. Ta bort detta betalningskonto och lägg till det igen.';
$lang['StripePayments.!error.publishable_key.empty'] = 'Ange en publicerbar nyckel.';
$lang['StripePayments.!error.secret_key.empty'] = 'Ange en hemlig nyckel.';
$lang['StripePayments.!error.secret_key.valid'] = 'Det gick inte att ansluta till Stripe API med den angivna hemliga nyckeln.';
$lang['StripePayments.!error.setup_intent_missing'] = 'Bankkontots verifiering kunde inte hittas. Ta bort detta betalningskonto och lägg till det igen.';
$lang['StripePayments.!error.verification_incomplete'] = 'Det gick inte att verifiera detta bankkonto. Kontrollera de uppgifter du har angett och försök igen.';
$lang['StripePayments.ach_form.collect_button'] = 'Anslut bankkonto';
$lang['StripePayments.ach_form.collect_cancelled'] = 'Inget bankkonto har kopplats till kontot. Försök igen.';
$lang['StripePayments.ach_form.collect_notice'] = 'Koppla ditt bankkonto för att godkänna betalningar. Du kan logga in på din bank för att koppla kontot direkt, eller ange ditt kontonummer och clearingnummer manuellt.';
$lang['StripePayments.ach_form.collect_requirements'] = 'Ange ditt namn och din faktureringsadress ovan för att koppla ett bankkonto.';
$lang['StripePayments.ach_form.confirm_failed'] = 'Det gick inte att godkänna detta bankkonto. Försök ansluta det igen.';
$lang['StripePayments.ach_form.current_account'] = 'Nuvarande bankkonto: %1$s som slutar på %2$s';
$lang['StripePayments.ach_form.field_account_number'] = 'Kontonummer';
$lang['StripePayments.ach_form.field_first_deposit'] = 'Första insättning';
$lang['StripePayments.ach_form.field_holder_type'] = 'Typ av hållare';
$lang['StripePayments.ach_form.field_holder_type_company'] = 'Företag';
$lang['StripePayments.ach_form.field_holder_type_individual'] = 'Individuell';
$lang['StripePayments.ach_form.field_routing_number'] = 'Routingnummer';
$lang['StripePayments.ach_form.field_second_deposit'] = 'Andra insättningen';
$lang['StripePayments.ach_form.field_type'] = 'Typ av konto';
$lang['StripePayments.ach_form.legacy_notice'] = 'Detta bankkonto har sparats med hjälp av en äldre integration som inte längre stöds. Anslut ditt bankkonto på nytt för att kunna fortsätta betala med det.';
$lang['StripePayments.ach_form.mandate_accept'] = 'Godkänn och fortsätt';
$lang['StripePayments.ach_form.mandate_authorization'] = 'Genom att klicka på ”Godkänn och fortsätt” ger du %1$s tillstånd att debitera det ovan angivna bankkontot för eventuella belopp som uppkommit till följd av din användning av tjänsterna på %1$s och/eller köp av produkter från %1$s, i enlighet med villkoren på webbplatsen %1$s, tills detta tillstånd återkallas. Du kan när som helst ändra eller återkalla detta tillstånd genom att meddela %1$s med 30 (trettio) dagars varsel.';
$lang['StripePayments.ach_form.mandate_future_usage'] = 'Om du använder %1$s tjänster eller köper ytterligare produkter regelbundet enligt %1$s villkor, godkänner du att %1$s debiterar ditt bankkonto regelbundet. Betalningar som faller utanför de regelbundna debiteringar som godkänts ovan debiteras först efter att ditt tillstånd har erhållits.';
$lang['StripePayments.ach_form.not_collected'] = 'Anslut ditt bankkonto och godkänn fullmakten innan du fortsätter.';
$lang['StripePayments.ach_form.pending_microdeposits'] = 'Ditt bankkonto har kopplats till tjänsten. Vi kommer att överföra en liten summa till kontot inom 1–2 arbetsdagar, och du måste bekräfta överföringen innan kontot kan användas.';
$lang['StripePayments.ach_form.replace_button'] = 'Använd ett annat bankkonto';
$lang['StripePayments.ach_form.verification_notice'] = 'Det bankkonto som för närvarande finns registrerat har inte verifierats. Om du anger nya bankkontouppgifter nedan kommer de att ersätta de befintliga.';
$lang['StripePayments.ach_form.verified'] = 'Ditt bankkonto har kopplats till tjänsten och verifierats.';
$lang['StripePayments.ach_form.working'] = 'Vänta ett ögonblick...';
$lang['StripePayments.ach_verification_form.amounts_notice'] = 'Om din bank visar två små insättningar istället för en verifieringskod, lämna fältet ovan tomt och ange insättningsbeloppen i cent nedan.';
$lang['StripePayments.ach_verification_form.field_descriptor_code'] = 'Verifieringskod';
$lang['StripePayments.ach_verification_form.field_first_deposit'] = 'Första insättningen';
$lang['StripePayments.ach_verification_form.field_second_deposit'] = 'Andra insättningen';
$lang['StripePayments.ach_verification_form.notice'] = 'Vi har överfört en liten insättning till ditt bankkonto. Ange den 6-siffriga koden från ditt kontoutdrag för att verifiera kontot.';
$lang['StripePayments.ach_verification_form.placeholder_descriptor_code'] = 'SM11AA';
$lang['StripePayments.ach_verification_form.tooltip_descriptor_code'] = 'Denna kod på 6 tecken börjar med SM och anges i beskrivningen av en insättning på 0,01 dollar på ditt kontoutdrag.';
$lang['StripePayments.charge_description'] = 'Avgift för %1$s';
$lang['StripePayments.charge_description_default'] = 'Avgift för specificerat belopp';
$lang['StripePayments.description'] = 'Använder Stripe Elements och Payment Request API för att automatiskt hantera 3D Secure och SCA för att skicka kreditkort direkt via Stripe';
$lang['StripePayments.heading_legacy_ach_accounts'] = 'Gamla bankkonton';
$lang['StripePayments.heading_migrate_accounts'] = 'Migrera gamla betalkonton';
$lang['StripePayments.india_mandate_max_amount'] = 'Högsta belopp för återkommande avgifter (Indien)';
$lang['StripePayments.india_mandate_max_amount_note'] = 'Krävs för att aktivera automatiska återkommande debiteringar för kort utfärdade i Indien. Detta är det högsta belopp som får debiteras ett sådant kort vid en enskild framtida betalning utanför sessionen, i den valuta som behandlas. Lämna fältet tomt för att tillåta att indiska kort sparas utan att registreras för automatiska återkommande debiteringar.';
$lang['StripePayments.migrate_accounts'] = 'Migrera konton';
$lang['StripePayments.name'] = 'Stripe Betalningar';
$lang['StripePayments.oauth.api_keys'] = 'Användning av API-nycklar';
$lang['StripePayments.oauth.badge_live'] = 'Live';
$lang['StripePayments.oauth.badge_test'] = 'Test';
$lang['StripePayments.oauth.connect'] = 'Anslut till Stripe';
$lang['StripePayments.oauth.connect_test'] = 'Konfigurera istället i sandlåda-/testläge';
$lang['StripePayments.oauth.connect_text'] = 'Anslut ditt Stripe-konto för att börja ta emot betalningar. Dina inloggningsuppgifter hanteras automatiskt, så du behöver varken kopiera eller byta ut några API-nycklar.';
$lang['StripePayments.oauth.connected'] = 'Ansluten till Stripe-kontot %1$s';
$lang['StripePayments.oauth.convert'] = 'Byt till Stripe Connect';
$lang['StripePayments.oauth.convert_restricted'] = 'Begränsade nycklar kan inte överföras direkt till Stripe Connect.';
$lang['StripePayments.oauth.convert_text'] = 'Byt till Stripe Connect så slipper du hantera nycklar. Ditt konto och dina sparade betalningsmetoder behålls.';
$lang['StripePayments.oauth.disconnect'] = 'Koppla från';
$lang['StripePayments.oauth.modal_cancel'] = 'Avbryt';
$lang['StripePayments.oauth.modal_disconnect_text'] = 'Detta återkallar Blestas åtkomst till ditt Stripe-konto och gör att betalningsgatewayen inte längre är konfigurerad, vilket innebär att inga ytterligare betalningar kan behandlas förrän den har konfigurerats på nytt. Dina kunders sparade betalningsmetoder finns kvar i ditt Stripe-konto och kommer att fungera igen om du återansluter till samma konto.';
$lang['StripePayments.oauth.modal_disconnect_title'] = 'Koppla bort från Stripe';
$lang['StripePayments.oauth.modal_reconnect_count'] = '%1$s Spara betalningsmetoder fungerar endast med det aktuella kontot.';
$lang['StripePayments.oauth.modal_reconnect_count_one'] = 'Endast 1 sparad betalningsmetod fungerar med det aktuella kontot.';
$lang['StripePayments.oauth.modal_reconnect_submit'] = 'Fortsätt till Stripe';
$lang['StripePayments.oauth.modal_reconnect_test'] = 'Använd testläge';
$lang['StripePayments.oauth.modal_reconnect_text'] = 'Välj ett konto på Stripe. Den nuvarande anslutningen förblir aktiv tills du är klar.';
$lang['StripePayments.oauth.modal_reconnect_title'] = 'Anslut till Stripe igen';
$lang['StripePayments.oauth.modal_replace_count'] = '%1$s De sparade betalningsmetoderna kommer inte längre att fungera.';
$lang['StripePayments.oauth.modal_replace_count_one'] = '1 sparad betalningsmetod kommer att sluta fungera.';
$lang['StripePayments.oauth.modal_replace_submit'] = 'Fortsätt till Stripe';
$lang['StripePayments.oauth.modal_replace_text'] = 'Dina API-nycklar ersätts av det konto som du godkänner. Sparade betalningsmetoder förblir kopplade till det nuvarande kontot och fungerar inte med det nya.';
$lang['StripePayments.oauth.modal_replace_title'] = 'Använd ett annat Stripe-konto';
$lang['StripePayments.oauth.pending'] = 'En Stripe-auktorisering pågår.';
$lang['StripePayments.oauth.pending_cancel'] = 'Avbryt';
$lang['StripePayments.oauth.pending_connected'] = 'En Stripe-auktorisering pågår. Den aktuella anslutningen förblir aktiv tills den är klar.';
$lang['StripePayments.oauth.reconnect'] = 'Anslut igen';
$lang['StripePayments.oauth.recovery'] = 'Stripe är frånkopplat. Klicka på ”Anslut till Stripe” för att slutföra inställningarna. Om du ansluter till samma Stripe-konto igen återställs dina kunders sparade betalningsmetoder.';
$lang['StripePayments.oauth.replace'] = 'Använd ett annat konto';
$lang['StripePayments.oauth.revocation_pending'] = 'Det gick inte att koppla bort det tidigare anslutna Stripe-kontot %1$s. Försök igen eller ta bort det från din Stripe-kontrollpanel.';
$lang['StripePayments.oauth.revocation_retry'] = 'Försök igen';
$lang['StripePayments.oauth.use_api_keys'] = 'Använd istället API-nycklar';
$lang['StripePayments.publishable_key'] = 'API-nyckel som kan publiceras';
$lang['StripePayments.request_three_d_secure'] = 'Flöde för 3D Secure-autentisering';
$lang['StripePayments.request_three_d_secure_automatic'] = 'Tillåt Stripe att avgöra när en 3D Secure-utmaning ska presenteras';
$lang['StripePayments.request_three_d_secure_challenge'] = 'Presentera 3D Secure-utmaning när en klient sparar en betalningsmetod eller bearbetar en betalningsmetod (lagrad eller ej lagrad)';
$lang['StripePayments.request_three_d_secure_frictionless'] = 'Presentera 3D Secure-utmaning när en klient sparar en betalningsmetod eller behandlar en icke lagrad betalningsmetod';
$lang['StripePayments.request_three_d_secure_note'] = 'Om du är en Stripe-användare baserad i Indien måste du alltid utföra 3D Secure-autentisering (3DS) innan du sparar ett nytt kort med Stripe.';
$lang['StripePayments.secret_key'] = 'Hemlig nyckel för API';
$lang['StripePayments.text_accounts_remaining'] = 'Kvarvarande konton: %1$s';
$lang['StripePayments.text_legacy_ach_accounts'] = 'Dessa konton debiteras som vanligt och kräver inga omedelbara åtgärder. De kan inte konverteras automatiskt eftersom Stripe inte tillåter att ett sparat bankkonto sparas på nytt å kundens vägnar. För att flytta en kund till den nuvarande integrationen, be kunden att ta bort bankkontot och lägga till det igen.';
$lang['StripePayments.text_migrate_accounts'] = 'Du kan automatiskt migrera betalkonton som lagrats offsite av den gamla Stripe-gatewayen över till denna Stripe Payments-gateway. Konton som inte lagras offsite måste migreras genom att manuellt skapa nya betalkonton. För att förhindra timeouts kommer migreringar att göras i satser om %1$s. Kör detta så många gånger som behövs för att migrera alla betalkonton.';
$lang['StripePayments.tooltip_india_mandate_max_amount'] = 'Enligt RBI:s föreskrifter måste kunden separat bekräfta betalningen vid återkommande (utanför sessionen) debiteringar på indiska kort som överstiger detta belopp.';
$lang['StripePayments.tooltip_publishable_key'] = 'Din API Publishable Key är specifik för antingen live- eller testläge. Se till att du använder rätt nyckel.';
$lang['StripePayments.tooltip_secret_key'] = 'Din hemliga API-nyckel är specifik för antingen live- eller testläge. Se till att du använder rätt nyckel.';
$lang['StripePayments.warning_legacy_ach_accounts'] = '%1$s Bankkontot/bankkontona lagras fortfarande med hjälp av en integration som Stripe har avvecklat.';
$lang['StripePayments.warning_migrate_accounts'] = 'Avinstallera inte den gamla Stripe-gatewayen förrän du är klar med det här migreringsverktyget. Om du gör det blir verktyget oåtkomligt.';
$lang['StripePayments.webhook'] = 'Stripe Webhook';
$lang['StripePayments.webhook_note'] = 'Vi rekommenderar att du konfigurerar följande webbadress som en Webhook för händelserna "payment_intent" och "charge" i ditt Stripe-konto.';


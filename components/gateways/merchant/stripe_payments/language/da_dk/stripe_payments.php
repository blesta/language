<?php
/**
 * Stripe Payments
 *
 * @package blesta
 * @subpackage blesta.language.da_dk
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['StripePayments.!error.account_customer_mismatch'] = 'Denne bankkonto er ikke knyttet til din konto og kan ikke bruges.';
$lang['StripePayments.!error.ach.invalid_account'] = 'Det var ikke muligt at finde en bankkonto for denne kunde.';
$lang['StripePayments.!error.ach.unverified'] = 'Bankkontoen kunne ikke bekræftes. Bekræft venligst indbetalingsbeløbene, og prøv igen.';
$lang['StripePayments.!error.auth'] = 'Gatewayen kunne ikke autentificere.';
$lang['StripePayments.!error.bank_account_unverified'] = 'Du skal verificere din bankkonto, før du kan bruge den til at foretage en betaling.';
$lang['StripePayments.!error.india_mandate_max_amount.format'] = 'Indtast venligst et gyldigt beløb for det maksimale tilbagevendende beløb.';
$lang['StripePayments.!error.invalid_request_error'] = 'Betalingsgatewayen returnerede en fejl, da den behandlede anmodningen.';
$lang['StripePayments.!error.oauth.account_check_failed'] = 'Det var ikke muligt at bekræfte den konto, som dine API-nøgler hører til, så der er ikke sket nogen ændringer. Prøv venligst igen.';
$lang['StripePayments.!error.oauth.account_mismatch'] = 'Det er ikke den Stripe-konto, som dine API-nøgler bruger, så der er ikke sket nogen ændringer. Hvis du vil skifte til den, skal du vælge »Brug en anden konto«.';
$lang['StripePayments.!error.oauth.convert_no_key'] = 'Der er ingen API-nøgler at skifte fra, så der er ikke sket nogen ændringer. Brug i stedet »Connect with Stripe«.';
$lang['StripePayments.!error.oauth.extras_invalid'] = 'Anmodningen blev ikke genkendt. Genindlæs siden, og prøv igen.';
$lang['StripePayments.!error.oauth.key_unrecognized'] = 'Denne nøgle kan ikke udskiftes på stedet, så der er ikke sket nogen ændringer. Vælg i stedet »Brug en anden konto«.';
$lang['StripePayments.!error.oauth.keys_stored'] = 'Denne gateway bruger API-nøgler, så der er ikke sket nogen ændringer. Vælg »Skift til Stripe Connect« eller »Brug en anden konto«.';
$lang['StripePayments.!error.oauth.mode_mismatch'] = 'Den pågældende godkendelse stemmer ikke overens med dine API-nøgles tilstand (live eller test), så der er ikke sket nogen ændringer.';
$lang['StripePayments.!error.payment_method_microdeposit_failed'] = 'Vi kunne ikke overføre penge til denne bankkonto. Kontroller venligst kontooplysningerne, og prøv igen.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_attempts_exceeded'] = 'Du har overskredet det tilladte antal bekræftelsesforsøg. Fjern venligst denne betalingskonto, og tilføj den igen.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_timeout'] = 'Denne bankkonto blev ikke bekræftet inden for den tilladte tidsfrist. Fjern venligst denne betalingskonto, og tilføj den igen.';
$lang['StripePayments.!error.publishable_key.empty'] = 'Indtast venligst en publicerbar nøgle.';
$lang['StripePayments.!error.secret_key.empty'] = 'Indtast venligst en hemmelig nøgle.';
$lang['StripePayments.!error.secret_key.valid'] = 'Kunne ikke oprette forbindelse til Stripe API med den angivne hemmelige nøgle.';
$lang['StripePayments.!error.setup_intent_missing'] = 'Det var ikke muligt at finde bekræftelsen på bankkontoen. Fjern venligst denne betalingskonto, og tilføj den igen.';
$lang['StripePayments.!error.verification_incomplete'] = 'Denne bankkonto kunne ikke bekræftes. Kontroller venligst de oplysninger, du har indtastet, og prøv igen.';
$lang['StripePayments.ach_form.collect_button'] = 'Tilknyt bankkonto';
$lang['StripePayments.ach_form.collect_cancelled'] = 'Der er ikke tilknyttet nogen bankkonto. Prøv venligst igen.';
$lang['StripePayments.ach_form.collect_notice'] = 'Tilknyt din bankkonto for at godkende betalinger. Du kan logge ind på din bank for at tilknytte den med det samme, eller indtaste dit kontonummer og bankkodenummer manuelt.';
$lang['StripePayments.ach_form.collect_requirements'] = 'Indtast dit navn og din faktureringsadresse ovenfor for at tilknytte en bankkonto.';
$lang['StripePayments.ach_form.confirm_failed'] = 'Denne bankkonto kunne ikke godkendes. Prøv venligst at oprette forbindelse til den igen.';
$lang['StripePayments.ach_form.current_account'] = 'Nuværende bankkonto: %1$s, der slutter på %2$s';
$lang['StripePayments.ach_form.field_account_number'] = 'Kontonummer';
$lang['StripePayments.ach_form.field_first_deposit'] = 'Første indbetaling';
$lang['StripePayments.ach_form.field_holder_type'] = 'Holder Type';
$lang['StripePayments.ach_form.field_holder_type_company'] = 'Virksomhed';
$lang['StripePayments.ach_form.field_holder_type_individual'] = 'Individuel';
$lang['StripePayments.ach_form.field_routing_number'] = 'Routing-nummer';
$lang['StripePayments.ach_form.field_second_deposit'] = 'Anden indbetaling';
$lang['StripePayments.ach_form.field_type'] = 'Kontotype';
$lang['StripePayments.ach_form.legacy_notice'] = 'Denne bankkonto blev gemt via en ældre integration, der ikke længere understøttes. Du skal tilknytte din bankkonto igen for at kunne fortsætte med at betale via den.';
$lang['StripePayments.ach_form.mandate_accept'] = 'Accepter og fortsæt';
$lang['StripePayments.ach_form.mandate_authorization'] = 'Ved at klikke på »Accepter og fortsæt« giver du %1$s tilladelse til at trække det skyldige beløb for omkostninger, der opstår som følge af din brug af tjenesterne på %1$s og/eller køb af produkter fra %1$s, fra den ovenfor angivne bankkonto i overensstemmelse med vilkårene på webstedet %1$s, indtil denne tilladelse tilbagekaldes. Du kan til enhver tid ændre eller tilbagekalde denne tilladelse ved at sende en meddelelse til %1$s med 30 (tredive) dages varsel.';
$lang['StripePayments.ach_form.mandate_future_usage'] = 'Hvis du bruger %1$s tjenester eller køber yderligere produkter med jævne mellemrum i henhold til %1$s vilkår, giver du %1$s tilladelse til at debitere din bankkonto med jævne mellemrum. Betalinger, der falder uden for de regelmæssige debiteringer, der er godkendt ovenfor, debiteres kun, når din tilladelse er opnået.';
$lang['StripePayments.ach_form.not_collected'] = 'Du bedes tilknytte din bankkonto og godkende fuldmagt, før du fortsætter.';
$lang['StripePayments.ach_form.pending_microdeposits'] = 'Din bankkonto er nu tilknyttet. Vi overfører et mindre beløb til den inden for 1–2 hverdage, som du skal bekræfte, før kontoen kan tages i brug.';
$lang['StripePayments.ach_form.replace_button'] = 'Brug en anden bankkonto';
$lang['StripePayments.ach_form.verification_notice'] = 'Den bankkonto, der i øjeblikket er registreret, er ikke blevet bekræftet. Hvis du indtaster nye bankkontooplysninger nedenfor, vil de erstatte de nuværende.';
$lang['StripePayments.ach_form.verified'] = 'Din bankkonto er blevet tilknyttet og bekræftet.';
$lang['StripePayments.ach_form.working'] = 'Vent venligst...';
$lang['StripePayments.ach_verification_form.amounts_notice'] = 'Hvis din bank viser to små indbetalinger i stedet for en bekræftelseskode, skal du lade feltet ovenfor stå tomt og indtaste indbetalingsbeløbene i cent nedenfor.';
$lang['StripePayments.ach_verification_form.field_descriptor_code'] = 'Bekræftelseskode';
$lang['StripePayments.ach_verification_form.field_first_deposit'] = 'Første indbetaling';
$lang['StripePayments.ach_verification_form.field_second_deposit'] = 'Andet indskud';
$lang['StripePayments.ach_verification_form.notice'] = 'Vi har overført et mindre beløb til din bankkonto. Indtast den 6-cifrede kode fra dit kontoudtog for at bekræfte kontoen.';
$lang['StripePayments.ach_verification_form.placeholder_descriptor_code'] = 'SM11AA';
$lang['StripePayments.ach_verification_form.tooltip_descriptor_code'] = 'Denne kode på 6 tegn begynder med SM og fremgår af beskrivelsen af en indbetaling på 0,01 $ på dit kontoudtog.';
$lang['StripePayments.charge_description'] = 'Gebyr for %1$s';
$lang['StripePayments.charge_description_default'] = 'Opkrævning for specificeret beløb';
$lang['StripePayments.description'] = 'Bruger Stripe Elements og Payment Request API til automatisk at håndtere 3D Secure og SCA til at sende kreditkort direkte gennem Stripe.';
$lang['StripePayments.heading_legacy_ach_accounts'] = 'Gamle bankkonti';
$lang['StripePayments.heading_migrate_accounts'] = 'Migrer gamle betalingskonti';
$lang['StripePayments.india_mandate_max_amount'] = 'Maksimalt beløb for tilbagevendende opkrævninger (Indien)';
$lang['StripePayments.india_mandate_max_amount_note'] = 'Dette er påkrævet for at aktivere automatiske tilbagevendende opkrævninger for kort udstedt i Indien. Dette er det maksimale beløb, der må opkræves på et sådant kort ved en enkelt fremtidig betaling uden for en session, i den valuta, der behandles. Lad feltet være tomt for at tillade, at indiske kort gemmes uden tilmelding til automatiske tilbagevendende opkrævninger.';
$lang['StripePayments.migrate_accounts'] = 'Migrer konti';
$lang['StripePayments.name'] = 'Stripe Payments';
$lang['StripePayments.oauth.api_keys'] = 'Brug af API-nøgler';
$lang['StripePayments.oauth.badge_live'] = 'Live';
$lang['StripePayments.oauth.badge_test'] = 'Test';
$lang['StripePayments.oauth.connect'] = 'Opret forbindelse til Stripe';
$lang['StripePayments.oauth.connect_test'] = 'Konfigurer i stedet i sandkasse-/testtilstand';
$lang['StripePayments.oauth.connect_text'] = 'Forbind din Stripe-konto for at begynde at modtage betalinger. Dine adgangsoplysninger administreres automatisk, så der er ingen API-nøgler, du skal kopiere eller udskifte.';
$lang['StripePayments.oauth.connected'] = 'Forbundet med Stripe-kontoen %1$s';
$lang['StripePayments.oauth.convert'] = 'Skift til Stripe Connect';
$lang['StripePayments.oauth.convert_restricted'] = 'Nøgler med begrænsninger kan ikke skiftes til Stripe Connect uden videre.';
$lang['StripePayments.oauth.convert_text'] = 'Skift til Stripe Connect, så du slipper for at administrere nøgler. Din konto og dine gemte betalingsmetoder bevares.';
$lang['StripePayments.oauth.disconnect'] = 'Afbryd forbindelsen';
$lang['StripePayments.oauth.modal_cancel'] = 'Annuller';
$lang['StripePayments.oauth.modal_disconnect_text'] = 'Dette ophæver Blestas adgang til din Stripe-konto og efterlader betalingsgatewayen ukonfigureret, så der ikke kan behandles yderligere betalinger, før den er konfigureret igen. Dine kunders gemte betalingsmetoder forbliver på din Stripe-konto og vil fungere igen, hvis du opretter forbindelse til den samme konto igen.';
$lang['StripePayments.oauth.modal_disconnect_title'] = 'Afmeld Stripe';
$lang['StripePayments.oauth.modal_reconnect_count'] = '%1$s Gemte betalingsmetoder fungerer kun med den aktuelle konto.';
$lang['StripePayments.oauth.modal_reconnect_count_one'] = 'Der kan kun gemmes én betalingsmetode, og den fungerer kun med den aktuelle konto.';
$lang['StripePayments.oauth.modal_reconnect_submit'] = 'Fortsæt til Stripe';
$lang['StripePayments.oauth.modal_reconnect_test'] = 'Brug testtilstand';
$lang['StripePayments.oauth.modal_reconnect_text'] = 'Vælg en konto på Stripe. Den nuværende forbindelse forbliver aktiv, indtil du er færdig.';
$lang['StripePayments.oauth.modal_reconnect_title'] = 'Opret forbindelse til Stripe igen';
$lang['StripePayments.oauth.modal_replace_count'] = '%1$s De gemte betalingsmetoder vil ikke længere fungere.';
$lang['StripePayments.oauth.modal_replace_count_one'] = '1 gemt betalingsmetode vil ikke længere fungere.';
$lang['StripePayments.oauth.modal_replace_submit'] = 'Fortsæt til Stripe';
$lang['StripePayments.oauth.modal_replace_text'] = 'Dine API-nøgler erstattes af den konto, du godkender. Gemte betalingsmetoder forbliver knyttet til den nuværende konto og vil ikke fungere med den nye.';
$lang['StripePayments.oauth.modal_replace_title'] = 'Brug en anden Stripe-konto';
$lang['StripePayments.oauth.pending'] = 'Der er en Stripe-godkendelse i gang.';
$lang['StripePayments.oauth.pending_cancel'] = 'Annuller';
$lang['StripePayments.oauth.pending_connected'] = 'Der er en Stripe-godkendelse i gang. Den nuværende forbindelse forbliver aktiv, indtil godkendelsen er afsluttet.';
$lang['StripePayments.oauth.reconnect'] = 'Opret forbindelse igen';
$lang['StripePayments.oauth.recovery'] = 'Stripe er afbrudt. Klik på »Opret forbindelse til Stripe« for at afslutte opsætningen. Når du opretter forbindelse til den samme Stripe-konto igen, gendannes dine kunders gemte betalingsmetoder.';
$lang['StripePayments.oauth.replace'] = 'Brug en anden konto';
$lang['StripePayments.oauth.revocation_pending'] = 'Det var ikke muligt at afbryde forbindelsen til den tidligere tilknyttede Stripe-konto %1$s. Prøv igen, eller fjern den fra dit Stripe-dashboard.';
$lang['StripePayments.oauth.revocation_retry'] = 'Prøv igen';
$lang['StripePayments.oauth.use_api_keys'] = 'Brug i stedet API-nøgler';
$lang['StripePayments.publishable_key'] = 'API-nøgle, der kan offentliggøres';
$lang['StripePayments.request_three_d_secure'] = '3D Secure-godkendelsesflow';
$lang['StripePayments.request_three_d_secure_automatic'] = 'Lad Stripe bestemme, hvornår der skal præsenteres en 3D Secure-udfordring';
$lang['StripePayments.request_three_d_secure_challenge'] = 'Præsenter 3D Secure-udfordring, når en klient gemmer en betalingsmetode eller behandler en betalingsmetode (gemt eller ikke-gemt).';
$lang['StripePayments.request_three_d_secure_frictionless'] = 'Præsenter 3D Secure-udfordring, når en klient gemmer en betalingsmetode eller behandler en ikke-gemt betalingsmetode';
$lang['StripePayments.request_three_d_secure_note'] = 'Hvis du er Stripe-bruger med base i Indien, skal du altid udføre 3D Secure (3DS)-godkendelse, før du gemmer et nyt kort hos Stripe.';
$lang['StripePayments.secret_key'] = 'Hemmelig API-nøgle';
$lang['StripePayments.text_accounts_remaining'] = 'Resterende konti: %1$s';
$lang['StripePayments.text_legacy_ach_accounts'] = 'Disse konti bliver fortsat debiteret som normalt, og der er ikke behov for øjeblikkelig handling. De kan ikke konverteres automatisk, da Stripe ikke tillader, at en gemt bankkonto gemmes på ny på vegne af en kunde. For at flytte en kunde over til den nuværende integration skal du bede vedkommende om at slette bankkontoen og tilføje den igen.';
$lang['StripePayments.text_migrate_accounts'] = 'Du kan automatisk migrere betalingskonti, der er gemt offsite af den gamle Stripe-gateway, over til denne Stripe Payments-gateway. Konti, der ikke er gemt offsite, skal migreres ved manuelt at oprette nye betalingskonti. For at forhindre timeouts vil migreringer blive udført i batches på %1$s. Kør dette så mange gange som nødvendigt for at migrere alle betalingskonti.';
$lang['StripePayments.tooltip_india_mandate_max_amount'] = 'I henhold til RBI’s regler kræver tilbagevendende (uden for åbningstiden) transaktioner på indiske kort, der overstiger dette beløb, at kunden separat godkender betalingen.';
$lang['StripePayments.tooltip_publishable_key'] = 'Din API Publishable Key er specifik for enten live- eller testtilstand. Vær sikker på, at du bruger den rigtige nøgle.';
$lang['StripePayments.tooltip_secret_key'] = 'Din hemmelige API-nøgle er specifik for enten live- eller testtilstand. Vær sikker på, at du bruger den rigtige nøgle.';
$lang['StripePayments.warning_legacy_ach_accounts'] = '%1$s Bankkonto(er) gemmes stadig ved hjælp af en integration, som Stripe har udfaset.';
$lang['StripePayments.warning_migrate_accounts'] = 'Du må ikke afinstallere den gamle Stripe-gateway, før du er færdig med at bruge dette migreringsværktøj. Hvis du gør det, bliver værktøjet utilgængeligt.';
$lang['StripePayments.webhook'] = 'Stripe Webhook';
$lang['StripePayments.webhook_note'] = 'Det anbefales at konfigurere følgende url som webhook for "payment_intent"- og "charge"-hændelser på din Stripe-konto.';


<?php
/**
 * Stripe Payments
 *
 * @package blesta
 * @subpackage blesta.language.fi_fi
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['StripePayments.!error.account_customer_mismatch'] = 'Tätä pankkitiliä ei ole liitetty tiliisi, eikä sitä voi käyttää.';
$lang['StripePayments.!error.ach.invalid_account'] = 'Tälle asiakkaalle ei löytynyt pankkitiliä.';
$lang['StripePayments.!error.ach.unverified'] = 'Pankkitiliä ei voitu vahvistaa. Tarkista talletussummat ja yritä uudelleen.';
$lang['StripePayments.!error.auth'] = 'Yhdyskäytävä ei pystynyt todentamaan käyttäjää.';
$lang['StripePayments.!error.bank_account_unverified'] = 'Sinun on vahvistettava pankkitilisi, ennen kuin voit käyttää sitä maksujen suorittamiseen.';
$lang['StripePayments.!error.india_mandate_max_amount.format'] = 'Syötä kelvollinen summa toistuvan veloituksen enimmäismääräksi.';
$lang['StripePayments.!error.invalid_request_error'] = 'Maksuportaali palautti virheen pyynnön käsittelyn yhteydessä.';
$lang['StripePayments.!error.oauth.account_check_failed'] = 'Tiliä, johon API-avaimesi kuuluvat, ei voitu vahvistaa, joten mitään ei tapahtunut. Yritä uudelleen.';
$lang['StripePayments.!error.oauth.account_mismatch'] = 'Se ei ole se Stripe-tili, jota API-avaimesi käyttävät, joten mikään ei ole muuttunut. Jos haluat siirtyä siihen, valitse ”Käytä toista tiliä”.';
$lang['StripePayments.!error.oauth.convert_no_key'] = 'API-avaimia, joista voisi vaihtaa, ei ole, joten mikään ei muuttunut. Käytä sen sijaan Connect with Stripe -toimintoa.';
$lang['StripePayments.!error.oauth.extras_invalid'] = 'Pyyntöä ei tunnistettu. Lataa sivu uudelleen ja yritä uudelleen.';
$lang['StripePayments.!error.oauth.key_unrecognized'] = 'Tätä avainta ei voi vaihtaa paikan päällä, joten mikään ei muuttunut. Valitse sen sijaan vaihtoehto ”Käytä toista tiliä”.';
$lang['StripePayments.!error.oauth.keys_stored'] = 'Tämä yhdyskäytävä käyttää API-avaimia, joten mikään ei ole muuttunut. Valitse ”Vaihda Stripe Connectiin” tai ”Käytä toista tiliä”.';
$lang['StripePayments.!error.oauth.mode_mismatch'] = 'Kyseinen valtuutus ei vastaa API-avainten käyttötilaa (tuotanto tai testi), joten mitään ei muuttunut.';
$lang['StripePayments.!error.payment_method_microdeposit_failed'] = 'Emme pystyneet suorittamaan talletusta tälle pankkitilille. Tarkista tilitiedot ja yritä uudelleen.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_attempts_exceeded'] = 'Olet ylittänyt sallitun vahvistusyritysten määrän. Poista tämä maksutili ja lisää se uudelleen.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_timeout'] = 'Tätä pankkitiliä ei vahvistettu sallitussa ajassa. Poista tämä maksutili ja lisää se uudelleen.';
$lang['StripePayments.!error.publishable_key.empty'] = 'Syötä julkaistava avain.';
$lang['StripePayments.!error.secret_key.empty'] = 'Syötä salainen avain.';
$lang['StripePayments.!error.secret_key.valid'] = 'Yhteyden muodostaminen Stripe-sovellusliittymään annetulla salaisella avaimella ei onnistu.';
$lang['StripePayments.!error.setup_intent_missing'] = 'Pankkitilin vahvistusta ei löytynyt. Poista tämä maksutili ja lisää se uudelleen.';
$lang['StripePayments.!error.verification_incomplete'] = 'Tätä pankkitiliä ei voitu vahvistaa. Tarkista antamasi tiedot ja yritä uudelleen.';
$lang['StripePayments.ach_form.collect_button'] = 'Liitä pankkitili';
$lang['StripePayments.ach_form.collect_cancelled'] = 'Pankkitiliä ei ole liitetty. Yritä uudelleen.';
$lang['StripePayments.ach_form.collect_notice'] = 'Yhdistä pankkitilisi maksujen hyväksymistä varten. Voit kirjautua pankkisi palveluun ja yhdistää tilisi heti tai syöttää tilinumerosi ja pankkitunnuksesi manuaalisesti.';
$lang['StripePayments.ach_form.collect_requirements'] = 'Syötä nimesi ja laskutusosoitteesi yllä, jotta voit liittää pankkitilin.';
$lang['StripePayments.ach_form.confirm_failed'] = 'Tätä pankkitiliä ei voitu vahvistaa. Yritä liittää se uudelleen.';
$lang['StripePayments.ach_form.current_account'] = 'Nykyinen pankkitili: %1$s, joka päättyy numeroihin %2$s';
$lang['StripePayments.ach_form.field_account_number'] = 'Tilinumero';
$lang['StripePayments.ach_form.field_first_deposit'] = 'Ensimmäinen talletus';
$lang['StripePayments.ach_form.field_holder_type'] = 'Kiinnitystyyppi';
$lang['StripePayments.ach_form.field_holder_type_company'] = 'Yritys';
$lang['StripePayments.ach_form.field_holder_type_individual'] = 'Yksityishenkilö';
$lang['StripePayments.ach_form.field_routing_number'] = 'Reititysnumero';
$lang['StripePayments.ach_form.field_second_deposit'] = 'Toinen talletus';
$lang['StripePayments.ach_form.field_type'] = 'Tilityyppi';
$lang['StripePayments.ach_form.legacy_notice'] = 'Tämä pankkitili on tallennettu vanhemman integraation avulla, jota ei enää tueta. Yhdistä pankkitilisi uudelleen, jotta voit jatkaa maksamista sen avulla.';
$lang['StripePayments.ach_form.mandate_accept'] = 'Hyväksy ja jatka';
$lang['StripePayments.ach_form.mandate_authorization'] = 'Napsauttamalla ”Hyväksy ja jatka” valtuutat %1$s:n veloittamaan yllä mainitulta pankkitililtä kaikki maksut, jotka aiheutuvat %1$s -palveluiden käytöstä ja/tai tuotteiden ostamisesta osoitteesta %1$s, %1$s -verkkosivuston ehtojen mukaisesti, kunnes tämä valtuutus peruutetaan. Voit muuttaa tai peruuttaa tämän valtuutuksen milloin tahansa ilmoittamalla siitä osoitteeseen %1$s 30 (kolmenkymmenen) päivän varoitusajalla.';
$lang['StripePayments.ach_form.mandate_future_usage'] = 'Jos käytät %1$s -palveluita tai ostat säännöllisesti lisätuotteita %1$s -sivuston ehtojen mukaisesti, valtuutat %1$s:n veloittamaan pankkitiliäsi säännöllisesti. Maksut, jotka eivät kuulu edellä mainittujen säännöllisten veloitusten piiriin, veloitetaan vasta sen jälkeen, kun sinulta on saatu siihen lupa.';
$lang['StripePayments.ach_form.not_collected'] = 'Yhdistä pankkitilisi ja hyväksy valtuutus ennen kuin jatkat.';
$lang['StripePayments.ach_form.pending_microdeposits'] = 'Pankkitilisi on liitetty palveluun. Lähetämme tilillesi pienen talletuksen 1–2 arkipäivän kuluessa, ja sinun on vahvistettava se, ennen kuin tiliä voi käyttää.';
$lang['StripePayments.ach_form.replace_button'] = 'Käytä toista pankkitiliä';
$lang['StripePayments.ach_form.verification_notice'] = 'Tällä hetkellä rekisterissä olevaa pankkitiliä ei ole vahvistettu. Kun syötät uudet pankkitilitiedot alla, ne korvaavat nykyiset tiedot.';
$lang['StripePayments.ach_form.verified'] = 'Pankkitilisi on liitetty ja vahvistettu.';
$lang['StripePayments.ach_form.working'] = 'Odota hetki...';
$lang['StripePayments.ach_verification_form.amounts_notice'] = 'Jos pankkisi näyttää kaksi pientä talletusta vahvistuskoodin sijaan, jätä yllä oleva kenttä tyhjäksi ja kirjoita talletussummat sentteinä alla olevaan kenttään.';
$lang['StripePayments.ach_verification_form.field_descriptor_code'] = 'Vahvistuskoodi';
$lang['StripePayments.ach_verification_form.field_first_deposit'] = 'Ensimmäinen talletus';
$lang['StripePayments.ach_verification_form.field_second_deposit'] = 'Toinen talletus';
$lang['StripePayments.ach_verification_form.notice'] = 'Olemme siirtäneet pienen summan tilillesi. Syötä tiliotteestasi löytyvä 6-numeroinen koodi tilin vahvistamiseksi.';
$lang['StripePayments.ach_verification_form.placeholder_descriptor_code'] = 'SM11AA';
$lang['StripePayments.ach_verification_form.tooltip_descriptor_code'] = 'Tämä kuusimerkkinen koodi alkaa kirjaimilla SM ja näkyy tiliotteessasi 0,01 dollarin talletuksen kuvauksessa.';
$lang['StripePayments.charge_description'] = 'Veloitus %1$s';
$lang['StripePayments.charge_description_default'] = 'Veloita määritelty summa';
$lang['StripePayments.description'] = 'Käyttää Stripe Elements -palvelua ja Payment Request API:ta 3D Secure- ja SCA-prosessien automaattiseen käsittelyyn, jotta luottokorttimaksut voidaan lähettää suoraan Stripen kautta';
$lang['StripePayments.heading_legacy_ach_accounts'] = 'Vanhat pankkitilit';
$lang['StripePayments.heading_migrate_accounts'] = 'Siirrä vanhat maksutilit';
$lang['StripePayments.india_mandate_max_amount'] = 'Toistuvien veloitusten enimmäismäärä (Intia)';
$lang['StripePayments.india_mandate_max_amount_note'] = 'Vaaditaan, jotta Intiassa myönnettyjen korttien automaattiset toistuvat veloitukset voidaan ottaa käyttöön. Tämä on suurin summa, joka voidaan veloittaa tällaiselta kortilta missä tahansa tulevassa istunnon ulkopuolisessa maksutapahtumassa käsiteltävänä olevassa valuutassa. Jätä kenttä tyhjäksi, jos haluat sallia intialaisten korttien tallentamisen ilman rekisteröitymistä automaattisiin toistuviin veloituksiin.';
$lang['StripePayments.migrate_accounts'] = 'Siirrä tilit';
$lang['StripePayments.name'] = 'Stripe Payments';
$lang['StripePayments.oauth.api_keys'] = 'API-avainten käyttö';
$lang['StripePayments.oauth.badge_live'] = 'Suora lähetys';
$lang['StripePayments.oauth.badge_test'] = 'Testi';
$lang['StripePayments.oauth.connect'] = 'Yhdistä Stripeen';
$lang['StripePayments.oauth.connect_test'] = 'Määritä sen sijaan hiekkalaatikko-/testitila';
$lang['StripePayments.oauth.connect_text'] = 'Yhdistä Stripe-tilisi, jotta voit alkaa vastaanottaa maksuja. Kirjautumistietojasi hallitaan automaattisesti, joten API-avaimia ei tarvitse kopioida tai vaihtaa.';
$lang['StripePayments.oauth.connected'] = 'Yhdistetty Stripe-tiliin %1$s';
$lang['StripePayments.oauth.convert'] = 'Siirry Stripe Connectiin';
$lang['StripePayments.oauth.convert_restricted'] = 'Rajoitettuja avaimia ei voi siirtää Stripe Connectiin suoraan.';
$lang['StripePayments.oauth.convert_text'] = 'Siirry Stripe Connectiin, niin sinun ei enää tarvitse hallinnoida avaimia. Tilisi ja tallennetut maksutavat säilyvät.';
$lang['StripePayments.oauth.disconnect'] = 'Katkaise yhteys';
$lang['StripePayments.oauth.modal_cancel'] = 'Peruuta';
$lang['StripePayments.oauth.modal_disconnect_text'] = 'Tämä peruuttaa Blestan käyttöoikeuden Stripe-tiliisi ja jättää maksuliikenneportaalin määrittämättömäksi, joten uusia maksuja ei voida käsitellä, ennen kuin se on määritetty uudelleen. Asiakkaidesi tallennetut maksutavat säilyvät Stripe-tililläsi ja toimivat jälleen, kun muodostat yhteyden samaan tiliin uudelleen.';
$lang['StripePayments.oauth.modal_disconnect_title'] = 'Irrota Stripe-yhteys';
$lang['StripePayments.oauth.modal_reconnect_count'] = '%1$s Tallennetut maksutavat toimivat vain nykyisen tilin yhteydessä.';
$lang['StripePayments.oauth.modal_reconnect_count_one'] = 'Vain yksi tallennettu maksutapa toimii nykyisen tilin yhteydessä.';
$lang['StripePayments.oauth.modal_reconnect_submit'] = 'Siirry Stripeen';
$lang['StripePayments.oauth.modal_reconnect_test'] = 'Käytä testitilaa';
$lang['StripePayments.oauth.modal_reconnect_text'] = 'Valitse tili Stripe-palvelusta. Nykyinen yhteys pysyy voimassa, kunnes olet valmis.';
$lang['StripePayments.oauth.modal_reconnect_title'] = 'Yhdistä Stripeen uudelleen';
$lang['StripePayments.oauth.modal_replace_count'] = '%1$s Tallennetut maksutavat lakkaavat toimimasta.';
$lang['StripePayments.oauth.modal_replace_count_one'] = '1 tallennettu maksutapa lakkaa toimimasta.';
$lang['StripePayments.oauth.modal_replace_submit'] = 'Siirry Stripeen';
$lang['StripePayments.oauth.modal_replace_text'] = 'API-avaimesi korvataan sen tilin avaimilla, jonka valtuutat. Tallennetut maksutavat säilyvät nykyisellä tilillä, eivätkä ne toimi uudella tilillä.';
$lang['StripePayments.oauth.modal_replace_title'] = 'Käytä toista Stripe-tiliä';
$lang['StripePayments.oauth.pending'] = 'Stripe-valtuutus on käynnissä.';
$lang['StripePayments.oauth.pending_cancel'] = 'Peruuta';
$lang['StripePayments.oauth.pending_connected'] = 'Stripe-valtuutus on käynnissä. Nykyinen yhteys pysyy toiminnassa, kunnes valtuutus on valmis.';
$lang['StripePayments.oauth.reconnect'] = 'Yhdistä uudelleen';
$lang['StripePayments.oauth.recovery'] = 'Stripe-yhteys on katkaistu. Napsauta ”Yhdistä Stripeen” viimeistelläksesi asennuksen. Kun muodostat uudelleen yhteyden samaan Stripe-tiliin, asiakkaidesi tallennetut maksutavat palautuvat.';
$lang['StripePayments.oauth.replace'] = 'Käytä toista tiliä';
$lang['StripePayments.oauth.revocation_pending'] = 'Aiemmin liitettyä Stripe-tiliä %1$s ei voitu irrottaa. Yritä uudelleen tai poista se Stripe-hallintapaneelista.';
$lang['StripePayments.oauth.revocation_retry'] = 'Yritä uudelleen';
$lang['StripePayments.oauth.use_api_keys'] = 'Käytä sen sijaan API-avaimia';
$lang['StripePayments.publishable_key'] = 'Julkaistava API-avain';
$lang['StripePayments.request_three_d_secure'] = '3D Secure -todentamisprosessi';
$lang['StripePayments.request_three_d_secure_automatic'] = 'Anna Stripen päättää, milloin 3D Secure -todentaminen suoritetaan';
$lang['StripePayments.request_three_d_secure_challenge'] = 'Näytä 3D Secure -todentamispyyntö aina, kun asiakas tallentaa maksutavan tai suorittaa maksun (tallennetulla tai tallentamattomalla maksutavalla)';
$lang['StripePayments.request_three_d_secure_frictionless'] = 'Näytä 3D Secure -todentamispyyntö aina, kun asiakas tallentaa maksutavan tai suorittaa maksun tallentamattomalla maksutavalla';
$lang['StripePayments.request_three_d_secure_note'] = 'Jos olet Stripe-käyttäjä ja asut Intiassa, sinun on aina suoritettava 3D Secure (3DS) -todennus ennen uuden kortin tallentamista Stripeen.';
$lang['StripePayments.secret_key'] = 'API-salainen avain';
$lang['StripePayments.text_accounts_remaining'] = 'Jäljellä olevat tilit: %1$s';
$lang['StripePayments.text_legacy_ach_accounts'] = 'Näiltä tileiltä veloitetaan edelleen normaalisti, eikä asia vaadi välitöntä toimenpidettä. Niitä ei voida muuntaa automaattisesti, koska Stripe ei salli tallennetun pankkitilin tallentamista uudelleen asiakkaan puolesta. Jos haluat siirtää asiakkaan nykyiseen integraatioon, pyydä häntä poistamaan pankkitili ja lisäämään se uudelleen.';
$lang['StripePayments.text_migrate_accounts'] = 'Voit siirtää vanhan Stripe-maksuportaalin ulkoisesti tallentamat maksutilit automaattisesti tähän Stripe Payments -maksuportaaliin. Tilit, joita ei ole tallennettu ulkoisesti, on siirrettävä luomalla manuaalisesti uusia maksutilejä. Aikakatkaisujen välttämiseksi siirrot suoritetaan erissä, joiden koko on %1$s. Suorita tämä niin monta kertaa kuin tarvitaan kaikkien maksutilien siirtämiseksi.';
$lang['StripePayments.tooltip_india_mandate_max_amount'] = 'RBI:n määräysten mukaisesti, kun intialaisille korteille veloitetaan toistuvia (pankkiajan ulkopuolisia) maksuja, jotka ylittävät tämän summan, asiakkaan on vahvistettava maksu erikseen.';
$lang['StripePayments.tooltip_publishable_key'] = 'API-julkaisun avain on joko tuotanto- tai testitilakohtainen. Varmista, että käytät oikeaa avainta.';
$lang['StripePayments.tooltip_secret_key'] = 'API-salasana on joko tuotanto- tai testitilakohtainen. Varmista, että käytät oikeaa salasanaa.';
$lang['StripePayments.warning_legacy_ach_accounts'] = '%1$s pankkitili(t) tallennetaan edelleen Stripen vanhentaman integraation avulla.';
$lang['StripePayments.warning_migrate_accounts'] = 'Älä poista vanhaa Stripe-maksuporttia, ennen kuin olet lopettanut tämän siirtotyökalun käytön. Jos teet niin, et enää pääse käyttämään työkalua.';
$lang['StripePayments.webhook'] = 'Stripe-webhook';
$lang['StripePayments.webhook_note'] = 'On suositeltavaa määrittää seuraava URL-osoite webhookiksi Stripe-tilisi ”payment_intent”- ja ”charge”-tapahtumille.';


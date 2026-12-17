<?php
/**
 * Checkout
 *
 * @package blesta
 * @subpackage blesta.language.cs_cz
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Checkout.!error.empty_cart'] = 'Váš košík je prázdný, takže není co objednat.';
$lang['Checkout.!error.invalid_agree_recurring_consent'] = 'Abyste mohli pokračovat, musíte souhlasit s opakovaným účtováním.';
$lang['Checkout.!error.invalid_agree_tos'] = 'Musíte potvrdit svůj souhlas s podmínkami.';
$lang['Checkout.!error.no_payment_info'] = 'Abyste mohli pokračovat, musíte zvolit způsob platby.';
$lang['Checkout.!error.not_client_owner'] = 'Abyste mohli pokračovat, musíte být přihlášeni jako vlastník klienta.';
$lang['Checkout.!error.order_not_created'] = 'Vaši objednávku se nepodařilo vytvořit. Zkontrolujte prosím obsah košíku a zkuste to znovu.';
$lang['Checkout.!error.payment_authorize'] = 'Pro vybraný platební účet se nepodařilo autorizovat platbu.  Vyberte prosím jiný účet nebo to zkuste znovu.';
$lang['Checkout.!info.ach_verification'] = 'Tento účet je třeba ověřit, abyste jej mohli použít k provedení platby. Tento proces vás přesměruje z aktuální stránky.';
$lang['Checkout.!info.payment_in_progress'] = 'Tato platba se právě zpracovává. Počkejte prosím a zkuste to znovu.';
$lang['Checkout.!info.unverified_email'] = 'Na zadanou e-mailovou adresu byl odeslán odkaz. Před provedením platby klikněte na odkaz v e-mailu a ověřte svou e-mailovou adresu.';
$lang['Checkout.!info.unverified_email_button'] = 'Opětovné odeslání ověřovacího e-mailu';
$lang['Checkout.ach_info.field_accountnum'] = 'Číslo účtu';
$lang['Checkout.ach_info.field_routingnum'] = 'Směrovací číslo';
$lang['Checkout.ach_info.field_savedetails'] = 'Uložit platební údaje';
$lang['Checkout.ach_info.field_type'] = 'Typ';
$lang['Checkout.ach_info.tooltip_savedetails'] = 'Uložené platební údaje lze použít k budoucím platbám, aniž byste je museli pokaždé zadávat.';
$lang['Checkout.cc_info.field_expiration'] = 'Datum vypršení platnosti';
$lang['Checkout.cc_info.field_number'] = 'Číslo';
$lang['Checkout.cc_info.field_savedetails'] = 'Uložit platební údaje';
$lang['Checkout.cc_info.field_security'] = 'Bezpečnostní kód';
$lang['Checkout.cc_info.tooltip_code'] = 'Třímístný nebo čtyřmístný bezpečnostní kód, který se obvykle nachází na zadní straně karty.';
$lang['Checkout.cc_info.tooltip_savedetails'] = 'Uložené platební údaje lze použít k budoucím platbám, aniž byste je museli pokaždé zadávat.';
$lang['Checkout.complete.almost_complete_description'] = 'Vaše objednávka byla přijata, čeká se na níže uvedenou platbu.';
$lang['Checkout.complete.complete_description'] = 'Děkujeme vám za vaši objednávku! Vaše objednávka je nyní dokončena.';
$lang['Checkout.complete.header_almost_complete'] = 'Už to skoro je...';
$lang['Checkout.complete.header_complete'] = 'Objednávka dokončena';
$lang['Checkout.complete.next_invoices'] = 'Fakturace';
$lang['Checkout.complete.next_invoices_link'] = 'Zobrazit faktury';
$lang['Checkout.complete.next_order'] = 'Potřebujete ještě něco?';
$lang['Checkout.complete.next_services'] = 'Správa služeb';
$lang['Checkout.complete.next_services_link'] = 'Zobrazit služby';
$lang['Checkout.complete.order_number'] = 'Objednávka #%1$s';
$lang['Checkout.complete.quantity'] = '%1$s @';
$lang['Checkout.complete.table_description'] = 'Popis';
$lang['Checkout.complete.table_price'] = 'Jednotková cena';
$lang['Checkout.complete.table_qty'] = 'Množství';
$lang['Checkout.complete.totals.subtotal'] = 'Dílčí součet:';
$lang['Checkout.complete.totals.tax'] = '%1$s (%2$s%%):';
$lang['Checkout.complete.totals.total'] = 'Celková částka k úhradě:';
$lang['Checkout.complete.totals.total_paid'] = 'Celkem zaplaceno:';
$lang['Checkout.contact_info.field_address1'] = 'Adresa 1';
$lang['Checkout.contact_info.field_address2'] = 'Adresa 2';
$lang['Checkout.contact_info.field_city'] = 'Město';
$lang['Checkout.contact_info.field_country'] = 'Země';
$lang['Checkout.contact_info.field_email'] = 'E-mail';
$lang['Checkout.contact_info.field_first_name'] = 'Jméno';
$lang['Checkout.contact_info.field_last_name'] = 'Příjmení';
$lang['Checkout.contact_info.field_state'] = 'Stát';
$lang['Checkout.contact_info.field_zip'] = 'Poštovní směrovací číslo';
$lang['Checkout.getpaymentaccounts.account_name'] = '%1$s %2$s - %3$s x%4$s';
$lang['Checkout.getpaymentaccounts.paymentaccount_ach'] = 'Účty ACH';
$lang['Checkout.getpaymentaccounts.paymentaccount_cc'] = 'Účty kreditních karet';
$lang['Checkout.index.description_invoice'] = 'Faktura #%1$s';
$lang['Checkout.index.field_agree_recurring_consent'] = 'Povoluji %1$s, aby ode dneška ukládal můj způsob platby a účtoval %2$s, dokud ho nezruším. Zrušení mohu provést kdykoli online prostřednictvím svého účtu.';
$lang['Checkout.index.field_agree_recurring_consent_heading'] = 'Souhlas s opakovaným účtováním';
$lang['Checkout.index.field_agree_tos'] = 'Přečetl/a jsem si <a href="%1$s" target="_blank">Obchodní podmínky</a> a souhlasím s nimi.';
$lang['Checkout.index.recurring_and'] = 'a';
$lang['Checkout.index.recurring_every'] = 'každý %1$s';
$lang['Checkout.index.recurring_every_term'] = 'každý %1$s %2$s';
$lang['Checkout.index.secure_note'] = 'Vaše platební údaje jsou přenášeny zabezpečeným způsobem.';
$lang['Checkout.index.totals.credit'] = 'Kredit:';
$lang['Checkout.index.totals.discount'] = 'Sleva:';
$lang['Checkout.index.totals.paid'] = 'Placené:';
$lang['Checkout.index.totals.setup_fee'] = 'Poplatek za zřízení:';
$lang['Checkout.index.totals.subtotal'] = 'Dílčí součet:';
$lang['Checkout.index.totals.tax'] = '%1$s (%2$s%%):';
$lang['Checkout.index.totals.total'] = 'Celková částka k úhradě:';
$lang['Checkout.setcontactview.text_none'] = 'Žádné';


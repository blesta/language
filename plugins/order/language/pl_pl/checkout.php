<?php
/**
 * Checkout
 *
 * @package blesta
 * @subpackage blesta.language.pl_pl
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Checkout.!error.empty_cart'] = 'Twój koszyk jest pusty, więc nie ma nic do zamówienia.';
$lang['Checkout.!error.invalid_agree_recurring_consent'] = 'Aby kontynuować, należy wyrazić zgodę na rozliczenia cykliczne.';
$lang['Checkout.!error.invalid_agree_tos'] = 'Użytkownik musi potwierdzić swoją zgodę na te warunki.';
$lang['Checkout.!error.no_payment_info'] = 'Aby kontynuować, należy wybrać metodę płatności.';
$lang['Checkout.!error.not_client_owner'] = 'Aby kontynuować, musisz być zalogowany jako właściciel klienta.';
$lang['Checkout.!error.order_not_created'] = 'Nie udało się utworzyć zamówienia. Sprawdź zawartość koszyka i spróbuj ponownie.';
$lang['Checkout.!error.payment_authorize'] = 'Nie można autoryzować płatności dla wybranego konta płatniczego.  Wybierz inne konto lub spróbuj ponownie.';
$lang['Checkout.!info.ach_verification'] = 'Musisz zweryfikować to konto, zanim będziesz mógł go użyć do dokonania płatności. Proces ten spowoduje przekierowanie z bieżącej strony.';
$lang['Checkout.!info.payment_in_progress'] = 'Ta płatność jest już przetwarzana. Proszę poczekać i spróbować ponownie.';
$lang['Checkout.!info.unverified_email'] = 'Na podany adres e-mail został wysłany link. Kliknij łącze w wiadomości e-mail, aby zweryfikować swój adres e-mail przed dokonaniem płatności.';
$lang['Checkout.!info.unverified_email_button'] = 'Wyślij ponownie e-mail weryfikacyjny';
$lang['Checkout.ach_info.field_accountnum'] = 'Numer konta';
$lang['Checkout.ach_info.field_routingnum'] = 'Numer rozliczeniowy';
$lang['Checkout.ach_info.field_savedetails'] = 'Zapisz szczegóły płatności';
$lang['Checkout.ach_info.field_type'] = 'Typ';
$lang['Checkout.ach_info.tooltip_savedetails'] = 'Zapisane szczegóły płatności mogą być wykorzystane do dokonania płatności w przyszłości bez konieczności wprowadzania szczegółów za każdym razem.';
$lang['Checkout.cc_info.field_expiration'] = 'Data wygaśnięcia';
$lang['Checkout.cc_info.field_number'] = 'Liczba';
$lang['Checkout.cc_info.field_savedetails'] = 'Zapisz szczegóły płatności';
$lang['Checkout.cc_info.field_security'] = 'Kod bezpieczeństwa';
$lang['Checkout.cc_info.tooltip_code'] = '3- lub 4-cyfrowy kod zabezpieczający, zwykle znajdujący się na odwrocie karty.';
$lang['Checkout.cc_info.tooltip_savedetails'] = 'Zapisane szczegóły płatności mogą być wykorzystane do dokonania płatności w przyszłości bez konieczności wprowadzania szczegółów za każdym razem.';
$lang['Checkout.complete.almost_complete_description'] = 'Twoje zamówienie zostało odebrane i oczekuje na dokonanie płatności poniżej.';
$lang['Checkout.complete.complete_description'] = 'Dziękujemy za zamówienie! Zamówienie zostało zrealizowane.';
$lang['Checkout.complete.header_almost_complete'] = 'Już prawie...';
$lang['Checkout.complete.header_complete'] = 'Zamówienie zrealizowane';
$lang['Checkout.complete.next_invoices'] = 'Rozliczenia';
$lang['Checkout.complete.next_invoices_link'] = 'Wyświetl faktury';
$lang['Checkout.complete.next_order'] = 'Potrzebujesz jeszcze czegoś?';
$lang['Checkout.complete.next_services'] = 'Zarządzanie usługami';
$lang['Checkout.complete.next_services_link'] = 'Zobacz usługi';
$lang['Checkout.complete.order_number'] = 'Zamówienie #%1$s';
$lang['Checkout.complete.quantity'] = '%1$s @';
$lang['Checkout.complete.table_description'] = 'Opis';
$lang['Checkout.complete.table_price'] = 'Cena jednostkowa';
$lang['Checkout.complete.table_qty'] = 'Ilość';
$lang['Checkout.complete.totals.subtotal'] = 'Suma częściowa:';
$lang['Checkout.complete.totals.tax'] = '%1$s (%2$s%%):';
$lang['Checkout.complete.totals.total'] = 'Całkowita kwota do zapłaty:';
$lang['Checkout.complete.totals.total_paid'] = 'Zapłacono ogółem:';
$lang['Checkout.contact_info.field_address1'] = 'Adres 1';
$lang['Checkout.contact_info.field_address2'] = 'Adres 2';
$lang['Checkout.contact_info.field_city'] = 'Miasto';
$lang['Checkout.contact_info.field_country'] = 'Kraj';
$lang['Checkout.contact_info.field_email'] = 'E-mail';
$lang['Checkout.contact_info.field_first_name'] = 'Imię';
$lang['Checkout.contact_info.field_last_name'] = 'Nazwisko';
$lang['Checkout.contact_info.field_state'] = 'Stan';
$lang['Checkout.contact_info.field_zip'] = 'Kod pocztowy';
$lang['Checkout.getpaymentaccounts.account_name'] = '%1$s %2$s - %3$s x%4$s';
$lang['Checkout.getpaymentaccounts.paymentaccount_ach'] = 'Konta ACH';
$lang['Checkout.getpaymentaccounts.paymentaccount_cc'] = 'Rachunki kart kredytowych';
$lang['Checkout.index.description_invoice'] = 'Faktura #%1$s';
$lang['Checkout.index.field_agree_recurring_consent'] = 'Upoważniam %1$s do przechowywania mojej metody płatności i obciążania %2$s od dzisiaj, aż do anulowania. Mogę anulować w dowolnym momencie online za pośrednictwem mojego konta.';
$lang['Checkout.index.field_agree_recurring_consent_heading'] = 'Upoważnienie do cyklicznego pobierania opłat';
$lang['Checkout.index.field_agree_tos'] = 'Przeczytałem i akceptuję <a href="%1$s" target="_blank">Warunki i postanowienia</a>.';
$lang['Checkout.index.recurring_and'] = 'oraz';
$lang['Checkout.index.recurring_every'] = 'każdy %1$s';
$lang['Checkout.index.recurring_every_term'] = 'każdy %1$s %2$s';
$lang['Checkout.index.secure_note'] = 'Twoje dane dotyczące płatności są przesyłane w bezpieczny sposób.';
$lang['Checkout.index.totals.credit'] = 'Kredyt:';
$lang['Checkout.index.totals.discount'] = 'Zniżka:';
$lang['Checkout.index.totals.paid'] = 'Płatne:';
$lang['Checkout.index.totals.setup_fee'] = 'Opłata instalacyjna:';
$lang['Checkout.index.totals.subtotal'] = 'Suma częściowa:';
$lang['Checkout.index.totals.tax'] = '%1$s (%2$s%%):';
$lang['Checkout.index.totals.total'] = 'Całkowita kwota do zapłaty:';
$lang['Checkout.setcontactview.text_none'] = 'Brak';


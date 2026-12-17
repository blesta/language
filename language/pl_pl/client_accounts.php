<?php
/**
 * Client Accounts
 *
 * @package blesta
 * @subpackage blesta.language.pl_pl
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['ClientAccounts.!error.account_invalid'] = 'Podany typ rachunku płatniczego jest wyłączony lub nieprawidłowy.';
$lang['ClientAccounts.!error.payment_account_type_invalid'] = 'Nieprawidłowy typ konta płatności.';
$lang['ClientAccounts.!info.account_info'] = 'Rachunki płatnicze umożliwiają przechowywanie informacji o płatnościach w pliku i mogą być używane do opłacania faktur. Rachunek płatniczy wybrany jako domyślny będzie używany do automatycznych płatności cyklicznych.';
$lang['ClientAccounts.!info.ach_verification'] = 'Musisz zweryfikować to konto, zanim będziesz mógł użyć go do dokonania płatności.';
$lang['ClientAccounts.!info.ach_verification_edit'] = 'Po dokonaniu edycji tego konta należy je zweryfikować, zanim będzie można użyć go do dokonania płatności.';
$lang['ClientAccounts.!info.no_accounts'] = 'Obecnie nie masz żadnych kont płatniczych. Dodaj swój pierwszy rachunek płatniczy poniżej.';
$lang['ClientAccounts.!notice.ach_disabled'] = 'Konta płatności ACH są obecnie wyłączone i nie mogą być aktualizowane.';
$lang['ClientAccounts.!notice.cc_disabled'] = 'Konta płatności kartą kredytową są obecnie wyłączone i mogą nie być aktualizowane.';
$lang['ClientAccounts.!notice.disabled'] = 'Możliwość dodawania kont płatniczych jest obecnie wyłączona.';
$lang['ClientAccounts.!notice.reenable_autodebit'] = 'Płatności automatyczne zostały specjalnie wyłączone dla tego konta, prosimy o kontakt z pracownikiem w celu ich ponownej aktywacji. Możesz wybrać konto płatnicze jako domyślne, ale nie będzie ono obciążane automatycznie, dopóki nie zostanie ponownie aktywowane przez personel.';
$lang['ClientAccounts.!success.account_created'] = 'Konto płatnicze zostało pomyślnie utworzone.';
$lang['ClientAccounts.!success.achaccount_deleted'] = 'Konto płatnicze zostało pomyślnie usunięte.';
$lang['ClientAccounts.!success.achaccount_updated'] = 'Konto płatnicze zostało pomyślnie zaktualizowane.';
$lang['ClientAccounts.!success.achaccount_verified'] = 'Konto płatnicze zostało pomyślnie zweryfikowane.';
$lang['ClientAccounts.!success.ccaccount_deleted'] = 'Konto płatnicze zostało pomyślnie usunięte.';
$lang['ClientAccounts.!success.ccaccount_updated'] = 'Konto płatnicze zostało pomyślnie zaktualizowane.';
$lang['ClientAccounts.!success.credit_handling_updated'] = 'Ustawienia obsługi kredytów zostały pomyślnie zaktualizowane.';
$lang['ClientAccounts.!success.defaultaccount_deleted'] = 'Domyślne konto płatności zostało usunięte.';
$lang['ClientAccounts.!success.defaultaccount_updated'] = 'Domyślne konto płatności zostało zaktualizowane.';
$lang['ClientAccounts.ach_info.field_accountnum'] = 'Numer konta';
$lang['ClientAccounts.ach_info.field_routingnum'] = 'Numer rozliczeniowy';
$lang['ClientAccounts.ach_info.field_savedetails'] = 'Zapisz konto';
$lang['ClientAccounts.ach_info.field_type'] = 'Typ';
$lang['ClientAccounts.ach_info.heading_ach'] = 'Informacje o koncie bankowym';
$lang['ClientAccounts.add.boxtitle_create'] = 'Dodaj konto płatności';
$lang['ClientAccounts.add.btn_back'] = 'Powrót do kont płatniczych';
$lang['ClientAccounts.add.field_accountsubmit'] = 'Utwórz konto';
$lang['ClientAccounts.add.field_ach_type'] = 'ACH';
$lang['ClientAccounts.add.field_cc_type'] = 'Karta kredytowa';
$lang['ClientAccounts.add.field_nextsubmit'] = 'Kontynuować';
$lang['ClientAccounts.add.heading_account_type'] = 'Typ konta';
$lang['ClientAccounts.add.page_title'] = 'Klient #%1$s Dodaj konto płatnicze';
$lang['ClientAccounts.cc_info.field_expiration'] = 'Data wygaśnięcia';
$lang['ClientAccounts.cc_info.field_number'] = 'Liczba';
$lang['ClientAccounts.cc_info.field_savedetails'] = 'Zapisz konto';
$lang['ClientAccounts.cc_info.field_security'] = 'Kod bezpieczeństwa';
$lang['ClientAccounts.cc_info.heading_cc'] = 'Informacje o karcie kredytowej';
$lang['ClientAccounts.cc_info.tooltip_code'] = '3- lub 4-cyfrowy kod zabezpieczający, zwykle znajdujący się na odwrocie karty.';
$lang['ClientAccounts.contact_info.field_address1'] = 'Adres 1';
$lang['ClientAccounts.contact_info.field_address2'] = 'Adres 2';
$lang['ClientAccounts.contact_info.field_city'] = 'Miasto';
$lang['ClientAccounts.contact_info.field_company'] = 'Firma';
$lang['ClientAccounts.contact_info.field_contact_id'] = 'Kopiowanie informacji kontaktowych z';
$lang['ClientAccounts.contact_info.field_country'] = 'Kraj';
$lang['ClientAccounts.contact_info.field_email'] = 'E-mail';
$lang['ClientAccounts.contact_info.field_first_name'] = 'Imię';
$lang['ClientAccounts.contact_info.field_last_name'] = 'Nazwisko';
$lang['ClientAccounts.contact_info.field_state'] = 'Stan';
$lang['ClientAccounts.contact_info.field_title'] = 'Tytuł';
$lang['ClientAccounts.contact_info.field_zip'] = 'Kod pocztowy';
$lang['ClientAccounts.contact_info.heading_contact'] = 'Informacje kontaktowe';
$lang['ClientAccounts.contact_info.text_select_contact'] = 'Możesz wybrać istniejący kontakt, aby wstępnie wypełnić ten formularz.';
$lang['ClientAccounts.credithandling.boxtitle_credithandling'] = 'Obsługa kredytów';
$lang['ClientAccounts.credithandling.field_submit'] = 'Ustawienia aktualizacji';
$lang['ClientAccounts.credithandling.heading_currency'] = 'Waluta';
$lang['ClientAccounts.credithandling.heading_threshold'] = 'Próg powiadomienia';
$lang['ClientAccounts.credithandling.text_description'] = 'Skonfiguruj powiadomienia o niskim saldzie. Otrzymasz codzienną wiadomość e-mail, gdy saldo kredytowe spadnie poniżej kwoty progowej dla dowolnej waluty.';
$lang['ClientAccounts.editach.boxtitle_editach'] = 'Edytuj konto ACH';
$lang['ClientAccounts.editach.field_accountsubmit'] = 'Edytuj konto';
$lang['ClientAccounts.editach.page_title'] = 'Klient #%1$s Edytuj konto ACH';
$lang['ClientAccounts.editcc.boxtitle_editcc'] = 'Edytuj konto karty kredytowej';
$lang['ClientAccounts.editcc.field_accountsubmit'] = 'Edytuj konto';
$lang['ClientAccounts.editcc.page_title'] = 'Klient #%1$s Edytuj konto karty kredytowej';
$lang['ClientAccounts.index.badge_autodebit'] = 'Automatyczne obciążenie konta';
$lang['ClientAccounts.index.badge_expired'] = 'Wygasło';
$lang['ClientAccounts.index.badge_expiring'] = 'Wkrótce wygaśnie';
$lang['ClientAccounts.index.boxtitle_accounts'] = 'Rachunki płatnicze';
$lang['ClientAccounts.index.boxtitle_credithandling'] = 'Powiadomienia o saldzie kredytowym';
$lang['ClientAccounts.index.confirm_delete'] = 'Czy na pewno chcesz usunąć to konto płatnicze?';
$lang['ClientAccounts.index.create_account'] = 'Dodaj konto płatności';
$lang['ClientAccounts.index.credit_description'] = 'Otrzymuj powiadomienie, gdy saldo środków na koncie spadnie poniżej określonego progu.';
$lang['ClientAccounts.index.credit_notify_label'] = 'Powiadom mnie, gdy moje saldo spadnie poniżej';
$lang['ClientAccounts.index.credit_save'] = 'Zapisz';
$lang['ClientAccounts.index.field_accountsubmit'] = 'Ustaw jako domyślny rachunek płatniczy';
$lang['ClientAccounts.index.field_removeautodebit'] = 'Usuń automatyczne obciążenie konta';
$lang['ClientAccounts.index.heading_last4'] = 'Ostatnie 4';
$lang['ClientAccounts.index.heading_name'] = 'Nazwa';
$lang['ClientAccounts.index.heading_options'] = 'Działania';
$lang['ClientAccounts.index.heading_type'] = 'Typ';
$lang['ClientAccounts.index.no_results'] = 'Nie masz kont płatniczych.';
$lang['ClientAccounts.index.option_delete'] = 'Usuń';
$lang['ClientAccounts.index.option_edit'] = 'Edytuj';
$lang['ClientAccounts.index.option_verify'] = 'Weryfikacja';
$lang['ClientAccounts.index.page_title'] = 'Konta klienta #%1$s';
$lang['ClientAccounts.index.type_ach'] = '%1$s - %2$s';
$lang['ClientAccounts.index.type_cc'] = '%1$s - %2$s';
$lang['ClientAccounts.navigation.nav_credithandling'] = 'Obsługa kredytów';
$lang['ClientAccounts.navigation.nav_dashboard'] = 'Pulpit nawigacyjny';
$lang['ClientAccounts.navigation.nav_paymentaccounts'] = 'Rachunki płatnicze';
$lang['ClientAccounts.navigation.nav_paymentaccounts_add'] = 'Dodaj konto płatności';
$lang['ClientAccounts.navigation.nav_return'] = 'Powrót do pulpitu nawigacyjnego';
$lang['ClientAccounts.setcontactview.text_none'] = 'Brak';
$lang['ClientAccounts.verifyach.boxtitle_verifyach'] = 'Weryfikacja konta ACH';
$lang['ClientAccounts.verifyach.field_accountsubmit'] = 'Zweryfikuj konto';
$lang['ClientAccounts.verifyach.field_firstdeposit'] = 'Pierwsza wpłata';
$lang['ClientAccounts.verifyach.field_seconddeposit'] = 'Drugi depozyt';
$lang['ClientAccounts.verifyach.page_title'] = 'Klient #%1$s Weryfikuje konto ACH';


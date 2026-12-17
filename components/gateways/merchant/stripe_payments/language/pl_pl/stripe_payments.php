<?php
/**
 * Stripe Payments
 *
 * @package blesta
 * @subpackage blesta.language.pl_pl
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['StripePayments.!error.account_customer_mismatch'] = 'To konto bankowe nie jest powiązane z Twoim kontem i nie można z niego korzystać.';
$lang['StripePayments.!error.ach.invalid_account'] = 'Nie udało się znaleźć rachunku bankowego tego klienta.';
$lang['StripePayments.!error.ach.unverified'] = 'Nie udało się zweryfikować konta bankowego. Proszę sprawdzić kwoty wpłat i spróbować ponownie.';
$lang['StripePayments.!error.auth'] = 'Brama nie mogła się uwierzytelnić.';
$lang['StripePayments.!error.bank_account_unverified'] = 'Musisz zweryfikować swoje konto bankowe, zanim będziesz mógł użyć go do dokonania płatności.';
$lang['StripePayments.!error.india_mandate_max_amount.format'] = 'Wprowadź prawidłową kwotę maksymalnej opłaty cyklicznej.';
$lang['StripePayments.!error.invalid_request_error'] = 'Bramka płatności zwróciła błąd podczas przetwarzania żądania.';
$lang['StripePayments.!error.oauth.account_check_failed'] = 'Nie udało się zweryfikować konta, do którego należą Twoje klucze API, więc nic się nie zmieniło. Spróbuj ponownie.';
$lang['StripePayments.!error.oauth.account_mismatch'] = 'To nie jest to konto Stripe, z którego korzystają Twoje klucze API, więc nic się nie zmieniło. Aby przejść na to konto, wybierz opcję „Użyj innego konta”.';
$lang['StripePayments.!error.oauth.convert_no_key'] = 'Nie ma żadnych kluczy API, z których można by się przełączyć, więc nic się nie zmieniło. Zamiast tego skorzystaj z opcji „Połącz ze Stripe”.';
$lang['StripePayments.!error.oauth.extras_invalid'] = 'Żądanie nie zostało rozpoznane. Odśwież stronę i spróbuj ponownie.';
$lang['StripePayments.!error.oauth.key_unrecognized'] = 'Tego klucza nie da się zmienić na miejscu, więc nic się nie zmieniło. Zamiast tego wybierz opcję „Użyj innego konta”.';
$lang['StripePayments.!error.oauth.keys_stored'] = 'Ta bramka płatnicza korzysta z kluczy API, więc nic się nie zmieniło. Wybierz opcję „Przejdź na Stripe Connect” lub „Użyj innego konta”.';
$lang['StripePayments.!error.oauth.mode_mismatch'] = 'To upoważnienie nie odpowiada trybowi Twoich kluczy API (produkcyjny lub testowy), więc nic się nie zmieniło.';
$lang['StripePayments.!error.payment_method_microdeposit_failed'] = 'Nie udało nam się przelać środków na to konto bankowe. Prosimy o sprawdzenie danych konta i ponowne podjęcie próby.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_attempts_exceeded'] = 'Przekroczyłeś limit dozwolonych prób weryfikacji. Usuń to konto płatnicze i dodaj je ponownie.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_timeout'] = 'To konto bankowe nie zostało zweryfikowane w wyznaczonym terminie. Proszę usunąć to konto płatnicze i dodać je ponownie.';
$lang['StripePayments.!error.publishable_key.empty'] = 'Wprowadź klucz do publikacji.';
$lang['StripePayments.!error.secret_key.empty'] = 'Wprowadź tajny klucz.';
$lang['StripePayments.!error.secret_key.valid'] = 'Nie można połączyć się z interfejsem API Stripe przy użyciu podanego tajnego klucza.';
$lang['StripePayments.!error.setup_intent_missing'] = 'Nie udało się znaleźć potwierdzenia konta bankowego. Proszę usunąć to konto płatnicze i dodać je ponownie.';
$lang['StripePayments.!error.verification_incomplete'] = 'Nie udało się zweryfikować tego konta bankowego. Sprawdź wprowadzone dane i spróbuj ponownie.';
$lang['StripePayments.ach_form.collect_button'] = 'Połącz konto bankowe';
$lang['StripePayments.ach_form.collect_cancelled'] = 'Nie podłączono żadnego konta bankowego. Spróbuj ponownie.';
$lang['StripePayments.ach_form.collect_notice'] = 'Połącz swoje konto bankowe, aby autoryzować płatności. Możesz zalogować się do serwisu swojego banku, aby połączyć konto natychmiast, lub ręcznie wprowadzić numer konta i numer rozliczeniowy.';
$lang['StripePayments.ach_form.collect_requirements'] = 'Wpisz powyżej swoje imię i nazwisko oraz adres rozliczeniowy, aby podłączyć konto bankowe.';
$lang['StripePayments.ach_form.confirm_failed'] = 'Nie udało się autoryzować tego konta bankowego. Spróbuj połączyć je ponownie.';
$lang['StripePayments.ach_form.current_account'] = 'Aktualny numer konta bankowego: %1$s kończący się na %2$s';
$lang['StripePayments.ach_form.field_account_number'] = 'Numer konta';
$lang['StripePayments.ach_form.field_first_deposit'] = 'Pierwsza wpłata';
$lang['StripePayments.ach_form.field_holder_type'] = 'Typ uchwytu';
$lang['StripePayments.ach_form.field_holder_type_company'] = 'Firma';
$lang['StripePayments.ach_form.field_holder_type_individual'] = 'Indywidualny';
$lang['StripePayments.ach_form.field_routing_number'] = 'Numer rozliczeniowy';
$lang['StripePayments.ach_form.field_second_deposit'] = 'Drugi depozyt';
$lang['StripePayments.ach_form.field_type'] = 'Typ konta';
$lang['StripePayments.ach_form.legacy_notice'] = 'To konto bankowe zostało zapisane przy użyciu starszej integracji, która nie jest już obsługiwana. Aby nadal korzystać z tego konta do dokonywania płatności, należy ponownie je połączyć.';
$lang['StripePayments.ach_form.mandate_accept'] = 'Zgadzam się i kontynuuj';
$lang['StripePayments.ach_form.mandate_authorization'] = 'Klikając przycisk „Akceptuj i kontynuuj”, upoważniasz serwis %1$s do pobrania z podanego powyżej konta bankowego wszelkich należnych kwot z tytułu opłat wynikających z korzystania z usług serwisu %1$s i/lub zakupu produktów na stronie %1$s, zgodnie z warunkami serwisu %1$s, do momentu cofnięcia niniejszego upoważnienia. Możesz zmienić lub cofnąć niniejsze upoważnienie w dowolnym momencie, wysyłając powiadomienie na adres %1$s z 30-dniowym (trzydziestodniowym) wyprzedzeniem.';
$lang['StripePayments.ach_form.mandate_future_usage'] = 'W przypadku okresowego korzystania z usług %1$s lub zakupu dodatkowych produktów zgodnie z warunkami %1$s, użytkownik upoważnia %1$s do okresowego obciążania jego konta bankowego. Płatności wykraczające poza zakres regularnych obciążeń autoryzowanych powyżej będą pobierane wyłącznie po uzyskaniu autoryzacji użytkownika.';
$lang['StripePayments.ach_form.not_collected'] = 'Przed kontynuowaniem prosimy o podłączenie konta bankowego i wyrażenie zgody na autoryzację.';
$lang['StripePayments.ach_form.pending_microdeposits'] = 'Twoje konto bankowe zostało połączone. W ciągu 1–2 dni roboczych przelejemy na nie niewielką kwotę, którą będziesz musiał potwierdzić, zanim będzie można korzystać z konta.';
$lang['StripePayments.ach_form.replace_button'] = 'Skorzystaj z innego konta bankowego';
$lang['StripePayments.ach_form.verification_notice'] = 'Obecnie zarejestrowane konto bankowe nie zostało zweryfikowane. Wprowadzenie poniżej nowych danych konta bankowego spowoduje jego zastąpienie.';
$lang['StripePayments.ach_form.verified'] = 'Twoje konto bankowe zostało połączone i zweryfikowane.';
$lang['StripePayments.ach_form.working'] = 'Proszę poczekać...';
$lang['StripePayments.ach_verification_form.amounts_notice'] = 'Jeśli w wyciągu bankowym widnieją dwie niewielkie wpłaty zamiast kodu weryfikacyjnego, pozostaw powyższe pole puste i wpisz poniżej kwoty tych wpłat w centach.';
$lang['StripePayments.ach_verification_form.field_descriptor_code'] = 'Kod weryfikacyjny';
$lang['StripePayments.ach_verification_form.field_first_deposit'] = 'Pierwsza wpłata';
$lang['StripePayments.ach_verification_form.field_second_deposit'] = 'Druga wpłata';
$lang['StripePayments.ach_verification_form.notice'] = 'Przekazaliśmy niewielką kwotę na Twoje konto bankowe. Wpisz 6-cyfrowy kod z wyciągu bankowego, aby zweryfikować konto.';
$lang['StripePayments.ach_verification_form.placeholder_descriptor_code'] = 'SM11AA';
$lang['StripePayments.ach_verification_form.tooltip_descriptor_code'] = 'Ten 6-znakowy kod zaczyna się od liter SM i pojawia się w opisie wpłaty w wysokości 0,01 $ na wyciągu.';
$lang['StripePayments.charge_description'] = 'Opłata za %1$s';
$lang['StripePayments.charge_description_default'] = 'Opłata za określoną kwotę';
$lang['StripePayments.description'] = 'Wykorzystuje Stripe Elements i Payment Request API do automatycznej obsługi 3D Secure i SCA w celu wysyłania kart kredytowych bezpośrednio przez Stripe.';
$lang['StripePayments.heading_legacy_ach_accounts'] = 'Dawne konta bankowe';
$lang['StripePayments.heading_migrate_accounts'] = 'Migracja starych kont płatniczych';
$lang['StripePayments.india_mandate_max_amount'] = 'Maksymalna kwota opłaty cyklicznej (Indie)';
$lang['StripePayments.india_mandate_max_amount_note'] = 'Wymagane w celu włączenia automatycznych płatności cyklicznych dla kart wydanych w Indiach. Jest to maksymalna kwota, jaka może zostać pobrana z takiej karty w ramach jednej przyszłej płatności poza sesją, w walucie, w której realizowana jest transakcja. Pozostaw pole puste, aby umożliwić zapisanie indyjskich kart bez rejestracji w celu korzystania z automatycznych płatności cyklicznych.';
$lang['StripePayments.migrate_accounts'] = 'Migracja kont';
$lang['StripePayments.name'] = 'Płatności Stripe';
$lang['StripePayments.oauth.api_keys'] = 'Korzystanie z kluczy API';
$lang['StripePayments.oauth.badge_live'] = 'Na żywo';
$lang['StripePayments.oauth.badge_test'] = 'Test';
$lang['StripePayments.oauth.connect'] = 'Połącz się z Stripe';
$lang['StripePayments.oauth.connect_test'] = 'Zamiast tego skonfiguruj tryb testowy/sandbox';
$lang['StripePayments.oauth.connect_text'] = 'Połącz swoje konto Stripe, aby zacząć przyjmować płatności. Twoje dane uwierzytelniające są zarządzane automatycznie, więc nie musisz kopiować ani wymieniać kluczy API.';
$lang['StripePayments.oauth.connected'] = 'Połączono z kontem Stripe %1$s';
$lang['StripePayments.oauth.convert'] = 'Przejdź na Stripe Connect';
$lang['StripePayments.oauth.convert_restricted'] = 'Kluczy z ograniczeniami nie można bezpośrednio przenieść do Stripe Connect.';
$lang['StripePayments.oauth.convert_text'] = 'Przejdź na Stripe Connect, aby nie musieć już zarządzać kluczami. Twoje konto i zapisane metody płatności zostaną zachowane.';
$lang['StripePayments.oauth.disconnect'] = 'Odłącz';
$lang['StripePayments.oauth.modal_cancel'] = 'Anuluj';
$lang['StripePayments.oauth.modal_disconnect_text'] = 'Spowoduje to cofnięcie dostępu Blesty do Twojego konta Stripe i pozostawi bramkę płatniczą w stanie nie skonfigurowanym, więc żadne dalsze płatności nie będą mogły być przetwarzane, dopóki nie zostanie ona ponownie skonfigurowana. Zapisane metody płatności Twoich klientów pozostaną na Twoim koncie Stripe i będą znów działać, gdy ponownie połączysz się z tym samym kontem.';
$lang['StripePayments.oauth.modal_disconnect_title'] = 'Odłącz się od Stripe';
$lang['StripePayments.oauth.modal_reconnect_count'] = '%1$s Zapisane metody płatności działają wyłącznie w połączeniu z bieżącym kontem.';
$lang['StripePayments.oauth.modal_reconnect_count_one'] = 'Jedna zapisana metoda płatności działa wyłącznie w połączeniu z bieżącym kontem.';
$lang['StripePayments.oauth.modal_reconnect_submit'] = 'Przejdź do Stripe';
$lang['StripePayments.oauth.modal_reconnect_test'] = 'Użyj trybu testowego';
$lang['StripePayments.oauth.modal_reconnect_text'] = 'Wybierz konto w serwisie Stripe. Obecne połączenie będzie działać do momentu zakończenia operacji.';
$lang['StripePayments.oauth.modal_reconnect_title'] = 'Ponownie połącz się z serwisem Stripe';
$lang['StripePayments.oauth.modal_replace_count'] = '%1$s zapisane metody płatności przestaną działać.';
$lang['StripePayments.oauth.modal_replace_count_one'] = '1 zapisana metoda płatności przestanie działać.';
$lang['StripePayments.oauth.modal_replace_submit'] = 'Przejdź do Stripe';
$lang['StripePayments.oauth.modal_replace_text'] = 'Twoje klucze API zostaną zastąpione danymi konta, które autoryzujesz. Zapisane metody płatności pozostaną przypisane do obecnego konta i nie będą działać na nowym.';
$lang['StripePayments.oauth.modal_replace_title'] = 'Użyj innego konta Stripe';
$lang['StripePayments.oauth.pending'] = 'Trwa proces autoryzacji w systemie Stripe.';
$lang['StripePayments.oauth.pending_cancel'] = 'Anuluj';
$lang['StripePayments.oauth.pending_connected'] = 'Trwa proces autoryzacji w systemie Stripe. Obecne połączenie będzie działać do momentu zakończenia tego procesu.';
$lang['StripePayments.oauth.reconnect'] = 'Ponowne połączenie';
$lang['StripePayments.oauth.recovery'] = 'Połączenie ze Stripe zostało przerwane. Kliknij „Połącz ze Stripe”, aby zakończyć konfigurację. Ponowne połączenie z tym samym kontem Stripe spowoduje przywrócenie zapisanych metod płatności Twoich klientów.';
$lang['StripePayments.oauth.replace'] = 'Użyj innego konta';
$lang['StripePayments.oauth.revocation_pending'] = 'Nie udało się odłączyć wcześniej podłączonego konta Stripe %1$s. Spróbuj ponownie lub usuń je z panelu Stripe.';
$lang['StripePayments.oauth.revocation_retry'] = 'Spróbuj ponownie';
$lang['StripePayments.oauth.use_api_keys'] = 'Zamiast tego użyj kluczy API';
$lang['StripePayments.publishable_key'] = 'Klucz API do publikacji';
$lang['StripePayments.request_three_d_secure'] = 'Przepływ uwierzytelniania 3D Secure';
$lang['StripePayments.request_three_d_secure_automatic'] = 'Umożliwienie firmie Stripe określenia, kiedy należy przedstawić wyzwanie 3D Secure';
$lang['StripePayments.request_three_d_secure_challenge'] = 'Prezentowanie wyzwań 3D Secure za każdym razem, gdy klient zapisuje metodę płatności lub przetwarza metodę płatności (zapisaną lub niezapisaną).';
$lang['StripePayments.request_three_d_secure_frictionless'] = 'Prezentowanie wyzwań 3D Secure za każdym razem, gdy klient zapisuje metodę płatności lub przetwarza niezapisaną metodę płatności.';
$lang['StripePayments.request_three_d_secure_note'] = 'Jeśli jesteś użytkownikiem Stripe w Indiach, przed zapisaniem nowej karty w Stripe musisz zawsze przeprowadzić uwierzytelnianie 3D Secure (3DS).';
$lang['StripePayments.secret_key'] = 'Tajny klucz API';
$lang['StripePayments.text_accounts_remaining'] = 'Pozostałe konta: %1$s';
$lang['StripePayments.text_legacy_ach_accounts'] = 'Opłaty na tych kontach są nadal naliczane w zwykły sposób i nie wymagają podjęcia żadnych natychmiastowych działań. Nie można ich przekształcić automatycznie, ponieważ Stripe nie zezwala na ponowne zapisanie zapisanego konta bankowego w imieniu klienta. Aby przenieść klienta do obecnej integracji, poproś go o usunięcie konta bankowego i dodanie go ponownie.';
$lang['StripePayments.text_migrate_accounts'] = 'Możesz automatycznie migrować konta płatnicze przechowywane poza siedzibą firmy przez starą bramkę Stripe do tej bramki Stripe Payments. Konta, które nie są przechowywane poza siedzibą firmy, muszą zostać zmigrowane poprzez ręczne utworzenie nowych kont płatniczych. Aby zapobiec przekroczeniu limitu czasu, migracje będą wykonywane w partiach %1$s. Uruchom to tyle razy, ile potrzeba do migracji wszystkich kont płatniczych.';
$lang['StripePayments.tooltip_india_mandate_max_amount'] = 'Zgodnie z przepisami RBI w przypadku powtarzających się (poza sesją) opłat naliczanych na indyjskie karty, których kwota przekracza tę kwotę, klient będzie musiał osobno potwierdzić płatność.';
$lang['StripePayments.tooltip_publishable_key'] = 'Klucz API do publikacji jest specyficzny dla trybu rzeczywistego lub testowego. Upewnij się, że używasz prawidłowego klucza.';
$lang['StripePayments.tooltip_secret_key'] = 'Tajny klucz API jest specyficzny dla trybu rzeczywistego lub testowego. Upewnij się, że używasz prawidłowego klucza.';
$lang['StripePayments.warning_legacy_ach_accounts'] = '%1$s konta bankowe są nadal przechowywane przy użyciu integracji, której firma Stripe zaprzestała obsługi.';
$lang['StripePayments.warning_migrate_accounts'] = 'Nie należy odinstalowywać starej bramki Stripe przed zakończeniem korzystania z tego narzędzia do migracji. Spowoduje to, że narzędzie będzie niedostępne.';
$lang['StripePayments.webhook'] = 'Stripe Webhook';
$lang['StripePayments.webhook_note'] = 'Zaleca się skonfigurowanie następującego adresu URL jako elementu Webhook dla zdarzeń "payment_intent" i "charge" na koncie Stripe.';


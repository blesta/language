<?php
/**
 * Stripe Payments
 *
 * @package blesta
 * @subpackage blesta.language.cs_cz
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['StripePayments.!error.account_customer_mismatch'] = 'Tento bankovní účet není propojen s vaším účtem a nelze jej používat.';
$lang['StripePayments.!error.ach.invalid_account'] = 'Bankovní účet tohoto zákazníka se nepodařilo najít.';
$lang['StripePayments.!error.ach.unverified'] = 'Bankovní účet se nepodařilo ověřit. Zkontrolujte prosím částky vkladu a zkuste to znovu.';
$lang['StripePayments.!error.auth'] = 'Bránu se nepodařilo ověřit.';
$lang['StripePayments.!error.bank_account_unverified'] = 'Před použitím bankovního účtu k provedení platby je třeba jej ověřit.';
$lang['StripePayments.!error.india_mandate_max_amount.format'] = 'Zadejte prosím platnou částku pro maximální opakující se platbu.';
$lang['StripePayments.!error.invalid_request_error'] = 'Platební brána při zpracování požadavku vrátila chybu.';
$lang['StripePayments.!error.oauth.account_check_failed'] = 'Nepodařilo se ověřit účet, ke kterému patří vaše klíče API, takže se nic nezměnilo. Zkuste to prosím znovu.';
$lang['StripePayments.!error.oauth.account_mismatch'] = 'To není účet Stripe, který používají vaše klíče API, takže se nic nezměnilo. Chcete-li na něj přejít, vyberte možnost „Použít jiný účet“.';
$lang['StripePayments.!error.oauth.convert_no_key'] = 'Neexistují žádné klíče API, mezi kterými by bylo možné přepínat, takže se nic nezměnilo. Místo toho použijte funkci „Připojit se přes Stripe“.';
$lang['StripePayments.!error.oauth.extras_invalid'] = 'Požadavek nebyl rozpoznán. Obnovte stránku a zkuste to znovu.';
$lang['StripePayments.!error.oauth.key_unrecognized'] = 'Tento klíč nelze změnit přímo na místě, takže se nic nezměnilo. Zvolte místo toho možnost „Použít jiný účet“.';
$lang['StripePayments.!error.oauth.keys_stored'] = 'Tato brána využívá klíče API, takže se nic nezměnilo. Vyberte možnost „Přepnout na Stripe Connect“ nebo „Použít jiný účet“.';
$lang['StripePayments.!error.oauth.mode_mismatch'] = 'Toto oprávnění neodpovídá režimu vašich klíčů API (produkční nebo testovací), takže se nic nezměnilo.';
$lang['StripePayments.!error.payment_method_microdeposit_failed'] = 'Na tento bankovní účet se nám nepodařilo odeslat vklad. Zkontrolujte prosím údaje o účtu a zkuste to znovu.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_attempts_exceeded'] = 'Překročili jste povolený počet pokusů o ověření. Odstraňte prosím tento platební účet a přidejte jej znovu.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_timeout'] = 'Tento bankovní účet nebyl ověřen ve stanovené lhůtě. Odstraňte prosím tento platební účet a přidejte jej znovu.';
$lang['StripePayments.!error.publishable_key.empty'] = 'Zadejte prosím publikovatelný klíč.';
$lang['StripePayments.!error.secret_key.empty'] = 'Zadejte prosím tajný klíč.';
$lang['StripePayments.!error.secret_key.valid'] = 'Nelze se připojit k rozhraní Stripe API pomocí zadaného tajného klíče.';
$lang['StripePayments.!error.setup_intent_missing'] = 'Ověření bankovního účtu se nepodařilo najít. Odstraňte prosím tento platební účet a přidejte jej znovu.';
$lang['StripePayments.!error.verification_incomplete'] = 'Tento bankovní účet se nepodařilo ověřit. Zkontrolujte prosím zadané údaje a zkuste to znovu.';
$lang['StripePayments.ach_form.collect_button'] = 'Propojit bankovní účet';
$lang['StripePayments.ach_form.collect_cancelled'] = 'Nebyl připojen žádný bankovní účet. Zkuste to prosím znovu.';
$lang['StripePayments.ach_form.collect_notice'] = 'Proveďte propojení svého bankovního účtu, abyste mohli autorizovat platby. Můžete se přihlásit do svého bankovního účtu a provést propojení okamžitě, nebo zadat číslo účtu a směrovací číslo ručně.';
$lang['StripePayments.ach_form.collect_requirements'] = 'Zadejte výše své jméno a fakturační adresu, abyste mohli propojit bankovní účet.';
$lang['StripePayments.ach_form.confirm_failed'] = 'Tento bankovní účet se nepodařilo autorizovat. Zkuste jej prosím připojit znovu.';
$lang['StripePayments.ach_form.current_account'] = 'Aktuální bankovní účet: %1$s končící na %2$s';
$lang['StripePayments.ach_form.field_account_number'] = 'Číslo účtu';
$lang['StripePayments.ach_form.field_first_deposit'] = 'První vklad';
$lang['StripePayments.ach_form.field_holder_type'] = 'Typ držáku';
$lang['StripePayments.ach_form.field_holder_type_company'] = 'Společnost';
$lang['StripePayments.ach_form.field_holder_type_individual'] = 'Individuální';
$lang['StripePayments.ach_form.field_routing_number'] = 'Směrovací číslo';
$lang['StripePayments.ach_form.field_second_deposit'] = 'Druhý vklad';
$lang['StripePayments.ach_form.field_type'] = 'Typ účtu';
$lang['StripePayments.ach_form.legacy_notice'] = 'Tento bankovní účet byl uložen pomocí starší integrace, která již není podporována. Chcete-li tímto účtem i nadále platit, připojte jej prosím znovu.';
$lang['StripePayments.ach_form.mandate_accept'] = 'Souhlasím a pokračuji';
$lang['StripePayments.ach_form.mandate_authorization'] = 'Kliknutím na tlačítko „Přijmout a pokračovat“ opravňujete společnost %1$s k odečtení jakékoli dlužné částky z výše uvedeného bankovního účtu za poplatky vyplývající z vašeho využívání služeb na stránkách %1$s a/nebo z nákupu produktů na stránkách %1$s, a to v souladu s podmínkami uvedenými na webových stránkách %1$s, a to až do odvolání tohoto oprávnění. Toto oprávnění můžete kdykoli změnit nebo zrušit zasláním oznámení na adresu %1$s s 30 (třicetidenní) výpovědní lhůtou.';
$lang['StripePayments.ach_form.mandate_future_usage'] = 'Pokud pravidelně využíváte služeb %1$s nebo nakupujete další produkty podle podmínek %1$s, dáváte společnosti %1$s souhlas k pravidelnému strhávání peněz z vašeho bankovního účtu. Platby, které nespadají do výše povolených pravidelných inkas, budou strženy až po získání vašeho souhlasu.';
$lang['StripePayments.ach_form.not_collected'] = 'Než budete pokračovat, připojte prosím svůj bankovní účet a potvrďte autorizaci.';
$lang['StripePayments.ach_form.pending_microdeposits'] = 'Váš bankovní účet byl propojen. Do 1–2 pracovních dnů na něj zašleme malý vklad, který budete muset potvrdit, než bude možné účet používat.';
$lang['StripePayments.ach_form.replace_button'] = 'Použijte jiný bankovní účet';
$lang['StripePayments.ach_form.verification_notice'] = 'Aktuálně zadaný bankovní účet nebyl ověřen. Pokud níže zadáte nové údaje o bankovním účtu, dojde k jeho nahrazení.';
$lang['StripePayments.ach_form.verified'] = 'Váš bankovní účet byl propojen a ověřen.';
$lang['StripePayments.ach_form.working'] = 'Prosím, počkejte...';
$lang['StripePayments.ach_verification_form.amounts_notice'] = 'Pokud vaše banka místo ověřovacího kódu vykazuje dva malé vklady, nechte výše uvedené pole prázdné a níže zadejte částky vkladů v centech.';
$lang['StripePayments.ach_verification_form.field_descriptor_code'] = 'Ověřovací kód';
$lang['StripePayments.ach_verification_form.field_first_deposit'] = 'První vklad';
$lang['StripePayments.ach_verification_form.field_second_deposit'] = 'Druhý vklad';
$lang['StripePayments.ach_verification_form.notice'] = 'Na váš bankovní účet jsme zaslali malou částku. Zadejte šestimístný kód z výpisu z účtu, abyste účet ověřili.';
$lang['StripePayments.ach_verification_form.placeholder_descriptor_code'] = 'SM11AA';
$lang['StripePayments.ach_verification_form.tooltip_descriptor_code'] = 'Tento šestimístný kód začíná písmeny SM a objevuje se v popisu vkladu ve výši 0,01 $ na vašem výpisu.';
$lang['StripePayments.charge_description'] = 'Poplatek za %1$s';
$lang['StripePayments.charge_description_default'] = 'Poplatek za určitou částku';
$lang['StripePayments.description'] = 'Používá prvky Stripe a rozhraní API pro požadavky na platbu k automatickému zpracování 3D Secure a SCA pro odesílání kreditních karet přímo přes Stripe.';
$lang['StripePayments.heading_legacy_ach_accounts'] = 'Staré bankovní účty';
$lang['StripePayments.heading_migrate_accounts'] = 'Migrace starých platebních účtů';
$lang['StripePayments.india_mandate_max_amount'] = 'Maximální výše opakující se platby (Indie)';
$lang['StripePayments.india_mandate_max_amount_note'] = 'Toto pole je nutné vyplnit, chcete-li povolit automatické opakované platby u karet vydaných v Indii. Jedná se o maximální částku, která může být z takové karty stržena při jakékoli budoucí platbě mimo relaci v měně, ve které se platba zpracovává. Pokud toto pole ponecháte prázdné, budou indické karty uloženy bez registrace pro automatické opakované platby.';
$lang['StripePayments.migrate_accounts'] = 'Migrace účtů';
$lang['StripePayments.name'] = 'Platby Stripe';
$lang['StripePayments.oauth.api_keys'] = 'Používání klíčů API';
$lang['StripePayments.oauth.badge_live'] = 'Živě';
$lang['StripePayments.oauth.badge_test'] = 'Test';
$lang['StripePayments.oauth.connect'] = 'Propojit se se Stripe';
$lang['StripePayments.oauth.connect_test'] = 'Nastavte to raději v režimu sandboxu/testovacím režimu';
$lang['StripePayments.oauth.connect_text'] = 'Propojte svůj účet Stripe a začněte přijímat platby. Vaše přihlašovací údaje se spravují automaticky, takže nemusíte kopírovat ani obměňovat žádné API klíče.';
$lang['StripePayments.oauth.connected'] = 'Propojeno s účtem Stripe %1$s';
$lang['StripePayments.oauth.convert'] = 'Přepnout na Stripe Connect';
$lang['StripePayments.oauth.convert_restricted'] = 'U klíčů s omezeným přístupem nelze přímo provést přechod na Stripe Connect.';
$lang['StripePayments.oauth.convert_text'] = 'Přejděte na Stripe Connect a už se nebudete muset starat o správu klíčů. Váš účet i uložené způsoby platby zůstanou zachovány.';
$lang['StripePayments.oauth.disconnect'] = 'Odpojit';
$lang['StripePayments.oauth.modal_cancel'] = 'Zrušit';
$lang['StripePayments.oauth.modal_disconnect_text'] = 'Tímto krokem se zruší přístup služby Blesta k vašemu účtu Stripe a platební brána zůstane nenakonfigurovaná, takže dokud nebude znovu nastavena, nebudou moci být zpracovány žádné další platby. Uložené platební metody vašich klientů zůstanou ve vašem účtu Stripe a budou opět fungovat, jakmile se znovu připojíte ke stejnému účtu.';
$lang['StripePayments.oauth.modal_disconnect_title'] = 'Odpojit od služby Stripe';
$lang['StripePayments.oauth.modal_reconnect_count'] = '%1$s Uložené způsoby platby fungují pouze u aktuálního účtu.';
$lang['StripePayments.oauth.modal_reconnect_count_one'] = '1 uložený způsob platby funguje pouze s aktuálním účtem.';
$lang['StripePayments.oauth.modal_reconnect_submit'] = 'Pokračovat na Stripe';
$lang['StripePayments.oauth.modal_reconnect_test'] = 'Použít testovací režim';
$lang['StripePayments.oauth.modal_reconnect_text'] = 'Vyberte si účet na Stripe. Stávající připojení bude fungovat, dokud proces nedokončíte.';
$lang['StripePayments.oauth.modal_reconnect_title'] = 'Znovu se připojit ke Stripe';
$lang['StripePayments.oauth.modal_replace_count'] = '%1$s uložené způsoby platby přestanou fungovat.';
$lang['StripePayments.oauth.modal_replace_count_one'] = '1 uložený způsob platby přestane fungovat.';
$lang['StripePayments.oauth.modal_replace_submit'] = 'Pokračovat na Stripe';
$lang['StripePayments.oauth.modal_replace_text'] = 'Vaše klíče API budou nahrazeny klíči účtu, který autorizujete. Uložené platební metody zůstanou přiřazeny k aktuálnímu účtu a s novým účtem nebudou fungovat.';
$lang['StripePayments.oauth.modal_replace_title'] = 'Použijte jiný účet Stripe';
$lang['StripePayments.oauth.pending'] = 'Probíhá autorizace přes Stripe.';
$lang['StripePayments.oauth.pending_cancel'] = 'Zrušit';
$lang['StripePayments.oauth.pending_connected'] = 'Probíhá autorizace přes Stripe. Aktuální připojení zůstane aktivní, dokud se autorizace nedokončí.';
$lang['StripePayments.oauth.reconnect'] = 'Znovu se připojit';
$lang['StripePayments.oauth.recovery'] = 'Služba Stripe není připojena. Kliknutím na tlačítko „Připojit ke Stripe“ dokončete nastavení. Po opětovném připojení ke stejnému účtu Stripe se obnoví uložené platební metody vašich klientů.';
$lang['StripePayments.oauth.replace'] = 'Použijte jiný účet';
$lang['StripePayments.oauth.revocation_pending'] = 'Nepodařilo se odpojit dříve připojený účet Stripe %1$s. Zkuste to znovu nebo jej odstraňte z ovládacího panelu Stripe.';
$lang['StripePayments.oauth.revocation_retry'] = 'Zkusit znovu';
$lang['StripePayments.oauth.use_api_keys'] = 'Místo toho použijte klíče API';
$lang['StripePayments.publishable_key'] = 'Publikovatelný klíč API';
$lang['StripePayments.request_three_d_secure'] = 'Průběh ověřování 3D Secure';
$lang['StripePayments.request_three_d_secure_automatic'] = 'Umožnit společnosti Stripe určit, kdy má předložit výzvu 3D Secure.';
$lang['StripePayments.request_three_d_secure_challenge'] = 'Předložit výzvu 3D Secure vždy, když klient uloží platební metodu nebo zpracovává platební metodu (uloženou nebo neuloženou).';
$lang['StripePayments.request_three_d_secure_frictionless'] = 'Předložit výzvu 3D Secure, kdykoli klient uloží platební metodu nebo zpracuje neuložený způsob platby.';
$lang['StripePayments.request_three_d_secure_note'] = 'Pokud jste uživatelem služby Stripe v Indii, musíte před uložením nové karty ve službě Stripe vždy provést ověření 3D Secure (3DS).';
$lang['StripePayments.secret_key'] = 'Tajný klíč API';
$lang['StripePayments.text_accounts_remaining'] = 'Zbývající účty: %1$s';
$lang['StripePayments.text_legacy_ach_accounts'] = 'Z těchto účtů se i nadále provádějí platby jako obvykle a nevyžadují žádné okamžité kroky. Nelze je převést automaticky, protože služba Stripe neumožňuje znovu uložit již uložený bankovní účet jménem klienta. Chcete-li klienta převést na aktuální integraci, požádejte ho, aby bankovní účet odstranil a znovu ho přidal.';
$lang['StripePayments.text_migrate_accounts'] = 'Platební účty uložené offsite pomocí staré brány Stripe můžete automaticky migrovat do této brány Stripe Payments. Účty, které nejsou uloženy mimo pracoviště, je třeba migrovat ručním vytvořením nových platebních účtů. Aby se předešlo časovým výpadkům, budou migrace prováděny v dávkách po %1$s. Spusťte tuto akci tolikrát, kolikrát bude potřeba k migraci všech platebních účtů.';
$lang['StripePayments.tooltip_india_mandate_max_amount'] = 'V souladu s předpisy RBI bude u opakovaných (mimoobchodních) transakcí prováděných indickými kartami, jejichž částka přesahuje tuto hranici, vyžadováno, aby zákazník platbu samostatně ověřil.';
$lang['StripePayments.tooltip_publishable_key'] = 'Váš publikovatelný klíč API je specifický pro živý nebo testovací režim. Ujistěte se, že používáte správný klíč.';
$lang['StripePayments.tooltip_secret_key'] = 'Tajný klíč API je specifický pro živý nebo testovací režim. Ujistěte se, že používáte správný klíč.';
$lang['StripePayments.warning_legacy_ach_accounts'] = '%1$s bankovní účty se stále ukládají pomocí integrace, kterou společnost Stripe označila za zastaralou.';
$lang['StripePayments.warning_migrate_accounts'] = 'Neodinstalovávejte starou bránu Stripe, dokud nedokončíte použití tohoto migračního nástroje. Znepřístupníte tak tento nástroj.';
$lang['StripePayments.webhook'] = 'Webový háček Stripe';
$lang['StripePayments.webhook_note'] = 'Doporučujeme nakonfigurovat následující url jako Webhook pro události "payment_intent" a "charge" ve vašem účtu Stripe.';


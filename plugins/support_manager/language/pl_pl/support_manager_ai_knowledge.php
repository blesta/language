<?php
/**
 * Support Manager Ai Knowledge
 *
 * @package blesta
 * @subpackage blesta.language.pl_pl
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['SupportManagerAiKnowledge.!error.rebuild.failed'] = 'Nie udało się rozpocząć odbudowy wskaźnika wiedzy.';
$lang['SupportManagerAiKnowledge.notification.paused_message'] = 'Indeksowanie wiedzy przez Support Manager AI zostało wstrzymane: %1$s. Wersje robocze generowane przez AI nie są oparte na wiedzy do czasu odbudowy indeksu.';
$lang['SupportManagerAiKnowledge.notification.paused_title'] = 'Wstrzymano indeksowanie wiedzy w zakresie sztucznej inteligencji';
$lang['SupportManagerAiKnowledge.pause_reasons.credits'] = 'Na koncie AI brakuje środków';
$lang['SupportManagerAiKnowledge.pause_reasons.invalid_model'] = 'Model osadzania jest niedostępny';
$lang['SupportManagerAiKnowledge.pause_reasons.manual'] = 'Zablokowane przez personel';
$lang['SupportManagerAiKnowledge.pause_reasons.model_mismatch'] = 'Usługa osadzania zwróciła inny model';
$lang['SupportManagerAiKnowledge.pause_reasons.token_cap'] = 'Osiągnięto miesięczny limit tokenów osadzania';
$lang['SupportManagerAiKnowledge.retrieval_statuses.degraded'] = 'Brak podstaw (brak dostępnych informacji)';
$lang['SupportManagerAiKnowledge.retrieval_statuses.disabled'] = 'Brak wiedzy';
$lang['SupportManagerAiKnowledge.retrieval_statuses.grounded'] = 'Uziemiony';
$lang['SupportManagerAiKnowledge.retrieval_statuses.insufficient'] = 'Niewystarczające dowody';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.blocked'] = 'Zablokowane przez plik robots.txt';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.error'] = 'Błąd';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.excluded'] = 'Niedozwolone';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.expired'] = 'Wygasło';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.gone'] = 'Usunięto';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.noindex'] = 'Nie można indeksować';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.ok'] = 'Pobrano';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.queued'] = 'W kolejce';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.redirected'] = 'Przeniesiono';
$lang['SupportManagerAiKnowledgeDocuments.!error.document_id.approve'] = 'Dokument wiedzy nie oczekuje na recenzję.';
$lang['SupportManagerAiKnowledgeDocuments.statuses.active'] = 'Aktywne';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending'] = 'W toku';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending_review'] = 'Oczekuje na weryfikację';
$lang['SupportManagerAiKnowledgeDocuments.statuses.stale'] = 'Aktualizacja';
$lang['SupportManagerAiKnowledgeDocuments.statuses.withdrawn'] = 'Wycofane';
$lang['SupportManagerAiKnowledgeExamples.!error.ai_generated.flagged'] = 'Wybrano odpowiedź wygenerowaną przez sztuczną inteligencję. Proszę potwierdzić, że przykład zawiera treści wygenerowane przez sztuczną inteligencję.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.empty'] = 'Wpisz odpowiedź.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.length'] = 'Odpowiedź nie może przekraczać 20 000 znaków.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.approve'] = 'Zatwierdzone mogą być wyłącznie przykłady oczekujące na weryfikację.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.editable'] = 'Ten przykład nie istnieje lub został unieważniony.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.exists'] = 'Taki przykład nie istnieje.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.reject'] = 'Odrzucone mogą zostać wyłącznie przykłady oczekujące na weryfikację.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.revoke'] = 'Ten przykład nie istnieje lub został już unieważniony.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.empty'] = 'Proszę opisać problem.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.length'] = 'Opis zadania nie może przekraczać 20 000 znaków.';
$lang['SupportManagerAiKnowledgeExamples.!error.reply_ids.valid'] = 'Proszę wybrać jedną lub więcej odpowiedzi z tego zgłoszenia. Nie można korzystać z notatek ani wpisów w dzienniku.';
$lang['SupportManagerAiKnowledgeExamples.!error.tags.length'] = 'Długość tagów nie może przekraczać 255 znaków.';
$lang['SupportManagerAiKnowledgeExamples.!error.ticket_id.valid'] = 'Proszę wybrać ważny bilet.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.empty'] = 'Wpisz tytuł przykładu.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.length'] = 'Długość tytułu przykładu nie może przekraczać 255 znaków.';
$lang['SupportManagerAiKnowledgeExamples.statuses.approved'] = 'Zatwierdzono';
$lang['SupportManagerAiKnowledgeExamples.statuses.candidate'] = 'Oczekuje na weryfikację';
$lang['SupportManagerAiKnowledgeExamples.statuses.rejected'] = 'Odrzucono';
$lang['SupportManagerAiKnowledgeExamples.statuses.revoked'] = 'Unieważniono';
$lang['SupportManagerAiKnowledgeExamples.statuses.stale'] = 'Wymaga weryfikacji';
$lang['SupportManagerAiKnowledgeGenerations.!error.dims.valid'] = 'Liczba wymiarów osadzenia jest nieprawidłowa.';
$lang['SupportManagerAiKnowledgeGenerations.!error.model_id.empty'] = 'Wymagany jest model osadzania.';
$lang['SupportManagerAiKnowledgeGenerations.statuses.active'] = 'Aktywne';
$lang['SupportManagerAiKnowledgeGenerations.statuses.building'] = 'Budynek';
$lang['SupportManagerAiKnowledgeGenerations.statuses.retired'] = 'Na emeryturze';
$lang['SupportManagerAiKnowledgeJobs.!error.job_id.retry'] = 'Ponowną próbę wykonania można podjąć wyłącznie w przypadku zadań, które zakończyły się niepowodzeniem lub zostały anulowane.';
$lang['SupportManagerAiKnowledgeJobs.!error.type.valid'] = 'Nieprawidłowe zadanie związane z wiedzą.';
$lang['SupportManagerAiKnowledgeJobs.statuses.cancelled'] = 'Odwołane';
$lang['SupportManagerAiKnowledgeJobs.statuses.done'] = 'Gotowe';
$lang['SupportManagerAiKnowledgeJobs.statuses.failed'] = 'Nie powiodło się';
$lang['SupportManagerAiKnowledgeJobs.statuses.queued'] = 'W kolejce';
$lang['SupportManagerAiKnowledgeJobs.statuses.running'] = 'Bieganie';
$lang['SupportManagerAiKnowledgeJobs.types.crawl_source'] = 'Dokumentacja indeksowania';
$lang['SupportManagerAiKnowledgeJobs.types.embed_document'] = 'Dokument indeksowy';
$lang['SupportManagerAiKnowledgeJobs.types.purge_document'] = 'Usuń dokument';
$lang['SupportManagerAiKnowledgeJobs.types.purge_generation'] = 'Wyczyść indeks wycofanych pozycji';
$lang['SupportManagerAiKnowledgeJobs.types.rebuild_generation'] = 'Odbuduj indeks';
$lang['SupportManagerAiKnowledgeJobs.types.sync_source'] = 'Źródło synchronizacji';
$lang['SupportManagerAiKnowledgeSources.!error.allow_in_replies.valid'] = 'Proszę wybrać, czy w odpowiedziach można wykorzystywać to źródło wiedzy.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.required'] = 'Proszę potwierdzić, że są Państwo upoważnieni do indeksowania tej dokumentacji.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.staff'] = 'Upoważnienie musi zostać potwierdzone przez pracownika.';
$lang['SupportManagerAiKnowledgeSources.!error.auto_publish.valid'] = 'Proszę wybrać, czy treść źródła wiedzy wymaga weryfikacji.';
$lang['SupportManagerAiKnowledgeSources.!error.company_id.exists'] = 'Nieprawidłowy identyfikator firmy.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_lang.exists'] = 'Proszę wybrać prawidłowy język dokumentacji.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_prefixes.public'] = 'Nie udało się przyporządkować serwera %1$s do publicznego adresu. Indeksowaniu podlegają wyłącznie publiczne strony internetowe.';
$lang['SupportManagerAiKnowledgeSources.!error.departments.valid'] = 'Proszę wybrać prawidłowe działy.';
$lang['SupportManagerAiKnowledgeSources.!error.enabled.valid'] = 'Proszę wybrać, czy źródło wiedzy ma być włączone.';
$lang['SupportManagerAiKnowledgeSources.!error.include_subcategories.valid'] = 'Proszę wybrać, czy mają zostać uwzględnione podkategorie.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.unique'] = 'Istnieje już źródło wiedzy dotyczące tego elementu.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.valid'] = 'Proszę wybrać prawidłową kategorię, artykuł lub odpowiedź dla tego źródła wiedzy.';
$lang['SupportManagerAiKnowledgeSources.!error.source_id.exists'] = 'Źródło tej wiedzy nie istnieje.';
$lang['SupportManagerAiKnowledgeSources.!error.title.empty'] = 'Wprowadź tytuł źródła wiedzy.';
$lang['SupportManagerAiKnowledgeSources.!error.title.length'] = 'Tytuł źródła wiedzy nie może przekraczać 255 znaków.';
$lang['SupportManagerAiKnowledgeSources.!error.type.valid'] = 'Proszę wybrać prawidłowy typ źródła wiedzy.';
$lang['SupportManagerAiKnowledgeSources.statuses.error'] = 'Błąd';
$lang['SupportManagerAiKnowledgeSources.statuses.pending'] = 'W toku';
$lang['SupportManagerAiKnowledgeSources.statuses.synced'] = 'Zsynchronizowane';
$lang['SupportManagerAiKnowledgeSources.types.external'] = 'Dokumentacja zewnętrzna';
$lang['SupportManagerAiKnowledgeSources.types.kb_article'] = 'Artykuł z bazy wiedzy';
$lang['SupportManagerAiKnowledgeSources.types.kb_category'] = 'Kategoria bazy wiedzy';
$lang['SupportManagerAiKnowledgeSources.types.response'] = 'Wstępnie zdefiniowana odpowiedź';
$lang['SupportManagerAiKnowledgeSources.types.response_category'] = 'Wstępnie zdefiniowana kategoria odpowiedzi';
$lang['SupportManagerAiKnowledgeSources.types.ticket_examples'] = 'Przykłady zatwierdzonych biletów';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.count'] = 'Można wprowadzić nie więcej niż %1$s wykluczonych ścieżek.';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.valid'] = 'Wykluczona ścieżka „%1$s ” jest nieprawidłowa. Musi zaczynać się od znaku / lub * i nie może zawierać spacji.';
$lang['SupportManagerKnowledgeCrawlScope.!error.lang.valid'] = 'Proszę wybrać prawidłowy język dokumentacji.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.delay'] = 'Odstęp między żądaniami musi wynosić od %1$s do %2$s sekund, w krokach co 0,5 sekundy.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_depth'] = 'Głębokość linku musi być liczbą całkowitą z przedziału od %1$s do %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_page_kib'] = 'Limit rozmiaru strony musi być liczbą całkowitą wyrażoną w KiB, mieszczącą się w przedziale od %1$s do %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_pages'] = 'Maksymalna liczba stron musi być liczbą całkowitą z przedziału od %1$s do %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_run_mib'] = 'Limit pobierania na jedno przeszukiwanie musi być liczbą całkowitą wyrażoną w MiB, w zakresie od %1$s do %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.recrawl_days'] = 'Odstęp między ponownymi indeksowaniami musi być liczbą całkowitą wyrażoną w dniach, z zakresu od %1$s do %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_days'] = 'Liczba dni, przez które strony mają pozostawać bez aktualizacji, musi być liczbą całkowitą z przedziału od %1$s do %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_recrawl'] = 'Strony, które nie zostały zaktualizowane, muszą być przechowywane przez co najmniej tyle dni, ile wynosi interwał ponownego indeksowania.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.timeout'] = 'Limit czasu żądania musi być liczbą całkowitą wyrażoną w sekundach, w zakresie od %1$s do %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.count'] = 'Można wprowadzić nie więcej niż %1$s dozwolonych adresów URL.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.empty'] = 'Wprowadź co najmniej jeden dozwolony adres URL.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.query'] = 'Dopuszczalny adres URL „%1$s ” nie może zawierać ciągu zapytania.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.valid'] = 'Podany adres URL „%1$s ” jest nieprawidłowy: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.count'] = 'Dopuszczalna liczba parametrów zapytania nie może przekraczać %1$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.valid'] = 'Parametr zapytania „%1$s ” jest nieprawidłowy. Należy używać wyłącznie liter, cyfr oraz znaków _, -, [ i ].';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.count'] = 'Można wprowadzić nie więcej niż %1$s adresów URL początkowych.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.scope'] = 'Adres URL początkowy „%1$s ” nie znajduje się na liście dozwolonych adresów URL lub został z niej wykluczony.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.valid'] = 'Adres URL początkowy „%1$s ” jest nieprawidłowy: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.count'] = 'Można zgłosić nie więcej niż %1$s map stron.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.scope'] = 'Mapa witryny „%1$s ” musi znajdować się na jednej z dozwolonych stron.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.valid'] = 'Mapa strony „%1$s ” jest nieprawidłowa: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.tags.length'] = 'Długość tagów produktów nie może przekraczać 255 znaków.';


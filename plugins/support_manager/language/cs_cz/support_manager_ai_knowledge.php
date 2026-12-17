<?php
/**
 * Support Manager Ai Knowledge
 *
 * @package blesta
 * @subpackage blesta.language.cs_cz
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['SupportManagerAiKnowledge.!error.rebuild.failed'] = 'Nebylo možné spustit přestavbu indexu znalostí.';
$lang['SupportManagerAiKnowledge.notification.paused_message'] = 'Indexování znalostí v Support Manager AI bylo pozastaveno: %1$s. Návrhy generované umělou inteligencí se nebudou opírat o znalostní bázi, dokud nebude index znovu vytvořen.';
$lang['SupportManagerAiKnowledge.notification.paused_title'] = 'Indexování znalostí v oblasti umělé inteligence bylo pozastaveno';
$lang['SupportManagerAiKnowledge.pause_reasons.credits'] = 'Účet AI nemá dostatek kreditů';
$lang['SupportManagerAiKnowledge.pause_reasons.invalid_model'] = 'Vložený model není k dispozici';
$lang['SupportManagerAiKnowledge.pause_reasons.manual'] = 'Pozastaveno zaměstnanci';
$lang['SupportManagerAiKnowledge.pause_reasons.model_mismatch'] = 'Služba pro vkládání vrátila jiný model';
$lang['SupportManagerAiKnowledge.pause_reasons.token_cap'] = 'Byl dosažen měsíční limit pro vložení tokenů';
$lang['SupportManagerAiKnowledge.retrieval_statuses.degraded'] = 'Není podloženo (chybí podklady)';
$lang['SupportManagerAiKnowledge.retrieval_statuses.disabled'] = 'Znalosti deaktivovány';
$lang['SupportManagerAiKnowledge.retrieval_statuses.grounded'] = 'Uzemněný';
$lang['SupportManagerAiKnowledge.retrieval_statuses.insufficient'] = 'Nedostatečné důkazy';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.blocked'] = 'Blokováno souborem robots.txt';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.error'] = 'Chyba';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.excluded'] = 'Není povoleno';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.expired'] = 'Vypršela platnost';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.gone'] = 'Odstraněno';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.noindex'] = 'Nelze indexovat';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.ok'] = 'Načteno';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.queued'] = 'Ve frontě';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.redirected'] = 'Přesunuto';
$lang['SupportManagerAiKnowledgeDocuments.!error.document_id.approve'] = 'Tento informační dokument není v procesu schvalování.';
$lang['SupportManagerAiKnowledgeDocuments.statuses.active'] = 'Aktivní';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending'] = 'V řešení';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending_review'] = 'Čeká na posouzení';
$lang['SupportManagerAiKnowledgeDocuments.statuses.stale'] = 'Aktualizace';
$lang['SupportManagerAiKnowledgeDocuments.statuses.withdrawn'] = 'Staženo';
$lang['SupportManagerAiKnowledgeExamples.!error.ai_generated.flagged'] = 'Byla vybrána odpověď vygenerovaná umělou inteligencí. Ověřte prosím, zda příklad obsahuje obsah vygenerovaný umělou inteligencí.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.empty'] = 'Zadejte prosím odpověď.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.length'] = 'Délka odpovědi nesmí přesáhnout 20 000 znaků.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.approve'] = 'Schváleny mohou být pouze příklady čekající na posouzení.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.editable'] = 'Příklad neexistuje nebo byl zrušen.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.exists'] = 'Tento příklad neexistuje.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.reject'] = 'Odmítnuty mohou být pouze příklady čekající na posouzení.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.revoke'] = 'Tento příklad neexistuje nebo již byl zrušen.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.empty'] = 'Popište prosím, v čem spočívá problém.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.length'] = 'Popis úlohy nesmí přesáhnout délku 20 000 znaků.';
$lang['SupportManagerAiKnowledgeExamples.!error.reply_ids.valid'] = 'Vyberte prosím jednu nebo více odpovědí z tohoto tiketu. Poznámky a záznamy v protokolu nelze použít.';
$lang['SupportManagerAiKnowledgeExamples.!error.tags.length'] = 'Délka značek nesmí přesáhnout 255 znaků.';
$lang['SupportManagerAiKnowledgeExamples.!error.ticket_id.valid'] = 'Vyberte prosím platnou jízdenku.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.empty'] = 'Zadejte prosím název příkladu.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.length'] = 'Délka názvu příkladu nesmí přesáhnout 255 znaků.';
$lang['SupportManagerAiKnowledgeExamples.statuses.approved'] = 'Schváleno';
$lang['SupportManagerAiKnowledgeExamples.statuses.candidate'] = 'Čeká na posouzení';
$lang['SupportManagerAiKnowledgeExamples.statuses.rejected'] = 'Zamítnuto';
$lang['SupportManagerAiKnowledgeExamples.statuses.revoked'] = 'Zrušeno';
$lang['SupportManagerAiKnowledgeExamples.statuses.stale'] = 'Je třeba zkontrolovat';
$lang['SupportManagerAiKnowledgeGenerations.!error.dims.valid'] = 'Počet dimenzí vnoření je neplatný.';
$lang['SupportManagerAiKnowledgeGenerations.!error.model_id.empty'] = 'Je zapotřebí model vnoření.';
$lang['SupportManagerAiKnowledgeGenerations.statuses.active'] = 'Aktivní';
$lang['SupportManagerAiKnowledgeGenerations.statuses.building'] = 'Budova';
$lang['SupportManagerAiKnowledgeGenerations.statuses.retired'] = 'V důchodu';
$lang['SupportManagerAiKnowledgeJobs.!error.job_id.retry'] = 'Opakovat lze pouze úlohy, které selhaly nebo byly zrušeny.';
$lang['SupportManagerAiKnowledgeJobs.!error.type.valid'] = 'Neplatný úkol týkající se znalostí.';
$lang['SupportManagerAiKnowledgeJobs.statuses.cancelled'] = 'Zrušeno';
$lang['SupportManagerAiKnowledgeJobs.statuses.done'] = 'Hotovo';
$lang['SupportManagerAiKnowledgeJobs.statuses.failed'] = 'Neúspěšné';
$lang['SupportManagerAiKnowledgeJobs.statuses.queued'] = 'Ve frontě';
$lang['SupportManagerAiKnowledgeJobs.statuses.running'] = 'Běh';
$lang['SupportManagerAiKnowledgeJobs.types.crawl_source'] = 'Dokumentace k prohledávání';
$lang['SupportManagerAiKnowledgeJobs.types.embed_document'] = 'Obsah dokumentu';
$lang['SupportManagerAiKnowledgeJobs.types.purge_document'] = 'Odstranit dokument';
$lang['SupportManagerAiKnowledgeJobs.types.purge_generation'] = 'Vymazat index vyřazených položek';
$lang['SupportManagerAiKnowledgeJobs.types.rebuild_generation'] = 'Obnovit index';
$lang['SupportManagerAiKnowledgeJobs.types.sync_source'] = 'Zdroj synchronizace';
$lang['SupportManagerAiKnowledgeSources.!error.allow_in_replies.valid'] = 'Zvolte prosím, zda lze tento zdroj informací použít v odpovědích.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.required'] = 'Potvrďte prosím, že máte oprávnění k indexaci této dokumentace.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.staff'] = 'Oprávnění musí potvrdit některý ze zaměstnanců.';
$lang['SupportManagerAiKnowledgeSources.!error.auto_publish.valid'] = 'Zvolte prosím, zda obsah zdroje znalostí vyžaduje kontrolu.';
$lang['SupportManagerAiKnowledgeSources.!error.company_id.exists'] = 'Neplatné identifikační číslo společnosti.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_lang.exists'] = 'Vyberte prosím platný jazyk dokumentace.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_prefixes.public'] = 'Hostitel %1$s se nepodařilo převést na veřejnou adresu. Prohledávat lze pouze veřejné webové stránky.';
$lang['SupportManagerAiKnowledgeSources.!error.departments.valid'] = 'Vyberte prosím platná oddělení.';
$lang['SupportManagerAiKnowledgeSources.!error.enabled.valid'] = 'Zvolte prosím, zda má být zdroj znalostí povolen.';
$lang['SupportManagerAiKnowledgeSources.!error.include_subcategories.valid'] = 'Zvolte prosím, zda chcete zahrnout podkategorie.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.unique'] = 'Pro tuto položku již existuje zdroj informací.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.valid'] = 'Vyberte prosím platnou kategorii, článek nebo odpověď pro tento zdroj znalostí.';
$lang['SupportManagerAiKnowledgeSources.!error.source_id.exists'] = 'Tento zdroj informací neexistuje.';
$lang['SupportManagerAiKnowledgeSources.!error.title.empty'] = 'Zadejte prosím název zdroje informací.';
$lang['SupportManagerAiKnowledgeSources.!error.title.length'] = 'Název zdroje znalostí nesmí přesáhnout délku 255 znaků.';
$lang['SupportManagerAiKnowledgeSources.!error.type.valid'] = 'Vyberte prosím platný typ zdroje znalostí.';
$lang['SupportManagerAiKnowledgeSources.statuses.error'] = 'Chyba';
$lang['SupportManagerAiKnowledgeSources.statuses.pending'] = 'V řešení';
$lang['SupportManagerAiKnowledgeSources.statuses.synced'] = 'Synchronizováno';
$lang['SupportManagerAiKnowledgeSources.types.external'] = 'Externí dokumentace';
$lang['SupportManagerAiKnowledgeSources.types.kb_article'] = 'Článek v znalostní databázi';
$lang['SupportManagerAiKnowledgeSources.types.kb_category'] = 'Kategorie znalostní báze';
$lang['SupportManagerAiKnowledgeSources.types.response'] = 'Předdefinovaná odpověď';
$lang['SupportManagerAiKnowledgeSources.types.response_category'] = 'Předdefinovaná kategorie odpovědí';
$lang['SupportManagerAiKnowledgeSources.types.ticket_examples'] = 'Příklady schválených lístků';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.count'] = 'Lze zadat maximálně %1$s vyloučených cest.';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.valid'] = 'Vyloučená cesta „%1$s “ není platná. Musí začínat znakem / nebo * a nesmí obsahovat mezery.';
$lang['SupportManagerKnowledgeCrawlScope.!error.lang.valid'] = 'Vyberte prosím platný jazyk dokumentace.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.delay'] = 'Interval mezi jednotlivými požadavky musí být v rozmezí od %1$s do %2$s sekund, s krokem 0,5 sekundy.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_depth'] = 'Hloubka odkazu musí být celé číslo v rozmezí od %1$s do %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_page_kib'] = 'Limit velikosti stránky musí být celé číslo v KiB v rozmezí od %1$s do %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_pages'] = 'Maximální počet stránek musí být celé číslo v rozmezí od %1$s do %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_run_mib'] = 'Limit stahování na jedno procházení musí být celé číslo v MiB, a to v rozmezí od %1$s do %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.recrawl_days'] = 'Interval opakovaného procházení musí být celým počtem dnů v rozmezí od %1$s do %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_days'] = 'Počet dní, po které mají být stránky uchovávány bez aktualizace, musí být celé číslo v rozmezí od %1$s do %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_recrawl'] = 'Neaktualizované stránky je třeba uchovávat alespoň po dobu rovnající se intervalu opakovaného procházení.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.timeout'] = 'Časový limit požadavku musí být celé číslo vyjadřující počet sekund v rozsahu od %1$s do %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.count'] = 'Lze zadat maximálně %1$s povolených adres URL.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.empty'] = 'Zadejte prosím alespoň jednu povolenou URL adresu.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.query'] = 'Povolená adresa URL „%1$s “ nesmí obsahovat dotazový řetězec.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.valid'] = 'Zadaná adresa URL „%1$s “ není platná: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.count'] = 'Je povoleno maximálně %1$s dotazových parametrů.';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.valid'] = 'Parametr dotazu „%1$s “ není platný. Používejte pouze písmena, číslice a znaky _, -, [, ].';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.count'] = 'Lze zadat maximálně %1$s počátečních URL adres.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.scope'] = 'Počáteční adresa URL „%1$s “ není uvedena mezi povolenými adresami URL nebo je z seznamu vyloučena.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.valid'] = 'Počáteční adresa URL „%1$s “ není platná: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.count'] = 'Lze zadat maximálně %1$s sitemap.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.scope'] = 'Mapa stránek „%1$s “ musí být umístěna na jedné z povolených stránek.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.valid'] = 'Mapa stránek „%1$s “ není platná: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.tags.length'] = 'Délka štítků produktů nesmí přesáhnout 255 znaků.';


<?php
/**
 * Support Manager Ai Knowledge
 *
 * @package blesta
 * @subpackage blesta.language.sv_se
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['SupportManagerAiKnowledge.!error.rebuild.failed'] = 'Det gick inte att starta ombyggnaden av kunskapsindexet.';
$lang['SupportManagerAiKnowledge.notification.paused_message'] = 'Indexeringen av kunskap i Support Manager AI har pausats: %1$s. AI-utkast baseras inte på kunskap förrän indexet har byggts upp på nytt.';
$lang['SupportManagerAiKnowledge.notification.paused_title'] = 'Indexeringen av AI-kunskap har pausats';
$lang['SupportManagerAiKnowledge.pause_reasons.credits'] = 'Det finns inte tillräckligt med krediter på AI-kontot';
$lang['SupportManagerAiKnowledge.pause_reasons.invalid_model'] = 'Inbäddningsmodellen är inte tillgänglig';
$lang['SupportManagerAiKnowledge.pause_reasons.manual'] = 'Pausad av personalen';
$lang['SupportManagerAiKnowledge.pause_reasons.model_mismatch'] = 'Inbäddningstjänsten returnerade en annan modell';
$lang['SupportManagerAiKnowledge.pause_reasons.token_cap'] = 'Den månatliga gränsen för inbäddningstoken har uppnåtts';
$lang['SupportManagerAiKnowledge.retrieval_statuses.degraded'] = 'Ingen grund (ingen information tillgänglig)';
$lang['SupportManagerAiKnowledge.retrieval_statuses.disabled'] = 'Kunskapsbegränsad';
$lang['SupportManagerAiKnowledge.retrieval_statuses.grounded'] = 'Jordad';
$lang['SupportManagerAiKnowledge.retrieval_statuses.insufficient'] = 'Otillräckliga bevis';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.blocked'] = 'Blockerad av robots.txt';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.error'] = 'Fel';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.excluded'] = 'Tillåtet';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.expired'] = 'Har gått ut';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.gone'] = 'Borttagen';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.noindex'] = 'Kan inte indexeras';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.ok'] = 'Hämtad';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.queued'] = 'I kö';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.redirected'] = 'Flyttad';
$lang['SupportManagerAiKnowledgeDocuments.!error.document_id.approve'] = 'Kunskapsdokumentet väntar inte på granskning.';
$lang['SupportManagerAiKnowledgeDocuments.statuses.active'] = 'Aktiv';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending'] = 'Väntar på beslut';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending_review'] = 'Väntar på granskning';
$lang['SupportManagerAiKnowledgeDocuments.statuses.stale'] = 'Uppdatering';
$lang['SupportManagerAiKnowledgeDocuments.statuses.withdrawn'] = 'Återkallad';
$lang['SupportManagerAiKnowledgeExamples.!error.ai_generated.flagged'] = 'Ett AI-genererat svar har valts ut. Kontrollera att exemplet innehåller AI-genererat innehåll.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.empty'] = 'Ange svaret.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.length'] = 'Svaret får inte vara längre än 20 000 tecken.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.approve'] = 'Endast exempel som väntar på granskning kan godkännas.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.editable'] = 'Exemplet finns inte eller har återkallats.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.exists'] = 'Exemplet finns inte.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.reject'] = 'Endast exempel som väntar på granskning kan avvisas.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.revoke'] = 'Exemplet finns inte eller har redan återkallats.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.empty'] = 'Beskriv gärna problemet.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.length'] = 'Problembeskrivningen får inte vara längre än 20 000 tecken.';
$lang['SupportManagerAiKnowledgeExamples.!error.reply_ids.valid'] = 'Välj ett eller flera svar från detta ärende. Anteckningar och loggposter kan inte användas.';
$lang['SupportManagerAiKnowledgeExamples.!error.tags.length'] = 'Taggarna får inte vara längre än 255 tecken.';
$lang['SupportManagerAiKnowledgeExamples.!error.ticket_id.valid'] = 'Välj en giltig biljett.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.empty'] = 'Ange en rubrik för exemplet.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.length'] = 'Exemplet på titel får inte vara längre än 255 tecken.';
$lang['SupportManagerAiKnowledgeExamples.statuses.approved'] = 'Godkänt';
$lang['SupportManagerAiKnowledgeExamples.statuses.candidate'] = 'Väntar på granskning';
$lang['SupportManagerAiKnowledgeExamples.statuses.rejected'] = 'Avvisad';
$lang['SupportManagerAiKnowledgeExamples.statuses.revoked'] = 'Återkallad';
$lang['SupportManagerAiKnowledgeExamples.statuses.stale'] = 'Behöver granskas';
$lang['SupportManagerAiKnowledgeGenerations.!error.dims.valid'] = 'Antalet inbäddningsdimensioner är ogiltigt.';
$lang['SupportManagerAiKnowledgeGenerations.!error.model_id.empty'] = 'En inbäddningsmodell krävs.';
$lang['SupportManagerAiKnowledgeGenerations.statuses.active'] = 'Aktiv';
$lang['SupportManagerAiKnowledgeGenerations.statuses.building'] = 'Byggnad';
$lang['SupportManagerAiKnowledgeGenerations.statuses.retired'] = 'Pensionerad';
$lang['SupportManagerAiKnowledgeJobs.!error.job_id.retry'] = 'Endast jobb som misslyckats eller avbrutits kan försökas igen.';
$lang['SupportManagerAiKnowledgeJobs.!error.type.valid'] = 'Ogiltigt kunskapsuppdrag.';
$lang['SupportManagerAiKnowledgeJobs.statuses.cancelled'] = 'Inställt';
$lang['SupportManagerAiKnowledgeJobs.statuses.done'] = 'Klart';
$lang['SupportManagerAiKnowledgeJobs.statuses.failed'] = 'Misslyckades';
$lang['SupportManagerAiKnowledgeJobs.statuses.queued'] = 'I kö';
$lang['SupportManagerAiKnowledgeJobs.statuses.running'] = 'Löpning';
$lang['SupportManagerAiKnowledgeJobs.types.crawl_source'] = 'Dokumentation om sökrobotar';
$lang['SupportManagerAiKnowledgeJobs.types.embed_document'] = 'Indexdokument';
$lang['SupportManagerAiKnowledgeJobs.types.purge_document'] = 'Rensa dokument';
$lang['SupportManagerAiKnowledgeJobs.types.purge_generation'] = 'Rensa bort inaktiva index';
$lang['SupportManagerAiKnowledgeJobs.types.rebuild_generation'] = 'Återuppbygg index';
$lang['SupportManagerAiKnowledgeJobs.types.sync_source'] = 'Synkroniseringskälla';
$lang['SupportManagerAiKnowledgeSources.!error.allow_in_replies.valid'] = 'Välj om kunskapskällan får användas i svaren.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.required'] = 'Bekräfta att du har behörighet att indexera denna dokumentation.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.staff'] = 'Godkännandet måste bekräftas av en anställd.';
$lang['SupportManagerAiKnowledgeSources.!error.auto_publish.valid'] = 'Välj om innehållet i kunskapskällan behöver granskas.';
$lang['SupportManagerAiKnowledgeSources.!error.company_id.exists'] = 'Ogiltigt företags-ID.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_lang.exists'] = 'Välj ett giltigt språk för dokumentationen.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_prefixes.public'] = 'Värdadressen %1$s kunde inte omvandlas till en offentlig adress. Endast offentliga webbplatser kan indexeras.';
$lang['SupportManagerAiKnowledgeSources.!error.departments.valid'] = 'Välj gärna giltiga avdelningar.';
$lang['SupportManagerAiKnowledgeSources.!error.enabled.valid'] = 'Välj om kunskapskällan ska vara aktiverad.';
$lang['SupportManagerAiKnowledgeSources.!error.include_subcategories.valid'] = 'Välj om du vill inkludera underkategorier.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.unique'] = 'Det finns redan en kunskapskälla för denna artikel.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.valid'] = 'Välj en giltig kategori, artikel eller svar för denna kunskapskälla.';
$lang['SupportManagerAiKnowledgeSources.!error.source_id.exists'] = 'Källan finns inte.';
$lang['SupportManagerAiKnowledgeSources.!error.title.empty'] = 'Ange en titel för kunskapskällan.';
$lang['SupportManagerAiKnowledgeSources.!error.title.length'] = 'Titeln på kunskapskällan får inte vara längre än 255 tecken.';
$lang['SupportManagerAiKnowledgeSources.!error.type.valid'] = 'Välj en giltig typ av kunskapskälla.';
$lang['SupportManagerAiKnowledgeSources.statuses.error'] = 'Fel';
$lang['SupportManagerAiKnowledgeSources.statuses.pending'] = 'Väntar på beslut';
$lang['SupportManagerAiKnowledgeSources.statuses.synced'] = 'Synkroniserad';
$lang['SupportManagerAiKnowledgeSources.types.external'] = 'Extern dokumentation';
$lang['SupportManagerAiKnowledgeSources.types.kb_article'] = 'Artikel i kunskapsbasen';
$lang['SupportManagerAiKnowledgeSources.types.kb_category'] = 'Kategori i kunskapsbasen';
$lang['SupportManagerAiKnowledgeSources.types.response'] = 'Fördefinierat svar';
$lang['SupportManagerAiKnowledgeSources.types.response_category'] = 'Fördefinierad svarskategori';
$lang['SupportManagerAiKnowledgeSources.types.ticket_examples'] = 'Exempel på godkända biljetter';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.count'] = 'Högst %1$s uteslutna sökvägar får anges.';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.valid'] = 'Den uteslutna sökvägen ”%1$s ” är ogiltig. Den måste börja med / eller * och får inte innehålla mellanslag.';
$lang['SupportManagerKnowledgeCrawlScope.!error.lang.valid'] = 'Välj ett giltigt språk för dokumentationen.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.delay'] = 'Tidsintervallet mellan förfrågningarna måste ligga mellan %1$s och %2$s sekunder, i steg om 0,5 sekunder.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_depth'] = 'Länkens djup måste vara ett heltal mellan %1$s och %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_page_kib'] = 'Gränsen för sidstorlek måste vara ett heltal i KiB, från %1$s till %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_pages'] = 'Det maximala antalet sidor måste vara ett heltal mellan %1$s och %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_run_mib'] = 'Nedladdningsgränsen per genomsökning måste vara ett heltal i MiB, från %1$s till %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.recrawl_days'] = 'Intervallet för omindexering måste vara ett heltal i dagar, från %1$s till %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_days'] = 'Antalet dagar som sidor ska behållas utan uppdatering måste vara ett heltal mellan %1$s och %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_recrawl'] = 'Sidor som inte har uppdaterats måste sparas i minst lika många dagar som intervallet för omindexering.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.timeout'] = 'Timeouten för begäran måste anges som ett heltal i sekunder, från %1$s till %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.count'] = 'Högst %1$s tillåtna webbadresser får anges.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.empty'] = 'Ange minst en giltig URL.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.query'] = 'Den tillåtna URL:en ”%1$s ” får inte innehålla någon frågesträng.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.valid'] = 'Den angivna URL:en ”%1$s ” är ogiltig: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.count'] = 'Högst %1$s sökparametrar får tillåtas.';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.valid'] = 'Sökparametern ”%1$s ” är ogiltig. Använd endast bokstäver, siffror och tecknen _, -, [ och ].';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.count'] = 'Högst %1$s start-URL:er får anges.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.scope'] = 'Start-URL:en ”%1$s ” ingår inte bland de tillåtna URL:erna eller har undantagits.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.valid'] = 'Start-URL:en ”%1$s ” är ogiltig: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.count'] = 'Högst %1$s webbplatskartor får registreras.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.scope'] = 'Sitemap-filen ”%1$s ” måste finnas på en av de tillåtna webbplatserna.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.valid'] = 'Sitemap-filen ”%1$s ” är ogiltig: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.tags.length'] = 'Produktetiketterna får inte vara längre än 255 tecken.';


<?php
/**
 * Support Manager Ai Knowledge
 *
 * @package blesta
 * @subpackage blesta.language.da_dk
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['SupportManagerAiKnowledge.!error.rebuild.failed'] = 'Det var ikke muligt at starte genopbygningen af videnindekset.';
$lang['SupportManagerAiKnowledge.notification.paused_message'] = 'Indekseringen af viden i Support Manager AI er sat på pause: %1$s. AI-udkast er ikke baseret på viden, før indekset er genopbygget.';
$lang['SupportManagerAiKnowledge.notification.paused_title'] = 'Indeksering af AI-viden er sat på pause';
$lang['SupportManagerAiKnowledge.pause_reasons.credits'] = 'Der er ikke nok kreditter på AI-kontoen';
$lang['SupportManagerAiKnowledge.pause_reasons.invalid_model'] = 'Indlejringsmodellen er ikke tilgængelig';
$lang['SupportManagerAiKnowledge.pause_reasons.manual'] = 'Sat på pause af personalet';
$lang['SupportManagerAiKnowledge.pause_reasons.model_mismatch'] = 'Indlejringstjenesten returnerede en anden model';
$lang['SupportManagerAiKnowledge.pause_reasons.token_cap'] = 'Den månedlige grænse for indlejrings-tokens er nået';
$lang['SupportManagerAiKnowledge.retrieval_statuses.degraded'] = 'Ikke dokumenteret (ingen tilgængelig viden)';
$lang['SupportManagerAiKnowledge.retrieval_statuses.disabled'] = 'Viden deaktiveret';
$lang['SupportManagerAiKnowledge.retrieval_statuses.grounded'] = 'Jordforbundet';
$lang['SupportManagerAiKnowledge.retrieval_statuses.insufficient'] = 'Utilstrækkelige beviser';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.blocked'] = 'Blokeret af robots.txt';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.error'] = 'Fejl';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.excluded'] = 'Ikke tilladt';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.expired'] = 'Udløbet';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.gone'] = 'Fjernet';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.noindex'] = 'Kan ikke indekseres';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.ok'] = 'Hentet';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.queued'] = 'I kø';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.redirected'] = 'Flyttet';
$lang['SupportManagerAiKnowledgeDocuments.!error.document_id.approve'] = 'Videnartiklen afventer ikke gennemgang.';
$lang['SupportManagerAiKnowledgeDocuments.statuses.active'] = 'Aktiv';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending'] = 'Afventer';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending_review'] = 'Afventer gennemgang';
$lang['SupportManagerAiKnowledgeDocuments.statuses.stale'] = 'Opdatering';
$lang['SupportManagerAiKnowledgeDocuments.statuses.withdrawn'] = 'Tilbagetrukket';
$lang['SupportManagerAiKnowledgeExamples.!error.ai_generated.flagged'] = 'Der er valgt et AI-genereret svar. Bekræft venligst, at eksemplet indeholder AI-genereret indhold.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.empty'] = 'Indtast venligst svaret.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.length'] = 'Svaret må ikke være længere end 20.000 tegn.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.approve'] = 'Kun eksempler, der afventer gennemgang, kan godkendes.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.editable'] = 'Eksemplet findes ikke eller er blevet tilbagekaldt.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.exists'] = 'Eksemplet findes ikke.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.reject'] = 'Kun eksempler, der afventer gennemgang, kan afvises.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.revoke'] = 'Eksemplet findes ikke eller er allerede blevet tilbagekaldt.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.empty'] = 'Beskriv venligst problemet.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.length'] = 'Problembeskrivelsen må ikke være længere end 20.000 tegn.';
$lang['SupportManagerAiKnowledgeExamples.!error.reply_ids.valid'] = 'Vælg venligst et eller flere svar fra denne sag. Noter og logindtastninger kan ikke anvendes.';
$lang['SupportManagerAiKnowledgeExamples.!error.tags.length'] = 'Mærkerne må ikke være længere end 255 tegn.';
$lang['SupportManagerAiKnowledgeExamples.!error.ticket_id.valid'] = 'Vælg venligst en gyldig billet.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.empty'] = 'Indtast venligst en titel til eksemplet.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.length'] = 'Eksemplet på titlen må ikke være længere end 255 tegn.';
$lang['SupportManagerAiKnowledgeExamples.statuses.approved'] = 'Godkendt';
$lang['SupportManagerAiKnowledgeExamples.statuses.candidate'] = 'Afventer gennemgang';
$lang['SupportManagerAiKnowledgeExamples.statuses.rejected'] = 'Afvist';
$lang['SupportManagerAiKnowledgeExamples.statuses.revoked'] = 'Tilbagekaldt';
$lang['SupportManagerAiKnowledgeExamples.statuses.stale'] = 'Skal gennemgås';
$lang['SupportManagerAiKnowledgeGenerations.!error.dims.valid'] = 'Antallet af indlejringsdimensioner er ugyldigt.';
$lang['SupportManagerAiKnowledgeGenerations.!error.model_id.empty'] = 'Der kræves en indlejringsmodel.';
$lang['SupportManagerAiKnowledgeGenerations.statuses.active'] = 'Aktiv';
$lang['SupportManagerAiKnowledgeGenerations.statuses.building'] = 'Bygning';
$lang['SupportManagerAiKnowledgeGenerations.statuses.retired'] = 'Pensioneret';
$lang['SupportManagerAiKnowledgeJobs.!error.job_id.retry'] = 'Kun opgaver, der er mislykkedes eller blevet annulleret, kan forsøges igen.';
$lang['SupportManagerAiKnowledgeJobs.!error.type.valid'] = 'Ugyldig videnopgave.';
$lang['SupportManagerAiKnowledgeJobs.statuses.cancelled'] = 'Aflyst';
$lang['SupportManagerAiKnowledgeJobs.statuses.done'] = 'Færdig';
$lang['SupportManagerAiKnowledgeJobs.statuses.failed'] = 'Mislykket';
$lang['SupportManagerAiKnowledgeJobs.statuses.queued'] = 'I kø';
$lang['SupportManagerAiKnowledgeJobs.statuses.running'] = 'Løb';
$lang['SupportManagerAiKnowledgeJobs.types.crawl_source'] = 'Dokumentation om crawling';
$lang['SupportManagerAiKnowledgeJobs.types.embed_document'] = 'Indeksdokument';
$lang['SupportManagerAiKnowledgeJobs.types.purge_document'] = 'Slet dokument';
$lang['SupportManagerAiKnowledgeJobs.types.purge_generation'] = 'Ryd indeks over udgåede poster';
$lang['SupportManagerAiKnowledgeJobs.types.rebuild_generation'] = 'Genopbyg indeks';
$lang['SupportManagerAiKnowledgeJobs.types.sync_source'] = 'Synkroniseringskilde';
$lang['SupportManagerAiKnowledgeSources.!error.allow_in_replies.valid'] = 'Vælg venligst, om videnkilden må bruges i svarene.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.required'] = 'Bekræft venligst, at du har tilladelse til at indeksere denne dokumentation.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.staff'] = 'Godkendelsen skal bekræftes af en medarbejder.';
$lang['SupportManagerAiKnowledgeSources.!error.auto_publish.valid'] = 'Vælg venligst, om indholdet fra videnskilden skal gennemgås.';
$lang['SupportManagerAiKnowledgeSources.!error.company_id.exists'] = 'Ugyldigt virksomheds-ID.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_lang.exists'] = 'Vælg venligst et gyldigt sprog til dokumentationen.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_prefixes.public'] = 'Værtsadressen %1$s kunne ikke omdannes til en offentlig adresse. Kun offentlige hjemmesider kan indekseres.';
$lang['SupportManagerAiKnowledgeSources.!error.departments.valid'] = 'Vælg venligst gyldige afdelinger.';
$lang['SupportManagerAiKnowledgeSources.!error.enabled.valid'] = 'Vælg venligst, om videnskilden skal være aktiveret.';
$lang['SupportManagerAiKnowledgeSources.!error.include_subcategories.valid'] = 'Vælg venligst, om der skal medtages underkategorier.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.unique'] = 'Der findes allerede en videnkilde til dette emne.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.valid'] = 'Vælg venligst en gyldig kategori, artikel eller svar til denne videnskilde.';
$lang['SupportManagerAiKnowledgeSources.!error.source_id.exists'] = 'Kilden findes ikke.';
$lang['SupportManagerAiKnowledgeSources.!error.title.empty'] = 'Indtast venligst en titel til videnskilden.';
$lang['SupportManagerAiKnowledgeSources.!error.title.length'] = 'Titlen på videnskilden må ikke være længere end 255 tegn.';
$lang['SupportManagerAiKnowledgeSources.!error.type.valid'] = 'Vælg venligst en gyldig type videnskilde.';
$lang['SupportManagerAiKnowledgeSources.statuses.error'] = 'Fejl';
$lang['SupportManagerAiKnowledgeSources.statuses.pending'] = 'Afventer';
$lang['SupportManagerAiKnowledgeSources.statuses.synced'] = 'Synkroniseret';
$lang['SupportManagerAiKnowledgeSources.types.external'] = 'Ekstern dokumentation';
$lang['SupportManagerAiKnowledgeSources.types.kb_article'] = 'Artikel i vidensdatabasen';
$lang['SupportManagerAiKnowledgeSources.types.kb_category'] = 'Kategori i vidensdatabasen';
$lang['SupportManagerAiKnowledgeSources.types.response'] = 'Foruddefineret svar';
$lang['SupportManagerAiKnowledgeSources.types.response_category'] = 'Foruddefineret svarkategori';
$lang['SupportManagerAiKnowledgeSources.types.ticket_examples'] = 'Eksempler på godkendte billetter';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.count'] = 'Der må højst indtastes %1$s udelukkede stier.';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.valid'] = 'Den udelukkede sti »%1$s « er ikke gyldig. Den skal begynde med / eller * og må ikke indeholde mellemrum.';
$lang['SupportManagerKnowledgeCrawlScope.!error.lang.valid'] = 'Vælg venligst et gyldigt sprog til dokumentationen.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.delay'] = 'Der skal være et interval på mellem %1$s og %2$s sekunder mellem anmodningerne, i trin på 0,5 sekunder.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_depth'] = 'Linkdybden skal være et heltal mellem %1$s og %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_page_kib'] = 'Grænsen for sidestørrelsen skal være et helt tal i KiB, der ligger mellem %1$s og %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_pages'] = 'Det maksimale antal sider skal være et heltal mellem %1$s og %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_run_mib'] = 'Downloadgrænsen pr. gennemgang skal være et heltal i MiB fra %1$s til %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.recrawl_days'] = 'Intervallet mellem genindekseringer skal være et helt tal i antal dage, fra %1$s til %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_days'] = 'Antallet af dage, hvor siderne skal forblive uopdaterede, skal være et heltal mellem %1$s og %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_recrawl'] = 'Sider, der ikke er blevet opdateret, skal opbevares i mindst lige så mange dage som intervallet mellem genindekseringerne.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.timeout'] = 'Timeout-værdien for anmodningen skal være et heltal i sekunder, fra %1$s til %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.count'] = 'Der må højst indtastes %1$s tilladte URL-adresser.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.empty'] = 'Indtast venligst mindst én tilladt URL.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.query'] = 'Den tilladte URL »%1$s « må ikke indeholde en forespørgselsstreng.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.valid'] = 'Den angivne URL "%1$s" er ikke gyldig: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.count'] = 'Der må højst tillades %1$s søgeparametre.';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.valid'] = 'Forespørgselsparameteren »%1$s « er ikke gyldig. Brug kun bogstaver, tal og tegnene _, -, [ og ].';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.count'] = 'Der må højst indtastes %1$s start-URL’er.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.scope'] = 'Start-URL’en »%1$s « er ikke blandt de tilladte URL’er, eller den er udelukket.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.valid'] = 'Start-URL’en „%1$s “ er ugyldig: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.count'] = 'Der må højst indtastes %1$s sitemaps.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.scope'] = 'Sitemapet »%1$s « skal være placeret på et af de tilladte websteder.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.valid'] = 'Sitemapet »%1$s « er ugyldigt: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.tags.length'] = 'Produktmærkerne må ikke være længere end 255 tegn.';


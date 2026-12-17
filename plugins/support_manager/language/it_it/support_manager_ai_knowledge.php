<?php
/**
 * Support Manager Ai Knowledge
 *
 * @package blesta
 * @subpackage blesta.language.it_it
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['SupportManagerAiKnowledge.!error.rebuild.failed'] = 'Non è stato possibile avviare la ricostruzione dell\'indice delle conoscenze.';
$lang['SupportManagerAiKnowledge.notification.paused_message'] = 'L\'indicizzazione delle conoscenze di Support Manager AI è stata sospesa: %1$s. Le bozze generate dall\'IA non si basano sulle conoscenze finché l\'indice non verrà ricostruito.';
$lang['SupportManagerAiKnowledge.notification.paused_title'] = 'Indicizzazione delle conoscenze sull\'IA sospesa';
$lang['SupportManagerAiKnowledge.pause_reasons.credits'] = 'L\'account AI non dispone di crediti sufficienti';
$lang['SupportManagerAiKnowledge.pause_reasons.invalid_model'] = 'Il modello di incorporamento non è disponibile';
$lang['SupportManagerAiKnowledge.pause_reasons.manual'] = 'Messo in pausa dal personale';
$lang['SupportManagerAiKnowledge.pause_reasons.model_mismatch'] = 'Il servizio di integrazione ha restituito un modello diverso';
$lang['SupportManagerAiKnowledge.pause_reasons.token_cap'] = 'È stato raggiunto il limite mensile dei token di incorporamento';
$lang['SupportManagerAiKnowledge.retrieval_statuses.degraded'] = 'Non verificato (informazioni non disponibili)';
$lang['SupportManagerAiKnowledge.retrieval_statuses.disabled'] = 'Conoscenza disabilitata';
$lang['SupportManagerAiKnowledge.retrieval_statuses.grounded'] = 'A terra';
$lang['SupportManagerAiKnowledge.retrieval_statuses.insufficient'] = 'Prove insufficienti';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.blocked'] = 'Bloccato dal file robots.txt';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.error'] = 'Errore';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.excluded'] = 'Non consentito';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.expired'] = 'Scaduto';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.gone'] = 'Rimosso';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.noindex'] = 'Non indicizzabile';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.ok'] = 'Recuperato';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.queued'] = 'In coda';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.redirected'] = 'Spostato';
$lang['SupportManagerAiKnowledgeDocuments.!error.document_id.approve'] = 'Il documento informativo non è in attesa di revisione.';
$lang['SupportManagerAiKnowledgeDocuments.statuses.active'] = 'Attivo';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending'] = 'In sospeso';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending_review'] = 'In attesa di revisione';
$lang['SupportManagerAiKnowledgeDocuments.statuses.stale'] = 'Aggiornamento';
$lang['SupportManagerAiKnowledgeDocuments.statuses.withdrawn'] = 'Ritirato';
$lang['SupportManagerAiKnowledgeExamples.!error.ai_generated.flagged'] = 'È stata selezionata una risposta generata dall\'intelligenza artificiale. Si prega di confermare che l\'esempio contenga contenuti generati dall\'intelligenza artificiale.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.empty'] = 'Inserisci la risposta.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.length'] = 'La risposta non può superare i 20.000 caratteri.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.approve'] = 'Possono essere approvati solo gli esempi in attesa di revisione.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.editable'] = 'L\'esempio non esiste o è stato revocato.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.exists'] = 'L\'esempio non esiste.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.reject'] = 'Possono essere respinti solo gli esempi in attesa di revisione.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.revoke'] = 'L\'esempio non esiste o è già stato revocato.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.empty'] = 'Descrivi il problema.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.length'] = 'La descrizione del problema non deve superare i 20.000 caratteri.';
$lang['SupportManagerAiKnowledgeExamples.!error.reply_ids.valid'] = 'Seleziona una o più risposte da questo ticket. Non è possibile utilizzare note e voci di registro.';
$lang['SupportManagerAiKnowledgeExamples.!error.tags.length'] = 'I tag non possono superare i 255 caratteri.';
$lang['SupportManagerAiKnowledgeExamples.!error.ticket_id.valid'] = 'Seleziona un biglietto valido.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.empty'] = 'Inserisci un titolo per l\'esempio.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.length'] = 'Il titolo dell\'esempio non può superare i 255 caratteri.';
$lang['SupportManagerAiKnowledgeExamples.statuses.approved'] = 'Approvato';
$lang['SupportManagerAiKnowledgeExamples.statuses.candidate'] = 'In attesa di revisione';
$lang['SupportManagerAiKnowledgeExamples.statuses.rejected'] = 'Rifiutato';
$lang['SupportManagerAiKnowledgeExamples.statuses.revoked'] = 'Revocato';
$lang['SupportManagerAiKnowledgeExamples.statuses.stale'] = 'Da rivedere';
$lang['SupportManagerAiKnowledgeGenerations.!error.dims.valid'] = 'Il numero di dimensioni di incorporamento non è valido.';
$lang['SupportManagerAiKnowledgeGenerations.!error.model_id.empty'] = 'È necessario un modello di incorporamento.';
$lang['SupportManagerAiKnowledgeGenerations.statuses.active'] = 'Attivo';
$lang['SupportManagerAiKnowledgeGenerations.statuses.building'] = 'Edificio';
$lang['SupportManagerAiKnowledgeGenerations.statuses.retired'] = 'In pensione';
$lang['SupportManagerAiKnowledgeJobs.!error.job_id.retry'] = 'È possibile riprovare solo i lavori non riusciti o annullati.';
$lang['SupportManagerAiKnowledgeJobs.!error.type.valid'] = 'Operazione relativa alla conoscenza non valida.';
$lang['SupportManagerAiKnowledgeJobs.statuses.cancelled'] = 'Annullato';
$lang['SupportManagerAiKnowledgeJobs.statuses.done'] = 'Fatto';
$lang['SupportManagerAiKnowledgeJobs.statuses.failed'] = 'Fallito';
$lang['SupportManagerAiKnowledgeJobs.statuses.queued'] = 'In coda';
$lang['SupportManagerAiKnowledgeJobs.statuses.running'] = 'Corsa';
$lang['SupportManagerAiKnowledgeJobs.types.crawl_source'] = 'Documentazione su Crawl';
$lang['SupportManagerAiKnowledgeJobs.types.embed_document'] = 'Indice del documento';
$lang['SupportManagerAiKnowledgeJobs.types.purge_document'] = 'Elimina documento';
$lang['SupportManagerAiKnowledgeJobs.types.purge_generation'] = 'Elimina l\'indice in disuso';
$lang['SupportManagerAiKnowledgeJobs.types.rebuild_generation'] = 'Ricostruisci indice';
$lang['SupportManagerAiKnowledgeJobs.types.sync_source'] = 'Sorgente di sincronizzazione';
$lang['SupportManagerAiKnowledgeSources.!error.allow_in_replies.valid'] = 'Scegli se la fonte delle informazioni può essere utilizzata nelle risposte.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.required'] = 'Si prega di confermare di essere autorizzati a indicizzare questa documentazione.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.staff'] = 'L\'autorizzazione deve essere confermata da un membro del personale.';
$lang['SupportManagerAiKnowledgeSources.!error.auto_publish.valid'] = 'Si prega di indicare se i contenuti della fonte di conoscenza richiedono una revisione.';
$lang['SupportManagerAiKnowledgeSources.!error.company_id.exists'] = 'ID azienda non valido.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_lang.exists'] = 'Seleziona una lingua valida per la documentazione.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_prefixes.public'] = 'Non è stato possibile risolvere l\'host %1$s in un indirizzo pubblico. È possibile eseguire la scansione solo dei siti web pubblici.';
$lang['SupportManagerAiKnowledgeSources.!error.departments.valid'] = 'Selezionare dipartimenti validi.';
$lang['SupportManagerAiKnowledgeSources.!error.enabled.valid'] = 'Si prega di scegliere se abilitare o meno la fonte di conoscenza.';
$lang['SupportManagerAiKnowledgeSources.!error.include_subcategories.valid'] = 'Scegli se includere le sottocategorie.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.unique'] = 'Esiste già una fonte di informazioni relativa a questo articolo.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.valid'] = 'Seleziona una categoria, un articolo o una risposta validi per questa fonte di informazioni.';
$lang['SupportManagerAiKnowledgeSources.!error.source_id.exists'] = 'La fonte di informazioni non esiste.';
$lang['SupportManagerAiKnowledgeSources.!error.title.empty'] = 'Inserisci un titolo per la fonte di conoscenza.';
$lang['SupportManagerAiKnowledgeSources.!error.title.length'] = 'Il titolo della fonte di conoscenza non può superare i 255 caratteri.';
$lang['SupportManagerAiKnowledgeSources.!error.type.valid'] = 'Seleziona un tipo di fonte di conoscenza valido.';
$lang['SupportManagerAiKnowledgeSources.statuses.error'] = 'Errore';
$lang['SupportManagerAiKnowledgeSources.statuses.pending'] = 'In sospeso';
$lang['SupportManagerAiKnowledgeSources.statuses.synced'] = 'Sincronizzato';
$lang['SupportManagerAiKnowledgeSources.types.external'] = 'Documentazione esterna';
$lang['SupportManagerAiKnowledgeSources.types.kb_article'] = 'Articolo della Knowledge Base';
$lang['SupportManagerAiKnowledgeSources.types.kb_category'] = 'Categoria della Knowledge Base';
$lang['SupportManagerAiKnowledgeSources.types.response'] = 'Risposta predefinita';
$lang['SupportManagerAiKnowledgeSources.types.response_category'] = 'Categoria di risposta predefinita';
$lang['SupportManagerAiKnowledgeSources.types.ticket_examples'] = 'Esempi di biglietti approvati';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.count'] = 'È possibile inserire non più di %1$s percorsi esclusi.';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.valid'] = 'Il percorso escluso "%1$s" non è valido. Deve iniziare con / o * e non può contenere spazi.';
$lang['SupportManagerKnowledgeCrawlScope.!error.lang.valid'] = 'Seleziona una lingua valida per la documentazione.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.delay'] = 'L\'intervallo tra le richieste deve essere compreso tra %1$s e %2$s secondi, con incrementi di 0,5 secondi.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_depth'] = 'La profondità del collegamento deve essere un numero intero compreso tra %1$s e %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_page_kib'] = 'Il limite di dimensione della pagina deve essere un numero intero di KiB compreso tra %1$s e %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_pages'] = 'Il numero massimo di pagine deve essere un numero intero compreso tra %1$s e %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_run_mib'] = 'Il limite di download per ogni scansione deve essere un numero intero espresso in MiB, compreso tra %1$s e %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.recrawl_days'] = 'L\'intervallo di ricrawling deve essere un numero intero di giorni compreso tra %1$s e %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_days'] = 'Il numero di giorni per cui conservare le pagine non aggiornate deve essere un numero intero compreso tra %1$s e %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_recrawl'] = 'Le pagine non aggiornate devono essere conservate per un numero di giorni almeno pari all\'intervallo di ricrawling.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.timeout'] = 'Il timeout della richiesta deve essere un numero intero di secondi, compreso tra %1$s e %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.count'] = 'È possibile inserire non più di %1$s URL consentiti.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.empty'] = 'Inserisci almeno un URL valido.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.query'] = 'L\'URL consentito "%1$s" non può contenere una stringa di query.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.valid'] = 'L\'URL consentito "%1$s" non è valido: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.count'] = 'È consentito un numero massimo di %1$s parametri di query.';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.valid'] = 'Il parametro di query "%1$s" non è valido. Utilizza solo lettere, numeri e i caratteri _, -, [, ].';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.count'] = 'È possibile inserire al massimo %1$s URL di partenza.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.scope'] = 'L\'URL di partenza "%1$s" non figura tra gli URL consentiti oppure è stato escluso.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.valid'] = 'L\'URL di partenza "%1$s" non è valido: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.count'] = 'È possibile inserire non più di %1$s mappe del sito.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.scope'] = 'La mappa del sito "%1$s" deve trovarsi su uno dei siti consentiti.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.valid'] = 'La mappa del sito "%1$s" non è valida: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.tags.length'] = 'La lunghezza dei tag dei prodotti non può superare i 255 caratteri.';


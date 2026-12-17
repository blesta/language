<?php
/**
 * Support Manager Ai Knowledge
 *
 * @package blesta
 * @subpackage blesta.language.ro_ro
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['SupportManagerAiKnowledge.!error.rebuild.failed'] = 'Nu s-a putut iniția reconstrucția indexului de cunoștințe.';
$lang['SupportManagerAiKnowledge.notification.paused_message'] = 'Indexarea cunoștințelor de către Support Manager AI a fost suspendată: %1$s. Proiectele generate de AI nu se bazează pe cunoștințe până la refacerea indexului.';
$lang['SupportManagerAiKnowledge.notification.paused_title'] = 'Indexarea cunoștințelor privind IA a fost suspendată';
$lang['SupportManagerAiKnowledge.pause_reasons.credits'] = 'Contul AI nu dispune de suficiente credite';
$lang['SupportManagerAiKnowledge.pause_reasons.invalid_model'] = 'Modelul de încorporare nu este disponibil';
$lang['SupportManagerAiKnowledge.pause_reasons.manual'] = 'Oprit de personal';
$lang['SupportManagerAiKnowledge.pause_reasons.model_mismatch'] = 'Serviciul de încorporare a returnat un model diferit';
$lang['SupportManagerAiKnowledge.pause_reasons.token_cap'] = 'S-a atins limita lunară pentru tokenurile de încorporare';
$lang['SupportManagerAiKnowledge.retrieval_statuses.degraded'] = 'Nu se aplică (informații indisponibile)';
$lang['SupportManagerAiKnowledge.retrieval_statuses.disabled'] = 'Cunoștințe dezactivate';
$lang['SupportManagerAiKnowledge.retrieval_statuses.grounded'] = 'La sol';
$lang['SupportManagerAiKnowledge.retrieval_statuses.insufficient'] = 'Dovezi insuficiente';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.blocked'] = 'Blocat de fișierul robots.txt';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.error'] = 'Eroare';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.excluded'] = 'Interzis';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.expired'] = 'Expirat';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.gone'] = 'Eliminat';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.noindex'] = 'Nu poate fi indexat';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.ok'] = 'Preluat';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.queued'] = 'În așteptare';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.redirected'] = 'Mutată';
$lang['SupportManagerAiKnowledgeDocuments.!error.document_id.approve'] = 'Documentul informativ nu este în așteptare pentru revizuire.';
$lang['SupportManagerAiKnowledgeDocuments.statuses.active'] = 'Activ';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending'] = 'În așteptare';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending_review'] = 'În așteptarea evaluării';
$lang['SupportManagerAiKnowledgeDocuments.statuses.stale'] = 'Actualizare';
$lang['SupportManagerAiKnowledgeDocuments.statuses.withdrawn'] = 'Retras';
$lang['SupportManagerAiKnowledgeExamples.!error.ai_generated.flagged'] = 'A fost selectat un răspuns generat de IA. Vă rugăm să confirmați că exemplul include conținut generat de IA.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.empty'] = 'Vă rugăm să introduceți răspunsul.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.length'] = 'Răspunsul nu poate depăși 20.000 de caractere.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.approve'] = 'Pot fi aprobate numai exemplele care așteaptă revizuire.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.editable'] = 'Exemplul nu există sau a fost revocat.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.exists'] = 'Exemplul nu există.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.reject'] = 'Pot fi respinse doar exemplele care așteaptă să fie verificate.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.revoke'] = 'Exemplul nu există sau a fost deja revocat.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.empty'] = 'Vă rugăm să descrieți problema.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.length'] = 'Descrierea problemei nu poate depăși 20.000 de caractere.';
$lang['SupportManagerAiKnowledgeExamples.!error.reply_ids.valid'] = 'Vă rugăm să selectați unul sau mai multe răspunsuri din acest tichet. Notele și înregistrările din jurnal nu pot fi utilizate.';
$lang['SupportManagerAiKnowledgeExamples.!error.tags.length'] = 'Etichetele nu pot depăși 255 de caractere.';
$lang['SupportManagerAiKnowledgeExamples.!error.ticket_id.valid'] = 'Vă rugăm să selectați un bilet valabil.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.empty'] = 'Vă rugăm să introduceți un titlu pentru exemplu.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.length'] = 'Titlul exemplului nu poate depăși 255 de caractere.';
$lang['SupportManagerAiKnowledgeExamples.statuses.approved'] = 'Aprobat';
$lang['SupportManagerAiKnowledgeExamples.statuses.candidate'] = 'În așteptarea evaluării';
$lang['SupportManagerAiKnowledgeExamples.statuses.rejected'] = 'Respins';
$lang['SupportManagerAiKnowledgeExamples.statuses.revoked'] = 'Revocat';
$lang['SupportManagerAiKnowledgeExamples.statuses.stale'] = 'Necesită revizuire';
$lang['SupportManagerAiKnowledgeGenerations.!error.dims.valid'] = 'Numărul de dimensiuni de încorporare este nevalid.';
$lang['SupportManagerAiKnowledgeGenerations.!error.model_id.empty'] = 'Este necesar un model de încorporare.';
$lang['SupportManagerAiKnowledgeGenerations.statuses.active'] = 'Activ';
$lang['SupportManagerAiKnowledgeGenerations.statuses.building'] = 'Clădire';
$lang['SupportManagerAiKnowledgeGenerations.statuses.retired'] = 'Pensionat';
$lang['SupportManagerAiKnowledgeJobs.!error.job_id.retry'] = 'Se pot relua doar sarcinile eșuate sau anulate.';
$lang['SupportManagerAiKnowledgeJobs.!error.type.valid'] = 'Sarcină de cunoaștere nevalidă.';
$lang['SupportManagerAiKnowledgeJobs.statuses.cancelled'] = 'Anulat';
$lang['SupportManagerAiKnowledgeJobs.statuses.done'] = 'Gata';
$lang['SupportManagerAiKnowledgeJobs.statuses.failed'] = 'Eșec';
$lang['SupportManagerAiKnowledgeJobs.statuses.queued'] = 'În așteptare';
$lang['SupportManagerAiKnowledgeJobs.statuses.running'] = 'Alergare';
$lang['SupportManagerAiKnowledgeJobs.types.crawl_source'] = 'Documentație privind indexarea';
$lang['SupportManagerAiKnowledgeJobs.types.embed_document'] = 'Documentul index';
$lang['SupportManagerAiKnowledgeJobs.types.purge_document'] = 'Ștergere document';
$lang['SupportManagerAiKnowledgeJobs.types.purge_generation'] = 'Ștergerea indexului retras';
$lang['SupportManagerAiKnowledgeJobs.types.rebuild_generation'] = 'Reconstruire index';
$lang['SupportManagerAiKnowledgeJobs.types.sync_source'] = 'Sursă de sincronizare';
$lang['SupportManagerAiKnowledgeSources.!error.allow_in_replies.valid'] = 'Vă rugăm să alegeți dacă sursa de informații poate fi utilizată în răspunsuri.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.required'] = 'Vă rugăm să confirmați că sunteți autorizat să indexați această documentație.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.staff'] = 'Autorizarea trebuie confirmată de un membru al personalului.';
$lang['SupportManagerAiKnowledgeSources.!error.auto_publish.valid'] = 'Vă rugăm să alegeți dacă conținutul sursei de cunoștințe necesită revizuire.';
$lang['SupportManagerAiKnowledgeSources.!error.company_id.exists'] = 'Codul de identificare al companiei este invalid.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_lang.exists'] = 'Vă rugăm să selectați o limbă validă pentru documentație.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_prefixes.public'] = 'Nu s-a putut identifica o adresă publică pentru gazda %1$s. Numai site-urile web publice pot fi indexate.';
$lang['SupportManagerAiKnowledgeSources.!error.departments.valid'] = 'Vă rugăm să selectați departamente valide.';
$lang['SupportManagerAiKnowledgeSources.!error.enabled.valid'] = 'Vă rugăm să selectați dacă sursa de cunoștințe este activată.';
$lang['SupportManagerAiKnowledgeSources.!error.include_subcategories.valid'] = 'Vă rugăm să alegeți dacă doriți să includeți subcategorii.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.unique'] = 'Există deja o sursă de informații pentru acest articol.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.valid'] = 'Vă rugăm să selectați o categorie, un articol sau un răspuns valid pentru această sursă de informații.';
$lang['SupportManagerAiKnowledgeSources.!error.source_id.exists'] = 'Sursa de informații nu există.';
$lang['SupportManagerAiKnowledgeSources.!error.title.empty'] = 'Vă rugăm să introduceți un titlu pentru sursa de informații.';
$lang['SupportManagerAiKnowledgeSources.!error.title.length'] = 'Titlul sursei de cunoștințe nu poate depăși 255 de caractere.';
$lang['SupportManagerAiKnowledgeSources.!error.type.valid'] = 'Vă rugăm să selectați un tip valid de sursă de cunoștințe.';
$lang['SupportManagerAiKnowledgeSources.statuses.error'] = 'Eroare';
$lang['SupportManagerAiKnowledgeSources.statuses.pending'] = 'În așteptare';
$lang['SupportManagerAiKnowledgeSources.statuses.synced'] = 'Sincronizat';
$lang['SupportManagerAiKnowledgeSources.types.external'] = 'Documentație externă';
$lang['SupportManagerAiKnowledgeSources.types.kb_article'] = 'Articol din baza de cunoștințe';
$lang['SupportManagerAiKnowledgeSources.types.kb_category'] = 'Categorie din baza de cunoștințe';
$lang['SupportManagerAiKnowledgeSources.types.response'] = 'Răspuns predefinit';
$lang['SupportManagerAiKnowledgeSources.types.response_category'] = 'Categorie de răspuns predefinită';
$lang['SupportManagerAiKnowledgeSources.types.ticket_examples'] = 'Exemple de bilete aprobate';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.count'] = 'Nu se pot introduce mai mult de %1$s de trasee excluse.';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.valid'] = 'Calea exclusă „%1$s ” nu este validă. Aceasta trebuie să înceapă cu / sau * și nu poate conține spații.';
$lang['SupportManagerKnowledgeCrawlScope.!error.lang.valid'] = 'Vă rugăm să selectați o limbă validă pentru documentație.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.delay'] = 'Intervalul dintre cereri trebuie să fie cuprins între %1$s și %2$s secunde, în pași de 0,5 secunde.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_depth'] = 'Adâncimea legăturii trebuie să fie un număr întreg cuprins între %1$s și %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_page_kib'] = 'Limita dimensiunii paginii trebuie să fie un număr întreg de KiB, cuprins între %1$s și %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_pages'] = 'Numărul maxim de pagini trebuie să fie un număr întreg cuprins între %1$s și %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_run_mib'] = 'Limita de descărcare pe fiecare proces de indexare trebuie să fie un număr întreg de MiB, cuprins între %1$s și %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.recrawl_days'] = 'Intervalul de reindexare trebuie să fie un număr întreg de zile, cuprins între %1$s și %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_days'] = 'Numărul de zile pentru care trebuie păstrate paginile neactualizate trebuie să fie un număr întreg cuprins între %1$s și %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_recrawl'] = 'Paginile neactualizate trebuie păstrate cel puțin atât timp cât durează intervalul de reindexare.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.timeout'] = 'Timpul de expirare al cererii trebuie să fie un număr întreg de secunde, cuprins între %1$s și %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.count'] = 'Nu se pot introduce mai mult de %1$s de adrese URL permise.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.empty'] = 'Vă rugăm să introduceți cel puțin o adresă URL validă.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.query'] = 'Adresa URL permisă „%1$s ” nu poate conține un șir de interogare.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.valid'] = 'Adresa URL permisă „%1$s ” nu este validă: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.count'] = 'Nu pot fi permise mai mult de %1$s parametri de interogare.';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.valid'] = 'Parametrul de căutare „%1$s ” nu este valid. Utilizați numai litere, cifre și caracterele _, -, [, ].';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.count'] = 'Nu se pot introduce mai mult de URL-uri de pornire de tipul „ %1$s ”.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.scope'] = 'Adresa URL de pornire „%1$s ” nu se regăsește printre adresele URL permise sau este exclusă.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.valid'] = 'Adresa URL de pornire „%1$s ” nu este validă: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.count'] = 'Nu se pot introduce mai mult de %1$s sitemap-uri.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.scope'] = 'Harta site-ului „%1$s ” trebuie să se afle pe unul dintre site-urile permise.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.valid'] = 'Harta site-ului „%1$s ” nu este validă: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.tags.length'] = 'Etichetele produselor nu pot depăși 255 de caractere.';


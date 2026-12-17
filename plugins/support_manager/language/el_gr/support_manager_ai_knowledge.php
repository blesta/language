<?php
/**
 * Support Manager Ai Knowledge
 *
 * @package blesta
 * @subpackage blesta.language.el_gr
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['SupportManagerAiKnowledge.!error.rebuild.failed'] = 'Δεν ήταν δυνατή η έναρξη της αναδημιουργίας του δείκτη γνώσης.';
$lang['SupportManagerAiKnowledge.notification.paused_message'] = 'Η ευρετηρίαση γνώσεων του Support Manager AI έχει τεθεί σε αναστολή: %1$s. Τα προσχέδια που δημιουργούνται από την τεχνητή νοημοσύνη δεν βασίζονται σε γνώσεις έως ότου αναδημιουργηθεί το ευρετήριο.';
$lang['SupportManagerAiKnowledge.notification.paused_title'] = 'Η ευρετηρίαση γνώσεων τεχνητής νοημοσύνης έχει τεθεί σε αναστολή';
$lang['SupportManagerAiKnowledge.pause_reasons.credits'] = 'Ο λογαριασμός AI δεν διαθέτει επαρκή πίστωση';
$lang['SupportManagerAiKnowledge.pause_reasons.invalid_model'] = 'Το μοντέλο ενσωμάτωσης δεν είναι διαθέσιμο';
$lang['SupportManagerAiKnowledge.pause_reasons.manual'] = 'Αναστολή από το προσωπικό';
$lang['SupportManagerAiKnowledge.pause_reasons.model_mismatch'] = 'Η υπηρεσία ενσωμάτωσης επέστρεψε ένα διαφορετικό μοντέλο';
$lang['SupportManagerAiKnowledge.pause_reasons.token_cap'] = 'Επιτεύχθηκε το μηνιαίο όριο των token ενσωμάτωσης';
$lang['SupportManagerAiKnowledge.retrieval_statuses.degraded'] = 'Δεν έχει βάση (δεν υπάρχουν διαθέσιμα στοιχεία)';
$lang['SupportManagerAiKnowledge.retrieval_statuses.disabled'] = 'Η λειτουργία «Γνώσεις» είναι απενεργοποιημένη';
$lang['SupportManagerAiKnowledge.retrieval_statuses.grounded'] = 'Στερεωμένο';
$lang['SupportManagerAiKnowledge.retrieval_statuses.insufficient'] = 'Ανεπαρκή στοιχεία';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.blocked'] = 'Αποκλείεται από το αρχείο robots.txt';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.error'] = 'Σφάλμα';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.excluded'] = 'Δεν επιτρέπεται';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.expired'] = 'Έχει λήξει';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.gone'] = 'Διαγράφηκε';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.noindex'] = 'Δεν υπόκειται σε ευρετηρίαση';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.ok'] = 'Λήφθηκε';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.queued'] = 'Σε αναμονή';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.redirected'] = 'Μετακινήθηκε';
$lang['SupportManagerAiKnowledgeDocuments.!error.document_id.approve'] = 'Το έγγραφο γνώσεων δεν βρίσκεται σε αναμονή για έλεγχο.';
$lang['SupportManagerAiKnowledgeDocuments.statuses.active'] = 'Ενεργό';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending'] = 'Σε εκκρεμότητα';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending_review'] = 'Σε αναμονή αξιολόγησης';
$lang['SupportManagerAiKnowledgeDocuments.statuses.stale'] = 'Ενημέρωση';
$lang['SupportManagerAiKnowledgeDocuments.statuses.withdrawn'] = 'Αποσύρθηκε';
$lang['SupportManagerAiKnowledgeExamples.!error.ai_generated.flagged'] = 'Επιλέχθηκε μια απάντηση που δημιουργήθηκε από τεχνητή νοημοσύνη. Παρακαλώ επιβεβαιώστε ότι το παράδειγμα περιλαμβάνει περιεχόμενο που δημιουργήθηκε από τεχνητή νοημοσύνη.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.empty'] = 'Παρακαλώ εισάγετε την απάντηση.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.length'] = 'Το μήκος της απάντησης δεν πρέπει να υπερβαίνει τους 20.000 χαρακτήρες.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.approve'] = 'Μόνο τα παραδείγματα που βρίσκονται σε αναμονή για έλεγχο μπορούν να εγκριθούν.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.editable'] = 'Το παράδειγμα δεν υπάρχει ή έχει ανακληθεί.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.exists'] = 'Το παράδειγμα δεν υπάρχει.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.reject'] = 'Μόνο τα παραδείγματα που βρίσκονται σε αναμονή για έλεγχο ενδέχεται να απορριφθούν.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.revoke'] = 'Το παράδειγμα δεν υπάρχει ή έχει ήδη ανακληθεί.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.empty'] = 'Παρακαλώ περιγράψτε το πρόβλημα.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.length'] = 'Το μήκος της περιγραφής του προβλήματος δεν πρέπει να υπερβαίνει τους 20.000 χαρακτήρες.';
$lang['SupportManagerAiKnowledgeExamples.!error.reply_ids.valid'] = 'Παρακαλώ επιλέξτε μία ή περισσότερες απαντήσεις από αυτό το αίτημα. Δεν είναι δυνατή η χρήση σημειώσεων και καταχωρήσεων καταγραφής.';
$lang['SupportManagerAiKnowledgeExamples.!error.tags.length'] = 'Το μήκος των ετικετών δεν πρέπει να υπερβαίνει τους 255 χαρακτήρες.';
$lang['SupportManagerAiKnowledgeExamples.!error.ticket_id.valid'] = 'Παρακαλώ επιλέξτε ένα έγκυρο εισιτήριο.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.empty'] = 'Παρακαλώ εισάγετε έναν τίτλο για το παράδειγμα.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.length'] = 'Ο τίτλος του παραδείγματος δεν πρέπει να υπερβαίνει τα 255 χαρακτήρες.';
$lang['SupportManagerAiKnowledgeExamples.statuses.approved'] = 'Εγκρίθηκε';
$lang['SupportManagerAiKnowledgeExamples.statuses.candidate'] = 'Σε αναμονή αξιολόγησης';
$lang['SupportManagerAiKnowledgeExamples.statuses.rejected'] = 'Απορρίφθηκε';
$lang['SupportManagerAiKnowledgeExamples.statuses.revoked'] = 'Ακυρώθηκε';
$lang['SupportManagerAiKnowledgeExamples.statuses.stale'] = 'Χρειάζεται έλεγχος';
$lang['SupportManagerAiKnowledgeGenerations.!error.dims.valid'] = 'Ο αριθμός των διαστάσεων ενσωμάτωσης δεν είναι έγκυρος.';
$lang['SupportManagerAiKnowledgeGenerations.!error.model_id.empty'] = 'Απαιτείται ένα μοντέλο ενσωμάτωσης.';
$lang['SupportManagerAiKnowledgeGenerations.statuses.active'] = 'Ενεργό';
$lang['SupportManagerAiKnowledgeGenerations.statuses.building'] = 'Κτίριο';
$lang['SupportManagerAiKnowledgeGenerations.statuses.retired'] = 'Συνταξιούχος';
$lang['SupportManagerAiKnowledgeJobs.!error.job_id.retry'] = 'Μόνο οι εργασίες που απέτυχαν ή ακυρώθηκαν μπορούν να εκτελεστούν εκ νέου.';
$lang['SupportManagerAiKnowledgeJobs.!error.type.valid'] = 'Η εργασία γνώσης δεν είναι έγκυρη.';
$lang['SupportManagerAiKnowledgeJobs.statuses.cancelled'] = 'Ακυρώθηκε';
$lang['SupportManagerAiKnowledgeJobs.statuses.done'] = 'Τέλος';
$lang['SupportManagerAiKnowledgeJobs.statuses.failed'] = 'Αποτυχία';
$lang['SupportManagerAiKnowledgeJobs.statuses.queued'] = 'Σε αναμονή';
$lang['SupportManagerAiKnowledgeJobs.statuses.running'] = 'Τρέξιμο';
$lang['SupportManagerAiKnowledgeJobs.types.crawl_source'] = 'Τεκμηρίωση Crawl';
$lang['SupportManagerAiKnowledgeJobs.types.embed_document'] = 'Ευρετήριο εγγράφων';
$lang['SupportManagerAiKnowledgeJobs.types.purge_document'] = 'Διαγραφή εγγράφου';
$lang['SupportManagerAiKnowledgeJobs.types.purge_generation'] = 'Εκκαθάριση αποσυρμένου ευρετηρίου';
$lang['SupportManagerAiKnowledgeJobs.types.rebuild_generation'] = 'Επαναδημιουργία ευρετηρίου';
$lang['SupportManagerAiKnowledgeJobs.types.sync_source'] = 'Πηγή συγχρονισμού';
$lang['SupportManagerAiKnowledgeSources.!error.allow_in_replies.valid'] = 'Παρακαλώ επιλέξτε αν η πηγή πληροφοριών μπορεί να χρησιμοποιηθεί στις απαντήσεις.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.required'] = 'Παρακαλούμε επιβεβαιώστε ότι διαθέτετε την εξουσιοδότηση να καταχωρίσετε την παρούσα τεκμηρίωση.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.staff'] = 'Η έγκριση πρέπει να επιβεβαιωθεί από μέλος του προσωπικού.';
$lang['SupportManagerAiKnowledgeSources.!error.auto_publish.valid'] = 'Παρακαλώ επιλέξτε αν το περιεχόμενο της πηγής γνώσης απαιτεί έλεγχο.';
$lang['SupportManagerAiKnowledgeSources.!error.company_id.exists'] = 'Μη έγκυρος αριθμός μητρώου εταιρείας.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_lang.exists'] = 'Παρακαλώ επιλέξτε μια έγκυρη γλώσσα για την τεκμηρίωση.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_prefixes.public'] = 'Δεν ήταν δυνατή η αντιστοίχιση του διακομιστή %1$s σε μια δημόσια διεύθυνση. Μόνο οι δημόσιοι ιστότοποι μπορούν να ανιχνευθούν.';
$lang['SupportManagerAiKnowledgeSources.!error.departments.valid'] = 'Παρακαλώ επιλέξτε έγκυρα τμήματα.';
$lang['SupportManagerAiKnowledgeSources.!error.enabled.valid'] = 'Παρακαλώ επιλέξτε αν η πηγή γνώσης είναι ενεργοποιημένη.';
$lang['SupportManagerAiKnowledgeSources.!error.include_subcategories.valid'] = 'Παρακαλώ επιλέξτε αν θέλετε να συμπεριλάβετε υποκατηγορίες.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.unique'] = 'Υπάρχει ήδη μια πηγή πληροφοριών για αυτό το στοιχείο.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.valid'] = 'Παρακαλώ επιλέξτε μια έγκυρη κατηγορία, ένα άρθρο ή μια απάντηση για αυτή την πηγή γνώσης.';
$lang['SupportManagerAiKnowledgeSources.!error.source_id.exists'] = 'Η πηγή πληροφοριών δεν υπάρχει.';
$lang['SupportManagerAiKnowledgeSources.!error.title.empty'] = 'Παρακαλώ εισάγετε έναν τίτλο για την πηγή γνώσης.';
$lang['SupportManagerAiKnowledgeSources.!error.title.length'] = 'Ο τίτλος της πηγής γνώσης δεν πρέπει να υπερβαίνει τους 255 χαρακτήρες.';
$lang['SupportManagerAiKnowledgeSources.!error.type.valid'] = 'Παρακαλώ επιλέξτε έναν έγκυρο τύπο πηγής γνώσης.';
$lang['SupportManagerAiKnowledgeSources.statuses.error'] = 'Σφάλμα';
$lang['SupportManagerAiKnowledgeSources.statuses.pending'] = 'Σε εκκρεμότητα';
$lang['SupportManagerAiKnowledgeSources.statuses.synced'] = 'Συγχρονισμένο';
$lang['SupportManagerAiKnowledgeSources.types.external'] = 'Εξωτερική τεκμηρίωση';
$lang['SupportManagerAiKnowledgeSources.types.kb_article'] = 'Άρθρο της Βάσης Γνώσης';
$lang['SupportManagerAiKnowledgeSources.types.kb_category'] = 'Κατηγορία βάσης γνώσεων';
$lang['SupportManagerAiKnowledgeSources.types.response'] = 'Προκαθορισμένη απάντηση';
$lang['SupportManagerAiKnowledgeSources.types.response_category'] = 'Προκαθορισμένη κατηγορία απάντησης';
$lang['SupportManagerAiKnowledgeSources.types.ticket_examples'] = 'Παραδείγματα εγκεκριμένων εισιτηρίων';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.count'] = 'Δεν επιτρέπεται η εισαγωγή περισσότερων από %1$s εξαιρούμενων διαδρομών.';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.valid'] = 'Η διαδρομή που αποκλείστηκε «%1$s » δεν είναι έγκυρη. Πρέπει να ξεκινά με / ή * και δεν επιτρέπεται να περιέχει κενά.';
$lang['SupportManagerKnowledgeCrawlScope.!error.lang.valid'] = 'Παρακαλώ επιλέξτε μια έγκυρη γλώσσα για την τεκμηρίωση.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.delay'] = 'Το χρονικό διάστημα μεταξύ των αιτήσεων πρέπει να κυμαίνεται από %1$s έως %2$s δευτερόλεπτα, σε βήματα των 0,5 δευτερολέπτων.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_depth'] = 'Το βάθος του συνδέσμου πρέπει να είναι ακέραιος αριθμός, από το %1$s έως το %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_page_kib'] = 'Το όριο μεγέθους της σελίδας πρέπει να είναι ακέραιος αριθμός KiB, από %1$s έως %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_pages'] = 'Ο μέγιστος αριθμός σελίδων πρέπει να είναι ακέραιος αριθμός από το %1$s έως το %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_run_mib'] = 'Το όριο λήψης ανά ανίχνευση πρέπει να είναι ένας ακέραιος αριθμός MiB, από %1$s έως %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.recrawl_days'] = 'Το διάστημα επανασάρωσης πρέπει να είναι ένας ακέραιος αριθμός ημερών, από %1$s έως %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_days'] = 'Ο αριθμός των ημερών κατά τις οποίες θα παραμένουν οι σελίδες χωρίς ανανέωση πρέπει να είναι ακέραιος αριθμός από το %1$s έως το %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_recrawl'] = 'Οι σελίδες που δεν έχουν ανανεωθεί πρέπει να διατηρούνται για τουλάχιστον τόσες ημέρες όσες και το διάστημα μεταξύ των επαναληπτικών ανιχνεύσεων.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.timeout'] = 'Το χρονικό όριο της αίτησης πρέπει να είναι ένας ακέραιος αριθμός δευτερολέπτων, από %1$s έως %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.count'] = 'Δεν επιτρέπεται η εισαγωγή περισσότερων από %1$s URL.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.empty'] = 'Παρακαλώ εισάγετε τουλάχιστον μία επιτρεπόμενη διεύθυνση URL.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.query'] = 'Η επιτρεπόμενη διεύθυνση URL «%1$s » δεν επιτρέπεται να περιέχει συμβολοσειρά ερωτήματος.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.valid'] = 'Η URL που έχει εισαχθεί «%1$s » δεν είναι έγκυρη: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.count'] = 'Δεν επιτρέπονται περισσότερες από %1$s παράμετροι ερωτήματος.';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.valid'] = 'Η παράμετρος ερωτήματος «%1$s » δεν είναι έγκυρη. Χρησιμοποιήστε μόνο γράμματα, αριθμούς και τους χαρακτήρες _, -, [, ].';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.count'] = 'Δεν επιτρέπεται η εισαγωγή περισσότερων από %1$s αρχικών διευθύνσεων URL.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.scope'] = 'Η διεύθυνση URL εκκίνησης «%1$s » δεν περιλαμβάνεται στις επιτρεπόμενες διευθύνσεις URL ή έχει εξαιρεθεί.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.valid'] = 'Η διεύθυνση URL εκκίνησης «%1$s » δεν είναι έγκυρη: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.count'] = 'Δεν επιτρέπεται η καταχώριση περισσότερων από %1$s χαρτών ιστότοπου.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.scope'] = 'Ο χάρτης ιστότοπου «%1$s » πρέπει να βρίσκεται σε έναν από τους επιτρεπόμενους ιστότοπους.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.valid'] = 'Ο χάρτης ιστότοπου «%1$s » δεν είναι έγκυρος: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.tags.length'] = 'Το μήκος των ετικετών προϊόντων δεν πρέπει να υπερβαίνει τους 255 χαρακτήρες.';


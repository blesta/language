<?php
/**
 * Support Manager Ai Knowledge
 *
 * @package blesta
 * @subpackage blesta.language.fr_fr
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['SupportManagerAiKnowledge.!error.rebuild.failed'] = 'La reconstruction de l\'index des connaissances n\'a pas pu être lancée.';
$lang['SupportManagerAiKnowledge.notification.paused_message'] = 'L\'indexation des connaissances de Support Manager AI a été suspendue : %1$s. Les brouillons générés par l\'IA ne s\'appuient pas sur ces connaissances tant que l\'index n\'aura pas été reconstitué.';
$lang['SupportManagerAiKnowledge.notification.paused_title'] = 'Indexation des connaissances en IA suspendue';
$lang['SupportManagerAiKnowledge.pause_reasons.credits'] = 'Le compte IA ne dispose pas de suffisamment de crédits';
$lang['SupportManagerAiKnowledge.pause_reasons.invalid_model'] = 'Le modèle d\'intégration n\'est pas disponible';
$lang['SupportManagerAiKnowledge.pause_reasons.manual'] = 'Suspendu par le personnel';
$lang['SupportManagerAiKnowledge.pause_reasons.model_mismatch'] = 'Le service d\'intégration a renvoyé un modèle différent';
$lang['SupportManagerAiKnowledge.pause_reasons.token_cap'] = 'La limite mensuelle de jetons d\'intégration a été atteinte';
$lang['SupportManagerAiKnowledge.retrieval_statuses.degraded'] = 'Non étayé (informations indisponibles)';
$lang['SupportManagerAiKnowledge.retrieval_statuses.disabled'] = 'Connaissances désactivées';
$lang['SupportManagerAiKnowledge.retrieval_statuses.grounded'] = 'Pris au piège';
$lang['SupportManagerAiKnowledge.retrieval_statuses.insufficient'] = 'Preuves insuffisantes';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.blocked'] = 'Bloqué par le fichier robots.txt';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.error'] = 'Erreur';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.excluded'] = 'Interdit';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.expired'] = 'Périmé';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.gone'] = 'Supprimé';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.noindex'] = 'Non indexable';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.ok'] = 'Récupéré';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.queued'] = 'En attente';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.redirected'] = 'Déplacé';
$lang['SupportManagerAiKnowledgeDocuments.!error.document_id.approve'] = 'Le document de connaissances n\'est pas en attente de révision.';
$lang['SupportManagerAiKnowledgeDocuments.statuses.active'] = 'Actif';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending'] = 'En attente';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending_review'] = 'En attente de révision';
$lang['SupportManagerAiKnowledgeDocuments.statuses.stale'] = 'Mise à jour';
$lang['SupportManagerAiKnowledgeDocuments.statuses.withdrawn'] = 'Retiré';
$lang['SupportManagerAiKnowledgeExamples.!error.ai_generated.flagged'] = 'Une réponse générée par l\'IA a été sélectionnée. Veuillez confirmer que l\'exemple contient du contenu généré par l\'IA.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.empty'] = 'Veuillez saisir la réponse.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.length'] = 'La réponse ne doit pas dépasser 20 000 caractères.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.approve'] = 'Seuls les exemples en attente de validation peuvent être approuvés.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.editable'] = 'L\'exemple n\'existe pas ou a été supprimé.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.exists'] = 'Cet exemple n\'existe pas.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.reject'] = 'Seuls les exemples en attente de validation peuvent être rejetés.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.revoke'] = 'L\'exemple n\'existe pas ou a déjà été supprimé.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.empty'] = 'Veuillez décrire le problème.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.length'] = 'La description du problème ne doit pas dépasser 20 000 caractères.';
$lang['SupportManagerAiKnowledgeExamples.!error.reply_ids.valid'] = 'Veuillez sélectionner une ou plusieurs réponses parmi celles de ce ticket. Les notes et les entrées du journal ne peuvent pas être utilisées.';
$lang['SupportManagerAiKnowledgeExamples.!error.tags.length'] = 'La longueur des balises ne doit pas dépasser 255 caractères.';
$lang['SupportManagerAiKnowledgeExamples.!error.ticket_id.valid'] = 'Veuillez sélectionner un billet valide.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.empty'] = 'Veuillez saisir un titre pour cet exemple.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.length'] = 'Le titre de l\'exemple ne doit pas dépasser 255 caractères.';
$lang['SupportManagerAiKnowledgeExamples.statuses.approved'] = 'Approuvé';
$lang['SupportManagerAiKnowledgeExamples.statuses.candidate'] = 'En attente de révision';
$lang['SupportManagerAiKnowledgeExamples.statuses.rejected'] = 'Rejeté';
$lang['SupportManagerAiKnowledgeExamples.statuses.revoked'] = 'Révoqué';
$lang['SupportManagerAiKnowledgeExamples.statuses.stale'] = 'À vérifier';
$lang['SupportManagerAiKnowledgeGenerations.!error.dims.valid'] = 'Le nombre de dimensions d\'intégration n\'est pas valide.';
$lang['SupportManagerAiKnowledgeGenerations.!error.model_id.empty'] = 'Un modèle d\'intégration est nécessaire.';
$lang['SupportManagerAiKnowledgeGenerations.statuses.active'] = 'Actif';
$lang['SupportManagerAiKnowledgeGenerations.statuses.building'] = 'Bâtiment';
$lang['SupportManagerAiKnowledgeGenerations.statuses.retired'] = 'À la retraite';
$lang['SupportManagerAiKnowledgeJobs.!error.job_id.retry'] = 'Seules les tâches ayant échoué ou ayant été annulées peuvent faire l\'objet d\'une nouvelle tentative.';
$lang['SupportManagerAiKnowledgeJobs.!error.type.valid'] = 'Tâche de connaissance non valide.';
$lang['SupportManagerAiKnowledgeJobs.statuses.cancelled'] = 'Annulé';
$lang['SupportManagerAiKnowledgeJobs.statuses.done'] = 'C\'est fait';
$lang['SupportManagerAiKnowledgeJobs.statuses.failed'] = 'Échec';
$lang['SupportManagerAiKnowledgeJobs.statuses.queued'] = 'En attente';
$lang['SupportManagerAiKnowledgeJobs.statuses.running'] = 'Course à pied';
$lang['SupportManagerAiKnowledgeJobs.types.crawl_source'] = 'Documentation sur le crawl';
$lang['SupportManagerAiKnowledgeJobs.types.embed_document'] = 'Document d\'index';
$lang['SupportManagerAiKnowledgeJobs.types.purge_document'] = 'Supprimer le document';
$lang['SupportManagerAiKnowledgeJobs.types.purge_generation'] = 'Supprimer l\'index obsolète';
$lang['SupportManagerAiKnowledgeJobs.types.rebuild_generation'] = 'Reconstruire l\'index';
$lang['SupportManagerAiKnowledgeJobs.types.sync_source'] = 'Source de synchronisation';
$lang['SupportManagerAiKnowledgeSources.!error.allow_in_replies.valid'] = 'Veuillez indiquer si la source d\'information peut être mentionnée dans les réponses.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.required'] = 'Veuillez confirmer que vous êtes autorisé(e) à indexer cette documentation.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.staff'] = 'L\'autorisation doit être validée par un membre du personnel.';
$lang['SupportManagerAiKnowledgeSources.!error.auto_publish.valid'] = 'Veuillez indiquer si le contenu de la source d\'informations doit faire l\'objet d\'une révision.';
$lang['SupportManagerAiKnowledgeSources.!error.company_id.exists'] = 'Identifiant d\'entreprise non valide.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_lang.exists'] = 'Veuillez sélectionner une langue valide pour la documentation.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_prefixes.public'] = 'L\'%1$s de l\'hôte n\'a pas pu être résolue en une adresse publique. Seuls les sites Web publics peuvent être explorés.';
$lang['SupportManagerAiKnowledgeSources.!error.departments.valid'] = 'Veuillez sélectionner des services valides.';
$lang['SupportManagerAiKnowledgeSources.!error.enabled.valid'] = 'Veuillez indiquer si la source de connaissances est activée.';
$lang['SupportManagerAiKnowledgeSources.!error.include_subcategories.valid'] = 'Veuillez indiquer si vous souhaitez inclure des sous-catégories.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.unique'] = 'Une source d\'informations existe déjà pour cet article.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.valid'] = 'Veuillez sélectionner une catégorie, un article ou une réponse valide pour cette source d\'informations.';
$lang['SupportManagerAiKnowledgeSources.!error.source_id.exists'] = 'La source d\'information n\'existe pas.';
$lang['SupportManagerAiKnowledgeSources.!error.title.empty'] = 'Veuillez saisir un titre pour cette source d\'informations.';
$lang['SupportManagerAiKnowledgeSources.!error.title.length'] = 'Le titre de la source d\'informations ne doit pas dépasser 255 caractères.';
$lang['SupportManagerAiKnowledgeSources.!error.type.valid'] = 'Veuillez sélectionner un type de source de connaissances valide.';
$lang['SupportManagerAiKnowledgeSources.statuses.error'] = 'Erreur';
$lang['SupportManagerAiKnowledgeSources.statuses.pending'] = 'En attente';
$lang['SupportManagerAiKnowledgeSources.statuses.synced'] = 'Synchronisé';
$lang['SupportManagerAiKnowledgeSources.types.external'] = 'Documentation externe';
$lang['SupportManagerAiKnowledgeSources.types.kb_article'] = 'Article de la base de connaissances';
$lang['SupportManagerAiKnowledgeSources.types.kb_category'] = 'Catégorie de la base de connaissances';
$lang['SupportManagerAiKnowledgeSources.types.response'] = 'Réponse prédéfinie';
$lang['SupportManagerAiKnowledgeSources.types.response_category'] = 'Catégorie de réponse prédéfinie';
$lang['SupportManagerAiKnowledgeSources.types.ticket_examples'] = 'Exemples de tickets validés';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.count'] = 'On ne peut saisir plus de %1$s de chemins exclus.';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.valid'] = 'Le chemin exclu «%1$s » n\'est pas valide. Il doit commencer par / ou * et ne doit pas contenir d\'espaces.';
$lang['SupportManagerKnowledgeCrawlScope.!error.lang.valid'] = 'Veuillez sélectionner une langue valide pour la documentation.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.delay'] = 'Le délai entre les requêtes doit être compris entre %1$s et %2$s secondes, par incréments de 0,5 seconde.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_depth'] = 'La profondeur du lien doit être un nombre entier compris entre %1$s et %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_page_kib'] = 'La taille maximale d\'une page doit être un nombre entier de KiB, comme indiqué sur %1$s à %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_pages'] = 'Le nombre maximal de pages doit être un nombre entier compris entre %1$s et %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_run_mib'] = 'La limite de téléchargement par session d\'exploration doit être un nombre entier de MiB, comprise entre %1$s et %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.recrawl_days'] = 'L\'intervalle de réexploration doit être un nombre entier de jours compris entre %1$s et %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_days'] = 'Le nombre de jours pendant lesquels les pages doivent rester inchangées doit être un nombre entier compris entre %1$s et %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_recrawl'] = 'Les pages non actualisées doivent être conservées pendant au moins autant de jours que l\'intervalle de réexploration.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.timeout'] = 'Le délai d\'expiration de la requête doit être un nombre entier de secondes compris entre %1$s et %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.count'] = 'Le nombre d\'URL autorisées ne doit pas dépasser %1$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.empty'] = 'Veuillez saisir au moins une URL autorisée.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.query'] = 'L\'URL autorisée «%1$s » ne doit pas contenir de chaîne de requête.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.valid'] = 'L\'URL autorisée «%1$s » n\'est pas valide : %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.count'] = 'Le nombre de paramètres de requête ne doit pas dépasser %1$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.valid'] = 'Le paramètre de requête «%1$s » n\'est pas valide. Utilisez uniquement des lettres, des chiffres et les caractères _, -, [ et ].';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.count'] = 'Le nombre d\'URL de départ saisies ne doit pas dépasser %1$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.scope'] = 'L\'URL de départ «%1$s » ne figure pas parmi les URL autorisées ou a été exclue.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.valid'] = 'L\'URL de départ «%1$s » n\'est pas valide : %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.count'] = 'Le nombre de plans de site enregistrés ne doit pas dépasser %1$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.scope'] = 'Le plan du site «%1$s » doit figurer sur l\'un des sites autorisés.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.valid'] = 'Le plan du site «%1$s » n\'est pas valide : %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.tags.length'] = 'La longueur des balises de produit ne doit pas dépasser 255 caractères.';


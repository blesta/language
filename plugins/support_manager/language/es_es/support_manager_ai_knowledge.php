<?php
/**
 * Support Manager Ai Knowledge
 *
 * @package blesta
 * @subpackage blesta.language.es_es
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['SupportManagerAiKnowledge.!error.rebuild.failed'] = 'No se ha podido iniciar la reconstrucción del índice de conocimientos.';
$lang['SupportManagerAiKnowledge.notification.paused_message'] = 'Se ha suspendido la indexación de conocimientos de Support Manager AI: %1$s. Los borradores generados por IA no se basan en conocimientos hasta que se vuelva a crear el índice.';
$lang['SupportManagerAiKnowledge.notification.paused_title'] = 'Se ha suspendido la indexación de conocimientos de IA';
$lang['SupportManagerAiKnowledge.pause_reasons.credits'] = 'La cuenta de IA no tiene créditos suficientes';
$lang['SupportManagerAiKnowledge.pause_reasons.invalid_model'] = 'El modelo de incrustación no está disponible';
$lang['SupportManagerAiKnowledge.pause_reasons.manual'] = 'Pausado por el personal';
$lang['SupportManagerAiKnowledge.pause_reasons.model_mismatch'] = 'El servicio de integración ha devuelto un modelo diferente';
$lang['SupportManagerAiKnowledge.pause_reasons.token_cap'] = 'Se ha alcanzado el límite mensual de tokens de incrustación';
$lang['SupportManagerAiKnowledge.retrieval_statuses.degraded'] = 'Sin fundamento (no hay datos disponibles)';
$lang['SupportManagerAiKnowledge.retrieval_statuses.disabled'] = 'Conocimiento desactivado';
$lang['SupportManagerAiKnowledge.retrieval_statuses.grounded'] = 'Sin salir';
$lang['SupportManagerAiKnowledge.retrieval_statuses.insufficient'] = 'Pruebas insuficientes';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.blocked'] = 'Bloqueado por el archivo robots.txt';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.error'] = 'Error';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.excluded'] = 'No permitido';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.expired'] = 'Caducado';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.gone'] = 'Eliminado';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.noindex'] = 'No indexable';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.ok'] = 'Recuperado';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.queued'] = 'En cola';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.redirected'] = 'Trasladado';
$lang['SupportManagerAiKnowledgeDocuments.!error.document_id.approve'] = 'El documento de conocimiento no está pendiente de revisión.';
$lang['SupportManagerAiKnowledgeDocuments.statuses.active'] = 'Activo';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending'] = 'Pendiente';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending_review'] = 'Pendiente de revisión';
$lang['SupportManagerAiKnowledgeDocuments.statuses.stale'] = 'Actualización';
$lang['SupportManagerAiKnowledgeDocuments.statuses.withdrawn'] = 'Retirado';
$lang['SupportManagerAiKnowledgeExamples.!error.ai_generated.flagged'] = 'Se ha seleccionado una respuesta generada por IA. Por favor, confirma que el ejemplo incluye contenido generado por IA.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.empty'] = 'Introduce la respuesta, por favor.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.length'] = 'La respuesta no puede superar los 20 000 caracteres.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.approve'] = 'Solo se podrán aprobar los ejemplos que estén pendientes de revisión.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.editable'] = 'El ejemplo no existe o ha sido revocado.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.exists'] = 'El ejemplo no existe.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.reject'] = 'Solo se podrán rechazar los ejemplos que estén pendientes de revisión.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.revoke'] = 'El ejemplo no existe o ya ha sido revocado.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.empty'] = 'Por favor, describe el problema.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.length'] = 'La descripción del problema no puede superar los 20 000 caracteres.';
$lang['SupportManagerAiKnowledgeExamples.!error.reply_ids.valid'] = 'Selecciona una o varias respuestas de este ticket. No se pueden utilizar notas ni entradas del registro.';
$lang['SupportManagerAiKnowledgeExamples.!error.tags.length'] = 'Las etiquetas no pueden superar los 255 caracteres.';
$lang['SupportManagerAiKnowledgeExamples.!error.ticket_id.valid'] = 'Selecciona una entrada válida.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.empty'] = 'Introduce un título para el ejemplo.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.length'] = 'El título del ejemplo no puede superar los 255 caracteres.';
$lang['SupportManagerAiKnowledgeExamples.statuses.approved'] = 'Aprobado';
$lang['SupportManagerAiKnowledgeExamples.statuses.candidate'] = 'Pendiente de revisión';
$lang['SupportManagerAiKnowledgeExamples.statuses.rejected'] = 'Rechazado';
$lang['SupportManagerAiKnowledgeExamples.statuses.revoked'] = 'Revocado';
$lang['SupportManagerAiKnowledgeExamples.statuses.stale'] = 'Necesita revisión';
$lang['SupportManagerAiKnowledgeGenerations.!error.dims.valid'] = 'El número de dimensiones de incrustación no es válido.';
$lang['SupportManagerAiKnowledgeGenerations.!error.model_id.empty'] = 'Se necesita un modelo de incrustación.';
$lang['SupportManagerAiKnowledgeGenerations.statuses.active'] = 'Activo';
$lang['SupportManagerAiKnowledgeGenerations.statuses.building'] = 'Edificio';
$lang['SupportManagerAiKnowledgeGenerations.statuses.retired'] = 'Jubilado';
$lang['SupportManagerAiKnowledgeJobs.!error.job_id.retry'] = 'Solo se pueden volver a intentar los trabajos que hayan fallado o se hayan cancelado.';
$lang['SupportManagerAiKnowledgeJobs.!error.type.valid'] = 'Tarea de conocimiento no válida.';
$lang['SupportManagerAiKnowledgeJobs.statuses.cancelled'] = 'Cancelado';
$lang['SupportManagerAiKnowledgeJobs.statuses.done'] = 'Hecho';
$lang['SupportManagerAiKnowledgeJobs.statuses.failed'] = 'Fallido';
$lang['SupportManagerAiKnowledgeJobs.statuses.queued'] = 'En cola';
$lang['SupportManagerAiKnowledgeJobs.statuses.running'] = 'Correr';
$lang['SupportManagerAiKnowledgeJobs.types.crawl_source'] = 'Documentación sobre el rastreo';
$lang['SupportManagerAiKnowledgeJobs.types.embed_document'] = 'Documento de índice';
$lang['SupportManagerAiKnowledgeJobs.types.purge_document'] = 'Eliminar documento';
$lang['SupportManagerAiKnowledgeJobs.types.purge_generation'] = 'Purgar el índice de elementos retirados';
$lang['SupportManagerAiKnowledgeJobs.types.rebuild_generation'] = 'Reconstruir índice';
$lang['SupportManagerAiKnowledgeJobs.types.sync_source'] = 'Fuente de sincronización';
$lang['SupportManagerAiKnowledgeSources.!error.allow_in_replies.valid'] = 'Elige si se puede utilizar la fuente de información en las respuestas.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.required'] = 'Confirme, por favor, que está autorizado para indexar esta documentación.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.staff'] = 'La autorización debe ser confirmada por un miembro del personal.';
$lang['SupportManagerAiKnowledgeSources.!error.auto_publish.valid'] = 'Por favor, indica si el contenido de la fuente de información requiere revisión.';
$lang['SupportManagerAiKnowledgeSources.!error.company_id.exists'] = 'Número de identificación de la empresa no válido.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_lang.exists'] = 'Selecciona un idioma válido para la documentación.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_prefixes.public'] = 'No se ha podido resolver el dominio %1$s en una dirección pública. Solo se pueden rastrear sitios web públicos.';
$lang['SupportManagerAiKnowledgeSources.!error.departments.valid'] = 'Selecciona departamentos válidos.';
$lang['SupportManagerAiKnowledgeSources.!error.enabled.valid'] = 'Selecciona si la fuente de conocimientos está activada.';
$lang['SupportManagerAiKnowledgeSources.!error.include_subcategories.valid'] = 'Elige si quieres incluir subcategorías.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.unique'] = 'Ya existe una fuente de información sobre este tema.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.valid'] = 'Selecciona una categoría, un artículo o una respuesta válidos para esta fuente de información.';
$lang['SupportManagerAiKnowledgeSources.!error.source_id.exists'] = 'La fuente de información no existe.';
$lang['SupportManagerAiKnowledgeSources.!error.title.empty'] = 'Introduce un título para la fuente de información.';
$lang['SupportManagerAiKnowledgeSources.!error.title.length'] = 'El título de la fuente de información no puede superar los 255 caracteres.';
$lang['SupportManagerAiKnowledgeSources.!error.type.valid'] = 'Selecciona un tipo de fuente de conocimiento válido.';
$lang['SupportManagerAiKnowledgeSources.statuses.error'] = 'Error';
$lang['SupportManagerAiKnowledgeSources.statuses.pending'] = 'Pendiente';
$lang['SupportManagerAiKnowledgeSources.statuses.synced'] = 'Sincronizado';
$lang['SupportManagerAiKnowledgeSources.types.external'] = 'Documentación externa';
$lang['SupportManagerAiKnowledgeSources.types.kb_article'] = 'Artículo de la base de conocimientos';
$lang['SupportManagerAiKnowledgeSources.types.kb_category'] = 'Categoría de la base de conocimientos';
$lang['SupportManagerAiKnowledgeSources.types.response'] = 'Respuesta predefinida';
$lang['SupportManagerAiKnowledgeSources.types.response_category'] = 'Categoría de respuesta predefinida';
$lang['SupportManagerAiKnowledgeSources.types.ticket_examples'] = 'Ejemplos de entradas aprobadas';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.count'] = 'No se pueden introducir más de %1$s rutas excluidas.';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.valid'] = 'La ruta excluida «%1$s » no es válida. Debe comenzar por / o * y no puede contener espacios.';
$lang['SupportManagerKnowledgeCrawlScope.!error.lang.valid'] = 'Selecciona un idioma válido para la documentación.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.delay'] = 'El intervalo entre solicitudes debe ser de entre %1$s y %2$s segundos, en incrementos de 0,5 segundos.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_depth'] = 'La profundidad del enlace debe ser un número entero comprendido entre %1$s y %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_page_kib'] = 'El límite de tamaño de página debe ser un número entero de KiB, comprendido entre %1$s y %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_pages'] = 'El número máximo de páginas debe ser un número entero comprendido entre %1$s y %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_run_mib'] = 'El límite de descarga por rastreo debe ser un número entero de MiB, desde %1$s hasta %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.recrawl_days'] = 'El intervalo de reindexación debe ser un número entero de días comprendido entre %1$s y %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_days'] = 'El número de días durante los que se deben mantener las páginas sin actualizar debe ser un número entero comprendido entre %1$s y %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_recrawl'] = 'Las páginas no actualizadas deben conservarse durante, como mínimo, el mismo número de días que el intervalo de reindexación.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.timeout'] = 'El tiempo de espera de la solicitud debe ser un número entero de segundos, comprendido entre %1$s y %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.count'] = 'No se pueden introducir más de %1$s las URL permitidas.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.empty'] = 'Introduce al menos una URL válida.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.query'] = 'La URL permitida «%1$s » no puede contener una cadena de consulta.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.valid'] = 'La URL permitida «%1$s » no es válida: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.count'] = 'No se permitirán más de %1$s parámetros de consulta.';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.valid'] = 'El parámetro de consulta «%1$s » no es válido. Utiliza únicamente letras, números y los caracteres _, -, [ y ].';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.count'] = 'No se pueden introducir más de %1$s direcciones URL de inicio.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.scope'] = 'La URL de inicio «%1$s » no figura entre las URL permitidas o está excluida.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.valid'] = 'La URL de inicio «%1$s » no es válida: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.count'] = 'No se pueden introducir más de %1$s mapas de sitio.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.scope'] = 'El mapa del sitio «%1$s » debe encontrarse en uno de los sitios permitidos.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.valid'] = 'El mapa del sitio «%1$s » no es válido: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.tags.length'] = 'Las etiquetas de los productos no pueden superar los 255 caracteres.';


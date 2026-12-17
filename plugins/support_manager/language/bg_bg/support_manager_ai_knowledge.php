<?php
/**
 * Support Manager Ai Knowledge
 *
 * @package blesta
 * @subpackage blesta.language.bg_bg
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['SupportManagerAiKnowledge.!error.rebuild.failed'] = 'Не беше възможно да се стартира преизграждането на индекса на знанията.';
$lang['SupportManagerAiKnowledge.notification.paused_message'] = 'Индексирането на знанията в Support Manager AI беше временно преустановено: %1$s. Черновите, генерирани от изкуствения интелект, не се основават на знания, докато индексът не бъде възстановен.';
$lang['SupportManagerAiKnowledge.notification.paused_title'] = 'Индексирането на знанията за изкуствения интелект е временно преустановено';
$lang['SupportManagerAiKnowledge.pause_reasons.credits'] = 'Акаунтът на AI няма достатъчно кредити';
$lang['SupportManagerAiKnowledge.pause_reasons.invalid_model'] = 'Моделът за вграждане не е достъпен';
$lang['SupportManagerAiKnowledge.pause_reasons.manual'] = 'Спряно от персонала';
$lang['SupportManagerAiKnowledge.pause_reasons.model_mismatch'] = 'Услугата за вграждане върна различен модел';
$lang['SupportManagerAiKnowledge.pause_reasons.token_cap'] = 'Достигнат е месечният лимит за токени за вграждане';
$lang['SupportManagerAiKnowledge.retrieval_statuses.degraded'] = 'Няма основа (липсва информация)';
$lang['SupportManagerAiKnowledge.retrieval_statuses.disabled'] = 'Знанията са деактивирани';
$lang['SupportManagerAiKnowledge.retrieval_statuses.grounded'] = 'Оземен';
$lang['SupportManagerAiKnowledge.retrieval_statuses.insufficient'] = 'Недостатъчни доказателства';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.blocked'] = 'Блокирано от robots.txt';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.error'] = 'Грешка';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.excluded'] = 'Не е разрешено';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.expired'] = 'Изтекъл';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.gone'] = 'Премахнато';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.noindex'] = 'Не подлежи на индексиране';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.ok'] = 'Изтеглено';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.queued'] = 'В опашката';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.redirected'] = 'Преместено';
$lang['SupportManagerAiKnowledgeDocuments.!error.document_id.approve'] = 'Документът с информация не е в очакване на преглед.';
$lang['SupportManagerAiKnowledgeDocuments.statuses.active'] = 'Активен';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending'] = 'В очакване';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending_review'] = 'В очакване на преглед';
$lang['SupportManagerAiKnowledgeDocuments.statuses.stale'] = 'Актуализиране';
$lang['SupportManagerAiKnowledgeDocuments.statuses.withdrawn'] = 'Оттеглено';
$lang['SupportManagerAiKnowledgeExamples.!error.ai_generated.flagged'] = 'Беше избран отговор, генериран от изкуствен интелект. Моля, потвърдете, че примерът съдържа съдържание, генерирано от изкуствен интелект.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.empty'] = 'Моля, въведете отговора.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.length'] = 'Отговорът не трябва да надвишава 20 000 символа.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.approve'] = 'Могат да бъдат одобрени само примери, които очакват преглед.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.editable'] = 'Примерът не съществува или е бил отменен.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.exists'] = 'Примерът не съществува.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.reject'] = 'Могат да бъдат отхвърлени само примери, които очакват преглед.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.revoke'] = 'Примерът не съществува или вече е отменен.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.empty'] = 'Моля, опишете проблема.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.length'] = 'Описанието на задачата не трябва да надвишава 20 000 символа.';
$lang['SupportManagerAiKnowledgeExamples.!error.reply_ids.valid'] = 'Моля, изберете един или повече отговора от този тикет. Бележките и записите в дневника не могат да се използват.';
$lang['SupportManagerAiKnowledgeExamples.!error.tags.length'] = 'Дължината на етикетите не трябва да надвишава 255 символа.';
$lang['SupportManagerAiKnowledgeExamples.!error.ticket_id.valid'] = 'Моля, изберете валиден билет.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.empty'] = 'Моля, въведете заглавие за примера.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.length'] = 'Дължината на заглавието в примера не трябва да надвишава 255 символа.';
$lang['SupportManagerAiKnowledgeExamples.statuses.approved'] = 'Одобрено';
$lang['SupportManagerAiKnowledgeExamples.statuses.candidate'] = 'В очакване на преглед';
$lang['SupportManagerAiKnowledgeExamples.statuses.rejected'] = 'Отхвърлено';
$lang['SupportManagerAiKnowledgeExamples.statuses.revoked'] = 'Отменено';
$lang['SupportManagerAiKnowledgeExamples.statuses.stale'] = 'Необходимо е преразглеждане';
$lang['SupportManagerAiKnowledgeGenerations.!error.dims.valid'] = 'Броят на измеренията на вграждането е невалиден.';
$lang['SupportManagerAiKnowledgeGenerations.!error.model_id.empty'] = 'Необходим е модел за вграждане.';
$lang['SupportManagerAiKnowledgeGenerations.statuses.active'] = 'Активен';
$lang['SupportManagerAiKnowledgeGenerations.statuses.building'] = 'Сграда';
$lang['SupportManagerAiKnowledgeGenerations.statuses.retired'] = 'Пенсиониран';
$lang['SupportManagerAiKnowledgeJobs.!error.job_id.retry'] = 'Могат да се повторят само задачите, които са се провалили или са били отменени.';
$lang['SupportManagerAiKnowledgeJobs.!error.type.valid'] = 'Невалидна задача за знания.';
$lang['SupportManagerAiKnowledgeJobs.statuses.cancelled'] = 'Отменено';
$lang['SupportManagerAiKnowledgeJobs.statuses.done'] = 'Готово';
$lang['SupportManagerAiKnowledgeJobs.statuses.failed'] = 'Неуспешно';
$lang['SupportManagerAiKnowledgeJobs.statuses.queued'] = 'В опашката';
$lang['SupportManagerAiKnowledgeJobs.statuses.running'] = 'Бягане';
$lang['SupportManagerAiKnowledgeJobs.types.crawl_source'] = 'Документация за индексиране';
$lang['SupportManagerAiKnowledgeJobs.types.embed_document'] = 'Индекс на документа';
$lang['SupportManagerAiKnowledgeJobs.types.purge_document'] = 'Изтриване на документ';
$lang['SupportManagerAiKnowledgeJobs.types.purge_generation'] = 'Изчистване на индекса на изтеглените от употреба елементи';
$lang['SupportManagerAiKnowledgeJobs.types.rebuild_generation'] = 'Преизграждане на индекса';
$lang['SupportManagerAiKnowledgeJobs.types.sync_source'] = 'Източник за синхронизиране';
$lang['SupportManagerAiKnowledgeSources.!error.allow_in_replies.valid'] = 'Моля, посочете дали източникът на информация може да се използва в отговорите.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.required'] = 'Моля, потвърдете, че имате право да индексирате тази документация.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.staff'] = 'Разрешението трябва да бъде потвърдено от член на персонала.';
$lang['SupportManagerAiKnowledgeSources.!error.auto_publish.valid'] = 'Моля, посочете дали съдържанието на източника на знания се нуждае от преглед.';
$lang['SupportManagerAiKnowledgeSources.!error.company_id.exists'] = 'Невалиден идентификационен номер на фирмата.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_lang.exists'] = 'Моля, изберете валиден език за документацията.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_prefixes.public'] = 'Не беше възможно да се определи публичният адрес на хоста %1$s. Могат да се индексират само публични уебсайтове.';
$lang['SupportManagerAiKnowledgeSources.!error.departments.valid'] = 'Моля, изберете валидни отдели.';
$lang['SupportManagerAiKnowledgeSources.!error.enabled.valid'] = 'Моля, изберете дали източникът на знания да бъде активиран.';
$lang['SupportManagerAiKnowledgeSources.!error.include_subcategories.valid'] = 'Моля, изберете дали да включите подкатегории.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.unique'] = 'За този елемент вече съществува източник на информация.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.valid'] = 'Моля, изберете валидна категория, статия или отговор за този източник на информация.';
$lang['SupportManagerAiKnowledgeSources.!error.source_id.exists'] = 'Източникът на знанието не съществува.';
$lang['SupportManagerAiKnowledgeSources.!error.title.empty'] = 'Моля, въведете заглавие за източника на информация.';
$lang['SupportManagerAiKnowledgeSources.!error.title.length'] = 'Дължината на заглавието на източника на знания не трябва да надвишава 255 символа.';
$lang['SupportManagerAiKnowledgeSources.!error.type.valid'] = 'Моля, изберете валиден тип източник на знания.';
$lang['SupportManagerAiKnowledgeSources.statuses.error'] = 'Грешка';
$lang['SupportManagerAiKnowledgeSources.statuses.pending'] = 'В очакване';
$lang['SupportManagerAiKnowledgeSources.statuses.synced'] = 'Синхронизирано';
$lang['SupportManagerAiKnowledgeSources.types.external'] = 'Външна документация';
$lang['SupportManagerAiKnowledgeSources.types.kb_article'] = 'Статия от базата с информация';
$lang['SupportManagerAiKnowledgeSources.types.kb_category'] = 'Категория в базата от знания';
$lang['SupportManagerAiKnowledgeSources.types.response'] = 'Предварително дефиниран отговор';
$lang['SupportManagerAiKnowledgeSources.types.response_category'] = 'Предварително дефинирана категория на отговора';
$lang['SupportManagerAiKnowledgeSources.types.ticket_examples'] = 'Примери за одобрени билети';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.count'] = 'Могат да се въведат не повече от %1$s изключени пътеки.';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.valid'] = 'Изключената пътека „%1$s “ е невалидна. Тя трябва да започва с / или * и не трябва да съдържа интервали.';
$lang['SupportManagerKnowledgeCrawlScope.!error.lang.valid'] = 'Моля, изберете валиден език за документацията.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.delay'] = 'Интервалът между заявките трябва да бъде от %1$s до %2$s секунди, с стъпки от 0,5 секунди.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_depth'] = 'Дълбочината на връзката трябва да бъде цяло число от %1$s до %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_page_kib'] = 'Ограничението за размера на страницата трябва да бъде цяло число в KiB, в диапазона от %1$s до %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_pages'] = 'Максималният брой страници трябва да бъде цяло число от %1$s до %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_run_mib'] = 'Ограничението за изтегляне на данни за всяко обхождане трябва да бъде цяло число в MiB, като стойността се задава в полето от %1$s до %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.recrawl_days'] = 'Интервалът за повторно индексиране трябва да бъде цяло число дни в диапазона от %1$s до %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_days'] = 'Броят дни, през които страниците трябва да се съхраняват без обновяване, трябва да бъде цяло число в диапазона от %1$s до %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_recrawl'] = 'Страниците, които не са били обновени, трябва да се съхраняват поне толкова дни, колкото е интервалът за повторно индексиране.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.timeout'] = 'Времето за изчакване на заявката трябва да бъде цяло число в секунди, зададено в файла от ` %1$s ` до ` %2$s`.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.count'] = 'Могат да се въвеждат не повече от %1$s разрешени URL адреси.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.empty'] = 'Моля, въведете поне един допустим URL адрес.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.query'] = 'Допустимият URL адрес „%1$s “ не трябва да съдържа заявка.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.valid'] = 'Допустимият URL адрес „%1$s “ е невалиден: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.count'] = 'Не могат да бъдат разрешени повече от %1$s параметъра на заявката.';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.valid'] = 'Параметърът на заявката „%1$s “ е невалиден. Използвайте само букви, цифри и символите _, -, [, ].';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.count'] = 'Могат да се въведат не повече от %1$s начални URL адреса.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.scope'] = 'Началната URL-адрес „%1$s “ не фигурира сред разрешените URL-адреси или е изключена.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.valid'] = 'Началната URL-адреса „%1$s “ е невалидна: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.count'] = 'Могат да се въвеждат не повече от %1$s карти на сайта.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.scope'] = 'Картата на сайта „%1$s “ трябва да се намира на един от разрешените сайтове.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.valid'] = 'Картата на сайта „%1$s “ е невалидна: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.tags.length'] = 'Дължината на етикетите на продуктите не трябва да надвишава 255 символа.';


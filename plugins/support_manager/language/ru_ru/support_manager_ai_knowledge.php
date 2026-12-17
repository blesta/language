<?php
/**
 * Support Manager Ai Knowledge
 *
 * @package blesta
 * @subpackage blesta.language.ru_ru
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['SupportManagerAiKnowledge.!error.rebuild.failed'] = 'Не удалось запустить перестроение индекса знаний.';
$lang['SupportManagerAiKnowledge.notification.paused_message'] = 'Индексирование знаний в Support Manager AI было приостановлено: %1$s. Черновики, сгенерированные ИИ, не будут опираться на базу знаний до тех пор, пока индекс не будет восстановлен.';
$lang['SupportManagerAiKnowledge.notification.paused_title'] = 'Индексирование знаний в области ИИ приостановлено';
$lang['SupportManagerAiKnowledge.pause_reasons.credits'] = 'На счете AI недостаточно кредитов';
$lang['SupportManagerAiKnowledge.pause_reasons.invalid_model'] = 'Модель встраивания недоступна';
$lang['SupportManagerAiKnowledge.pause_reasons.manual'] = 'Приостановлено сотрудниками';
$lang['SupportManagerAiKnowledge.pause_reasons.model_mismatch'] = 'Служба встраивания вернула другую модель';
$lang['SupportManagerAiKnowledge.pause_reasons.token_cap'] = 'Достигнут месячный лимит токенов встраивания';
$lang['SupportManagerAiKnowledge.retrieval_statuses.degraded'] = 'Нет данных (информация отсутствует)';
$lang['SupportManagerAiKnowledge.retrieval_statuses.disabled'] = 'Знания отключены';
$lang['SupportManagerAiKnowledge.retrieval_statuses.grounded'] = 'Заземлённый';
$lang['SupportManagerAiKnowledge.retrieval_statuses.insufficient'] = 'Недостаточно доказательств';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.blocked'] = 'Заблокировано файлом robots.txt';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.error'] = 'Ошибка';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.excluded'] = 'Запрещено';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.expired'] = 'Срок действия истек';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.gone'] = 'Удалено';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.noindex'] = 'Не подлежит индексированию';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.ok'] = 'Получено';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.queued'] = 'В очереди';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.redirected'] = 'Перемещено';
$lang['SupportManagerAiKnowledgeDocuments.!error.document_id.approve'] = 'Этот информационный документ не находится на рассмотрении.';
$lang['SupportManagerAiKnowledgeDocuments.statuses.active'] = 'Активный';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending'] = 'В процессе рассмотрения';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending_review'] = 'Ожидается рассмотрение';
$lang['SupportManagerAiKnowledgeDocuments.statuses.stale'] = 'Обновление';
$lang['SupportManagerAiKnowledgeDocuments.statuses.withdrawn'] = 'Снято';
$lang['SupportManagerAiKnowledgeExamples.!error.ai_generated.flagged'] = 'Был выбран ответ, сгенерированный ИИ. Пожалуйста, подтвердите, что в примере содержится контент, сгенерированный ИИ.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.empty'] = 'Пожалуйста, введите ответ.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.length'] = 'Длина ответа не должна превышать 20 000 символов.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.approve'] = 'Утверждаться могут только те примеры, которые находятся на рассмотрении.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.editable'] = 'Этот пример не существует или был аннулирован.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.exists'] = 'Такого примера нет.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.reject'] = 'Отклонению могут подлежать только те примеры, которые находятся на рассмотрении.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.revoke'] = 'Этот пример не существует или уже был аннулирован.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.empty'] = 'Пожалуйста, опишите проблему.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.length'] = 'Объем описания задачи не должен превышать 20 000 символов.';
$lang['SupportManagerAiKnowledgeExamples.!error.reply_ids.valid'] = 'Пожалуйста, выберите один или несколько ответов из этого тикета. Примечания и записи в журнале использовать нельзя.';
$lang['SupportManagerAiKnowledgeExamples.!error.tags.length'] = 'Длина тегов не должна превышать 255 символов.';
$lang['SupportManagerAiKnowledgeExamples.!error.ticket_id.valid'] = 'Пожалуйста, выберите действительный билет.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.empty'] = 'Пожалуйста, введите название примера.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.length'] = 'Длина названия примера не должна превышать 255 символов.';
$lang['SupportManagerAiKnowledgeExamples.statuses.approved'] = 'Утверждено';
$lang['SupportManagerAiKnowledgeExamples.statuses.candidate'] = 'Ожидается рассмотрение';
$lang['SupportManagerAiKnowledgeExamples.statuses.rejected'] = 'Отклонено';
$lang['SupportManagerAiKnowledgeExamples.statuses.revoked'] = 'Аннулировано';
$lang['SupportManagerAiKnowledgeExamples.statuses.stale'] = 'Требует проверки';
$lang['SupportManagerAiKnowledgeGenerations.!error.dims.valid'] = 'Количество измерений вложения не соответствует требованиям.';
$lang['SupportManagerAiKnowledgeGenerations.!error.model_id.empty'] = 'Требуется модель вложения.';
$lang['SupportManagerAiKnowledgeGenerations.statuses.active'] = 'Активный';
$lang['SupportManagerAiKnowledgeGenerations.statuses.building'] = 'Здание';
$lang['SupportManagerAiKnowledgeGenerations.statuses.retired'] = 'На пенсии';
$lang['SupportManagerAiKnowledgeJobs.!error.job_id.retry'] = 'Повторное выполнение допускается только для заданий, завершившихся с ошибкой или отмененных.';
$lang['SupportManagerAiKnowledgeJobs.!error.type.valid'] = 'Недопустимый запрос на поиск знаний.';
$lang['SupportManagerAiKnowledgeJobs.statuses.cancelled'] = 'Отменено';
$lang['SupportManagerAiKnowledgeJobs.statuses.done'] = 'Готово';
$lang['SupportManagerAiKnowledgeJobs.statuses.failed'] = 'Не удалось';
$lang['SupportManagerAiKnowledgeJobs.statuses.queued'] = 'В очереди';
$lang['SupportManagerAiKnowledgeJobs.statuses.running'] = 'Бег';
$lang['SupportManagerAiKnowledgeJobs.types.crawl_source'] = 'Документация по индексации';
$lang['SupportManagerAiKnowledgeJobs.types.embed_document'] = 'Индекс документа';
$lang['SupportManagerAiKnowledgeJobs.types.purge_document'] = 'Удалить документ';
$lang['SupportManagerAiKnowledgeJobs.types.purge_generation'] = 'Очистить индекс удаленных записей';
$lang['SupportManagerAiKnowledgeJobs.types.rebuild_generation'] = 'Перестроить индекс';
$lang['SupportManagerAiKnowledgeJobs.types.sync_source'] = 'Источник синхронизации';
$lang['SupportManagerAiKnowledgeSources.!error.allow_in_replies.valid'] = 'Пожалуйста, укажите, можно ли использовать данный источник информации в ответах.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.required'] = 'Пожалуйста, подтвердите, что у вас есть право на индексирование данной документации.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.staff'] = 'Разрешение должно быть подтверждено сотрудником.';
$lang['SupportManagerAiKnowledgeSources.!error.auto_publish.valid'] = 'Пожалуйста, укажите, требует ли материал из источника знаний проверки.';
$lang['SupportManagerAiKnowledgeSources.!error.company_id.exists'] = 'Неверный идентификатор компании.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_lang.exists'] = 'Пожалуйста, выберите допустимый язык документации.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_prefixes.public'] = 'Не удалось преобразовать домен %1$s в публичный IP-адрес. Сканированию подлежат только общедоступные веб-сайты.';
$lang['SupportManagerAiKnowledgeSources.!error.departments.valid'] = 'Пожалуйста, выберите допустимые отделы.';
$lang['SupportManagerAiKnowledgeSources.!error.enabled.valid'] = 'Пожалуйста, укажите, включен ли источник знаний.';
$lang['SupportManagerAiKnowledgeSources.!error.include_subcategories.valid'] = 'Пожалуйста, выберите, следует ли включать подкатегории.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.unique'] = 'Для этого элемента уже существует источник информации.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.valid'] = 'Пожалуйста, выберите подходящую категорию, статью или ответ для данного источника знаний.';
$lang['SupportManagerAiKnowledgeSources.!error.source_id.exists'] = 'Источник знаний не существует.';
$lang['SupportManagerAiKnowledgeSources.!error.title.empty'] = 'Пожалуйста, введите название источника знаний.';
$lang['SupportManagerAiKnowledgeSources.!error.title.length'] = 'Длина названия источника знаний не должна превышать 255 символов.';
$lang['SupportManagerAiKnowledgeSources.!error.type.valid'] = 'Пожалуйста, выберите допустимый тип источника знаний.';
$lang['SupportManagerAiKnowledgeSources.statuses.error'] = 'Ошибка';
$lang['SupportManagerAiKnowledgeSources.statuses.pending'] = 'В процессе рассмотрения';
$lang['SupportManagerAiKnowledgeSources.statuses.synced'] = 'Синхронизировано';
$lang['SupportManagerAiKnowledgeSources.types.external'] = 'Внешняя документация';
$lang['SupportManagerAiKnowledgeSources.types.kb_article'] = 'Статья из базы знаний';
$lang['SupportManagerAiKnowledgeSources.types.kb_category'] = 'Категория базы знаний';
$lang['SupportManagerAiKnowledgeSources.types.response'] = 'Шаблон ответа';
$lang['SupportManagerAiKnowledgeSources.types.response_category'] = 'Предустановленная категория ответа';
$lang['SupportManagerAiKnowledgeSources.types.ticket_examples'] = 'Примеры утвержденных билетов';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.count'] = 'Можно указать не более %1$s исключенных путей.';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.valid'] = 'Исключенный путь «%1$s » является недопустимым. Он должен начинаться с символа «/» или «*» и не должен содержать пробелов.';
$lang['SupportManagerKnowledgeCrawlScope.!error.lang.valid'] = 'Пожалуйста, выберите допустимый язык документации.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.delay'] = 'Интервал между запросами должен составлять от %1$s до %2$s секунд с шагом 0,5 секунды.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_depth'] = 'Глубина ссылки должна быть целым числом в диапазоне от %1$s до %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_page_kib'] = 'Предельное значение размера страницы должно быть целым числом в КиБ в диапазоне от %1$s до %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_pages'] = 'Максимальное количество страниц должно быть целым числом из диапазона от %1$s до %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_run_mib'] = 'Ограничение на объем загрузки за один цикл сканирования должно быть указано в виде целого числа в МиБ в диапазоне от %1$s до %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.recrawl_days'] = 'Интервал повторного сканирования должен быть целым числом дней в диапазоне от %1$s до %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_days'] = 'Количество дней, в течение которых страницы должны храниться без обновления, должно быть целым числом в диапазоне от %1$s до %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_recrawl'] = 'Страницы, не обновленные, должны храниться как минимум столько же дней, сколько составляет интервал повторного сканирования.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.timeout'] = 'Время ожидания запроса должно быть указано в виде целого числа секунд в диапазоне от %1$s до %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.count'] = 'Можно ввести не более %1$s допустимых URL-адресов.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.empty'] = 'Пожалуйста, введите хотя бы один допустимый URL-адрес.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.query'] = 'Допустимый URL-адрес «%1$s » не должен содержать строку запроса.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.valid'] = 'Указанный URL-адрес «%1$s » неверный: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.count'] = 'Допускается не более %1$s параметров запроса.';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.valid'] = 'Параметр запроса «%1$s » является недопустимым. Используйте только буквы, цифры и символы _, -, [, ].';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.count'] = 'Можно ввести не более %1$s начальных URL-адресов.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.scope'] = 'Начальный URL-адрес «%1$s » не входит в список разрешенных URL-адресов или исключен из него.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.valid'] = 'Начальный URL-адрес «%1$s » неверный: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.count'] = 'Можно добавить не более %1$s карт сайта.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.scope'] = 'Карта сайта «%1$s » должна находиться на одном из разрешенных сайтов.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.valid'] = 'Карта сайта «%1$s » неверна: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.tags.length'] = 'Длина тегов товара не должна превышать 255 символов.';


<?php
/**
 * Support Manager Ai Knowledge
 *
 * @package blesta
 * @subpackage blesta.language.zh_cn
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['SupportManagerAiKnowledge.!error.rebuild.failed'] = '无法启动知识索引的重建。';
$lang['SupportManagerAiKnowledge.notification.paused_message'] = '支持经理的 AI 知识索引功能已暂停：%1$s 。在索引重建之前，AI 草稿无法基于知识生成内容。';
$lang['SupportManagerAiKnowledge.notification.paused_title'] = 'AI知识索引已暂停';
$lang['SupportManagerAiKnowledge.pause_reasons.credits'] = '该 AI 账户余额不足';
$lang['SupportManagerAiKnowledge.pause_reasons.invalid_model'] = '无法使用该嵌入模型';
$lang['SupportManagerAiKnowledge.pause_reasons.manual'] = '被工作人员暂停';
$lang['SupportManagerAiKnowledge.pause_reasons.model_mismatch'] = '嵌入服务返回了一个不同的模型';
$lang['SupportManagerAiKnowledge.pause_reasons.token_cap'] = '已达到每月嵌入令牌的上限';
$lang['SupportManagerAiKnowledge.retrieval_statuses.degraded'] = '无依据（无相关知识）简体中文（大陆）';
$lang['SupportManagerAiKnowledge.retrieval_statuses.disabled'] = '知识禁用';
$lang['SupportManagerAiKnowledge.retrieval_statuses.grounded'] = '被禁足';
$lang['SupportManagerAiKnowledge.retrieval_statuses.insufficient'] = '证据不足';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.blocked'] = '被 robots.txt 阻止';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.error'] = '错误';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.excluded'] = '不允许';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.expired'] = '已过期';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.gone'] = '已删除';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.noindex'] = '不可索引';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.ok'] = '已获取';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.queued'] = '已加入队列';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.redirected'] = '已移动';
$lang['SupportManagerAiKnowledgeDocuments.!error.document_id.approve'] = '该知识文档无需待审。';
$lang['SupportManagerAiKnowledgeDocuments.statuses.active'] = '有效';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending'] = '待定';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending_review'] = '待审核';
$lang['SupportManagerAiKnowledgeDocuments.statuses.stale'] = '更新中';
$lang['SupportManagerAiKnowledgeDocuments.statuses.withdrawn'] = '已撤回';
$lang['SupportManagerAiKnowledgeExamples.!error.ai_generated.flagged'] = '已选定一条由人工智能生成的回复。请确认该示例中包含由人工智能生成的内容。';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.empty'] = '请输入答案。';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.length'] = '答案的长度不得超过20,000个字符。';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.approve'] = '只有待审核的示例才能获得批准。';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.editable'] = '该示例不存在或已被撤销。';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.exists'] = '该示例不存在。';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.reject'] = '只有待审核的示例才可能被拒绝。';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.revoke'] = '该示例不存在或已被撤销。';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.empty'] = '请描述问题。';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.length'] = '问题描述的长度不得超过 20,000 个字符。';
$lang['SupportManagerAiKnowledgeExamples.!error.reply_ids.valid'] = '请从该工单中选择一个或多个回复。备注和日志条目不可用。';
$lang['SupportManagerAiKnowledgeExamples.!error.tags.length'] = '标签的长度不得超过 255 个字符。';
$lang['SupportManagerAiKnowledgeExamples.!error.ticket_id.valid'] = '请选择一张有效的车票。';
$lang['SupportManagerAiKnowledgeExamples.!error.title.empty'] = '请为该示例输入一个标题。';
$lang['SupportManagerAiKnowledgeExamples.!error.title.length'] = '示例标题的长度不得超过 255 个字符。';
$lang['SupportManagerAiKnowledgeExamples.statuses.approved'] = '已批准';
$lang['SupportManagerAiKnowledgeExamples.statuses.candidate'] = '待审核';
$lang['SupportManagerAiKnowledgeExamples.statuses.rejected'] = '被拒绝';
$lang['SupportManagerAiKnowledgeExamples.statuses.revoked'] = '已撤销';
$lang['SupportManagerAiKnowledgeExamples.statuses.stale'] = '需要审核';
$lang['SupportManagerAiKnowledgeGenerations.!error.dims.valid'] = '嵌入维度数无效。';
$lang['SupportManagerAiKnowledgeGenerations.!error.model_id.empty'] = '需要一个嵌入模型。';
$lang['SupportManagerAiKnowledgeGenerations.statuses.active'] = '有效';
$lang['SupportManagerAiKnowledgeGenerations.statuses.building'] = '建筑';
$lang['SupportManagerAiKnowledgeGenerations.statuses.retired'] = '已退休';
$lang['SupportManagerAiKnowledgeJobs.!error.job_id.retry'] = '只有失败或被取消的任务才能重试。';
$lang['SupportManagerAiKnowledgeJobs.!error.type.valid'] = '知识任务无效。';
$lang['SupportManagerAiKnowledgeJobs.statuses.cancelled'] = '已取消';
$lang['SupportManagerAiKnowledgeJobs.statuses.done'] = '完成';
$lang['SupportManagerAiKnowledgeJobs.statuses.failed'] = '失败';
$lang['SupportManagerAiKnowledgeJobs.statuses.queued'] = '已加入队列';
$lang['SupportManagerAiKnowledgeJobs.statuses.running'] = '跑步';
$lang['SupportManagerAiKnowledgeJobs.types.crawl_source'] = 'Crawl 文档';
$lang['SupportManagerAiKnowledgeJobs.types.embed_document'] = '索引文档';
$lang['SupportManagerAiKnowledgeJobs.types.purge_document'] = '清除文档';
$lang['SupportManagerAiKnowledgeJobs.types.purge_generation'] = '清除已停用的索引';
$lang['SupportManagerAiKnowledgeJobs.types.rebuild_generation'] = '重建索引';
$lang['SupportManagerAiKnowledgeJobs.types.sync_source'] = '同步源';
$lang['SupportManagerAiKnowledgeSources.!error.allow_in_replies.valid'] = '请选择是否允许在回复中使用该知识来源。';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.required'] = '请确认您有权对本文档进行索引。';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.staff'] = '该授权必须由一名工作人员确认。';
$lang['SupportManagerAiKnowledgeSources.!error.auto_publish.valid'] = '请选择该知识来源的内容是否需要审核。';
$lang['SupportManagerAiKnowledgeSources.!error.company_id.exists'] = '公司ID无效。';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_lang.exists'] = '请选择文档的有效语言。';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_prefixes.public'] = '无法将主机%1$s 解析为公共地址。只有公共网站才能被爬取。';
$lang['SupportManagerAiKnowledgeSources.!error.departments.valid'] = '请选择有效的部门。';
$lang['SupportManagerAiKnowledgeSources.!error.enabled.valid'] = '请选择是否启用知识来源。';
$lang['SupportManagerAiKnowledgeSources.!error.include_subcategories.valid'] = '请选择是否包含子类别。';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.unique'] = '该条目已有相关知识来源。';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.valid'] = '请为该知识来源选择一个有效的分类、文章或回复。';
$lang['SupportManagerAiKnowledgeSources.!error.source_id.exists'] = '该知识来源不存在。';
$lang['SupportManagerAiKnowledgeSources.!error.title.empty'] = '请为该知识来源输入一个标题。';
$lang['SupportManagerAiKnowledgeSources.!error.title.length'] = '知识来源的标题长度不得超过 255 个字符。';
$lang['SupportManagerAiKnowledgeSources.!error.type.valid'] = '请选择一种有效的知识来源类型。';
$lang['SupportManagerAiKnowledgeSources.statuses.error'] = '错误';
$lang['SupportManagerAiKnowledgeSources.statuses.pending'] = '待定';
$lang['SupportManagerAiKnowledgeSources.statuses.synced'] = '已同步';
$lang['SupportManagerAiKnowledgeSources.types.external'] = '外部文档';
$lang['SupportManagerAiKnowledgeSources.types.kb_article'] = '知识库文章';
$lang['SupportManagerAiKnowledgeSources.types.kb_category'] = '知识库分类';
$lang['SupportManagerAiKnowledgeSources.types.response'] = '预设回复';
$lang['SupportManagerAiKnowledgeSources.types.response_category'] = '预定义响应类别';
$lang['SupportManagerAiKnowledgeSources.types.ticket_examples'] = '已批准的票据示例';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.count'] = '最多可输入%1$s 个排除路径。';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.valid'] = '被排除的路径“%1$s ”无效。该路径必须以 / 或 * 开头，且不能包含空格。';
$lang['SupportManagerKnowledgeCrawlScope.!error.lang.valid'] = '请选择文档的有效语言。';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.delay'] = '请求之间的延迟必须在%1$s 到%2$s 秒之间，以0.5秒为增量。';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_depth'] = '链接深度必须是介于%1$s 到%2$s 之间的整数。';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_page_kib'] = '页面大小限制必须是%1$s 到%2$s 之间的整数KiB。';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_pages'] = '最大页数必须是%1$s 到%2$s 之间的整数。';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_run_mib'] = '每次抓取的下载限制必须是%1$s 到%2$s 之间的整数MiB。';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.recrawl_days'] = '重新抓取间隔必须是%1$s 到%2$s 之间的整数天数。';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_days'] = '不刷新页面的天数必须是%1$s 到%2$s 之间的整数。';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_recrawl'] = '未更新的页面必须保留的时间至少应与重新抓取间隔天数相同。';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.timeout'] = '请求超时时间必须为从%1$s 到%2$s 之间的整数秒数。';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.count'] = '允许输入的URL数量不得超过%1$s 个。';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.empty'] = '请输入至少一个有效的网址。';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.query'] = '允许的 URL“%1$s ”中不得包含查询字符串。';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.valid'] = '允许的 URL“%1$s ”无效：%2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.count'] = '允许的查询参数不得超过%1$s 个。';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.valid'] = '查询参数“%1$s ”无效。请仅使用字母、数字以及字符 _、-、[ ]。';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.count'] = '最多可输入%1$s 个起始URL。';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.scope'] = '起始 URL“%1$s ”不在允许的 URL 范围内，或者已被排除。';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.valid'] = '起始网址“%1$s ”无效：%2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.count'] = '提交的站点地图数量不得超过%1$s 个。';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.scope'] = '网站地图“%1$s ”必须位于允许的网站之一上。';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.valid'] = '网站地图“%1$s ”无效：%2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.tags.length'] = '产品标签的长度不得超过 255 个字符。';


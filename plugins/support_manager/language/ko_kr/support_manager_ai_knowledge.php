<?php
/**
 * Support Manager Ai Knowledge
 *
 * @package blesta
 * @subpackage blesta.language.ko_kr
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['SupportManagerAiKnowledge.!error.rebuild.failed'] = '지식 인덱스 재구축을 시작할 수 없습니다.';
$lang['SupportManagerAiKnowledge.notification.paused_message'] = 'Support Manager AI 지식 색인 생성이 일시 중지되었습니다: %1$s. 색인이 재구축될 때까지 AI 초안은 지식에 기반하지 않습니다.';
$lang['SupportManagerAiKnowledge.notification.paused_title'] = 'AI 지식 색인화 일시 중지됨';
$lang['SupportManagerAiKnowledge.pause_reasons.credits'] = 'AI 계정의 크레딧이 부족합니다';
$lang['SupportManagerAiKnowledge.pause_reasons.invalid_model'] = '임베딩 모델을 사용할 수 없습니다.';
$lang['SupportManagerAiKnowledge.pause_reasons.manual'] = '담당자가 일시 중지함';
$lang['SupportManagerAiKnowledge.pause_reasons.model_mismatch'] = '임베딩 서비스에서 다른 모델을 반환했습니다.';
$lang['SupportManagerAiKnowledge.pause_reasons.token_cap'] = '월간 임베딩 토큰 한도에 도달했습니다';
$lang['SupportManagerAiKnowledge.retrieval_statuses.degraded'] = '근거 없음 (정보 없음)';
$lang['SupportManagerAiKnowledge.retrieval_statuses.disabled'] = '지식 비활성화됨';
$lang['SupportManagerAiKnowledge.retrieval_statuses.grounded'] = '접지된';
$lang['SupportManagerAiKnowledge.retrieval_statuses.insufficient'] = '증거 불충분';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.blocked'] = 'robots.txt에 의해 차단됨';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.error'] = '오류';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.excluded'] = '허용되지 않음';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.expired'] = '만료됨';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.gone'] = '삭제됨';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.noindex'] = '색인 불가';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.ok'] = '가져옴';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.queued'] = '대기 중';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.redirected'] = '이동됨';
$lang['SupportManagerAiKnowledgeDocuments.!error.document_id.approve'] = '해당 지식 문서는 검토 대기 상태가 아닙니다.';
$lang['SupportManagerAiKnowledgeDocuments.statuses.active'] = '활성';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending'] = '처리 중';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending_review'] = '검토 대기 중';
$lang['SupportManagerAiKnowledgeDocuments.statuses.stale'] = '업데이트 중';
$lang['SupportManagerAiKnowledgeDocuments.statuses.withdrawn'] = '취소됨';
$lang['SupportManagerAiKnowledgeExamples.!error.ai_generated.flagged'] = 'AI가 생성한 답변이 선택되었습니다. 이 예시에 AI가 생성한 내용이 포함되어 있는지 확인해 주세요.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.empty'] = '정답을 입력해 주세요.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.length'] = '답변의 길이는 20,000자 이내여야 합니다.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.approve'] = '검토 대기 중인 예시만 승인될 수 있습니다.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.editable'] = '해당 예시가 존재하지 않거나 취소되었습니다.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.exists'] = '해당 예제는 존재하지 않습니다.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.reject'] = '검토 대기 중인 예시만 거부될 수 있습니다.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.revoke'] = '해당 예시가 존재하지 않거나 이미 취소되었습니다.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.empty'] = '문제를 설명해 주세요.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.length'] = '문제 설명의 길이는 20,000자 이내여야 합니다.';
$lang['SupportManagerAiKnowledgeExamples.!error.reply_ids.valid'] = '이 티켓에서 하나 이상의 답변을 선택해 주세요. 메모와 로그 항목은 사용할 수 없습니다.';
$lang['SupportManagerAiKnowledgeExamples.!error.tags.length'] = '태그의 길이는 255자 이내여야 합니다.';
$lang['SupportManagerAiKnowledgeExamples.!error.ticket_id.valid'] = '유효한 티켓을 선택해 주세요.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.empty'] = '예제의 제목을 입력해 주세요.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.length'] = '예시 제목의 길이는 255자 이내여야 합니다.';
$lang['SupportManagerAiKnowledgeExamples.statuses.approved'] = '승인됨';
$lang['SupportManagerAiKnowledgeExamples.statuses.candidate'] = '검토 대기 중';
$lang['SupportManagerAiKnowledgeExamples.statuses.rejected'] = '거절됨';
$lang['SupportManagerAiKnowledgeExamples.statuses.revoked'] = '취소됨';
$lang['SupportManagerAiKnowledgeExamples.statuses.stale'] = '검토 필요';
$lang['SupportManagerAiKnowledgeGenerations.!error.dims.valid'] = '임베딩 차원 수가 유효하지 않습니다.';
$lang['SupportManagerAiKnowledgeGenerations.!error.model_id.empty'] = '임베딩 모델이 필요합니다.';
$lang['SupportManagerAiKnowledgeGenerations.statuses.active'] = '활성';
$lang['SupportManagerAiKnowledgeGenerations.statuses.building'] = '건물';
$lang['SupportManagerAiKnowledgeGenerations.statuses.retired'] = '은퇴한';
$lang['SupportManagerAiKnowledgeJobs.!error.job_id.retry'] = '실패했거나 취소된 작업만 다시 시도할 수 있습니다.';
$lang['SupportManagerAiKnowledgeJobs.!error.type.valid'] = '무효한 지식 작업입니다.';
$lang['SupportManagerAiKnowledgeJobs.statuses.cancelled'] = '취소됨';
$lang['SupportManagerAiKnowledgeJobs.statuses.done'] = '완료';
$lang['SupportManagerAiKnowledgeJobs.statuses.failed'] = '실패함';
$lang['SupportManagerAiKnowledgeJobs.statuses.queued'] = '대기 중';
$lang['SupportManagerAiKnowledgeJobs.statuses.running'] = '달리기';
$lang['SupportManagerAiKnowledgeJobs.types.crawl_source'] = '크롤링 문서';
$lang['SupportManagerAiKnowledgeJobs.types.embed_document'] = '목차 문서';
$lang['SupportManagerAiKnowledgeJobs.types.purge_document'] = '문서 삭제';
$lang['SupportManagerAiKnowledgeJobs.types.purge_generation'] = '사용 중단된 인덱스 삭제';
$lang['SupportManagerAiKnowledgeJobs.types.rebuild_generation'] = '인덱스 재구축';
$lang['SupportManagerAiKnowledgeJobs.types.sync_source'] = '동기화 소스';
$lang['SupportManagerAiKnowledgeSources.!error.allow_in_replies.valid'] = '해당 지식 출처를 답변에 사용할 수 있는지 여부를 선택해 주세요.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.required'] = '이 문서를 색인화할 권한이 있는지 확인해 주십시오.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.staff'] = '승인은 담당 직원의 확인을 받아야 합니다.';
$lang['SupportManagerAiKnowledgeSources.!error.auto_publish.valid'] = '해당 지식 소스 콘텐츠에 검토가 필요한지 여부를 선택해 주십시오.';
$lang['SupportManagerAiKnowledgeSources.!error.company_id.exists'] = '회사 ID가 유효하지 않습니다.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_lang.exists'] = '문서에 사용할 유효한 언어를 선택해 주십시오.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_prefixes.public'] = '호스트 %1$s 을 공용 주소로 변환할 수 없습니다. 크롤링이 가능한 것은 공용 웹사이트뿐입니다.';
$lang['SupportManagerAiKnowledgeSources.!error.departments.valid'] = '유효한 부서를 선택해 주세요.';
$lang['SupportManagerAiKnowledgeSources.!error.enabled.valid'] = '해당 지식 소스를 활성화할지 여부를 선택해 주십시오.';
$lang['SupportManagerAiKnowledgeSources.!error.include_subcategories.valid'] = '하위 카테고리를 포함할지 여부를 선택해 주세요.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.unique'] = '이 항목에 대한 지식 소스가 이미 존재합니다.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.valid'] = '이 지식 소스에 대해 유효한 카테고리, 문서 또는 답변을 선택해 주십시오.';
$lang['SupportManagerAiKnowledgeSources.!error.source_id.exists'] = '해당 지식 소스가 존재하지 않습니다.';
$lang['SupportManagerAiKnowledgeSources.!error.title.empty'] = '지식 소스의 제목을 입력해 주세요.';
$lang['SupportManagerAiKnowledgeSources.!error.title.length'] = '지식 소스 제목의 길이는 255자 이내여야 합니다.';
$lang['SupportManagerAiKnowledgeSources.!error.type.valid'] = '유효한 지식 출처 유형을 선택해 주십시오.';
$lang['SupportManagerAiKnowledgeSources.statuses.error'] = '오류';
$lang['SupportManagerAiKnowledgeSources.statuses.pending'] = '처리 중';
$lang['SupportManagerAiKnowledgeSources.statuses.synced'] = '동기화됨';
$lang['SupportManagerAiKnowledgeSources.types.external'] = '외부 문서';
$lang['SupportManagerAiKnowledgeSources.types.kb_article'] = '지식 기반 문서';
$lang['SupportManagerAiKnowledgeSources.types.kb_category'] = '지식 기반 카테고리';
$lang['SupportManagerAiKnowledgeSources.types.response'] = '사전 정의된 응답';
$lang['SupportManagerAiKnowledgeSources.types.response_category'] = '사전 정의된 응답 범주';
$lang['SupportManagerAiKnowledgeSources.types.ticket_examples'] = '승인된 티켓 예시';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.count'] = '%1$s 을 초과하지 않는 범위 내에서 경로를 입력할 수 있습니다.';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.valid'] = '제외된 경로 “%1$s ”는 유효하지 않습니다. 경로는 / 또는 *로 시작해야 하며 공백을 포함할 수 없습니다.';
$lang['SupportManagerKnowledgeCrawlScope.!error.lang.valid'] = '문서에 사용할 유효한 언어를 선택해 주십시오.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.delay'] = '요청 간 지연 시간은 %1$s 에서 %2$s 초 사이여야 하며, 0.5초 단위로 설정해야 합니다.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_depth'] = '링크 깊이는 %1$s 부터 %2$s 까지의 정수여야 합니다.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_page_kib'] = '페이지 크기 제한은 %1$s 에서 %2$s 까지의 범위 내에서 KiB 단위의 정수여야 합니다.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_pages'] = '최대 페이지 수는 %1$s 부터 %2$s 까지의 정수여야 합니다.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_run_mib'] = '%1$s 에서 %2$s 까지, 크롤링당 다운로드 제한은 MiB 단위의 정수여야 합니다.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.recrawl_days'] = '재크롤링 간격은 %1$s 에서 %2$s 까지의 범위 내에서 정수 일수여야 합니다.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_days'] = '새로 고침되지 않은 페이지를 보관할 일수는 %1$s 에서 %2$s 사이의 정수여야 합니다.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_recrawl'] = '새로 고침되지 않은 페이지는 재크롤링 간격만큼의 기간 동안은 반드시 보관해야 합니다.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.timeout'] = '요청 타임아웃은 %1$s 에서 %2$s 까지의 범위 내에서 정수 초 단위로 설정되어야 합니다.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.count'] = '%1$s 을 초과하지 않는 범위 내에서 URL을 입력할 수 있습니다.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.empty'] = '허용된 URL을 하나 이상 입력해 주세요.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.query'] = '허용된 URL “%1$s ”에는 쿼리 문자열이 포함되어서는 안 됩니다.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.valid'] = '허용된 URL "%1$s"은 유효하지 않습니다: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.count'] = '허용되는 쿼리 매개변수는 최대 %1$s 개까지입니다.';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.valid'] = '쿼리 매개변수 "%1$s"는 유효하지 않습니다. 영문자, 숫자 및 _, -, [, ] 문자만 사용하십시오.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.count'] = '%1$s 개 이하의 시작 URL만 입력할 수 있습니다.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.scope'] = '시작 URL "%1$s"은 허용된 URL에 포함되지 않거나 제외된 URL입니다.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.valid'] = '시작 URL "%1$s"은 유효하지 않습니다: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.count'] = '%1$s 개를 초과하지 않는 범위 내에서 사이트맵을 등록할 수 있습니다.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.scope'] = '사이트맵 “%1$s ”은 허용된 사이트 중 하나에 있어야 합니다.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.valid'] = '사이트맵 "%1$s"은 유효하지 않습니다: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.tags.length'] = '제품 태그의 길이는 255자 이내여야 합니다.';


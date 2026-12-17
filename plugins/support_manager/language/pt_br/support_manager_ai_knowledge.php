<?php
/**
 * Support Manager Ai Knowledge
 *
 * @package blesta
 * @subpackage blesta.language.pt_br
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['SupportManagerAiKnowledge.!error.rebuild.failed'] = 'Não foi possível iniciar a reconstrução do índice de conhecimento.';
$lang['SupportManagerAiKnowledge.notification.paused_message'] = 'A indexação de conhecimento do Support Manager AI foi suspensa: %1$s. Os rascunhos gerados pela IA não se baseiam no conhecimento até que o índice seja reconstruído.';
$lang['SupportManagerAiKnowledge.notification.paused_title'] = 'A indexação de conhecimento por IA foi suspensa';
$lang['SupportManagerAiKnowledge.pause_reasons.credits'] = 'A conta de IA não possui créditos suficientes';
$lang['SupportManagerAiKnowledge.pause_reasons.invalid_model'] = 'O modelo de incorporação não está disponível';
$lang['SupportManagerAiKnowledge.pause_reasons.manual'] = 'Pausado pela equipe';
$lang['SupportManagerAiKnowledge.pause_reasons.model_mismatch'] = 'O serviço de incorporação retornou um modelo diferente';
$lang['SupportManagerAiKnowledge.pause_reasons.token_cap'] = 'O limite mensal de tokens de incorporação foi atingido';
$lang['SupportManagerAiKnowledge.retrieval_statuses.degraded'] = 'Sem fundamento (informação indisponível)';
$lang['SupportManagerAiKnowledge.retrieval_statuses.disabled'] = 'Conhecimento desativado';
$lang['SupportManagerAiKnowledge.retrieval_statuses.grounded'] = 'Sem poder sair';
$lang['SupportManagerAiKnowledge.retrieval_statuses.insufficient'] = 'Provas insuficientes';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.blocked'] = 'Bloqueado pelo arquivo robots.txt';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.error'] = 'Erro';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.excluded'] = 'Não permitido';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.expired'] = 'Vencido';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.gone'] = 'Removido';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.noindex'] = 'Não indexável';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.ok'] = 'Recuperado';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.queued'] = 'Na fila';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.redirected'] = 'Movido';
$lang['SupportManagerAiKnowledgeDocuments.!error.document_id.approve'] = 'O documento de conhecimento não está aguardando revisão.';
$lang['SupportManagerAiKnowledgeDocuments.statuses.active'] = 'Ativo';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending'] = 'Em espera';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending_review'] = 'Aguardando revisão';
$lang['SupportManagerAiKnowledgeDocuments.statuses.stale'] = 'Atualizando';
$lang['SupportManagerAiKnowledgeDocuments.statuses.withdrawn'] = 'Retirado';
$lang['SupportManagerAiKnowledgeExamples.!error.ai_generated.flagged'] = 'Foi selecionada uma resposta gerada por IA. Confirme se o exemplo inclui conteúdo gerado por IA.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.empty'] = 'Por favor, insira a resposta.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.length'] = 'A resposta não pode ter mais de 20.000 caracteres.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.approve'] = 'Somente os exemplos que estão aguardando revisão podem ser aprovados.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.editable'] = 'O exemplo não existe ou foi revogado.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.exists'] = 'O exemplo não existe.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.reject'] = 'Somente os exemplos que estão aguardando revisão podem ser rejeitados.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.revoke'] = 'O exemplo não existe ou já foi revogado.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.empty'] = 'Por favor, descreva o problema.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.length'] = 'A descrição do problema não pode ter mais de 20.000 caracteres.';
$lang['SupportManagerAiKnowledgeExamples.!error.reply_ids.valid'] = 'Selecione uma ou mais respostas deste ticket. Não é possível utilizar notas nem entradas de registro.';
$lang['SupportManagerAiKnowledgeExamples.!error.tags.length'] = 'As tags não podem ter mais de 255 caracteres.';
$lang['SupportManagerAiKnowledgeExamples.!error.ticket_id.valid'] = 'Selecione um ingresso válido.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.empty'] = 'Insira um título para o exemplo.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.length'] = 'O título do exemplo não pode ter mais de 255 caracteres.';
$lang['SupportManagerAiKnowledgeExamples.statuses.approved'] = 'Aprovado';
$lang['SupportManagerAiKnowledgeExamples.statuses.candidate'] = 'Aguardando revisão';
$lang['SupportManagerAiKnowledgeExamples.statuses.rejected'] = 'Rejeitado';
$lang['SupportManagerAiKnowledgeExamples.statuses.revoked'] = 'Revogado';
$lang['SupportManagerAiKnowledgeExamples.statuses.stale'] = 'Precisa ser revisado';
$lang['SupportManagerAiKnowledgeGenerations.!error.dims.valid'] = 'O número de dimensões de incorporação é inválido.';
$lang['SupportManagerAiKnowledgeGenerations.!error.model_id.empty'] = 'É necessário um modelo de incorporação.';
$lang['SupportManagerAiKnowledgeGenerations.statuses.active'] = 'Ativo';
$lang['SupportManagerAiKnowledgeGenerations.statuses.building'] = 'Construção';
$lang['SupportManagerAiKnowledgeGenerations.statuses.retired'] = 'Aposentado';
$lang['SupportManagerAiKnowledgeJobs.!error.job_id.retry'] = 'Somente tarefas com falha ou canceladas podem ser repetidas.';
$lang['SupportManagerAiKnowledgeJobs.!error.type.valid'] = 'Tarefa de conhecimento inválida.';
$lang['SupportManagerAiKnowledgeJobs.statuses.cancelled'] = 'Cancelado';
$lang['SupportManagerAiKnowledgeJobs.statuses.done'] = 'Concluído';
$lang['SupportManagerAiKnowledgeJobs.statuses.failed'] = 'Falha';
$lang['SupportManagerAiKnowledgeJobs.statuses.queued'] = 'Na fila';
$lang['SupportManagerAiKnowledgeJobs.statuses.running'] = 'Corrida';
$lang['SupportManagerAiKnowledgeJobs.types.crawl_source'] = 'Documentação do Crawl';
$lang['SupportManagerAiKnowledgeJobs.types.embed_document'] = 'Índice do documento';
$lang['SupportManagerAiKnowledgeJobs.types.purge_document'] = 'Excluir documento';
$lang['SupportManagerAiKnowledgeJobs.types.purge_generation'] = 'Limpar o Índice de Itens Desativados';
$lang['SupportManagerAiKnowledgeJobs.types.rebuild_generation'] = 'Recriar índice';
$lang['SupportManagerAiKnowledgeJobs.types.sync_source'] = 'Fonte de sincronização';
$lang['SupportManagerAiKnowledgeSources.!error.allow_in_replies.valid'] = 'Por favor, escolha se a fonte de conhecimento pode ser utilizada nas respostas.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.required'] = 'Por favor, confirme se você está autorizado a indexar esta documentação.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.staff'] = 'A autorização deve ser confirmada por um funcionário.';
$lang['SupportManagerAiKnowledgeSources.!error.auto_publish.valid'] = 'Por favor, indique se o conteúdo da fonte de conhecimento precisa ser revisado.';
$lang['SupportManagerAiKnowledgeSources.!error.company_id.exists'] = 'ID da empresa inválido.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_lang.exists'] = 'Selecione um idioma válido para a documentação.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_prefixes.public'] = 'Não foi possível resolver o endereço do servidor %1$s em um endereço público. Apenas sites públicos podem ser rastreados.';
$lang['SupportManagerAiKnowledgeSources.!error.departments.valid'] = 'Selecione departamentos válidos.';
$lang['SupportManagerAiKnowledgeSources.!error.enabled.valid'] = 'Por favor, escolha se a fonte de conhecimento está ativada.';
$lang['SupportManagerAiKnowledgeSources.!error.include_subcategories.valid'] = 'Por favor, escolha se deseja incluir subcategorias.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.unique'] = 'Já existe uma fonte de conhecimento para este item.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.valid'] = 'Selecione uma categoria, um artigo ou uma resposta válida para esta fonte de conhecimento.';
$lang['SupportManagerAiKnowledgeSources.!error.source_id.exists'] = 'A fonte de conhecimento não existe.';
$lang['SupportManagerAiKnowledgeSources.!error.title.empty'] = 'Insira um título para a fonte de conhecimento.';
$lang['SupportManagerAiKnowledgeSources.!error.title.length'] = 'O título da fonte de conhecimento não pode ter mais de 255 caracteres.';
$lang['SupportManagerAiKnowledgeSources.!error.type.valid'] = 'Selecione um tipo válido de fonte de conhecimento.';
$lang['SupportManagerAiKnowledgeSources.statuses.error'] = 'Erro';
$lang['SupportManagerAiKnowledgeSources.statuses.pending'] = 'Em espera';
$lang['SupportManagerAiKnowledgeSources.statuses.synced'] = 'Sincronizado';
$lang['SupportManagerAiKnowledgeSources.types.external'] = 'Documentação externa';
$lang['SupportManagerAiKnowledgeSources.types.kb_article'] = 'Artigo da Base de Conhecimento';
$lang['SupportManagerAiKnowledgeSources.types.kb_category'] = 'Categoria da Base de Conhecimento';
$lang['SupportManagerAiKnowledgeSources.types.response'] = 'Resposta predefinida';
$lang['SupportManagerAiKnowledgeSources.types.response_category'] = 'Categoria de resposta predefinida';
$lang['SupportManagerAiKnowledgeSources.types.ticket_examples'] = 'Exemplos de bilhetes aprovados';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.count'] = 'Não é permitido inserir mais do que %1$s caminhos excluídos.';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.valid'] = 'O caminho excluído “%1$s ” não é válido. Ele deve começar com / ou * e não pode conter espaços.';
$lang['SupportManagerKnowledgeCrawlScope.!error.lang.valid'] = 'Selecione um idioma válido para a documentação.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.delay'] = 'O intervalo entre as solicitações deve ser de %1$s a %2$s segundos, em incrementos de 0,5 segundos.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_depth'] = 'A profundidade do link deve ser um número inteiro entre %1$s e %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_page_kib'] = 'O limite do tamanho da página deve ser um número inteiro de KiB, com valores entre %1$s e %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_pages'] = 'O número máximo de páginas deve ser um número inteiro compreendido entre %1$s e %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_run_mib'] = 'O limite de download por rastreamento deve ser um número inteiro em MiB, definido em %1$s para %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.recrawl_days'] = 'O intervalo entre as novas varreduras deve ser um número inteiro de dias, com valores compreendidos entre %1$s e %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_days'] = 'O número de dias durante os quais as páginas devem permanecer sem atualização deve ser um número inteiro compreendido entre %1$s e %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_recrawl'] = 'As páginas não atualizadas devem ser mantidas por, no mínimo, o mesmo número de dias que o intervalo de nova varredura.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.timeout'] = 'O tempo limite da solicitação deve ser um número inteiro de segundos, com o formato de %1$s a %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.count'] = 'Não é permitido inserir mais do que %1$s URLs.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.empty'] = 'Insira pelo menos um URL válido.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.query'] = 'A URL permitida “%1$s ” não pode conter uma string de consulta.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.valid'] = 'A URL permitida “%1$s ” não é válida: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.count'] = 'Não podem ser permitidos mais do que %1$s parâmetros de consulta.';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.valid'] = 'O parâmetro de consulta “%1$s ” não é válido. Use apenas letras, números e os caracteres _, -, [] e ].';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.count'] = 'Não é permitido inserir mais do que %1$s URLs iniciais.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.scope'] = 'A URL inicial “%1$s ” não está entre as URLs permitidas ou foi excluída.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.valid'] = 'A URL inicial “%1$s ” não é válida: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.count'] = 'Não é permitido inscrever mais do que %1$s mapas de site.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.scope'] = 'O mapa do site “%1$s ” deve estar em um dos sites permitidos.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.valid'] = 'O mapa do site “%1$s ” não é válido: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.tags.length'] = 'As tags dos produtos não podem ter mais de 255 caracteres.';


<?php
/**
 * Stripe Payments
 *
 * @package blesta
 * @subpackage blesta.language.pt_br
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['StripePayments.!error.account_customer_mismatch'] = 'Essa conta bancária não está associada à sua conta e não pode ser utilizada.';
$lang['StripePayments.!error.ach.invalid_account'] = 'Não foi possível localizar a conta bancária desse cliente.';
$lang['StripePayments.!error.ach.unverified'] = 'Não foi possível verificar a conta bancária. Confirme os valores dos depósitos e tente novamente.';
$lang['StripePayments.!error.auth'] = 'O gateway não pôde se autenticar.';
$lang['StripePayments.!error.bank_account_unverified'] = 'Você precisa verificar sua conta bancária antes de poder usá-la para fazer um pagamento.';
$lang['StripePayments.!error.india_mandate_max_amount.format'] = 'Insira um valor válido para o valor máximo da cobrança recorrente.';
$lang['StripePayments.!error.invalid_request_error'] = 'O gateway de pagamento retornou um erro ao processar a solicitação.';
$lang['StripePayments.!error.oauth.account_check_failed'] = 'Não foi possível verificar a conta à qual suas chaves de API pertencem; portanto, nada foi alterado. Por favor, tente novamente.';
$lang['StripePayments.!error.oauth.account_mismatch'] = 'Essa não é a conta do Stripe que suas chaves de API utilizam, portanto, nada mudou. Para mudar para ela, selecione “Usar uma conta diferente”.';
$lang['StripePayments.!error.oauth.convert_no_key'] = 'Não há chaves de API para alternar, portanto, nada mudou. Use a opção “Conectar com o Stripe” em vez disso.';
$lang['StripePayments.!error.oauth.extras_invalid'] = 'Solicitação não reconhecida. Atualize a página e tente novamente.';
$lang['StripePayments.!error.oauth.key_unrecognized'] = 'Essa chave não pode ser alterada neste momento, portanto, nada mudou. Escolha “Usar uma conta diferente” em vez disso.';
$lang['StripePayments.!error.oauth.keys_stored'] = 'Esse gateway usa chaves de API, portanto, nada mudou. Escolha “Mudar para o Stripe Connect” ou “Usar uma conta diferente”.';
$lang['StripePayments.!error.oauth.mode_mismatch'] = 'Essa autorização não corresponde ao modo das suas chaves de API (produção ou teste), por isso nada mudou.';
$lang['StripePayments.!error.payment_method_microdeposit_failed'] = 'Não foi possível enviar depósitos para essa conta bancária. Verifique os dados da conta e tente novamente.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_attempts_exceeded'] = 'Você excedeu o número permitido de tentativas de verificação. Remova esta conta de pagamento e adicione-a novamente.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_timeout'] = 'Essa conta bancária não foi verificada dentro do prazo permitido. Por favor, remova essa conta de pagamento e adicione-a novamente.';
$lang['StripePayments.!error.publishable_key.empty'] = 'Digite uma chave publicável.';
$lang['StripePayments.!error.secret_key.empty'] = 'Digite uma chave secreta.';
$lang['StripePayments.!error.secret_key.valid'] = 'Não foi possível conectar-se à API do Stripe usando a chave secreta fornecida.';
$lang['StripePayments.!error.setup_intent_missing'] = 'Não foi possível localizar a verificação da conta bancária. Remova esta conta de pagamento e adicione-a novamente.';
$lang['StripePayments.!error.verification_incomplete'] = 'Não foi possível verificar essa conta bancária. Verifique os dados inseridos e tente novamente.';
$lang['StripePayments.ach_form.collect_button'] = 'Conectar conta bancária';
$lang['StripePayments.ach_form.collect_cancelled'] = 'Nenhuma conta bancária foi vinculada. Por favor, tente novamente.';
$lang['StripePayments.ach_form.collect_notice'] = 'Conecte sua conta bancária para autorizar pagamentos. Você pode fazer login no seu banco para conectar a conta instantaneamente ou inserir manualmente os números da conta e do código de identificação do banco.';
$lang['StripePayments.ach_form.collect_requirements'] = 'Insira seu nome e endereço de cobrança acima para vincular uma conta bancária.';
$lang['StripePayments.ach_form.confirm_failed'] = 'Não foi possível autorizar essa conta bancária. Tente conectá-la novamente.';
$lang['StripePayments.ach_form.current_account'] = 'Conta bancária atual: %1$s terminando em %2$s';
$lang['StripePayments.ach_form.field_account_number'] = 'Número da conta';
$lang['StripePayments.ach_form.field_first_deposit'] = 'Primeiro depósito';
$lang['StripePayments.ach_form.field_holder_type'] = 'Tipo de suporte';
$lang['StripePayments.ach_form.field_holder_type_company'] = 'Empresa';
$lang['StripePayments.ach_form.field_holder_type_individual'] = 'Individual';
$lang['StripePayments.ach_form.field_routing_number'] = 'Número da conta corrente';
$lang['StripePayments.ach_form.field_second_deposit'] = 'Segundo depósito';
$lang['StripePayments.ach_form.field_type'] = 'Tipo de conta';
$lang['StripePayments.ach_form.legacy_notice'] = 'Essa conta bancária foi salva por meio de uma integração mais antiga que não é mais compatível. Conecte sua conta bancária novamente para continuar pagando com ela.';
$lang['StripePayments.ach_form.mandate_accept'] = 'Aceitar e continuar';
$lang['StripePayments.ach_form.mandate_authorization'] = 'Ao clicar em “Aceitar e Continuar”, você autoriza a %1$s a debitar da conta bancária indicada acima qualquer valor devido por cobranças decorrentes do uso dos serviços do site %1$s e/ou da compra de produtos no site %1$s, de acordo com os termos e condições do site %1$s, até que essa autorização seja revogada. Você pode alterar ou cancelar essa autorização a qualquer momento, mediante notificação enviada para %1$s com antecedência de 30 (trinta) dias.';
$lang['StripePayments.ach_form.mandate_future_usage'] = 'Se você usar os serviços da %1$s ou comprar produtos adicionais periodicamente de acordo com os termos da %1$s, você autoriza a %1$s a debitar sua conta bancária periodicamente. Os pagamentos que não se enquadrarem nos débitos regulares autorizados acima somente serão debitados após a obtenção de sua autorização.';
$lang['StripePayments.ach_form.not_collected'] = 'Por favor, vincule sua conta bancária e aceite a autorização antes de continuar.';
$lang['StripePayments.ach_form.pending_microdeposits'] = 'Sua conta bancária foi vinculada. Enviaremos um pequeno depósito para ela dentro de 1 a 2 dias úteis, e você precisará confirmá-lo antes que a conta possa ser utilizada.';
$lang['StripePayments.ach_form.replace_button'] = 'Use uma conta bancária diferente';
$lang['StripePayments.ach_form.verification_notice'] = 'A conta bancária atualmente cadastrada não foi verificada. Ao inserir os novos dados da conta bancária abaixo, os dados atuais serão substituídos.';
$lang['StripePayments.ach_form.verified'] = 'Sua conta bancária foi vinculada e verificada.';
$lang['StripePayments.ach_form.working'] = 'Aguarde, por favor...';
$lang['StripePayments.ach_verification_form.amounts_notice'] = 'Se o seu banco exibir dois pequenos depósitos em vez de um código de verificação, deixe o campo acima em branco e insira os valores dos depósitos em centavos abaixo.';
$lang['StripePayments.ach_verification_form.field_descriptor_code'] = 'Código de verificação';
$lang['StripePayments.ach_verification_form.field_first_deposit'] = 'Primeiro depósito';
$lang['StripePayments.ach_verification_form.field_second_deposit'] = 'Segundo depósito';
$lang['StripePayments.ach_verification_form.notice'] = 'Enviamos um pequeno depósito para sua conta bancária. Digite o código de 6 dígitos que consta no seu extrato bancário para confirmar a conta.';
$lang['StripePayments.ach_verification_form.placeholder_descriptor_code'] = 'SM11AA';
$lang['StripePayments.ach_verification_form.tooltip_descriptor_code'] = 'Esse código de 6 caracteres começa com SM e aparece na descrição de um depósito de $0,01 no seu extrato.';
$lang['StripePayments.charge_description'] = 'Cobrança de %1$s';
$lang['StripePayments.charge_description_default'] = 'Cobrança de um valor específico';
$lang['StripePayments.description'] = 'Usa o Stripe Elements e a API de solicitação de pagamento para lidar automaticamente com o 3D Secure e o SCA para enviar cartões de crédito diretamente pelo Stripe';
$lang['StripePayments.heading_legacy_ach_accounts'] = 'Contas bancárias antigas';
$lang['StripePayments.heading_migrate_accounts'] = 'Migrar contas de pagamento antigas';
$lang['StripePayments.india_mandate_max_amount'] = 'Valor máximo da cobrança recorrente (Índia)';
$lang['StripePayments.india_mandate_max_amount_note'] = 'Obrigatório para habilitar cobranças recorrentes automáticas para cartões emitidos na Índia. Este é o valor máximo que pode ser cobrado de um cartão desse tipo em qualquer pagamento futuro fora da sessão, na moeda em que a transação estiver sendo processada. Deixe em branco para permitir que os cartões indianos sejam salvos sem a necessidade de registro para cobranças recorrentes automáticas.';
$lang['StripePayments.migrate_accounts'] = 'Migrar contas';
$lang['StripePayments.name'] = 'Stripe Payments';
$lang['StripePayments.oauth.api_keys'] = 'Como usar chaves de API';
$lang['StripePayments.oauth.badge_live'] = 'Ao vivo';
$lang['StripePayments.oauth.badge_test'] = 'Teste';
$lang['StripePayments.oauth.connect'] = 'Conecte-se ao Stripe';
$lang['StripePayments.oauth.connect_test'] = 'Configure no modo sandbox/teste, em vez disso';
$lang['StripePayments.oauth.connect_text'] = 'Conecte sua conta do Stripe para começar a aceitar pagamentos. Suas credenciais são gerenciadas automaticamente, portanto, não é necessário copiar nem atualizar chaves de API.';
$lang['StripePayments.oauth.connected'] = 'Conectado à conta do Stripe %1$s';
$lang['StripePayments.oauth.convert'] = 'Mudar para o Stripe Connect';
$lang['StripePayments.oauth.convert_restricted'] = 'Chaves restritas não podem ser migradas diretamente para o Stripe Connect.';
$lang['StripePayments.oauth.convert_text'] = 'Mude para o Stripe Connect para não precisar mais gerenciar chaves. Sua conta e as formas de pagamento salvas serão mantidas.';
$lang['StripePayments.oauth.disconnect'] = 'Desconectar';
$lang['StripePayments.oauth.modal_cancel'] = 'Cancelar';
$lang['StripePayments.oauth.modal_disconnect_text'] = 'Isso revoga o acesso do Blesta à sua conta do Stripe e deixa o gateway sem configuração; portanto, nenhum outro pagamento poderá ser processado até que ele seja configurado novamente. As formas de pagamento salvas dos seus clientes permanecem na sua conta do Stripe e voltarão a funcionar se você se reconectar à mesma conta.';
$lang['StripePayments.oauth.modal_disconnect_title'] = 'Desconectar do Stripe';
$lang['StripePayments.oauth.modal_reconnect_count'] = '%1$s Os meios de pagamento salvos funcionam apenas com a conta atual.';
$lang['StripePayments.oauth.modal_reconnect_count_one'] = 'Apenas um meio de pagamento salvo funciona com a conta atual.';
$lang['StripePayments.oauth.modal_reconnect_submit'] = 'Continuar para o Stripe';
$lang['StripePayments.oauth.modal_reconnect_test'] = 'Usar o modo de teste';
$lang['StripePayments.oauth.modal_reconnect_text'] = 'Escolha uma conta no Stripe. A conexão atual continuará ativa até que você conclua o processo.';
$lang['StripePayments.oauth.modal_reconnect_title'] = 'Reconectar-se ao Stripe';
$lang['StripePayments.oauth.modal_replace_count'] = '%1$s os meios de pagamento salvos deixarão de funcionar.';
$lang['StripePayments.oauth.modal_replace_count_one'] = '1 forma de pagamento salva deixará de funcionar.';
$lang['StripePayments.oauth.modal_replace_submit'] = 'Continuar para o Stripe';
$lang['StripePayments.oauth.modal_replace_text'] = 'Suas chaves de API serão substituídas pelas da conta que você autorizar. Os meios de pagamento salvos permanecerão associados à conta atual e não funcionarão com a nova.';
$lang['StripePayments.oauth.modal_replace_title'] = 'Use uma conta diferente da Stripe';
$lang['StripePayments.oauth.pending'] = 'Uma autorização do Stripe está em andamento.';
$lang['StripePayments.oauth.pending_cancel'] = 'Cancelar';
$lang['StripePayments.oauth.pending_connected'] = 'Uma autorização do Stripe está em andamento. A conexão atual continua ativa até que ela seja concluída.';
$lang['StripePayments.oauth.reconnect'] = 'Reconectar';
$lang['StripePayments.oauth.recovery'] = 'O Stripe está desconectado. Clique em “Conectar com o Stripe” para concluir a configuração. Ao se reconectar à mesma conta do Stripe, os meios de pagamento salvos dos seus clientes serão restaurados.';
$lang['StripePayments.oauth.replace'] = 'Use uma conta diferente';
$lang['StripePayments.oauth.revocation_pending'] = 'Não foi possível desconectar a conta do Stripe conectada anteriormente: %1$s. Tente novamente ou remova-a do seu painel do Stripe.';
$lang['StripePayments.oauth.revocation_retry'] = 'Tentar novamente';
$lang['StripePayments.oauth.use_api_keys'] = 'Use chaves de API em vez disso';
$lang['StripePayments.publishable_key'] = 'Chave publicável de API';
$lang['StripePayments.request_three_d_secure'] = 'Fluxo de autenticação 3D Secure';
$lang['StripePayments.request_three_d_secure_automatic'] = 'Permitir que o Stripe determine quando apresentar um desafio do 3D Secure';
$lang['StripePayments.request_three_d_secure_challenge'] = 'Apresentar o desafio do 3D Secure sempre que um cliente salvar um método de pagamento ou processar um método de pagamento (armazenado ou não armazenado)';
$lang['StripePayments.request_three_d_secure_frictionless'] = 'Apresentar o desafio do 3D Secure sempre que um cliente salvar um método de pagamento ou processar um método de pagamento não armazenado';
$lang['StripePayments.request_three_d_secure_note'] = 'Se você for um usuário do Stripe baseado na Índia, antes de salvar um novo cartão com o Stripe, deverá sempre executar a autenticação 3D Secure (3DS).';
$lang['StripePayments.secret_key'] = 'Chave secreta da API';
$lang['StripePayments.text_accounts_remaining'] = 'Contas restantes: %1$s';
$lang['StripePayments.text_legacy_ach_accounts'] = 'Essas contas continuam sendo debitadas normalmente e não exigem nenhuma ação imediata. Elas não podem ser convertidas automaticamente, pois o Stripe não permite que uma conta bancária cadastrada seja salva novamente em nome do cliente. Para migrar um cliente para a integração atual, peça a ele que remova a conta bancária e a adicione novamente.';
$lang['StripePayments.text_migrate_accounts'] = 'Você pode migrar automaticamente as contas de pagamento armazenadas fora do local pelo gateway antigo do Stripe para esse gateway do Stripe Payments. As contas que não estão armazenadas fora do local devem ser migradas por meio da criação manual de novas contas de pagamento. Para evitar timeouts, as migrações serão feitas em lotes de %1$s. Execute isso quantas vezes forem necessárias para migrar todas as contas de pagamento.';
$lang['StripePayments.tooltip_india_mandate_max_amount'] = 'De acordo com as normas do RBI, cobranças recorrentes (fora do horário de atendimento) em cartões indianos que ultrapassem esse valor exigirão que o cliente autentique o pagamento separadamente.';
$lang['StripePayments.tooltip_publishable_key'] = 'Sua chave publicável de API é específica para o modo ao vivo ou de teste. Certifique-se de que esteja usando a chave correta.';
$lang['StripePayments.tooltip_secret_key'] = 'Sua chave secreta de API é específica para o modo ao vivo ou de teste. Certifique-se de que esteja usando a chave correta.';
$lang['StripePayments.warning_legacy_ach_accounts'] = '%1$s As contas bancárias ainda são armazenadas por meio de uma integração que a Stripe considerou obsoleta.';
$lang['StripePayments.warning_migrate_accounts'] = 'Não desinstale o gateway antigo do Stripe até que você termine de usar essa ferramenta de migração. Se fizer isso, a ferramenta ficará inacessível.';
$lang['StripePayments.webhook'] = 'Webhook do Stripe';
$lang['StripePayments.webhook_note'] = 'Recomenda-se configurar o seguinte URL como um Webhook para eventos "payment_intent" e "charge" em sua conta do Stripe.';


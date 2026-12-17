<?php
/**
 * Stripe Payments
 *
 * @package blesta
 * @subpackage blesta.language.pt_pt
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['StripePayments.!error.account_customer_mismatch'] = 'Esta conta bancária não está associada à sua conta e não pode ser utilizada.';
$lang['StripePayments.!error.ach.invalid_account'] = 'Não foi possível encontrar a conta bancária deste cliente.';
$lang['StripePayments.!error.ach.unverified'] = 'Não foi possível verificar a conta bancária. Por favor, confirme os montantes dos depósitos e tente novamente.';
$lang['StripePayments.!error.auth'] = 'A porta de entrada não pôde autenticar-se.';
$lang['StripePayments.!error.bank_account_unverified'] = 'É necessário verificar a sua conta bancária antes de a poder utilizar para efetuar um pagamento.';
$lang['StripePayments.!error.india_mandate_max_amount.format'] = 'Introduza, por favor, um montante válido para o débito recorrente máximo.';
$lang['StripePayments.!error.invalid_request_error'] = 'O gateway de pagamento devolveu um erro ao processar o pedido.';
$lang['StripePayments.!error.oauth.account_check_failed'] = 'Não foi possível verificar a conta à qual as suas chaves de API pertencem, pelo que nada foi alterado. Por favor, tente novamente.';
$lang['StripePayments.!error.oauth.account_mismatch'] = 'Essa não é a conta Stripe que as suas chaves API utilizam, pelo que nada mudou. Para mudar para essa conta, selecione «Utilizar uma conta diferente».';
$lang['StripePayments.!error.oauth.convert_no_key'] = 'Não há chaves de API entre as quais se possa alternar, pelo que nada mudou. Em vez disso, utilize a opção «Ligar ao Stripe».';
$lang['StripePayments.!error.oauth.extras_invalid'] = 'O pedido não foi reconhecido. Atualize a página e tente novamente.';
$lang['StripePayments.!error.oauth.key_unrecognized'] = 'Esta chave não pode ser alterada neste momento, pelo que nada mudou. Em vez disso, selecione «Utilizar uma conta diferente».';
$lang['StripePayments.!error.oauth.keys_stored'] = 'Este gateway utiliza chaves de API, pelo que nada mudou. Escolha «Mudar para o Stripe Connect» ou «Utilizar uma conta diferente».';
$lang['StripePayments.!error.oauth.mode_mismatch'] = 'Essa autorização não corresponde ao modo das suas chaves de API (produção ou teste), pelo que nada mudou.';
$lang['StripePayments.!error.payment_method_microdeposit_failed'] = 'Não foi possível efetuar depósitos nesta conta bancária. Por favor, verifique os dados da conta e tente novamente.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_attempts_exceeded'] = 'Excedeste o número de tentativas de verificação permitidas. Por favor, elimina esta conta de pagamento e adiciona-a novamente.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_timeout'] = 'Esta conta bancária não foi verificada dentro do prazo permitido. Por favor, elimine esta conta de pagamento e adicione-a novamente.';
$lang['StripePayments.!error.publishable_key.empty'] = 'Introduza uma chave publicável.';
$lang['StripePayments.!error.secret_key.empty'] = 'Introduza uma chave secreta.';
$lang['StripePayments.!error.secret_key.valid'] = 'Não foi possível estabelecer ligação à API Stripe utilizando a chave secreta fornecida.';
$lang['StripePayments.!error.setup_intent_missing'] = 'Não foi possível encontrar a verificação da conta bancária. Por favor, elimine esta conta de pagamento e adicione-a novamente.';
$lang['StripePayments.!error.verification_incomplete'] = 'Não foi possível verificar esta conta bancária. Verifique os dados que introduziu e tente novamente.';
$lang['StripePayments.ach_form.collect_button'] = 'Ligar conta bancária';
$lang['StripePayments.ach_form.collect_cancelled'] = 'Não foi associada nenhuma conta bancária. Por favor, tente novamente.';
$lang['StripePayments.ach_form.collect_notice'] = 'Ligue a sua conta bancária para autorizar pagamentos. Pode iniciar sessão na sua conta bancária para efetuar a ligação instantaneamente ou introduzir manualmente os números da conta e do código de identificação do banco.';
$lang['StripePayments.ach_form.collect_requirements'] = 'Introduza o seu nome e endereço de faturação acima para associar uma conta bancária.';
$lang['StripePayments.ach_form.confirm_failed'] = 'Não foi possível autorizar esta conta bancária. Por favor, tente ligá-la novamente.';
$lang['StripePayments.ach_form.current_account'] = 'Conta bancária atual: %1$s que termina em %2$s';
$lang['StripePayments.ach_form.field_account_number'] = 'Número de conta';
$lang['StripePayments.ach_form.field_first_deposit'] = 'Primeiro depósito';
$lang['StripePayments.ach_form.field_holder_type'] = 'Tipo de suporte';
$lang['StripePayments.ach_form.field_holder_type_company'] = 'Empresa';
$lang['StripePayments.ach_form.field_holder_type_individual'] = 'Individual';
$lang['StripePayments.ach_form.field_routing_number'] = 'Número de registo';
$lang['StripePayments.ach_form.field_second_deposit'] = 'Segundo depósito';
$lang['StripePayments.ach_form.field_type'] = 'Tipo de conta';
$lang['StripePayments.ach_form.legacy_notice'] = 'Esta conta bancária foi guardada através de uma integração mais antiga que já não é suportada. Por favor, volte a associar a sua conta bancária para continuar a efetuar pagamentos com ela.';
$lang['StripePayments.ach_form.mandate_accept'] = 'Aceitar e Continuar';
$lang['StripePayments.ach_form.mandate_authorization'] = 'Ao clicar em «Aceitar e Continuar», autoriza a %1$s a debitar da conta bancária acima indicada qualquer montante devido a encargos decorrentes da sua utilização dos serviços do site %1$s e/ou da compra de produtos no site %1$s, nos termos do site %1$s e das respetivas condições, até que esta autorização seja revogada. Pode alterar ou cancelar esta autorização a qualquer momento, mediante notificação enviada para %1$s com 30 (trinta) dias de antecedência.';
$lang['StripePayments.ach_form.mandate_future_usage'] = 'Se utilizar os serviços de %1$s ou comprar produtos adicionais periodicamente de acordo com os termos de %1$s, autoriza %1$s a debitar a sua conta bancária periodicamente. Os pagamentos que não se enquadram nos débitos regulares autorizados acima só serão debitados após a obtenção da sua autorização.';
$lang['StripePayments.ach_form.not_collected'] = 'Por favor, associe a sua conta bancária e aceite a autorização antes de continuar.';
$lang['StripePayments.ach_form.pending_microdeposits'] = 'A sua conta bancária foi associada. Iremos enviar um pequeno depósito para essa conta no prazo de 1 a 2 dias úteis, que terá de confirmar antes de poder utilizar a conta.';
$lang['StripePayments.ach_form.replace_button'] = 'Utilize uma conta bancária diferente';
$lang['StripePayments.ach_form.verification_notice'] = 'A conta bancária atualmente registada ainda não foi verificada. Ao introduzir os novos dados da conta bancária abaixo, esta será substituída.';
$lang['StripePayments.ach_form.verified'] = 'A sua conta bancária foi associada e verificada.';
$lang['StripePayments.ach_form.working'] = 'Por favor, aguarde...';
$lang['StripePayments.ach_verification_form.amounts_notice'] = 'Se o seu banco apresentar dois pequenos depósitos em vez de um código de verificação, deixe o campo acima em branco e introduza os montantes dos depósitos em cêntimos abaixo.';
$lang['StripePayments.ach_verification_form.field_descriptor_code'] = 'Código de verificação';
$lang['StripePayments.ach_verification_form.field_first_deposit'] = 'Primeiro depósito';
$lang['StripePayments.ach_verification_form.field_second_deposit'] = 'Segundo Depósito';
$lang['StripePayments.ach_verification_form.notice'] = 'Enviámos um pequeno depósito para a sua conta bancária. Introduza o código de 6 dígitos que consta do seu extrato bancário para verificar a conta.';
$lang['StripePayments.ach_verification_form.placeholder_descriptor_code'] = 'SM11AA';
$lang['StripePayments.ach_verification_form.tooltip_descriptor_code'] = 'Este código de 6 caracteres começa por SM e aparece na descrição de um depósito de $0,01 no seu extrato.';
$lang['StripePayments.charge_description'] = 'Cobrar por %1$s';
$lang['StripePayments.charge_description_default'] = 'Cobrança de um montante específico';
$lang['StripePayments.description'] = 'Utiliza os elementos do Stripe e a API de pedido de pagamento para tratar automaticamente o 3D Secure e o SCA para enviar cartões de crédito diretamente através do Stripe';
$lang['StripePayments.heading_legacy_ach_accounts'] = 'Contas bancárias antigas';
$lang['StripePayments.heading_migrate_accounts'] = 'Migrar contas de pagamento antigas';
$lang['StripePayments.india_mandate_max_amount'] = 'Montante máximo da cobrança recorrente (Índia)';
$lang['StripePayments.india_mandate_max_amount_note'] = 'Necessário para ativar os débitos recorrentes automáticos para cartões emitidos na Índia. Este é o montante máximo que pode ser debitado desse cartão em qualquer pagamento futuro fora de sessão, na moeda em que o pagamento está a ser processado. Deixe em branco para permitir que os cartões indianos sejam guardados sem registo para débitos recorrentes automáticos.';
$lang['StripePayments.migrate_accounts'] = 'Migrar contas';
$lang['StripePayments.name'] = 'Stripe Payments';
$lang['StripePayments.oauth.api_keys'] = 'Utilização de chaves API';
$lang['StripePayments.oauth.badge_live'] = 'Ao vivo';
$lang['StripePayments.oauth.badge_test'] = 'Teste';
$lang['StripePayments.oauth.connect'] = 'Ligar-se ao Stripe';
$lang['StripePayments.oauth.connect_test'] = 'Configure, em vez disso, no modo sandbox/teste';
$lang['StripePayments.oauth.connect_text'] = 'Ligue a sua conta Stripe para começar a aceitar pagamentos. As suas credenciais são geridas automaticamente, pelo que não é necessário copiar nem atualizar chaves API.';
$lang['StripePayments.oauth.connected'] = 'Ligado à conta Stripe %1$s';
$lang['StripePayments.oauth.convert'] = 'Mudar para o Stripe Connect';
$lang['StripePayments.oauth.convert_restricted'] = 'As chaves restritas não podem ser transferidas para o Stripe Connect de forma direta.';
$lang['StripePayments.oauth.convert_text'] = 'Mude para o Stripe Connect para deixar de ter de gerir as chaves. A sua conta e os métodos de pagamento guardados serão mantidos.';
$lang['StripePayments.oauth.disconnect'] = 'Desligar';
$lang['StripePayments.oauth.modal_cancel'] = 'Cancelar';
$lang['StripePayments.oauth.modal_disconnect_text'] = 'Isto revoga o acesso da Blesta à sua conta Stripe e deixa o gateway sem configuração, pelo que não será possível processar mais pagamentos até que seja novamente configurado. Os métodos de pagamento guardados dos seus clientes permanecem na sua conta Stripe e voltarão a funcionar se se voltar a ligar à mesma conta.';
$lang['StripePayments.oauth.modal_disconnect_title'] = 'Desligar do Stripe';
$lang['StripePayments.oauth.modal_reconnect_count'] = '%1$s Os meios de pagamento guardados só funcionam com a conta atual.';
$lang['StripePayments.oauth.modal_reconnect_count_one'] = 'Apenas 1 forma de pagamento guardada funciona com a conta atual.';
$lang['StripePayments.oauth.modal_reconnect_submit'] = 'Continuar para o Stripe';
$lang['StripePayments.oauth.modal_reconnect_test'] = 'Utilizar o modo de teste';
$lang['StripePayments.oauth.modal_reconnect_text'] = 'Escolha uma conta no Stripe. A ligação atual continua ativa até terminar.';
$lang['StripePayments.oauth.modal_reconnect_title'] = 'Voltar a ligar-se ao Stripe';
$lang['StripePayments.oauth.modal_replace_count'] = '%1$s Os métodos de pagamento guardados deixarão de funcionar.';
$lang['StripePayments.oauth.modal_replace_count_one'] = '1 forma de pagamento guardada deixará de funcionar.';
$lang['StripePayments.oauth.modal_replace_submit'] = 'Continuar para o Stripe';
$lang['StripePayments.oauth.modal_replace_text'] = 'As suas chaves de API são substituídas pelas da conta que autorizar. Os métodos de pagamento guardados permanecem associados à conta atual e não funcionarão com a nova conta.';
$lang['StripePayments.oauth.modal_replace_title'] = 'Utilizar uma conta Stripe diferente';
$lang['StripePayments.oauth.pending'] = 'Está a decorrer uma autorização do Stripe.';
$lang['StripePayments.oauth.pending_cancel'] = 'Cancelar';
$lang['StripePayments.oauth.pending_connected'] = 'Está a decorrer uma autorização do Stripe. A ligação atual continua ativa até que o processo esteja concluído.';
$lang['StripePayments.oauth.reconnect'] = 'Restabelecer a ligação';
$lang['StripePayments.oauth.recovery'] = 'O Stripe está desligado. Clique em «Ligar ao Stripe» para concluir a configuração. Ao voltar a ligar-se à mesma conta do Stripe, os métodos de pagamento guardados dos seus clientes serão restaurados.';
$lang['StripePayments.oauth.replace'] = 'Utilizar uma conta diferente';
$lang['StripePayments.oauth.revocation_pending'] = 'Não foi possível desligar a conta Stripe anteriormente associada %1$s. Tente novamente ou elimine-a do seu painel de controlo do Stripe.';
$lang['StripePayments.oauth.revocation_retry'] = 'Tentar novamente';
$lang['StripePayments.oauth.use_api_keys'] = 'Utilize chaves API em vez disso';
$lang['StripePayments.publishable_key'] = 'Chave publicável da API';
$lang['StripePayments.request_three_d_secure'] = 'Fluxo de autenticação 3D Secure';
$lang['StripePayments.request_three_d_secure_automatic'] = 'Permitir que o Stripe determine quando apresentar um desafio 3D Secure';
$lang['StripePayments.request_three_d_secure_challenge'] = 'Apresentar o desafio 3D Secure sempre que um cliente guarda um método de pagamento ou processa um método de pagamento (armazenado ou não armazenado)';
$lang['StripePayments.request_three_d_secure_frictionless'] = 'Apresentar o desafio 3D Secure sempre que um cliente guarda um método de pagamento ou processa um método de pagamento não armazenado';
$lang['StripePayments.request_three_d_secure_note'] = 'Se for um utilizador do Stripe sediado na Índia, antes de guardar um novo cartão no Stripe, deve sempre efetuar a autenticação 3D Secure (3DS).';
$lang['StripePayments.secret_key'] = 'Chave secreta da API';
$lang['StripePayments.text_accounts_remaining'] = 'Contas restantes: %1$s';
$lang['StripePayments.text_legacy_ach_accounts'] = 'Estas contas continuam a ser debitadas normalmente e não requerem qualquer ação imediata. Não podem ser convertidas automaticamente, uma vez que o Stripe não permite que uma conta bancária guardada seja voltada a guardar em nome de um cliente. Para transferir um cliente para a integração atual, peça-lhe que elimine a conta bancária e a adicione novamente.';
$lang['StripePayments.text_migrate_accounts'] = 'Pode migrar automaticamente as contas de pagamento armazenadas fora do local pela antiga gateway Stripe para esta gateway Stripe Payments. As contas que não estão armazenadas fora do local devem ser migradas através da criação manual de novas contas de pagamento. Para evitar timeouts, as migrações serão feitas em lotes de %1$s. Execute este procedimento tantas vezes quantas as necessárias para migrar todas as contas de pagamento.';
$lang['StripePayments.tooltip_india_mandate_max_amount'] = 'De acordo com os regulamentos do RBI, as cobranças recorrentes (fora do horário de atendimento) efetuadas em cartões indianos que excedam este montante exigirão que o cliente autentique o pagamento separadamente.';
$lang['StripePayments.tooltip_publishable_key'] = 'A chave publicável da API é específica para o modo ativo ou de teste. Certifique-se de que está a utilizar a chave correta.';
$lang['StripePayments.tooltip_secret_key'] = 'A chave secreta da API é específica para o modo ativo ou de teste. Certifique-se de que está a utilizar a chave correta.';
$lang['StripePayments.warning_legacy_ach_accounts'] = '%1$s As contas bancárias continuam a ser armazenadas através de uma integração que a Stripe já considerou obsoleta.';
$lang['StripePayments.warning_migrate_accounts'] = 'Não desinstale o gateway Stripe antigo até terminar de usar esta ferramenta de migração. Se o fizer, a ferramenta ficará inacessível.';
$lang['StripePayments.webhook'] = 'Webhook da Stripe';
$lang['StripePayments.webhook_note'] = 'Recomenda-se a configuração do seguinte url como Webhook para eventos "payment_intent" e "charge" na sua conta Stripe.';


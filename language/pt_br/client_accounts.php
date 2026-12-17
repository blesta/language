<?php
/**
 * Client Accounts
 *
 * @package blesta
 * @subpackage blesta.language.pt_br
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['ClientAccounts.!error.account_invalid'] = 'O tipo de conta de pagamento fornecido está desativado ou é inválido.';
$lang['ClientAccounts.!error.payment_account_type_invalid'] = 'Tipo de conta de pagamento inválido.';
$lang['ClientAccounts.!info.account_info'] = 'As contas de pagamento permitem que você mantenha as informações de pagamento em arquivo e podem ser usadas para pagar faturas. Uma conta de pagamento selecionada como conta padrão será usada para pagamentos recorrentes automáticos.';
$lang['ClientAccounts.!info.ach_verification'] = 'Você precisa verificar essa conta antes de poder usá-la para fazer um pagamento.';
$lang['ClientAccounts.!info.ach_verification_edit'] = 'Depois de editar essa conta, você precisará verificá-la antes de poder usá-la para fazer um pagamento.';
$lang['ClientAccounts.!info.no_accounts'] = 'No momento, você não tem nenhuma conta de pagamento. Adicione sua primeira conta de pagamento abaixo.';
$lang['ClientAccounts.!notice.ach_disabled'] = 'As contas de pagamento ACH estão atualmente desativadas e não podem ser atualizadas.';
$lang['ClientAccounts.!notice.cc_disabled'] = 'As contas de pagamento com cartão de crédito estão atualmente desativadas e podem não ser atualizadas.';
$lang['ClientAccounts.!notice.disabled'] = 'A capacidade de adicionar contas de pagamento está desativada no momento.';
$lang['ClientAccounts.!notice.reenable_autodebit'] = 'Os pagamentos automáticos foram especificamente desativados para essa conta. Entre em contato com um membro da equipe para reativá-los. Você pode selecionar uma conta de pagamento como padrão, mas ela não será cobrada automaticamente até que seja reativada pela equipe.';
$lang['ClientAccounts.!success.account_created'] = 'A conta de pagamento foi criada com sucesso.';
$lang['ClientAccounts.!success.achaccount_deleted'] = 'A conta de pagamento foi excluída com sucesso.';
$lang['ClientAccounts.!success.achaccount_updated'] = 'A conta de pagamento foi atualizada com sucesso.';
$lang['ClientAccounts.!success.achaccount_verified'] = 'A conta de pagamento foi verificada com sucesso.';
$lang['ClientAccounts.!success.ccaccount_deleted'] = 'A conta de pagamento foi excluída com sucesso.';
$lang['ClientAccounts.!success.ccaccount_updated'] = 'A conta de pagamento foi atualizada com sucesso.';
$lang['ClientAccounts.!success.credit_handling_updated'] = 'As configurações de tratamento de crédito foram atualizadas com sucesso.';
$lang['ClientAccounts.!success.defaultaccount_deleted'] = 'A conta de pagamento padrão foi removida.';
$lang['ClientAccounts.!success.defaultaccount_updated'] = 'A conta de pagamento padrão foi atualizada.';
$lang['ClientAccounts.ach_info.field_accountnum'] = 'Número da conta';
$lang['ClientAccounts.ach_info.field_routingnum'] = 'Número da conta corrente';
$lang['ClientAccounts.ach_info.field_savedetails'] = 'Salvar conta';
$lang['ClientAccounts.ach_info.field_type'] = 'Tipo';
$lang['ClientAccounts.ach_info.heading_ach'] = 'Informações da conta bancária';
$lang['ClientAccounts.add.boxtitle_create'] = 'Adicionar conta de pagamento';
$lang['ClientAccounts.add.btn_back'] = 'Voltar às contas de pagamento';
$lang['ClientAccounts.add.field_accountsubmit'] = 'Criar conta';
$lang['ClientAccounts.add.field_ach_type'] = 'ACH';
$lang['ClientAccounts.add.field_cc_type'] = 'Cartão de crédito';
$lang['ClientAccounts.add.field_nextsubmit'] = 'Continuar';
$lang['ClientAccounts.add.heading_account_type'] = 'Tipo de conta';
$lang['ClientAccounts.add.page_title'] = 'Cliente #%1$s Adicionar conta de pagamento';
$lang['ClientAccounts.cc_info.field_expiration'] = 'Data de expiração';
$lang['ClientAccounts.cc_info.field_number'] = 'Número';
$lang['ClientAccounts.cc_info.field_savedetails'] = 'Salvar conta';
$lang['ClientAccounts.cc_info.field_security'] = 'Código de segurança';
$lang['ClientAccounts.cc_info.heading_cc'] = 'Informações do cartão de crédito';
$lang['ClientAccounts.cc_info.tooltip_code'] = 'O código de segurança de 3 ou 4 dígitos, geralmente encontrado no verso do cartão.';
$lang['ClientAccounts.contact_info.field_address1'] = 'Endereço 1';
$lang['ClientAccounts.contact_info.field_address2'] = 'Endereço 2';
$lang['ClientAccounts.contact_info.field_city'] = 'Cidade';
$lang['ClientAccounts.contact_info.field_company'] = 'Empresa';
$lang['ClientAccounts.contact_info.field_contact_id'] = 'Copiar informações de contato de';
$lang['ClientAccounts.contact_info.field_country'] = 'País';
$lang['ClientAccounts.contact_info.field_email'] = 'E-mail';
$lang['ClientAccounts.contact_info.field_first_name'] = 'Primeiro nome';
$lang['ClientAccounts.contact_info.field_last_name'] = 'Sobrenome';
$lang['ClientAccounts.contact_info.field_state'] = 'Estado';
$lang['ClientAccounts.contact_info.field_title'] = 'Título';
$lang['ClientAccounts.contact_info.field_zip'] = 'CEP/Código Postal';
$lang['ClientAccounts.contact_info.heading_contact'] = 'Informações de contato';
$lang['ClientAccounts.contact_info.text_select_contact'] = 'Você pode selecionar um contato existente para preencher previamente esse formulário.';
$lang['ClientAccounts.credithandling.boxtitle_credithandling'] = 'Manuseio de crédito';
$lang['ClientAccounts.credithandling.field_submit'] = 'Atualizar configurações';
$lang['ClientAccounts.credithandling.heading_currency'] = 'Moeda';
$lang['ClientAccounts.credithandling.heading_threshold'] = 'Limite de notificação';
$lang['ClientAccounts.credithandling.text_description'] = 'Configurar notificações de saldo baixo. Você receberá um e-mail diário quando seu saldo de crédito ficar abaixo do valor limite para qualquer moeda.';
$lang['ClientAccounts.editach.boxtitle_editach'] = 'Editar conta ACH';
$lang['ClientAccounts.editach.field_accountsubmit'] = 'Editar conta';
$lang['ClientAccounts.editach.page_title'] = 'Cliente #%1$s Editar conta ACH';
$lang['ClientAccounts.editcc.boxtitle_editcc'] = 'Editar conta de cartão de crédito';
$lang['ClientAccounts.editcc.field_accountsubmit'] = 'Editar conta';
$lang['ClientAccounts.editcc.page_title'] = 'Cliente #%1$s Editar conta de cartão de crédito';
$lang['ClientAccounts.index.badge_autodebit'] = 'Débito automático';
$lang['ClientAccounts.index.badge_expired'] = 'Vencido';
$lang['ClientAccounts.index.badge_expiring'] = 'Válido por pouco tempo';
$lang['ClientAccounts.index.boxtitle_accounts'] = 'Contas de pagamento';
$lang['ClientAccounts.index.boxtitle_credithandling'] = 'Notificações de saldo credor';
$lang['ClientAccounts.index.confirm_delete'] = 'Tem certeza de que deseja excluir essa conta de pagamento?';
$lang['ClientAccounts.index.create_account'] = 'Adicionar conta de pagamento';
$lang['ClientAccounts.index.credit_description'] = 'Receba uma notificação quando o saldo credor da sua conta ficar abaixo de um limite especificado.';
$lang['ClientAccounts.index.credit_notify_label'] = 'Avise-me quando meu saldo ficar abaixo de';
$lang['ClientAccounts.index.credit_save'] = 'Salvar';
$lang['ClientAccounts.index.field_accountsubmit'] = 'Definir como conta de pagamento padrão';
$lang['ClientAccounts.index.field_removeautodebit'] = 'Remover débito automático';
$lang['ClientAccounts.index.heading_last4'] = 'Últimos 4';
$lang['ClientAccounts.index.heading_name'] = 'Nome';
$lang['ClientAccounts.index.heading_options'] = 'Ações';
$lang['ClientAccounts.index.heading_type'] = 'Tipo';
$lang['ClientAccounts.index.no_results'] = 'Você não tem contas de pagamento.';
$lang['ClientAccounts.index.option_delete'] = 'Excluir';
$lang['ClientAccounts.index.option_edit'] = 'Editar';
$lang['ClientAccounts.index.option_verify'] = 'Verificar';
$lang['ClientAccounts.index.page_title'] = 'Contas do cliente #%1$s';
$lang['ClientAccounts.index.type_ach'] = '%1$s - %2$s';
$lang['ClientAccounts.index.type_cc'] = '%1$s - %2$s';
$lang['ClientAccounts.navigation.nav_credithandling'] = 'Manuseio de crédito';
$lang['ClientAccounts.navigation.nav_dashboard'] = 'Painel de controle';
$lang['ClientAccounts.navigation.nav_paymentaccounts'] = 'Contas de pagamento';
$lang['ClientAccounts.navigation.nav_paymentaccounts_add'] = 'Adicionar conta de pagamento';
$lang['ClientAccounts.navigation.nav_return'] = 'Retornar ao painel de controle';
$lang['ClientAccounts.setcontactview.text_none'] = 'Nenhum';
$lang['ClientAccounts.verifyach.boxtitle_verifyach'] = 'Verificar conta ACH';
$lang['ClientAccounts.verifyach.field_accountsubmit'] = 'Verificar conta';
$lang['ClientAccounts.verifyach.field_firstdeposit'] = 'Primeiro depósito';
$lang['ClientAccounts.verifyach.field_seconddeposit'] = 'Segundo depósito';
$lang['ClientAccounts.verifyach.page_title'] = 'Cliente #%1$s Verificar conta ACH';


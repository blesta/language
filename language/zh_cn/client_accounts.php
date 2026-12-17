<?php
/**
 * Client Accounts
 *
 * @package blesta
 * @subpackage blesta.language.zh_cn
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['ClientAccounts.!error.account_invalid'] = '所提供的付款账户类型已禁用或无效。';
$lang['ClientAccounts.!error.payment_account_type_invalid'] = '付款账户类型无效。';
$lang['ClientAccounts.!info.account_info'] = '付款账户允许您将付款信息存档，并可用于支付发票。被选为默认账户的付款账户将用于自动定期付款。';
$lang['ClientAccounts.!info.ach_verification'] = '在使用该账户付款之前，您需要验证该账户。';
$lang['ClientAccounts.!info.ach_verification_edit'] = '编辑该账户后，您需要验证该账户，然后才能使用该账户付款。';
$lang['ClientAccounts.!info.no_accounts'] = '您目前没有任何付款账户。请在下面添加您的第一个付款账户。';
$lang['ClientAccounts.!notice.ach_disabled'] = 'ACH 支付账户目前处于禁用状态，可能无法更新。';
$lang['ClientAccounts.!notice.cc_disabled'] = '信用卡支付账户目前处于禁用状态，可能无法更新。';
$lang['ClientAccounts.!notice.disabled'] = '添加付款账户的功能目前已禁用。';
$lang['ClientAccounts.!notice.reenable_autodebit'] = '此帐户的自动付款功能已被禁用，请联系工作人员重新激活。您可以选择一个付款账户作为默认账户，但在工作人员重新激活之前，该账户不会自动扣款。';
$lang['ClientAccounts.!success.account_created'] = '付款账户已成功创建。';
$lang['ClientAccounts.!success.achaccount_deleted'] = '付款账户已成功删除。';
$lang['ClientAccounts.!success.achaccount_updated'] = '付款账户已成功更新。';
$lang['ClientAccounts.!success.achaccount_verified'] = '付款账户已成功验证。';
$lang['ClientAccounts.!success.ccaccount_deleted'] = '付款账户已成功删除。';
$lang['ClientAccounts.!success.ccaccount_updated'] = '付款账户已成功更新。';
$lang['ClientAccounts.!success.credit_handling_updated'] = '贷记处理设置已成功更新。';
$lang['ClientAccounts.!success.defaultaccount_deleted'] = '已删除默认付款账户。';
$lang['ClientAccounts.!success.defaultaccount_updated'] = '默认付款账户已更新。';
$lang['ClientAccounts.ach_info.field_accountnum'] = '账号';
$lang['ClientAccounts.ach_info.field_routingnum'] = '路由号码';
$lang['ClientAccounts.ach_info.field_savedetails'] = '保存账户';
$lang['ClientAccounts.ach_info.field_type'] = '类型';
$lang['ClientAccounts.ach_info.heading_ach'] = '银行账户信息';
$lang['ClientAccounts.add.boxtitle_create'] = '添加付款账户';
$lang['ClientAccounts.add.btn_back'] = '返回“支付账户”';
$lang['ClientAccounts.add.field_accountsubmit'] = '创建账户';
$lang['ClientAccounts.add.field_ach_type'] = 'ACH';
$lang['ClientAccounts.add.field_cc_type'] = '信用卡';
$lang['ClientAccounts.add.field_nextsubmit'] = '继续';
$lang['ClientAccounts.add.heading_account_type'] = '账户类型';
$lang['ClientAccounts.add.page_title'] = '客户 #%1$s 添加付款账户';
$lang['ClientAccounts.cc_info.field_expiration'] = '有效期';
$lang['ClientAccounts.cc_info.field_number'] = '数量';
$lang['ClientAccounts.cc_info.field_savedetails'] = '保存账户';
$lang['ClientAccounts.cc_info.field_security'] = '安全代码';
$lang['ClientAccounts.cc_info.heading_cc'] = '信用卡信息';
$lang['ClientAccounts.cc_info.tooltip_code'] = '3 或 4 位数的安全码，通常在卡的背面。';
$lang['ClientAccounts.contact_info.field_address1'] = '地址 1';
$lang['ClientAccounts.contact_info.field_address2'] = '地址 2';
$lang['ClientAccounts.contact_info.field_city'] = '城市';
$lang['ClientAccounts.contact_info.field_company'] = '公司名称';
$lang['ClientAccounts.contact_info.field_contact_id'] = '复制联系信息';
$lang['ClientAccounts.contact_info.field_country'] = '国家';
$lang['ClientAccounts.contact_info.field_email'] = '电子邮件';
$lang['ClientAccounts.contact_info.field_first_name'] = '姓名';
$lang['ClientAccounts.contact_info.field_last_name'] = '姓氏';
$lang['ClientAccounts.contact_info.field_state'] = '国家';
$lang['ClientAccounts.contact_info.field_title'] = '标题';
$lang['ClientAccounts.contact_info.field_zip'] = '邮政编码';
$lang['ClientAccounts.contact_info.heading_contact'] = '联系信息';
$lang['ClientAccounts.contact_info.text_select_contact'] = '您可以选择一个现有联系人来预填此表单。';
$lang['ClientAccounts.credithandling.boxtitle_credithandling'] = '信用处理';
$lang['ClientAccounts.credithandling.field_submit'] = '更新设置';
$lang['ClientAccounts.credithandling.heading_currency'] = '货币';
$lang['ClientAccounts.credithandling.heading_threshold'] = '通知阈值';
$lang['ClientAccounts.credithandling.text_description'] = '配置低余额通知。当您的信用余额低于任何货币的阈值时，您每天都会收到一封电子邮件。';
$lang['ClientAccounts.editach.boxtitle_editach'] = '编辑 ACH 账户';
$lang['ClientAccounts.editach.field_accountsubmit'] = '编辑账户';
$lang['ClientAccounts.editach.page_title'] = '客户 #%1$s 编辑 ACH 账户';
$lang['ClientAccounts.editcc.boxtitle_editcc'] = '编辑信用卡账户';
$lang['ClientAccounts.editcc.field_accountsubmit'] = '编辑账户';
$lang['ClientAccounts.editcc.page_title'] = '客户 #%1$s 编辑信用卡账户';
$lang['ClientAccounts.index.badge_autodebit'] = '自动扣款';
$lang['ClientAccounts.index.badge_expired'] = '已过期';
$lang['ClientAccounts.index.badge_expiring'] = '即将过期';
$lang['ClientAccounts.index.boxtitle_accounts'] = '付款账户';
$lang['ClientAccounts.index.boxtitle_credithandling'] = '信用余额通知';
$lang['ClientAccounts.index.confirm_delete'] = '您确定要删除此付款账户吗？';
$lang['ClientAccounts.index.create_account'] = '添加付款账户';
$lang['ClientAccounts.index.credit_description'] = '当您的账户余额低于指定阈值时，将收到通知。';
$lang['ClientAccounts.index.credit_notify_label'] = '当我的余额低于时，请通知我';
$lang['ClientAccounts.index.credit_save'] = '保存';
$lang['ClientAccounts.index.field_accountsubmit'] = '设置为默认付款账户';
$lang['ClientAccounts.index.field_removeautodebit'] = '删除自动借记';
$lang['ClientAccounts.index.heading_last4'] = '最后 4';
$lang['ClientAccounts.index.heading_name'] = '名称';
$lang['ClientAccounts.index.heading_options'] = '行动';
$lang['ClientAccounts.index.heading_type'] = '类型';
$lang['ClientAccounts.index.no_results'] = '您没有付款账户。';
$lang['ClientAccounts.index.option_delete'] = '删除';
$lang['ClientAccounts.index.option_edit'] = '编辑';
$lang['ClientAccounts.index.option_verify'] = '验证';
$lang['ClientAccounts.index.page_title'] = '客户 #%1$s 账户';
$lang['ClientAccounts.index.type_ach'] = '%1$s - %2$s';
$lang['ClientAccounts.index.type_cc'] = '%1$s - %2$s';
$lang['ClientAccounts.navigation.nav_credithandling'] = '信用处理';
$lang['ClientAccounts.navigation.nav_dashboard'] = '仪表板';
$lang['ClientAccounts.navigation.nav_paymentaccounts'] = '付款账户';
$lang['ClientAccounts.navigation.nav_paymentaccounts_add'] = '添加付款账户';
$lang['ClientAccounts.navigation.nav_return'] = '返回仪表板';
$lang['ClientAccounts.setcontactview.text_none'] = '无';
$lang['ClientAccounts.verifyach.boxtitle_verifyach'] = '验证 ACH 账户';
$lang['ClientAccounts.verifyach.field_accountsubmit'] = '验证账户';
$lang['ClientAccounts.verifyach.field_firstdeposit'] = '首次存款';
$lang['ClientAccounts.verifyach.field_seconddeposit'] = '第二笔存款';
$lang['ClientAccounts.verifyach.page_title'] = '客户 #%1$s 验证 ACH 账户';


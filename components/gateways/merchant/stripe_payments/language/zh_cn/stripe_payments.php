<?php
/**
 * Stripe Payments
 *
 * @package blesta
 * @subpackage blesta.language.zh_cn
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['StripePayments.!error.account_customer_mismatch'] = '该银行账户未与您的账户关联，因此无法使用。';
$lang['StripePayments.!error.ach.invalid_account'] = '无法找到该客户的银行账户。';
$lang['StripePayments.!error.ach.unverified'] = '无法验证该银行账户。请确认存款金额后重试。';
$lang['StripePayments.!error.auth'] = '网关无法验证。';
$lang['StripePayments.!error.bank_account_unverified'] = '在使用银行账户付款之前，您需要验证您的银行账户。';
$lang['StripePayments.!error.india_mandate_max_amount.format'] = '请输入有效的最大定期扣款金额。';
$lang['StripePayments.!error.invalid_request_error'] = '支付网关在处理请求时返回错误。';
$lang['StripePayments.!error.oauth.account_check_failed'] = '无法验证您的 API 密钥所属的账户，因此没有任何变化。请重试。';
$lang['StripePayments.!error.oauth.account_mismatch'] = '这不是您的 API 密钥所使用的 Stripe 账户，因此没有任何变化。若要切换到该账户，请选择“使用其他账户”。';
$lang['StripePayments.!error.oauth.convert_no_key'] = '没有可切换的 API 密钥，因此没有任何变化。请改用“连接 Stripe”功能。';
$lang['StripePayments.!error.oauth.extras_invalid'] = '请求未被识别。请刷新页面后重试。';
$lang['StripePayments.!error.oauth.key_unrecognized'] = '该密钥无法就地更换，因此没有任何变化。请改选“使用其他帐户”。';
$lang['StripePayments.!error.oauth.keys_stored'] = '该支付网关使用 API 密钥，因此没有任何变化。请选择“切换到 Stripe Connect”或“使用其他账户”。';
$lang['StripePayments.!error.oauth.mode_mismatch'] = '该授权与您的 API 密钥的模式（生产环境或测试环境）不匹配，因此没有任何变化。';
$lang['StripePayments.!error.payment_method_microdeposit_failed'] = '我们无法向该银行账户汇款。请核对账户信息后重试。';
$lang['StripePayments.!error.payment_method_microdeposit_verification_attempts_exceeded'] = '您已超过允许的验证尝试次数。请先移除此支付账户，然后重新添加。';
$lang['StripePayments.!error.payment_method_microdeposit_verification_timeout'] = '该银行账户未在规定时间内完成验证。请删除该支付账户，然后重新添加。';
$lang['StripePayments.!error.publishable_key.empty'] = '请输入可发布密钥。';
$lang['StripePayments.!error.secret_key.empty'] = '请输入密钥。';
$lang['StripePayments.!error.secret_key.valid'] = '无法使用给定的密钥连接 Stripe API。';
$lang['StripePayments.!error.setup_intent_missing'] = '找不到该银行账户的验证信息。请删除该支付账户，然后重新添加。';
$lang['StripePayments.!error.verification_incomplete'] = '无法验证此银行账户。请检查您输入的信息，然后重试。';
$lang['StripePayments.ach_form.collect_button'] = '绑定银行账户';
$lang['StripePayments.ach_form.collect_cancelled'] = '未绑定任何银行账户。请重试。';
$lang['StripePayments.ach_form.collect_notice'] = '请绑定您的银行账户以授权付款。您可以登录银行账户立即完成绑定，或手动输入您的账户号码和银行识别码。';
$lang['StripePayments.ach_form.collect_requirements'] = '请在上方输入您的姓名和账单地址，以绑定银行账户。';
$lang['StripePayments.ach_form.confirm_failed'] = '无法授权此银行账户。请尝试再次连接。';
$lang['StripePayments.ach_form.current_account'] = '当前银行账户：%1$s ，尾号为%2$s';
$lang['StripePayments.ach_form.field_account_number'] = '账号';
$lang['StripePayments.ach_form.field_first_deposit'] = '首次存款';
$lang['StripePayments.ach_form.field_holder_type'] = '支架类型';
$lang['StripePayments.ach_form.field_holder_type_company'] = '公司名称';
$lang['StripePayments.ach_form.field_holder_type_individual'] = '个人';
$lang['StripePayments.ach_form.field_routing_number'] = '路由号码';
$lang['StripePayments.ach_form.field_second_deposit'] = '第二笔存款';
$lang['StripePayments.ach_form.field_type'] = '账户类型';
$lang['StripePayments.ach_form.legacy_notice'] = '该银行账户是通过一个已不再受支持的旧版对接功能保存的。请重新绑定您的银行账户，以便继续使用该账户付款。';
$lang['StripePayments.ach_form.mandate_accept'] = '接受并继续';
$lang['StripePayments.ach_form.mandate_authorization'] = '点击“接受并继续”即表示您授权%1$s 根据%1$s 网站及相关条款，从上述指定的银行账户中扣除因您使用%1$s 服务和/或从%1$s 购买产品而产生的任何应付费用，直至本授权被撤销为止。您可以随时通过向%1$s 发送通知，并在 30（三十）天前提出，来修改或取消本授权。';
$lang['StripePayments.ach_form.mandate_future_usage'] = '如果您根据 %1$s 的条款定期使用 %1$s 的服务或购买其他产品，则您授权 %1$s 定期从您的银行账户中扣款。不在上述授权的定期扣款范围内的付款，只有在获得您的授权后才会扣款。';
$lang['StripePayments.ach_form.not_collected'] = '请先绑定您的银行账户并接受授权，然后继续。';
$lang['StripePayments.ach_form.pending_microdeposits'] = '您的银行账户已绑定。我们将在1-2个工作日内向该账户汇入一小笔测试款，您需要确认这笔款项后，才能开始使用该账户。';
$lang['StripePayments.ach_form.replace_button'] = '使用另一个银行账户';
$lang['StripePayments.ach_form.verification_notice'] = '系统中当前记录的银行账户尚未经过验证。在下方输入新的银行账户信息将替换现有信息。';
$lang['StripePayments.ach_form.verified'] = '您的银行账户已成功绑定并通过验证。';
$lang['StripePayments.ach_form.working'] = '请稍候……';
$lang['StripePayments.ach_verification_form.amounts_notice'] = '如果您的银行显示的是两笔小额存款，而不是验证码，请将上面的字段留空，并在下面以美分为单位输入存款金额。';
$lang['StripePayments.ach_verification_form.field_descriptor_code'] = '验证码';
$lang['StripePayments.ach_verification_form.field_first_deposit'] = '首次存款';
$lang['StripePayments.ach_verification_form.field_second_deposit'] = '第二次存款';
$lang['StripePayments.ach_verification_form.notice'] = '我们已向您的银行账户汇入一笔小额款项。请输入银行对账单上的6位验证码以验证该账户。';
$lang['StripePayments.ach_verification_form.placeholder_descriptor_code'] = 'SM11AA';
$lang['StripePayments.ach_verification_form.tooltip_descriptor_code'] = '该6位代码以SM开头，出现在您对账单上$0.01存款的说明中。';
$lang['StripePayments.charge_description'] = '收费 %1$s';
$lang['StripePayments.charge_description_default'] = '按指定金额收费';
$lang['StripePayments.description'] = '使用 Stripe 元件和支付请求 API 自动处理 3D 安全和 SCA，直接通过 Stripe 发送信用卡';
$lang['StripePayments.heading_legacy_ach_accounts'] = '旧银行账户';
$lang['StripePayments.heading_migrate_accounts'] = '迁移旧付款账户';
$lang['StripePayments.india_mandate_max_amount'] = '最高定期扣款金额（印度）';
$lang['StripePayments.india_mandate_max_amount_note'] = '必须启用此选项，才能对在印度发行的卡片启用自动定期扣款功能。此处设置的金额为未来任何单笔非会话支付中，以当前处理货币计价的该卡片最高扣款限额。若留空，则允许保存印度发行的卡片，但不会注册自动定期扣款功能。';
$lang['StripePayments.migrate_accounts'] = '迁移账户';
$lang['StripePayments.name'] = 'Stripe Payments';
$lang['StripePayments.oauth.api_keys'] = '使用 API 密钥';
$lang['StripePayments.oauth.badge_live'] = '直播';
$lang['StripePayments.oauth.badge_test'] = '测试';
$lang['StripePayments.oauth.connect'] = '连接 Stripe';
$lang['StripePayments.oauth.connect_test'] = '请改用沙盒/测试模式进行设置';
$lang['StripePayments.oauth.connect_text'] = '将您的 Stripe 账户连接起来，即可开始接收付款。您的凭据会自动管理，因此无需复制或轮换 API 密钥。';
$lang['StripePayments.oauth.connected'] = '已连接到 Stripe 账户%1$s';
$lang['StripePayments.oauth.convert'] = '切换到 Stripe Connect';
$lang['StripePayments.oauth.convert_restricted'] = '受限密钥无法直接切换到 Stripe Connect。';
$lang['StripePayments.oauth.convert_text'] = '切换到 Stripe Connect，即可无需再管理密钥。您的账户和已保存的支付方式将得以保留。';
$lang['StripePayments.oauth.disconnect'] = '断开连接';
$lang['StripePayments.oauth.modal_cancel'] = '取消';
$lang['StripePayments.oauth.modal_disconnect_text'] = '此操作将撤销 Blesta 对您 Stripe 账户的访问权限，并使支付网关处于未配置状态，因此在重新配置之前，将无法处理任何付款。您客户的已保存支付方式仍保留在您的 Stripe 账户中，只要您重新连接到同一账户，这些支付方式即可恢复使用。';
$lang['StripePayments.oauth.modal_disconnect_title'] = '从 Stripe 断开连接';
$lang['StripePayments.oauth.modal_reconnect_count'] = '%1$s 已保存的支付方式仅适用于当前账户。';
$lang['StripePayments.oauth.modal_reconnect_count_one'] = '仅保存的1种支付方式仅适用于当前账户。';
$lang['StripePayments.oauth.modal_reconnect_submit'] = '继续前往 Stripe';
$lang['StripePayments.oauth.modal_reconnect_test'] = '使用测试模式';
$lang['StripePayments.oauth.modal_reconnect_text'] = '在 Stripe 上选择一个账户。当前的连接将一直保持有效，直到您完成操作为止。';
$lang['StripePayments.oauth.modal_reconnect_title'] = '重新连接到 Stripe';
$lang['StripePayments.oauth.modal_replace_count'] = '%1$s 已保存的支付方式将无法继续使用。';
$lang['StripePayments.oauth.modal_replace_count_one'] = '1 种已保存的支付方式将无法继续使用。';
$lang['StripePayments.oauth.modal_replace_submit'] = '继续前往 Stripe';
$lang['StripePayments.oauth.modal_replace_text'] = '您的 API 密钥将被您授权的账户所取代。已保存的支付方式将保留在当前账户中，无法在新账户中使用。';
$lang['StripePayments.oauth.modal_replace_title'] = '使用另一个 Stripe 账户';
$lang['StripePayments.oauth.pending'] = 'Stripe 授权正在进行中。';
$lang['StripePayments.oauth.pending_cancel'] = '取消';
$lang['StripePayments.oauth.pending_connected'] = 'Stripe 授权正在进行中。当前连接将保持活动状态，直至授权完成。';
$lang['StripePayments.oauth.reconnect'] = '重新连接';
$lang['StripePayments.oauth.recovery'] = 'Stripe 已断开连接。请点击“连接到 Stripe”以完成设置。重新连接到同一 Stripe 账户后，客户的已保存支付方式将恢复。';
$lang['StripePayments.oauth.replace'] = '使用另一个账户';
$lang['StripePayments.oauth.revocation_pending'] = '无法断开先前已连接的 Stripe 账户%1$s 。请重试，或从您的 Stripe 控制面板中将其移除。';
$lang['StripePayments.oauth.revocation_retry'] = '重试';
$lang['StripePayments.oauth.use_api_keys'] = '请改用 API 密钥';
$lang['StripePayments.publishable_key'] = 'API 可发布密钥';
$lang['StripePayments.request_three_d_secure'] = '3D 安全身份验证流程';
$lang['StripePayments.request_three_d_secure_automatic'] = '允许 Stripe 确定何时提出 3D 安全挑战';
$lang['StripePayments.request_three_d_secure_challenge'] = '每当客户保存付款方式或处理付款方式（已存储或未存储）时，提出 3D 安全挑战';
$lang['StripePayments.request_three_d_secure_frictionless'] = '每当客户保存付款方式或处理未存储的付款方式时，都会提出 3D 安全挑战';
$lang['StripePayments.request_three_d_secure_note'] = '如果您是 Stripe 的印度用户，在使用 Stripe 保存新卡之前，必须始终执行 3D Secure (3DS) 身份验证。';
$lang['StripePayments.secret_key'] = 'API 密钥';
$lang['StripePayments.text_accounts_remaining'] = '剩余账户： %1$s';
$lang['StripePayments.text_legacy_ach_accounts'] = '这些账户将继续照常扣款，无需立即采取任何措施。由于 Stripe 不允许代客户重新保存已存储的银行账户，因此无法自动进行转换。若要将客户迁移至当前的集成方案，请让客户先删除该银行账户，然后重新添加。';
$lang['StripePayments.text_migrate_accounts'] = '您可以自动将旧 Stripe 网关异地存储的付款账户迁移到此 Stripe Payments 网关。非异地存储的账户必须通过手动创建新的支付账户来迁移。为防止超时，迁移将以 %1$s 为单位分批进行。根据迁移所有付款账户的需要多次运行此操作。';
$lang['StripePayments.tooltip_india_mandate_max_amount'] = '根据印度储备银行（RBI）的规定，针对印度银行卡的定期（非交易时段）扣款，若金额超过此限额，则需客户对该笔支付进行单独验证。';
$lang['StripePayments.tooltip_publishable_key'] = '您的 API 可发布密钥适用于实时模式或测试模式。请确保您使用的是正确的密钥。';
$lang['StripePayments.tooltip_secret_key'] = '您的 API 密钥适用于实时模式或测试模式。请确保您使用了正确的密钥。';
$lang['StripePayments.warning_legacy_ach_accounts'] = '%1$s 银行账户仍使用 Stripe 已弃用的集成方式进行存储。';
$lang['StripePayments.warning_migrate_accounts'] = '在使用此迁移工具之前，请勿卸载旧的 Stripe 网关。这样做会导致工具无法访问。';
$lang['StripePayments.webhook'] = 'Stripe Webhook';
$lang['StripePayments.webhook_note'] = '建议将以下网址配置为 Stripe 账户中 "payment_intent "和 "charge "事件的 Webhook。';


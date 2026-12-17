<?php
/**
 * Stripe Payments
 *
 * @package blesta
 * @subpackage blesta.language.ko_kr
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['StripePayments.!error.account_customer_mismatch'] = '이 은행 계좌는 귀하의 계정과 연결되어 있지 않으므로 사용할 수 없습니다.';
$lang['StripePayments.!error.ach.invalid_account'] = '해당 고객의 은행 계좌를 찾을 수 없습니다.';
$lang['StripePayments.!error.ach.unverified'] = '은행 계좌를 확인할 수 없습니다. 입금 금액을 확인하신 후 다시 시도해 주십시오.';
$lang['StripePayments.!error.auth'] = '게이트웨이가 인증할 수 없습니다.';
$lang['StripePayments.!error.bank_account_unverified'] = '결제에 은행 계좌를 사용하려면 먼저 은행 계좌를 인증해야 합니다.';
$lang['StripePayments.!error.india_mandate_max_amount.format'] = '최대 정기 청구 금액으로 유효한 금액을 입력해 주십시오.';
$lang['StripePayments.!error.invalid_request_error'] = '요청을 처리할 때 결제 게이트웨이에서 오류를 반환했습니다.';
$lang['StripePayments.!error.oauth.account_check_failed'] = 'API 키가 속한 계정을 확인할 수 없어 아무런 변경 사항도 없습니다. 다시 시도해 주세요.';
$lang['StripePayments.!error.oauth.account_mismatch'] = '해당 계정은 API 키에서 사용하는 Stripe 계정이 아니므로, 변경된 사항은 없습니다. 해당 계정으로 전환하려면 ‘다른 계정 사용’을 선택하세요.';
$lang['StripePayments.!error.oauth.convert_no_key'] = '전환할 API 키가 없으므로 변경된 사항은 없습니다. 대신 ‘Stripe와 연결’ 기능을 사용하세요.';
$lang['StripePayments.!error.oauth.extras_invalid'] = '요청을 인식할 수 없습니다. 페이지를 새로고침한 후 다시 시도해 주세요.';
$lang['StripePayments.!error.oauth.key_unrecognized'] = '이 키는 현재 위치에서 교체할 수 없으므로 아무것도 변경되지 않았습니다. 대신 ‘다른 계정 사용’을 선택하세요.';
$lang['StripePayments.!error.oauth.keys_stored'] = '이 게이트웨이는 API 키를 사용하므로 변경된 사항은 없습니다. ‘Stripe Connect로 전환’ 또는 ‘다른 계정 사용’을 선택하세요.';
$lang['StripePayments.!error.oauth.mode_mismatch'] = '해당 권한이 귀하의 API 키 모드(실전 또는 테스트)와 일치하지 않아, 아무런 변경 사항도 없습니다.';
$lang['StripePayments.!error.payment_method_microdeposit_failed'] = '이 은행 계좌로 입금을 할 수 없었습니다. 계좌 정보를 확인하신 후 다시 시도해 주십시오.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_attempts_exceeded'] = '허용된 인증 시도 횟수를 초과했습니다. 이 결제 계정을 삭제한 후 다시 추가해 주세요.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_timeout'] = '이 은행 계좌는 허용된 기간 내에 인증되지 않았습니다. 이 결제 계좌를 삭제한 후 다시 추가해 주십시오.';
$lang['StripePayments.!error.publishable_key.empty'] = '게시 가능한 키를 입력하세요.';
$lang['StripePayments.!error.secret_key.empty'] = '비밀 키를 입력하세요.';
$lang['StripePayments.!error.secret_key.valid'] = '주어진 비밀 키를 사용하여 Stripe API에 연결할 수 없습니다.';
$lang['StripePayments.!error.setup_intent_missing'] = '은행 계좌 확인 정보를 찾을 수 없습니다. 이 결제 계좌를 삭제한 후 다시 추가해 주세요.';
$lang['StripePayments.!error.verification_incomplete'] = '이 은행 계좌를 확인할 수 없습니다. 입력하신 내용을 확인하신 후 다시 시도해 주십시오.';
$lang['StripePayments.ach_form.collect_button'] = '은행 계좌 연결';
$lang['StripePayments.ach_form.collect_cancelled'] = '연결된 은행 계좌가 없습니다. 다시 시도해 주세요.';
$lang['StripePayments.ach_form.collect_notice'] = '결제를 승인하려면 은행 계좌를 연결하세요. 은행에 로그인하여 즉시 연결하거나, 계좌 번호와 라우팅 번호를 직접 입력할 수 있습니다.';
$lang['StripePayments.ach_form.collect_requirements'] = '은행 계좌를 연결하려면 위에 이름과 청구지 주소를 입력해 주세요.';
$lang['StripePayments.ach_form.confirm_failed'] = '이 은행 계좌를 인증할 수 없습니다. 다시 연결해 주십시오.';
$lang['StripePayments.ach_form.current_account'] = '현재 은행 계좌: %1$s (번호 끝자리가 %2$s';
$lang['StripePayments.ach_form.field_account_number'] = '계정 번호';
$lang['StripePayments.ach_form.field_first_deposit'] = '첫 입금';
$lang['StripePayments.ach_form.field_holder_type'] = '홀더 유형';
$lang['StripePayments.ach_form.field_holder_type_company'] = '회사';
$lang['StripePayments.ach_form.field_holder_type_individual'] = '개인';
$lang['StripePayments.ach_form.field_routing_number'] = '라우팅 번호';
$lang['StripePayments.ach_form.field_second_deposit'] = '두 번째 입금';
$lang['StripePayments.ach_form.field_type'] = '계정 유형';
$lang['StripePayments.ach_form.legacy_notice'] = '이 은행 계좌는 더 이상 지원되지 않는 구형 연동 기능을 통해 저장되었습니다. 해당 계좌로 결제를 계속하려면 은행 계좌를 다시 연결해 주세요.';
$lang['StripePayments.ach_form.mandate_accept'] = '동의하고 계속하기';
$lang['StripePayments.ach_form.mandate_authorization'] = '‘동의 및 계속’을 클릭함으로써, 귀하는 %1$s 이 %1$s 웹사이트 및 이용 약관에 따라, 귀하가 %1$s 서비스를 이용하거나 %1$s 에서 제품을 구매함으로써 발생하는 모든 미납 금액에 대해, 본 승인이 철회될 때까지 상기 지정된 은행 계좌에서 인출할 수 있도록 승인하는 것입니다. 귀하는 %1$s 으로 30(삼십)일 전에 통지함으로써 언제든지 본 승인을 수정하거나 취소할 수 있습니다.';
$lang['StripePayments.ach_form.mandate_future_usage'] = '%1$s 서비스를 이용하거나 %1$s 의 약관에 따라 주기적으로 추가 상품을 구매하는 경우, 귀하는 %1$s 가 귀하의 은행 계좌에서 주기적으로 금액을 인출할 수 있도록 승인하는 것입니다. 위에서 승인한 정기 인출에 해당하지 않는 결제는 귀하의 승인을 받은 후에만 인출됩니다.';
$lang['StripePayments.ach_form.not_collected'] = '계속 진행하기 전에 은행 계좌를 연결하고 승인에 동의해 주세요.';
$lang['StripePayments.ach_form.pending_microdeposits'] = '귀하의 은행 계좌가 연결되었습니다. 영업일 기준 1~2일 이내에 해당 계좌로 소액의 입금 테스트를 진행할 예정이며, 계좌를 사용하려면 이 입금을 확인하셔야 합니다.';
$lang['StripePayments.ach_form.replace_button'] = '다른 은행 계좌를 사용하세요';
$lang['StripePayments.ach_form.verification_notice'] = '현재 등록된 은행 계좌는 확인되지 않았습니다. 아래에 새로운 은행 계좌 정보를 입력하면 기존 정보가 대체됩니다.';
$lang['StripePayments.ach_form.verified'] = '귀하의 은행 계좌가 연결되고 인증되었습니다.';
$lang['StripePayments.ach_form.working'] = '잠시만 기다려 주세요...';
$lang['StripePayments.ach_verification_form.amounts_notice'] = '은행 내역에 인증 코드 대신 두 건의 소액 입금 내역이 표시된 경우, 위의 입력란은 비워 두고 아래에 입금액을 센트 단위로 입력해 주세요.';
$lang['StripePayments.ach_verification_form.field_descriptor_code'] = '인증 코드';
$lang['StripePayments.ach_verification_form.field_first_deposit'] = '첫 입금';
$lang['StripePayments.ach_verification_form.field_second_deposit'] = '두 번째 입금';
$lang['StripePayments.ach_verification_form.notice'] = '귀하의 은행 계좌로 소액의 입금을 해드렸습니다. 계좌 확인을 위해 은행 거래 내역서에 기재된 6자리 코드를 입력해 주세요.';
$lang['StripePayments.ach_verification_form.placeholder_descriptor_code'] = 'SM11AA';
$lang['StripePayments.ach_verification_form.tooltip_descriptor_code'] = '이 6자리 코드는 SM으로 시작하며, 명세서의 $0.01 입금 내역 설명란에 표시됩니다.';
$lang['StripePayments.charge_description'] = '청구 대상 %1$s';
$lang['StripePayments.charge_description_default'] = '지정된 금액에 대한 청구';
$lang['StripePayments.description'] = 'Stripe 엘리먼트와 결제 요청 API를 사용하여 3D 보안 및 SCA를 자동으로 처리하여 Stripe을 통해 신용카드를 직접 전송합니다.';
$lang['StripePayments.heading_legacy_ach_accounts'] = '기존 은행 계좌';
$lang['StripePayments.heading_migrate_accounts'] = '기존 결제 계정 마이그레이션';
$lang['StripePayments.india_mandate_max_amount'] = '최대 정기 결제 금액 (인도)';
$lang['StripePayments.india_mandate_max_amount_note'] = '인도에서 발급된 카드에 대해 자동 정기 결제를 활성화하려면 필수 항목입니다. 이는 향후 세션 외 결제 시 해당 카드로 청구될 수 있는 최대 금액이며, 처리되는 통화로 표시됩니다. 자동 정기 결제 등록 없이 인도 카드를 저장하려면 이 항목을 비워 두십시오.';
$lang['StripePayments.migrate_accounts'] = '계정 마이그레이션';
$lang['StripePayments.name'] = 'Stripe Payments';
$lang['StripePayments.oauth.api_keys'] = 'API 키 사용';
$lang['StripePayments.oauth.badge_live'] = '라이브';
$lang['StripePayments.oauth.badge_test'] = '테스트';
$lang['StripePayments.oauth.connect'] = 'Stripe와 연동하기';
$lang['StripePayments.oauth.connect_test'] = '대신 샌드박스/테스트 모드로 설정하세요';
$lang['StripePayments.oauth.connect_text'] = 'Stripe 계정을 연결하여 결제 수락을 시작하세요. 인증 정보는 자동으로 관리되므로, API 키를 복사하거나 주기적으로 갱신할 필요가 없습니다.';
$lang['StripePayments.oauth.connected'] = 'Stripe 계정에 연결됨 %1$s';
$lang['StripePayments.oauth.convert'] = 'Stripe Connect로 전환하기';
$lang['StripePayments.oauth.convert_restricted'] = '제한된 키는 기존 설정 그대로 Stripe Connect로 전환할 수 없습니다.';
$lang['StripePayments.oauth.convert_text'] = '키 관리를 중단하려면 Stripe Connect로 전환하세요. 계정과 저장된 결제 수단은 그대로 유지됩니다.';
$lang['StripePayments.oauth.disconnect'] = '연결 해제';
$lang['StripePayments.oauth.modal_cancel'] = '취소';
$lang['StripePayments.oauth.modal_disconnect_text'] = '이렇게 하면 Blesta의 Stripe 계정 접근 권한이 취소되고 게이트웨이 설정이 해제되므로, 다시 설정할 때까지 더 이상 결제를 처리할 수 없습니다. 고객의 저장된 결제 수단은 Stripe 계정에 그대로 남아 있으며, 동일한 계정에 다시 연결하면 다시 사용할 수 있습니다.';
$lang['StripePayments.oauth.modal_disconnect_title'] = 'Stripe 연결 해제';
$lang['StripePayments.oauth.modal_reconnect_count'] = '%1$s 저장된 결제 수단은 현재 계정에만 적용됩니다.';
$lang['StripePayments.oauth.modal_reconnect_count_one'] = '저장된 결제 수단 1개는 현재 계정에만 적용됩니다.';
$lang['StripePayments.oauth.modal_reconnect_submit'] = 'Stripe로 이동';
$lang['StripePayments.oauth.modal_reconnect_test'] = '테스트 모드 사용';
$lang['StripePayments.oauth.modal_reconnect_text'] = 'Stripe에서 계정을 선택하세요. 현재 연결은 작업을 완료할 때까지 유지됩니다.';
$lang['StripePayments.oauth.modal_reconnect_title'] = 'Stripe에 다시 연결하기';
$lang['StripePayments.oauth.modal_replace_count'] = '%1$s 저장된 결제 수단은 더 이상 사용할 수 없게 됩니다.';
$lang['StripePayments.oauth.modal_replace_count_one'] = '저장된 결제 수단 1개가 더 이상 사용될 수 없게 됩니다.';
$lang['StripePayments.oauth.modal_replace_submit'] = 'Stripe로 이동';
$lang['StripePayments.oauth.modal_replace_text'] = '사용자의 API 키는 승인한 계정으로 대체됩니다. 저장된 결제 수단은 현재 계정에 그대로 남아 있으며, 새 계정에서는 사용할 수 없습니다.';
$lang['StripePayments.oauth.modal_replace_title'] = '다른 Stripe 계정 사용하기';
$lang['StripePayments.oauth.pending'] = 'Stripe 승인 처리가 진행 중입니다.';
$lang['StripePayments.oauth.pending_cancel'] = '취소';
$lang['StripePayments.oauth.pending_connected'] = 'Stripe 승인 처리가 진행 중입니다. 이 작업이 완료될 때까지 현재 연결은 계속 유지됩니다.';
$lang['StripePayments.oauth.reconnect'] = '다시 연결하기';
$lang['StripePayments.oauth.recovery'] = 'Stripe가 연결 해제되었습니다. ‘Stripe에 연결’을 클릭하여 설정을 완료하세요. 동일한 Stripe 계정에 다시 연결하면 고객의 저장된 결제 수단이 복원됩니다.';
$lang['StripePayments.oauth.replace'] = '다른 계정 사용하기';
$lang['StripePayments.oauth.revocation_pending'] = '이전에 연결된 Stripe 계정( %1$s)을 연결 해제할 수 없습니다. 다시 시도하거나 Stripe 대시보드에서 해당 계정을 삭제해 주세요.';
$lang['StripePayments.oauth.revocation_retry'] = '다시 시도';
$lang['StripePayments.oauth.use_api_keys'] = '대신 API 키를 사용하세요';
$lang['StripePayments.publishable_key'] = 'API 게시 가능 키';
$lang['StripePayments.request_three_d_secure'] = '3D 보안 인증 흐름';
$lang['StripePayments.request_three_d_secure_automatic'] = 'Stripe에서 3D 보안 챌린지 제시 시기 결정 허용';
$lang['StripePayments.request_three_d_secure_challenge'] = '클라이언트가 결제 수단을 저장하거나 결제 수단을 처리할 때마다 3D 보안 문제를 제시합니다(저장 또는 저장되지 않음).';
$lang['StripePayments.request_three_d_secure_frictionless'] = '고객이 결제 수단을 저장하거나 저장되지 않은 결제 수단을 처리할 때마다 3D 보안 문제를 제시합니다.';
$lang['StripePayments.request_three_d_secure_note'] = '인도에 거주하는 Stripe 사용자의 경우, Stripe에 새 카드를 저장하기 전에 항상 3D 보안(3DS) 인증을 수행해야 합니다.';
$lang['StripePayments.secret_key'] = 'API 비밀 키';
$lang['StripePayments.text_accounts_remaining'] = '남은 계정: %1$s';
$lang['StripePayments.text_legacy_ach_accounts'] = '해당 계좌는 계속해서 정상적으로 요금이 청구되며, 당장 조치를 취할 필요는 없습니다. Stripe에서는 저장된 은행 계좌를 고객을 대신하여 다시 저장하는 것을 허용하지 않기 때문에, 해당 계좌를 자동으로 전환할 수 없습니다. 고객을 현재 통합 시스템으로 전환하려면, 고객에게 해당 은행 계좌를 삭제한 후 다시 추가해 달라고 요청해 주십시오.';
$lang['StripePayments.text_migrate_accounts'] = '이전 Stripe 게이트웨이에서 외부에 저장된 결제 계정을 이 Stripe Payments 게이트웨이로 자동으로 마이그레이션할 수 있습니다. 외부에 저장되지 않은 계정은 수동으로 새 결제 계정을 생성하여 마이그레이션해야 합니다. 타임아웃을 방지하기 위해 마이그레이션은 %1$s 로 배치 처리됩니다. 모든 결제 계정을 마이그레이션할 수 있도록 이 명령어를 필요한 만큼 여러 번 실행하십시오.';
$lang['StripePayments.tooltip_india_mandate_max_amount'] = 'RBI 규정에 따라, 이 금액을 초과하는 인도 카드에 대한 정기(비거래 시간대) 결제 시 고객은 결제를 별도로 인증해야 합니다.';
$lang['StripePayments.tooltip_publishable_key'] = 'API 게시 가능 키는 라이브 또는 테스트 모드에 따라 다릅니다. 올바른 키를 사용하고 있는지 확인하세요.';
$lang['StripePayments.tooltip_secret_key'] = 'API 비밀 키는 라이브 또는 테스트 모드에 따라 다릅니다. 올바른 키를 사용하고 있는지 확인하세요.';
$lang['StripePayments.warning_legacy_ach_accounts'] = '%1$s 은행 계좌는 여전히 Stripe에서 더 이상 지원하지 않는 통합 방식을 통해 저장되고 있습니다.';
$lang['StripePayments.warning_migrate_accounts'] = '이 마이그레이션 도구 사용을 완료할 때까지 기존 Stripe 게이트웨이를 제거하지 마세요. 그렇게 하면 도구에 액세스할 수 없게 됩니다.';
$lang['StripePayments.webhook'] = '스트라이프 웹훅';
$lang['StripePayments.webhook_note'] = 'Stripe 계정에서 \'결제 의도\' 및 \'청구\' 이벤트에 대한 웹훅으로 다음 URL을 구성하는 것이 좋습니다.';


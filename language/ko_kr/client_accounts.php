<?php
/**
 * Client Accounts
 *
 * @package blesta
 * @subpackage blesta.language.ko_kr
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['ClientAccounts.!error.account_invalid'] = '제공된 결제 계정 유형이 비활성화되었거나 유효하지 않습니다.';
$lang['ClientAccounts.!error.payment_account_type_invalid'] = '결제 계정 유형이 잘못되었습니다.';
$lang['ClientAccounts.!info.account_info'] = '결제 계정을 사용하면 결제 정보를 파일에 보관할 수 있으며 청구서 결제에 사용할 수 있습니다. 기본 계정으로 선택한 결제 계정은 자동 반복 결제에 사용됩니다.';
$lang['ClientAccounts.!info.ach_verification'] = '이 계정을 인증해야 결제에 사용할 수 있습니다.';
$lang['ClientAccounts.!info.ach_verification_edit'] = '이 계정을 수정한 후에는 결제에 사용하려면 먼저 인증을 받아야 합니다.';
$lang['ClientAccounts.!info.no_accounts'] = '현재 결제 계정이 없습니다. 아래에서 첫 번째 결제 계정을 추가하세요.';
$lang['ClientAccounts.!notice.ach_disabled'] = 'ACH 결제 계정은 현재 비활성화되어 있으며 업데이트되지 않을 수 있습니다.';
$lang['ClientAccounts.!notice.cc_disabled'] = '신용카드 결제 계정은 현재 비활성화되어 있으며 업데이트되지 않을 수 있습니다.';
$lang['ClientAccounts.!notice.disabled'] = '결제 계정을 추가하는 기능은 현재 비활성화되어 있습니다.';
$lang['ClientAccounts.!notice.reenable_autodebit'] = '이 계정에 대한 자동 결제가 특별히 비활성화되어 있으므로 다시 활성화하려면 담당자에게 문의하세요. 결제 계정을 기본값으로 선택할 수 있지만 직원이 다시 활성화할 때까지는 자동으로 청구되지 않습니다.';
$lang['ClientAccounts.!success.account_created'] = '결제 계정이 성공적으로 생성되었습니다.';
$lang['ClientAccounts.!success.achaccount_deleted'] = '결제 계정이 성공적으로 삭제되었습니다.';
$lang['ClientAccounts.!success.achaccount_updated'] = '결제 계정이 성공적으로 업데이트되었습니다.';
$lang['ClientAccounts.!success.achaccount_verified'] = '결제 계정이 성공적으로 확인되었습니다.';
$lang['ClientAccounts.!success.ccaccount_deleted'] = '결제 계정이 성공적으로 삭제되었습니다.';
$lang['ClientAccounts.!success.ccaccount_updated'] = '결제 계정이 성공적으로 업데이트되었습니다.';
$lang['ClientAccounts.!success.credit_handling_updated'] = '크레딧 처리 설정이 성공적으로 업데이트되었습니다.';
$lang['ClientAccounts.!success.defaultaccount_deleted'] = '기본 결제 계정이 제거되었습니다.';
$lang['ClientAccounts.!success.defaultaccount_updated'] = '기본 결제 계정이 업데이트되었습니다.';
$lang['ClientAccounts.ach_info.field_accountnum'] = '계정 번호';
$lang['ClientAccounts.ach_info.field_routingnum'] = '라우팅 번호';
$lang['ClientAccounts.ach_info.field_savedetails'] = '계정 저장';
$lang['ClientAccounts.ach_info.field_type'] = '유형';
$lang['ClientAccounts.ach_info.heading_ach'] = '은행 계좌 정보';
$lang['ClientAccounts.add.boxtitle_create'] = '결제 계정 추가';
$lang['ClientAccounts.add.btn_back'] = '결제 계좌로 돌아가기';
$lang['ClientAccounts.add.field_accountsubmit'] = '계정 만들기';
$lang['ClientAccounts.add.field_ach_type'] = 'ACH';
$lang['ClientAccounts.add.field_cc_type'] = '신용 카드';
$lang['ClientAccounts.add.field_nextsubmit'] = '계속하기';
$lang['ClientAccounts.add.heading_account_type'] = '계정 유형';
$lang['ClientAccounts.add.page_title'] = '고객 #%1$s 결제 계정 추가';
$lang['ClientAccounts.cc_info.field_expiration'] = '만료 날짜';
$lang['ClientAccounts.cc_info.field_number'] = '번호';
$lang['ClientAccounts.cc_info.field_savedetails'] = '계정 저장';
$lang['ClientAccounts.cc_info.field_security'] = '보안 코드';
$lang['ClientAccounts.cc_info.heading_cc'] = '신용 카드 정보';
$lang['ClientAccounts.cc_info.tooltip_code'] = '일반적으로 카드 뒷면에 있는 3자리 또는 4자리 보안 코드입니다.';
$lang['ClientAccounts.contact_info.field_address1'] = '주소 1';
$lang['ClientAccounts.contact_info.field_address2'] = '주소 2';
$lang['ClientAccounts.contact_info.field_city'] = '도시';
$lang['ClientAccounts.contact_info.field_company'] = '회사';
$lang['ClientAccounts.contact_info.field_contact_id'] = '다음에서 연락처 정보 복사';
$lang['ClientAccounts.contact_info.field_country'] = '국가';
$lang['ClientAccounts.contact_info.field_email'] = '이메일';
$lang['ClientAccounts.contact_info.field_first_name'] = '이름';
$lang['ClientAccounts.contact_info.field_last_name'] = '성';
$lang['ClientAccounts.contact_info.field_state'] = '상태';
$lang['ClientAccounts.contact_info.field_title'] = '제목';
$lang['ClientAccounts.contact_info.field_zip'] = '우편번호/우편번호';
$lang['ClientAccounts.contact_info.heading_contact'] = '연락처 정보';
$lang['ClientAccounts.contact_info.text_select_contact'] = '기존 연락처를 선택하여 이 양식을 미리 채울 수 있습니다.';
$lang['ClientAccounts.credithandling.boxtitle_credithandling'] = '신용 처리';
$lang['ClientAccounts.credithandling.field_submit'] = '설정 업데이트';
$lang['ClientAccounts.credithandling.heading_currency'] = '통화';
$lang['ClientAccounts.credithandling.heading_threshold'] = '알림 임계값';
$lang['ClientAccounts.credithandling.text_description'] = '잔액 부족 알림을 구성합니다. 크레딧 잔액이 모든 통화의 기준 금액 미만으로 떨어지면 매일 이메일을 받게 됩니다.';
$lang['ClientAccounts.editach.boxtitle_editach'] = 'ACH 계정 편집';
$lang['ClientAccounts.editach.field_accountsubmit'] = '계정 수정';
$lang['ClientAccounts.editach.page_title'] = '클라이언트 #%1$s ACH 계정 편집';
$lang['ClientAccounts.editcc.boxtitle_editcc'] = '신용 카드 계정 편집';
$lang['ClientAccounts.editcc.field_accountsubmit'] = '계정 수정';
$lang['ClientAccounts.editcc.page_title'] = '고객 번호%1$s, 신용카드 계정 수정';
$lang['ClientAccounts.index.badge_autodebit'] = '자동 이체';
$lang['ClientAccounts.index.badge_expired'] = '만료됨';
$lang['ClientAccounts.index.badge_expiring'] = '곧 만료됩니다';
$lang['ClientAccounts.index.boxtitle_accounts'] = '결제 계정';
$lang['ClientAccounts.index.boxtitle_credithandling'] = '신용 잔액 알림';
$lang['ClientAccounts.index.confirm_delete'] = '이 결제 계정을 삭제하시겠습니까?';
$lang['ClientAccounts.index.create_account'] = '결제 계정 추가';
$lang['ClientAccounts.index.credit_description'] = '계정 잔액이 지정된 기준치 이하로 떨어지면 알림을 받습니다.';
$lang['ClientAccounts.index.credit_notify_label'] = '잔액이 다음 금액 이하로 떨어지면 알림을 보내주세요';
$lang['ClientAccounts.index.credit_save'] = '저장';
$lang['ClientAccounts.index.field_accountsubmit'] = '기본 결제 계정으로 설정';
$lang['ClientAccounts.index.field_removeautodebit'] = '자동 이체 제거';
$lang['ClientAccounts.index.heading_last4'] = '마지막 4';
$lang['ClientAccounts.index.heading_name'] = '이름';
$lang['ClientAccounts.index.heading_options'] = '작업';
$lang['ClientAccounts.index.heading_type'] = '유형';
$lang['ClientAccounts.index.no_results'] = '결제 계정이 없습니다.';
$lang['ClientAccounts.index.option_delete'] = '삭제';
$lang['ClientAccounts.index.option_edit'] = '편집';
$lang['ClientAccounts.index.option_verify'] = '확인';
$lang['ClientAccounts.index.page_title'] = '고객 번호%1$s 계정';
$lang['ClientAccounts.index.type_ach'] = '%1$s - %2$s';
$lang['ClientAccounts.index.type_cc'] = '%1$s - %2$s';
$lang['ClientAccounts.navigation.nav_credithandling'] = '신용 처리';
$lang['ClientAccounts.navigation.nav_dashboard'] = '대시보드';
$lang['ClientAccounts.navigation.nav_paymentaccounts'] = '결제 계정';
$lang['ClientAccounts.navigation.nav_paymentaccounts_add'] = '결제 계정 추가';
$lang['ClientAccounts.navigation.nav_return'] = '대시보드로 돌아가기';
$lang['ClientAccounts.setcontactview.text_none'] = '없음';
$lang['ClientAccounts.verifyach.boxtitle_verifyach'] = 'ACH 계정 확인';
$lang['ClientAccounts.verifyach.field_accountsubmit'] = '계정 확인';
$lang['ClientAccounts.verifyach.field_firstdeposit'] = '첫 입금';
$lang['ClientAccounts.verifyach.field_seconddeposit'] = '두 번째 입금';
$lang['ClientAccounts.verifyach.page_title'] = '클라이언트 #%1$s ACH 계정 확인';


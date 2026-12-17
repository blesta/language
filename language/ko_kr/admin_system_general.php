<?php
/**
 * Admin System General
 *
 * @package blesta
 * @subpackage blesta.language.ko_kr
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminSystemGeneral.!error.cache_dir'] = '캐시 디렉터리는 쓰기 가능한 기존 디렉터리여야 합니다.';
$lang['AdminSystemGeneral.!error.cache_dir_marker'] = 'config/cache.dir.php의 마커 파일을 쓰거나 제거할 수 없기 때문에 캐시 디렉터리 변경을 적용할 수 없습니다. config 디렉터리(및 마커 파일이 있는 경우)에 대한 쓰기 권한을 부여하고 다시 시도하세요.';
$lang['AdminSystemGeneral.!error.dir_not_canonical'] = '업로드, 임시, 로그, 캐시 및 루트 웹 디렉터리는 반드시 절대 경로여야 하며, “.” 또는 “..”가 포함되어서는 안 됩니다.';
$lang['AdminSystemGeneral.!error.geoip_mbstring_required'] = '이 기능을 사용하려면 엠비스트링 확장이 필요합니다.';
$lang['AdminSystemGeneral.!error.log_dir'] = '로그 디렉터리는 웹 서버의 문서 루트 및 Blesta 설치 디렉터리 외부에 위치해야 합니다.';
$lang['AdminSystemGeneral.!error.root_web_dir'] = '웹 루트 디렉터리는 이 설치본이 포함된 웹 서버의 문서 루트여야 합니다.';
$lang['AdminSystemGeneral.!error.root_web_dir_contains_dirs'] = '업로드, 임시 및 로그 디렉터리는 웹 루트 디렉터리 밖에 위치해야 합니다.';
$lang['AdminSystemGeneral.!error.temp_dir'] = '임시 디렉터리는 웹 서버의 문서 루트 및 Blesta 설치 디렉터리 외부에 위치해야 합니다.';
$lang['AdminSystemGeneral.!error.upload_dir'] = '업로드 디렉터리는 반드시 존재해야 하며, 웹 서버의 문서 루트 및 Blesta 설치 디렉터리 외부에 위치해야 합니다.';
$lang['AdminSystemGeneral.!notice.text_open_basedir_description'] = 'PHP open_basedir이 활성화되었습니다. 파일 액세스는 %1$s. 이 경로를 벗어난 디렉터리에는 액세스할 수 없습니다.';
$lang['AdminSystemGeneral.!paymenttypes.is_lang'] = '사용자 지정 언어 파일에서 이 결제 유형에 대한 언어 정의를 추가한 경우에만 이 확인란을 선택합니다.';
$lang['AdminSystemGeneral.!paymenttypes.type'] = '직불로 설정하면 이 결제 유형을 사용하는 거래는 소득 기반 거래로 간주되고 신용은 비소득 기반 거래로 간주됩니다.';
$lang['AdminSystemGeneral.!success.addtype_created'] = '결제 유형 "%1$s"가 성공적으로 생성되었습니다!';
$lang['AdminSystemGeneral.!success.basic_updated'] = '기본 설정 설정이 성공적으로 업데이트되었습니다!';
$lang['AdminSystemGeneral.!success.deletetype_deleted'] = '결제 유형 "%1$s"가 성공적으로 삭제되었습니다!';
$lang['AdminSystemGeneral.!success.edittype_updated'] = '결제 유형 "%1$s"가 성공적으로 업데이트되었습니다!';
$lang['AdminSystemGeneral.!success.geoip_updated'] = 'GeoIP 설정이 성공적으로 업데이트되었습니다!';
$lang['AdminSystemGeneral.!success.license_updated'] = '라이선스 키가 성공적으로 업데이트되었습니다!';
$lang['AdminSystemGeneral.!success.maintenance_updated'] = '유지 관리 설정이 성공적으로 업데이트되었습니다!';
$lang['AdminSystemGeneral.!tooltip.behind_proxy'] = '이 옵션을 선택하면 Blesta는 프록시 뒤에 있는 것으로 간주하고 프록시가 제공한 x-forwarded-for 헤더에서 IP 주소를 확인합니다. x-forwarded-for 헤더를 신뢰할 수 있는 경우에만 이 설정을 선택해야 합니다.';
$lang['AdminSystemGeneral.!tooltip.cache_dir'] = '이 값은 Blesta가 캐시된 파일을 작성해야 하는 전체 서버 경로를 나타냅니다. 이 디렉토리는 서버의 웹 사용자 및 크론 사용자가 쓸 수 있어야 합니다. 보안을 위해 이 경로는 웹 루트 외부에 위치해야 하며, 웹 루트 내부에 있어야 하는 경우 Blesta는 부분적인 완화 조치로 .htaccess 파일을 작성하지만 .htaccess를 무시하는 서버 구성(예: Nginx)은 이러한 보호 기능을 제공하지 않습니다.';
$lang['AdminSystemGeneral.!tooltip.license_key'] = 'Blesta 라이선스 키입니다. 새 라이선스 키를 받은 경우 여기에 입력하세요.';
$lang['AdminSystemGeneral.!tooltip.log_days'] = '로테이션 정책은 대부분의 회사 로그 데이터를 보존하는 기간을 설정합니다. 시스템 구성 파일에서 추가적인 로그 보존 설정을 설정할 수 있습니다.';
$lang['AdminSystemGeneral.!tooltip.log_dir'] = '이 값은 Blesta가 로그 파일을 작성해야 하는 전체 서버 경로를 나타냅니다. 이 디렉터리는 서버의 웹 사용자 및 크론 사용자가 쓰기 가능해야 합니다.';
$lang['AdminSystemGeneral.!tooltip.maintenance_mode'] = '유지 관리 모드에서는 직원 사용자만 시스템을 사용할 수 있습니다. 다른 모든 사용자는 로그인 페이지로 이동하고 유지 관리 사유가 표시됩니다.';
$lang['AdminSystemGeneral.!tooltip.maintenance_reason'] = '유지 관리 모드가 활성화되면 이 유지 관리 사유가 시스템에 액세스하는 비직원 사용자에게 표시됩니다.';
$lang['AdminSystemGeneral.!tooltip.root_web_dir'] = '이 값은 웹 서버의 문서 루트 디렉토리에 대한 전체 서버 경로(예: /home/user/public_html/)를 나타냅니다. 이 경로가 반드시 Blesta가 설치된 디렉토리의 경로일 필요는 없습니다.';
$lang['AdminSystemGeneral.!tooltip.temp_dir'] = '이 값은 Blesta가 임시 파일을 작성해야 하는 전체 서버 경로를 나타냅니다. 이 디렉터리는 서버의 웹 사용자 및 크론 사용자가 쓰기 가능해야 합니다.';
$lang['AdminSystemGeneral.!tooltip.uploads_dir'] = '이 값은 Blesta가 업로드된 파일을 작성해야 하는 전체 서버 경로를 나타냅니다. 이 디렉토리는 서버의 웹 사용자 및 크론 사용자가 쓰기 가능해야 합니다.';
$lang['AdminSystemGeneral.addtype.boxtitle_addtype'] = '결제 유형 생성';
$lang['AdminSystemGeneral.addtype.field_is_lang'] = '언어 정의 사용';
$lang['AdminSystemGeneral.addtype.field_name'] = '이름';
$lang['AdminSystemGeneral.addtype.field_type'] = '유형';
$lang['AdminSystemGeneral.addtype.field_typesubmit'] = '결제 유형 생성';
$lang['AdminSystemGeneral.addtype.page_title'] = '설정 > 시스템 > 일반 > 결제 유형 생성';
$lang['AdminSystemGeneral.basic.boxtitle_basic'] = '기본 설정';
$lang['AdminSystemGeneral.basic.field.basicsubmit'] = '설정 업데이트';
$lang['AdminSystemGeneral.basic.field.behind_proxy'] = '내 설치가 프록시 또는 로드 밸런서 뒤에 있습니다.';
$lang['AdminSystemGeneral.basic.field.cache_dir'] = '캐시 디렉터리';
$lang['AdminSystemGeneral.basic.field.log_days'] = '로테이션 정책';
$lang['AdminSystemGeneral.basic.field.log_dir'] = '로그 디렉토리';
$lang['AdminSystemGeneral.basic.field.root_web_dir'] = '루트 웹 디렉토리';
$lang['AdminSystemGeneral.basic.field.temp_dir'] = '임시 디렉토리';
$lang['AdminSystemGeneral.basic.field.uploads_dir'] = '업로드 디렉토리';
$lang['AdminSystemGeneral.basic.page_title'] = '설정 > 시스템 > 일반 > 기본 설정';
$lang['AdminSystemGeneral.basic.text_day'] = '일';
$lang['AdminSystemGeneral.basic.text_days'] = '일수';
$lang['AdminSystemGeneral.basic.text_docroot'] = '"%1$s" 예상';
$lang['AdminSystemGeneral.basic.text_no_log'] = '로그 회전 금지';
$lang['AdminSystemGeneral.basic.text_unwritable'] = '쓰기 불가능';
$lang['AdminSystemGeneral.basic.text_writable'] = '쓰기 가능';
$lang['AdminSystemGeneral.edittype.boxtitle_edittype'] = '결제 유형 편집';
$lang['AdminSystemGeneral.edittype.field_is_lang'] = '언어 정의 사용';
$lang['AdminSystemGeneral.edittype.field_name'] = '이름';
$lang['AdminSystemGeneral.edittype.field_type'] = '유형';
$lang['AdminSystemGeneral.edittype.field_typesubmit'] = '결제 유형 업데이트';
$lang['AdminSystemGeneral.edittype.page_title'] = '설정 > 시스템 > 일반 > 결제 유형 편집';
$lang['AdminSystemGeneral.geoip.boxtitle_geoip'] = 'GeoIP';
$lang['AdminSystemGeneral.geoip.field_geoip_enabled'] = 'GeoIP 사용';
$lang['AdminSystemGeneral.geoip.field_geoipsubmit'] = '설정 업데이트';
$lang['AdminSystemGeneral.geoip.page_title'] = '설정 > 시스템 > 일반 > GeoIP 설정';
$lang['AdminSystemGeneral.geoip.text_database_exists'] = '%1$s가 존재합니다.';
$lang['AdminSystemGeneral.geoip.text_database_not_exists'] = '%1$s가(가) 없습니다.';
$lang['AdminSystemGeneral.geoip.text_geolite'] = 'GeoIP를 사용하려면 <a target="_blank" href="%1$s">%1$s</a>에서 계정에서 다운로드할 수 있는 GeoLite City 바이너리 데이터베이스가 필요합니다. 파일의 압축을 풀고 업로드해야 합니다:';
$lang['AdminSystemGeneral.geoip.text_geolite_step_1'] = 'MaxMind 계정 가입하기';
$lang['AdminSystemGeneral.geoip.text_geolite_step_2'] = '환영 이메일을 사용하여 비밀번호 설정하기';
$lang['AdminSystemGeneral.geoip.text_geolite_step_3'] = '계정에 로그인';
$lang['AdminSystemGeneral.geoip.text_geolite_step_4'] = '"GeoIP2 / GeoLite2 > 파일 다운로드"에서 GeoLite2-City 바이너리 파일을 다운로드합니다.';
$lang['AdminSystemGeneral.geoip.text_geolite_step_5'] = '아래 경로에서 해당 파일을 Blesta 설치에 업로드합니다.';
$lang['AdminSystemGeneral.geoip.text_setup'] = '여기에서 GeoIP를 활성화하여 Blesta에 GeoIP 위치 서비스 기능을 제공할 수 있습니다. 이 기능을 활성화하면 특정 기능에서 위치 서비스를 활용할 수 있습니다.';
$lang['AdminSystemGeneral.license.boxtitle_license'] = '라이선스 키';
$lang['AdminSystemGeneral.license.field.license_key'] = '라이선스 키';
$lang['AdminSystemGeneral.license.field.licensesubmit'] = '설정 업데이트';
$lang['AdminSystemGeneral.license.page_title'] = '설정 > 시스템 > 일반 > 라이선스 키';
$lang['AdminSystemGeneral.maintenance.boxtitle_maintenance'] = '유지 관리';
$lang['AdminSystemGeneral.maintenance.field.maintenance_mode'] = '유지 관리 모드 활성화';
$lang['AdminSystemGeneral.maintenance.field.maintenance_reason'] = '유지 보수 이유';
$lang['AdminSystemGeneral.maintenance.field.maintenancesubmit'] = '설정 업데이트';
$lang['AdminSystemGeneral.maintenance.page_title'] = '설정 > 시스템 > 일반 > 유지보수';
$lang['AdminSystemGeneral.paymenttypes.boxtitle_types'] = '결제 유형';
$lang['AdminSystemGeneral.paymenttypes.categorylink_addtype'] = '결제 유형 생성';
$lang['AdminSystemGeneral.paymenttypes.heading_is_lang'] = '언어 정의 사용';
$lang['AdminSystemGeneral.paymenttypes.heading_name'] = '이름';
$lang['AdminSystemGeneral.paymenttypes.heading_options'] = '작업';
$lang['AdminSystemGeneral.paymenttypes.heading_type'] = '유형';
$lang['AdminSystemGeneral.paymenttypes.modal_delete'] = '이 결제 유형을 삭제하면 이 결제 유형을 사용하는 모든 거래가 "기타"로 설정됩니다. 이 결제 유형을 삭제하시겠습니까?';
$lang['AdminSystemGeneral.paymenttypes.no_results'] = '결제 유형이 없습니다.';
$lang['AdminSystemGeneral.paymenttypes.option_delete'] = '삭제';
$lang['AdminSystemGeneral.paymenttypes.option_edit'] = '편집';
$lang['AdminSystemGeneral.paymenttypes.page_title'] = '설정 > 시스템 > 일반 > 결제 유형';
$lang['AdminSystemGeneral.paymenttypes.text_no'] = '아니요';
$lang['AdminSystemGeneral.paymenttypes.text_yes'] = '예';


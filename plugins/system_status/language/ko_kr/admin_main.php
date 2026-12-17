<?php
/**
 * Admin Main
 *
 * @package blesta
 * @subpackage blesta.language.ko_kr
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminMain.index.backup_minor'] = '지난 7일 동안 백업을 실행한 적이 없습니다.';
$lang['AdminMain.index.boxtitle_feed'] = '시스템 상태';
$lang['AdminMain.index.category_cron'] = 'Cron';
$lang['AdminMain.index.category_database'] = '데이터베이스';
$lang['AdminMain.index.category_security'] = '보안';
$lang['AdminMain.index.category_system'] = '시스템';
$lang['AdminMain.index.cron_configure'] = '구성?';
$lang['AdminMain.index.cron_minor'] = 'Cron은 지난 24시간 동안 실행되지 않았습니다.';
$lang['AdminMain.index.cron_serious'] = 'Cron은 실행한 적이 없습니다.';
$lang['AdminMain.index.cron_task_stalled_automation'] = '자동화된 작업 보기';
$lang['AdminMain.index.cron_task_stalled_minor'] = '%1$s 분 이상 실행된 크론 작업이 하나 이상 있습니다.';
$lang['AdminMain.index.db_version_serious'] = '데이터베이스 버전이 시스템 버전과 일치하지 않습니다.';
$lang['AdminMain.index.db_version_upgrade'] = '업그레이드?';
$lang['AdminMain.index.docroot_minor'] = '감지된 문서 루트 경로가 루트 웹 디렉터리 설정과 일치하지 않습니다.';
$lang['AdminMain.index.docroot_setting'] = '업데이트?';
$lang['AdminMain.index.error_reporting'] = 'config/blesta.php에서 errorReporting 또는 System.debug가 활성화되어 있습니다. 적극적으로 문제를 해결하지 않는 한 비활성화해야 합니다. errorReporting은 0, System.debug는 false여야 합니다.';
$lang['AdminMain.index.health_excellent'] = '시스템의 상태는 양호하며 정상적으로 작동하는 것으로 보입니다.';
$lang['AdminMain.index.health_fair'] = '시스템이 정상적으로 작동하는 데 영향을 미치는 몇 가지 문제가 있습니다.';
$lang['AdminMain.index.health_good'] = '전반적으로 시스템은 양호한 상태이지만 주의가 필요한 몇 가지 항목이 있습니다.';
$lang['AdminMain.index.health_poor'] = '시스템의 정상 작동에 영향을 미치는 심각한 문제가 있습니다. 이러한 문제는 가능한 한 빨리 해결되어야 합니다.';
$lang['AdminMain.index.invoices_configure'] = '구성?';
$lang['AdminMain.index.invoices_minor'] = '지난 24시간 동안 cron을 통해 인보이스가 자동으로 생성되지 않았습니다.';
$lang['AdminMain.index.log_dir_docroot'] = '로그 디렉터리(%1$s)는 웹 루트 디렉터리 내에 위치해 있어, 로그 파일이 외부로 노출될 수 있습니다. 이 디렉터리를 웹 루트 디렉터리 밖으로 이동시키기 전까지는 시스템 설정을 저장할 수 없습니다.';
$lang['AdminMain.index.log_dir_invalid'] = '로그 디렉터리(%1$s)는 “.” 또는 “..”가 포함되지 않은 절대 경로여야 합니다. 이 문제가 수정되기 전까지는 시스템 설정을 저장할 수 없습니다.';
$lang['AdminMain.index.log_files_owner_minor'] = '웹 서버와 동일한 사용자가 소유하지 않은 일부 로그 파일이 있습니다.  이는 일반적으로 크론이 웹 서버와 다른 사용자로 실행되기 때문에 발생합니다.';
$lang['AdminMain.index.php_version_requirements'] = '최소 요구 사항 보기';
$lang['AdminMain.index.php_version_serious'] = 'PHP 버전이 최소 시스템 요구 사항을 충족하지 않습니다.';
$lang['AdminMain.index.sql_mariadb_version_requirements'] = '최소 요구 사항 보기';
$lang['AdminMain.index.sql_mariadb_version_serious'] = 'MariaDB 버전이 최소 시스템 요구 사항을 충족하지 않습니다.';
$lang['AdminMain.index.sql_mysql_version_requirements'] = '최소 요구 사항 보기';
$lang['AdminMain.index.sql_mysql_version_serious'] = 'MySQL 버전이 최소 시스템 요구 사항을 충족하지 않습니다.';
$lang['AdminMain.index.storage_dir_configure'] = '설정하시겠습니까?';
$lang['AdminMain.index.system_dir_writable_minor'] = '시스템 디렉토리는 쓰기 불가능합니다.';
$lang['AdminMain.index.system_dir_writable_setting'] = '업데이트?';
$lang['AdminMain.index.temp_dir_docroot'] = '임시 디렉터리(%1$s)는 웹 루트 내에 있습니다. 이 디렉터리에 파일을 저장하면 오류가 발생하며, 해당 디렉터리를 웹 루트 외부로 이동시키기 전까지는 시스템 설정을 저장할 수 없습니다.';
$lang['AdminMain.index.temp_dir_invalid'] = '임시 디렉터리(%1$s)는 “.” 또는 “..”가 포함되지 않은 절대 경로여야 합니다. 이 문제가 해결될 때까지 해당 디렉터리에 파일을 쓰려는 작업은 실패하며, 시스템 설정을 저장할 수 없습니다.';
$lang['AdminMain.index.text_error'] = '오류';
$lang['AdminMain.index.text_info'] = '정보';
$lang['AdminMain.index.text_success'] = '성공';
$lang['AdminMain.index.text_warning'] = '경고';
$lang['AdminMain.index.trial_buy'] = '지금 구매하시겠습니까?';
$lang['AdminMain.index.trial_minor'] = '평가판 라이선스가 %1$s에 만료됩니다.';
$lang['AdminMain.index.updates_buy'] = '지원 및 업데이트를 추가하시겠습니까?';
$lang['AdminMain.index.updates_forever'] = '여러분의 지원과 업데이트는 영원히 유효합니다.';
$lang['AdminMain.index.updates_minor'] = '지원 및 업데이트는 %1$s를 통해 잘 이루어지고 있습니다.';
$lang['AdminMain.index.updates_serious'] = '지원 및 업데이트가 %1$s에 만료되었습니다.';
$lang['AdminMain.index.upload_dir'] = '설정의 업로드 디렉토리 경로는 루트 웹 디렉터리 내에 있습니다.  공개적으로 액세스할 수 있는 데 문제가 없도록 루트 웹 디렉터리 위에 위치해야 합니다.';
$lang['AdminMain.index.upload_dir_configure'] = '구성?';
$lang['AdminMain.index.upload_dir_docroot'] = '업로드 디렉터리(%1$s)는 웹 루트 디렉터리 내에 있습니다. 이 디렉터리를 웹 루트 디렉터리 밖으로 옮기기 전까지는 파일 업로드가 실패합니다.';
$lang['AdminMain.index.upload_dir_invalid'] = '업로드 디렉터리(%1$s)는 “.” 또는 “..”가 포함되지 않은 절대 경로여야 합니다. 이 문제가 수정될 때까지 파일 업로드가 실패합니다.';


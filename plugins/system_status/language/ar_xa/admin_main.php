<?php
/**
 * Admin Main
 *
 * @package blesta
 * @subpackage blesta.language.ar_xa
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminMain.index.backup_minor'] = 'لم يتم تشغيل أي نسخ احتياطية في الأيام السبعة الماضية.';
$lang['AdminMain.index.boxtitle_feed'] = 'حالة النظام';
$lang['AdminMain.index.category_cron'] = 'كرون';
$lang['AdminMain.index.category_database'] = 'قاعدة البيانات';
$lang['AdminMain.index.category_security'] = 'الأمن';
$lang['AdminMain.index.category_system'] = 'النظام';
$lang['AdminMain.index.cron_configure'] = 'تهيئة؟';
$lang['AdminMain.index.cron_minor'] = 'لم يتم تشغيل Cron خلال الـ 24 ساعة الماضية.';
$lang['AdminMain.index.cron_serious'] = 'لم يتم تشغيل Cron مطلقاً.';
$lang['AdminMain.index.cron_task_stalled_automation'] = 'عرض المهام المؤتمتة';
$lang['AdminMain.index.cron_task_stalled_minor'] = 'هناك مهمة أو أكثر من مهام cron التي تم تنفيذها لأكثر من %1$s دقيقة.';
$lang['AdminMain.index.db_version_serious'] = 'إصدار قاعدة البيانات لا يتطابق مع إصدار النظام.';
$lang['AdminMain.index.db_version_upgrade'] = 'ترقية؟';
$lang['AdminMain.index.docroot_minor'] = 'مسار جذر المستند المكتشف لا يتطابق مع إعداد دليل ويب الجذر.';
$lang['AdminMain.index.docroot_setting'] = 'مستجدات؟';
$lang['AdminMain.index.error_reporting'] = 'يتم تمكين errorReporting أو System.debug في /config/blesta.php. ما لم تكن تعمل على استكشاف مشكلة ما وإصلاحها، يجب تعطيلها. يجب أن يكون errorReporting 0، ويجب أن يكون System.debug خطأ.';
$lang['AdminMain.index.health_excellent'] = 'النظام في حالة جيدة ويبدو أنه يعمل بشكل طبيعي.';
$lang['AdminMain.index.health_fair'] = 'هناك بعض المشكلات التي تؤثر على قدرة النظام على العمل بشكل طبيعي.';
$lang['AdminMain.index.health_good'] = 'بشكل عام النظام في حالة صحية جيدة، ولكن هناك بعض العناصر التي قد تتطلب اهتمامك.';
$lang['AdminMain.index.health_poor'] = 'هناك مشاكل خطيرة تؤثر على قدرة النظام على العمل بشكل طبيعي. وينبغي حلها في أقرب وقت ممكن.';
$lang['AdminMain.index.invoices_configure'] = 'تهيئة؟';
$lang['AdminMain.index.invoices_minor'] = 'لم يتم إنشاء الفواتير تلقائيًا عبر cron خلال الـ 24 ساعة الماضية.';
$lang['AdminMain.index.log_dir_docroot'] = 'يقع دليل السجلات (%1$s) داخل جذر الويب، مما قد يؤدي إلى عرض ملفات السجلات للجمهور. ولا يمكن حفظ إعدادات النظام حتى يتم نقل هذا الدليل خارج جذر الويب.';
$lang['AdminMain.index.log_dir_invalid'] = 'يجب أن يكون دليل السجلات (%1$s) مسارًا مطلقًا خالٍ من العناصر "." أو "..". ولا يمكن حفظ إعدادات النظام حتى يتم تصحيح ذلك.';
$lang['AdminMain.index.log_files_owner_minor'] = 'هناك بعض ملفات السجلات التي لا يملكها نفس المستخدم الذي يملكها خادم الويب.  يحدث هذا عادةً بسبب تشغيل cron كمستخدم مختلف عن خادم الويب.';
$lang['AdminMain.index.php_version_requirements'] = 'انظر الحد الأدنى من المتطلبات';
$lang['AdminMain.index.php_version_serious'] = 'لا يفي إصدار PHP بالحد الأدنى من متطلبات النظام.';
$lang['AdminMain.index.sql_mariadb_version_requirements'] = 'انظر الحد الأدنى من المتطلبات';
$lang['AdminMain.index.sql_mariadb_version_serious'] = 'لا يفي إصدار MariaDB بالحد الأدنى من متطلبات النظام.';
$lang['AdminMain.index.sql_mysql_version_requirements'] = 'انظر الحد الأدنى من المتطلبات';
$lang['AdminMain.index.sql_mysql_version_serious'] = 'لا يفي إصدار MySQL بالحد الأدنى من متطلبات النظام.';
$lang['AdminMain.index.storage_dir_configure'] = 'التكوين؟';
$lang['AdminMain.index.system_dir_writable_minor'] = 'دليل النظام غير قابل للكتابة.';
$lang['AdminMain.index.system_dir_writable_setting'] = 'مستجدات؟';
$lang['AdminMain.index.temp_dir_docroot'] = 'يقع الدليل المؤقت (%1$s) داخل جذر الويب. وستفشل عملية كتابة الملفات إليه، ولن يتسنى حفظ إعدادات النظام حتى يتم نقله خارج جذر الويب.';
$lang['AdminMain.index.temp_dir_invalid'] = 'يجب أن يكون الدليل المؤقت (%1$s) مسارًا مطلقًا خالٍ من العناصر "." أو "..". وستفشل عملية كتابة الملفات إليه، ولن يتسنى حفظ إعدادات النظام حتى يتم تصحيح ذلك.';
$lang['AdminMain.index.text_error'] = 'خطأ';
$lang['AdminMain.index.text_info'] = 'المعلومات';
$lang['AdminMain.index.text_success'] = 'النجاح';
$lang['AdminMain.index.text_warning'] = 'تحذير';
$lang['AdminMain.index.trial_buy'] = 'هل تشتري الآن؟';
$lang['AdminMain.index.trial_minor'] = 'تنتهي صلاحية ترخيصك التجريبي في %1$s.';
$lang['AdminMain.index.updates_buy'] = 'إضافة الدعم والتحديثات؟';
$lang['AdminMain.index.updates_forever'] = 'دعمك وتحديثاتك جيدة إلى الأبد.';
$lang['AdminMain.index.updates_minor'] = 'دعمك وتحديثاتك جيدة من خلال %1$s.';
$lang['AdminMain.index.updates_serious'] = 'انتهت صلاحية دعمك وتحديثاتك على %1$s.';
$lang['AdminMain.index.upload_dir'] = 'يكون مسار دليل التحميل في إعداداتك داخل دليل الويب الجذر.  يجب وضعه فوق دليل الويب الجذر لضمان عدم وجود مشكلة في الوصول إليه بشكل عام.';
$lang['AdminMain.index.upload_dir_configure'] = 'تهيئة؟';
$lang['AdminMain.index.upload_dir_docroot'] = 'يقع دليل التحميل (%1$s) داخل جذر موقع الويب. ولن يتم تحميل الملفات بنجاح حتى يتم نقله خارج جذر موقع الويب.';
$lang['AdminMain.index.upload_dir_invalid'] = 'يجب أن يكون دليل التحميل (%1$s) مسارًا مطلقًا خالٍ من العناصر "." أو "..". ولن يتم تحميل الملفات حتى يتم تصحيح ذلك.';


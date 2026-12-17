<?php
/**
 * Admin System General
 *
 * @package blesta
 * @subpackage blesta.language.ar_xa
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminSystemGeneral.!error.cache_dir'] = 'يجب أن يكون دليل ذاكرة التخزين المؤقت دليلاً موجوداً قابلاً للكتابة.';
$lang['AdminSystemGeneral.!error.cache_dir_marker'] = 'لا يمكن تطبيق تغيير دليل ذاكرة التخزين المؤقت لأن ملف العلامة في config/cache.dir.php لا يمكن كتابته أو إزالته. امنح إذن الكتابة على دليل التكوين (وعلى ملف العلامة، إذا كان موجودًا) وحاول مرة أخرى.';
$lang['AdminSystemGeneral.!error.dir_not_canonical'] = 'يجب أن تكون مسارات الدلائل التالية على الويب: upload و temp و log و cache و root مسارات مطلقة، ويجب ألا تحتوي على أجزاء من نوع "." أو "..".';
$lang['AdminSystemGeneral.!error.geoip_mbstring_required'] = 'امتداد mbstring مطلوب لهذه الميزة.';
$lang['AdminSystemGeneral.!error.log_dir'] = 'يجب أن يكون دليل السجلات خارج جذر مستندات خادم الويب ودليل تثبيت Blesta.';
$lang['AdminSystemGeneral.!error.root_web_dir'] = 'يجب أن يكون الدليل الجذري للويب هو الدليل الجذري للمستندات في خادم الويب الذي يحتوي على هذا التثبيت.';
$lang['AdminSystemGeneral.!error.root_web_dir_contains_dirs'] = 'يجب أن تكون مجلدات «upload» و«temp» و«log» خارج المجلد الجذري لموقع الويب.';
$lang['AdminSystemGeneral.!error.temp_dir'] = 'يجب أن يكون الدليل المؤقت خارج جذر مستندات خادم الويب ودليل تثبيت Blesta.';
$lang['AdminSystemGeneral.!error.upload_dir'] = 'يجب أن يكون دليل التحميل موجودًا وأن يكون خارج جذر مستندات خادم الويب ودليل تثبيت Blesta.';
$lang['AdminSystemGeneral.!notice.text_open_basedir_description'] = 'تم تمكين PHP open_basedir. يقتصر الوصول إلى الملفات على: %1$s. لا يمكن الوصول إلى الدلائل خارج هذه المسارات.';
$lang['AdminSystemGeneral.!paymenttypes.is_lang'] = 'حدد هذا المربع فقط إذا قمت بإضافة تعريف لغة لنوع الدفع هذا في ملف اللغة المخصص.';
$lang['AdminSystemGeneral.!paymenttypes.type'] = 'عند ضبطها على مدين، تُعتبر المعاملات التي تستخدم هذا النوع من الدفع قائمة على الدخل، بينما تُعتبر المعاملات التي تستخدم هذا النوع من الدفع غير قائمة على الدخل.';
$lang['AdminSystemGeneral.!success.addtype_created'] = 'تم إنشاء نوع الدفع "%1$s" بنجاح!';
$lang['AdminSystemGeneral.!success.basic_updated'] = 'تم تحديث إعدادات الإعداد الأساسي بنجاح!';
$lang['AdminSystemGeneral.!success.deletetype_deleted'] = 'تم حذف نوع الدفع "%1$s" بنجاح!';
$lang['AdminSystemGeneral.!success.edittype_updated'] = 'تم تحديث نوع الدفع "%1$s" بنجاح!';
$lang['AdminSystemGeneral.!success.geoip_updated'] = 'تم تحديث إعدادات GeoIP بنجاح!';
$lang['AdminSystemGeneral.!success.license_updated'] = 'تم تحديث مفتاح الترخيص الخاص بك بنجاح!';
$lang['AdminSystemGeneral.!success.maintenance_updated'] = 'تم تحديث إعدادات الصيانة بنجاح!';
$lang['AdminSystemGeneral.!tooltip.behind_proxy'] = 'عند تحديد هذا الإعداد، سيفترض Blesta أنه خلف وكيل وسيحدد عناوين IP من رأس x-forwarded-forer الذي يقدمه الوكيل. يجب عليك التحقق من هذا الإعداد فقط إذا كان رأس x-forwarded-forer يمكن الوثوق به.';
$lang['AdminSystemGeneral.!tooltip.cache_dir'] = 'تمثل هذه القيمة مسار الخادم الكامل للمكان الذي يجب أن يكتب فيه Blesta الملفات المخزنة مؤقتاً. يجب أن يكون هذا الدليل قابلاً للكتابة من قبل مستخدم الويب الخاص بالخادم ومستخدم cron. من أجل الأمان، يجب أن يكون هذا المسار خارج جذر الويب؛ إذا كان يجب أن يكون داخل جذر الويب، سيكتب Blesta ملف htaccess كتخفيف جزئي، لكن تكوينات الخادم التي تتجاهل htaccess (مثل Nginx) لا توفر مثل هذه الحماية.';
$lang['AdminSystemGeneral.!tooltip.license_key'] = 'هذا هو مفتاح ترخيص Blesta الخاص بك. إذا تلقيت مفتاح ترخيص جديد، أدخله هنا.';
$lang['AdminSystemGeneral.!tooltip.log_days'] = 'يقوم نهج التناوب بتعيين المدة الزمنية للاحتفاظ بمعظم بيانات سجلات الشركة. قد يقوم ملف تكوين النظام بتعيين إعدادات إضافية للاحتفاظ بالسجلات.';
$lang['AdminSystemGeneral.!tooltip.log_dir'] = 'تمثل هذه القيمة مسار الخادم الكامل للمكان الذي يجب أن يكتب فيه Blesta ملفات السجل. يجب أن يكون هذا الدليل قابلاً للكتابة من قبل مستخدم الويب الخاص بالخادم ومستخدم cron.';
$lang['AdminSystemGeneral.!tooltip.maintenance_mode'] = 'عندما تكون في وضع الصيانة، يمكن لمستخدمي الموظفين فقط استخدام النظام. سيتم توجيه جميع المستخدمين الآخرين إلى صفحة تسجيل الدخول وسيظهر لهم سبب الصيانة.';
$lang['AdminSystemGeneral.!tooltip.maintenance_reason'] = 'سيتم عرض سبب الصيانة هذا للمستخدمين من غير الموظفين الذين يصلون إلى النظام عند تمكين وضع الصيانة.';
$lang['AdminSystemGeneral.!tooltip.root_web_dir'] = 'تمثل هذه القيمة مسار الخادم الكامل لدليل جذر مستند خادم الويب (على سبيل المثال /home/user/public_html/). هذا ليس بالضرورة المسار إلى الدليل الذي تم تثبيت Blesta تحته.';
$lang['AdminSystemGeneral.!tooltip.temp_dir'] = 'تمثل هذه القيمة مسار الخادم الكامل للمكان الذي يجب أن يكتب فيه Blesta الملفات المؤقتة. يجب أن يكون هذا الدليل قابلاً للكتابة من قبل مستخدم الويب الخاص بالخادم ومستخدم cron.';
$lang['AdminSystemGeneral.!tooltip.uploads_dir'] = 'تمثل هذه القيمة مسار الخادم الكامل للمكان الذي يجب أن يكتب فيه Blesta الملفات التي تم تحميلها. يجب أن يكون هذا الدليل قابلاً للكتابة من قبل مستخدم الويب الخاص بالخادم ومستخدم cron.';
$lang['AdminSystemGeneral.addtype.boxtitle_addtype'] = 'إنشاء نوع الدفع';
$lang['AdminSystemGeneral.addtype.field_is_lang'] = 'تعريف لغة الاستخدام';
$lang['AdminSystemGeneral.addtype.field_name'] = 'الاسم';
$lang['AdminSystemGeneral.addtype.field_type'] = 'النوع';
$lang['AdminSystemGeneral.addtype.field_typesubmit'] = 'إنشاء نوع الدفع';
$lang['AdminSystemGeneral.addtype.page_title'] = 'الإعدادات &gt; النظام &gt; عام &gt; إنشاء نوع الدفع';
$lang['AdminSystemGeneral.basic.boxtitle_basic'] = 'الإعداد الأساسي';
$lang['AdminSystemGeneral.basic.field.basicsubmit'] = 'تحديث الإعدادات';
$lang['AdminSystemGeneral.basic.field.behind_proxy'] = 'التثبيت الخاص بي خلف وكيل أو موازن تحميل';
$lang['AdminSystemGeneral.basic.field.cache_dir'] = 'دليل ذاكرة التخزين المؤقت';
$lang['AdminSystemGeneral.basic.field.log_days'] = 'سياسة التناوب';
$lang['AdminSystemGeneral.basic.field.log_dir'] = 'دليل السجل';
$lang['AdminSystemGeneral.basic.field.root_web_dir'] = 'دليل الويب الجذر';
$lang['AdminSystemGeneral.basic.field.temp_dir'] = 'الدليل المؤقت';
$lang['AdminSystemGeneral.basic.field.uploads_dir'] = 'دليل التحميلات';
$lang['AdminSystemGeneral.basic.page_title'] = 'الإعدادات &gt; النظام &gt; عام &gt; الإعداد الأساسي &gt; الإعداد الأساسي';
$lang['AdminSystemGeneral.basic.text_day'] = 'اليوم';
$lang['AdminSystemGeneral.basic.text_days'] = 'الأيام';
$lang['AdminSystemGeneral.basic.text_docroot'] = 'توقع "%1$s"';
$lang['AdminSystemGeneral.basic.text_no_log'] = 'لا تقم بتدوير السجل أبداً';
$lang['AdminSystemGeneral.basic.text_unwritable'] = 'غير قابل للكتابة';
$lang['AdminSystemGeneral.basic.text_writable'] = 'قابل للكتابة';
$lang['AdminSystemGeneral.edittype.boxtitle_edittype'] = 'تحرير نوع الدفع';
$lang['AdminSystemGeneral.edittype.field_is_lang'] = 'تعريف لغة الاستخدام';
$lang['AdminSystemGeneral.edittype.field_name'] = 'الاسم';
$lang['AdminSystemGeneral.edittype.field_type'] = 'النوع';
$lang['AdminSystemGeneral.edittype.field_typesubmit'] = 'تحديث نوع الدفع';
$lang['AdminSystemGeneral.edittype.page_title'] = 'الإعدادات &gt; النظام &gt; عام &gt; تعديل نوع الدفع';
$lang['AdminSystemGeneral.geoip.boxtitle_geoip'] = 'جيو آي بي';
$lang['AdminSystemGeneral.geoip.field_geoip_enabled'] = 'تمكين GeoIP';
$lang['AdminSystemGeneral.geoip.field_geoipsubmit'] = 'تحديث الإعدادات';
$lang['AdminSystemGeneral.geoip.page_title'] = 'الإعدادات &gt; النظام &gt; عام &gt; إعدادات GeoIP';
$lang['AdminSystemGeneral.geoip.text_database_exists'] = '%1$s موجودة.';
$lang['AdminSystemGeneral.geoip.text_database_not_exists'] = '%1$s غير موجود.';
$lang['AdminSystemGeneral.geoip.text_geolite'] = 'يتطلب GeoIP قاعدة بيانات ثنائية GeoLite City، والتي يمكن تنزيلها من حسابك على <a target="_blank" href="%1$s">%1$s</a>. يجب فك ضغط الملف وتحميله إلى:';
$lang['AdminSystemGeneral.geoip.text_geolite_step_1'] = 'اشترك في حساب MaxMind';
$lang['AdminSystemGeneral.geoip.text_geolite_step_2'] = 'استخدم البريد الإلكتروني الترحيبي لتعيين كلمة المرور الخاصة بك';
$lang['AdminSystemGeneral.geoip.text_geolite_step_3'] = 'تسجيل الدخول إلى حسابك';
$lang['AdminSystemGeneral.geoip.text_geolite_step_4'] = 'ضمن "GeoIP2 / GeoLite2 &gt; تنزيل الملفات" قم بتنزيل الملف الثنائي GeoLite2-City';
$lang['AdminSystemGeneral.geoip.text_geolite_step_5'] = 'قم بتحميل هذا الملف إلى تثبيت Blesta على المسار المذكور أدناه';
$lang['AdminSystemGeneral.geoip.text_setup'] = 'يمكن تمكين GeoIP هنا، مما يمنح وظيفة خدمات تحديد الموقع الجغرافي في بروتوكول الإنترنت لـ Blesta. تمكينها سيسمح لبعض الميزات بالاستفادة من خدمات الموقع.';
$lang['AdminSystemGeneral.license.boxtitle_license'] = 'مفتاح الترخيص';
$lang['AdminSystemGeneral.license.field.license_key'] = 'مفتاح الترخيص';
$lang['AdminSystemGeneral.license.field.licensesubmit'] = 'تحديث الإعدادات';
$lang['AdminSystemGeneral.license.page_title'] = 'الإعدادات &gt; النظام &gt; عام &gt; مفتاح الترخيص &gt; مفتاح الترخيص';
$lang['AdminSystemGeneral.maintenance.boxtitle_maintenance'] = 'الصيانة';
$lang['AdminSystemGeneral.maintenance.field.maintenance_mode'] = 'تمكين وضع الصيانة';
$lang['AdminSystemGeneral.maintenance.field.maintenance_reason'] = 'سبب الصيانة';
$lang['AdminSystemGeneral.maintenance.field.maintenancesubmit'] = 'تحديث الإعدادات';
$lang['AdminSystemGeneral.maintenance.page_title'] = 'الإعدادات &gt; النظام &gt; عام &gt; الصيانة &gt; الصيانة';
$lang['AdminSystemGeneral.paymenttypes.boxtitle_types'] = 'أنواع الدفع';
$lang['AdminSystemGeneral.paymenttypes.categorylink_addtype'] = 'إنشاء نوع الدفع';
$lang['AdminSystemGeneral.paymenttypes.heading_is_lang'] = 'تعريف لغة الاستخدامات';
$lang['AdminSystemGeneral.paymenttypes.heading_name'] = 'الاسم';
$lang['AdminSystemGeneral.paymenttypes.heading_options'] = 'الإجراءات';
$lang['AdminSystemGeneral.paymenttypes.heading_type'] = 'النوع';
$lang['AdminSystemGeneral.paymenttypes.modal_delete'] = 'سيؤدي حذف نوع الدفع هذا إلى تعيين جميع المعاملات التي تستخدم نوع الدفع هذا إلى "أخرى". هل أنت متأكد من أنك تريد حذف نوع الدفع هذا؟';
$lang['AdminSystemGeneral.paymenttypes.no_results'] = 'لا توجد أنواع للدفع.';
$lang['AdminSystemGeneral.paymenttypes.option_delete'] = 'حذف';
$lang['AdminSystemGeneral.paymenttypes.option_edit'] = 'تحرير';
$lang['AdminSystemGeneral.paymenttypes.page_title'] = 'الإعدادات &gt; النظام &gt; عام &gt; أنواع الدفع';
$lang['AdminSystemGeneral.paymenttypes.text_no'] = 'لا يوجد';
$lang['AdminSystemGeneral.paymenttypes.text_yes'] = 'نعم';


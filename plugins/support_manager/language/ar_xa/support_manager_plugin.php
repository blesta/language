<?php
/**
 * Support Manager Plugin
 *
 * @package blesta
 * @subpackage blesta.language.ar_xa
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['SupportManagerPlugin.action_staff_client.add'] = 'فتح التذكرة';
$lang['SupportManagerPlugin.ai.default_disclaimer'] = '---/*ملاحظة: تم إنشاء هذا الرد من قبل منظمة العفو الدولية وينبغي مراجعته للتأكد من دقته.*.';
$lang['SupportManagerPlugin.ai.processing_failed_note'] = 'فشلت معالجة الذكاء الاصطناعي بعد %1$s محاولة: %2$s لا يزال من الممكن إنشاء رد يدويًّا باستخدام زر «إنشاء رد بالذكاء الاصطناعي».';
$lang['SupportManagerPlugin.card_client.tickets'] = 'التذاكر';
$lang['SupportManagerPlugin.cron.close_tickets_desc'] = 'إغلاق التذاكر المفتوحة تلقائياً كما تم تكوينها للأقسام في مدير الدعم.';
$lang['SupportManagerPlugin.cron.close_tickets_name'] = 'إغلاق التذاكر';
$lang['SupportManagerPlugin.cron.delete_tickets_desc'] = 'حذف تذاكر المهملات تلقائياً كما تم تكوينها للأقسام في مدير الدعم.';
$lang['SupportManagerPlugin.cron.delete_tickets_name'] = 'حذف تذاكر المهملات';
$lang['SupportManagerPlugin.cron.poll_tickets_desc'] = 'يتصل بخادم POP3/IMAP لتنزيل رسائل البريد الإلكتروني وتحويلها إلى تذاكر.';
$lang['SupportManagerPlugin.cron.poll_tickets_name'] = 'تحميل التذاكر';
$lang['SupportManagerPlugin.cron.process_ai_knowledge_desc'] = 'يقوم بفهرسة مقالات قاعدة المعرفة، والردود المحددة مسبقًا، وأمثلة التذاكر المعتمدة المستخدمة كأساس لردود الذكاء الاصطناعي.';
$lang['SupportManagerPlugin.cron.process_ai_knowledge_name'] = 'معرفة الذكاء الاصطناعي في العمليات';
$lang['SupportManagerPlugin.cron.process_tickets_with_ai_desc'] = 'يقوم بتحليل التذاكر باستخدام الذكاء الاصطناعي لإنشاء اقتراحات للاستجابة وتنفيذ استخدامات الأداة تلقائيًا (إغلاق الرسائل غير المرغوب فيها، وتعيين الموظفين، وتغيير الأولوية).';
$lang['SupportManagerPlugin.cron.process_tickets_with_ai_name'] = 'معالجة التذاكر باستخدام الذكاء الاصطناعي';
$lang['SupportManagerPlugin.cron.send_feedback_reminders_desc'] = 'إرسال تذكيرات للعملاء تلقائيًا لترك ملاحظاتهم على التذاكر التي تم إغلاقها بعد فترة زمنية معينة.';
$lang['SupportManagerPlugin.cron.send_feedback_reminders_name'] = 'إرسال تذكيرات الملاحظات';
$lang['SupportManagerPlugin.cron.send_reminders_desc'] = 'إرسال تذكيرات تلقائياً للتذاكر ذات الحالة المحددة بعد فترة زمنية معينة.';
$lang['SupportManagerPlugin.cron.send_reminders_name'] = 'إرسال تذكيرات';
$lang['SupportManagerPlugin.description'] = 'السماح للمستخدمين والموظفين بفتح تذاكر الدعم وإدارتها.';
$lang['SupportManagerPlugin.event_getclientsearchresults.heading_tickets'] = 'التذاكر';
$lang['SupportManagerPlugin.event_getsearchoptions.tickets'] = 'البحث عن التذاكر';
$lang['SupportManagerPlugin.name'] = 'Support Manager';
$lang['SupportManagerPlugin.nav_primary_client.knowledgebase'] = 'قاعدة المعرفة';
$lang['SupportManagerPlugin.nav_primary_client.main'] = 'الدعم';
$lang['SupportManagerPlugin.nav_primary_client.tickets'] = 'التذاكر';
$lang['SupportManagerPlugin.nav_primary_staff.ai'] = 'إعدادات الذكاء الاصطناعي';
$lang['SupportManagerPlugin.nav_primary_staff.ai_knowledge'] = 'المعرفة في مجال الذكاء الاصطناعي';
$lang['SupportManagerPlugin.nav_primary_staff.departments'] = 'الأقسام';
$lang['SupportManagerPlugin.nav_primary_staff.knowledgebase'] = 'قاعدة المعرفة';
$lang['SupportManagerPlugin.nav_primary_staff.main'] = 'الدعم';
$lang['SupportManagerPlugin.nav_primary_staff.reminders'] = 'التذكيرات';
$lang['SupportManagerPlugin.nav_primary_staff.responses'] = 'الردود';
$lang['SupportManagerPlugin.nav_primary_staff.settings'] = 'الإعدادات';
$lang['SupportManagerPlugin.nav_primary_staff.staff'] = 'الموظفون';
$lang['SupportManagerPlugin.nav_primary_staff.tickets'] = 'التذاكر';
$lang['SupportManagerPlugin.permission.admin_ai_knowledge'] = 'المعرفة في مجال الذكاء الاصطناعي';
$lang['SupportManagerPlugin.permission.admin_ai_knowledge_review'] = 'مراجعة أمثلة معارف الذكاء الاصطناعي';
$lang['SupportManagerPlugin.permission.admin_departments'] = 'الأقسام';
$lang['SupportManagerPlugin.permission.admin_knowledgebase'] = 'قاعدة المعرفة';
$lang['SupportManagerPlugin.permission.admin_main'] = 'الدعم';
$lang['SupportManagerPlugin.permission.admin_reminders'] = 'التذكيرات';
$lang['SupportManagerPlugin.permission.admin_responses'] = 'الردود';
$lang['SupportManagerPlugin.permission.admin_staff'] = 'الموظفون';
$lang['SupportManagerPlugin.permission.admin_tickets'] = 'التذاكر';
$lang['SupportManagerPlugin.permission.admin_tickets_client'] = 'أداة الملف الشخصي للعميل';
$lang['SupportManagerPlugin.permission.admin_tickets_delete'] = 'حذف التذاكر نهائياً';
$lang['SupportManagerPlugin.widget_client_home.main'] = 'التذاكر';
$lang['SupportManagerPlugin.widget_staff_client.tickets'] = 'التذاكر';


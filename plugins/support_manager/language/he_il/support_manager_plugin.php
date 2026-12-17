<?php
/**
 * Support Manager Plugin
 *
 * @package blesta
 * @subpackage blesta.language.he_il
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['SupportManagerPlugin.action_staff_client.add'] = 'לפתוח כרטיס';
$lang['SupportManagerPlugin.ai.default_disclaimer'] = '---\n*הערה: תשובה זו נוצרה על ידי בינה מלאכותית ויש לבדוק את נכונותה.*';
$lang['SupportManagerPlugin.ai.processing_failed_note'] = 'עיבוד ה-AI נכשל לאחר %1$s ניסיונות: %2$s עדיין ניתן ליצור תגובה באופן ידני באמצעות הכפתור "Generate AI Response".';
$lang['SupportManagerPlugin.card_client.tickets'] = 'כרטיסים';
$lang['SupportManagerPlugin.cron.close_tickets_desc'] = 'סוגר באופן אוטומטי כרטיסים פתוחים בהתאם להגדרות שנקבעו עבור המחלקות ב-Support Manager.';
$lang['SupportManagerPlugin.cron.close_tickets_name'] = 'סגירת כרטיסים';
$lang['SupportManagerPlugin.cron.delete_tickets_desc'] = 'מחיקת כרטיסי תמיכה שנשלחו לסל האשפה באופן אוטומטי, בהתאם להגדרות שנקבעו עבור המחלקות ב-Support Manager.';
$lang['SupportManagerPlugin.cron.delete_tickets_name'] = 'מחק כרטיסים מהסל';
$lang['SupportManagerPlugin.cron.poll_tickets_desc'] = 'מתחבר לשרת POP3/IMAP כדי להוריד הודעות דוא"ל ולהמיר אותן לכרטיסים.';
$lang['SupportManagerPlugin.cron.poll_tickets_name'] = 'הורדת כרטיסים';
$lang['SupportManagerPlugin.cron.process_ai_knowledge_desc'] = 'מאינדקס את מאמרי מאגר הידע, התשובות המוגדרות מראש ודוגמאות הכרטיסים המאושרות המשמשות כבסיס לתשובות ה-AI.';
$lang['SupportManagerPlugin.cron.process_ai_knowledge_name'] = 'ידע בתחום הבינה המלאכותית התהליכית';
$lang['SupportManagerPlugin.cron.process_tickets_with_ai_desc'] = 'מנתח כרטיסים באמצעות בינה מלאכותית כדי להציע הצעות לתגובה ולבצע פעולות אוטומטיות (סגירת דואר זבל, הקצאת צוות, שינוי סדר עדיפויות).';
$lang['SupportManagerPlugin.cron.process_tickets_with_ai_name'] = 'עיבוד כרטיסים באמצעות בינה מלאכותית';
$lang['SupportManagerPlugin.cron.send_feedback_reminders_desc'] = 'לשלוח תזכורות אוטומטיות ללקוחות כדי שיכתבו משוב על כרטיסים שנסגרו לאחר פרק זמן מסוים.';
$lang['SupportManagerPlugin.cron.send_feedback_reminders_name'] = 'שלח תזכורות למשוב';
$lang['SupportManagerPlugin.cron.send_reminders_desc'] = 'שלח תזכורות באופן אוטומטי עבור כרטיסים בעלי סטטוס מסוים לאחר פרק זמן מסוים.';
$lang['SupportManagerPlugin.cron.send_reminders_name'] = 'שלח תזכורות';
$lang['SupportManagerPlugin.description'] = 'מאפשר למשתמשים ולצוות לפתוח ולנהל כרטיסי תמיכה.';
$lang['SupportManagerPlugin.event_getclientsearchresults.heading_tickets'] = 'כרטיסים';
$lang['SupportManagerPlugin.event_getsearchoptions.tickets'] = 'חיפוש כרטיסים';
$lang['SupportManagerPlugin.name'] = 'Support Manager';
$lang['SupportManagerPlugin.nav_primary_client.knowledgebase'] = 'מאגר הידע';
$lang['SupportManagerPlugin.nav_primary_client.main'] = 'תמיכה';
$lang['SupportManagerPlugin.nav_primary_client.tickets'] = 'כרטיסים';
$lang['SupportManagerPlugin.nav_primary_staff.ai'] = 'הגדרות AI';
$lang['SupportManagerPlugin.nav_primary_staff.ai_knowledge'] = 'ידע בתחום הבינה המלאכותית';
$lang['SupportManagerPlugin.nav_primary_staff.departments'] = 'מחלקות';
$lang['SupportManagerPlugin.nav_primary_staff.knowledgebase'] = 'מאגר הידע';
$lang['SupportManagerPlugin.nav_primary_staff.main'] = 'תמיכה';
$lang['SupportManagerPlugin.nav_primary_staff.reminders'] = 'תזכורות';
$lang['SupportManagerPlugin.nav_primary_staff.responses'] = 'תגובות';
$lang['SupportManagerPlugin.nav_primary_staff.settings'] = 'הגדרות';
$lang['SupportManagerPlugin.nav_primary_staff.staff'] = 'צוות';
$lang['SupportManagerPlugin.nav_primary_staff.tickets'] = 'כרטיסים';
$lang['SupportManagerPlugin.permission.admin_ai_knowledge'] = 'ידע בתחום הבינה המלאכותית';
$lang['SupportManagerPlugin.permission.admin_ai_knowledge_review'] = 'סקירת דוגמאות לידע בתחום הבינה המלאכותית';
$lang['SupportManagerPlugin.permission.admin_departments'] = 'מחלקות';
$lang['SupportManagerPlugin.permission.admin_knowledgebase'] = 'מאגר הידע';
$lang['SupportManagerPlugin.permission.admin_main'] = 'תמיכה';
$lang['SupportManagerPlugin.permission.admin_reminders'] = 'תזכורות';
$lang['SupportManagerPlugin.permission.admin_responses'] = 'תגובות';
$lang['SupportManagerPlugin.permission.admin_staff'] = 'צוות';
$lang['SupportManagerPlugin.permission.admin_tickets'] = 'כרטיסים';
$lang['SupportManagerPlugin.permission.admin_tickets_client'] = 'ווידג\'ט פרופיל לקוח';
$lang['SupportManagerPlugin.permission.admin_tickets_delete'] = 'מחיקת כרטיסים לצמיתות';
$lang['SupportManagerPlugin.widget_client_home.main'] = 'כרטיסים';
$lang['SupportManagerPlugin.widget_staff_client.tickets'] = 'כרטיסים';


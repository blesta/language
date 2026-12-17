<?php
/**
 * Stripe Payments
 *
 * @package blesta
 * @subpackage blesta.language.he_il
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['StripePayments.!error.account_customer_mismatch'] = 'חשבון בנק זה אינו מקושר לחשבונך ואינו ניתן לשימוש.';
$lang['StripePayments.!error.ach.invalid_account'] = 'לא נמצא חשבון בנק עבור לקוח זה.';
$lang['StripePayments.!error.ach.unverified'] = 'לא ניתן לאמת את חשבון הבנק. אנא אמת את סכומי ההפקדה ונסה שוב.';
$lang['StripePayments.!error.auth'] = 'לא ניתן היה לאמת את השער.';
$lang['StripePayments.!error.bank_account_unverified'] = 'עליך לאמת את חשבון הבנק שלך לפני שתוכל להשתמש בו לביצוע תשלום.';
$lang['StripePayments.!error.india_mandate_max_amount.format'] = 'אנא הזן סכום תקף עבור החיוב החוזר המקסימלי.';
$lang['StripePayments.!error.invalid_request_error'] = 'שער התשלומים החזיר שגיאה בעת עיבוד הבקשה.';
$lang['StripePayments.!error.oauth.account_check_failed'] = 'לא הצלחנו לאמת את החשבון שאליו שייכים מפתחות ה-API שלך, ולכן לא חל שינוי. אנא נסה שוב.';
$lang['StripePayments.!error.oauth.account_mismatch'] = 'זה לא חשבון Stripe שבו משתמשים מפתחות ה-API שלך, ולכן לא חל שינוי. כדי לעבור אליו, בחר באפשרות "השתמש בחשבון אחר".';
$lang['StripePayments.!error.oauth.convert_no_key'] = 'אין מפתחות API שמהם ניתן לעבור, ולכן לא חל שינוי. השתמשו במקום זאת באפשרות "התחבר באמצעות Stripe".';
$lang['StripePayments.!error.oauth.extras_invalid'] = 'הבקשה לא זוהתה. רענן את הדף ונסה שוב.';
$lang['StripePayments.!error.oauth.key_unrecognized'] = 'אי אפשר להחליף את המפתח הזה במקום, ולכן לא חל שינוי. בחר במקום זאת באפשרות "השתמש בחשבון אחר".';
$lang['StripePayments.!error.oauth.keys_stored'] = 'שער תשלום זה משתמש במפתחות API, ולכן לא חל שינוי. בחר באפשרות "עבור ל-Stripe Connect" או "השתמש בחשבון אחר".';
$lang['StripePayments.!error.oauth.mode_mismatch'] = 'ההרשאה הזו אינה תואמת את מצב מפתחות ה-API שלך (פעיל או בדיקה), ולכן לא חל שינוי.';
$lang['StripePayments.!error.payment_method_microdeposit_failed'] = 'לא הצלחנו להעביר את ההפקדות לחשבון הבנק הזה. אנא בדוק את פרטי החשבון ונסה שוב.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_attempts_exceeded'] = 'חרגת ממספר ניסיונות האימות המותרים. אנא הסר את חשבון התשלום הזה והוסף אותו שוב.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_timeout'] = 'חשבון הבנק הזה לא אומת בתוך הזמן המותר. אנא הסר את חשבון התשלום הזה והוסף אותו שוב.';
$lang['StripePayments.!error.publishable_key.empty'] = 'אנא הזן מפתח שניתן לפרסום.';
$lang['StripePayments.!error.secret_key.empty'] = 'אנא הזן מפתח סודי.';
$lang['StripePayments.!error.secret_key.valid'] = 'לא ניתן להתחבר ל-API של Stripe באמצעות מפתח הסוד שניתן.';
$lang['StripePayments.!error.setup_intent_missing'] = 'לא נמצא אימות חשבון הבנק. אנא הסר את חשבון התשלום הזה והוסף אותו שוב.';
$lang['StripePayments.!error.verification_incomplete'] = 'לא ניתן לאמת את חשבון הבנק הזה. אנא בדוק את הפרטים שהזנת ונסה שוב.';
$lang['StripePayments.ach_form.collect_button'] = 'חבר חשבון בנק';
$lang['StripePayments.ach_form.collect_cancelled'] = 'לא חובר חשבון בנק. אנא נסה שוב.';
$lang['StripePayments.ach_form.collect_notice'] = 'חבר את חשבון הבנק שלך כדי לאשר תשלומים. תוכל להתחבר לחשבון הבנק שלך כדי לחבר אותו באופן מיידי, או להזין את מספר החשבון ומספר הסניף באופן ידני.';
$lang['StripePayments.ach_form.collect_requirements'] = 'הזן את שמך וכתובת החיוב שלך למעלה כדי לחבר חשבון בנק.';
$lang['StripePayments.ach_form.confirm_failed'] = 'לא ניתן לאשר את חשבון הבנק הזה. אנא נסה לחבר אותו שוב.';
$lang['StripePayments.ach_form.current_account'] = 'חשבון בנק נוכחי: %1$s המסתיים ב- %2$s';
$lang['StripePayments.ach_form.field_account_number'] = 'מספר חשבון';
$lang['StripePayments.ach_form.field_first_deposit'] = 'הפקדה ראשונה';
$lang['StripePayments.ach_form.field_holder_type'] = 'סוג התושבת';
$lang['StripePayments.ach_form.field_holder_type_company'] = 'חברה';
$lang['StripePayments.ach_form.field_holder_type_individual'] = 'אישי';
$lang['StripePayments.ach_form.field_routing_number'] = 'מספר מסלול';
$lang['StripePayments.ach_form.field_second_deposit'] = 'הפקדה שנייה';
$lang['StripePayments.ach_form.field_type'] = 'סוג חשבון';
$lang['StripePayments.ach_form.legacy_notice'] = 'חשבון הבנק הזה נשמר באמצעות אינטגרציה ישנה יותר, שאינה נתמכת עוד. אנא חבר את חשבון הבנק שלך שוב כדי להמשיך לשלם באמצעותו.';
$lang['StripePayments.ach_form.mandate_accept'] = 'קבל והמשך';
$lang['StripePayments.ach_form.mandate_authorization'] = 'בלחיצה על "קבל והמשך", אתה מאשר ל- %1$s לחייב את חשבון הבנק המצוין לעיל בכל סכום המגיע בגין חיובים הנובעים משימושך בשירותי %1$s ו/או מרכישת מוצרים מ- %1$s, בהתאם לתנאי השימוש באתר %1$s, עד לביטול אישור זה. באפשרותך לשנות או לבטל אישור זה בכל עת על ידי שליחת הודעה לכתובת %1$s, תוך מתן התראה של 30 (שלושים) ימים מראש.';
$lang['StripePayments.ach_form.mandate_future_usage'] = 'אם אתה משתמש בשירותי %1$s או רוכש מוצרים נוספים מעת לעת בהתאם לתנאי %1$s, אתה מאשר ל- %1$s לחייב את חשבון הבנק שלך מעת לעת. תשלומים שאינם נכללים בחיובים השוטפים שאושרו לעיל יחויבו רק לאחר קבלת אישור ממך.';
$lang['StripePayments.ach_form.not_collected'] = 'אנא חבר את חשבון הבנק שלך ואשר את ההרשאה לפני שתמשיך.';
$lang['StripePayments.ach_form.pending_microdeposits'] = 'חשבון הבנק שלך חובר. נשלח אליו סכום קטן תוך 1–2 ימי עסקים, אותו תצטרך לאשר לפני שתוכל להשתמש בחשבון.';
$lang['StripePayments.ach_form.replace_button'] = 'השתמש בחשבון בנק אחר';
$lang['StripePayments.ach_form.verification_notice'] = 'חשבון הבנק המופיע כרגע בתיק לא אומת. הזנת פרטי חשבון בנק חדשים להלן תחליף את הפרטים הקיימים.';
$lang['StripePayments.ach_form.verified'] = 'חשבון הבנק שלך חובר ואומת.';
$lang['StripePayments.ach_form.working'] = 'אנא המתן...';
$lang['StripePayments.ach_verification_form.amounts_notice'] = 'אם בבנק שלך מופיעים שני הפקדות קטנות במקום קוד אימות, השאר את השדה שלמעלה ריק והזן את סכומי ההפקדות בסנטים למטה.';
$lang['StripePayments.ach_verification_form.field_descriptor_code'] = 'קוד אימות';
$lang['StripePayments.ach_verification_form.field_first_deposit'] = 'הפקדה ראשונה';
$lang['StripePayments.ach_verification_form.field_second_deposit'] = 'הפקדה שנייה';
$lang['StripePayments.ach_verification_form.notice'] = 'העברנו סכום קטן לחשבון הבנק שלך. הזן את הקוד בן 6 הספרות המופיע בדף החשבון שלך כדי לאמת את החשבון.';
$lang['StripePayments.ach_verification_form.placeholder_descriptor_code'] = 'SM11AA';
$lang['StripePayments.ach_verification_form.tooltip_descriptor_code'] = 'קוד זה, המורכב מ-6 תווים, מתחיל ב-SM ומופיע בתיאור של הפקדה בסך 0.01$ בדף החשבון שלך.';
$lang['StripePayments.charge_description'] = 'תשלום עבור %1$s';
$lang['StripePayments.charge_description_default'] = 'חיוב בסכום שנקבע';
$lang['StripePayments.description'] = 'משתמשת ב-Stripe Elements וב-API של Payment Request כדי לטפל באופן אוטומטי ב-3D Secure וב-SCA, וכך לאפשר העברת כרטיסי אשראי ישירות דרך Stripe';
$lang['StripePayments.heading_legacy_ach_accounts'] = 'חשבונות בנק ישנים';
$lang['StripePayments.heading_migrate_accounts'] = 'העברת חשבונות תשלום ישנים';
$lang['StripePayments.india_mandate_max_amount'] = 'סכום החיוב החוזר המרבי (הודו)';
$lang['StripePayments.india_mandate_max_amount_note'] = 'נדרש כדי לאפשר חיובים חוזרים אוטומטיים עבור כרטיסים שהונפקו בהודו. זהו הסכום המרבי שניתן לחייב מכרטיס כזה בכל תשלום עתידי מחוץ למפגש, במטבע שבו מתבצע העיבוד. השאר שדה זה ריק כדי לאפשר שמירת כרטיסים הודיים ללא רישום לחיובים חוזרים אוטומטיים.';
$lang['StripePayments.migrate_accounts'] = 'העברת חשבונות';
$lang['StripePayments.name'] = 'Stripe Payments';
$lang['StripePayments.oauth.api_keys'] = 'שימוש במפתחות API';
$lang['StripePayments.oauth.badge_live'] = 'בשידור חי';
$lang['StripePayments.oauth.badge_test'] = 'מבחן';
$lang['StripePayments.oauth.connect'] = 'התחבר ל-Stripe';
$lang['StripePayments.oauth.connect_test'] = 'הגדר במקום זאת במצב "ארגז חול"/"בדיקה"';
$lang['StripePayments.oauth.connect_text'] = 'חבר את חשבון Stripe שלך כדי להתחיל לקבל תשלומים. פרטי ההזדהות שלך מנוהלים באופן אוטומטי, ולכן אין צורך להעתיק או להחליף מפתחות API.';
$lang['StripePayments.oauth.connected'] = 'מחובר לחשבון Stripe %1$s';
$lang['StripePayments.oauth.convert'] = 'עבור ל-Stripe Connect';
$lang['StripePayments.oauth.convert_restricted'] = 'לא ניתן להעביר מפתחות מוגבלים ל-Stripe Connect באופן ישיר.';
$lang['StripePayments.oauth.convert_text'] = 'עבור ל-Stripe Connect כדי להפסיק לנהל מפתחות. החשבון שלך ואמצעי התשלום השמורים יישמרו.';
$lang['StripePayments.oauth.disconnect'] = 'התנתק';
$lang['StripePayments.oauth.modal_cancel'] = 'ביטול';
$lang['StripePayments.oauth.modal_disconnect_text'] = 'פעולה זו מבטלת את הגישה של Blesta לחשבון Stripe שלך ומשאירה את שער התשלומים ללא הגדרה, כך שלא ניתן יהיה לעבד תשלומים נוספים עד שיוגדר מחדש. אמצעי התשלום השמורים של הלקוחות שלך יישארו בחשבון Stripe שלך ויפעלו שוב אם תתחבר מחדש לאותו חשבון.';
$lang['StripePayments.oauth.modal_disconnect_title'] = 'ניתוק מ-Stripe';
$lang['StripePayments.oauth.modal_reconnect_count'] = '%1$s אמצעי התשלום השמורים פועלים רק עם החשבון הנוכחי.';
$lang['StripePayments.oauth.modal_reconnect_count_one'] = 'אמצעי תשלום שמור אחד פועל רק עם החשבון הנוכחי.';
$lang['StripePayments.oauth.modal_reconnect_submit'] = 'המשך ל-Stripe';
$lang['StripePayments.oauth.modal_reconnect_test'] = 'השתמש במצב בדיקה';
$lang['StripePayments.oauth.modal_reconnect_text'] = 'בחר חשבון ב-Stripe. החיבור הנוכחי ימשיך לפעול עד שתסיים.';
$lang['StripePayments.oauth.modal_reconnect_title'] = 'התחבר מחדש ל-Stripe';
$lang['StripePayments.oauth.modal_replace_count'] = '%1$s אמצעי התשלום השמורים יפסיקו לפעול.';
$lang['StripePayments.oauth.modal_replace_count_one'] = 'אמצעי תשלום אחד שנשמר יפסיק לפעול.';
$lang['StripePayments.oauth.modal_replace_submit'] = 'המשך ל-Stripe';
$lang['StripePayments.oauth.modal_replace_text'] = 'מפתחות ה-API שלך יוחלפו בהתאם לחשבון שתאשר. אמצעי התשלום השמורים יישארו בחשבון הנוכחי ולא יפעלו בחשבון החדש.';
$lang['StripePayments.oauth.modal_replace_title'] = 'השתמש בחשבון Stripe אחר';
$lang['StripePayments.oauth.pending'] = 'מתבצעת כעת אימות באמצעות Stripe.';
$lang['StripePayments.oauth.pending_cancel'] = 'ביטול';
$lang['StripePayments.oauth.pending_connected'] = 'אישור Stripe נמצא בתהליך. החיבור הנוכחי ימשיך לפעול עד להשלמת התהליך.';
$lang['StripePayments.oauth.reconnect'] = 'התחבר מחדש';
$lang['StripePayments.oauth.recovery'] = 'החיבור ל-Stripe מנותק. לחץ על \'התחבר ל-Stripe\' כדי להשלים את ההגדרה. חיבור מחדש לאותו חשבון Stripe ישחזר את אמצעי התשלום השמורים של הלקוחות שלך.';
$lang['StripePayments.oauth.replace'] = 'השתמש בחשבון אחר';
$lang['StripePayments.oauth.revocation_pending'] = 'לא ניתן היה לנתק את חשבון Stripe שהיה מחובר בעבר: %1$s. נסה שוב, או הסר אותו ממרכז השליטה של Stripe.';
$lang['StripePayments.oauth.revocation_retry'] = 'נסה שוב';
$lang['StripePayments.oauth.use_api_keys'] = 'השתמשו במפתחות API במקום זאת';
$lang['StripePayments.publishable_key'] = 'מפתח API לפרסום';
$lang['StripePayments.request_three_d_secure'] = 'תהליך אימות 3D Secure';
$lang['StripePayments.request_three_d_secure_automatic'] = 'אפשר ל-Stripe לקבוע מתי להציג בקשת אימות 3D Secure';
$lang['StripePayments.request_three_d_secure_challenge'] = 'הצג את תהליך אימות ה-3D Secure בכל פעם שלקוח שומר אמצעי תשלום או מבצע תשלום באמצעות אמצעי תשלום (שמור או לא שמור)';
$lang['StripePayments.request_three_d_secure_frictionless'] = 'הצג את תהליך אימות ה-3D Secure בכל פעם שלקוח שומר אמצעי תשלום או מבצע תשלום באמצעות אמצעי תשלום שלא נשמר';
$lang['StripePayments.request_three_d_secure_note'] = 'אם אתה משתמש ב-Stripe ומתגורר בהודו, עליך לבצע תמיד אימות 3D Secure (3DS) לפני שמירת כרטיס חדש ב-Stripe.';
$lang['StripePayments.secret_key'] = 'מפתח סודי של ה-API';
$lang['StripePayments.text_accounts_remaining'] = 'חשבונות שנותרו: %1$s';
$lang['StripePayments.text_legacy_ach_accounts'] = 'חשבונות אלה ממשיכים להיות מחויבים כרגיל ואינם מצריכים פעולה מיידית. לא ניתן להמיר אותם באופן אוטומטי, מכיוון ש-Stripe אינה מאפשרת לשמור מחדש חשבון בנק שנשמר בעבר בשם הלקוח. כדי להעביר לקוח לאינטגרציה הנוכחית, בקש ממנו להסיר את חשבון הבנק ולהוסיף אותו מחדש.';
$lang['StripePayments.text_migrate_accounts'] = 'ניתן להעביר באופן אוטומטי חשבונות תשלום המאוחסנים מחוץ לאתר על ידי שער התשלומים הישן של Stripe אל שער התשלומים Stripe Payments. חשבונות שאינם מאוחסנים מחוץ לאתר יש להעביר על ידי יצירת חשבונות תשלום חדשים באופן ידני. כדי למנוע פקיעת זמן, ההעברות יבוצעו בקבוצות של %1$s. יש להריץ את הפקודה הזו כמה פעמים שצריך כדי להעביר את כל חשבונות התשלום.';
$lang['StripePayments.tooltip_india_mandate_max_amount'] = 'על פי תקנות ה-RBI, חיובים חוזרים (מחוץ לשעות הפעילות) בכרטיסי אשראי הודיים העולים על סכום זה יחייבו את הלקוח לאמת את התשלום בנפרד.';
$lang['StripePayments.tooltip_publishable_key'] = 'מפתח ה-API הניתן לפרסום שלך ייחודי למצב פעיל או למצב בדיקה. ודא שאתה משתמש במפתח הנכון.';
$lang['StripePayments.tooltip_secret_key'] = 'מפתח ה-API הסודי שלך ייעודי למצב פעיל או למצב בדיקה. ודא שאתה משתמש במפתח הנכון.';
$lang['StripePayments.warning_legacy_ach_accounts'] = '%1$s חשבונות הבנק עדיין מאוחסנים באמצעות אינטגרציה ש-Stripe הפסיקה לתמוך בה.';
$lang['StripePayments.warning_migrate_accounts'] = 'אין להסיר את שער התשלומים הישן של Stripe עד שתסיים להשתמש בכלי המעבר הזה. פעולה כזו תמנע ממך גישה לכלי.';
$lang['StripePayments.webhook'] = 'Webhook של Stripe';
$lang['StripePayments.webhook_note'] = 'מומלץ להגדיר את כתובת ה-URL הבאה כ-Webhook לאירועי "payment_intent" ו-"charge" בחשבון Stripe שלך.';


<?php
/**
 * Support Manager Ai Knowledge
 *
 * @package blesta
 * @subpackage blesta.language.he_il
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['SupportManagerAiKnowledge.!error.rebuild.failed'] = 'לא ניתן היה להתחיל בבניית מחדש של אינדקס הידע.';
$lang['SupportManagerAiKnowledge.notification.paused_message'] = 'אינדקס הידע של Support Manager AI הושעה: %1$s. טיוטות ה-AI אינן מבוססות על הידע עד לבניית האינדקס מחדש.';
$lang['SupportManagerAiKnowledge.notification.paused_title'] = 'אינדוקס הידע של ה-AI הושעה';
$lang['SupportManagerAiKnowledge.pause_reasons.credits'] = 'בחשבון ה-AI אין מספיק נקודות זכות';
$lang['SupportManagerAiKnowledge.pause_reasons.invalid_model'] = 'מודל ההטמעה אינו זמין';
$lang['SupportManagerAiKnowledge.pause_reasons.manual'] = 'הושעה על ידי הצוות';
$lang['SupportManagerAiKnowledge.pause_reasons.model_mismatch'] = 'שירות ההטמעה החזיר מודל שונה';
$lang['SupportManagerAiKnowledge.pause_reasons.token_cap'] = 'הוגעה למכסת האסימונים החודשית להטמעה';
$lang['SupportManagerAiKnowledge.retrieval_statuses.degraded'] = 'לא מבוסס (המידע אינו זמין)';
$lang['SupportManagerAiKnowledge.retrieval_statuses.disabled'] = 'ידע מושבת';
$lang['SupportManagerAiKnowledge.retrieval_statuses.grounded'] = 'מנותק';
$lang['SupportManagerAiKnowledge.retrieval_statuses.insufficient'] = 'ראיות לא מספיקות';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.blocked'] = 'נחסם על ידי קובץ robots.txt';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.error'] = 'שגיאה';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.excluded'] = 'אסור';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.expired'] = 'פג תוקף';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.gone'] = 'הוסר';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.noindex'] = 'לא ניתן לאינדקס';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.ok'] = 'נלקח';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.queued'] = 'בתור';
$lang['SupportManagerAiKnowledgeCrawl.page_statuses.redirected'] = 'הועבר';
$lang['SupportManagerAiKnowledgeDocuments.!error.document_id.approve'] = 'מסמך הידע אינו ממתין לבדיקה.';
$lang['SupportManagerAiKnowledgeDocuments.statuses.active'] = 'פעיל';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending'] = 'בהמתנה';
$lang['SupportManagerAiKnowledgeDocuments.statuses.pending_review'] = 'ממתין לבדיקה';
$lang['SupportManagerAiKnowledgeDocuments.statuses.stale'] = 'עדכון';
$lang['SupportManagerAiKnowledgeDocuments.statuses.withdrawn'] = 'נמחק';
$lang['SupportManagerAiKnowledgeExamples.!error.ai_generated.flagged'] = 'נבחרה תשובה שנוצרה על ידי בינה מלאכותית. אנא ודא שהדוגמה כוללת תוכן שנוצר על ידי בינה מלאכותית.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.empty'] = 'אנא הזן את התשובה.';
$lang['SupportManagerAiKnowledgeExamples.!error.answer_text.length'] = 'אורך התשובה לא יעלה על 20,000 תווים.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.approve'] = 'רק דוגמאות הממתינות לבדיקה עשויות לקבל אישור.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.editable'] = 'הדוגמה אינה קיימת או שבוטלה.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.exists'] = 'הדוגמה אינה קיימת.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.reject'] = 'רק דוגמאות הממתינות לבדיקה עשויות להידחות.';
$lang['SupportManagerAiKnowledgeExamples.!error.example_id.revoke'] = 'הדוגמה אינה קיימת או שכבר בוטלה.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.empty'] = 'אנא תאר את הבעיה.';
$lang['SupportManagerAiKnowledgeExamples.!error.problem_text.length'] = 'אורך תיאור הבעיה לא יעלה על 20,000 תווים.';
$lang['SupportManagerAiKnowledgeExamples.!error.reply_ids.valid'] = 'אנא בחר תשובה אחת או יותר מתוך כרטיס זה. לא ניתן להשתמש בהערות וברשומות יומן.';
$lang['SupportManagerAiKnowledgeExamples.!error.tags.length'] = 'אורך התגים לא יעלה על 255 תווים.';
$lang['SupportManagerAiKnowledgeExamples.!error.ticket_id.valid'] = 'אנא בחר כרטיס תקף.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.empty'] = 'אנא הזן כותרת לדוגמה.';
$lang['SupportManagerAiKnowledgeExamples.!error.title.length'] = 'אורך כותרת הדוגמה לא יעלה על 255 תווים.';
$lang['SupportManagerAiKnowledgeExamples.statuses.approved'] = 'אושר';
$lang['SupportManagerAiKnowledgeExamples.statuses.candidate'] = 'ממתין לבדיקה';
$lang['SupportManagerAiKnowledgeExamples.statuses.rejected'] = 'נדחה';
$lang['SupportManagerAiKnowledgeExamples.statuses.revoked'] = 'בוטל';
$lang['SupportManagerAiKnowledgeExamples.statuses.stale'] = 'יש לבדוק';
$lang['SupportManagerAiKnowledgeGenerations.!error.dims.valid'] = 'מספר ממדי ההטמעה אינו חוקי.';
$lang['SupportManagerAiKnowledgeGenerations.!error.model_id.empty'] = 'יש צורך במודל הטמעה.';
$lang['SupportManagerAiKnowledgeGenerations.statuses.active'] = 'פעיל';
$lang['SupportManagerAiKnowledgeGenerations.statuses.building'] = 'בניין';
$lang['SupportManagerAiKnowledgeGenerations.statuses.retired'] = 'בפנסיה';
$lang['SupportManagerAiKnowledgeJobs.!error.job_id.retry'] = 'ניתן לנסות שוב רק משימות שנכשלו או שבוטלו.';
$lang['SupportManagerAiKnowledgeJobs.!error.type.valid'] = 'משימת ידע לא חוקית.';
$lang['SupportManagerAiKnowledgeJobs.statuses.cancelled'] = 'בוטל';
$lang['SupportManagerAiKnowledgeJobs.statuses.done'] = 'בוצע';
$lang['SupportManagerAiKnowledgeJobs.statuses.failed'] = 'נכשל';
$lang['SupportManagerAiKnowledgeJobs.statuses.queued'] = 'בתור';
$lang['SupportManagerAiKnowledgeJobs.statuses.running'] = 'ריצה';
$lang['SupportManagerAiKnowledgeJobs.types.crawl_source'] = 'תיעוד זחילה';
$lang['SupportManagerAiKnowledgeJobs.types.embed_document'] = 'מסמך אינדקס';
$lang['SupportManagerAiKnowledgeJobs.types.purge_document'] = 'מחיקת מסמך';
$lang['SupportManagerAiKnowledgeJobs.types.purge_generation'] = 'ניקוי אינדקס שהוצא משימוש';
$lang['SupportManagerAiKnowledgeJobs.types.rebuild_generation'] = 'בניית אינדקס מחדש';
$lang['SupportManagerAiKnowledgeJobs.types.sync_source'] = 'מקור הסנכרון';
$lang['SupportManagerAiKnowledgeSources.!error.allow_in_replies.valid'] = 'אנא בחרו אם ניתן להשתמש במקור הידע בתשובות.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.required'] = 'אנא אשר כי אתה מוסמך להוסיף את התיעוד הזה לאינדקס.';
$lang['SupportManagerAiKnowledgeSources.!error.authorized.staff'] = 'יש לאשר את ההרשאה על ידי אחד מאנשי הצוות.';
$lang['SupportManagerAiKnowledgeSources.!error.auto_publish.valid'] = 'אנא בחרו אם תוכן מקור הידע דורש בדיקה.';
$lang['SupportManagerAiKnowledgeSources.!error.company_id.exists'] = 'מספר זיהוי החברה אינו תקף.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_lang.exists'] = 'אנא בחר שפה תקפה עבור התיעוד.';
$lang['SupportManagerAiKnowledgeSources.!error.crawl_prefixes.public'] = 'לא ניתן היה לזהות את המארח %1$s ככתובת ציבורית. ניתן לסרוק רק אתרי אינטרנט ציבוריים.';
$lang['SupportManagerAiKnowledgeSources.!error.departments.valid'] = 'אנא בחרו מחלקות תקפות.';
$lang['SupportManagerAiKnowledgeSources.!error.enabled.valid'] = 'אנא בחרו אם מקור הידע מופעל.';
$lang['SupportManagerAiKnowledgeSources.!error.include_subcategories.valid'] = 'אנא בחרו אם ברצונכם לכלול תת-קטגוריות.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.unique'] = 'כבר קיים מקור ידע עבור פריט זה.';
$lang['SupportManagerAiKnowledgeSources.!error.reference_id.valid'] = 'אנא בחר קטגוריה, מאמר או תגובה תקפים עבור מקור ידע זה.';
$lang['SupportManagerAiKnowledgeSources.!error.source_id.exists'] = 'מקור הידע אינו קיים.';
$lang['SupportManagerAiKnowledgeSources.!error.title.empty'] = 'אנא הזן כותרת למקור הידע.';
$lang['SupportManagerAiKnowledgeSources.!error.title.length'] = 'אורך כותרת מקור הידע לא יעלה על 255 תווים.';
$lang['SupportManagerAiKnowledgeSources.!error.type.valid'] = 'אנא בחר סוג מקור ידע תקף.';
$lang['SupportManagerAiKnowledgeSources.statuses.error'] = 'שגיאה';
$lang['SupportManagerAiKnowledgeSources.statuses.pending'] = 'בהמתנה';
$lang['SupportManagerAiKnowledgeSources.statuses.synced'] = 'מסונכרן';
$lang['SupportManagerAiKnowledgeSources.types.external'] = 'תיעוד חיצוני';
$lang['SupportManagerAiKnowledgeSources.types.kb_article'] = 'מאמר במאגר הידע';
$lang['SupportManagerAiKnowledgeSources.types.kb_category'] = 'קטגוריה במאגר הידע';
$lang['SupportManagerAiKnowledgeSources.types.response'] = 'תגובה מוגדרת מראש';
$lang['SupportManagerAiKnowledgeSources.types.response_category'] = 'קטגוריית תגובה מוגדרת מראש';
$lang['SupportManagerAiKnowledgeSources.types.ticket_examples'] = 'דוגמאות לכרטיסים מאושרים';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.count'] = 'ניתן להזין לא יותר מ- %1$s נתיבים שלא נכללים.';
$lang['SupportManagerKnowledgeCrawlScope.!error.exclusions.valid'] = 'הנתיב שהוחרג "%1$s" אינו חוקי. הוא חייב להתחיל ב-/ או ב-* ואינו רשאי להכיל רווחים.';
$lang['SupportManagerKnowledgeCrawlScope.!error.lang.valid'] = 'אנא בחר שפה תקפה עבור התיעוד.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.delay'] = 'הפרש הזמן בין בקשות חייב להיות בין %1$s ל- %2$s שניות, במרווחים של 0.5 שניות.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_depth'] = 'עומק הקישור חייב להיות מספר שלם בטווח שבין %1$s ל- %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_page_kib'] = 'גודל הדף המרבי חייב להיות מספר שלם של KiB, בטווח שבין %1$s ל- %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_pages'] = 'המספר המרבי של העמודים חייב להיות מספר שלם בטווח שבין %1$s ל- %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.max_run_mib'] = 'מגבלת ההורדה לכל סריקה חייבת להיות מספר שלם של MiB, בטווח שבין %1$s ל- %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.recrawl_days'] = 'מרווח הזמן בין סריקות חוזרות חייב להיות מספר שלם של ימים, בטווח שבין %1$s ל- %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_days'] = 'מספר הימים שיש לשמור דפים שלא עודכנו חייב להיות מספר שלם בטווח שבין %1$s ל- %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.stale_recrawl'] = 'יש לשמור דפים שלא עודכנו למשך מספר ימים השווה לפחות למרווח הזמן בין סריקות חוזרות.';
$lang['SupportManagerKnowledgeCrawlScope.!error.limits.timeout'] = 'זמן ההמתנה של הבקשה חייב להיות מספר שלם של שניות, בטווח שבין %1$s ל- %2$s.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.count'] = 'ניתן להזין לא יותר מ- %1$s כתובות URL מותרות.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.empty'] = 'אנא הזן לפחות כתובת URL אחת המותרת.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.query'] = 'כתובת ה-URL המותרת "%1$s" אינה רשאית להכיל מחרוזת שאילתה.';
$lang['SupportManagerKnowledgeCrawlScope.!error.prefixes.valid'] = 'כתובת ה-URL המותרת "%1$s" אינה חוקית: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.count'] = 'לא ניתן לאפשר יותר מ- %1$s פרמטרי שאילתה.';
$lang['SupportManagerKnowledgeCrawlScope.!error.query_params.valid'] = 'פרמטר השאילתה "%1$s" אינו חוקי. יש להשתמש אך ורק באותיות, במספרים ובתווים _, -, [, ].';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.count'] = 'ניתן להזין לא יותר מ- %1$s כתובות URL להתחלה.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.scope'] = 'כתובת ה-URL ההתחלתית "%1$s" אינה נכללת ברשימת כתובות ה-URL המותרות, או שהיא נכללת ברשימת הכתובות המוחרגות.';
$lang['SupportManagerKnowledgeCrawlScope.!error.seeds.valid'] = 'כתובת ה-URL ההתחלתית "%1$s" אינה חוקית: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.count'] = 'ניתן להזין לא יותר מ- %1$s מפות אתר.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.scope'] = 'מפת האתר "%1$s" חייבת להימצא באחד מהאתרים המותרים.';
$lang['SupportManagerKnowledgeCrawlScope.!error.sitemaps.valid'] = 'מפת האתר "%1$s" אינה חוקית: %2$s';
$lang['SupportManagerKnowledgeCrawlScope.!error.tags.length'] = 'אורך תגיות המוצר לא יעלה על 255 תווים.';


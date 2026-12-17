<?php
/**
 * Stripe Payments
 *
 * @package blesta
 * @subpackage blesta.language.ar_xa
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['StripePayments.!error.account_customer_mismatch'] = 'هذا الحساب المصرفي غير مرتبط بحسابك ولا يمكن استخدامه.';
$lang['StripePayments.!error.ach.invalid_account'] = 'لم يتم العثور على الحساب المصرفي لهذا العميل.';
$lang['StripePayments.!error.ach.unverified'] = 'تعذر التحقق من الحساب المصرفي. يرجى التأكد من مبالغ الإيداع ومحاولة الإجراء مرة أخرى.';
$lang['StripePayments.!error.auth'] = 'تعذر على البوابة المصادقة.';
$lang['StripePayments.!error.bank_account_unverified'] = 'تحتاج إلى التحقق من حسابك المصرفي قبل أن تتمكن من استخدامه لإجراء عملية دفع.';
$lang['StripePayments.!error.india_mandate_max_amount.format'] = 'يرجى إدخال مبلغ صحيح كحد أقصى للرسوم المتكررة.';
$lang['StripePayments.!error.invalid_request_error'] = 'قامت بوابة الدفع بإرجاع خطأ عند معالجة الطلب.';
$lang['StripePayments.!error.oauth.account_check_failed'] = 'تعذر التحقق من الحساب الذي تنتمي إليه مفاتيح واجهة برمجة التطبيقات (API) الخاصة بك، لذا لم يطرأ أي تغيير. يرجى المحاولة مرة أخرى.';
$lang['StripePayments.!error.oauth.account_mismatch'] = 'هذا ليس حساب Stripe الذي تستخدمه مفاتيح واجهة برمجة التطبيقات (API) الخاصة بك، لذا لم يتغير شيء. للانتقال إليه، اختر «استخدام حساب آخر».';
$lang['StripePayments.!error.oauth.convert_no_key'] = 'لا توجد مفاتيح API يمكن التبديل منها، لذا لم يتغير شيء. استخدم ميزة «الاتصال بـ Stripe» بدلاً من ذلك.';
$lang['StripePayments.!error.oauth.extras_invalid'] = 'لم يتم التعرف على الطلب. أعد تحميل الصفحة وحاول مرة أخرى.';
$lang['StripePayments.!error.oauth.key_unrecognized'] = 'لا يمكن تغيير هذا المفتاح في مكانه، لذا لم يتغير شيء. اختر «استخدام حساب آخر» بدلاً من ذلك.';
$lang['StripePayments.!error.oauth.keys_stored'] = 'تستخدم هذه البوابة مفاتيح API، لذا لم يتغير شيء. اختر «التحول إلى Stripe Connect» أو «استخدام حساب آخر».';
$lang['StripePayments.!error.oauth.mode_mismatch'] = 'هذا التفويض لا يتطابق مع وضع مفاتيح API الخاصة بك (الإنتاج أو الاختبار)، لذا لم يطرأ أي تغيير.';
$lang['StripePayments.!error.payment_method_microdeposit_failed'] = 'لم نتمكن من إرسال الإيداعات إلى هذا الحساب المصرفي. يرجى التحقق من تفاصيل الحساب ومحاولة الإرسال مرة أخرى.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_attempts_exceeded'] = 'لقد تجاوزت العدد المسموح به من محاولات التحقق. يرجى حذف حساب الدفع هذا وإضافته مرة أخرى.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_timeout'] = 'لم يتم التحقق من هذا الحساب المصرفي خلال الفترة المسموح بها. يرجى حذف حساب الدفع هذا وإضافته مرة أخرى.';
$lang['StripePayments.!error.publishable_key.empty'] = 'الرجاء إدخال مفتاح قابل للنشر.';
$lang['StripePayments.!error.secret_key.empty'] = 'الرجاء إدخال المفتاح السري.';
$lang['StripePayments.!error.secret_key.valid'] = 'غير قادر على الاتصال بواجهة برمجة تطبيقات Stripe باستخدام المفتاح السري المحدد.';
$lang['StripePayments.!error.setup_intent_missing'] = 'تعذر العثور على تأكيد الحساب المصرفي. يرجى حذف حساب الدفع هذا وإضافته مرة أخرى.';
$lang['StripePayments.!error.verification_incomplete'] = 'تعذر التحقق من صحة هذا الحساب المصرفي. يرجى مراجعة التفاصيل التي أدخلتها ومحاولة الإدخال مرة أخرى.';
$lang['StripePayments.ach_form.collect_button'] = 'ربط حساب مصرفي';
$lang['StripePayments.ach_form.collect_cancelled'] = 'لم يتم ربط أي حساب مصرفي. يرجى المحاولة مرة أخرى.';
$lang['StripePayments.ach_form.collect_notice'] = 'اربط حسابك المصرفي لتفويض عمليات الدفع. يمكنك تسجيل الدخول إلى حسابك المصرفي للربط فورًا، أو إدخال رقم الحساب ورقم التحويل يدويًّا.';
$lang['StripePayments.ach_form.collect_requirements'] = 'أدخل اسمك وعنوان الفواتير أعلاه لربط حساب مصرفي.';
$lang['StripePayments.ach_form.confirm_failed'] = 'تعذر المصادقة على هذا الحساب المصرفي. يرجى محاولة ربطه مرة أخرى.';
$lang['StripePayments.ach_form.current_account'] = 'الحساب المصرفي الحالي: %1$s وينتهي بـ %2$s';
$lang['StripePayments.ach_form.field_account_number'] = 'رقم الحساب';
$lang['StripePayments.ach_form.field_first_deposit'] = 'الإيداع الأول';
$lang['StripePayments.ach_form.field_holder_type'] = 'نوع الحامل';
$lang['StripePayments.ach_form.field_holder_type_company'] = 'الشركة';
$lang['StripePayments.ach_form.field_holder_type_individual'] = 'فردي';
$lang['StripePayments.ach_form.field_routing_number'] = 'رقم التوجيه';
$lang['StripePayments.ach_form.field_second_deposit'] = 'الإيداع الثاني';
$lang['StripePayments.ach_form.field_type'] = 'نوع الحساب';
$lang['StripePayments.ach_form.legacy_notice'] = 'تم حفظ هذا الحساب المصرفي باستخدام طريقة ربط قديمة لم تعد مدعومة. يرجى ربط حسابك المصرفي مرة أخرى لمواصلة الدفع من خلاله.';
$lang['StripePayments.ach_form.mandate_accept'] = '"قبول ومتابعة"';
$lang['StripePayments.ach_form.mandate_authorization'] = 'بالنقر على «قبول ومتابعة»، فإنك تفوض موقع %1$s بخصم أي مبلغ مستحق من الحساب المصرفي المحدد أعلاه، وذلك مقابل الرسوم الناشئة عن استخدامك لخدمات موقع %1$s و/أو شراء منتجات من موقع %1$s ، وفقًا لشروط موقع %1$s ، إلى أن يتم إلغاء هذا التفويض. يمكنك تعديل هذا التفويض أو إلغاؤه في أي وقت عن طريق إرسال إشعار إلى %1$s قبل 30 (ثلاثين) يومًا.';
$lang['StripePayments.ach_form.mandate_future_usage'] = 'إذا كنت تستخدم خدمات %1$s أو تشتري منتجات إضافية بشكل دوري وفقًا لشروط %1$s ، فإنك تفوض %1$s بالخصم من حسابك المصرفي بشكل دوري. لن يتم الخصم من المدفوعات التي تقع خارج نطاق عمليات الخصم المنتظمة المصرح بها أعلاه إلا بعد الحصول على تفويض منك.';
$lang['StripePayments.ach_form.not_collected'] = 'يرجى ربط حسابك المصرفي والموافقة على التفويض قبل المتابعة.';
$lang['StripePayments.ach_form.pending_microdeposits'] = 'تم ربط حسابك المصرفي. سنقوم بإرسال مبلغ صغير إليه في غضون يوم إلى يومين عمل، وسيتعين عليك تأكيد استلامه قبل أن يصبح الحساب جاهزًا للاستخدام.';
$lang['StripePayments.ach_form.replace_button'] = 'استخدم حسابًا مصرفيًا آخر';
$lang['StripePayments.ach_form.verification_notice'] = 'لم يتم التحقق من صحة الحساب المصرفي المسجل حاليًا. سيؤدي إدخال تفاصيل الحساب المصرفي الجديد أدناه إلى استبداله.';
$lang['StripePayments.ach_form.verified'] = 'تم ربط حسابك المصرفي والتحقق منه.';
$lang['StripePayments.ach_form.working'] = 'يرجى الانتظار...';
$lang['StripePayments.ach_verification_form.amounts_notice'] = 'إذا أظهر حسابك المصرفي إيداعين صغيرين بدلاً من رمز التحقق، فاترك الحقل أعلاه فارغًا وأدخل مبالغ الإيداع بالسنتات أدناه.';
$lang['StripePayments.ach_verification_form.field_descriptor_code'] = 'رمز التحقق';
$lang['StripePayments.ach_verification_form.field_first_deposit'] = 'الإيداع الأول';
$lang['StripePayments.ach_verification_form.field_second_deposit'] = 'الإيداع الثاني';
$lang['StripePayments.ach_verification_form.notice'] = 'لقد أرسلنا مبلغًا صغيرًا إلى حسابك المصرفي. أدخل الرمز المكون من 6 أرقام الموجود في كشف حسابك المصرفي للتحقق من الحساب.';
$lang['StripePayments.ach_verification_form.placeholder_descriptor_code'] = 'SM11AA';
$lang['StripePayments.ach_verification_form.tooltip_descriptor_code'] = 'يبدأ هذا الرمز المكون من 6 أحرف بـ «SM» ويظهر في وصف إيداع بقيمة 0.01 دولار في كشف حسابك.';
$lang['StripePayments.charge_description'] = 'الشحن مقابل %1$s';
$lang['StripePayments.charge_description_default'] = 'فرض رسوم على المبلغ المحدد';
$lang['StripePayments.description'] = 'يستخدم عناصر Stripe Elements وواجهة برمجة تطبيقات طلبات الدفع للتعامل تلقائيًا مع 3D Secure وSCA لإرسال بطاقات الائتمان مباشرةً من خلال Stripe';
$lang['StripePayments.heading_legacy_ach_accounts'] = 'الحسابات المصرفية القديمة';
$lang['StripePayments.heading_migrate_accounts'] = 'ترحيل حسابات الدفع القديمة';
$lang['StripePayments.india_mandate_max_amount'] = 'الحد الأقصى لمبلغ الرسوم المتكررة (الهند)';
$lang['StripePayments.india_mandate_max_amount_note'] = 'مطلوب لتمكين عمليات السحب المتكررة التلقائية للبطاقات الصادرة في الهند. هذا هو الحد الأقصى للمبلغ الذي يمكن خصمه من هذه البطاقة في أي معاملة دفع مستقبلية تتم خارج الجلسة، بالعملة التي تتم معالجتها. اترك الحقل فارغًا للسماح بحفظ البطاقات الهندية دون التسجيل في خدمة السحب المتكرر التلقائي.';
$lang['StripePayments.migrate_accounts'] = 'ترحيل الحسابات';
$lang['StripePayments.name'] = 'Stripe Payments';
$lang['StripePayments.oauth.api_keys'] = 'استخدام مفاتيح واجهة برمجة التطبيقات (API)';
$lang['StripePayments.oauth.badge_live'] = 'بث مباشر';
$lang['StripePayments.oauth.badge_test'] = 'اختبار';
$lang['StripePayments.oauth.connect'] = 'التواصل مع Stripe';
$lang['StripePayments.oauth.connect_test'] = 'قم بالإعداد في وضع الحماية/الاختبار بدلاً من ذلك';
$lang['StripePayments.oauth.connect_text'] = 'اربط حسابك على Stripe لبدء قبول المدفوعات. تتم إدارة بيانات اعتمادك تلقائيًا، لذا لا توجد مفاتيح API تحتاج إلى نسخها أو تغييرها.';
$lang['StripePayments.oauth.connected'] = 'مرتبط بحساب Stripe %1$s';
$lang['StripePayments.oauth.convert'] = 'التحول إلى Stripe Connect';
$lang['StripePayments.oauth.convert_restricted'] = 'لا يمكن تحويل المفاتيح المقيدة إلى Stripe Connect مباشرةً.';
$lang['StripePayments.oauth.convert_text'] = 'انتقل إلى Stripe Connect لتتوقف عن إدارة المفاتيح. سيتم الاحتفاظ بحسابك وطرق الدفع المحفوظة.';
$lang['StripePayments.oauth.disconnect'] = 'قطع الاتصال';
$lang['StripePayments.oauth.modal_cancel'] = 'إلغاء';
$lang['StripePayments.oauth.modal_disconnect_text'] = 'يؤدي هذا الإجراء إلى إلغاء صلاحية وصول Blesta إلى حسابك على Stripe وترك بوابة الدفع دون تهيئة، وبالتالي لن يمكن معالجة أي مدفوعات أخرى حتى يتم إعادة تهيئتها. ستبقى طرق الدفع المحفوظة لعملائك في حسابك على Stripe وستعمل مرة أخرى إذا قمت بإعادة الاتصال بنفس الحساب.';
$lang['StripePayments.oauth.modal_disconnect_title'] = 'فصل الحساب عن Stripe';
$lang['StripePayments.oauth.modal_reconnect_count'] = '%1$s طرق الدفع المحفوظة لا تعمل إلا مع الحساب الحالي.';
$lang['StripePayments.oauth.modal_reconnect_count_one'] = 'طريقة الدفع المحفوظة الوحيدة تعمل فقط مع الحساب الحالي.';
$lang['StripePayments.oauth.modal_reconnect_submit'] = 'تابع إلى Stripe';
$lang['StripePayments.oauth.modal_reconnect_test'] = 'استخدام وضع الاختبار';
$lang['StripePayments.oauth.modal_reconnect_text'] = 'اختر حسابًا على Stripe. سيستمر الاتصال الحالي في العمل حتى تنتهي.';
$lang['StripePayments.oauth.modal_reconnect_title'] = 'إعادة الاتصال بـ Stripe';
$lang['StripePayments.oauth.modal_replace_count'] = '%1$s ستتوقف طرق الدفع المحفوظة عن العمل.';
$lang['StripePayments.oauth.modal_replace_count_one'] = 'ستتوقف طريقة الدفع المحفوظة الوحيدة عن العمل.';
$lang['StripePayments.oauth.modal_replace_submit'] = 'تابع إلى Stripe';
$lang['StripePayments.oauth.modal_replace_text'] = 'سيتم استبدال مفاتيح واجهة برمجة التطبيقات (API) الخاصة بك بالمفاتيح الخاصة بالحساب الذي تقوم بتفويضه. أما طرق الدفع المحفوظة فستبقى مرتبطة بالحساب الحالي ولن تعمل مع الحساب الجديد.';
$lang['StripePayments.oauth.modal_replace_title'] = 'استخدم حساب Stripe آخر';
$lang['StripePayments.oauth.pending'] = 'يجري حالياً إجراء عملية تفويض عبر Stripe.';
$lang['StripePayments.oauth.pending_cancel'] = 'إلغاء';
$lang['StripePayments.oauth.pending_connected'] = 'يجري حالياً إجراء عملية تفويض عبر Stripe. وسيستمر الاتصال الحالي في العمل حتى اكتمال العملية.';
$lang['StripePayments.oauth.reconnect'] = 'إعادة الاتصال';
$lang['StripePayments.oauth.recovery'] = 'تم قطع الاتصال بـ Stripe. انقر على «الاتصال بـ Stripe» لإكمال الإعداد. ستؤدي إعادة الاتصال بنفس حساب Stripe إلى استعادة طرق الدفع المحفوظة لعملائك.';
$lang['StripePayments.oauth.replace'] = 'استخدم حسابًا آخر';
$lang['StripePayments.oauth.revocation_pending'] = 'تعذر فصل حساب Stripe الذي تم ربطه سابقًا %1$s. يرجى إعادة المحاولة، أو إزالته من لوحة تحكم Stripe الخاصة بك.';
$lang['StripePayments.oauth.revocation_retry'] = 'إعادة المحاولة';
$lang['StripePayments.oauth.use_api_keys'] = 'استخدم مفاتيح واجهة برمجة التطبيقات (API) بدلاً من ذلك';
$lang['StripePayments.publishable_key'] = 'مفتاح API القابل للنشر';
$lang['StripePayments.request_three_d_secure'] = 'تدفق المصادقة الآمنة ثلاثية الأبعاد';
$lang['StripePayments.request_three_d_secure_automatic'] = 'السماح ل Stripe بتحديد موعد تقديم تحدي 3D Secure';
$lang['StripePayments.request_three_d_secure_challenge'] = 'تقديم تحدي 3D Secure كلما قام العميل بحفظ طريقة دفع أو معالجة طريقة دفع (مخزنة أو غير مخزنة)';
$lang['StripePayments.request_three_d_secure_frictionless'] = 'تقديم تحدي 3D Secure كلما قام العميل بحفظ طريقة دفع أو معالجة طريقة دفع غير مخزنة';
$lang['StripePayments.request_three_d_secure_note'] = 'إذا كنت من مستخدمي Stripe في الهند، فقبل حفظ بطاقة جديدة باستخدام Stripe، يجب عليك دائمًا إجراء مصادقة ثلاثية الأبعاد (3DS).';
$lang['StripePayments.secret_key'] = 'المفتاح السري لواجهة برمجة التطبيقات';
$lang['StripePayments.text_accounts_remaining'] = 'الحسابات المتبقية: %1$s';
$lang['StripePayments.text_legacy_ach_accounts'] = 'يستمر خصم المبالغ من هذه الحسابات كالمعتاد ولا تتطلب أي إجراء فوري. ولا يمكن تحويلها تلقائيًا لأن Stripe لا تسمح بإعادة حفظ الحساب المصرفي المسجل نيابة عن العميل. لنقل العميل إلى نظام التكامل الحالي، اطلب منه حذف الحساب المصرفي وإضافته مرة أخرى.';
$lang['StripePayments.text_migrate_accounts'] = 'يمكنك ترحيل حسابات الدفع المخزنة خارج الموقع بواسطة بوابة Stripe القديمة تلقائيًا إلى بوابة Stripe Payments هذه. يجب ترحيل الحسابات غير المخزنة خارج الموقع عن طريق إنشاء حسابات دفع جديدة يدويًا. من أجل منع المهلات، ستتم عمليات الترحيل على دفعات %1$s. قم بتشغيل هذا عدة مرات حسب الحاجة لترحيل جميع حسابات الدفع.';
$lang['StripePayments.tooltip_india_mandate_max_amount'] = 'وفقًا للوائح البنك المركزي الهندي (RBI)، فإن الرسوم المتكررة (خارج أوقات العمل) المفروضة على البطاقات الهندية والتي تتجاوز هذا المبلغ ستتطلب من العميل المصادقة على الدفع بشكل منفصل.';
$lang['StripePayments.tooltip_publishable_key'] = 'مفتاح API القابل للنشر خاص بالوضع المباشر أو الاختباري. تأكد من أنك تستخدم المفتاح الصحيح.';
$lang['StripePayments.tooltip_secret_key'] = 'المفتاح السري لواجهة برمجة التطبيقات خاص بالوضع المباشر أو الاختباري. تأكد من أنك تستخدم المفتاح الصحيح.';
$lang['StripePayments.warning_legacy_ach_accounts'] = '%1$s لا تزال الحسابات المصرفية مخزنة باستخدام آلية تكامل أوقفت Stripe دعمها.';
$lang['StripePayments.warning_migrate_accounts'] = 'لا تقم بإلغاء تثبيت بوابة Stripe القديمة حتى تنتهي من استخدام أداة الترحيل هذه. سيؤدي القيام بذلك إلى عدم إمكانية الوصول إلى الأداة.';
$lang['StripePayments.webhook'] = 'خطاف الويب الشريطي';
$lang['StripePayments.webhook_note'] = 'يوصى بتهيئة عنوان url التالي كخطاف ويب لأحداث "payment_intent" و"الشحن" في حساب Stripe الخاص بك.';


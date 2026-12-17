<?php
/**
 * Stripe Payments
 *
 * @package blesta
 * @subpackage blesta.language.tr_tr
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['StripePayments.!error.account_customer_mismatch'] = 'Bu banka hesabı, hesabınızla ilişkili değildir ve kullanılamaz.';
$lang['StripePayments.!error.ach.invalid_account'] = 'Bu müşteriye ait banka hesabı bulunamadı.';
$lang['StripePayments.!error.ach.unverified'] = 'Banka hesabı doğrulanamadı. Lütfen para yatırma tutarlarını kontrol edip tekrar deneyin.';
$lang['StripePayments.!error.auth'] = 'Ağ geçidi kimlik doğrulaması yapamadı.';
$lang['StripePayments.!error.bank_account_unverified'] = 'Bir ödeme yapmak için kullanmadan önce banka hesabınızı doğrulamanız gerekir.';
$lang['StripePayments.!error.india_mandate_max_amount.format'] = 'Lütfen maksimum tekrarlanan ödeme tutarı için geçerli bir tutar girin.';
$lang['StripePayments.!error.invalid_request_error'] = 'Ödeme ağ geçidi, isteği işlerken bir hata döndürdü.';
$lang['StripePayments.!error.oauth.account_check_failed'] = 'API anahtarlarınızın ait olduğu hesap doğrulanamadı, bu nedenle herhangi bir değişiklik yapılmadı. Lütfen tekrar deneyin.';
$lang['StripePayments.!error.oauth.account_mismatch'] = 'Bu, API anahtarlarınızın kullandığı Stripe hesabı değil; dolayısıyla hiçbir değişiklik olmadı. Bu hesaba geçmek için “Farklı Bir Hesap Kullan” seçeneğini seçin.';
$lang['StripePayments.!error.oauth.convert_no_key'] = 'Geçiş yapılacak bir API anahtarı bulunmadığından, herhangi bir değişiklik olmadı. Bunun yerine “Stripe ile Bağlan” seçeneğini kullanın.';
$lang['StripePayments.!error.oauth.extras_invalid'] = 'İstek tanınmadı. Sayfayı yeniden yükleyin ve tekrar deneyin.';
$lang['StripePayments.!error.oauth.key_unrecognized'] = 'Bu anahtar yerinde değiştirilemediğinden, hiçbir değişiklik olmadı. Bunun yerine “Farklı Bir Hesap Kullan” seçeneğini seçin.';
$lang['StripePayments.!error.oauth.keys_stored'] = 'Bu ağ geçidi API anahtarlarını kullanır, bu nedenle herhangi bir değişiklik olmamıştır. “Stripe Connect’e Geç” veya “Farklı Bir Hesap Kullan” seçeneklerinden birini seçin.';
$lang['StripePayments.!error.oauth.mode_mismatch'] = 'Bu yetkilendirme, API anahtarlarınızın moduyla (canlı veya test) uyuşmadığından, herhangi bir değişiklik olmadı.';
$lang['StripePayments.!error.payment_method_microdeposit_failed'] = 'Bu banka hesabına para yatıramadık. Lütfen hesap bilgilerini kontrol edip tekrar deneyin.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_attempts_exceeded'] = 'İzin verilen doğrulama deneme sayısını aştınız. Lütfen bu ödeme hesabını silip yeniden ekleyin.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_timeout'] = 'Bu banka hesabı, izin verilen süre içinde doğrulanmadı. Lütfen bu ödeme hesabını kaldırıp yeniden ekleyin.';
$lang['StripePayments.!error.publishable_key.empty'] = 'Lütfen bir Yayınlanabilir Anahtar girin.';
$lang['StripePayments.!error.secret_key.empty'] = 'Lütfen bir Gizli Anahtar girin.';
$lang['StripePayments.!error.secret_key.valid'] = 'Verilen Gizli Anahtar kullanılarak Stripe API\'sine bağlanılamıyor.';
$lang['StripePayments.!error.setup_intent_missing'] = 'Banka hesabı doğrulaması bulunamadı. Lütfen bu ödeme hesabını silip yeniden ekleyin.';
$lang['StripePayments.!error.verification_incomplete'] = 'Bu banka hesabı doğrulanamadı. Lütfen girdiğiniz bilgileri kontrol edin ve tekrar deneyin.';
$lang['StripePayments.ach_form.collect_button'] = 'Banka Hesabını Bağla';
$lang['StripePayments.ach_form.collect_cancelled'] = 'Hiçbir banka hesabı bağlanmadı. Lütfen tekrar deneyin.';
$lang['StripePayments.ach_form.collect_notice'] = 'Ödemeleri onaylamak için banka hesabınızı bağlayın. Banka hesabınıza giriş yaparak anında bağlanabilir veya hesap numaranızı ve banka kodunuzu manuel olarak girebilirsiniz.';
$lang['StripePayments.ach_form.collect_requirements'] = 'Bir banka hesabı bağlamak için yukarıya adınızı ve fatura adresinizi girin.';
$lang['StripePayments.ach_form.confirm_failed'] = 'Bu banka hesabı onaylanamadı. Lütfen hesabı tekrar bağlamayı deneyin.';
$lang['StripePayments.ach_form.current_account'] = 'Mevcut banka hesabı: %1$s, sonu %2$s';
$lang['StripePayments.ach_form.field_account_number'] = 'Hesap Numarası';
$lang['StripePayments.ach_form.field_first_deposit'] = 'İlk Para Yatırma';
$lang['StripePayments.ach_form.field_holder_type'] = 'Tutucu Tipi';
$lang['StripePayments.ach_form.field_holder_type_company'] = 'Şirket';
$lang['StripePayments.ach_form.field_holder_type_individual'] = 'Bireysel';
$lang['StripePayments.ach_form.field_routing_number'] = 'Yönlendirme Numarası';
$lang['StripePayments.ach_form.field_second_deposit'] = 'İkinci Para Yatırma';
$lang['StripePayments.ach_form.field_type'] = 'Hesap Türü';
$lang['StripePayments.ach_form.legacy_notice'] = 'Bu banka hesabı, artık desteklenmeyen eski bir entegrasyon kullanılarak kaydedilmiştir. Bu hesapla ödeme yapmaya devam etmek için lütfen banka hesabınızı yeniden bağlayın.';
$lang['StripePayments.ach_form.mandate_accept'] = 'Kabul Et ve Devam Et';
$lang['StripePayments.ach_form.mandate_authorization'] = '“Kabul Et ve Devam Et” seçeneğine tıklayarak, %1$s adresine, %1$s web sitesinde belirtilen şartlar uyarınca, %1$s hizmetlerini kullanımınız ve/veya %1$s adresinden ürün satın alımınız nedeniyle ortaya çıkan borç tutarlarını, bu yetki iptal edilene kadar yukarıda belirtilen banka hesabından tahsil etme yetkisi vermiş olursunuz. Bu yetkiyi, %1$s adresine 30 (otuz) gün önceden bildirimde bulunarak istediğiniz zaman değiştirebilir veya iptal edebilirsiniz.';
$lang['StripePayments.ach_form.mandate_future_usage'] = 'Eğer %1$s hizmetlerini kullanırsanız veya %1$s şartları uyarınca periyodik olarak ek ürünler satın alırsanız, %1$s\'e banka hesabınızı periyodik olarak borçlandırması için yetki vermiş olursunuz. Yukarıda izin verilen düzenli borçlandırmaların dışında kalan ödemeler, ancak sizin onayınız alındıktan sonra borçlandırılacaktır.';
$lang['StripePayments.ach_form.not_collected'] = 'Devam etmeden önce lütfen banka hesabınızı bağlayın ve yetkilendirmeyi kabul edin.';
$lang['StripePayments.ach_form.pending_microdeposits'] = 'Banka hesabınız bağlandı. 1-2 iş günü içinde bu hesaba küçük bir para yatırımı göndereceğiz; hesabı kullanmaya başlayabilmeniz için bu yatırımı onaylamanız gerekecektir.';
$lang['StripePayments.ach_form.replace_button'] = 'Farklı bir banka hesabı kullanın';
$lang['StripePayments.ach_form.verification_notice'] = 'Kayıtlı olan banka hesabı henüz doğrulanmamıştır. Aşağıya yeni banka hesabı bilgilerini girdiğinizde mevcut hesap bilgilerinin yerine bu bilgiler geçerli olacaktır.';
$lang['StripePayments.ach_form.verified'] = 'Banka hesabınız bağlandı ve doğrulandı.';
$lang['StripePayments.ach_form.working'] = 'Lütfen bekleyin...';
$lang['StripePayments.ach_verification_form.amounts_notice'] = 'Bankanız doğrulama kodu yerine iki küçük para yatırma işlemi gösteriyorsa, yukarıdaki alanı boş bırakın ve para yatırma tutarlarını aşağıya sent cinsinden girin.';
$lang['StripePayments.ach_verification_form.field_descriptor_code'] = 'Doğrulama Kodu';
$lang['StripePayments.ach_verification_form.field_first_deposit'] = 'İlk Para Yatırma';
$lang['StripePayments.ach_verification_form.field_second_deposit'] = 'İkinci Para Yatırma';
$lang['StripePayments.ach_verification_form.notice'] = 'Banka hesabınıza küçük bir tutarda para yatırdık. Hesabı doğrulamak için banka ekstrenizdeki 6 haneli kodu girin.';
$lang['StripePayments.ach_verification_form.placeholder_descriptor_code'] = 'SM11AA';
$lang['StripePayments.ach_verification_form.tooltip_descriptor_code'] = 'Bu 6 karakterlik kod, SM harfleriyle başlar ve hesap özetinizde 0,01 dolarlık bir para yatırma işleminin açıklamasında yer alır.';
$lang['StripePayments.charge_description'] = 'Ücret %1$s için';
$lang['StripePayments.charge_description_default'] = 'Belirtilen miktar için ücretlendirme';
$lang['StripePayments.description'] = 'Kredi kartlarını doğrudan Stripe üzerinden göndermek üzere 3D Secure ve SCA\'yı otomatik olarak işlemek için Stripe Elements ve Payment Request API kullanır';
$lang['StripePayments.heading_legacy_ach_accounts'] = 'Eski Banka Hesapları';
$lang['StripePayments.heading_migrate_accounts'] = 'Eski Ödeme Hesaplarını Taşıma';
$lang['StripePayments.india_mandate_max_amount'] = 'Maksimum Tekrarlayan Ödeme Tutarı (Hindistan)';
$lang['StripePayments.india_mandate_max_amount_note'] = 'Hindistan’da düzenlenmiş kartlar için otomatik tekrarlanan ödemeleri etkinleştirmek için gereklidir. Bu, işleme alınan para biriminde, gelecekte yapılacak herhangi bir oturum dışı ödeme işleminde bu tür bir karttan tahsil edilebilecek azami tutardır. Hindistan kartlarının otomatik tekrarlanan ödemeler için kayıt yapılmaksızın kaydedilebilmesini sağlamak için bu alanı boş bırakın.';
$lang['StripePayments.migrate_accounts'] = 'Hesapları Taşıma';
$lang['StripePayments.name'] = 'Stripe Payments';
$lang['StripePayments.oauth.api_keys'] = 'API anahtarlarının kullanılması';
$lang['StripePayments.oauth.badge_live'] = 'Canlı';
$lang['StripePayments.oauth.badge_test'] = 'Test';
$lang['StripePayments.oauth.connect'] = 'Stripe ile bağlantı kurun';
$lang['StripePayments.oauth.connect_test'] = 'Bunun yerine sanal ortam/test modunda kurun';
$lang['StripePayments.oauth.connect_text'] = 'Ödeme almaya başlamak için Stripe hesabınızı bağlayın. Kimlik bilgileriniz otomatik olarak yönetilir; bu nedenle kopyalamanız veya değiştirmeniz gereken herhangi bir API anahtarı yoktur.';
$lang['StripePayments.oauth.connected'] = 'Stripe hesabına bağlı %1$s';
$lang['StripePayments.oauth.convert'] = 'Stripe Connect’e geçin';
$lang['StripePayments.oauth.convert_restricted'] = 'Kısıtlanmış anahtarlar, mevcut durumdan Stripe Connect’e geçirilemez.';
$lang['StripePayments.oauth.convert_text'] = 'Anahtarları yönetmekten kurtulmak için Stripe Connect’e geçin. Hesabınız ve kaydedilmiş ödeme yöntemleriniz korunur.';
$lang['StripePayments.oauth.disconnect'] = 'Bağlantıyı kes';
$lang['StripePayments.oauth.modal_cancel'] = 'İptal et';
$lang['StripePayments.oauth.modal_disconnect_text'] = 'Bu işlem, Blesta\'nın Stripe hesabınıza erişimini iptal eder ve ödeme ağ geçidini yapılandırılmamış halde bırakır; dolayısıyla, yeniden yapılandırılana kadar başka hiçbir ödeme işleme alınamaz. Müşterilerinizin kaydedilmiş ödeme yöntemleri Stripe hesabınızda kalır ve aynı hesaba yeniden bağlandığınızda tekrar kullanılabilir hale gelir.';
$lang['StripePayments.oauth.modal_disconnect_title'] = 'Stripe bağlantısını kes';
$lang['StripePayments.oauth.modal_reconnect_count'] = '%1$s Kaydedilmiş ödeme yöntemleri yalnızca mevcut hesapla kullanılabilir.';
$lang['StripePayments.oauth.modal_reconnect_count_one'] = 'Kaydedilmiş tek bir ödeme yöntemi yalnızca mevcut hesapla kullanılabilir.';
$lang['StripePayments.oauth.modal_reconnect_submit'] = 'Stripe\'a devam et';
$lang['StripePayments.oauth.modal_reconnect_test'] = 'Test modunu kullan';
$lang['StripePayments.oauth.modal_reconnect_text'] = 'Stripe\'da bir hesap seçin. İşlemi tamamlayana kadar mevcut bağlantı aktif kalır.';
$lang['StripePayments.oauth.modal_reconnect_title'] = 'Stripe ile yeniden bağlantı kur';
$lang['StripePayments.oauth.modal_replace_count'] = '%1$s Kaydedilmiş ödeme yöntemleri artık çalışmayacaktır.';
$lang['StripePayments.oauth.modal_replace_count_one'] = 'Kaydedilmiş 1 ödeme yöntemi artık çalışmayacaktır.';
$lang['StripePayments.oauth.modal_replace_submit'] = 'Stripe\'a devam et';
$lang['StripePayments.oauth.modal_replace_text'] = 'API anahtarlarınız, yetkilendirdiğiniz hesapla değiştirilir. Kaydedilmiş ödeme yöntemleri mevcut hesapta kalır ve yeni hesapta kullanılamaz.';
$lang['StripePayments.oauth.modal_replace_title'] = 'Farklı bir Stripe hesabı kullanın';
$lang['StripePayments.oauth.pending'] = 'Stripe yetkilendirme işlemi devam ediyor.';
$lang['StripePayments.oauth.pending_cancel'] = 'İptal et';
$lang['StripePayments.oauth.pending_connected'] = 'Bir Stripe yetkilendirme işlemi devam ediyor. İşlem tamamlanana kadar mevcut bağlantı çalışmaya devam eder.';
$lang['StripePayments.oauth.reconnect'] = 'Yeniden bağlan';
$lang['StripePayments.oauth.recovery'] = 'Stripe bağlantısı kesildi. Kurulumu tamamlamak için “Stripe ile Bağlan” seçeneğine tıklayın. Aynı Stripe hesabına yeniden bağlandığınızda, müşterilerinizin kaydedilmiş ödeme yöntemleri geri yüklenecektir.';
$lang['StripePayments.oauth.replace'] = 'Farklı Bir Hesap Kullanın';
$lang['StripePayments.oauth.revocation_pending'] = 'Daha önce bağlanmış olan Stripe hesabı %1$s bağlantısı kesilemedi. Lütfen tekrar deneyin veya Stripe kontrol panelinizden bu hesabı kaldırın.';
$lang['StripePayments.oauth.revocation_retry'] = 'Tekrar dene';
$lang['StripePayments.oauth.use_api_keys'] = 'Bunun yerine API anahtarlarını kullanın';
$lang['StripePayments.publishable_key'] = 'API Yayınlanabilir Anahtar';
$lang['StripePayments.request_three_d_secure'] = '3D Secure Kimlik Doğrulama Akışı';
$lang['StripePayments.request_three_d_secure_automatic'] = 'Stripe\'ın bir 3D Secure sorgusunun ne zaman sunulacağını belirlemesine izin verin';
$lang['StripePayments.request_three_d_secure_challenge'] = 'Bir müşteri bir ödeme yöntemini kaydettiğinde veya bir ödeme yöntemini işlediğinde (depolanmış veya depolanmamış) 3D Secure meydan okumasını sunun';
$lang['StripePayments.request_three_d_secure_frictionless'] = 'Bir müşteri bir ödeme yöntemini kaydettiğinde veya kaydedilmemiş bir ödeme yöntemini işlediğinde 3D Secure zorluğu sunma';
$lang['StripePayments.request_three_d_secure_note'] = 'Hindistan\'da bulunan bir Stripe kullanıcısıysanız, Stripe ile yeni bir kart kaydetmeden önce her zaman 3D Secure (3DS) kimlik doğrulaması gerçekleştirmelisiniz.';
$lang['StripePayments.secret_key'] = 'API Gizli Anahtarı';
$lang['StripePayments.text_accounts_remaining'] = 'Kalan Hesaplar: %1$s';
$lang['StripePayments.text_legacy_ach_accounts'] = 'Bu hesaplardan normal şekilde ücret tahsil edilmeye devam edilmektedir ve acil bir işlem yapılması gerekmemektedir. Stripe, kaydedilmiş bir banka hesabının müşteri adına yeniden kaydedilmesine izin vermediğinden, bu hesaplar otomatik olarak dönüştürülemez. Bir müşteriyi mevcut entegrasyona geçirmek için, müşteriden banka hesabını silip yeniden eklemesini isteyin.';
$lang['StripePayments.text_migrate_accounts'] = 'Eski Stripe ağ geçidi tarafından site dışında depolanan ödeme hesaplarını otomatik olarak bu Stripe Payments ağ geçidine taşıyabilirsiniz. Site dışında saklanmayan hesaplar, manuel olarak yeni ödeme hesapları oluşturularak taşınmalıdır. Zaman aşımlarını önlemek için geçişler %1$s\'lik gruplar halinde yapılacaktır. Tüm ödeme hesaplarını geçirmek için bunu gerektiği kadar çalıştırın.';
$lang['StripePayments.tooltip_india_mandate_max_amount'] = 'RBI düzenlemelerine göre, bu tutarın üzerindeki Hint kartlarına yapılan tekrarlayan (seans dışı) işlemlerde, müşterinin ödemeyi ayrı olarak onaylaması gerekecektir.';
$lang['StripePayments.tooltip_publishable_key'] = 'API Yayınlanabilir Anahtarınız canlı veya test moduna özeldir. Doğru anahtarı kullandığınızdan emin olun.';
$lang['StripePayments.tooltip_secret_key'] = 'API Gizli Anahtarınız canlı veya test moduna özeldir. Doğru anahtarı kullandığınızdan emin olun.';
$lang['StripePayments.warning_legacy_ach_accounts'] = '%1$s banka hesapları, Stripe’ın artık desteklemediği bir entegrasyon yoluyla hâlâ saklanmaktadır.';
$lang['StripePayments.warning_migrate_accounts'] = 'Bu geçiş aracını kullanmayı bitirene kadar eski Stripe ağ geçidini kaldırmayın. Bunu yapmanız aracı erişilemez hale getirecektir.';
$lang['StripePayments.webhook'] = 'Stripe Webhook';
$lang['StripePayments.webhook_note'] = 'Stripe hesabınızdaki "payment_intent" ve "charge" olayları için aşağıdaki url\'yi Webhook olarak yapılandırmanız önerilir.';


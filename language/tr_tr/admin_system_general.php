<?php
/**
 * Admin System General
 *
 * @package blesta
 * @subpackage blesta.language.tr_tr
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminSystemGeneral.!error.cache_dir'] = 'Önbellek dizini mevcut yazılabilir bir dizin olmalıdır.';
$lang['AdminSystemGeneral.!error.cache_dir_marker'] = 'config/cache.dir.php adresindeki işaretleyici dosyası yazılamadığı veya kaldırılamadığı için önbellek dizini değişikliği uygulanamıyor. Config dizinine (ve varsa işaretleyici dosyasına) yazma izni verin ve tekrar deneyin.';
$lang['AdminSystemGeneral.!error.dir_not_canonical'] = 'Upload, temp, log, cache ve root web dizinleri mutlak yollar olmalıdır ve "." veya ".." bölümlerini içermemelidir.';
$lang['AdminSystemGeneral.!error.geoip_mbstring_required'] = 'Bu özellik için mbstring uzantısı gereklidir.';
$lang['AdminSystemGeneral.!error.log_dir'] = 'Günlük dizini, web sunucusunun belge kök dizininden ve Blesta kurulum dizininden dışında olmalıdır.';
$lang['AdminSystemGeneral.!error.root_web_dir'] = 'Kök web dizini, bu kurulumu barındıran web sunucusunun belge kökü olmalıdır.';
$lang['AdminSystemGeneral.!error.root_web_dir_contains_dirs'] = 'Yükleme, geçici ve günlük dizinleri, web kök dizininin dışında bulunmalıdır.';
$lang['AdminSystemGeneral.!error.temp_dir'] = 'Geçici dizin, web sunucusunun belge kök dizininden ve Blesta kurulum dizininden dışında olmalıdır.';
$lang['AdminSystemGeneral.!error.upload_dir'] = 'Yükleme dizini mevcut olmalı ve web sunucusunun belge kök dizini ile Blesta kurulum dizininin dışında bulunmalıdır.';
$lang['AdminSystemGeneral.!notice.text_open_basedir_description'] = 'PHP open_basedir etkinleştirildi. Dosya erişimi şu şekilde sınırlandırılmıştır: %1$s. Bu yolların dışındaki dizinlere erişilemez.';
$lang['AdminSystemGeneral.!paymenttypes.is_lang'] = 'Bu kutuyu yalnızca özel dil dosyasına bu ödeme türü için bir dil tanımı eklediyseniz işaretleyin.';
$lang['AdminSystemGeneral.!paymenttypes.type'] = 'Borç olarak ayarlandığında, bu ödeme türünü kullanan işlemler gelire dayalı olarak kabul edilirken, kredi gelire dayalı değildir.';
$lang['AdminSystemGeneral.!success.addtype_created'] = '"%1$s" ödeme türü başarıyla oluşturuldu!';
$lang['AdminSystemGeneral.!success.basic_updated'] = 'Temel Kurulum ayarları başarıyla güncellendi!';
$lang['AdminSystemGeneral.!success.deletetype_deleted'] = '"%1$s" ödeme türü başarıyla silindi!';
$lang['AdminSystemGeneral.!success.edittype_updated'] = 'Ödeme türü "%1$s" başarıyla güncellendi!';
$lang['AdminSystemGeneral.!success.geoip_updated'] = 'GeoIP ayarları başarıyla güncellendi!';
$lang['AdminSystemGeneral.!success.license_updated'] = 'Lisans Anahtarınız başarıyla güncellendi!';
$lang['AdminSystemGeneral.!success.maintenance_updated'] = 'Bakım ayarları başarıyla güncellendi!';
$lang['AdminSystemGeneral.!tooltip.behind_proxy'] = 'İşaretlendiğinde, Blesta bir proxy arkasında olduğunu varsayacak ve IP adreslerini proxy tarafından sağlanan x-forwarded-for başlığından belirleyecektir. Bu ayarı yalnızca x-forwarded-for başlığına güvenilebiliyorsa işaretlemelisiniz.';
$lang['AdminSystemGeneral.!tooltip.cache_dir'] = 'Bu değer, Blesta\'nın önbelleğe alınmış dosyaları yazması gereken tam sunucu yolunu temsil eder. Bu dizin sunucunun web kullanıcısı ve cron kullanıcısı tarafından yazılabilir olmalıdır. Güvenlik için, bu yol web kökünün dışında olmalıdır; web kökünün içinde olması gerekiyorsa, Blesta kısmi bir hafifletme olarak bir .htaccess dosyası yazacaktır, ancak .htaccess\'i yok sayan sunucu yapılandırmaları (Nginx gibi) böyle bir koruma sağlamaz.';
$lang['AdminSystemGeneral.!tooltip.license_key'] = 'Bu sizin Blesta lisans anahtarınızdır. Yeni bir lisans anahtarı alırsanız, buraya girin.';
$lang['AdminSystemGeneral.!tooltip.log_days'] = 'Döndürme İlkesi, çoğu şirket günlük verisinin saklanacağı süreyi belirler. Sistem yapılandırma dosyası ek günlük saklama ayarları belirleyebilir.';
$lang['AdminSystemGeneral.!tooltip.log_dir'] = 'Bu değer, Blesta\'nın günlük dosyalarını yazması gereken tam sunucu yolunu temsil eder. Bu dizin sunucunun web kullanıcısı ve cron kullanıcısı tarafından yazılabilir olmalıdır.';
$lang['AdminSystemGeneral.!tooltip.maintenance_mode'] = 'Bakım modundayken, sistemi yalnızca personel kullanıcıları kullanabilir. Diğer tüm kullanıcılar oturum açma sayfasına yönlendirilecek ve Bakım Nedeni gösterilecektir.';
$lang['AdminSystemGeneral.!tooltip.maintenance_reason'] = 'Bu bakım nedeni, bakım modu etkinleştirildiğinde sisteme erişen personel dışı kullanıcılara gösterilecektir.';
$lang['AdminSystemGeneral.!tooltip.root_web_dir'] = 'Bu değer, web sunucusunun belge kök dizinine giden tam sunucu yolunu temsil eder (örn. /home/user/public_html/). Bu, Blesta\'nın altında kurulu olduğu dizinin yolu olmak zorunda değildir.';
$lang['AdminSystemGeneral.!tooltip.temp_dir'] = 'Bu değer, Blesta\'nın geçici dosyaları yazması gereken tam sunucu yolunu temsil eder. Bu dizin sunucunun web kullanıcısı ve cron kullanıcısı tarafından yazılabilir olmalıdır.';
$lang['AdminSystemGeneral.!tooltip.uploads_dir'] = 'Bu değer, Blesta\'nın yüklenen dosyaları yazması gereken tam sunucu yolunu temsil eder. Bu dizin sunucunun web kullanıcısı ve cron kullanıcısı tarafından yazılabilir olmalıdır.';
$lang['AdminSystemGeneral.addtype.boxtitle_addtype'] = 'Ödeme Türü Oluştur';
$lang['AdminSystemGeneral.addtype.field_is_lang'] = 'Dil Tanımını Kullanın';
$lang['AdminSystemGeneral.addtype.field_name'] = 'İsim';
$lang['AdminSystemGeneral.addtype.field_type'] = 'Tip';
$lang['AdminSystemGeneral.addtype.field_typesubmit'] = 'Ödeme Türü Oluştur';
$lang['AdminSystemGeneral.addtype.page_title'] = 'Ayarlar > Sistem > Genel > Ödeme Türü Oluştur';
$lang['AdminSystemGeneral.basic.boxtitle_basic'] = 'Temel Kurulum';
$lang['AdminSystemGeneral.basic.field.basicsubmit'] = 'Ayarları Güncelle';
$lang['AdminSystemGeneral.basic.field.behind_proxy'] = 'Kurulumum bir proxy veya yük dengeleyicinin arkasında';
$lang['AdminSystemGeneral.basic.field.cache_dir'] = 'Önbellek Dizini';
$lang['AdminSystemGeneral.basic.field.log_days'] = 'Rotasyon Politikası';
$lang['AdminSystemGeneral.basic.field.log_dir'] = 'Günlük Dizini';
$lang['AdminSystemGeneral.basic.field.root_web_dir'] = 'Kök Web Dizini';
$lang['AdminSystemGeneral.basic.field.temp_dir'] = 'Geçici Dizin';
$lang['AdminSystemGeneral.basic.field.uploads_dir'] = 'Yüklemeler Dizini';
$lang['AdminSystemGeneral.basic.page_title'] = 'Ayarlar > Sistem > Genel > Temel Kurulum';
$lang['AdminSystemGeneral.basic.text_day'] = 'Gün';
$lang['AdminSystemGeneral.basic.text_days'] = 'Günler';
$lang['AdminSystemGeneral.basic.text_docroot'] = '"%1$s" bekleniyor';
$lang['AdminSystemGeneral.basic.text_no_log'] = 'Günlüğü asla döndürme';
$lang['AdminSystemGeneral.basic.text_unwritable'] = 'Yazılabilir Değil';
$lang['AdminSystemGeneral.basic.text_writable'] = 'Yazılabilir';
$lang['AdminSystemGeneral.edittype.boxtitle_edittype'] = 'Ödeme Türünü Düzenle';
$lang['AdminSystemGeneral.edittype.field_is_lang'] = 'Dil Tanımını Kullanın';
$lang['AdminSystemGeneral.edittype.field_name'] = 'İsim';
$lang['AdminSystemGeneral.edittype.field_type'] = 'Tip';
$lang['AdminSystemGeneral.edittype.field_typesubmit'] = 'Ödeme Türünü Güncelle';
$lang['AdminSystemGeneral.edittype.page_title'] = 'Ayarlar > Sistem > Genel > Ödeme Türünü Düzenle';
$lang['AdminSystemGeneral.geoip.boxtitle_geoip'] = 'GeoIP';
$lang['AdminSystemGeneral.geoip.field_geoip_enabled'] = 'GeoIP\'yi Etkinleştir';
$lang['AdminSystemGeneral.geoip.field_geoipsubmit'] = 'Ayarları Güncelle';
$lang['AdminSystemGeneral.geoip.page_title'] = 'Ayarlar > Sistem > Genel > GeoIP Ayarları';
$lang['AdminSystemGeneral.geoip.text_database_exists'] = '%1$s var.';
$lang['AdminSystemGeneral.geoip.text_database_not_exists'] = '%1$s mevcut değil.';
$lang['AdminSystemGeneral.geoip.text_geolite'] = 'GeoIP, <a target="_blank" href="%1$s">%1$s</a> adresinden hesabınızdan indirebileceğiniz GeoLite City ikili veritabanını gerektirir. Dosya açılmalı ve şu adrese yüklenmelidir:';
$lang['AdminSystemGeneral.geoip.text_geolite_step_1'] = 'MaxMind hesabı için kaydolun';
$lang['AdminSystemGeneral.geoip.text_geolite_step_2'] = 'Şifrenizi belirlemek için karşılama e-postasını kullanın';
$lang['AdminSystemGeneral.geoip.text_geolite_step_3'] = 'Hesabınıza giriş yapın';
$lang['AdminSystemGeneral.geoip.text_geolite_step_4'] = '"GeoIP2 / GeoLite2 > Dosyaları İndir" altında GeoLite2-City ikili dosyasını indirin';
$lang['AdminSystemGeneral.geoip.text_geolite_step_5'] = 'Bu dosyayı aşağıda belirtilen yoldan Blesta kurulumunuza yükleyin';
$lang['AdminSystemGeneral.geoip.text_setup'] = 'GeoIP burada etkinleştirilerek Blesta\'ya GeoIP konum hizmetleri işlevselliği kazandırılabilir. Etkinleştirmek, belirli özelliklerin konum hizmetlerinden yararlanmasına izin verecektir.';
$lang['AdminSystemGeneral.license.boxtitle_license'] = 'Lisans Anahtarı';
$lang['AdminSystemGeneral.license.field.license_key'] = 'Lisans Anahtarı';
$lang['AdminSystemGeneral.license.field.licensesubmit'] = 'Ayarları Güncelle';
$lang['AdminSystemGeneral.license.page_title'] = 'Ayarlar > Sistem > Genel > Lisans Anahtarı';
$lang['AdminSystemGeneral.maintenance.boxtitle_maintenance'] = 'Bakım';
$lang['AdminSystemGeneral.maintenance.field.maintenance_mode'] = 'Bakım Modunu Etkinleştir';
$lang['AdminSystemGeneral.maintenance.field.maintenance_reason'] = 'Bakım Nedeni';
$lang['AdminSystemGeneral.maintenance.field.maintenancesubmit'] = 'Ayarları Güncelle';
$lang['AdminSystemGeneral.maintenance.page_title'] = 'Ayarlar > Sistem > Genel > Bakım';
$lang['AdminSystemGeneral.paymenttypes.boxtitle_types'] = 'Ödeme Türleri';
$lang['AdminSystemGeneral.paymenttypes.categorylink_addtype'] = 'Ödeme Türü Oluştur';
$lang['AdminSystemGeneral.paymenttypes.heading_is_lang'] = 'Dil Tanımını Kullanır';
$lang['AdminSystemGeneral.paymenttypes.heading_name'] = 'İsim';
$lang['AdminSystemGeneral.paymenttypes.heading_options'] = 'Eylemler';
$lang['AdminSystemGeneral.paymenttypes.heading_type'] = 'Tip';
$lang['AdminSystemGeneral.paymenttypes.modal_delete'] = 'Bu ödeme türünün silinmesi, bu ödeme türünü kullanan tüm işlemlerin "diğer" olarak ayarlanmasına neden olacaktır. Bu ödeme türünü silmek istediğinizden emin misiniz?';
$lang['AdminSystemGeneral.paymenttypes.no_results'] = 'Herhangi bir ödeme türü bulunmamaktadır.';
$lang['AdminSystemGeneral.paymenttypes.option_delete'] = 'Silme';
$lang['AdminSystemGeneral.paymenttypes.option_edit'] = 'Düzenle';
$lang['AdminSystemGeneral.paymenttypes.page_title'] = 'Ayarlar > Sistem > Genel > Ödeme Türleri';
$lang['AdminSystemGeneral.paymenttypes.text_no'] = 'Hayır';
$lang['AdminSystemGeneral.paymenttypes.text_yes'] = 'Evet';


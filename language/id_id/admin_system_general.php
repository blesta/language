<?php
/**
 * Admin System General
 *
 * @package blesta
 * @subpackage blesta.language.id_id
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminSystemGeneral.!error.cache_dir'] = 'Direktori cache haruslah direktori yang dapat ditulis.';
$lang['AdminSystemGeneral.!error.cache_dir_marker'] = 'Perubahan direktori cache tidak dapat diterapkan karena berkas penanda pada config/cache.dir.php tidak dapat ditulis atau dihapus. Berikan izin tulis pada direktori konfigurasi (dan pada berkas penanda, jika ada) dan coba lagi.';
$lang['AdminSystemGeneral.!error.dir_not_canonical'] = 'Direktori web upload, temp, log, cache, dan root harus berupa jalur absolut dan tidak boleh mengandung segmen "." atau "..".';
$lang['AdminSystemGeneral.!error.geoip_mbstring_required'] = 'Ekstensi mbstring diperlukan untuk fitur ini.';
$lang['AdminSystemGeneral.!error.log_dir'] = 'Direktori log harus berada di luar direktori root dokumen server web dan direktori instalasi Blesta.';
$lang['AdminSystemGeneral.!error.root_web_dir'] = 'Direktori web akar harus merupakan direktori dokumen akar server web yang menampung instalasi ini.';
$lang['AdminSystemGeneral.!error.root_web_dir_contains_dirs'] = 'Direktori upload, temp, dan log harus berada di luar direktori root web.';
$lang['AdminSystemGeneral.!error.temp_dir'] = 'Direktori sementara harus berada di luar direktori root dokumen server web dan direktori instalasi Blesta.';
$lang['AdminSystemGeneral.!error.upload_dir'] = 'Direktori unggahan harus sudah ada dan terletak di luar direktori root dokumen server web serta direktori instalasi Blesta.';
$lang['AdminSystemGeneral.!notice.text_open_basedir_description'] = 'PHP open_basedir diaktifkan. Akses file dibatasi untuk: %1$s. Direktori di luar jalur ini tidak dapat diakses.';
$lang['AdminSystemGeneral.!paymenttypes.is_lang'] = 'Centang kotak ini hanya jika Anda telah menambahkan definisi bahasa untuk jenis pembayaran ini di file bahasa khusus.';
$lang['AdminSystemGeneral.!paymenttypes.type'] = 'Ketika diatur ke debit, transaksi yang menggunakan jenis pembayaran ini dianggap berbasis pendapatan, sedangkan kredit tidak berbasis pendapatan.';
$lang['AdminSystemGeneral.!success.addtype_created'] = 'Jenis pembayaran "%1$s" telah berhasil dibuat!';
$lang['AdminSystemGeneral.!success.basic_updated'] = 'Pengaturan Basic Setup (Pengaturan Dasar) berhasil diperbarui!';
$lang['AdminSystemGeneral.!success.deletetype_deleted'] = 'Jenis pembayaran "%1$s" telah berhasil dihapus!';
$lang['AdminSystemGeneral.!success.edittype_updated'] = 'Jenis pembayaran "%1$s" telah berhasil diperbarui!';
$lang['AdminSystemGeneral.!success.geoip_updated'] = 'Pengaturan GeoIP berhasil diperbarui!';
$lang['AdminSystemGeneral.!success.license_updated'] = 'Kunci Lisensi Anda telah berhasil diperbarui!';
$lang['AdminSystemGeneral.!success.maintenance_updated'] = 'Pengaturan Pemeliharaan berhasil diperbarui!';
$lang['AdminSystemGeneral.!tooltip.behind_proxy'] = 'Ketika dicentang, Blesta akan berasumsi bahwa ia berada di belakang proxy dan akan menentukan alamat IP dari header x-forwarded-for yang disediakan oleh proxy. Anda sebaiknya hanya memeriksa pengaturan ini jika header x-forwarded-for dapat dipercaya.';
$lang['AdminSystemGeneral.!tooltip.cache_dir'] = 'Nilai ini mewakili jalur server penuh ke tempat Blesta harus menulis berkas yang di-cache. Direktori ini harus dapat ditulis oleh pengguna web server dan pengguna cron. Untuk keamanan, jalur ini harus berada di luar root web; jika harus berada di dalam root web, Blesta akan menulis berkas .htaccess sebagai mitigasi parsial, tetapi konfigurasi server yang mengabaikan .htaccess (seperti Nginx) tidak memberikan perlindungan seperti itu.';
$lang['AdminSystemGeneral.!tooltip.license_key'] = 'Ini adalah kunci lisensi Blesta Anda. Jika Anda menerima kunci lisensi baru, masukkan di sini.';
$lang['AdminSystemGeneral.!tooltip.log_days'] = 'Kebijakan Rotasi menetapkan lamanya waktu untuk menyimpan sebagian besar data log perusahaan. File konfigurasi sistem dapat menetapkan pengaturan retensi log tambahan.';
$lang['AdminSystemGeneral.!tooltip.log_dir'] = 'Nilai ini mewakili jalur server penuh ke tempat Blesta harus menulis berkas log. Direktori ini harus dapat ditulis oleh pengguna web server dan pengguna cron.';
$lang['AdminSystemGeneral.!tooltip.maintenance_mode'] = 'Ketika dalam mode pemeliharaan, hanya pengguna staf yang dapat menggunakan sistem. Semua pengguna lain akan diarahkan ke halaman login dan diperlihatkan Alasan Pemeliharaan.';
$lang['AdminSystemGeneral.!tooltip.maintenance_reason'] = 'Alasan pemeliharaan ini akan ditampilkan kepada pengguna non-staf yang mengakses sistem ketika mode pemeliharaan diaktifkan.';
$lang['AdminSystemGeneral.!tooltip.root_web_dir'] = 'Nilai ini mewakili jalur server penuh ke direktori akar dokumen server web (misalnya /home/user/public_html/). Ini belum tentu jalur ke direktori tempat Blesta diinstal.';
$lang['AdminSystemGeneral.!tooltip.temp_dir'] = 'Nilai ini mewakili jalur server penuh ke tempat Blesta harus menulis berkas sementara. Direktori ini harus dapat ditulis oleh pengguna web server dan pengguna cron.';
$lang['AdminSystemGeneral.!tooltip.uploads_dir'] = 'Nilai ini mewakili jalur server penuh ke tempat Blesta harus menulis berkas yang diunggah. Direktori ini harus dapat ditulis oleh pengguna web dan pengguna cron server.';
$lang['AdminSystemGeneral.addtype.boxtitle_addtype'] = 'Buat Jenis Pembayaran';
$lang['AdminSystemGeneral.addtype.field_is_lang'] = 'Gunakan Definisi Bahasa';
$lang['AdminSystemGeneral.addtype.field_name'] = 'Nama';
$lang['AdminSystemGeneral.addtype.field_type'] = 'Jenis';
$lang['AdminSystemGeneral.addtype.field_typesubmit'] = 'Buat Jenis Pembayaran';
$lang['AdminSystemGeneral.addtype.page_title'] = 'Pengaturan > Sistem > Umum > Buat Jenis Pembayaran';
$lang['AdminSystemGeneral.basic.boxtitle_basic'] = 'Pengaturan Dasar';
$lang['AdminSystemGeneral.basic.field.basicsubmit'] = 'Memperbarui Pengaturan';
$lang['AdminSystemGeneral.basic.field.behind_proxy'] = 'Instalasi saya berada di belakang proxy atau penyeimbang beban';
$lang['AdminSystemGeneral.basic.field.cache_dir'] = 'Direktori Cache';
$lang['AdminSystemGeneral.basic.field.log_days'] = 'Kebijakan Rotasi';
$lang['AdminSystemGeneral.basic.field.log_dir'] = 'Direktori Log';
$lang['AdminSystemGeneral.basic.field.root_web_dir'] = 'Direktori Web Akar';
$lang['AdminSystemGeneral.basic.field.temp_dir'] = 'Direktori Sementara';
$lang['AdminSystemGeneral.basic.field.uploads_dir'] = 'Direktori Unggahan';
$lang['AdminSystemGeneral.basic.page_title'] = 'Pengaturan > Sistem > Umum > Pengaturan Dasar';
$lang['AdminSystemGeneral.basic.text_day'] = 'Hari';
$lang['AdminSystemGeneral.basic.text_days'] = 'Hari';
$lang['AdminSystemGeneral.basic.text_docroot'] = 'Mengharapkan "%1$s"';
$lang['AdminSystemGeneral.basic.text_no_log'] = 'Jangan pernah memutar Log';
$lang['AdminSystemGeneral.basic.text_unwritable'] = 'Tidak Dapat Ditulis';
$lang['AdminSystemGeneral.basic.text_writable'] = 'Dapat ditulis';
$lang['AdminSystemGeneral.edittype.boxtitle_edittype'] = 'Edit Jenis Pembayaran';
$lang['AdminSystemGeneral.edittype.field_is_lang'] = 'Gunakan Definisi Bahasa';
$lang['AdminSystemGeneral.edittype.field_name'] = 'Nama';
$lang['AdminSystemGeneral.edittype.field_type'] = 'Jenis';
$lang['AdminSystemGeneral.edittype.field_typesubmit'] = 'Perbarui Jenis Pembayaran';
$lang['AdminSystemGeneral.edittype.page_title'] = 'Pengaturan > Sistem > Umum > Edit Jenis Pembayaran';
$lang['AdminSystemGeneral.geoip.boxtitle_geoip'] = 'GeoIP';
$lang['AdminSystemGeneral.geoip.field_geoip_enabled'] = 'Aktifkan GeoIP';
$lang['AdminSystemGeneral.geoip.field_geoipsubmit'] = 'Memperbarui Pengaturan';
$lang['AdminSystemGeneral.geoip.page_title'] = 'Pengaturan > Sistem > Umum > Pengaturan GeoIP';
$lang['AdminSystemGeneral.geoip.text_database_exists'] = '%1$s ada.';
$lang['AdminSystemGeneral.geoip.text_database_not_exists'] = '%1$s tidak ada.';
$lang['AdminSystemGeneral.geoip.text_geolite'] = 'GeoIP membutuhkan basis data biner GeoLite City, yang dapat diunduh dari akun Anda di <a target="_blank" href="%1$s">%1$s</a>. File tersebut harus dibuka ritsletingnya dan diunggah ke:';
$lang['AdminSystemGeneral.geoip.text_geolite_step_1'] = 'Mendaftar untuk mendapatkan akun MaxMind';
$lang['AdminSystemGeneral.geoip.text_geolite_step_2'] = 'Gunakan email selamat datang untuk mengatur kata sandi Anda';
$lang['AdminSystemGeneral.geoip.text_geolite_step_3'] = 'Masuk ke akun Anda';
$lang['AdminSystemGeneral.geoip.text_geolite_step_4'] = 'Di bawah "GeoIP2 / GeoLite2 > Unduh File", unduh file biner GeoLite2-City';
$lang['AdminSystemGeneral.geoip.text_geolite_step_5'] = 'Unggah file tersebut ke instalasi Blesta Anda di jalur yang disebutkan di bawah ini';
$lang['AdminSystemGeneral.geoip.text_setup'] = 'GeoIP dapat diaktifkan di sini, memberikan fungsionalitas layanan lokasi GeoIP ke Blesta. Dengan mengaktifkannya, fitur-fitur tertentu dapat memanfaatkan layanan lokasi.';
$lang['AdminSystemGeneral.license.boxtitle_license'] = 'Kunci Lisensi';
$lang['AdminSystemGeneral.license.field.license_key'] = 'Kunci Lisensi';
$lang['AdminSystemGeneral.license.field.licensesubmit'] = 'Memperbarui Pengaturan';
$lang['AdminSystemGeneral.license.page_title'] = 'Pengaturan > Sistem > Umum > Kunci Lisensi';
$lang['AdminSystemGeneral.maintenance.boxtitle_maintenance'] = 'Pemeliharaan';
$lang['AdminSystemGeneral.maintenance.field.maintenance_mode'] = 'Mengaktifkan Mode Pemeliharaan';
$lang['AdminSystemGeneral.maintenance.field.maintenance_reason'] = 'Alasan Pemeliharaan';
$lang['AdminSystemGeneral.maintenance.field.maintenancesubmit'] = 'Memperbarui Pengaturan';
$lang['AdminSystemGeneral.maintenance.page_title'] = 'Pengaturan > Sistem > Umum > Pemeliharaan';
$lang['AdminSystemGeneral.paymenttypes.boxtitle_types'] = 'Jenis Pembayaran';
$lang['AdminSystemGeneral.paymenttypes.categorylink_addtype'] = 'Buat Jenis Pembayaran';
$lang['AdminSystemGeneral.paymenttypes.heading_is_lang'] = 'Menggunakan Definisi Bahasa';
$lang['AdminSystemGeneral.paymenttypes.heading_name'] = 'Nama';
$lang['AdminSystemGeneral.paymenttypes.heading_options'] = 'Tindakan';
$lang['AdminSystemGeneral.paymenttypes.heading_type'] = 'Jenis';
$lang['AdminSystemGeneral.paymenttypes.modal_delete'] = 'Menghapus jenis pembayaran ini akan menyebabkan semua transaksi yang menggunakan jenis pembayaran ini akan diubah menjadi "lainnya". Apakah Anda yakin ingin menghapus jenis pembayaran ini?';
$lang['AdminSystemGeneral.paymenttypes.no_results'] = 'Tidak ada jenis pembayaran.';
$lang['AdminSystemGeneral.paymenttypes.option_delete'] = 'Menghapus';
$lang['AdminSystemGeneral.paymenttypes.option_edit'] = 'Sunting';
$lang['AdminSystemGeneral.paymenttypes.page_title'] = 'Pengaturan > Sistem > Umum > Jenis Pembayaran';
$lang['AdminSystemGeneral.paymenttypes.text_no'] = 'Tidak.';
$lang['AdminSystemGeneral.paymenttypes.text_yes'] = 'Ya.';


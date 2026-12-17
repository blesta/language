<?php
/**
 * Admin Main
 *
 * @package blesta
 * @subpackage blesta.language.id_id
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminMain.index.backup_minor'] = 'Tidak ada pencadangan yang dijalankan dalam 7 hari terakhir.';
$lang['AdminMain.index.boxtitle_feed'] = 'Status Sistem';
$lang['AdminMain.index.category_cron'] = 'Cron';
$lang['AdminMain.index.category_database'] = 'Basis data';
$lang['AdminMain.index.category_security'] = 'Keamanan';
$lang['AdminMain.index.category_system'] = 'Sistem';
$lang['AdminMain.index.cron_configure'] = 'Konfigurasi?';
$lang['AdminMain.index.cron_minor'] = 'Cron tidak berjalan dalam 24 jam terakhir.';
$lang['AdminMain.index.cron_serious'] = 'Cron tidak pernah berlari.';
$lang['AdminMain.index.cron_task_stalled_automation'] = 'Lihat Tugas Otomatis';
$lang['AdminMain.index.cron_task_stalled_minor'] = 'Ada satu atau lebih tugas cron yang telah berjalan selama lebih dari %1$s menit.';
$lang['AdminMain.index.db_version_serious'] = 'Versi database tidak sesuai dengan versi sistem.';
$lang['AdminMain.index.db_version_upgrade'] = 'Upgrade?';
$lang['AdminMain.index.docroot_minor'] = 'Jalur root dokumen yang terdeteksi tidak cocok dengan pengaturan Direktori Web Root.';
$lang['AdminMain.index.docroot_setting'] = 'Update?';
$lang['AdminMain.index.error_reporting'] = 'errorReporting atau System.debug diaktifkan di /config/blesta.php. Kecuali jika Anda secara aktif memecahkan masalah, kedua hal ini harus dinonaktifkan. errorReporting harus bernilai 0, System.debug harus bernilai false.';
$lang['AdminMain.index.health_excellent'] = 'Sistem dalam keadaan sehat dan tampak beroperasi secara normal.';
$lang['AdminMain.index.health_fair'] = 'Ada beberapa masalah yang memengaruhi kemampuan sistem untuk beroperasi secara normal.';
$lang['AdminMain.index.health_good'] = 'Secara keseluruhan sistem dalam keadaan sehat, tetapi ada beberapa item yang mungkin memerlukan perhatian Anda.';
$lang['AdminMain.index.health_poor'] = 'Terdapat masalah serius yang memengaruhi kemampuan sistem untuk beroperasi secara normal. Masalah ini harus diselesaikan sesegera mungkin.';
$lang['AdminMain.index.invoices_configure'] = 'Konfigurasi?';
$lang['AdminMain.index.invoices_minor'] = 'Faktur belum dibuat secara otomatis melalui cron dalam 24 jam terakhir.';
$lang['AdminMain.index.log_dir_docroot'] = 'Direktori log (%1$s) berada di dalam direktori akar web, yang dapat membuat berkas log terpapar ke publik. Pengaturan sistem tidak dapat disimpan sampai direktori tersebut dipindahkan ke luar direktori akar web.';
$lang['AdminMain.index.log_dir_invalid'] = 'Direktori log (%1$s) harus berupa jalur absolut tanpa segmen "." atau "..". Pengaturan sistem tidak dapat disimpan sampai hal ini diperbaiki.';
$lang['AdminMain.index.log_files_owner_minor'] = 'Ada beberapa berkas log yang tidak dimiliki oleh pengguna yang sama dengan server web.  Hal ini biasanya disebabkan oleh cron yang berjalan sebagai pengguna yang berbeda dengan server web.';
$lang['AdminMain.index.php_version_requirements'] = 'Lihat persyaratan minimum';
$lang['AdminMain.index.php_version_serious'] = 'Versi PHP tidak memenuhi persyaratan sistem minimum.';
$lang['AdminMain.index.sql_mariadb_version_requirements'] = 'Lihat persyaratan minimum';
$lang['AdminMain.index.sql_mariadb_version_serious'] = 'Versi MariaDB tidak memenuhi persyaratan sistem minimum.';
$lang['AdminMain.index.sql_mysql_version_requirements'] = 'Lihat persyaratan minimum';
$lang['AdminMain.index.sql_mysql_version_serious'] = 'Versi MySQL tidak memenuhi persyaratan sistem minimum.';
$lang['AdminMain.index.storage_dir_configure'] = 'Konfigurasi?';
$lang['AdminMain.index.system_dir_writable_minor'] = 'Direktori sistem tidak dapat ditulis.';
$lang['AdminMain.index.system_dir_writable_setting'] = 'Update?';
$lang['AdminMain.index.temp_dir_docroot'] = 'Direktori sementara (%1$s) berada di dalam direktori akar web. File yang disimpan di sana tidak akan tersimpan, dan pengaturan sistem tidak dapat disimpan sampai direktori tersebut dipindahkan ke luar direktori akar web.';
$lang['AdminMain.index.temp_dir_invalid'] = 'Direktori sementara (%1$s) harus berupa jalur absolut tanpa segmen "." atau "..". Penulisan berkas ke direktori tersebut akan gagal, dan pengaturan sistem tidak dapat disimpan sampai masalah ini diperbaiki.';
$lang['AdminMain.index.text_error'] = 'Kesalahan';
$lang['AdminMain.index.text_info'] = 'Informasi';
$lang['AdminMain.index.text_success'] = 'Sukses';
$lang['AdminMain.index.text_warning'] = 'Peringatan';
$lang['AdminMain.index.trial_buy'] = 'Beli sekarang?';
$lang['AdminMain.index.trial_minor'] = 'Lisensi uji coba Anda akan kedaluwarsa pada tanggal %1$s.';
$lang['AdminMain.index.updates_buy'] = 'Tambahkan dukungan dan pembaruan?';
$lang['AdminMain.index.updates_forever'] = 'Dukungan dan pembaruan Anda akan selalu baik.';
$lang['AdminMain.index.updates_minor'] = 'Dukungan dan pembaruan Anda sangat baik melalui %1$s.';
$lang['AdminMain.index.updates_serious'] = 'Dukungan dan pembaruan Anda telah berakhir pada %1$s.';
$lang['AdminMain.index.upload_dir'] = 'Jalur direktori unggahan dalam pengaturan Anda berada di dalam direktori web root.  Direktori ini harus ditempatkan di atas direktori web root untuk memastikan tidak akan ada masalah jika diakses oleh publik.';
$lang['AdminMain.index.upload_dir_configure'] = 'Konfigurasi?';
$lang['AdminMain.index.upload_dir_docroot'] = 'Direktori unggahan (%1$s) berada di dalam direktori akar web. Proses unggahan berkas akan gagal sampai direktori tersebut dipindahkan ke luar direktori akar web.';
$lang['AdminMain.index.upload_dir_invalid'] = 'Direktori unggahan (%1$s) harus berupa jalur absolut tanpa segmen "." atau "..". Pengunggahan berkas akan gagal sampai hal ini diperbaiki.';


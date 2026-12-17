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

$lang['AdminMain.!success.webhook_added'] = 'Webhook berhasil ditambahkan!';
$lang['AdminMain.!success.webhook_deleted'] = 'Webhook berhasil dihapus!';
$lang['AdminMain.!success.webhook_retried'] = 'Webhook berhasil dicoba kembali!';
$lang['AdminMain.!success.webhook_updated'] = 'Webhook berhasil diperbarui!';
$lang['AdminMain.!tooltip.callback'] = 'Callback merepresentasikan ke mana permintaan akan dikirim atau diterima, untuk webhook keluar harus berupa URL dan untuk webhook masuk harus berupa nama URL tempat permintaan akan diterima. contoh: http://blesta.com/plugin/webhooks/trigger/index/[Nama Callback].';
$lang['AdminMain.add.boxtitle_addwebhook'] = 'Tambahkan Webhook';
$lang['AdminMain.add.field_add_field'] = 'Tambahkan Bidang';
$lang['AdminMain.add.field_addsubmit'] = 'Tambahkan Webhook';
$lang['AdminMain.add.field_callback'] = 'Panggilan balik';
$lang['AdminMain.add.field_cancel'] = 'Batal';
$lang['AdminMain.add.field_event'] = 'Acara';
$lang['AdminMain.add.field_method'] = 'Metode';
$lang['AdminMain.add.field_type'] = 'Jenis';
$lang['AdminMain.add.heading_event'] = 'Acara';
$lang['AdminMain.add.heading_field'] = 'Bidang Asli';
$lang['AdminMain.add.heading_fields_map'] = 'Peta Bidang';
$lang['AdminMain.add.heading_options'] = 'Tindakan';
$lang['AdminMain.add.heading_parameter'] = 'Bidang Baru';
$lang['AdminMain.add.option_delete'] = 'Menghapus';
$lang['AdminMain.add.text_fields_map'] = 'Bagian ini memungkinkan Anda untuk mengganti nama bidang-bidang dari peristiwa yang dipicu menjadi nama khusus sebelum dikirim ke callback. Subbidang harus dipisahkan dengan titik (misalnya, vars.status). Untuk melihat daftar semua bidang yang didukung oleh masing-masing peristiwa, Anda dapat memeriksa <a href="https://docs.blesta.com/developers/events/event-handlers/" target="_blank">tautan</a> berikut.';
$lang['AdminMain.edit.boxtitle_editwebhook'] = 'Edit Webhook';
$lang['AdminMain.edit.field_add_field'] = 'Tambahkan Bidang';
$lang['AdminMain.edit.field_callback'] = 'Panggilan balik';
$lang['AdminMain.edit.field_cancel'] = 'Batal';
$lang['AdminMain.edit.field_editsubmit'] = 'Edit Webhook';
$lang['AdminMain.edit.field_event'] = 'Acara';
$lang['AdminMain.edit.field_method'] = 'Metode';
$lang['AdminMain.edit.field_type'] = 'Jenis';
$lang['AdminMain.edit.heading_event'] = 'Acara';
$lang['AdminMain.edit.heading_field'] = 'Bidang Asli';
$lang['AdminMain.edit.heading_fields_map'] = 'Peta Bidang';
$lang['AdminMain.edit.heading_options'] = 'Tindakan';
$lang['AdminMain.edit.heading_parameter'] = 'Bidang Baru';
$lang['AdminMain.edit.option_delete'] = 'Menghapus';
$lang['AdminMain.edit.text_fields_map'] = 'Bagian ini memungkinkan Anda untuk mengganti nama bidang-bidang dari peristiwa yang dipicu menjadi nama khusus sebelum dikirim ke callback. Subbidang harus dipisahkan dengan titik (misalnya, vars.status). Untuk melihat daftar semua bidang yang didukung oleh masing-masing peristiwa, Anda dapat memeriksa <a href="https://docs.blesta.com/developers/events/event-handlers/" target="_blank">tautan</a> berikut.';
$lang['AdminMain.index.boxtitle_webhooks'] = 'Kait web';
$lang['AdminMain.index.category_incoming'] = 'Masuk';
$lang['AdminMain.index.category_outgoing'] = 'Keluar';
$lang['AdminMain.index.categorylink_addwebhook'] = 'Tambahkan Webhook';
$lang['AdminMain.index.categorylink_viewlogs'] = 'Lihat Semua Log';
$lang['AdminMain.index.heading_callback'] = 'Panggilan balik';
$lang['AdminMain.index.heading_event'] = 'Acara';
$lang['AdminMain.index.heading_method'] = 'Metode';
$lang['AdminMain.index.heading_options'] = 'Tindakan';
$lang['AdminMain.index.no_results'] = 'Tidak ada webhook yang tersedia.';
$lang['AdminMain.index.option_delete'] = 'Menghapus';
$lang['AdminMain.index.option_edit'] = 'Sunting';
$lang['AdminMain.index.option_logs'] = 'Log';
$lang['AdminMain.index.page_title_add'] = 'Tambahkan Webhook';
$lang['AdminMain.index.page_title_edit'] = 'Edit Webhook';
$lang['AdminMain.index.page_title_index'] = 'Kait web';
$lang['AdminMain.index.page_title_logs'] = 'Log Webhook';
$lang['AdminMain.index.text_description_incoming'] = 'Menerima permintaan HTTP dan memicu peristiwa pada sistem menggunakan parameter yang diterima dalam permintaan. Permintaan dapat diterima dengan menggunakan GET, POST, atau JSON.';
$lang['AdminMain.index.text_description_outgoing'] = 'Mengirimkan permintaan HTTP ke URL ketika sebuah peristiwa dipicu. Permintaan dapat dikirim menggunakan GET, POST, PUT, atau JSON.';
$lang['AdminMain.logs.boxtitle_logs'] = 'Log Webhook';
$lang['AdminMain.logs.categorylink_viewwebhooks'] = 'Lihat Webhook';
$lang['AdminMain.logs.confirm_resend'] = 'Apakah Anda yakin ingin mengirim ulang acara ini?';
$lang['AdminMain.logs.field_filterdateend'] = 'Tanggal Akhir';
$lang['AdminMain.logs.field_filterdatestart'] = 'Tanggal Mulai';
$lang['AdminMain.logs.field_filterevent'] = 'Acara';
$lang['AdminMain.logs.field_filterhttpstatus'] = 'Status HTTP';
$lang['AdminMain.logs.field_filterwebhook'] = 'Webhook';
$lang['AdminMain.logs.field_filterwebhook_all'] = 'Semua Webhook';
$lang['AdminMain.logs.heading_date_last_retry'] = 'Coba Lagi Terakhir';
$lang['AdminMain.logs.heading_date_triggered'] = 'Tanggal Dipicu';
$lang['AdminMain.logs.heading_event'] = 'Acara';
$lang['AdminMain.logs.heading_http_response'] = 'Respons HTTP';
$lang['AdminMain.logs.heading_method'] = 'Metode';
$lang['AdminMain.logs.heading_options'] = 'Tindakan';
$lang['AdminMain.logs.heading_response'] = 'Tanggapan';
$lang['AdminMain.logs.heading_webhook'] = 'Webhook';
$lang['AdminMain.logs.no_results'] = 'Tidak ada log yang tersedia.';
$lang['AdminMain.logs.option_resend'] = 'Kirim ulang';
$lang['AdminMain.modal.delete_text'] = 'Apakah Anda yakin ingin menghapus webhook ini?';


<?php
/**
 * Square
 *
 * @package blesta
 * @subpackage blesta.language.id_id
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Square.!error.access_token.valid'] = 'Anda harus memasukkan Token Akses yang valid.';
$lang['Square.!error.application_id.valid'] = 'Anda harus memasukkan ID Aplikasi yang valid.';
$lang['Square.!error.location_id.valid'] = 'Anda harus memasukkan ID Lokasi yang valid.';
$lang['Square.!error.webhook.order'] = 'Pesanan yang dirujuk oleh pembayaran webhook tidak dapat diambil.';
$lang['Square.!error.webhook.payment'] = 'Pembayaran yang dirujuk oleh webhook tidak dapat diambil.';
$lang['Square.!error.webhook.signature'] = 'Tanda tangan permintaan webhook tidak dapat diverifikasi.';
$lang['Square.!tooltip.webhook_signature_key'] = 'Hanya diperlukan jika Anda mendaftarkan webhook ke gateway ini di dasbor Square. Biarkan kosong jika ingin mengandalkan verifikasi berbasis pengalihan saja.';
$lang['Square.access_token'] = 'Token Akses';
$lang['Square.application_id'] = 'ID Aplikasi';
$lang['Square.buildprocess.submit'] = 'Bayar dengan Square';
$lang['Square.description'] = 'Square, Inc. adalah perusahaan layanan keuangan, agregator layanan pedagang, dan pembayaran seluler yang berbasis di San Francisco, California. Perusahaan ini memiliki basis konsumen yang kuat dalam bisnis kecil';
$lang['Square.location_id'] = 'ID Lokasi';
$lang['Square.name'] = 'Square';
$lang['Square.webhook'] = 'Webhook Persegi';
$lang['Square.webhook_note'] = 'Opsional. Untuk memverifikasi pembayaran meskipun pelanggan tidak pernah kembali ke situs ini, daftarkan webhook di dasbor Square untuk peristiwa `payment.created` dan `payment.updated` menggunakan URL berikut, lalu tempelkan Kunci Tanda Tangan-nya di atas. Biarkan kolom Kunci Tanda Tangan kosong jika ingin tetap menggunakan verifikasi melalui pengalihan saja.';
$lang['Square.webhook_signature_key'] = 'Kunci Tanda Tangan Webhook (opsional)';


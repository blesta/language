<?php
/**
 * Transactions
 *
 * @package blesta
 * @subpackage blesta.language.id_id
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Transactions.!error.amount.applied'] = 'Jumlah transaksi tidak boleh lebih kecil dari jumlah yang telah diterapkan pada faktur. Hapus terlebih dahulu penerapan transaksi tersebut dari satu atau beberapa faktur.';
$lang['Transactions.!error.amount.format'] = 'Jumlah harus berupa angka.';
$lang['Transactions.!error.amounts.applied'] = 'Nilai "Jumlah yang Harus Dibayar" tidak dapat diterapkan pada faktur yang ditentukan. Silakan coba lagi.';
$lang['Transactions.!error.amounts.overage'] = 'Satu atau beberapa nilai Jumlah yang Harus Dibayar tidak dapat diterapkan pada faktur yang ditentukan. Pastikan Jumlah yang Harus Dibayar tidak melebihi Jumlah Terhutang pada faktur, faktur terbuka, dan jumlah nilai Jumlah yang Harus Dibayar tidak melebihi Jumlah Pembayaran atau Jumlah Kredit.';
$lang['Transactions.!error.amounts.positive'] = 'Satu atau lebih nilai Jumlah yang Harus Dibayar bernilai negatif. Pastikan setiap nilai Jumlah yang Harus Dibayar adalah nol atau lebih.';
$lang['Transactions.!error.client_id.exists'] = 'ID klien tidak valid.';
$lang['Transactions.!error.currency.length'] = 'Mata uang harus terdiri dari 3 karakter.';
$lang['Transactions.!error.currency.mismatch'] = 'Mata uang yang diberikan tidak cocok dengan setidaknya satu dari faktur terkait.';
$lang['Transactions.!error.currency.missing'] = 'Silakan tetapkan mata uang.';
$lang['Transactions.!error.date_added.format'] = 'Tanggal transaksi tidak dapat berupa tanggal yang akan datang.';
$lang['Transactions.!error.date.format'] = 'Tanggal yang digunakan tidak valid.';
$lang['Transactions.!error.gateway_id.exists'] = 'ID gateway tidak valid.';
$lang['Transactions.!error.invoice_id.exists'] = 'ID faktur tidak valid.';
$lang['Transactions.!error.is_lang.format'] = 'is_lang harus berupa angka.';
$lang['Transactions.!error.is_lang.length'] = 'Panjang is_lang tidak boleh lebih dari 1 karakter.';
$lang['Transactions.!error.message.length'] = 'Panjang pesan tidak boleh melebihi 255 karakter.';
$lang['Transactions.!error.name.empty'] = 'Silakan masukkan nama.';
$lang['Transactions.!error.name.length'] = 'Panjang nama tidak boleh melebihi 32 karakter.';
$lang['Transactions.!error.parent_transaction_id.length'] = 'Panjang ID Transaksi Induk tidak boleh lebih dari 128 karakter.';
$lang['Transactions.!error.reference_id.length'] = 'Panjang ID Referensi tidak boleh lebih dari 128 karakter.';
$lang['Transactions.!error.status.format'] = 'Status transaksi tidak valid.';
$lang['Transactions.!error.transaction_id.client_matches'] = 'Jumlah tagihan tidak dapat diterapkan karena satu atau lebih tagihan tersebut bukan milik klien transaksi tersebut.';
$lang['Transactions.!error.transaction_id.currency_matches'] = 'Jumlah faktur tidak dapat diterapkan karena tidak sesuai dengan mata uang transaksi.';
$lang['Transactions.!error.transaction_id.exists'] = 'ID transaksi tidak valid.';
$lang['Transactions.!error.transaction_id.length'] = 'Panjang ID Transaksi tidak boleh lebih dari 128 karakter.';
$lang['Transactions.!error.transaction_type_id.exists'] = 'ID jenis transaksi tidak valid.';
$lang['Transactions.!error.type_id.exists'] = 'ID jenis transaksi tidak valid.';
$lang['Transactions.!error.type.format'] = 'Jenis transaksi tidak valid.';
$lang['Transactions.!error.type.valid'] = 'Pilih jenis yang valid.';
$lang['Transactions.debit_types.credit'] = 'Kredit';
$lang['Transactions.debit_types.debit'] = 'Debit';
$lang['Transactions.status.approved'] = 'Disetujui';
$lang['Transactions.status.declined'] = 'Ditolak';
$lang['Transactions.status.error'] = 'Kesalahan';
$lang['Transactions.status.pending'] = 'Tertunda';
$lang['Transactions.status.refunded'] = 'Dikembalikan';
$lang['Transactions.status.returned'] = 'Kembali';
$lang['Transactions.status.void'] = 'Void';
$lang['Transactions.types.ach'] = 'ACH';
$lang['Transactions.types.cc'] = 'Kartu Kredit';
$lang['Transactions.types.other'] = 'Lainnya';


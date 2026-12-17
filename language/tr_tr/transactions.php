<?php
/**
 * Transactions
 *
 * @package blesta
 * @subpackage blesta.language.tr_tr
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Transactions.!error.amount.applied'] = 'İşlem tutarı, faturalara halihazırda yansıtılmış tutardan daha az olamaz. Öncelikle, bir veya daha fazla faturadan bu işlemi geri alın.';
$lang['Transactions.!error.amount.format'] = 'Miktar bir sayı olmalıdır.';
$lang['Transactions.!error.amounts.applied'] = '"Ödenecek Tutar" değerleri belirtilen faturalara uygulanamadı. Lütfen tekrar deneyin.';
$lang['Transactions.!error.amounts.overage'] = 'Bir veya daha fazla Ödenecek Tutar değeri belirtilen faturaya uygulanamadı. Ödenecek Tutarın faturadaki Ödenmesi Gereken Tutarı aşmadığından, faturanın açık olduğundan ve Ödenecek Tutar değerlerinin toplamının Ödeme veya Alacak Tutarını aşmadığından emin olun.';
$lang['Transactions.!error.amounts.positive'] = 'Bir veya daha fazla Ödenecek Tutar değeri negatif. Her bir Ödenecek Tutar değerinin sıfır veya daha fazla olduğundan emin olun.';
$lang['Transactions.!error.client_id.exists'] = 'Geçersiz istemci kimliği.';
$lang['Transactions.!error.currency.length'] = 'Para birimi 3 karakter uzunluğunda olmalıdır.';
$lang['Transactions.!error.currency.mismatch'] = 'Verilen para birimi, ilişkili faturalardan en az biriyle eşleşmiyor.';
$lang['Transactions.!error.currency.missing'] = 'Lütfen bir para birimi belirleyin.';
$lang['Transactions.!error.date_added.format'] = 'İşlem tarihi ileri bir tarih olamaz.';
$lang['Transactions.!error.date.format'] = 'Uygulanan tarih geçersizdir.';
$lang['Transactions.!error.gateway_id.exists'] = 'Geçersiz ağ geçidi kimliği.';
$lang['Transactions.!error.invoice_id.exists'] = 'Geçersiz fatura kimliği.';
$lang['Transactions.!error.is_lang.format'] = 'is_lang bir sayı olmalıdır.';
$lang['Transactions.!error.is_lang.length'] = 'is_lang uzunluğu 1 karakteri geçemez.';
$lang['Transactions.!error.message.length'] = 'Mesaj uzunluğu 255 karakteri geçemez.';
$lang['Transactions.!error.name.empty'] = 'Lütfen bir isim girin.';
$lang['Transactions.!error.name.length'] = 'İsim uzunluğu 32 karakteri geçemez.';
$lang['Transactions.!error.parent_transaction_id.length'] = 'Ana İşlem Kimliği uzunluğu 128 karakteri geçemez.';
$lang['Transactions.!error.reference_id.length'] = 'Referans Kimliği uzunluğu 128 karakteri geçemez.';
$lang['Transactions.!error.status.format'] = 'Geçersiz işlem durumu.';
$lang['Transactions.!error.transaction_id.client_matches'] = 'Bir veya daha fazla fatura, işlemin müşterisine ait olmadığı için fatura tutarları uygulanamadı.';
$lang['Transactions.!error.transaction_id.currency_matches'] = 'Fatura tutarları, işlemin para birimiyle eşleşmediği için uygulanamadı.';
$lang['Transactions.!error.transaction_id.exists'] = 'Geçersiz işlem kimliği.';
$lang['Transactions.!error.transaction_id.length'] = 'İşlem Kimliği uzunluğu 128 karakteri geçemez.';
$lang['Transactions.!error.transaction_type_id.exists'] = 'Geçersiz işlem türü kimliği.';
$lang['Transactions.!error.type_id.exists'] = 'Geçersiz işlem türü kimliği.';
$lang['Transactions.!error.type.format'] = 'Geçersiz işlem türü.';
$lang['Transactions.!error.type.valid'] = 'Lütfen geçerli bir tür seçin.';
$lang['Transactions.debit_types.credit'] = 'Kredi';
$lang['Transactions.debit_types.debit'] = 'Borç';
$lang['Transactions.status.approved'] = 'Onaylandı';
$lang['Transactions.status.declined'] = 'Reddedildi';
$lang['Transactions.status.error'] = 'Hata';
$lang['Transactions.status.pending'] = 'Beklemede';
$lang['Transactions.status.refunded'] = 'İade Edildi';
$lang['Transactions.status.returned'] = 'İade edildi';
$lang['Transactions.status.void'] = 'Geçersiz';
$lang['Transactions.types.ach'] = 'ACH';
$lang['Transactions.types.cc'] = 'Kredi Kartı';
$lang['Transactions.types.other'] = 'Diğer';


<?php
/**
 * Transactions
 *
 * @package blesta
 * @subpackage blesta.language.bg_bg
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Transactions.!error.amount.applied'] = 'Сумата на транзакцията не може да бъде по-малка от сумата, която вече е приспадната от фактурите. Първо отменете приспадането на транзакцията от една или повече фактури.';
$lang['Transactions.!error.amount.format'] = 'Сумата трябва да е число.';
$lang['Transactions.!error.amounts.applied'] = 'Стойностите на „Сума за плащане“ не можаха да бъдат приложени към посочените фактури. Моля, опитайте отново.';
$lang['Transactions.!error.amounts.overage'] = 'Една или повече стойности на сумата за плащане не могат да бъдат приложени към посочената фактура. Уверете се, че Сумата за плащане не надвишава Дължимата сума по фактурата, че фактурата е отворена и че сумата на стойностите на Сумата за плащане не надвишава Сумата за плащане или Сумата на кредита.';
$lang['Transactions.!error.amounts.positive'] = 'Една или повече стойности на Amount to Pay са отрицателни. Уверете се, че всяка стойност на Amount to Pay е нула или повече.';
$lang['Transactions.!error.client_id.exists'] = 'Невалиден идентификатор на клиент.';
$lang['Transactions.!error.currency.length'] = 'Дължината на валутата трябва да бъде 3 символа.';
$lang['Transactions.!error.currency.mismatch'] = 'Дадената валута не съвпада с поне една от свързаните фактури.';
$lang['Transactions.!error.currency.missing'] = 'Моля, задайте валута.';
$lang['Transactions.!error.date_added.format'] = 'Датата на транзакцията не може да бъде бъдеща дата.';
$lang['Transactions.!error.date.format'] = 'Приложената дата е невалидна.';
$lang['Transactions.!error.gateway_id.exists'] = 'Невалиден идентификатор на шлюза.';
$lang['Transactions.!error.invoice_id.exists'] = 'Невалиден идентификатор на фактурата.';
$lang['Transactions.!error.is_lang.format'] = 'is_lang трябва да е число.';
$lang['Transactions.!error.is_lang.length'] = 'Дължината на is_lang не може да надвишава 1 символ.';
$lang['Transactions.!error.message.length'] = 'Дължината на съобщението не може да надвишава 255 символа.';
$lang['Transactions.!error.name.empty'] = 'Моля, въведете име.';
$lang['Transactions.!error.name.length'] = 'Дължината на името не може да надвишава 32 символа.';
$lang['Transactions.!error.parent_transaction_id.length'] = 'Дължината на идентификатора на родителската транзакция не може да надвишава 128 символа.';
$lang['Transactions.!error.reference_id.length'] = 'Дължината на референтния идентификатор не може да надвишава 128 символа.';
$lang['Transactions.!error.status.format'] = 'Невалиден статус на транзакцията.';
$lang['Transactions.!error.transaction_id.client_matches'] = 'Сумите по фактурите не можаха да бъдат приложени, тъй като една или повече фактури не се отнасят към клиента на транзакцията.';
$lang['Transactions.!error.transaction_id.currency_matches'] = 'Сумите по фактурата не могат да бъдат приложени, тъй като не съответстват на валутата на транзакцията.';
$lang['Transactions.!error.transaction_id.exists'] = 'Невалиден идентификатор на транзакцията.';
$lang['Transactions.!error.transaction_id.length'] = 'Дължината на идентификатора на транзакцията не може да надвишава 128 символа.';
$lang['Transactions.!error.transaction_type_id.exists'] = 'Невалиден идентификатор на типа транзакция.';
$lang['Transactions.!error.type_id.exists'] = 'Невалиден идентификатор на типа транзакция.';
$lang['Transactions.!error.type.format'] = 'Невалиден тип транзакция.';
$lang['Transactions.!error.type.valid'] = 'Моля, изберете валиден тип.';
$lang['Transactions.debit_types.credit'] = 'Кредит';
$lang['Transactions.debit_types.debit'] = 'Дебит';
$lang['Transactions.status.approved'] = 'Одобрен';
$lang['Transactions.status.declined'] = 'Отказан';
$lang['Transactions.status.error'] = 'Грешка';
$lang['Transactions.status.pending'] = 'В очакване';
$lang['Transactions.status.refunded'] = 'Възстановени средства';
$lang['Transactions.status.returned'] = 'Върнати';
$lang['Transactions.status.void'] = 'Void';
$lang['Transactions.types.ach'] = 'ACH';
$lang['Transactions.types.cc'] = 'Кредитна карта';
$lang['Transactions.types.other'] = 'Други';


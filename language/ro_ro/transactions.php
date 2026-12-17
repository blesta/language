<?php
/**
 * Transactions
 *
 * @package blesta
 * @subpackage blesta.language.ro_ro
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Transactions.!error.amount.applied'] = 'Valoarea tranzacției nu poate fi mai mică decât suma deja dedusă din facturi. Mai întâi, anulați deducerea tranzacției din una sau mai multe facturi.';
$lang['Transactions.!error.amount.format'] = 'Suma trebuie să fie un număr.';
$lang['Transactions.!error.amounts.applied'] = 'Valorile din câmpul „Suma de plată” nu au putut fi aplicate facturilor specificate. Vă rugăm să încercați din nou.';
$lang['Transactions.!error.amounts.overage'] = 'Una sau mai multe valori ale sumei de plată nu au putut fi aplicate la factura specificată. Asigurați-vă că suma de plată nu depășește suma datorată de pe factură, că factura este deschisă și că suma valorilor sumei de plată nu depășește suma de plată sau suma de credit.';
$lang['Transactions.!error.amounts.positive'] = 'Una sau mai multe valori ale sumei de plată este negativă. Asigurați-vă că fiecare valoare a sumei de plată este zero sau mai mare.';
$lang['Transactions.!error.client_id.exists'] = 'ID client invalid.';
$lang['Transactions.!error.currency.length'] = 'Moneda trebuie să aibă o lungime de 3 caractere.';
$lang['Transactions.!error.currency.mismatch'] = 'Moneda indicată nu se potrivește cu cel puțin una dintre facturile asociate.';
$lang['Transactions.!error.currency.missing'] = 'Vă rugăm să setați o monedă.';
$lang['Transactions.!error.date_added.format'] = 'Data tranzacției nu poate fi o dată viitoare.';
$lang['Transactions.!error.date.format'] = 'Data aplicată nu este valabilă.';
$lang['Transactions.!error.gateway_id.exists'] = 'ID-ul gateway-ului nu este valid.';
$lang['Transactions.!error.invoice_id.exists'] = 'ID-ul facturii nu este valid.';
$lang['Transactions.!error.is_lang.format'] = 'is_lang trebuie să fie un număr.';
$lang['Transactions.!error.is_lang.length'] = 'Lungimea is_lang nu poate depăși 1 caracter.';
$lang['Transactions.!error.message.length'] = 'Lungimea mesajului nu poate depăși 255 de caractere.';
$lang['Transactions.!error.name.empty'] = 'Vă rugăm să introduceți un nume.';
$lang['Transactions.!error.name.length'] = 'Lungimea numelui nu poate depăși 32 de caractere.';
$lang['Transactions.!error.parent_transaction_id.length'] = 'Lungimea ID-ului tranzacției părinte nu poate depăși 128 de caractere.';
$lang['Transactions.!error.reference_id.length'] = 'Lungimea ID-ului de referință nu poate depăși 128 de caractere.';
$lang['Transactions.!error.status.format'] = 'Starea tranzacției nu este validă.';
$lang['Transactions.!error.transaction_id.client_matches'] = 'Sumele din facturi nu au putut fi înregistrate deoarece una sau mai multe facturi nu aparțin clientului tranzacției.';
$lang['Transactions.!error.transaction_id.currency_matches'] = 'Sumele facturilor nu au putut fi aplicate deoarece nu corespund monedei tranzacției.';
$lang['Transactions.!error.transaction_id.exists'] = 'ID de tranzacție invalid.';
$lang['Transactions.!error.transaction_id.length'] = 'Lungimea ID-ului tranzacției nu poate depăși 128 de caractere.';
$lang['Transactions.!error.transaction_type_id.exists'] = 'ID-ul tipului de tranzacție invalid.';
$lang['Transactions.!error.type_id.exists'] = 'ID-ul tipului de tranzacție invalid.';
$lang['Transactions.!error.type.format'] = 'Tip de tranzacție invalid.';
$lang['Transactions.!error.type.valid'] = 'Vă rugăm să selectați un tip valid.';
$lang['Transactions.debit_types.credit'] = 'Credit';
$lang['Transactions.debit_types.debit'] = 'Debit';
$lang['Transactions.status.approved'] = 'Aprobat';
$lang['Transactions.status.declined'] = 'Refuzat';
$lang['Transactions.status.error'] = 'Eroare';
$lang['Transactions.status.pending'] = 'În așteptare';
$lang['Transactions.status.refunded'] = 'Rambursat';
$lang['Transactions.status.returned'] = 'Returnat';
$lang['Transactions.status.void'] = 'Vid';
$lang['Transactions.types.ach'] = 'ACH';
$lang['Transactions.types.cc'] = 'Card de credit';
$lang['Transactions.types.other'] = 'Altele';


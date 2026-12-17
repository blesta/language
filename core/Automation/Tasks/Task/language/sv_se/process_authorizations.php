<?php
/**
 * Process Authorizations
 *
 * @package blesta
 * @subpackage blesta.language.sv_se
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Automation.task.process_authorizations.attempt'] = 'Försök att registrera eller ogiltigförklara godkännanden som fortfarande väntar på att registreras.';
$lang['Automation.task.process_authorizations.captured'] = 'Transaktion nr%1$s (%2$s) har registrerats: %3$s';
$lang['Automation.task.process_authorizations.completed'] = 'Uppgiften ”Processbehörigheter” har slutförts.';
$lang['Automation.task.process_authorizations.failed'] = 'Transaktion nr%1$s (%2$s) kunde inte genomföras: %3$s';
$lang['Automation.task.process_authorizations.reason.canceled'] = 'Det hade redan avbokats i gatewayen.';
$lang['Automation.task.process_authorizations.reason.captured'] = 'Det hade redan registrerats i gatewayen, så betalningen bokfördes.';
$lang['Automation.task.process_authorizations.reason.incomplete'] = 'Kunden godkände aldrig det slutgiltigt.';
$lang['Automation.task.process_authorizations.reason.not_owed'] = 'Inget får debiteras på de fakturor som beloppet redan har tagits ut för.';
$lang['Automation.task.process_authorizations.reason.owed'] = 'De fakturor som beloppet avsåg är fortfarande obetalda.';
$lang['Automation.task.process_authorizations.reason.unlinked'] = 'Det gällde inte någon faktura.';
$lang['Automation.task.process_authorizations.voided'] = 'Transaktion nr%1$s (%2$s) har annullerats: %3$s';


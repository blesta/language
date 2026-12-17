<?php
/**
 * Process Authorizations
 *
 * @package blesta
 * @subpackage blesta.language.pt_br
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Automation.task.process_authorizations.attempt'] = 'Tentando capturar ou anular autorizações que ficaram pendentes de captura.';
$lang['Automation.task.process_authorizations.captured'] = 'A transação nº%1$s (%2$s) foi registrada: %3$s';
$lang['Automation.task.process_authorizations.completed'] = 'A tarefa de autorizações do processo foi concluída.';
$lang['Automation.task.process_authorizations.failed'] = 'A transação nº%1$s (%2$s) não pôde ser processada: %3$s';
$lang['Automation.task.process_authorizations.reason.canceled'] = 'já havia sido cancelado no gateway.';
$lang['Automation.task.process_authorizations.reason.captured'] = 'isso já havia sido registrado no gateway, portanto, o pagamento foi contabilizado.';
$lang['Automation.task.process_authorizations.reason.incomplete'] = 'o cliente nunca chegou a aprová-lo.';
$lang['Automation.task.process_authorizations.reason.not_owed'] = 'não poderá ser cobrado nada nas faturas para as quais foi lançado.';
$lang['Automation.task.process_authorizations.reason.owed'] = 'as faturas a que se referem ainda estão pendentes de pagamento.';
$lang['Automation.task.process_authorizations.reason.unlinked'] = 'isso não foi registrado como parte de nenhuma fatura.';
$lang['Automation.task.process_authorizations.voided'] = 'A transação nº%1$s (%2$s) foi anulada: %3$s';


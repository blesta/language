<?php
/**
 * Process Authorizations
 *
 * @package blesta
 * @subpackage blesta.language.ru_ru
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Automation.task.process_authorizations.attempt'] = 'Попытка фиксации или аннулирования авторизаций, ожидающих фиксации.';
$lang['Automation.task.process_authorizations.captured'] = 'Зафиксирована транзакция №%1$s (%2$s): %3$s';
$lang['Automation.task.process_authorizations.completed'] = 'Задача «Авторизация процессов» завершена.';
$lang['Automation.task.process_authorizations.failed'] = 'Не удалось обработать транзакцию №%1$s (%2$s): %3$s';
$lang['Automation.task.process_authorizations.reason.canceled'] = 'он уже был отменен на шлюзе.';
$lang['Automation.task.process_authorizations.reason.captured'] = 'он уже был обработан на шлюзе, поэтому платеж был зарегистрирован.';
$lang['Automation.task.process_authorizations.reason.incomplete'] = 'клиент так и не завершил процесс утверждения.';
$lang['Automation.task.process_authorizations.reason.not_owed'] = 'по счетам, на основании которых была произведена оплата, никакие суммы взиматься не могут.';
$lang['Automation.task.process_authorizations.reason.owed'] = 'Счета, по которым была произведена оплата, по-прежнему остаются неоплаченными.';
$lang['Automation.task.process_authorizations.reason.unlinked'] = 'он не был отнесен ни к одному счету-фактуре.';
$lang['Automation.task.process_authorizations.voided'] = 'Транзакция №%1$s (%2$s) была аннулирована: %3$s';


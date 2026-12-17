<?php
/**
 * Process Authorizations
 *
 * @package blesta
 * @subpackage blesta.language.fr_fr
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Automation.task.process_authorizations.attempt'] = 'Tentative de saisie ou d\'annulation des autorisations en attente de saisie.';
$lang['Automation.task.process_authorizations.captured'] = 'La transaction n°%1$s (%2$s) a été enregistrée : %3$s';
$lang['Automation.task.process_authorizations.completed'] = 'La tâche relative aux autorisations de processus est terminée.';
$lang['Automation.task.process_authorizations.failed'] = 'La transaction n°%1$s (%2$s) n\'a pas pu être traitée : %3$s';
$lang['Automation.task.process_authorizations.reason.canceled'] = 'Elle avait déjà été annulée sur la passerelle.';
$lang['Automation.task.process_authorizations.reason.captured'] = 'La transaction avait déjà été enregistrée au niveau de la passerelle, le paiement a donc été pris en compte.';
$lang['Automation.task.process_authorizations.reason.incomplete'] = 'le client n\'a jamais donné son accord définitif.';
$lang['Automation.task.process_authorizations.reason.not_owed'] = 'aucun montant ne peut être perçu au titre des factures pour lesquelles il a été prélevé.';
$lang['Automation.task.process_authorizations.reason.owed'] = 'les factures sur lesquelles ce montant a été prélevé restent impayées.';
$lang['Automation.task.process_authorizations.reason.unlinked'] = 'Cela ne correspondait à aucune facture.';
$lang['Automation.task.process_authorizations.voided'] = 'La transaction n°%1$s (%2$s) a été annulée : %3$s';


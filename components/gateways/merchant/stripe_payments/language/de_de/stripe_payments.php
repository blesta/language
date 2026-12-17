<?php
/**
 * Stripe Payments
 *
 * @package blesta
 * @subpackage blesta.language.de_de
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['StripePayments.!error.account_customer_mismatch'] = 'Dieses Bankkonto ist nicht mit Ihrem Konto verknüpft und kann nicht genutzt werden.';
$lang['StripePayments.!error.ach.invalid_account'] = 'Für diesen Kunden konnte kein Bankkonto gefunden werden.';
$lang['StripePayments.!error.ach.unverified'] = 'Das Bankkonto konnte nicht verifiziert werden. Bitte überprüfen Sie die Einzahlungsbeträge und versuchen Sie es erneut.';
$lang['StripePayments.!error.auth'] = 'Das Gateway konnte sich nicht authentifizieren.';
$lang['StripePayments.!error.bank_account_unverified'] = 'Sie müssen Ihr Bankkonto verifizieren, bevor Sie es für eine Zahlung verwenden können.';
$lang['StripePayments.!error.india_mandate_max_amount.format'] = 'Bitte geben Sie einen gültigen Betrag für die maximale wiederkehrende Abbuchung ein.';
$lang['StripePayments.!error.invalid_request_error'] = 'Das Zahlungs-Gateway hat bei der Verarbeitung der Anfrage einen Fehler gemeldet.';
$lang['StripePayments.!error.oauth.account_check_failed'] = 'Das Konto, zu dem Ihre API-Schlüssel gehören, konnte nicht verifiziert werden, daher hat sich nichts geändert. Bitte versuchen Sie es erneut.';
$lang['StripePayments.!error.oauth.account_mismatch'] = 'Das ist nicht das Stripe-Konto, das Ihre API-Schlüssel verwenden, daher hat sich nichts geändert. Um zu diesem Konto zu wechseln, wählen Sie „Anderes Konto verwenden“.';
$lang['StripePayments.!error.oauth.convert_no_key'] = 'Es gibt keine API-Schlüssel, zwischen denen man wechseln könnte, daher hat sich nichts geändert. Verwenden Sie stattdessen „Mit Stripe verbinden“.';
$lang['StripePayments.!error.oauth.extras_invalid'] = 'Anfrage nicht erkannt. Lade die Seite neu und versuche es erneut.';
$lang['StripePayments.!error.oauth.key_unrecognized'] = 'Dieser Schlüssel kann nicht direkt ausgetauscht werden, daher hat sich nichts geändert. Wählen Sie stattdessen „Anderes Konto verwenden“.';
$lang['StripePayments.!error.oauth.keys_stored'] = 'Dieses Zahlungsgateway verwendet API-Schlüssel, daher hat sich nichts geändert. Wählen Sie „Zu Stripe Connect wechseln“ oder „Ein anderes Konto verwenden“.';
$lang['StripePayments.!error.oauth.mode_mismatch'] = 'Diese Autorisierung stimmt nicht mit dem Modus Ihrer API-Schlüssel (Live oder Test) überein, daher hat sich nichts geändert.';
$lang['StripePayments.!error.payment_method_microdeposit_failed'] = 'Wir konnten keine Einzahlungen auf dieses Bankkonto vornehmen. Bitte überprüfen Sie die Kontodaten und versuchen Sie es erneut.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_attempts_exceeded'] = 'Sie haben die zulässige Anzahl an Verifizierungsversuchen überschritten. Bitte entfernen Sie dieses Zahlungskonto und fügen Sie es erneut hinzu.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_timeout'] = 'Dieses Bankkonto wurde nicht innerhalb der zulässigen Frist verifiziert. Bitte entfernen Sie dieses Zahlungskonto und fügen Sie es erneut hinzu.';
$lang['StripePayments.!error.publishable_key.empty'] = 'Bitte geben Sie einen veröffentlichbaren Schlüssel ein.';
$lang['StripePayments.!error.secret_key.empty'] = 'Bitte geben Sie einen geheimen Schlüssel ein.';
$lang['StripePayments.!error.secret_key.valid'] = 'Die Verbindung zur Stripe-API kann mit dem angegebenen geheimen Schlüssel nicht hergestellt werden.';
$lang['StripePayments.!error.setup_intent_missing'] = 'Die Bankkontobestätigung konnte nicht gefunden werden. Bitte löschen Sie dieses Zahlungskonto und fügen Sie es erneut hinzu.';
$lang['StripePayments.!error.verification_incomplete'] = 'Dieses Bankkonto konnte nicht verifiziert werden. Bitte überprüfen Sie die eingegebenen Angaben und versuchen Sie es erneut.';
$lang['StripePayments.ach_form.collect_button'] = 'Bankkonto verknüpfen';
$lang['StripePayments.ach_form.collect_cancelled'] = 'Es wurde kein Bankkonto verknüpft. Bitte versuchen Sie es erneut.';
$lang['StripePayments.ach_form.collect_notice'] = 'Verbinden Sie Ihr Bankkonto, um Zahlungen zu autorisieren. Sie können sich bei Ihrer Bank anmelden, um die Verbindung sofort herzustellen, oder Ihre Kontonummer und Bankleitzahl manuell eingeben.';
$lang['StripePayments.ach_form.collect_requirements'] = 'Geben Sie oben Ihren Namen und Ihre Rechnungsadresse ein, um ein Bankkonto zu verknüpfen.';
$lang['StripePayments.ach_form.confirm_failed'] = 'Dieses Bankkonto konnte nicht autorisiert werden. Bitte versuchen Sie erneut, es zu verknüpfen.';
$lang['StripePayments.ach_form.current_account'] = 'Aktuelles Bankkonto: %1$s, endend mit %2$s';
$lang['StripePayments.ach_form.field_account_number'] = 'Kontonummer';
$lang['StripePayments.ach_form.field_first_deposit'] = 'Erste Einzahlung';
$lang['StripePayments.ach_form.field_holder_type'] = 'Typ des Halters';
$lang['StripePayments.ach_form.field_holder_type_company'] = 'Unternehmen';
$lang['StripePayments.ach_form.field_holder_type_individual'] = 'Einzelne';
$lang['StripePayments.ach_form.field_routing_number'] = 'Routing-Nummer';
$lang['StripePayments.ach_form.field_second_deposit'] = 'Zweite Einzahlung';
$lang['StripePayments.ach_form.field_type'] = 'Konto-Typ';
$lang['StripePayments.ach_form.legacy_notice'] = 'Dieses Bankkonto wurde über eine ältere Integration gespeichert, die nicht mehr unterstützt wird. Bitte verbinden Sie Ihr Bankkonto erneut, um weiterhin damit bezahlen zu können.';
$lang['StripePayments.ach_form.mandate_accept'] = 'Akzeptieren und fortfahren';
$lang['StripePayments.ach_form.mandate_authorization'] = 'Indem Sie auf „Akzeptieren und fortfahren“ klicken, ermächtigen Sie %1$s, das oben angegebene Bankkonto mit allen fälligen Beträgen zu belasten, die sich aus Ihrer Nutzung der Dienste von %1$s und/oder dem Kauf von Produkten über %1$s ergeben, gemäß den Bestimmungen der Website %1$s, bis diese Ermächtigung widerrufen wird. Sie können diese Ermächtigung jederzeit ändern oder widerrufen, indem Sie dies %1$s mit einer Frist von 30 (dreißig) Tagen mitteilen.';
$lang['StripePayments.ach_form.mandate_future_usage'] = 'Wenn Sie die Dienste von %1$s in Anspruch nehmen oder regelmäßig zusätzliche Produkte gemäß den Bedingungen von %1$s erwerben, ermächtigen Sie %1$s, Ihr Bankkonto regelmäßig zu belasten. Zahlungen, die nicht unter die oben genehmigten regelmäßigen Abbuchungen fallen, werden nur nach Ihrer Genehmigung abgebucht.';
$lang['StripePayments.ach_form.not_collected'] = 'Bitte verknüpfen Sie Ihr Bankkonto und stimmen Sie der Einwilligung zu, bevor Sie fortfahren.';
$lang['StripePayments.ach_form.pending_microdeposits'] = 'Ihr Bankkonto wurde verknüpft. Wir werden innerhalb von 1–2 Werktagen eine kleine Überweisung darauf vornehmen, die Sie bestätigen müssen, bevor das Konto genutzt werden kann.';
$lang['StripePayments.ach_form.replace_button'] = 'Verwenden Sie ein anderes Bankkonto';
$lang['StripePayments.ach_form.verification_notice'] = 'Das derzeit hinterlegte Bankkonto wurde noch nicht verifiziert. Wenn Sie unten neue Bankkontodaten eingeben, werden diese die bisherigen ersetzen.';
$lang['StripePayments.ach_form.verified'] = 'Ihr Bankkonto wurde verknüpft und verifiziert.';
$lang['StripePayments.ach_form.working'] = 'Bitte warten Sie...';
$lang['StripePayments.ach_verification_form.amounts_notice'] = 'Falls Ihre Bank anstelle eines Bestätigungscodes zwei kleine Einzahlungen ausweist, lassen Sie das obige Feld leer und geben Sie die Einzahlungsbeträge unten in Cent ein.';
$lang['StripePayments.ach_verification_form.field_descriptor_code'] = 'Bestätigungscode';
$lang['StripePayments.ach_verification_form.field_first_deposit'] = 'Erste Einzahlung';
$lang['StripePayments.ach_verification_form.field_second_deposit'] = 'Zweite Einzahlung';
$lang['StripePayments.ach_verification_form.notice'] = 'Wir haben eine kleine Einzahlung auf Ihr Bankkonto vorgenommen. Geben Sie den 6-stelligen Code aus Ihrem Kontoauszug ein, um das Konto zu verifizieren.';
$lang['StripePayments.ach_verification_form.placeholder_descriptor_code'] = 'SM11AA';
$lang['StripePayments.ach_verification_form.tooltip_descriptor_code'] = 'Dieser 6-stellige Code beginnt mit „SM“ und erscheint in der Beschreibung einer Einzahlung in Höhe von 0,01 $ auf Ihrem Kontoauszug.';
$lang['StripePayments.charge_description'] = 'Gebühr für %1$s';
$lang['StripePayments.charge_description_default'] = 'Entgelt für einen bestimmten Betrag';
$lang['StripePayments.description'] = 'Verwendet Stripe Elements und die API für Zahlungsanfragen, um automatisch 3D Secure und SCA zu verarbeiten und Kreditkarten direkt über Stripe zu senden';
$lang['StripePayments.heading_legacy_ach_accounts'] = 'Alte Bankkonten';
$lang['StripePayments.heading_migrate_accounts'] = 'Alte Zahlungskonten migrieren';
$lang['StripePayments.india_mandate_max_amount'] = 'Maximaler Betrag für wiederkehrende Abbuchungen (Indien)';
$lang['StripePayments.india_mandate_max_amount_note'] = 'Erforderlich, um automatische wiederkehrende Abbuchungen für in Indien ausgestellte Karten zu aktivieren. Dies ist der Höchstbetrag, der einer solchen Karte bei einer einzelnen zukünftigen Zahlung außerhalb einer Sitzung in der jeweils verarbeiteten Währung belastet werden darf. Lassen Sie das Feld leer, damit indische Karten ohne Registrierung für automatische wiederkehrende Abbuchungen gespeichert werden können.';
$lang['StripePayments.migrate_accounts'] = 'Konten migrieren';
$lang['StripePayments.name'] = 'Streifenzahlungen';
$lang['StripePayments.oauth.api_keys'] = 'Verwendung von API-Schlüsseln';
$lang['StripePayments.oauth.badge_live'] = 'Live';
$lang['StripePayments.oauth.badge_test'] = 'Test';
$lang['StripePayments.oauth.connect'] = 'Mit Stripe verbinden';
$lang['StripePayments.oauth.connect_test'] = 'Stattdessen im Sandbox-/Testmodus einrichten';
$lang['StripePayments.oauth.connect_text'] = 'Verbinden Sie Ihr Stripe-Konto, um Zahlungen entgegenzunehmen. Ihre Anmeldedaten werden automatisch verwaltet, sodass Sie keine API-Schlüssel kopieren oder regelmäßig aktualisieren müssen.';
$lang['StripePayments.oauth.connected'] = 'Mit Stripe-Konto verbunden %1$s';
$lang['StripePayments.oauth.convert'] = 'Zu Stripe Connect wechseln';
$lang['StripePayments.oauth.convert_restricted'] = 'Eingeschränkte Schlüssel können nicht direkt auf Stripe Connect umgestellt werden.';
$lang['StripePayments.oauth.convert_text'] = 'Wechseln Sie zu Stripe Connect, um die Verwaltung von Schlüsseln zu beenden. Ihr Konto und Ihre gespeicherten Zahlungsmethoden bleiben erhalten.';
$lang['StripePayments.oauth.disconnect'] = 'Trennen';
$lang['StripePayments.oauth.modal_cancel'] = 'Abbrechen';
$lang['StripePayments.oauth.modal_disconnect_text'] = 'Dadurch wird Blestas Zugriff auf Ihr Stripe-Konto widerrufen und das Zahlungsgateway bleibt unkonfiguriert, sodass keine weiteren Zahlungen verarbeitet werden können, bis es erneut eingerichtet wird. Die gespeicherten Zahlungsmethoden Ihrer Kunden bleiben in Ihrem Stripe-Konto erhalten und funktionieren wieder, sobald Sie die Verbindung zu demselben Konto wiederherstellen.';
$lang['StripePayments.oauth.modal_disconnect_title'] = 'Von Stripe trennen';
$lang['StripePayments.oauth.modal_reconnect_count'] = '%1$s Gespeicherte Zahlungsmethoden funktionieren nur mit dem aktuellen Konto.';
$lang['StripePayments.oauth.modal_reconnect_count_one'] = 'Eine gespeicherte Zahlungsmethode funktioniert nur mit dem aktuellen Konto.';
$lang['StripePayments.oauth.modal_reconnect_submit'] = 'Weiter zu Stripe';
$lang['StripePayments.oauth.modal_reconnect_test'] = 'Testmodus verwenden';
$lang['StripePayments.oauth.modal_reconnect_text'] = 'Wählen Sie ein Konto bei Stripe aus. Die aktuelle Verbindung bleibt bestehen, bis Sie den Vorgang abgeschlossen haben.';
$lang['StripePayments.oauth.modal_reconnect_title'] = 'Erneut mit Stripe verbinden';
$lang['StripePayments.oauth.modal_replace_count'] = '%1$s Gespeicherte Zahlungsmethoden funktionieren dann nicht mehr.';
$lang['StripePayments.oauth.modal_replace_count_one'] = '1 gespeicherte Zahlungsmethode funktioniert dann nicht mehr.';
$lang['StripePayments.oauth.modal_replace_submit'] = 'Weiter zu Stripe';
$lang['StripePayments.oauth.modal_replace_text'] = 'Ihre API-Schlüssel werden durch die des von Ihnen autorisierten Kontos ersetzt. Gespeicherte Zahlungsmethoden bleiben dem aktuellen Konto zugeordnet und funktionieren nicht mit dem neuen Konto.';
$lang['StripePayments.oauth.modal_replace_title'] = 'Ein anderes Stripe-Konto verwenden';
$lang['StripePayments.oauth.pending'] = 'Eine Stripe-Autorisierung wird gerade durchgeführt.';
$lang['StripePayments.oauth.pending_cancel'] = 'Abbrechen';
$lang['StripePayments.oauth.pending_connected'] = 'Eine Stripe-Autorisierung wird gerade durchgeführt. Die aktuelle Verbindung bleibt bis zum Abschluss des Vorgangs bestehen.';
$lang['StripePayments.oauth.reconnect'] = 'Erneut verbinden';
$lang['StripePayments.oauth.recovery'] = 'Die Verbindung zu Stripe wurde getrennt. Klicken Sie auf „Mit Stripe verbinden“, um die Einrichtung abzuschließen. Wenn Sie die Verbindung zu demselben Stripe-Konto wiederherstellen, werden die gespeicherten Zahlungsmethoden Ihrer Kunden wiederhergestellt.';
$lang['StripePayments.oauth.replace'] = 'Ein anderes Konto verwenden';
$lang['StripePayments.oauth.revocation_pending'] = 'Das zuvor verknüpfte Stripe-Konto %1$s konnte nicht getrennt werden. Versuchen Sie es erneut oder entfernen Sie es aus Ihrem Stripe-Dashboard.';
$lang['StripePayments.oauth.revocation_retry'] = 'Erneut versuchen';
$lang['StripePayments.oauth.use_api_keys'] = 'Verwenden Sie stattdessen API-Schlüssel';
$lang['StripePayments.publishable_key'] = 'API-veröffentlichbarer Schlüssel';
$lang['StripePayments.request_three_d_secure'] = 'Ablauf der 3D-Secure-Authentifizierung';
$lang['StripePayments.request_three_d_secure_automatic'] = 'Erlauben Sie Stripe zu bestimmen, wann eine 3D-Secure-Abfrage erfolgen soll';
$lang['StripePayments.request_three_d_secure_challenge'] = 'Präsentieren Sie die 3D-Secure-Herausforderung, wenn ein Client eine Zahlungsmethode speichert oder eine Zahlungsmethode verarbeitet (gespeichert oder nicht gespeichert)';
$lang['StripePayments.request_three_d_secure_frictionless'] = 'Präsentieren Sie eine 3D-Secure-Herausforderung, wenn ein Client eine Zahlungsmethode speichert oder eine nicht gespeicherte Zahlungsmethode verarbeitet.';
$lang['StripePayments.request_three_d_secure_note'] = 'Wenn Sie ein Stripe-Benutzer mit Sitz in Indien sind, müssen Sie vor dem Speichern einer neuen Karte mit Stripe immer eine 3D Secure (3DS)-Authentifizierung durchführen.';
$lang['StripePayments.secret_key'] = 'API-Geheimschlüssel';
$lang['StripePayments.text_accounts_remaining'] = 'Verbleibende Konten: %1$s';
$lang['StripePayments.text_legacy_ach_accounts'] = 'Diese Konten werden weiterhin wie gewohnt belastet und erfordern keine sofortigen Maßnahmen. Eine automatische Umstellung ist nicht möglich, da Stripe es nicht zulässt, dass ein gespeichertes Bankkonto im Namen eines Kunden erneut hinterlegt wird. Um einen Kunden auf die aktuelle Integration umzustellen, bitten Sie ihn, das Bankkonto zu entfernen und erneut hinzuzufügen.';
$lang['StripePayments.text_migrate_accounts'] = 'Sie können Zahlungskonten, die vom alten Stripe-Gateway extern gespeichert wurden, automatisch zu diesem Stripe Payments-Gateway migrieren. Konten, die nicht extern gespeichert sind, müssen durch manuelles Anlegen neuer Zahlungskonten migriert werden. Um Zeitüberschreitungen zu vermeiden, werden die Migrationen in Stapeln von %1$s durchgeführt. Führen Sie diesen Vorgang so oft wie nötig aus, um alle Zahlungskonten zu migrieren.';
$lang['StripePayments.tooltip_india_mandate_max_amount'] = 'Gemäß den Vorschriften der RBI muss der Kunde bei wiederkehrenden (außerhalb der Geschäftszeiten erfolgenden) Abbuchungen von indischen Karten, die diesen Betrag überschreiten, die Zahlung gesondert autorisieren.';
$lang['StripePayments.tooltip_publishable_key'] = 'Ihr API-Veröffentlichungsschlüssel ist entweder für den Live- oder den Testmodus bestimmt. Stellen Sie sicher, dass Sie den richtigen Schlüssel verwenden.';
$lang['StripePayments.tooltip_secret_key'] = 'Ihr API-Geheimschlüssel ist entweder für den Live- oder den Testmodus bestimmt. Stellen Sie sicher, dass Sie den richtigen Schlüssel verwenden.';
$lang['StripePayments.warning_legacy_ach_accounts'] = '%1$s Bankkonten werden weiterhin mithilfe einer Integration gespeichert, die Stripe als veraltet eingestuft hat.';
$lang['StripePayments.warning_migrate_accounts'] = 'Deinstallieren Sie das alte Stripe-Gateway nicht, bevor Sie dieses Migrationstool verwendet haben. Andernfalls wird das Tool unzugänglich.';
$lang['StripePayments.webhook'] = 'Stripe Webhook';
$lang['StripePayments.webhook_note'] = 'Es wird empfohlen, die folgende URL als Webhook für die Ereignisse "payment_intent" und "charge" in Ihrem Stripe-Konto zu konfigurieren.';


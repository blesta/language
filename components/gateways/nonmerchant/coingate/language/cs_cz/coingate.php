<?php
/**
 * Coingate
 *
 * @package blesta
 * @subpackage blesta.language.cs_cz
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Coingate.!error.api_key.empty'] = 'Klíč API nemůže být prázdný';
$lang['Coingate.!error.api_secret.empty'] = 'API Secret nemůže být prázdné';
$lang['Coingate.!error.app_id.empty'] = 'ID APP nesmí být prázdné.';
$lang['Coingate.!error.client.invalid'] = 'Objednávka CoinGate neodkazuje na platného klienta.';
$lang['Coingate.!error.failed.response'] = 'Transakci nebylo možné zpracovat.';
$lang['Coingate.!error.invoices.invalid'] = 'Faktury, na které odkazuje objednávka CoinGate, nebylo možné ověřit, a proto nebyla platba zaúčtována.';
$lang['Coingate.!error.order.malformed'] = 'Objednávka CoinGate načtená za účelem ověření je neúplná.';
$lang['Coingate.!error.order.missing'] = 'V oznámení nebyla uvedena žádná objednávka přes CoinGate.';
$lang['Coingate.!error.order.not_found'] = 'CoinGate uvádí, že neexistuje žádná objednávka s ID uvedeným v oznámení.';
$lang['Coingate.!error.order.unavailable'] = 'Objednávku CoinGate se nepodařilo načíst za účelem ověření. Zkuste odeslat oznámení znovu.';
$lang['Coingate.!error.payment.canceled'] = 'Transakce je zrušena a nemohla být zpracována.';
$lang['Coingate.!error.payment.expired'] = 'Platnost transakce vypršela a nemohla být zpracována.';
$lang['Coingate.!error.payment.invalid'] = 'Transakce je neplatná a nemohla být zpracována.';
$lang['Coingate.!error.token.invalid'] = 'Token pro zpětné volání není pro objednávku CoinGate platný.';
$lang['Coingate.api_key'] = 'Klíč API';
$lang['Coingate.api_secret'] = 'Tajemství API';
$lang['Coingate.app_id'] = 'ID APLIKACE APP';
$lang['Coingate.buildprocess.submit'] = 'CoinGate.com';
$lang['Coingate.coingate_environment'] = 'Prostředí CoinGate';
$lang['Coingate.description'] = 'Plaťte Bitcoinem nebo Altcoiny přes CoinGate.com';
$lang['Coingate.environment_note'] = 'Povolte "sandbox" pro testování na sandbox.coingate.com. Vezměte prosím na vědomí, že pro režim sandbox musíte vygenerovat samostatné pověření API na sandbox.coingate.com. Pověření API vygenerovaná na webu coingate.com nebudou pro režim sandbox fungovat.';
$lang['Coingate.environment.live'] = 'živě';
$lang['Coingate.environment.sandbox'] = 'sandbox';
$lang['Coingate.name'] = 'CoinGate.com';
$lang['Coingate.receive_currency'] = 'Měna výplaty';
$lang['Coingate.receive_currency_note'] = 'Měna, kterou chcete obdržet při výběru u CoinGate.
										   Vezměte prosím na vědomí, že pokud zvolíte EUR nebo USD, budete požádáni o ověření.
										   před provedením výběru u CoinGate.';
$lang['Coingate.receive_currency.btc'] = 'Bitcoin ฿';
$lang['Coingate.receive_currency.eur'] = 'Euro €';
$lang['Coingate.receive_currency.usd'] = 'Americké dolary $';


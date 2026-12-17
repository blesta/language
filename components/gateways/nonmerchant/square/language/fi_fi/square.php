<?php
/**
 * Square
 *
 * @package blesta
 * @subpackage blesta.language.fi_fi
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['Square.!error.access_token.valid'] = 'Sinun on syötettävä kelvollinen pääsytunnus.';
$lang['Square.!error.application_id.valid'] = 'Sinun on syötettävä kelvollinen sovellustunnus.';
$lang['Square.!error.location_id.valid'] = 'Sinun on syötettävä kelvollinen sijaintitunnus.';
$lang['Square.!error.webhook.order'] = 'Webhook-maksussa mainittua tilausta ei voitu hakea.';
$lang['Square.!error.webhook.payment'] = 'Webhookin viittaamaa maksua ei voitu hakea.';
$lang['Square.!error.webhook.signature'] = 'Webhook-pyynnön allekirjoitusta ei voitu vahvistaa.';
$lang['Square.!tooltip.webhook_signature_key'] = 'Tämä on pakollinen vain, jos määrität webhookin tälle yhdyskäytävälle Squaren hallintapaneelissa. Jätä kenttä tyhjäksi, jos haluat käyttää yksinomaan uudelleenohjaukseen perustuvaa vahvistusta.';
$lang['Square.access_token'] = 'Käyttöoikeustunnus';
$lang['Square.application_id'] = 'Sovellustunnus';
$lang['Square.buildprocess.submit'] = 'Maksa Square-palvelulla';
$lang['Square.description'] = 'Square, Inc. on rahoituspalveluita, kauppiaiden palveluita ja mobiilimaksuja tarjoava yritys, jonka pääkonttori sijaitsee San Franciscossa, Kaliforniassa. Yrityksellä on vahva asiakaskunta pienyritysten keskuudessa.';
$lang['Square.location_id'] = 'Sijaintitunnus';
$lang['Square.name'] = 'Square';
$lang['Square.webhook'] = 'Square Webhook';
$lang['Square.webhook_note'] = 'Valinnainen. Jos haluat vahvistaa maksut silloinkin, kun asiakas ei enää palaa tälle sivustolle, tilaa Square-hallintapaneelissa webhook tapahtumille payment.created ja payment.updated käyttämällä seuraavaa URL-osoitetta ja liitä sen allekirjoitusavain yllä olevaan kenttään. Jätä allekirjoitusavain tyhjäksi, jos haluat jatkaa pelkän uudelleenohjauksen perustuvan vahvistuksen käyttöä.';
$lang['Square.webhook_signature_key'] = 'Webhook-allekirjoitusavain (valinnainen)';


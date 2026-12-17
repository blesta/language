<?php
/**
 * Stripe Payments
 *
 * @package blesta
 * @subpackage blesta.language.es_es
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['StripePayments.!error.account_customer_mismatch'] = 'Esta cuenta bancaria no está vinculada a tu cuenta y no se puede utilizar.';
$lang['StripePayments.!error.ach.invalid_account'] = 'No se ha podido encontrar la cuenta bancaria de este cliente.';
$lang['StripePayments.!error.ach.unverified'] = 'No se ha podido verificar la cuenta bancaria. Por favor, comprueba los importes de los ingresos e inténtalo de nuevo.';
$lang['StripePayments.!error.auth'] = 'La puerta de enlace no ha podido autenticarse.';
$lang['StripePayments.!error.bank_account_unverified'] = 'Debe verificar su cuenta bancaria antes de poder utilizarla para efectuar un pago.';
$lang['StripePayments.!error.india_mandate_max_amount.format'] = 'Introduce un importe válido para el cargo periódico máximo.';
$lang['StripePayments.!error.invalid_request_error'] = 'La pasarela de pago ha devuelto un error al procesar la solicitud.';
$lang['StripePayments.!error.oauth.account_check_failed'] = 'No se ha podido verificar la cuenta a la que pertenecen tus claves de API, por lo que no se ha producido ningún cambio. Inténtalo de nuevo.';
$lang['StripePayments.!error.oauth.account_mismatch'] = 'Esa no es la cuenta de Stripe que utilizan tus claves API, así que no ha cambiado nada. Para cambiar a esa cuenta, selecciona «Utilizar otra cuenta».';
$lang['StripePayments.!error.oauth.convert_no_key'] = 'No hay claves API entre las que cambiar, así que no ha cambiado nada. Utiliza «Conectar con Stripe» en su lugar.';
$lang['StripePayments.!error.oauth.extras_invalid'] = 'No se ha reconocido la solicitud. Actualiza la página e inténtalo de nuevo.';
$lang['StripePayments.!error.oauth.key_unrecognized'] = 'Esta clave no se puede cambiar sin desmontarla, así que no ha cambiado nada. Elige «Usar otra cuenta» en su lugar.';
$lang['StripePayments.!error.oauth.keys_stored'] = 'Esta pasarela utiliza claves de API, por lo que no ha cambiado nada. Elige entre «Cambiar a Stripe Connect» o «Utilizar otra cuenta».';
$lang['StripePayments.!error.oauth.mode_mismatch'] = 'Esa autorización no coincide con el modo de tus claves API (productivo o de prueba), por lo que no ha cambiado nada.';
$lang['StripePayments.!error.payment_method_microdeposit_failed'] = 'No hemos podido realizar el ingreso en esta cuenta bancaria. Por favor, comprueba los datos de la cuenta e inténtalo de nuevo.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_attempts_exceeded'] = 'Has superado el número de intentos de verificación permitidos. Por favor, elimina esta cuenta de pago y añádela de nuevo.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_timeout'] = 'Esta cuenta bancaria no se ha verificado dentro del plazo establecido. Por favor, elimina esta cuenta de pago y añádela de nuevo.';
$lang['StripePayments.!error.publishable_key.empty'] = 'Introduzca una clave publicable.';
$lang['StripePayments.!error.secret_key.empty'] = 'Introduzca una clave secreta.';
$lang['StripePayments.!error.secret_key.valid'] = 'No se puede conectar a la API de Stripe utilizando la clave secreta proporcionada.';
$lang['StripePayments.!error.setup_intent_missing'] = 'No se ha podido encontrar la verificación de la cuenta bancaria. Elimina esta cuenta de pago y añádela de nuevo.';
$lang['StripePayments.!error.verification_incomplete'] = 'No se ha podido verificar esta cuenta bancaria. Comprueba los datos que has introducido e inténtalo de nuevo.';
$lang['StripePayments.ach_form.collect_button'] = 'Vincular cuenta bancaria';
$lang['StripePayments.ach_form.collect_cancelled'] = 'No se ha vinculado ninguna cuenta bancaria. Inténtalo de nuevo.';
$lang['StripePayments.ach_form.collect_notice'] = 'Vincula tu cuenta bancaria para autorizar los pagos. Puedes iniciar sesión en tu banco para vincularla al instante o introducir manualmente los números de cuenta y de ruta.';
$lang['StripePayments.ach_form.collect_requirements'] = 'Introduce tu nombre y tu dirección de facturación en el campo de arriba para vincular una cuenta bancaria.';
$lang['StripePayments.ach_form.confirm_failed'] = 'No se ha podido autorizar esta cuenta bancaria. Intenta volver a vincularla.';
$lang['StripePayments.ach_form.current_account'] = 'Cuenta bancaria actual: %1$s que termina en %2$s';
$lang['StripePayments.ach_form.field_account_number'] = 'Número de cuenta';
$lang['StripePayments.ach_form.field_first_deposit'] = 'Primer depósito';
$lang['StripePayments.ach_form.field_holder_type'] = 'Tipo de soporte';
$lang['StripePayments.ach_form.field_holder_type_company'] = 'Empresa';
$lang['StripePayments.ach_form.field_holder_type_individual'] = 'Individual';
$lang['StripePayments.ach_form.field_routing_number'] = 'Número de ruta';
$lang['StripePayments.ach_form.field_second_deposit'] = 'Segundo depósito';
$lang['StripePayments.ach_form.field_type'] = 'Tipo de cuenta';
$lang['StripePayments.ach_form.legacy_notice'] = 'Esta cuenta bancaria se guardó mediante una integración anterior que ya no es compatible. Por favor, vuelve a vincular tu cuenta bancaria para seguir pagando con ella.';
$lang['StripePayments.ach_form.mandate_accept'] = 'Aceptar y continuar';
$lang['StripePayments.ach_form.mandate_authorization'] = 'Al hacer clic en «Aceptar y continuar», autorizas a %1$s a realizar un cargo en la cuenta bancaria indicada anteriormente por cualquier importe adeudado en concepto de gastos derivados de tu uso de los servicios de %1$s y/o de la compra de productos en %1$s, de conformidad con el sitio web %1$s y sus condiciones, hasta que se revoque esta autorización. Puedes modificar o cancelar esta autorización en cualquier momento enviando un aviso a %1$s con 30 (treinta) días de antelación.';
$lang['StripePayments.ach_form.mandate_future_usage'] = 'Si utiliza los servicios de %1$s o adquiere productos adicionales periódicamente de conformidad con las condiciones de %1$s, autoriza a %1$s a realizar cargos periódicos en su cuenta bancaria. Los pagos que queden fuera de los débitos periódicos autorizados anteriormente sólo se cargarán una vez obtenida su autorización.';
$lang['StripePayments.ach_form.not_collected'] = 'Por favor, vincula tu cuenta bancaria y acepta la autorización antes de continuar.';
$lang['StripePayments.ach_form.pending_microdeposits'] = 'Tu cuenta bancaria ya está vinculada. Enviaremos un pequeño ingreso a dicha cuenta en un plazo de 1 a 2 días laborables, que deberás confirmar antes de poder utilizarla.';
$lang['StripePayments.ach_form.replace_button'] = 'Utiliza otra cuenta bancaria';
$lang['StripePayments.ach_form.verification_notice'] = 'La cuenta bancaria que figura actualmente en nuestros registros no ha sido verificada. Si introduces los datos de una nueva cuenta bancaria a continuación, se sustituirá por esta.';
$lang['StripePayments.ach_form.verified'] = 'Tu cuenta bancaria ya está vinculada y verificada.';
$lang['StripePayments.ach_form.working'] = 'Por favor, espera...';
$lang['StripePayments.ach_verification_form.amounts_notice'] = 'Si tu banco muestra dos pequeños ingresos en lugar de un código de verificación, deja en blanco el campo de arriba e introduce a continuación los importes de los ingresos en céntimos.';
$lang['StripePayments.ach_verification_form.field_descriptor_code'] = 'Código de verificación';
$lang['StripePayments.ach_verification_form.field_first_deposit'] = 'Primer depósito';
$lang['StripePayments.ach_verification_form.field_second_deposit'] = 'Segundo depósito';
$lang['StripePayments.ach_verification_form.notice'] = 'Hemos ingresado una pequeña cantidad en tu cuenta bancaria. Introduce el código de 6 dígitos que figura en tu extracto bancario para verificar la cuenta.';
$lang['StripePayments.ach_verification_form.placeholder_descriptor_code'] = 'SM11AA';
$lang['StripePayments.ach_verification_form.tooltip_descriptor_code'] = 'Este código de 6 caracteres comienza por «SM» y aparece en la descripción de un ingreso de 0,01 $ en tu extracto.';
$lang['StripePayments.charge_description'] = 'Cargo por %1$s';
$lang['StripePayments.charge_description_default'] = 'Cargo por importe especificado';
$lang['StripePayments.description'] = 'Utiliza elementos de Stripe y la API de solicitud de pago para gestionar automáticamente 3D Secure y SCA para enviar tarjetas de crédito directamente a través de Stripe.';
$lang['StripePayments.heading_legacy_ach_accounts'] = 'Cuentas bancarias antiguas';
$lang['StripePayments.heading_migrate_accounts'] = 'Migrar cuentas de pago antiguas';
$lang['StripePayments.india_mandate_max_amount'] = 'Importe máximo de los cargos recurrentes (India)';
$lang['StripePayments.india_mandate_max_amount_note'] = 'Es obligatorio para habilitar los cobros periódicos automáticos en tarjetas emitidas en la India. Este es el importe máximo que se podrá cobrar en dicha tarjeta en cualquier pago futuro fuera de sesión, en la divisa en la que se procese la transacción. Déjalo en blanco para permitir que las tarjetas indias se guarden sin necesidad de registrarse para los cobros periódicos automáticos.';
$lang['StripePayments.migrate_accounts'] = 'Migrar cuentas';
$lang['StripePayments.name'] = 'Pagos con Stripe';
$lang['StripePayments.oauth.api_keys'] = 'Uso de claves API';
$lang['StripePayments.oauth.badge_live'] = 'En directo';
$lang['StripePayments.oauth.badge_test'] = 'Prueba';
$lang['StripePayments.oauth.connect'] = 'Conéctate con Stripe';
$lang['StripePayments.oauth.connect_test'] = 'Configúralo en modo de prueba o «sandbox» en su lugar';
$lang['StripePayments.oauth.connect_text'] = 'Conecta tu cuenta de Stripe para empezar a aceptar pagos. Tus credenciales se gestionan automáticamente, por lo que no hay que copiar ni renovar ninguna clave API.';
$lang['StripePayments.oauth.connected'] = 'Conectado a la cuenta de Stripe %1$s';
$lang['StripePayments.oauth.convert'] = 'Cambiar a Stripe Connect';
$lang['StripePayments.oauth.convert_restricted'] = 'Las claves restringidas no se pueden migrar directamente a Stripe Connect.';
$lang['StripePayments.oauth.convert_text'] = 'Cambia a Stripe Connect para dejar de gestionar claves. Se conservarán tu cuenta y los métodos de pago guardados.';
$lang['StripePayments.oauth.disconnect'] = 'Desconectar';
$lang['StripePayments.oauth.modal_cancel'] = 'Cancelar';
$lang['StripePayments.oauth.modal_disconnect_text'] = 'Esto revoca el acceso de Blesta a tu cuenta de Stripe y deja la pasarela sin configurar, por lo que no se podrán procesar más pagos hasta que se vuelva a configurar. Los métodos de pago guardados de tus clientes permanecen en tu cuenta de Stripe y volverán a funcionar si te vuelves a conectar a la misma cuenta.';
$lang['StripePayments.oauth.modal_disconnect_title'] = 'Desconectarse de Stripe';
$lang['StripePayments.oauth.modal_reconnect_count'] = '%1$s Los medios de pago guardados solo funcionan con la cuenta corriente.';
$lang['StripePayments.oauth.modal_reconnect_count_one'] = 'Solo se puede utilizar un método de pago guardado con la cuenta actual.';
$lang['StripePayments.oauth.modal_reconnect_submit'] = 'Continuar en Stripe';
$lang['StripePayments.oauth.modal_reconnect_test'] = 'Utilizar el modo de prueba';
$lang['StripePayments.oauth.modal_reconnect_text'] = 'Elige una cuenta en Stripe. La conexión actual seguirá funcionando hasta que termines.';
$lang['StripePayments.oauth.modal_reconnect_title'] = 'Vuelve a conectarte a Stripe';
$lang['StripePayments.oauth.modal_replace_count'] = '%1$s Los métodos de pago guardados dejarán de funcionar.';
$lang['StripePayments.oauth.modal_replace_count_one'] = 'Un método de pago guardado dejará de funcionar.';
$lang['StripePayments.oauth.modal_replace_submit'] = 'Continuar en Stripe';
$lang['StripePayments.oauth.modal_replace_text'] = 'Tus claves de API se sustituirán por las de la cuenta que autorices. Los métodos de pago guardados permanecerán asociados a la cuenta actual y no funcionarán con la nueva.';
$lang['StripePayments.oauth.modal_replace_title'] = 'Utiliza otra cuenta de Stripe';
$lang['StripePayments.oauth.pending'] = 'Se está llevando a cabo una autorización de Stripe.';
$lang['StripePayments.oauth.pending_cancel'] = 'Cancelar';
$lang['StripePayments.oauth.pending_connected'] = 'Se está llevando a cabo una autorización de Stripe. La conexión actual seguirá activa hasta que finalice el proceso.';
$lang['StripePayments.oauth.reconnect'] = 'Volver a conectarse';
$lang['StripePayments.oauth.recovery'] = 'Stripe está desconectado. Haz clic en «Conectar con Stripe» para finalizar la configuración. Al volver a conectarte a la misma cuenta de Stripe, se recuperarán los métodos de pago guardados de tus clientes.';
$lang['StripePayments.oauth.replace'] = 'Utiliza otra cuenta';
$lang['StripePayments.oauth.revocation_pending'] = 'No se ha podido desconectar la cuenta de Stripe conectada anteriormente: %1$s. Inténtalo de nuevo o elimínala de tu panel de control de Stripe.';
$lang['StripePayments.oauth.revocation_retry'] = 'Volver a intentarlo';
$lang['StripePayments.oauth.use_api_keys'] = 'Utiliza claves API en su lugar';
$lang['StripePayments.publishable_key'] = 'Clave publicable API';
$lang['StripePayments.request_three_d_secure'] = 'Flujo de autenticación 3D Secure';
$lang['StripePayments.request_three_d_secure_automatic'] = 'Permitir que Stripe determine cuándo presentar un desafío 3D Secure';
$lang['StripePayments.request_three_d_secure_challenge'] = 'Presentar el desafío 3D Secure siempre que un cliente guarde un método de pago o procese un método de pago (almacenado o no almacenado)';
$lang['StripePayments.request_three_d_secure_frictionless'] = 'Presentar el desafío 3D Secure siempre que un cliente guarde un método de pago o procese un método de pago no almacenado.';
$lang['StripePayments.request_three_d_secure_note'] = 'Si usted es un usuario de Stripe con sede en la India, antes de guardar una nueva tarjeta con Stripe siempre debe realizar la autenticación 3D Secure (3DS).';
$lang['StripePayments.secret_key'] = 'Clave secreta API';
$lang['StripePayments.text_accounts_remaining'] = 'Cuentas restantes: %1$s';
$lang['StripePayments.text_legacy_ach_accounts'] = 'Estas cuentas siguen cobrándose con normalidad y no requieren ninguna acción inmediata. No se pueden convertir automáticamente porque Stripe no permite volver a guardar una cuenta bancaria ya almacenada en nombre de un cliente. Para pasar a un cliente a la integración actual, pídele que elimine la cuenta bancaria y la vuelva a añadir.';
$lang['StripePayments.text_migrate_accounts'] = 'Puede migrar automáticamente las cuentas de pago almacenadas fuera del sitio por la antigua pasarela de Stripe a esta pasarela de Stripe Payments. Las cuentas que no estén almacenadas fuera del sitio deben migrarse creando manualmente nuevas cuentas de pago. Para evitar tiempos de espera, las migraciones se realizarán en lotes de %1$s. Ejecute esto tantas veces como sea necesario para migrar todas las cuentas de pago.';
$lang['StripePayments.tooltip_india_mandate_max_amount'] = 'De acuerdo con la normativa del RBI, los cargos recurrentes (fuera de sesión) en tarjetas indias que superen este importe requerirán que el cliente autentifique el pago por separado.';
$lang['StripePayments.tooltip_publishable_key'] = 'Su clave publicable de API es específica para el modo activo o de prueba. Asegúrese de que está utilizando la clave correcta.';
$lang['StripePayments.tooltip_secret_key'] = 'La clave secreta de la API es específica para el modo activo o de prueba. Asegúrese de que está utilizando la clave correcta.';
$lang['StripePayments.warning_legacy_ach_accounts'] = '%1$s Las cuentas bancarias siguen almacenándose mediante una integración que Stripe ha dejado de utilizar.';
$lang['StripePayments.warning_migrate_accounts'] = 'No desinstale la antigua pasarela de Stripe hasta que termine de utilizar esta herramienta de migración. Si lo hace, la herramienta quedará inaccesible.';
$lang['StripePayments.webhook'] = 'Webhook de Stripe';
$lang['StripePayments.webhook_note'] = 'Se recomienda configurar la siguiente url como Webhook para los eventos "payment_intent" y "charge" en su cuenta de Stripe.';


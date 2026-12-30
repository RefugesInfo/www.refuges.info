<?php
/**
 *
 * phpBB Browser Push Notifications. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2024, phpBB Limited <https://www.phpbb.com>
 * @license GNU General Public License, version 2 (GPL-2.0)
 * @Spanish translation by andares (https://www.phpbb-es.com) (1.2.0) (11.2026)
 *
 */

/**
 * DO NOT CHANGE
 */
if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

// DEVELOPERS PLEASE NOTE
//
// All language files should use UTF-8 as their encoding and the files must not contain a BOM.
//
// Placeholders can now contain order information, e.g. instead of
// 'Page %s of %s' you can (and should) write 'Page %1$s of %2$s', this allows
// translators to re-order the output of data while ensuring it remains correct
//
// You do not need this where single placeholders are used, e.g. 'Message %d' is fine
// equally where a string contains only two placeholders which are used to wrap text
// in a url you again do not need to specify an order e.g., 'Click %sHERE%s' is fine
//
// Some characters you may want to copy&paste:
// ’ » “ ” …
//

$lang = array_merge($lang, [
	'HELP_FAQ_WPN'					=> 'Notificaciones Web Push para navegadores',
	'HELP_FAQ_WPN_WHAT_QUESTION'	=> '¿Qué son las notificaciones web push?',
	'HELP_FAQ_WPN_WHAT_ANSWER'		=> 'Las notificaciones web push mejoran el sistema de notificaciones de phpBB al permitir que se envíen notificaciones en tiempo real directamente a tu escritorio o dispositivo móvil, incluso si no estás navegando activamente en el foro. Estas notificaciones funcionan como alertas de aplicaciones, proporcionando actualizaciones instantáneas para mensajes privados, interacciones en publicaciones, acciones de moderación y más.',
	'HELP_FAQ_WPN_HOW_QUESTION'		=> '¿Cómo puedo recibir alertas de notificaciones del foro en mi computadora o dispositivo móvil?',
	'HELP_FAQ_WPN_HOW_ANSWER'		=> 'Dirígete a “Editar opciones de Notificación” en tu Panel de Control de Usuario (UCP) y haz clic en “Habilitar notificaciones push”. Es posible que tu navegador te pida permiso para enviar notificaciones; asegúrate de permitirlo. Si aún no recibes notificaciones, verifica la configuración del sistema de tu dispositivo para asegurarte de que las notificaciones estén habilitadas para tu navegador. Para dispositivos móviles como iPhone o iPad, es posible que necesites agregar el sitio del foro a tu pantalla de inicio para que las notificaciones push funcionen, convirtiéndolo efectivamente en una aplicación web independiente. Sigue las instrucciones de tu dispositivo móvil para habilitar las notificaciones push en <a href="https://www.xda-developers.com/how-enable-safari-notifications-iphone/" target="_blank">iPhone/iPad</a> o <a href="https://support.google.com/chrome/answer/3220216?hl=es&co=GENIE.Platform%3DAndroid&oco=0" target="_blank">Android</a>.',
	'HELP_FAQ_WPN_SESSION_QUESTION'	=> '¿Recibiré notificaciones si estoy desconectado?',
	'HELP_FAQ_WPN_SESSION_ANSWER'	=> 'Sí, seguirás recibiendo notificaciones incluso si estás desconectado.',
	'HELP_FAQ_WPN_SUBBING_QUESTION'	=> '¿Por qué están deshabilitados los botones “Habilitar notificaciones push”?',
	'HELP_FAQ_WPN_SUBBING_ANSWER'	=> 'Si el botón “Habilitar notificaciones push” está visible pero no se puede hacer clic en él, es probable que tu navegador o dispositivo no sea compatible con las notificaciones push. Intenta usar un navegador o dispositivo diferente que admita esta función.',
	'HELP_FAQ_WPN_GENERAL_QUESTION'	=> '¿Qué hago si aún tengo problemas para recibir notificaciones?',
	'HELP_FAQ_WPN_GENERAL_ANSWER'	=> 'Asegúrate de que este foro esté permitido para enviar notificaciones en la configuración de tu navegador. También verifica que la configuración del sistema de tu dispositivo permita notificaciones desde tu navegador o aplicación web. Algunos navegadores entregan notificaciones incluso cuando están cerrados, mientras que otros solo lo hacen cuando el navegador está abierto. <a href="https://caniuse.com/push-api" target="_blank">Consulta esta tabla para obtener información sobre la compatibilidad de los navegadores.</a> Finalmente, si estás usando un bloqueador de anuncios, revisa su configuración para asegurarte de que no esté bloqueando las notificaciones push.',
]);

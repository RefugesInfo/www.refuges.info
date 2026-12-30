<?php
/**
 *
 * phpBB Browser Push Notifications. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2023, phpBB Limited <https://www.phpbb.com>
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
	'NOTIFICATION_METHOD_PHPBB_WPN_WEBPUSH'	=> 'Web Push',
	'NOTIFY_WEBPUSH_NOTIFICATIONS'	=> 'Notificaciones web push',
	'NOTIFY_WEBPUSH_DISABLE'		=> 'Deshabilitar notificaciones push',
	'NOTIFY_WEBPUSH_ENABLE'			=> 'Habilitar notificaciones push',
	'NOTIFY_WEBPUSH_ENABLE_SLIDER'	=> 'Habilitar notificaciones push',
	'NOTIFY_WEBPUSH_ENABLE_EXPLAIN'	=> 'Habilitar las notificaciones push las activará solo en este dispositivo. Puedes desactivar las notificaciones en cualquier momento a través de la configuración de tu navegador o haciendo clic en el botón de arriba. Además, si no se selecciona ningún tipo de notificación web push a continuación, no recibirás ninguna notificación web push.',
	'NOTIFY_WEBPUSH_SUBSCRIBE'		=> 'Habilitar para suscribirse',
	'NOTIFY_WEBPUSH_UNSUBSCRIBE'	=> 'Deshabilitar para cancelar la suscripción',
	'NOTIFY_WEBPUSH_UNSUBSCRIBE_ERROR'	=> 'No se ha podido dar de baja de las notificaciones Web Push.',
	'NOTIFY_WEBPUSH_DROPDOWN_TITLE'	=> 'Visita la configuración de notificaciones para establecer tus notificaciones push preferidas.',
	'NOTIFY_WEBPUSH_DENIED'			=> 'Has denegado las notificaciones de este sitio. Para habilitar las notificaciones push, permite las notificaciones de este sitio en la configuración de tu navegador.',
	'NOTIFY_WEBPUSH_NOT_SUPPORTED'	=> 'Las notificaciones push no son compatibles',
	'NOTIFY_WEBPUSH_POPUP_TITLE'	=> 'Permitir notificaciones del navegador',
	'NOTIFY_WEBPUSH_POPUP_MESSAGE'	=> 'Nos gustaría enviarte notificaciones del navegador sobre respuestas, mensajes privados y actividad relevante en el foro. Es opcional: puedes gestionar esta configuración en cualquier momento.',
	'NOTIFY_WEBPUSH_POPUP_ALLOW'	=> 'Permitir',
	'NOTIFY_WEBPUSH_POPUP_DENY'		=> 'Rechazar',
	'NOTIFY_WEBPUSH_POPUP_DISABLE'	=> 'Ventanas emergentes de recordatorio de notificaciones',
	'NOTIFY_WEBPUSH_POPUP_DISABLE_EXPLAIN'	=> 'Mostramos un recordatorio en el que te pedimos que permitas las notificaciones del navegador cuando no estén activadas en ese momento o cuando no podamos detectarlas. Desactiva esta opción para que estas ventanas emergentes de recordatorio dejen de aparecer de forma permanente en todos tus dispositivos. Si la desactivas, no se te avisará si las notificaciones del navegador dejan de funcionar en el futuro.',
	'NOTIFY_WEBPUSH_POPUP_ENABLER'	=> 'Activar recordatorios',
	'NOTIFY_WEBPUSH_POPUP_DISABLER'	=> 'Desactivar recordatorios',
	'NOTIFY_WEBPUSH_PRIVACY_POLICY_TITLE'	=> 'Notificaciones Push',
	'NOTIFY_WEBPUSH_PRIVACY_POLICY_TEXT'	=> 'Si activas las notificaciones push, “%1$s” almacena una suscripción del navegador vinculada a tu cuenta. Las notificaciones se envían a través de un servicio de notificaciones push de terceros utilizado por tu navegador o dispositivo (como Google, Mozilla, Apple o Microsoft), que procesa el identificador de suscripción y los metadatos de entrega. Los mensajes push están cifrados y los detalles de las notificaciones se obtienen directamente de “%1$s”. Puedes desactivar las notificaciones push en cualquier momento a través de la configuración del foro o de tu navegador.',
]);

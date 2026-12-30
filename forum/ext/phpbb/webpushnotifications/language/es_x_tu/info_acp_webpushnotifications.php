<?php
/**
 *
 * phpBB Browser Push Notifications. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2023, phpBB Limited <https://www.phpbb.com>
 * @license GNU General Public License, version 2 (GPL-2.0)
 * @Spanish translation by David - <https://www.phpbb.com/community/memberlist.php?mode=viewprofile&u=2087076> (1.0.2)
 * @Spanish translation updated by andares - <https://www.phpbb-es.com/> (1.2.0)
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
	'ACP_WEBPUSH_EXT_SETTINGS'			=> 'Configuración de Web Push',
	'ACP_WEBPUSH_PWA_SETTINGS'			=> 'Configuración de PWA',
	'ACP_WEBPUSH_REMOVE_WARNING'		=> 'Las notificaciones Web Push ahora están integradas en phpBB',
	'ACP_WEBPUSH_REMOVE_NOTICE'			=> 'La extensión "Notificaciones Push del Navegador de phpBB" ya no es necesaria y debe ser desinstalada y eliminada.<br>Todas las configuraciones y preferencias de usuario asociadas con la extensión serán migradas a las notificaciones push integradas de phpBB cuando desinstales la extensión.',
	'LOG_CONFIG_WEBPUSH'				=> '<strong>Configuración de Web Push modificada</strong>',
	'LOG_WEBPUSH_MESSAGE_FAIL'			=> '<strong>No se pudo enviar el mensaje de Web Push:</strong><br>» %s',
	'LOG_WEBPUSH_SUBSCRIPTION_REMOVED'	=> '<strong>Se ha eliminado la suscripción a las notificaciones Web Push:</strong><br>» %s',
	'LOG_WEBPUSH_ICON_DIR_FAIL'			=> '<strong>Las notificaciones Webpush no pudieron migrar el siguiente elemento en el directorio de imágenes de phpBB:</strong><br>» %1$s » %2$s',
	'LOG_WEBPUSH_ICON_DIR_SUCCESS'		=> '<strong>Las notificaciones Webpush añadieron el siguiente directorio:</strong><br>» <samp>%s</samp>',
	'LOG_WEBPUSH_ICON_COPY_SUCCESS'		=> '<strong>Las notificaciones Webpush copiaron los iconos táctiles de PWA existentes a:</strong><br>» <samp>%s</samp>',
]);

<?php
/**
 *
 * phpBB Browser Push Notifications. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, phpBB Limited <https://www.phpbb.com>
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
	'PWA_INSTALL_BUTTON'		=> 'Instalar la aplicación',
	'PWA_INSTALL_DISMISS'		=> 'Cerrar',
	'PWA_INSTALL_SUBTITLE'		=> 'Añadir a la pantalla de inicio',
	'PWA_INSTALL_SUBTITLE_IOS'	=> 'Pulsa en Compartir y, a continuación, en “Añadir a la pantalla de inicio” para instalar esta aplicación.',
	'WEBPUSH_INVALID_ENDPOINT'	=> 'El punto final de notificaciones push no pertenece a un servicio de notificaciones reconocido.',
]);

<?php
/**
 *
 * phpBB Browser Push Notifications. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2023, phpBB Limited <https://www.phpbb.com>
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 * Language: German [de]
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
	'ACP_WEBPUSH_EXT_SETTINGS'			=> 'Web-Push-Einstellungen',
	'ACP_WEBPUSH_PWA_SETTINGS'			=> 'PWA-Einstellungen',
	'ACP_WEBPUSH_REMOVE_WARNING'		=> 'Web-Push-Benachrichtigungen sind jetzt in phpBB integriert',
	'ACP_WEBPUSH_REMOVE_NOTICE'		=> 'Die Erweiterung „phpBB Browser Push Notifications“ wird nicht mehr benötigt und sollte deinstalliert und entfernt werden.<br>Alle Einstellungen und Benutzerpräferenzen, die mit dieser Erweiterung verbunden sind, werden beim Deinstallieren der Erweiterung in die in phpBB integrierten Push-Benachrichtigungen übernommen.',
	'LOG_CONFIG_WEBPUSH'				=> '<strong>Web-Push-Einstellungen geändert</strong>',
	'LOG_WEBPUSH_MESSAGE_FAIL'			=> '<strong>Web-Push-Nachricht konnte nicht gesendet werden:</strong><br>» %s',
	'LOG_WEBPUSH_SUBSCRIPTION_REMOVED'	=> '<strong>Web-Push-Abonnement entfernt:</strong><br>» %s',
	'LOG_WEBPUSH_ICON_DIR_FAIL'		=> '<strong>Web-Push-Benachrichtigungen konnten das folgende Element nicht in das Bilderverzeichnis von phpBB migrieren:</strong><br>» %1$s » %2$s',
	'LOG_WEBPUSH_ICON_DIR_SUCCESS'		=> '<strong>Web-Push-Benachrichtigungen haben das folgende Verzeichnis hinzugefügt:</strong><br>» <samp>%s</samp>',
	'LOG_WEBPUSH_ICON_COPY_SUCCESS'	=> '<strong>Web-Push-Benachrichtigungen haben vorhandene PWA-Touch-Icons kopiert nach:</strong><br>» <samp>%s</samp>',
]);

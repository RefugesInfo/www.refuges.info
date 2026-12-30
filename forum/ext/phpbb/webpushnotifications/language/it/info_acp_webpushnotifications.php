<?php
/**
 *
 * phpBB Browser Push Notifications. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2023, phpBB Limited <https://www.phpbb.com>
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 * Italian translation by Etabeta 05/12/2026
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
	'ACP_WEBPUSH_EXT_SETTINGS'			=> 'Impostazioni Web Push',
	'ACP_WEBPUSH_PWA_SETTINGS'			=> 'Impostazioni PWA',
	'ACP_WEBPUSH_REMOVE_WARNING'		=> 'Le notifiche Web Push sono ora integrate in phpBB',
	'ACP_WEBPUSH_REMOVE_NOTICE'			=> 'L’estensione “phpBB Browser Push Notifications” non è più necessaria e deve essere disinstallata e rimossa.<br>Tutte le impostazioni e le preferenze utente associate all’estensione verranno trasferite nelle notifiche push integrate di phpBB quando disinstalli l’estensione.',
	'LOG_CONFIG_WEBPUSH'				=> '<strong>Impostazioni Web Push modificate</strong>',
	'LOG_WEBPUSH_MESSAGE_FAIL'			=> '<strong>Impossibile inviare il messaggio Web Push:</strong><br>» %s',
	'LOG_WEBPUSH_SUBSCRIPTION_REMOVED'	=> '<strong>Iscrizione Web Push rimossa:</strong><br>» %s',
	'LOG_WEBPUSH_ICON_DIR_FAIL'			=> '<strong>Webpush Notifications non può migrare il seguente elemento nella directory delle immagini di phpBB:</strong><br>» %1$s » %2$s',
	'LOG_WEBPUSH_ICON_DIR_SUCCESS'		=> '<strong>Webpush Notifications ha aggiunto la seguente directory:</strong><br>» <samp>%s</samp>',
	'LOG_WEBPUSH_ICON_COPY_SUCCESS'		=> '<strong>Webpush Notifications ha copiato le icone PWA esistenti in:</strong><br>» <samp>%s</samp>',
]);

<?php
/**
 *
 * phpBB Browser Push Notifications. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, phpBB Limited <https://www.phpbb.com>
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 * Language: French [fr]
 * Translators: Fred rimbert (https://forums.caforum.fr) (1.0.4) (04.2026)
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
// ’ « » “ ” … „ “

$lang = array_merge($lang, [
	'ACP_WEBPUSH_EXT_SETTINGS'			=> 'Paramètres Web-Push',
	'ACP_WEBPUSH_PWA_SETTINGS'			=> 'Paramètres de la PWA',
	'ACP_WEBPUSH_REMOVE_WARNING'		=> 'Les notifications Web Push sont désormais intégrées à phpBB',
	'ACP_WEBPUSH_REMOVE_NOTICE'			=> 'L’extension phpBB « Notifications push du navigateur » n’est plus nécessaire et doit être désinstallée et supprimée.<br>Tous les paramètres et préférences utilisateur associés à l’extension seront migrés dans les notifications push intégrées de phpBB lorsque vous désinstallerez l’extension.',
	'LOG_CONFIG_WEBPUSH'				=> '<strong>Paramètres Web Push modifiés</strong>',
	'LOG_WEBPUSH_MESSAGE_FAIL'			=> '<strong>Le message Web Push n’a pas pu être envoyé :</strong><br>» %s',
	'LOG_WEBPUSH_SUBSCRIPTION_REMOVED'	=> '<strong>Abonnement Web Push supprimé :</strong><br>» %s',
	'LOG_WEBPUSH_ICON_DIR_FAIL'			=> '<strong>L’extension phpBB « Notifications push du navigateur » n’a pas pu migrer l’élément suivant dans le répertoire images de phpBB :</strong><br>» %1$s » %2$s',
	'LOG_WEBPUSH_ICON_DIR_SUCCESS'		=> '<strong>L’extension phpBB « Notifications push du navigateur » a ajouté le répertoire suivant :</strong><br>» <samp>%s</samp>',
	'LOG_WEBPUSH_ICON_COPY_SUCCESS'		=> '<strong>Les notifications Webpush ont copié des icônes tactiles PWA existantes pour :</strong><br>» <samp>%s</samp>',
]);

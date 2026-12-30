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
	'NOTIFICATION_METHOD_PHPBB_WPN_WEBPUSH'	=> 'Web Push',
	'NOTIFY_WEBPUSH_NOTIFICATIONS'			=> 'Web-Push-Benachrichtigungen',
	'NOTIFY_WEBPUSH_DISABLE'				=> 'Push-Benachrichtigungen deaktivieren',
	'NOTIFY_WEBPUSH_ENABLE'					=> 'Push-Benachrichtigungen aktivieren',
	'NOTIFY_WEBPUSH_ENABLE_SLIDER'			=> 'Push-Benachrichtigungen aktivieren',
	'NOTIFY_WEBPUSH_ENABLE_EXPLAIN'			=> 'Durch das Aktivieren von Push-Benachrichtigungen werden diese nur auf diesem Gerät aktiviert. Du kannst sie jederzeit in deinen Browsereinstellungen oder durch Klicken auf die Schaltfläche oben deaktivieren. Wenn unten keine Web-Push-Benachrichtigungstypen ausgewählt sind, erhältst du außerdem keine Web-Push-Benachrichtigungen.',
	'NOTIFY_WEBPUSH_SUBSCRIBE'				=> 'Aktivieren zum Abonnieren',
	'NOTIFY_WEBPUSH_UNSUBSCRIBE'			=> 'Deaktivieren zum Abbestellen',
	'NOTIFY_WEBPUSH_UNSUBSCRIBE_ERROR'		=> 'Das Abonnement für Web-Push-Benachrichtigungen konnte nicht deaktiviert werden.',
	'NOTIFY_WEBPUSH_DROPDOWN_TITLE'			=> 'Gehe zu den Benachrichtigungseinstellungen, um deine gewünschten Push-Benachrichtigungen festzulegen.',
	'NOTIFY_WEBPUSH_DENIED'					=> 'Du hast Benachrichtigungen von dieser Seite abgelehnt. Um Push-Benachrichtigungen zu aktivieren, erlaube Benachrichtigungen von dieser Seite in deinen Browsereinstellungen.',
	'NOTIFY_WEBPUSH_NOT_SUPPORTED'			=> 'Push-Benachrichtigungen werden nicht unterstützt',
	'NOTIFY_WEBPUSH_POPUP_TITLE'			=> 'Browser-Benachrichtigungen erlauben',
	'NOTIFY_WEBPUSH_POPUP_MESSAGE'			=> 'Wir möchten dir Browser-Benachrichtigungen zu Antworten, Privaten Nachrichten und relevanten Aktivitäten im Forum senden. Dies ist optional — du kannst diese Einstellungen jederzeit ändern.',
	'NOTIFY_WEBPUSH_POPUP_ALLOW'			=> 'Erlauben',
	'NOTIFY_WEBPUSH_POPUP_DENY'				=> 'Ablehnen',
	'NOTIFY_WEBPUSH_POPUP_DISABLE'			=> 'Erinnerungs-Pop-ups für Benachrichtigungen',
	'NOTIFY_WEBPUSH_POPUP_DISABLE_EXPLAIN'	=> 'Wir zeigen eine Erinnerung an, die dich bittet, Browser-Benachrichtigungen zu erlauben, wenn diese derzeit nicht aktiviert sind oder nicht erkannt werden können. Deaktiviere diese Option, um diese Erinnerungs-Pop-ups dauerhaft auf allen deinen Geräten zu unterbinden. Wenn du diese Option deaktivierst, wirst du nicht mehr gewarnt, falls deine Browser-Benachrichtigungen in Zukunft nicht mehr funktionieren.',
	'NOTIFY_WEBPUSH_POPUP_ENABLER'			=> 'Erinnerungen aktivieren',
	'NOTIFY_WEBPUSH_POPUP_DISABLER'			=> 'Erinnerungen deaktivieren',
	'NOTIFY_WEBPUSH_PRIVACY_POLICY_TITLE'	=> 'Push-Benachrichtigungen',
	'NOTIFY_WEBPUSH_PRIVACY_POLICY_TEXT'	=> 'Wenn du Push-Benachrichtigungen aktivierst, speichert „%1$s“ ein Browser-Abonnement, das mit deinem Benutzerkonto verknüpft ist. Benachrichtigungen werden über einen Push-Dienst eines Drittanbieters geleitet, den dein Browser oder dein Gerät verwendet (z. B. Google, Mozilla, Apple oder Microsoft), der die Abonnement-Kennung und Zustellungsmetadaten verarbeitet. Push-Nachrichten sind verschlüsselt, und die Benachrichtigungsdetails werden direkt von „%1$s“ abgerufen. Du kannst Push-Benachrichtigungen jederzeit in den Einstellungen dieses Boards oder deines Browsers deaktivieren.',
]);

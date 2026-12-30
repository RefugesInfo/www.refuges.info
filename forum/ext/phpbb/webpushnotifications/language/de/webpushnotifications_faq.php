<?php
/**
 *
 * phpBB Browser Push Notifications. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2024, phpBB Limited <https://www.phpbb.com>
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
	'HELP_FAQ_WPN'					=> 'Web-Push-Benachrichtigungen für Browser',
	'HELP_FAQ_WPN_WHAT_QUESTION'	=> 'Was sind Web-Push-Benachrichtigungen?',
	'HELP_FAQ_WPN_WHAT_ANSWER'		=> 'Web-Push-Benachrichtigungen erweitern das Benachrichtigungssystem von phpBB, indem sie Benachrichtigungen in Echtzeit direkt auf deinen Computer oder dein Mobilgerät senden, auch wenn du das Forum gerade nicht aktiv besuchst. Diese Benachrichtigungen funktionieren wie App-Mitteilungen und informieren dich sofort über Private Nachrichten, Reaktionen auf Beiträge, Moderationsaktionen und mehr.',
	'HELP_FAQ_WPN_HOW_QUESTION'		=> 'Wie kann ich Benachrichtigungen des Forums auf meinem Computer oder Mobilgerät empfangen?',
	'HELP_FAQ_WPN_HOW_ANSWER'		=> 'Gehe in deinem persönlichen Bereich (UCP) zu „Benachrichtigungen einstellen“ und klicke auf „Push-Benachrichtigungen aktivieren“. Dein Browser fragt dich möglicherweise um die Berechtigung, Benachrichtigungen zu senden — erteile diese Berechtigung unbedingt. Wenn du weiterhin keine Benachrichtigungen erhältst, überprüfe die Systemeinstellungen deines Geräts, um sicherzugehen, dass Benachrichtigungen für deinen Browser aktiviert sind. Bei Mobilgeräten wie dem iPhone oder iPad musst du die Forum-Website möglicherweise zum Startbildschirm hinzufügen, damit Push-Benachrichtigungen funktionieren; dadurch wird sie zu einer eigenständigen Web-App. Folge den Anweisungen für dein Mobilgerät, um Push-Benachrichtigungen für <a href="https://www.xda-developers.com/how-enable-safari-notifications-iphone/" target="_blank">iPhone/iPad</a> oder <a href="https://support.google.com/chrome/answer/3220216?hl=de&co=GENIE.Platform%3DAndroid&oco=0" target="_blank">Android</a> zu aktivieren.',
	'HELP_FAQ_WPN_SESSION_QUESTION'	=> 'Erhalte ich Benachrichtigungen, wenn ich abgemeldet bin?',
	'HELP_FAQ_WPN_SESSION_ANSWER'	=> 'Ja, du erhältst weiterhin Benachrichtigungen, auch wenn du abgemeldet bist.',
	'HELP_FAQ_WPN_SUBBING_QUESTION'	=> 'Warum sind die Schaltflächen „Push-Benachrichtigungen aktivieren“ deaktiviert?',
	'HELP_FAQ_WPN_SUBBING_ANSWER'	=> 'Wenn die Schaltfläche „Push-Benachrichtigungen aktivieren“ zwar angezeigt wird, aber nicht angeklickt werden kann, unterstützt dein Browser oder Gerät Push-Benachrichtigungen wahrscheinlich nicht. Versuche es mit einem anderen Browser oder Gerät, das diese Funktion unterstützt.',
	'HELP_FAQ_WPN_GENERAL_QUESTION'	=> 'Was kann ich tun, wenn ich weiterhin Probleme beim Empfangen von Benachrichtigungen habe?',
	'HELP_FAQ_WPN_GENERAL_ANSWER'	=> 'Stelle sicher, dass dieses Forum in deinen Browsereinstellungen das Senden von Benachrichtigungen erlaubt ist. Überprüfe außerdem, ob die Systemeinstellungen deines Geräts Benachrichtigungen von deinem Browser oder deiner App zulassen. Einige Browser stellen Benachrichtigungen auch dann zu, wenn sie geschlossen sind, während andere dies nur tun, wenn der Browser geöffnet ist. <a href="https://caniuse.com/push-api" target="_blank">Diese Tabelle zeigt Informationen zur Browser-Unterstützung.</a> Falls du einen Werbeblocker verwendest, prüfe abschließend dessen Einstellungen, um sicherzugehen, dass er Push-Benachrichtigungen nicht blockiert.',
]);

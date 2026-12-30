<?php
/**
 *
 * phpBB Browser Push Notifications. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, phpBB Limited <https://www.phpbb.com>
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 * Language: French [fr]
 * Translators: Fred rimbert (https://forums.caforum.fr) (1.1.0) (08.2026)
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
	'HELP_FAQ_WPN'					=> 'Notifications web push pour les navigateurs',
	'HELP_FAQ_WPN_WHAT_QUESTION'	=> 'Que sont les notifications web push ?',
	'HELP_FAQ_WPN_WHAT_ANSWER'		=> 'Les notifications push web améliorent le système de notification de phpBB en permettant aux notifications en temps réel d’être envoyées directement à votre ordinateur ou appareil mobile, même si vous ne naviguez pas activement sur le forum. Ces notifications fonctionnent comme des alertes d’application, fournissant des mises à jour instantanées pour les messages privés, les interactions de publication, les actions de modération, et plus encore.',
	'HELP_FAQ_WPN_HOW_QUESTION'		=> 'Comment puis-je recevoir des alertes de notification de forum sur mon ordinateur ou appareil mobile ?',
	'HELP_FAQ_WPN_HOW_ANSWER'		=> 'Naviguez jusqu’à « Options de notification » dans votre RUU (Panneau de contrôle de l’utilisateur) et cliquez sur « Activer les notifications push web ». Votre navigateur peut demander la permission d’envoyer des notifications—assurez-vous de l’autoriser. Si vous ne recevez toujours pas de notifications, vérifiez les paramètres système de votre appareil pour vous assurer que les notifications sont activées pour votre navigateur. Pour les appareils mobiles tels que l’iPhone ou l’iPad, vous devrez peut-être ajouter le site du forum à votre écran d’accueil pour que les notifications push fonctionnent, ce qui en fait une application web autonome. Suivez les instructions de votre appareil mobile pour activer les notifications push pour <a href="https://www.xda-developers.com/how-enable-safari-notifications-iphone/" target="_blank">iPhone/iPad</a> ou <a href="https://support.google.com/chrome/answer/3220216?hl=en&co=GENIE.Platform%3DAndroid&oco=0" target="_blank">Android</a>.',
	'HELP_FAQ_WPN_SESSION_QUESTION'	=> 'Vais-je recevoir des notifications si je suis déconnecté ?',
	'HELP_FAQ_WPN_SESSION_ANSWER'	=> 'Oui, vous continuerez à recevoir des notifications même si vous êtes déconnecté.',
	'HELP_FAQ_WPN_SUBBING_QUESTION'	=> 'Pourquoi les boutons « Activer les notifications push » sont-ils désactivés ?',
	'HELP_FAQ_WPN_SUBBING_ANSWER'	=> 'Si les boutons « Activer les notifications push » sont visibles mais ne peuvent pas être cliqués, votre navigateur ou votre appareil ne prend probablement pas en charge les notifications push. Essayez d’utiliser un autre navigateur ou appareil qui prend en charge cette fonctionnalité.',
	'HELP_FAQ_WPN_GENERAL_QUESTION'	=> 'Que faire si j’ai toujours du mal à recevoir des notifications ?',
	'HELP_FAQ_WPN_GENERAL_ANSWER'	=> 'Assurez-vous que ce forum est autorisé à envoyer des notifications dans les paramètres de votre navigateur. Vérifiez également que les paramètres système de votre appareil permettent des notifications depuis votre navigateur web ou votre application. Certains navigateurs fournissent des notifications même lorsqu’ils sont fermés, tandis que d’autres ne le font que lorsque le navigateur est ouvert. <a href="https://caniuse.com/push-api" target="_blank"> Consultez ce tableau pour les informations sur le support du navigateur.</a> Enfin, si vous utilisez un bloqueur de publicités, vérifiez ses paramètres pour vous assurer qu’il n’est pas configuré pour bloquer les notifications push.',
]);

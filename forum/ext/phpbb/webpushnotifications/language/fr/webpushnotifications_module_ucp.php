<?php
/**
 *
 * phpBB Browser Push Notifications. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, phpBB Limited <https://www.phpbb.com>
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 * Language: French [fr]
 * Translators: Fred rimbert (https://forums.caforum.fr) (1.2.0) (11.2026)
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
	'NOTIFICATION_METHOD_PHPBB_WPN_WEBPUSH'	=> 'Web Push',
	'NOTIFY_WEBPUSH_NOTIFICATIONS'	=> 'Notifications Web push',
	'NOTIFY_WEBPUSH_DISABLE'		=> 'Désactiver les notifications Web Push',
	'NOTIFY_WEBPUSH_ENABLE'			=> 'Activer les notifications Web Push',
	'NOTIFY_WEBPUSH_ENABLE_SLIDER'	=> 'Activer les notifications Web Push',
	'NOTIFY_WEBPUSH_ENABLE_EXPLAIN'	=> 'L’activation des notifications push les activera sur cet appareil uniquement. Vous pouvez désactiver les notifications à tout moment via les paramètres de votre navigateur ou en cliquant sur le bouton ci-dessus. De plus, si aucun type de notification Web push n’est sélectionné ci-dessous, vous ne recevrez aucune notification Web push.',
	'NOTIFY_WEBPUSH_SUBSCRIBE'		=> 'Activer l’abonnement',
	'NOTIFY_WEBPUSH_UNSUBSCRIBE'	=> 'Désactiver pour se désinscrire',
	'NOTIFY_WEBPUSH_UNSUBSCRIBE_ERROR'	=> 'Impossible de se désinscrire des notifications push.',
	'NOTIFY_WEBPUSH_DROPDOWN_TITLE'	=> 'Visitez les paramètres de notifications pour définir vos notifications push préférées.',
	'NOTIFY_WEBPUSH_DENIED'			=> 'Vous avez refusé les notifications de ce forum. Pour activer les notifications push, autorisez les notifications de ce site dans les paramètres de votre navigateur.',
	'NOTIFY_WEBPUSH_NOT_SUPPORTED'	=> 'Les notifications push ne sont pas supportées',
	'NOTIFY_WEBPUSH_POPUP_TITLE'	=> 'Autoriser les notifications du navigateur',
	'NOTIFY_WEBPUSH_POPUP_MESSAGE'	=> 'Nous aimerions vous envoyer des notifications de navigateur pour les réponses, les messages privés et l’activité pertinente du forum. Facultatif — vous pouvez gérer ces paramètres à tout moment.',
	'NOTIFY_WEBPUSH_POPUP_ALLOW'	=> 'Autoriser',
	'NOTIFY_WEBPUSH_POPUP_DENY'		=> 'Refuser',
	'NOTIFY_WEBPUSH_POPUP_DISABLE'	=> 'Pop-up de rappel de notification',
	'NOTIFY_WEBPUSH_POPUP_DISABLE_EXPLAIN'	=> 'Nous affichons un rappel vous demandant d’autoriser les notifications du navigateur lorsqu’elles ne sont pas actuellement activées ou lorsque nous ne pouvons pas les détecter. Désactivez cela pour arrêter définitivement ces pop-ups de rappel sur tous vos appareils. <strong>Si vous désactivez cela, vous ne serez pas averti si les notifications de votre navigateur cessent de fonctionner à l’avenir</strong>.',
	'NOTIFY_WEBPUSH_POPUP_ENABLER'	=> 'Activer les rappels',
	'NOTIFY_WEBPUSH_POPUP_DISABLER'	=> 'Désactiver les rappels',
	'NOTIFY_WEBPUSH_PRIVACY_POLICY_TITLE'	=> 'Notifications push',
	'NOTIFY_WEBPUSH_PRIVACY_POLICY_TEXT'	=> 'Si vous activez les notifications push, « %1$s » enregistre un abonnement de navigateur lié à votre compte. Les notifications transitent par un service push tiers utilisé par votre navigateur ou votre appareil (comme Google, Mozilla, Apple ou Microsoft), qui traite l’identifiant d’abonnement et les métadonnées de distribution. Les messages push sont chiffrés et le détail des notifications est récupéré directement depuis « %1$s ». Vous pouvez désactiver les notifications push à tout moment dans les paramètres du forum ou de votre navigateur.',
]);

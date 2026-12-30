<?php
/**
 *
 * phpBB Browser Push Notifications. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2024, phpBB Limited <https://www.phpbb.com>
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
	'HELP_FAQ_WPN'					=> 'Notifiche Web Push per browser',
	'HELP_FAQ_WPN_WHAT_QUESTION'	=> 'Cosa sono le notifiche web push?',
	'HELP_FAQ_WPN_WHAT_ANSWER'		=> 'Le notifiche push web potenziano il sistema di notifica di phpBB, consentendo l\'invio di avvisi in tempo reale direttamente sul proprio dispositivo desktop o mobile, anche quando non si sta navigando attivamente sul forum. Tali notifiche funzionano in modo analogo agli avvisi delle app, fornendo aggiornamenti istantanei su messaggi privati, interazioni ai post, azioni di moderazione e altro ancora.',
	'HELP_FAQ_WPN_HOW_QUESTION'		=> 'Come posso ricevere le notifiche del forum sul mio computer o dispositivo mobile?',
	'HELP_FAQ_WPN_HOW_ANSWER'		=> 'Nel tuo Pannello di Controllo Utente (UCP) vai su “Modifica opzioni di notifica” e fai clic su “Abilita notifiche web push”. Il tuo browser potrebbe richiedere l\'autorizzazione per inviare notifiche: assicurati di concederla. Se continui a non ricevere notifiche, controlla le impostazioni di sistema del tuo dispositivo per assicurarti che le notifiche siano abilitate per il tuo browser. Per i dispositivi mobili come iPhone o iPad, potrebbe essere necessario aggiungere il sito del forum alla schermata Home affinché le notifiche push funzionino, trasformandolo di fatto in un\'app web autonoma. Segui le istruzioni del tuo dispositivo mobile per abilitare le notifiche push per <a href="https://www.xda-developers.com/how-enable-safari-notifications-iphone/" target="_blank">iPhone/iPad</a> o <a href="https://support.google.com/chrome/answer/3220216?hl=it&co=GENIE.Platform%3DAndroid&oco=0" target="_blank">Android</a>.',
	'HELP_FAQ_WPN_SESSION_QUESTION'	=> 'Riceverò delle notifiche se ho effettuato il logout?',
	'HELP_FAQ_WPN_SESSION_ANSWER'	=> 'Sì, continuerai a ricevere notifiche anche se hai effettuato la disconnessione.',
	'HELP_FAQ_WPN_SUBBING_QUESTION'	=> 'Perché i pulsanti “Abilita notifiche web push” sono disabilitati?',
	'HELP_FAQ_WPN_SUBBING_ANSWER'	=> 'Se il pulsante “Abilita notifiche web push” è visibile ma non è cliccabile, è probabile che il tuo browser o dispositivo non supporti le notifiche push. Prova a utilizzare un browser o un dispositivo diverso che supporti questa funzionalità.',
	'HELP_FAQ_WPN_GENERAL_QUESTION'	=> 'E se continuo ad avere problemi a ricevere le notifiche?',
	'HELP_FAQ_WPN_GENERAL_ANSWER'	=> 'Assicurati che a questo forum sia consentito inviare notifiche nelle impostazioni del tuo browser. Verifica inoltre che le impostazioni di sistema del tuo dispositivo consentano la ricezione di notifiche dal browser web o dall\'applicazione che utilizzi. Alcuni browser inviano notifiche anche quando sono chiusi, mentre altri lo fanno solo quando il browser è aperto. <a href="https://caniuse.com/push-api" target="_blank">Consulta questa tabella per informazioni sul supporto dei browser.</a> Infine, se utilizzi un blocco annunci (ad blocker), controllane le impostazioni per assicurarti che non sia configurato in modo da bloccare le notifiche push.',
]);

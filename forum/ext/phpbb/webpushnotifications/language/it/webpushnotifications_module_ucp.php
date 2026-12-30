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
	'NOTIFICATION_METHOD_PHPBB_WPN_WEBPUSH'	=> 'Web Push',
	'NOTIFY_WEBPUSH_NOTIFICATIONS'	=> 'Notifiche web push',
	'NOTIFY_WEBPUSH_DISABLE'		=> 'Disabilita notifiche web push',
	'NOTIFY_WEBPUSH_ENABLE'			=> 'Abilita notifiche web push',
	'NOTIFY_WEBPUSH_ENABLE_SLIDER'	=> 'Abilita notifiche web push',
	'NOTIFY_WEBPUSH_ENABLE_EXPLAIN'	=> 'L\'abilitazione delle notifiche push le attiverà esclusivamente su questo dispositivo. Puoi disattivare le notifiche in qualsiasi momento tramite le impostazioni del tuo browser oppure cliccando sul pulsante qui sopra. Inoltre, se qui sotto non viene selezionata alcuna tipologia di notifica push web, non riceverai alcuna notifica di questo tipo.',
	'NOTIFY_WEBPUSH_SUBSCRIBE'		=> 'Abilita per iscriverti',
	'NOTIFY_WEBPUSH_UNSUBSCRIBE'	=> 'Disabilita per annullare l\'iscrizione',
	'NOTIFY_WEBPUSH_UNSUBSCRIBE_ERROR'	=> 'Impossibile annullare l\'iscrizione alle notifiche push web.',
	'NOTIFY_WEBPUSH_DROPDOWN_TITLE'	=> 'Accedi alle impostazioni delle notifiche per configurare le notifiche push che desideri ricevere.',
	'NOTIFY_WEBPUSH_DENIED'			=> 'Hai negato le notifiche da questo sito. Per abilitare le notifiche push, consenti le notifiche da questo sito nelle impostazioni del tuo browser.',
	'NOTIFY_WEBPUSH_NOT_SUPPORTED'	=> 'Notifiche push non supportate',
	'NOTIFY_WEBPUSH_POPUP_TITLE'	=> 'Consenti le notifiche del browser',
	'NOTIFY_WEBPUSH_POPUP_MESSAGE'	=> 'Vorremmo inviarti notifiche nel browser per segnalare risposte, messaggi privati e attività rilevanti sul forum. È un’opzione facoltativa: puoi modificare queste impostazioni in qualsiasi momento.',
	'NOTIFY_WEBPUSH_POPUP_ALLOW'	=> 'Consenti',
	'NOTIFY_WEBPUSH_POPUP_DENY'		=> 'Nega',
	'NOTIFY_WEBPUSH_POPUP_DISABLE'	=> 'Pop-up promemoria di notifica',
	'NOTIFY_WEBPUSH_POPUP_DISABLE_EXPLAIN'	=> 'Mostriamo un promemoria che ti invita ad abilitare le notifiche del browser quando queste non sono attive o quando non siamo in grado di rilevarle. Disattiva questa opzione per interrompere definitivamente la visualizzazione di tali promemoria su tutti i tuoi dispositivi. Se scegli di disattivarla, non riceverai alcun avviso qualora le notifiche del browser dovessero smettere di funzionare in futuro.',
	'NOTIFY_WEBPUSH_POPUP_ENABLER'	=> 'Abilita promemoria',
	'NOTIFY_WEBPUSH_POPUP_DISABLER'	=> 'Disabilita promemoria',
	'NOTIFY_WEBPUSH_PRIVACY_POLICY_TITLE'	=> 'Notifiche push',
	'NOTIFY_WEBPUSH_PRIVACY_POLICY_TEXT'	=> 'Se attivi le notifiche push, “%1$s” memorizza un’iscrizione del browser collegata al tuo account. Le notifiche vengono instradate tramite un servizio di notifica push di terze parti utilizzato dal tuo browser o dispositivo (come Google, Mozilla, Apple o Microsoft), che elabora l’identificativo dell’iscrizione e i metadati di recapito. I messaggi push sono crittografati e i dettagli della notifica vengono recuperati direttamente da “%1$s”. Puoi disattivare le notifiche push in qualsiasi momento tramite le impostazioni del forum o del browser.',
]);

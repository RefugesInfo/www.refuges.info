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
	// Web push settings
	'ACP_WEBPUSH_SETTINGS_EXPLAIN'	=> 'Qui puoi abilitare Web Push per le notifiche della board. Web Push è un protocollo per la consegna in tempo reale di eventi agli user agent, comunemente definiti messaggi push. È compatibile con la maggior parte dei browser moderni sia su dispositivi desktop che mobili. Gli utenti possono scegliere di ricevere avvisi Web Push sul proprio browser iscrivendosi e abilitando le notifiche preferite nel Pannello di Controllo Utente (UCP).<br><br>Per supportare le notifiche push sui dispositivi mobili Apple, il tuo sito deve funzionare come un’applicazione web progressiva (PWA). Apple richiede che gli utenti aggiungano il sito alla schermata Home del proprio dispositivo prima che le notifiche push possano essere abilitate. Configura l’aspetto dell’app in <strong>Impostazioni PWA</strong>.',
	'WEBPUSH_ENABLE'				=> 'Abilita Web Push',
	'WEBPUSH_ENABLE_EXPLAIN'		=> 'Consenti agli utenti di ricevere notifiche sul proprio browser o dispositivo tramite Web Push. Per utilizzare Web Push, è necessario inserire o generare chiavi di identificazione VAPID valide.',
	'WEBPUSH_VAPID_CREDENTIALS'	=> 'Credenziali VAPID',
	'WEBPUSH_VAPID_CREDENTIALS_EXPLAIN'=> 'Queste chiavi identificano la tua board presso i servizi di push. Genera una nuova coppia di chiavi oppure inserisci una coppia esistente qui sotto.',
	'WEBPUSH_VAPID_KEYS_CONFIGURED'=> 'Chiavi configurate',
	'WEBPUSH_VAPID_KEYS_REQUIRED'	=> 'Impostazione richiesta',
	'WEBPUSH_VAPID_KEYS_PENDING'	=> 'Chiavi non salvate',
	'WEBPUSH_GENERATE_VAPID_KEYS'	=> 'Genera coppia di chiavi di identificazione',
	'WEBPUSH_REGENERATE_VAPID_KEYS'=> 'Genera una nuova coppia di chiavi',
	'WEBPUSH_ROTATE_VAPID_KEYS_TITLE'=> 'Generare una nuova coppia di chiavi VAPID?',
	'WEBPUSH_ROTATE_VAPID_KEYS_CONFIRM'=> 'Il salvataggio di nuove chiavi renderà non valide tutte le iscrizioni Web Push esistenti. Gli utenti non riceveranno notifiche Web Push fino alla loro successiva visita alla board, momento in cui le iscrizioni verranno ricreate.',
	'WEBPUSH_VAPID_KEYS_GENERATED'=> 'Nuova coppia di chiavi generata. Invia il modulo per attivarla.',
	'WEBPUSH_VAPID_KEYS_GENERATION_FAILED'=> 'Non è stato possibile generare una coppia di chiavi in questo browser. Inserisci manualmente una coppia valida oppure prova a utilizzare un browser supportato.',
	'WEBPUSH_VAPID_KEYS_INVALID'	=> 'Le chiavi di identificazione VAPID non sono valide.',
	'WEBPUSH_VAPID_ROTATION_WARNING'=> '<strong>Importante:</strong> La modifica di una delle due chiavi rende non valide tutte le iscrizioni Web Push esistenti.',
	'WEBPUSH_VAPID_PUBLIC'			=> 'Chiave pubblica di identificazione del server',
	'WEBPUSH_VAPID_PUBLIC_EXPLAIN'	=> 'Condivisa con i servizi push per autenticare i messaggi inviati dalla tua board.',
	'WEBPUSH_VAPID_PRIVATE'			=> 'Chiave privata di identificazione del server',
	'WEBPUSH_VAPID_PRIVATE_EXPLAIN'	=> 'Firma i messaggi push in uscita. Deve essere abbinata alla relativa chiave pubblica e mantenuta riservata.',
	'WEBPUSH_VAPID_PRIVATE_KEEP'	=> 'Lasciare vuoto per mantenere la chiave privata memorizzata',
	'WEBPUSH_VAPID_PRIVATE_ENTER'	=> 'Inserisci una chiave privata o genera una coppia di chiavi',
	'WEBPUSH_SHOW_PRIVATE_KEY'		=> 'Mostra chiave privata',
	'WEBPUSH_HIDE_PRIVATE_KEY'		=> 'Nascondi chiave privata',
	'WEBPUSH_METHOD_ENABLED'		=> 'Abilita per impostazione predefinita le notifiche push web basate sull\'utente',
	'WEBPUSH_METHOD_ENABLED_EXPLAIN'=> 'Quando questa impostazione è attiva, gli utenti che hanno anche abilitato e consentito le notifiche del browser inizieranno a riceverle automaticamente. È possibile accedere alle impostazioni delle notifiche nel PCU (Pannello Controllo Utente) per disattivare eventuali notifiche indesiderate.<br><br>Se questa impostazione è disattivata, gli utenti non riceveranno alcuna notifica — anche qualora avessero abilitato le notifiche push — finché non accederanno alle impostazioni delle notifiche nel PCU per autorizzare specificamente quelle che desiderano ricevere.',
	'WEBPUSH_DROPDOWN_SUBSCRIBE'	=> 'Mostra le impostazioni Web Push nel menu a discesa delle notifiche',
	'WEBPUSH_DROPDOWN_SUBSCRIBE_EXPLAIN'=> 'Mostra o nascondi l’interruttore “Abilita notifiche web push” nel menu a discesa delle notifiche. Ciò consente agli utenti di attivare o disattivare facilmente le notifiche push da qualsiasi pagina del forum.',
	'WEBPUSH_POPUP_PROMPT'			=> 'Mostra un popup agli utenti registrati non iscritti alle notifiche push',
	'WEBPUSH_POPUP_PROMPT_EXPLAIN'	=> 'Mostra un messaggio pop-up che chiede agli utenti registrati se desiderano ricevere notifiche push. Il pop-up apparirà solo agli utenti registrati che non sono ancora iscritti e che non hanno espresso un rifiuto in precedenza.',
	'WEBPUSH_INSECURE_SERVER_ERROR' => 'Questo forum non utilizza un protocollo sicuro SSL/HTTPS, requisito necessario per abilitare le notifiche push web. In alternativa, l\'ambiente del server potrebbe essere configurato in modo errato. Assicurati che le variabili d\'ambiente del server <em>HTTPS</em> e <em>HEADER_CLIENT_PROTO</em> siano configurate correttamente.',

	// PWA Settings
	'ACP_PWA_SETTINGS_EXPLAIN'	=> 'Le Progressive Web App (PWA) consentono agli utenti di installare la tua board sul proprio dispositivo mobile e di utilizzarla come un’app. Queste impostazioni definiscono il nome dell’app, le icone, i colori e gli inviti all’installazione che vengono mostrati agli utenti.',
	'PWA_METADATA_ENABLED'		=> 'Abilita metadati PWA',
	'PWA_METADATA_ENABLED_EXPLAIN'=> 'Abilita l’inserimento del link al manifest della web app e i relativi metadati PWA nell’intestazione della pagina. Disabilita questa opzione se i metadati PWA della board sono già forniti da un’altra estensione o dal tuo stile. Questa impostazione non disabilita le notifiche push web (Web Push) né il banner di installazione dell’app.',
	'PWA_SHORT_NAME'			=> 'Nome breve del sito',
	'PWA_SHORT_NAME_EXPLAIN'	=> 'Il nome del tuo sito, composto da un massimo di 12 caratteri, che potrà essere utilizzato come etichetta per un’icona sulla schermata iniziale di un dispositivo mobile. (Se questo campo viene lasciato vuoto, verranno utilizzati i primi 12 caratteri del <samp>Nome Board</samp>.)',
	'PWA_SHORT_NAME_INVALID'	=> '“Nome breve del sito” eccede il limite di 12 caratteri.',
	'PWA_ICON_SMALL'			=> 'Icona dispositivo mobile piccola',
	'PWA_ICON_SMALL_EXPLAIN'	=> 'Nome del file di un’immagine PNG di 192px x 192px. Questo file deve essere caricato sulla tua board nella directory: <samp>%s</samp>',
	'PWA_ICON_LARGE'			=> 'Icona dispositivo mobile grande',
	'PWA_ICON_LARGE_EXPLAIN'	=> 'Nome del file di un\'immagine PNG di 512px x 512px. Questo file deve essere caricato sulla tua board nella directory: <samp>%s</samp>',
	'PWA_ICON_SIZE_INVALID'		=> '“%s” non ha le dimensioni dell\'immagine corrette.',
	'PWA_ICON_MIME_INVALID'		=> '“%s” deve essere un file immagine PNG.',
	'PWA_ICON_INVALID'			=> '“%s” non è un file immagine valido oppure non si trova nella posizione prevista. Verifica che il nome e la posizione del file siano corretti.',
	'PWA_ICON_NOT_PROVIDED'		=> '%s Il campo non deve essere vuoto. Tutti i campi icona devono contenere un\'immagine.',
	'PWA_THEME_COLOURS'			=> 'Colori del tema &amp; di sfondo (opzionale)',
	'PWA_THEME_COLOURS_EXPLAIN'	=> 'Viene utilizzato per specificare il colore predefinito dell\'interfaccia utente della propria applicazione web. I colori del tema possono essere applicati a vari elementi dell\'interfaccia del browser, come la barra degli strumenti, la barra degli indirizzi e la barra di stato. I colori di sfondo vengono visualizzati nella finestra dell\'applicazione prima che i fogli di stile dell\'applicazione stessa siano stati caricati.',
	'PWA_COLOURS'				=> 'Colori',
	'PWA_THEME_COLOUR'			=> 'Colore tema',
	'PWA_BACKGROUND_COLOUR'		=> 'Colore sfondo',
	'PWA_DETECT_COLOURS'		=> 'Rileva i colori',
	'PWA_DETECTING_COLOURS'		=> 'Rilevamento…',
	'PWA_DETECT_COLOURS_FAILED'	=> 'Impossibile rilevare il colore di sfondo di questo stile.',
	'PWA_DETECT_COLOURS_NO_BG'	=> 'Lo stile non presenta alcun colore di sfondo per HTML o body.',
	'PWA_INVALID_COLOUR'		=> 'Il codice colore “<samp>%s</samp>” non è un codice esadecimale valido.',
	'PWA_SHOW_INSTALL_BANNER'	=> 'Mostra il banner di installazione dell\'app',
	'PWA_SHOW_INSTALL_BANNER_EXPLAIN'	=> 'Mostra un avviso sui dispositivi mobili compatibili che invita gli utenti a installare la tua board come app.',
]);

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
	// Web push settings
	'ACP_WEBPUSH_SETTINGS_EXPLAIN'			=> 'Hier kannst du Web Push für Board-Benachrichtigungen aktivieren. Web Push ist ein Protokoll zur Echtzeit-Übermittlung von Ereignissen an Benutzeragenten, die häufig als Push-Nachrichten bezeichnet werden. Es ist mit den meisten modernen Browsern auf Desktop- und Mobilgeräten kompatibel. Benutzer können das Empfangen von Web-Push-Mitteilungen in ihrem Browser aktivieren, indem sie in ihrem persönlichen Bereich ihre bevorzugten Benachrichtigungen abonnieren und aktivieren.<br><br>Um Push-Benachrichtigungen auf Apple-Mobilgeräten zu unterstützen, muss deine Website als Progressive Web App (PWA) funktionieren. Apple verlangt, dass Benutzer die Website zum Startbildschirm ihres Geräts hinzufügen, bevor Push-Benachrichtigungen aktiviert werden können. Das Erscheinungsbild der App kannst du unter <strong>PWA-Einstellungen</strong> anpassen.',
	'WEBPUSH_ENABLE'						=> 'Web Push aktivieren',
	'WEBPUSH_ENABLE_EXPLAIN'				=> 'Erlaubt Benutzern, Benachrichtigungen über Web Push in ihrem Browser oder auf ihrem Gerät zu empfangen. Um Web Push nutzen zu können, musst du gültige VAPID-Schlüssel eingeben oder generieren.',
	'WEBPUSH_VAPID_CREDENTIALS'			=> 'VAPID-Schlüssel',
	'WEBPUSH_VAPID_CREDENTIALS_EXPLAIN'	=> 'Diese Schlüssel identifizieren dein Board gegenüber den Push-Diensten. Generiere unten ein neues Schlüsselpaar oder gib ein vorhandenes Paar ein.',
	'WEBPUSH_VAPID_KEYS_CONFIGURED'		=> 'Schlüssel konfiguriert',
	'WEBPUSH_VAPID_KEYS_REQUIRED'			=> 'Einrichtung erforderlich',
	'WEBPUSH_VAPID_KEYS_PENDING'			=> 'Nicht gespeicherte Schlüssel',
	'WEBPUSH_GENERATE_VAPID_KEYS'			=> 'Schlüsselpaar generieren',
	'WEBPUSH_REGENERATE_VAPID_KEYS'		=> 'Neues Schlüsselpaar generieren',
	'WEBPUSH_ROTATE_VAPID_KEYS_TITLE'		=> 'Ein neues VAPID-Schlüsselpaar generieren?',
	'WEBPUSH_ROTATE_VAPID_KEYS_CONFIRM'	=> 'Durch das Speichern neuer Schlüssel werden alle vorhandenen Web-Push-Abonnements ungültig. Benutzer erhalten keine Web-Push-Benachrichtigungen mehr, bis sie das Board das nächste Mal besuchen; dabei werden ihre Abonnements neu erstellt.',
	'WEBPUSH_VAPID_KEYS_GENERATED'			=> 'Neues Schlüsselpaar generiert. Klicke auf „Absenden“, um es zu aktivieren.',
	'WEBPUSH_VAPID_KEYS_GENERATION_FAILED'	=> 'In diesem Browser konnte kein Schlüsselpaar generiert werden. Gib manuell ein gültiges Paar ein oder verwende einen unterstützten Browser.',
	'WEBPUSH_VAPID_KEYS_INVALID'			=> 'Die VAPID-Schlüssel sind ungültig.',
	'WEBPUSH_VAPID_ROTATION_WARNING'		=> '<strong>Wichtig:</strong> Das Ändern eines der Schlüssel macht alle vorhandenen Web-Push-Abonnements ungültig.',
	'WEBPUSH_VAPID_PUBLIC'					=> 'Öffentlicher Schlüssel zur Serveridentifikation',
	'WEBPUSH_VAPID_PUBLIC_EXPLAIN'			=> 'Wird an Push-Dienste übergeben, um Nachrichten zu authentifizieren, die von deinem Board gesendet werden.',
	'WEBPUSH_VAPID_PRIVATE'				=> 'Privater Schlüssel zur Serveridentifikation',
	'WEBPUSH_VAPID_PRIVATE_EXPLAIN'		=> 'Signiert ausgehende Push-Nachrichten. Er muss zu dem zugehörigen öffentlichen Schlüssel passen und geheim gehalten werden.',
	'WEBPUSH_VAPID_PRIVATE_KEEP'			=> 'Leer lassen, um den gespeicherten privaten Schlüssel beizubehalten',
	'WEBPUSH_VAPID_PRIVATE_ENTER'			=> 'Gib einen privaten Schlüssel ein oder generiere ein Schlüsselpaar',
	'WEBPUSH_SHOW_PRIVATE_KEY'				=> 'Privaten Schlüssel anzeigen',
	'WEBPUSH_HIDE_PRIVATE_KEY'				=> 'Privaten Schlüssel ausblenden',
	'WEBPUSH_METHOD_ENABLED'				=> 'Benutzerbasierte Web-Push-Benachrichtigungen standardmäßig aktivieren',
	'WEBPUSH_METHOD_ENABLED_EXPLAIN'		=> 'Wenn diese Einstellung aktiviert ist, erhalten Benutzer, die Browser-Benachrichtigungen ebenfalls aktiviert und zugelassen haben, diese automatisch. Sie können in ihrem persönlichen Bereich unter „Benachrichtigungen einstellen“ unerwünschte Benachrichtigungen deaktivieren.<br><br>Wenn diese Einstellung deaktiviert ist, erhalten Benutzer keine Benachrichtigungen, auch wenn sie Push-Benachrichtigungen aktiviert haben, bis sie in ihrem persönlichen Bereich unter „Benachrichtigungen einstellen“ die gewünschten Benachrichtigungen aktivieren.',
	'WEBPUSH_DROPDOWN_SUBSCRIBE'			=> 'Web-Push-Einstellungen im Benachrichtigungs-Menü anzeigen',
	'WEBPUSH_DROPDOWN_SUBSCRIBE_EXPLAIN'	=> 'Zeigt den Umschalter „Web Push aktivieren“ im Benachrichtigungs-Menü an oder blendet ihn aus. Dadurch können Benutzer Push-Benachrichtigungen von jeder Seite des Forums aus einfach aktivieren oder deaktivieren.',
	'WEBPUSH_POPUP_PROMPT'					=> 'Popup für nicht abonnierte Mitglieder anzeigen',
	'WEBPUSH_POPUP_PROMPT_EXPLAIN'			=> 'Zeigt eine Popup-Meldung an, die registrierte Mitglieder fragt, ob sie Push-Benachrichtigungen erhalten möchten. Das Popup wird nur Mitgliedern angezeigt, die derzeit kein Abonnement haben und die Benachrichtigungen zuvor nicht abgelehnt haben.',
	'WEBPUSH_INSECURE_SERVER_ERROR'		=> 'Dieses Board verwendet kein sicheres SSL/HTTPS-Protokoll, das für die Aktivierung von Web-Push-Benachrichtigungen erforderlich ist. Alternativ könnte die Serverumgebung falsch konfiguriert sein. Stelle sicher, dass die Server-Umgebungsvariablen <em>HTTPS</em> und <em>HEADER_CLIENT_PROTO</em> korrekt konfiguriert sind.',
	// PWA Settings
	'ACP_PWA_SETTINGS_EXPLAIN'				=> 'Progressive Web Apps (PWAs) ermöglichen es Benutzern, dein Board auf ihrem Mobilgerät zu installieren und wie eine App zu nutzen. Diese Einstellungen steuern den App-Namen, die Symbole, die Farben und die Installationsaufforderungen, die Benutzern angezeigt werden.',
	'PWA_METADATA_ENABLED'					=> 'PWA-Metadaten ausgeben',
	'PWA_METADATA_ENABLED_EXPLAIN'			=> 'Gibt den Web-App-Manifest-Link und zugehörige PWA-Metadaten im Seitenkopf aus. Deaktiviere diese Option, wenn eine andere Erweiterung oder dein Style die PWA-Metadaten des Boards bereits bereitstellt. Dies deaktiviert weder Web Push noch das Banner zur App-Installation.',
	'PWA_SHORT_NAME'						=> 'Kurzer Seitenname',
	'PWA_SHORT_NAME_EXPLAIN'				=> 'Der Name deiner Website mit höchstens 12 Zeichen, der als Beschriftung für ein Symbol auf dem Startbildschirm eines Mobilgeräts verwendet werden kann. (Wenn dieses Feld leer bleibt, werden die ersten 12 Zeichen des Felds <samp>Name des Boards</samp> verwendet.)',
	'PWA_SHORT_NAME_INVALID'				=> '„Kurzer Seitenname“ überschreitet die 12-Zeichen-Grenze.',
	'PWA_ICON_SMALL'						=> 'Kleines Symbol für Mobilgeräte',
	'PWA_ICON_SMALL_EXPLAIN'				=> 'Dateiname eines PNG-Bildes mit 192 x 192 Pixeln. Diese Datei muss in das Verzeichnis <samp>%s</samp> deines Boards hochgeladen werden.',
	'PWA_ICON_LARGE'						=> 'Großes Symbol für Mobilgeräte',
	'PWA_ICON_LARGE_EXPLAIN'				=> 'Dateiname eines PNG-Bildes mit 512 x 512 Pixeln. Diese Datei muss in das Verzeichnis <samp>%s</samp> deines Boards hochgeladen werden.',
	'PWA_ICON_SIZE_INVALID'				=> '„%s“ hat nicht die richtigen Bildabmessungen.',
	'PWA_ICON_MIME_INVALID'				=> '„%s“ muss eine PNG-Bilddatei sein.',
	'PWA_ICON_INVALID'						=> '„%s“ ist keine gültige Bilddatei oder fehlt am erwarteten Speicherort. Überprüfe, ob Dateiname und Speicherort korrekt sind.',
	'PWA_ICON_NOT_PROVIDED'				=> 'Das Feld %s darf nicht leer sein. Alle Symbolfelder müssen ein Bild enthalten.',
	'PWA_THEME_COLOURS'					=> 'Design- &amp; Hintergrundfarben (optional)',
	'PWA_THEME_COLOURS_EXPLAIN'			=> 'Legt die Standardfarbe für die Benutzeroberfläche deiner Web-App fest. Die Designfarbe kann auf verschiedene Browser-Elemente wie die Symbolleiste, die Adressleiste und die Statusleiste angewendet werden. Die Hintergrundfarbe erscheint im Anwendungsfenster, bevor die Stylesheets deiner App geladen wurden.',
	'PWA_COLOURS'							=> 'Farben',
	'PWA_THEME_COLOUR'						=> 'Designfarbe',
	'PWA_BACKGROUND_COLOUR'				=> 'Hintergrundfarbe',
	'PWA_DETECT_COLOURS'					=> 'Farben ermitteln',
	'PWA_DETECTING_COLOURS'				=> 'Farben werden ermittelt…',
	'PWA_DETECT_COLOURS_FAILED'			=> 'Die Hintergrundfarbe dieses Styles konnte nicht ermittelt werden.',
	'PWA_DETECT_COLOURS_NO_BG'				=> 'Der Style definiert keine Hintergrundfarbe für HTML oder body.',
	'PWA_INVALID_COLOUR'					=> 'Der Farbcode „<samp>%s</samp>“ ist kein gültiger Hexadezimalcode.',
	'PWA_SHOW_INSTALL_BANNER'				=> 'Banner zur App-Installation anzeigen',
	'PWA_SHOW_INSTALL_BANNER_EXPLAIN'		=> 'Zeigt auf unterstützten Mobilgeräten eine Aufforderung an, die Benutzer einlädt, dein Board als App zu installieren.',
]);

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
	// Web push settings
	'ACP_WEBPUSH_SETTINGS_EXPLAIN'	     => 'Ici, vous pouvez activer Web Push pour les notifications du forum. Web Push est un protocole permettant de transmettre en temps réel des événements aux agents utilisateurs, communément appelés messages push. Il est compatible avec la majorité des navigateurs modernes sur les appareils de bureau et mobiles. Les utilisateurs peuvent choisir de recevoir des alertes Web Push dans leur navigateur en s’abonnant et en activant leurs notifications préférées dans le PCU. Configurez l’apparence de l’application dans les <strong>paramètres PWA</strong>.',
	'WEBPUSH_ENABLE'				     => 'Activer les notifications web push',
	'WEBPUSH_ENABLE_EXPLAIN'		     => 'Autorisez les utilisateurs à recevoir des notifications dans leur navigateur ou appareil via Web Push. Pour utiliser Web Push, vous devez saisir ou générer des clés d’identification VAPID valides.',
	'WEBPUSH_VAPID_CREDENTIALS'	=> 'Identifiants VAPID',
	'WEBPUSH_VAPID_CREDENTIALS_EXPLAIN'=> 'Ces clés permettent d’identifier votre forum auprès des services de notifications Push. Vous pouvez générer une nouvelle paire de clés ou saisir une paire existante ci-dessous.',
	'WEBPUSH_VAPID_KEYS_CONFIGURED'=> 'Clés configurées',
	'WEBPUSH_VAPID_KEYS_REQUIRED'	=> 'Configuration requise',
	'WEBPUSH_VAPID_KEYS_PENDING'	=> 'Clés non enregistrées',
	'WEBPUSH_GENERATE_VAPID_KEYS'	=> 'Générer une paire de clés',
	'WEBPUSH_REGENERATE_VAPID_KEYS'=> 'Générer une nouvelle paire de clés',
	'WEBPUSH_ROTATE_VAPID_KEYS_TITLE'=> 'Générer une nouvelle paire de clés VAPID ?',
	'WEBPUSH_ROTATE_VAPID_KEYS_CONFIRM'=> 'L’enregistrement de nouvelles clés invalidera tous les abonnements Web Push existants. Les utilisateurs ne recevront plus de notifications Web Push jusqu’à leur prochaine visite sur le forum, au cours de laquelle leurs abonnements seront recréés.',
	'WEBPUSH_VAPID_KEYS_GENERATED'=> 'Nouvelle paire de clés générée. Validez ce formulaire pour l’activer.',
	'WEBPUSH_VAPID_KEYS_GENERATION_FAILED'=> 'Impossible de générer une paire de clés dans ce navigateur. Saisissez manuellement une paire valide ou essayez avec un navigateur compatible.',
	'WEBPUSH_VAPID_KEYS_INVALID'	=> 'Les clés d’identification VAPID sont invalides.',
	'WEBPUSH_VAPID_ROTATION_WARNING'=> '<strong>Important :</strong> toute modification de l’une des deux clés invalide tous les abonnements Web Push existants.',
	'WEBPUSH_VAPID_PUBLIC'			=> 'Clé publique d’identification du serveur',
	'WEBPUSH_VAPID_PUBLIC_EXPLAIN'	=> 'Cette clé est communiquée aux services Push afin d’authentifier les messages envoyés par votre forum.',
	'WEBPUSH_VAPID_PRIVATE'			=> 'Clé privée d’identification du serveur',
	'WEBPUSH_VAPID_PRIVATE_EXPLAIN'	=> 'Cette clé signe les notifications Push envoyées. Elle doit correspondre à la clé publique associée et rester strictement confidentielle.',
	'WEBPUSH_VAPID_PRIVATE_KEEP'	=> 'Laissez ce champ vide pour conserver la clé privée enregistrée.',
	'WEBPUSH_VAPID_PRIVATE_ENTER'	=> 'Saisissez une clé privée ou générez une paire de clés.',
	'WEBPUSH_SHOW_PRIVATE_KEY'		=> 'Afficher la clé privée',
	'WEBPUSH_HIDE_PRIVATE_KEY'		=> 'Masquer la clé privée',
	'WEBPUSH_METHOD_ENABLED'		=> 'Activer par défaut les notifications Web Push pour les utilisateurs',
	'WEBPUSH_METHOD_ENABLED_EXPLAIN'=> 'Lorsque cette option est activée, les utilisateurs qui ont également activé et autorisé les notifications dans leur navigateur commenceront à les recevoir automatiquement. Ils peuvent accéder aux paramètres de notification du panneau de contrôle de l’utilisateur (PCU) pour désactiver les notifications qu’ils ne souhaitent pas recevoir.<br><br>Si cette option est désactivée, les utilisateurs ne recevront aucune notification, même s’ils ont activé les notifications Push, tant qu’ils ne se seront pas rendus dans les paramètres de notification du PCU pour autoriser les notifications spécifiques qu’ils souhaitent recevoir.',
	'WEBPUSH_DROPDOWN_SUBSCRIBE'	=> 'Afficher les paramètres Web Push dans le menu déroulant des notifications',
	'WEBPUSH_DROPDOWN_SUBSCRIBE_EXPLAIN'=> 'Afficher ou masquer l’interrupteur « Activer les notifications Web Push » dans le menu déroulant des notifications. Les utilisateurs peuvent ainsi activer ou désactiver facilement les notifications Push depuis n’importe quelle page du forum.',
	'WEBPUSH_POPUP_PROMPT'			=> 'Afficher une fenêtre contextuelle aux membres non abonnés',
	'WEBPUSH_POPUP_PROMPT_EXPLAIN'	=> 'Afficher une fenêtre contextuelle demandant aux membres enregistrés s’ils souhaitent recevoir des notifications Push. Elle ne sera affichée qu’aux membres qui ne sont pas actuellement abonnés et qui n’ont pas déjà refusé cette proposition.',
	'WEBPUSH_INSECURE_SERVER_ERROR' => 'Ce forum n’utilise pas de connexion sécurisée SSL/HTTPS, indispensable pour activer les notifications Web Push. Il est également possible que l’environnement du serveur soit mal configuré. Vérifiez que les variables d’environnement du serveur <em>HTTPS</em> et <em>HEADER_CLIENT_PROTO</em> sont correctement configurées.',

	// PWA Settings
	'ACP_PWA_SETTINGS_EXPLAIN'	=> 'Les Progressive Web Apps (PWA) permettent aux utilisateurs d’installer votre forum sur leur appareil mobile et de l’utiliser comme une application. Ces paramètres permettent de contrôler le nom de l’application, les icônes, les couleurs et les invites d’installation affichées aux utilisateurs.',
	'PWA_SHORT_NAME'			=> 'Nom court du site',
	'PWA_SHORT_NAME_EXPLAIN'	=> 'Nom de votre site comportant 12 caractères ou moins, qui peut être utilisé comme libellé pour une icône sur l’écran d’accueil d’un appareil mobile. (Si ce champ est laissé vide, les 12 premiers caractères du <samp>Nom du site</samp> seront utilisés.)',
	'PWA_SHORT_NAME_INVALID'	=> 'Le « Nom court du site » dépasse la limite de 12 caractères.',
	'PWA_ICON_SMALL'			=> 'Petite icône pour appareil mobile',
	'PWA_ICON_SMALL_EXPLAIN'	=> 'Nom de fichier d’une image PNG de 192 x 192 pixels. Ce fichier doit être importé dans le répertoire <samp>%s</samp> de votre forum.',
	'PWA_ICON_LARGE'			=> 'Grande icône pour appareil mobile',
	'PWA_ICON_LARGE_EXPLAIN'	=> 'Nom de fichier d’une image PNG de 512 x 512 pixels. Ce fichier doit être importé dans le répertoire <samp>%s</samp> de votre forum.',
	'PWA_ICON_SIZE_INVALID'		=> '« %s » n’a pas les dimensions d’image correctes.',
	'PWA_ICON_MIME_INVALID'		=> '« %s  » doit être un fichier image PNG.',
	'PWA_ICON_INVALID'			=> '«  %s » n’est pas un fichier image valide ou est absent de l’emplacement attendu. Vérifiez que le nom et l’emplacement du fichier sont corrects.',
	'PWA_ICON_NOT_PROVIDED'		=> 'Le champ %s ne doit pas être vide. Tous les champs d’icône doivent contenir une image.',
	'PWA_THEME_COLOURS'			=> 'Couleurs du thème et de l’arrière-plan (facultatif)',
	'PWA_THEME_COLOURS_EXPLAIN'	=> 'Permet de définir la couleur par défaut de l’interface utilisateur de votre application web. Les couleurs du thème peuvent être appliquées à différents éléments de l’interface du navigateur, tels que la barre d’outils, la barre d’adresse et la barre d’état. Les couleurs d’arrière-plan apparaissent dans la fenêtre de l’application avant le chargement des feuilles de style de votre application.',
	'PWA_COLOURS'				=> 'Couleurs',
	'PWA_THEME_COLOUR'			=> 'Couleur du thème',
	'PWA_BACKGROUND_COLOUR'		=> 'Couleur de fond',
	'PWA_INVALID_COLOUR'		=> 'Le code couleur « <samp>%s</samp> » n’est pas un code hexadécimal valide.',
	'PWA_SHOW_INSTALL_BANNER'	=> 'Afficher la bannière d’installation de l’application',
	'PWA_SHOW_INSTALL_BANNER_EXPLAIN'	=> 'Afficher une invite sur les appareils mobiles compatibles pour proposer aux utilisateurs d’installer votre forum comme une application.',
	'PWA_METADATA_ENABLED'		=> 'Générer les métadonnées PWA',
	'PWA_METADATA_ENABLED_EXPLAIN'=> 'Ajoute dans l’en-tête des pages le lien vers le manifeste de l’application web et les métadonnées PWA associées. Désactivez cette option si une autre extension ou votre style fournit déjà les métadonnées PWA du forum. Cela ne désactive ni les notifications push ni la bannière d’installation de l’application.',
	'PWA_DETECT_COLOURS'		=> 'Détecter les couleurs',
	'PWA_DETECTING_COLOURS'		=> 'Détection…',
	'PWA_DETECT_COLOURS_FAILED'	=> 'Impossible de détecter la couleur de fond de ce style.',
	'PWA_DETECT_COLOURS_NO_BG'	=> 'Le style ne définit aucune couleur de fond pour HTML ou body.',
]);

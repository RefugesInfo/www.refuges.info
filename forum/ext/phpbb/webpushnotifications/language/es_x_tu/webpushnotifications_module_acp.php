<?php
/**
 *
 * phpBB Browser Push Notifications. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2023, phpBB Limited <https://www.phpbb.com>
 * @license GNU General Public License, version 2 (GPL-2.0)
 * @Spanish translation by andares (https://www.phpbb-es.com) (1.2.0) (11.2026)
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
	'ACP_WEBPUSH_SETTINGS_EXPLAIN'	=> 'Aquí puedes activar las notificaciones Web Push para el foro. Web Push es un protocolo para el envío en tiempo real de eventos a los agentes de usuario, lo que se conoce comúnmente como «mensajes push». Es compatible con la mayoría de los navegadores modernos, tanto en ordenadores de sobremesa como en dispositivos móviles. Los usuarios pueden optar por recibir alertas Web Push en su navegador suscribiéndose y activando sus notificaciones preferidas en el UCP.<br><br>Para que las notificaciones push funcionen en los dispositivos móviles de Apple, tu sitio web debe funcionar como una aplicación web progresiva (PWA). Apple exige que los usuarios añadan el sitio a la pantalla de inicio de su dispositivo antes de que se puedan activar las notificaciones push. Configura el aspecto de la aplicación en <strong>Configuración de PWA</strong>.',
	'WEBPUSH_ENABLE'				=> 'Habilitar Web Push',
	'WEBPUSH_ENABLE_EXPLAIN'		=> 'Permite a los usuarios recibir notificaciones en su navegador o dispositivo mediante Web Push. Para utilizar Web Push, debes introducir o generar claves de identificación VAPID válidas.',
	'WEBPUSH_VAPID_CREDENTIALS'	=> 'Credenciales VAPID',
	'WEBPUSH_VAPID_CREDENTIALS_EXPLAIN'=> 'Estas claves identifican tu foro ante los servicios de notificaciones push. Genera un nuevo par de claves o introduce uno ya existente a continuación.',
	'WEBPUSH_VAPID_KEYS_CONFIGURED'=> 'Claves configuradas',
	'WEBPUSH_VAPID_KEYS_REQUIRED'	=> 'Configuración necesaria',
	'WEBPUSH_VAPID_KEYS_PENDING'	=> 'Claves sin guardar',
	'WEBPUSH_GENERATE_VAPID_KEYS'	=> 'Generar par de claves',
	'WEBPUSH_REGENERATE_VAPID_KEYS'=> 'Generar nuevo par de claves',
	'WEBPUSH_ROTATE_VAPID_KEYS_TITLE'=> '¿Deseas generar un nuevo par de claves VAPID?',
	'WEBPUSH_ROTATE_VAPID_KEYS_CONFIRM'=> 'Al guardar las nuevas claves, se invalidarán todas las suscripciones a notificaciones Web Push existentes. Los usuarios no recibirán notificaciones Web Push hasta su próxima visita al foro, momento en el que se volverán a crear sus suscripciones.',
	'WEBPUSH_VAPID_KEYS_GENERATED'=> 'Se ha generado un nuevo par de claves. Envía este formulario para activarlo.',
	'WEBPUSH_VAPID_KEYS_GENERATION_FAILED'=> 'No se ha podido generar un par de claves en este navegador. Introduce un par válido manualmente o prueba con un navegador compatible.',
	'WEBPUSH_VAPID_KEYS_INVALID'	=> 'Las claves de identificación VAPID no son válidas.',
	'WEBPUSH_VAPID_ROTATION_WARNING'=> '<strong>Importante:</strong> El cambio de cualquiera de las claves invalida todas las suscripciones a notificaciones Web Push existentes.',
	'WEBPUSH_VAPID_PUBLIC'			=> 'Clave pública de identificación del servidor',
	'WEBPUSH_VAPID_PUBLIC_EXPLAIN'	=> 'Se comparte con los servicios de notificaciones push para autenticar los mensajes enviados desde tu foro.',
	'WEBPUSH_VAPID_PRIVATE'			=> 'Clave privada de identificación del servidor',
	'WEBPUSH_VAPID_PRIVATE_EXPLAIN'	=> 'Firma los mensajes push salientes. Debe ir acompañada de su clave pública correspondiente y mantenerse confidencial.',
	'WEBPUSH_VAPID_PRIVATE_KEEP'	=> 'Déjalo en blanco para conservar la clave privada almacenada',
	'WEBPUSH_VAPID_PRIVATE_ENTER'	=> 'Introduce una clave privada o genera un par de claves',
	'WEBPUSH_SHOW_PRIVATE_KEY'		=> 'Mostrar clave privada',
	'WEBPUSH_HIDE_PRIVATE_KEY'		=> 'Ocultar clave privada',
	'WEBPUSH_METHOD_ENABLED'		=> 'Habilitar notificaciones web push basadas en usuarios por defecto',
	'WEBPUSH_METHOD_ENABLED_EXPLAIN'=> 'Cuando esta configuración está habilitada, los usuarios que también hayan habilitado y permitido las notificaciones del navegador comenzarán a recibirlas automáticamente. Pueden visitar la configuración de notificaciones en el UCP para desactivar las notificaciones no deseadas.<br><br>Si esta configuración está deshabilitada, los usuarios no recibirán ninguna notificación, incluso si han habilitado las notificaciones push, hasta que visiten la configuración de notificaciones en el UCP para permitir las notificaciones específicas que deseen recibir.',
	'WEBPUSH_DROPDOWN_SUBSCRIBE'	=> 'Mostrar configuración de web push en el menú desplegable de notificaciones',
	'WEBPUSH_DROPDOWN_SUBSCRIBE_EXPLAIN'=> 'Muestra u oculta el interruptor “Habilitar Web Push” en el menú desplegable de notificaciones. Esto permite a los usuarios habilitar o deshabilitar fácilmente las notificaciones push desde cualquier página del foro.',
	'WEBPUSH_POPUP_PROMPT'			=> 'Mostrar un mensaje emergente para los usuarios no suscritos',
	'WEBPUSH_POPUP_PROMPT_EXPLAIN'	=> 'Mostrar un mensaje emergente en el que se pregunte a los usuarios registrados si desean recibir notificaciones push. El mensaje emergente solo aparecerá para aquellos usuarios que no estén suscritos actualmente y que no hayan rechazado esta opción anteriormente.',
	'WEBPUSH_INSECURE_SERVER_ERROR' => 'Este foro no está utilizando un protocolo seguro SSL/HTTPS, el cual es requerido para habilitar las notificaciones web push. Alternativamente, el entorno del servidor podría estar mal configurado. Asegúrate de que las variables de entorno del servidor <em>HTTPS</em> y <em>HEADER_CLIENT_PROTO</em> estén correctamente configuradas.',

	// PWA Settings
	'ACP_PWA_SETTINGS_EXPLAIN'	=> 'Las aplicaciones web progresivas (PWA) permiten a los usuarios instalar su foro en su dispositivo móvil y utilizarlo como si fuera una aplicación. Estos ajustes controlan el nombre de la aplicación, los iconos, los colores y las indicaciones de instalación que se muestran a los usuarios.',
	'PWA_METADATA_ENABLED'		=> 'Mostrar metadatos de PWA',
	'PWA_METADATA_ENABLED_EXPLAIN'=> 'Mostrar el enlace al manifiesto de la aplicación web y los metadatos de PWA relacionados en el encabezado de la página. Desactiva esta opción si otra extensión o tu propio estilo ya proporcionan los metadatos de PWA del foro. Esto no desactiva las notificaciones push web ni el banner de instalación de la aplicación.',
	'PWA_SHORT_NAME'			=> 'Nombre abreviado del sitio',
	'PWA_SHORT_NAME_EXPLAIN'	=> 'El nombre de tu sitio en 12 caracteres o menos, que puede utilizarse como etiqueta para un icono en la pantalla de inicio de un dispositivo móvil. (Si se deja este campo en blanco, se utilizarán los primeros 12 caracteres de <samp>Nombre del sitio</samp>.)',
	'PWA_SHORT_NAME_INVALID'	=> '“Nombre abreviado del sitio” supera el límite de 12 caracteres.',
	'PWA_ICON_SMALL'			=> 'Icono pequeño para dispositivos móviles',
	'PWA_ICON_SMALL_EXPLAIN'	=> 'Nombre de archivo de una imagen PNG de 192 px × 192 px. Este archivo debe subirse al directorio <samp>%s</samp> de tu foro.',
	'PWA_ICON_LARGE'			=> 'Icono grande para dispositivos móviles',
	'PWA_ICON_LARGE_EXPLAIN'	=> 'Nombre de archivo de una imagen PNG de 512 px × 512 px. Este archivo debe subirse al directorio <samp>%s</samp> de tu foro.',
	'PWA_ICON_SIZE_INVALID'		=> '“%s” no tiene las dimensiones de imagen correctas.',
	'PWA_ICON_MIME_INVALID'		=> '“%s” debe ser un archivo de imagen PNG.',
	'PWA_ICON_INVALID'			=> '“%s” no es un archivo de imagen válido o no se encuentra en la ubicación esperada. Comprueba que el nombre y la ubicación del archivo sean correctos.',
	'PWA_ICON_NOT_PROVIDED'		=> 'El campo %s no debe estar vacío. Todos los campos de icono deben contener una imagen.',
	'PWA_THEME_COLOURS'			=> 'Colores del tema y de fondo (opcional)',
	'PWA_THEME_COLOURS_EXPLAIN'	=> 'Se utiliza para especificar el color predeterminado de la interfaz de usuario de su aplicación web. Los colores del tema pueden aplicarse a diversos elementos de la interfaz de usuario del navegador, como la barra de herramientas, la barra de direcciones y la barra de estado. Los colores de fondo aparecen en la ventana de la aplicación antes de que se hayan cargado las hojas de estilo de su aplicación.',
	'PWA_COLOURS'				=> 'Colores',
	'PWA_THEME_COLOUR'			=> 'Color del tema',
	'PWA_BACKGROUND_COLOUR'		=> 'Color de fondo',
	'PWA_DETECT_COLOURS'		=> 'Detectar colores',
	'PWA_DETECTING_COLOURS'		=> 'Detectando…',
	'PWA_DETECT_COLOURS_FAILED'	=> 'No se ha podido detectar el color de fondo de este estilo.',
	'PWA_DETECT_COLOURS_NO_BG'	=> 'El estilo no tiene color de fondo para HTML o body.',
	'PWA_INVALID_COLOUR'		=> 'El código de color “<samp>%s</samp>” no es un código hexadecimal válido.',
	'PWA_SHOW_INSTALL_BANNER'	=> 'Mostrar banner de instalación de la aplicación',
	'PWA_SHOW_INSTALL_BANNER_EXPLAIN'	=> 'Muestra un mensaje en los dispositivos móviles compatibles invitando a los usuarios a instalar tu foro como una aplicación.',
]);

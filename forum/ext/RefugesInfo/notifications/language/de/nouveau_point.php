<?php
if (!defined('IN_PHPBB'))
{
    exit;
}

if (empty($lang) || !is_array($lang))
{
    $lang = array();
}

$lang = array_merge($lang, array(
    'REFUGESINFO_NOUVEAU_POINT_REFERENCE' => 'Neuer Punkt (%s)',
    'REFUGESINFO_NOUVEAU_POINT_REFERENCE_NOTYPE' => 'Neuer Punkt',
    'REFUGESINFO_NOUVEAU_COMMENTAIRE_REFERENCE' => 'Neuer Kommentar: %s',
    'REFUGESINFO_NOUVEAU_COMMENTAIRE_PHOTO' => 'Neuer Kommentar (Foto)',
    'REFUGESINFO_NOUVEAU_COMMENTAIRE_SANS_TEXTE' => 'Neuer Kommentar',
    'REFUGESINFO_NOUVEAU_COMMENTAIRE_SANS_POINT' => 'Kommentar',
));
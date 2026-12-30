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
    'REFUGESINFO_NOUVEAU_POINT_REFERENCE' => 'Nuevo punto (%s)',
    'REFUGESINFO_NOUVEAU_POINT_REFERENCE_NOTYPE' => 'Nuevo punto',
    'REFUGESINFO_NOUVEAU_COMMENTAIRE_REFERENCE' => 'Nuevo comentario: %s',
    'REFUGESINFO_NOUVEAU_COMMENTAIRE_PHOTO' => 'Nuevo comentario (foto)',
    'REFUGESINFO_NOUVEAU_COMMENTAIRE_SANS_TEXTE' => 'Nuevo comentario',
    'REFUGESINFO_NOUVEAU_COMMENTAIRE_SANS_POINT' => 'Comentario',
));
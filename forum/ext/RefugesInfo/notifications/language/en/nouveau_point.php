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
    'REFUGESINFO_NOUVEAU_POINT_REFERENCE' => 'New point (%s)',
    'REFUGESINFO_NOUVEAU_POINT_REFERENCE_NOTYPE' => 'New point',
    'REFUGESINFO_NOUVEAU_COMMENTAIRE_REFERENCE' => 'New comment: %s',
    'REFUGESINFO_NOUVEAU_COMMENTAIRE_PHOTO' => 'New comment (photo)',
    'REFUGESINFO_NOUVEAU_COMMENTAIRE_SANS_TEXTE' => 'New comment',
    'REFUGESINFO_NOUVEAU_COMMENTAIRE_SANS_POINT' => 'Comment',
));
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
    'REFUGESINFO_NOUVEAU_POINT_REFERENCE' => 'Nouveau point (%s)',
    'REFUGESINFO_NOUVEAU_POINT_REFERENCE_NOTYPE' => 'Nouveau point',
    'REFUGESINFO_NOUVEAU_COMMENTAIRE_REFERENCE' => 'Nouveau commentaire : %s',
    'REFUGESINFO_NOUVEAU_COMMENTAIRE_PHOTO' => 'Nouveau commentaire (photo)',
    'REFUGESINFO_NOUVEAU_COMMENTAIRE_SANS_TEXTE' => 'Nouveau commentaire',
    'REFUGESINFO_NOUVEAU_COMMENTAIRE_SANS_POINT' => 'Commentaire',
));
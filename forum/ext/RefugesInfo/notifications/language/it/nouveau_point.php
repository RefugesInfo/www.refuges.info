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
    'REFUGESINFO_NOUVEAU_POINT_REFERENCE' => 'Nuovo punto (%s)',
    'REFUGESINFO_NOUVEAU_POINT_REFERENCE_NOTYPE' => 'Nuovo punto',
    'REFUGESINFO_NOUVEAU_COMMENTAIRE_REFERENCE' => 'Nuovo commento: %s',
    'REFUGESINFO_NOUVEAU_COMMENTAIRE_PHOTO' => 'Nuovo commento (foto)',
    'REFUGESINFO_NOUVEAU_COMMENTAIRE_SANS_TEXTE' => 'Nuovo commento',
    'REFUGESINFO_NOUVEAU_COMMENTAIRE_SANS_POINT' => 'Commento',
));
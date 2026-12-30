<?php
/**
 * Type de notification phpBB : nouveau commentaire sur un point public de refuges.info.
 * Envoyé exclusivement par la méthode Web Push de phpBB Browser Push Notifications.
 */

namespace RefugesInfo\notifications\notification;

class nouveau_commentaire extends nouveau_point
{
    /** Identifiant du service dans le conteneur phpBB (= notification_type_name en BDD et dans push_data). */
    public const TYPE_SERVICE = 'refugesinfo.notification.type.nouveau_commentaire';

    public function get_type()
    {
        return self::TYPE_SERVICE;
    }

    /**
     * item_id = id_commentaire (et non id_point) : deux commentaires sur le même point
     * doivent pouvoir générer deux notifications distinctes (déduplication par item_id).
     */
    static public function get_item_id($type_data)
    {
        return (int) ($type_data['id_commentaire'] ?? 0);
    }

    public function create_insert_array($type_data, $pre_create_data = array())
    {
        parent::create_insert_array($type_data, $pre_create_data);

        $id_commentaire = (int) ($type_data['id_commentaire'] ?? 0);
        $extrait = self::make_excerpt((string) ($type_data['texte'] ?? ''));
        $a_photo = !empty($type_data['photo_existe']);

        $this->set_data('id_commentaire', $id_commentaire);
        $this->set_data('id_point', (int) ($type_data['id_point'] ?? 0));
        $this->set_data('extrait', $extrait);
        $this->set_data('a_photo', $a_photo);
    }

    /** Nom du point en première ligne du corps de la notification. */
    public function get_title()
    {
        $nom = trim((string) ($this->get_data('nom') ?? ''));
        if ($nom !== '')
        {
            return $nom;
        }

        return $this->language->lang('REFUGESINFO_NOUVEAU_COMMENTAIRE_SANS_POINT');
    }

    /** Seconde ligne : "Nouveau commentaire : <extrait>" (ou mention photo). */
    public function get_reference()
    {
        $this->load_lang();
        if (!$this->language->is_set('REFUGESINFO_NOUVEAU_COMMENTAIRE_REFERENCE'))
        {
            $this->language->add_lang('nouveau_point', 'RefugesInfo/notifications');
        }

        $extrait = trim((string) ($this->get_data('extrait') ?? ''));
        if ($extrait !== '')
        {
            return $this->language->lang('REFUGESINFO_NOUVEAU_COMMENTAIRE_REFERENCE', $extrait);
        }

        if ($this->get_data('a_photo'))
        {
            return $this->language->lang('REFUGESINFO_NOUVEAU_COMMENTAIRE_PHOTO');
        }

        return $this->language->lang('REFUGESINFO_NOUVEAU_COMMENTAIRE_SANS_TEXTE');
    }

    public function get_url()
    {
        $url = $this->get_data('url');
        if (is_string($url) && $url !== '')
        {
            return $url;
        }

        $id_point = (int) ($this->get_data('id_point') ?? 0);
        return $this->site_base_url() . '/point/' . $id_point . '#C' . (int) $this->get_data('id_commentaire');
    }

    /**
     * Extrait court et propre du texte du commentaire (sans balises, espaces normalisés,
     * longueur limitée pour tenir dans une notification système).
     */
    public static function make_excerpt($texte, $max_len = 110)
    {
        $texte = html_entity_decode(strip_tags($texte), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $texte = preg_replace('/\s+/u', ' ', trim($texte));
        if ($texte === '' || $texte === null)
        {
            return '';
        }

        if (function_exists('mb_strlen') && mb_strlen($texte, 'UTF-8') > $max_len)
        {
            return rtrim(mb_substr($texte, 0, $max_len, 'UTF-8')) . '…';
        }

        return $texte;
    }
}
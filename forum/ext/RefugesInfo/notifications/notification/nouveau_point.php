<?php
/**
 * Type de notification phpBB : nouveau point public ajouté sur refuges.info.
 * Envoyé exclusivement par la méthode Web Push de phpBB Browser Push Notifications.
 */

namespace RefugesInfo\notifications\notification;

use phpbb\notification\type\base;

class nouveau_point extends base
{
    /** Identifiant du service dans le conteneur phpBB (= notification_type_name en BDD et dans push_data). */
    public const TYPE_SERVICE = 'refugesinfo.notification.type.nouveau_point';

    /** Méthode de notification fournie par l'extension phpBB Browser Push Notifications. */
    public const METHOD_WEBPUSH = 'notification.method.phpbb.wpn.webpush';

    /** @var string|null Table des abonnements push de WPN */
    protected $push_subscriptions_table;

    /** @var \phpbb\request\request_interface|null */
    protected $request;

    public function set_push_subscriptions_table($table)
    {
        $this->push_subscriptions_table = $table;
    }

    public function set_request(\phpbb\request\request_interface $request = null)
    {
        $this->request = $request;
    }

    public function get_type()
    {
        return self::TYPE_SERVICE;
    }

    /**
     * Masque ce type de la page UCP "Préférences de notification" (même convention
     * que phpbb\notification\type\group_request_approved du cœur phpBB).
     * is_available() d'un TYPE n'est appelé que par manager::get_subscription_types() :
     * ni l'envoi Web Push ni le contrôleur WPN de récupération du push ne l'utilisent.
     */
    public function is_available()
    {
        return false;
    }

    static public function get_item_id($type_data)
    {
        return (int) ($type_data['id_point'] ?? 0);
    }

    static public function get_item_parent_id($type_data)
    {
        return 0;
    }

    /**
     * Destinataires : tous les utilisateurs disposant d'au moins un abonnement push
     * navigateur actif (phpbb3_wpn_push_subscriptions), hors bots, comptes inactifs
     * et anonyme. La méthode est explicitement forcée à Web Push car la table
     * phpbb3_user_notifications ne contient pas de lignes pour cette méthode.
     */
    public function find_users_for_notification($type_data, $options = array())
    {
        $options = array_merge(array('ignore_users' => array()), (array) $options);

        if (!$this->notification_manager || empty($this->push_subscriptions_table))
        {
            return array();
        }

        // Ne rien faire si la méthode Web Push de WPN est absente ou désactivée
        try
        {
            $method = $this->notification_manager->get_method_class(self::METHOD_WEBPUSH);
            if (!$method || !$method->is_available())
            {
                return array();
            }
        }
        catch (\Throwable $e)
        {
            return array();
        }

        $sql = 'SELECT DISTINCT s.user_id
            FROM ' . $this->push_subscriptions_table . ' s
            INNER JOIN ' . USERS_TABLE . ' u ON u.user_id = s.user_id
            WHERE u.user_id <> ' . ANONYMOUS . '
                AND u.user_type <> ' . USER_IGNORE . '
                AND u.user_type <> ' . USER_INACTIVE;
        $result = $this->db->sql_query($sql);

        $notify_users = array();
        while ($row = $this->db->sql_fetchrow($result))
        {
            $user_id = (int) $row['user_id'];
            if (isset($options['ignore_users'][$user_id]))
            {
                continue;
            }
            $notify_users[$user_id] = array(self::METHOD_WEBPUSH);
        }
        $this->db->sql_freeresult($result);

        return $notify_users;
    }

    public function create_insert_array($type_data, $pre_create_data = array())
    {
        parent::create_insert_array($type_data, $pre_create_data);

        $this->set_data('nom', (string) ($type_data['nom'] ?? ''));
        $this->set_data('nom_type', (string) ($type_data['nom_type'] ?? ''));
        $this->set_data('url', (string) ($type_data['url'] ?? ''));
    }

    public function users_to_query()
    {
        return array();
    }

    /** Titre court affiché dans le corps du push (1re ligne). */
    public function get_title()
    {
        return (string) ($this->get_data('nom') ?? '');
    }

    /** Référence affichée dans le corps du push (2e ligne : type de point). */
    public function get_reference()
    {
        $this->load_lang();

        $nom_type = trim((string) ($this->get_data('nom_type') ?? ''));
        if ($nom_type !== '')
        {
            return $this->language->lang('REFUGESINFO_NOUVEAU_POINT_REFERENCE', $nom_type);
        }

        return $this->language->lang('REFUGESINFO_NOUVEAU_POINT_REFERENCE_NOTYPE');
    }

    /** URL absolue vers la fiche point (évite le préfixe /forum de normalize_notification_url). */
    public function get_url()
    {
        $url = $this->get_data('url');
        if (is_string($url) && $url !== '')
        {
            return $url;
        }

        return $this->site_base_url() . '/point/' . (int) $this->item_id;
    }

    /** Icône absolue utilisée par le service worker push de WPN (avatar.src). */
    public function get_avatar()
    {
        return $this->site_base_url() . '/images/icones/icone-pwa-192.png';
    }

    public function get_email_template()
    {
        return false;
    }

    public function get_email_template_variables()
    {
        return array();
    }

    protected function load_lang()
    {
        if (!$this->language->is_set('REFUGESINFO_NOUVEAU_POINT_REFERENCE'))
        {
            $this->language->add_lang('nouveau_point', 'RefugesInfo/notifications');
        }
    }

    /**
     * URL de base du site (ex. https://dom2.refuges.info) déduite de l'URL stockée à la
     * création, ou à défaut de HTTP_HOST (jamais le server_name du forum qui peut différer).
     */
    protected function site_base_url()
    {
        $url = $this->get_data('url');
        if (is_string($url) && preg_match('#^(https?://[^/]+)#i', $url, $m))
        {
            return $m[1];
        }

        global $config_wri;
        $host = (string) ($config_wri['nom_hote'] ?? '');
        if ($host === '' && $this->request !== null)
        {
            $host = (string) $this->request->server('HTTP_HOST', '');
        }
        $host = preg_replace('/[^a-zA-Z0-9.:-]/', '', $host);
        if ($host === '')
        {
            $host = 'www.refuges.info';
        }

        return 'https://' . $host;
    }
}
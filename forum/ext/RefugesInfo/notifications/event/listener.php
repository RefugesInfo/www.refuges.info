<?php
/**
 * Déclenchement des notifications push :
 * - à la création d'un point public ('refugesinfo.ajout_point', émis uniquement dans la
 *   branche INSERT de modification_ajout_point() dans modeles/point.php) ;
 * - à la création d'un commentaire sur un point public ('refugesinfo.ajout_commentaire').
 */

namespace RefugesInfo\notifications\event;

use RefugesInfo\notifications\notification\nouveau_point;
use RefugesInfo\notifications\notification\nouveau_commentaire;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class listener implements EventSubscriberInterface
{
    /** @var \phpbb\db\driver\driver_interface */
    protected $db;

    /** @var \phpbb\notification\manager */
    protected $notification_manager;

    /** @var \phpbb\request\request_interface|null */
    protected $request;

    public function __construct(\phpbb\db\driver\driver_interface $db, \phpbb\notification\manager $notification_manager, \phpbb\request\request_interface $request = null)
    {
        $this->db = $db;
        $this->notification_manager = $notification_manager;
        $this->request = $request;
    }

    static public function getSubscribedEvents()
    {
        return array(
            'refugesinfo.ajout_point' => 'ajout_point',
            'refugesinfo.ajout_commentaire' => 'ajout_commentaire',
        );
    }

    public function ajout_point($event)
    {
        try
        {
            $data = is_array($event) ? ($event['data'] ?? null) : (isset($event['data']) ? $event['data'] : null);
            if (!is_array($data) || empty($data['id_point']))
            {
                return;
            }

            $id_point = (int) $data['id_point'];

            // Même filtre de visibilité publique que le fil /nouvelles (modeles/nouvelle.php) :
            // exclut strictement les points cachés (cache = true : cabanes non gardées à ne pas
            // divulguer) et les points modèles (modele = 1).
            $sql = 'SELECT p.id_point, p.nom, pt.nom_type
                FROM points p
                LEFT JOIN point_type pt ON pt.id_point_type = p.id_point_type
                WHERE p.id_point = ' . $id_point . '
                    AND p.modele = 0
                    AND p.cache = FALSE';
            $result = $this->db->sql_query($sql);
            $point = $this->db->sql_fetchrow($result);
            $this->db->sql_freeresult($result);

            if (!$point)
            {
                return;
            }

            $host = $this->site_host();

            // URL absolue sur l'hôte courant (ex. https://dom2.refuges.info/point/12345)
            $url = 'https://' . $host . '/point/' . $id_point;

            $type_data = array(
                'id_point'  => $id_point,
                'nom'       => (string) ($point['nom'] ?? ''),
                'nom_type'  => (string) ($point['nom_type'] ?? ''),
                'url'       => $url,
            );

            $this->notification_manager->add_notifications(
                nouveau_point::TYPE_SERVICE,
                $type_data,
                array('ignore_users' => array())
            );
        }
        catch (\Throwable $e)
        {
            // Une erreur d'envoi push ne doit JAMAIS faire échouer la création d'un point
            error_log('[RefugesInfo/notifications] ' . $e->getMessage());
        }
    }

    public function ajout_commentaire($event)
    {
        try
        {
            $data = is_array($event) ? ($event['data'] ?? null) : (isset($event['data']) ? $event['data'] : null);
            if (!is_array($data) || empty($data['id_commentaire']))
            {
                // Le contrôleur point_ajout_commentaire déclenche l'événement même en cas d'échec
                // d'insertion (captcha, mot interdit, erreur SQL) : id_commentaire vaut alors 0.
                return;
            }

            $id_commentaire = (int) $data['id_commentaire'];
            if ($id_commentaire <= 0)
            {
                return;
            }

            // On recharge le commentaire réellement inséré en BDD (source de vérité) et on impose
            // que le point soit public : ni point caché (cache = true), ni point modèle (modele != 0).
            $sql = 'SELECT c.id_commentaire, c.id_point, c.texte, c.photo_existe,
                    p.nom, pt.nom_type
                FROM commentaires c
                INNER JOIN points p ON p.id_point = c.id_point
                LEFT JOIN point_type pt ON pt.id_point_type = p.id_point_type
                WHERE c.id_commentaire = ' . $id_commentaire . '
                    AND p.modele = 0
                    AND p.cache = FALSE';
            $result = $this->db->sql_query($sql);
            $row = $this->db->sql_fetchrow($result);
            $this->db->sql_freeresult($result);

            if (!$row)
            {
                return;
            }

            $id_point = (int) $row['id_point'];
            $host = $this->site_host();

            // Même convention de lien que modeles/nouvelle.php : lien point + ancre #C<id_commentaire>
            $url = 'https://' . $host . '/point/' . $id_point . '#C' . $id_commentaire;

            $type_data = array(
                'id_point'      => $id_point,
                'id_commentaire' => $id_commentaire,
                'nom'           => (string) ($row['nom'] ?? ''),
                'nom_type'      => (string) ($row['nom_type'] ?? ''),
                'texte'         => (string) ($row['texte'] ?? ''),
                'photo_existe'  => (int) ($row['photo_existe'] ?? 0),
                'url'           => $url,
            );

            $this->notification_manager->add_notifications(
                nouveau_commentaire::TYPE_SERVICE,
                $type_data,
                array('ignore_users' => array())
            );
        }
        catch (\Throwable $e)
        {
            // Une erreur d'envoi push ne doit JAMAIS faire échouer l'ajout d'un commentaire
            error_log('[RefugesInfo/notifications] ' . $e->getMessage());
        }
    }

    protected function site_host()
    {
        global $config_wri;
        $host = (string) ($config_wri['nom_hote'] ?? '');
        if ($host === '' && $this->request !== null)
        {
            // Passer par le service request de phpBB : $_SERVER est desactive par phpBB
            $host = (string) $this->request->server('HTTP_HOST', '');
        }
        $host = preg_replace('/[^a-zA-Z0-9.:-]/', '', $host);
        if ($host === '')
        {
            $host = 'www.refuges.info';
        }

        return $host;
    }
}
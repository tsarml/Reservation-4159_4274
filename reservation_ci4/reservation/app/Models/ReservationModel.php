<?php
namespace App\Models;
use CodeIgniter\Model;

class ReservationModel extends Model
{
    protected $table         = 'reservations';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['user_id', 'creneau_id', 'statut', 'created_at'];

    public function getMesReservations($userId)
    {
        return $this->db->table('reservations r')
            ->select('r.*, c.date_debut, c.date_fin, res.nom as ressource_nom')
            ->join('creneaux c', 'c.id = r.creneau_id')
            ->join('ressources res', 'res.id = c.ressource_id')
            ->where('r.user_id', $userId)
            ->get()->getResultArray();
    }

    public function getToutesReservations()
    {
        return $this->db->table('reservations r')
            ->select('r.*, u.nom as client_nom, u.email, c.date_debut, c.date_fin, res.nom as ressource_nom')
            ->join('users u', 'u.id = r.user_id')
            ->join('creneaux c', 'c.id = r.creneau_id')
            ->join('ressources res', 'res.id = c.ressource_id')
            ->get()->getResultArray();
    }
}

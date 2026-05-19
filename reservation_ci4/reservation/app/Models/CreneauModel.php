<?php
namespace App\Models;
use CodeIgniter\Model;

class CreneauModel extends Model
{
    protected $table         = 'creneaux';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['ressource_id', 'date_debut', 'date_fin', 'places_dispo', 'actif'];

    public function getCreneauxDisponibles()
    {
        return $this->db->table('creneaux c')
            ->select('c.*, r.nom as ressource_nom, r.type as ressource_type')
            ->join('ressources r', 'r.id = c.ressource_id')
            ->where('c.actif', 1)
            ->where('c.places_dispo >', 0)
            ->get()->getResultArray();
    }

    public function getCreneauxAvecRessource()
    {
        return $this->db->table('creneaux c')
            ->select('c.*, r.nom as ressource_nom, r.type as ressource_type')
            ->join('ressources r', 'r.id = c.ressource_id')
            ->get()->getResultArray();
    }
}

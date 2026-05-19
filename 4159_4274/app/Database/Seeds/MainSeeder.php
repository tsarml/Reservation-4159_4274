<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;

class MainSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('users')->insertBatch([
            [
                'nom'        => 'Admin',
                'email'      => 'admin@sport.com',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nom'        => 'Jean Dupont',
                'email'      => 'jean@sport.com',
                'password'   => password_hash('client123', PASSWORD_DEFAULT),
                'role'       => 'client',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ]);

        $this->db->table('ressources')->insertBatch([
            ['nom' => 'Salle Fitness', 'type' => 'salle', 'capacite' => 20, 'description' => 'Grande salle de fitness'],
            ['nom' => 'Court Tennis A', 'type' => 'terrain', 'capacite' => 4, 'description' => 'Court exterieur'],
            ['nom' => 'Piscine', 'type' => 'salle', 'capacite' => 30, 'description' => 'Piscine olympique'],
        ]);

        $this->db->table('creneaux')->insertBatch([
            ['ressource_id' => 1, 'date_debut' => '2024-12-20 08:00:00', 'date_fin' => '2024-12-20 10:00:00', 'places_dispo' => 10, 'actif' => 1],
            ['ressource_id' => 1, 'date_debut' => '2024-12-20 10:00:00', 'date_fin' => '2024-12-20 12:00:00', 'places_dispo' => 15, 'actif' => 1],
            ['ressource_id' => 2, 'date_debut' => '2024-12-20 14:00:00', 'date_fin' => '2024-12-20 16:00:00', 'places_dispo' => 4, 'actif' => 1],
        ]);
    }
}

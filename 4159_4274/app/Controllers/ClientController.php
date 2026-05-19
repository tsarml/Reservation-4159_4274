<?php
namespace App\Controllers;
use App\Models\CreneauModel;
use App\Models\ReservationModel;
use App\Models\UserModel;

class ClientController extends BaseController
{
    public function creneaux()
    {
        $creneauModel = new CreneauModel();
        $data['creneaux'] = $creneauModel->getCreneauxDisponibles();
        return view('client/creneaux', $data);
    }

    public function reserver($creneau_id)
    {
        $creneauModel     = new CreneauModel();
        $reservationModel = new ReservationModel();

        $creneau = $creneauModel->find($creneau_id);

        if (!$creneau || $creneau['places_dispo'] <= 0) {
            return redirect()->to('/client/creneaux')->with('error', 'Créneau non disponible.');
        }

        $reservationModel->insert([
            'user_id'    => session()->get('user_id'),
            'creneau_id' => $creneau_id,
            'statut'     => 'en_attente',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $creneauModel->update($creneau_id, ['places_dispo' => $creneau['places_dispo'] - 1]);

        return redirect()->to('/client/mes-reservations')->with('success', 'Réservation effectuée.');
    }

    public function mesReservations()
    {
        $reservationModel = new ReservationModel();
        $data['reservations'] = $reservationModel->getMesReservations(session()->get('user_id'));
        return view('client/mes_reservations', $data);
    }

    public function annuler($reservation_id)
    {
        $reservationModel = new ReservationModel();
        $creneauModel     = new CreneauModel();

        $reservation = $reservationModel->find($reservation_id);

        if (!$reservation || $reservation['user_id'] != session()->get('user_id')) {
            return redirect()->to('/client/mes-reservations')->with('error', 'Réservation introuvable.');
        }

        $reservationModel->update($reservation_id, ['statut' => 'annulee']);

        $creneau = $creneauModel->find($reservation['creneau_id']);
        $creneauModel->update($reservation['creneau_id'], ['places_dispo' => $creneau['places_dispo'] + 1]);

        return redirect()->to('/client/mes-reservations')->with('success', 'Réservation annulée.');
    }

    public function profil()
    {
        return view('client/profil');
    }

    public function updateProfil()
    {
        $userModel = new UserModel();
        $data = ['nom' => $this->request->getPost('nom')];

        $newPassword = $this->request->getPost('password');
        if (!empty($newPassword)) {
            $data['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $userModel->update(session()->get('user_id'), $data);
        session()->set('nom', $this->request->getPost('nom'));

        return redirect()->to('/client/profil')->with('success', 'Profil mis à jour.');
    }
}

<?php
namespace App\Controllers;
use App\Models\CreneauModel;
use App\Models\ReservationModel;
use App\Models\RessourceModel;
use App\Models\UserModel;

class AdminController extends BaseController
{
    public function reservations()
    {
        $reservationModel = new ReservationModel();
        $data['reservations'] = $reservationModel->getToutesReservations();
        return view('admin/reservations', $data);
    }

    public function changerStatut($id)
    {
        $reservationModel = new ReservationModel();
        $statut = $this->request->getPost('statut');
        $reservationModel->update($id, ['statut' => $statut]);
        return redirect()->to('/admin/reservations')->with('success', 'Statut mis à jour.');
    }

    public function creneaux()
    {
        $creneauModel = new CreneauModel();
        $data['creneaux'] = $creneauModel->getCreneauxAvecRessource();
        return view('admin/creneaux', $data);
    }

    public function creneauForm()
    {
        $ressourceModel  = new RessourceModel();
        $data['ressources'] = $ressourceModel->findAll();
        return view('admin/creneau_form', $data);
    }

    public function creerCreneau()
    {
        $creneauModel = new CreneauModel();
        $creneauModel->insert([
            'ressource_id' => $this->request->getPost('ressource_id'),
            'date_debut'   => $this->request->getPost('date_debut'),
            'date_fin'     => $this->request->getPost('date_fin'),
            'places_dispo' => $this->request->getPost('places_dispo'),
            'actif'        => 1,
        ]);
        return redirect()->to('/admin/creneaux')->with('success', 'Créneau créé.');
    }

    public function supprimerCreneau($id)
    {
        $creneauModel = new CreneauModel();
        $creneauModel->delete($id);
        return redirect()->to('/admin/creneaux')->with('success', 'Créneau supprimé.');
    }

    public function ressources()
    {
        $ressourceModel = new RessourceModel();
        $data['ressources'] = $ressourceModel->findAll();
        return view('admin/ressources', $data);
    }

    public function ressourceForm()
    {
        return view('admin/ressource_form');
    }

    public function creerRessource()
    {
        $ressourceModel = new RessourceModel();
        $ressourceModel->insert([
            'nom'         => $this->request->getPost('nom'),
            'type'        => $this->request->getPost('type'),
            'capacite'    => $this->request->getPost('capacite'),
            'description' => $this->request->getPost('description'),
        ]);
        return redirect()->to('/admin/ressources')->with('success', 'Ressource créée.');
    }

    public function supprimerRessource($id)
    {
        $ressourceModel = new RessourceModel();
        $ressourceModel->delete($id);
        return redirect()->to('/admin/ressources')->with('success', 'Ressource supprimée.');
    }

    public function clients()
    {
        $userModel = new UserModel();
        $data['clients'] = $userModel->where('role', 'client')->findAll();
        return view('admin/clients', $data);
    }

    public function dashboard()
    {
        $reservationModel = new ReservationModel();
        $creneauModel     = new CreneauModel();

        $data['total_reservations']    = count($reservationModel->findAll());
        $data['reservations_attente']  = count($reservationModel->where('statut', 'en_attente')->findAll());
        $data['total_creneaux']        = count($creneauModel->findAll());

        return view('admin/dashboard', $data);
    }
}

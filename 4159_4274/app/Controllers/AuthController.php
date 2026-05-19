<?php
namespace App\Controllers;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function loginForm()
    {
        return view('auth/login');
    }

    public function login()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            session()->set([
                'user_id' => $user['id'],
                'nom'     => $user['nom'],
                'role'    => $user['role'],
            ]);

            if ($user['role'] === 'admin') {
                return redirect()->to('/admin/reservations');
            }
            return redirect()->to('/client/creneaux');
        }

        return redirect()->back()->with('error', 'Email ou mot de passe incorrect.');
    }

    public function registerForm()
    {
        return view('auth/register');
    }

    public function register()
    {
        $userModel = new UserModel();

        $userModel->insert([
            'nom'        => $this->request->getPost('nom'),
            'email'      => $this->request->getPost('email'),
            'password'   => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'       => 'client',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/login')->with('success', 'Compte créé. Connectez-vous.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}

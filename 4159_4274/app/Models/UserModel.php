<?php
namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nom', 'email', 'password', 'role', 'created_at'];

    public function findByEmail($email)
    {
        return $this->where('email', $email)->first();
    }
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['username','nama', 'alamat', 'password', 'role'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function login($name, $password)
    {
        $user = $this->where(['username' => $name])->first();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}
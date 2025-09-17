<?php namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'name', 'email', 'password', 'role', 'is_active', 'created_at', 'last_login', 'updated_at'
    ];
}

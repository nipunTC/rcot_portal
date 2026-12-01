<?php
// app/Models/UserModel.php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'user';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    
    protected $allowedFields = [
        'first_name', 'last_name', 'email', 'registration_no',
        'password_hash', 'role', 'is_active', 'created_at', 'updated_at'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $validationRules = [
        'first_name' => 'required|min_length[2]|max_length[50]',
        'last_name' => 'required|min_length[2]|max_length[50]',
        'email' => 'required|valid_email|is_unique[user.email]',
        'registration_no' => 'required|is_unique[user.registration_no]',
        'password_hash' => 'required',
    ];
    
    protected $validationMessages = [];
    protected $skipValidation = false;
    
    public function findByEmail($email)
    {
        return $this->where('email', $email)->first();
    }
    
    public function isActive($userId)
    {
        $user = $this->find($userId);
        return $user && $user['is_active'];
    }
    
    public function getContributors()
    {
        return $this->where('role', 'contributor')->where('is_active', true)->findAll();
    }
     public function searchUsers($keyword)
        {
            return $this->like('first_name', $keyword)
                    ->orLike('last_name', $keyword)
                    ->orLike('email', $keyword)
                    ->orLike('last_name', $keyword)
                    ->orLike('phone', $keyword)
                    ->findAll();
        }
}
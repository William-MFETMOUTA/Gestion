<?php 

namespace App\Models;

use CodeIgniter\Model;

class Auth extends Model{
    protected $table = 'users';
    protected $primaryKey  = 'iduser';
    protected $allowedFields = ['statut','fullname','email','phone','password'];

    public function createUser($data){
        return $this->insert($data);
    }

    public function uptodateUser($id, $data){
        return $this->update($id, $data);
    }

    public function dropUser($id){
        return $this->delete($id);
    }

    public function getUserById($id){
        return $this->find($id);
    }

    public function getAllUser(){
        return $this->findAll();
    }

    public function getUserByEmail($email){
        return $this->where('email', $email)->first();
    }
}
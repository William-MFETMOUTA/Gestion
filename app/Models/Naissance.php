<?php

namespace App\Models;

use CodeIgniter\Model;

class Naissance extends Model{
    protected $table = 'naissance';
    protected $primaryKey  = 'idnaissance';
    protected $allowedFields = ['namechild','surnamechild','datechild','lieuchild','genderchild','namefather','lieufather','locationfather','workfather','namemother','lieumother','locationmother','workmother','dresser','declaration','parnous'];

    public function create($data){
        return $this->insert($data);
    }

    public function uptodate($id, $data){
        return $this->update($id, $data);
    }

    public function drop($id){
        return $this->delete($id);
    }

    public function getById($id){
        return $this->find($id);
    }

    public function getAll(){
        return $this->findAll();
    }
}
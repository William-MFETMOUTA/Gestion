<?php

namespace App\Models;

use CodeIgniter\Model;

class Declaration extends Model{
    protected $table = 'declaration';
    protected $primaryKey  = 'iddeclaration';
    protected $allowedFields = ['numero','fullnamechild','datechild','lieuchild','hourchild','sexechild','namefather','locationfather','workfather','countryfather','coutumefather','namemother','locationmother','workmother','countrymother','coutumemother','lieufait','datefait',];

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
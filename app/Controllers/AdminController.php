<?php

namespace App\Controllers;

use App\Models\Auth;
use App\Models\Naissance;
use App\Models\Declaration;

class AdminController extends BaseController
{
    protected $Auth;
    protected $Naissance;
    protected $Declaration;

    /* BD */
    
    public function __construct(){
        $this->Auth = new Auth();
        $this->Naissance = new Naissance(); 
        $this->Declaration = new Declaration();
    }

    /* Session */

    public function home(){
        if (!session()->get('logged_in')) {
            return redirect()->to('/');
        }
        $info = [
            'statut' => session()->get('statut'),
            'fullname' => session()->get('fullname'),
            'namePage' => 'Administrateur'
        ];
        return view('admin/home', $info);
    }

    /* Utilisateurs */

    public function listUser(){
        $auth = $this->Auth->getAllUser();
        $info = [
            'statut' => session()->get('statut'),
            'namePage' => 'Utilisateur',
            'auth' => $auth
        ];
        return view('admin/listUser', $info);
    }

    public function addUser(){
        $info = [
            'statut' => session()->get('statut'),
            'namePage' => 'Utilisateur'
        ];
        return view('admin/addUser', $info);
    }

    public function newUser(){
        $data = [
            'statut' => $this->request->getPost('statut'),
            'fullname' => $this->request->getPost('fullname'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ];
        if($this->Auth->createUser($data)){
            return redirect()->to('/admin/listUser');
        }
        else{
            return redirect()->back();
        }
    }

    public function showUser($id){
        $auth =  $this->Auth->getUserById($id);
        $info = [
            'statut' => session()->get('statut'),
            'namePage' => 'Utilisateur',
            'auth' => $auth,
        ];
        return view('admin/showUser', $info);
    }

    public function getUser($id){
        $auth = $this->Auth->getUserById($id);
        $info = [
            'statut' => session()->get('statut'),
            'namePage' => 'Utilisateur',
            'auth' => $auth
        ];
        return view('admin/updateUser', $info);
    }

    public function updateUser($id){
        $data = [
            'statut' => $this->request->getPost('statut'),
            'fullname' => $this->request->getPost('fullname'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ];

        if($this->Auth->uptodateUser($id, $data)){
            return redirect()->to('/admin/listBorn');
        }
        else{
            return redirect()->back();
        }
    }

    public function deleteUser($id){
        if($this->Auth->dropUser($id)){
            return redirect()->to('/admin/listUser');
        }
        else{
            return redirect()->back();
        }
    }

    /* Naissances */

    public function listBorn(){
        $naissance = $this->Naissance->getAll();
        $info = [
            'statut' => session()->get('statut'),
            'namePage' => 'Naissance',
            'naissance' => $naissance
        ];
        return view('agent/born/listBorn', $info);
    }

    public function addBorn(){
        $info = [
            'statut' => session()->get('statut'),
            'namePage' => 'Naissance'
        ];
        return view('agent/born/addBorn', $info);
    }

    public function newBorn(){
        $data = [
            'namechild' => $this->request->getPost('namechild'),
            'surnamechild' => $this->request->getPost('surnamechild'),
            'datechild' => $this->request->getPost('datechild'),
            'lieuchild' => $this->request->getPost('lieuchild'),
            'genderchild' => $this->request->getPost('genderchild'),
            'namefather' => $this->request->getPost('namefather'),
            'lieufather' => $this->request->getPost('lieufather'),
            'locationfather' => $this->request->getPost('locationfather'),
            'workfather' => $this->request->getPost('workfather'),
            'namemother' => $this->request->getPost('namemother'),
            'lieumother' => $this->request->getPost('lieumother'),
            'locationmother' => $this->request->getPost('locationmother'),
            'workmother' => $this->request->getPost('workmother'),
            'dresser' => $this->request->getPost('dresser'),
            'declaration' => $this->request->getPost('declaration'),
            'parnous' => $this->request->getPost('parnous')
        ];

        if($this->Naissance->create($data)){
            return redirect()->to('/admin/listBorn');
        }
        else{
            return redirect()->back();
        }
    }

    public function showBorn($id){
        $naissance = $this->Naissance->getById($id);
        $info = [
            'statut' => session()->get('statut'),
            'namePage' => 'Naissance',
            'naissance' => $naissance
        ];
        return view('agent/born/showBorn', $info);
    }

    public function getBorn($id){
        $naissance = $this->Naissance->getById($id);
        $info = [
            'statut' => session()->get('statut'),
            'namePage' => 'Naissance',
            'naissance' => $naissance
        ];
        return view('agent/born/updateBorn', $info);
    }

    public function updateBorn($id){
        $data = [
            'namechild' => $this->request->getPost('namechild'),
            'surnamechild' => $this->request->getPost('surnamechild'),
            'datechild' => $this->request->getPost('datechild'),
            'lieuchild' => $this->request->getPost('lieuchild'),
            'genderchild' => $this->request->getPost('genderchild'),
            'namefather' => $this->request->getPost('namefather'),
            'lieufather' => $this->request->getPost('lieufather'),
            'locationfather' => $this->request->getPost('locationfather'),
            'workfather' => $this->request->getPost('workfather'),
            'namemother' => $this->request->getPost('namemother'),
            'lieumother' => $this->request->getPost('lieumother'),
            'locationmother' => $this->request->getPost('locationmother'),
            'workmother' => $this->request->getPost('workmother'),
            'dresser' => $this->request->getPost('dresser'),
            'declaration' => $this->request->getPost('declaration'),
            'parnous' => $this->request->getPost('parnous')
        ];

        if($this->Naissance->uptodate($id, $data)){
            return redirect()->to('/admin/listBorn');
        }
        else{
            return redirect()->back();
        }
    }

    public function deleteBorn($id){
        if($this->Naissance->drop($id)){
            return redirect()->to('/admin/listBorn');
        }
        else{
            return redirect()->back();
        }
    }
     
    /* Declaration */

    public function listDeclaration(){
        $declaration = $this->Declaration->getAll();
        $info = [
            'statut' => session()->get('statut'),
            'namePage' => 'Déclaration',
            'declaration' => $declaration
        ];
        return view('agent/declaration/listDeclaration', $info);
    }

    public function addDeclaration(){
        $info = [
            'statut' => session()->get('statut'),
            'namePage' => 'Déclaration'
        ];
        return view('agent/declaration/addDeclaration', $info);
    }

    public function newDeclaration(){
        $data = [
            'numero' => $this->request->getPost('numero'),
            'fullnamechild' => $this->request->getPost('fullnamechild'),
            'datechild' => $this->request->getPost('datechild'),
            'lieuchild' => $this->request->getPost('lieuchild'),
            'hourchild' => $this->request->getPost('hourchild'),
            'sexechild' => $this->request->getPost('sexechild'),
            'namefather' => $this->request->getPost('namefather'),
            'locationfather' => $this->request->getPost('locationfather'),
            'workfather' => $this->request->getPost('workfather'),
            'countryfather' => $this->request->getPost('countryfather'),
            'coutumefather' => $this->request->getPost('coutumefather'),
            'namemother' => $this->request->getPost('namemother'),
            'locationmother' => $this->request->getPost('locationmother'),
            'workmother' => $this->request->getPost('workmother'),
            'countrymother' => $this->request->getPost('countrymother'),
            'coutumemother' => $this->request->getPost('coutumemother'),
            'lieufait' => $this->request->getPost('lieufait'),
            'datefait' => $this->request->getPost('datefait')
        ];

        if($this->Declaration->create($data)){
            return redirect()->to('/admin/listDeclaration');
        }
        else{
            return redirect()->back();
        }
    }

    public function showDeclaration($id){
        $declaration = $this->Declaration->getById($id);
        $info = [
            'statut' => session()->get('statut'),
            'namePage' => 'Déclaration',
            'declaration' => $declaration
        ];
        return view('agent/declaration/showDeclaration', $info);
    }

    public function getDeclaration($id){
        $declaration = $this->Declaration->getById($id);
        $info = [
            'statut' => session()->get('statut'),
            'namePage' => 'Déclaration',
            'declaration' => $declaration
        ];
        return view('agent/declaration/updateDeclaration', $info);
    }

    public function updateDeclaration($id){
        $data = [
            'numero' => $this->request->getPost('numero'),
            'fullnamechild' => $this->request->getPost('fullnamechild'),
            'datechild' => $this->request->getPost('datechild'),
            'lieuchild' => $this->request->getPost('lieuchild'),
            'hourchild' => $this->request->getPost('hourchild'),
            'sexechild' => $this->request->getPost('sexechild'),
            'namefather' => $this->request->getPost('namefather'),
            'locationfather' => $this->request->getPost('locationfather'),
            'workfather' => $this->request->getPost('workfather'),
            'countryfather' => $this->request->getPost('countryfather'),
            'coutumefather' => $this->request->getPost('coutumefather'),
            'namemother' => $this->request->getPost('namemother'),
            'locationmother' => $this->request->getPost('locationmother'),
            'workmother' => $this->request->getPost('workmother'),
            'countrymother' => $this->request->getPost('countrymother'),
            'coutumemother' => $this->request->getPost('coutumemother'),
            'lieufait' => $this->request->getPost('lieufait'),
            'datefait' => $this->request->getPost('datefait')
        ];

        if($this->Declaration->uptodate($id, $data)){
            return redirect()->to('/admin/listDeclaration');
        }
        else{
            return redirect()->back();
        }
    }

    public function deleteDeclaration($id){
        if($this->Declaration->drop($id)){
            return redirect()->to('/admin/listDeclaration');
        }
        else{
            return redirect()->back();
        }
    }
}

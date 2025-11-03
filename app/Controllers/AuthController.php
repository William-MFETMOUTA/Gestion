<?php

namespace App\Controllers;

use App\Models\Auth;

class AuthController extends BaseController
{
    protected $Auth;

    public function __construct(){
        $this->Auth = new Auth();
    }

    public function signup(){
        $info = [
            'namePage' => 'Sign Up'
        ];
        return view('auth/signup', $info);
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
            return redirect()->to('/');
        }
        else{
            return redirect()->back();
        }
    }

    public function login(){
        $info = [
            'namePage' => 'Log in'
        ];
        return view('auth/login', $info);
    }

    public function attemptLogin(){
        $email =  $this->request->getPost('email');
        $password =  $this->request->getPost('password');
        $user =  $this->Auth->getUserByEmail($email);

        if($user){
            if(password_verify($password, $user['password'])){
                if($user['statut'] === 'Administrateur'){
                    session()->set([
                        'iduser' => $user['iduser'],
                        'statut' => $user['statut'],
                        'fullname' => $user['fullname'],
                        'email' => $user['email'],
                        'logged_in' => true,
                    ]);
                    return redirect()->to('/admin');
                }
                elseif($user['statut'] === 'Agent de saisie'){
                    session()->set([
                        'iduser' => $user['iduser'],
                        'statut' => $user['statut'],
                        'fullname' => $user['fullname'],
                        'email' => $user['email'],
                        'logged_in' => true,
                    ]);
                    return redirect()->to('/agent');
                }
            }
            else{
                return redirect()->back();
            }
        }
        else{
            return redirect()->back();
        }
    }

    public function logout(){
        session()->destroy();
        return redirect()->to('/');
    }
}

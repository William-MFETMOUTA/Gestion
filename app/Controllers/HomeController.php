<?php

namespace App\Controllers;

class HomeController extends BaseController
{
    public function index(): string
    {
        $info = [
            'namePage' => 'Home'
        ];
        return view('homeApp', $info);
    }
}

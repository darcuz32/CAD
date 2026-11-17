<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('home');
    }

    public function denied(): string
    {
        return view('access_denied');
    }
}

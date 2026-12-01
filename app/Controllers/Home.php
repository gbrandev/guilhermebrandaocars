<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('boas_vindas');
    }

    public function sobre(): string
    {
        return view('sobre');
    }

    public function contato(): string
    {
        return view('contato');
    }
}


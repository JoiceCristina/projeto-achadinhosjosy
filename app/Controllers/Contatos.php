<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Contatos extends BaseController
{
    public function index()
    {
        return view('contatos');
    }
}
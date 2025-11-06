<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function create()
    {
        // retourne une simple vue pour tester si Laravel trouve le fichier
        return view('test.create');
    }
}

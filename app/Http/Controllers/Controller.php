<?php

namespace App\Http\Controllers;

abstract class Controller
{
    //
}

class UserController extends Controller {
    public function show() {
        $nome = "Visitante";
        return view('perfil', ['nome' => $nome]);
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $titulo = "Bem-Vindo à Loja Ferrakora";

        return view('home.index', compact('titulo'));
    }

    public function sobre(): View
    {
        return view('sobre');
    }


}

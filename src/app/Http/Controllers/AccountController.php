<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountController extends Controller
{
    // Área do cliente: só chega aqui quem passou pelo middleware auth
    public function index(Request $request)
    {
        return view('account.index', [
            'user' => $request->user(),
        ]);
    }
}

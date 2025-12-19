<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserControlleur extends Controller
{
    public function index()
    {
        return view('pages.users.index');
    }
}

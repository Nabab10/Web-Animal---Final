<?php

namespace App\Http\Controllers;

use App\Models\Ferme;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $fermes = Ferme::with('user')->get();
        return view('pages.home.index', compact('fermes'));
    }
}

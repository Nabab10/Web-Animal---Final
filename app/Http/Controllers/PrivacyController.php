<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PrivacyController extends Controller
{
    /**
     * Affiche la page principale des règles de confidentialité
     */
    public function index()
    {
        return view('privacy.index');
    }

    /**
     * Affiche la page de protection des enfants
     */
    public function children()
    {
        return view('privacy.children');
    }
}

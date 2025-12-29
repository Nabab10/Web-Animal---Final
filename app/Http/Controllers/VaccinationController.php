<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\bovin;
use App\Models\Vaccination;

class VaccinationController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'bovin_id' => 'required|exists:bovins,id',
            'date_vaccination' => 'required|date',
        ]);

        Vaccination::create([
            'bovin_id' => $request->bovin_id,
            'date_vaccination' => $request->date_vaccination,
        ]);

        return redirect()->back()->with('alert', ['type' => 'success', 'message' => 'Vaccination ajoutée avec succès.']);
    }
}

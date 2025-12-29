<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\bovin;
use App\Models\Sanitaire;
use App\Models\Vaccination;
use App\Models\Traitement;
use Illuminate\Pagination\Paginator;

class SanitaireController extends Controller
{
public function index(Request $request)
{
    $search = trim($request->input('search'));
    if (strlen($search) < 2) {
        $search = null; // on ne filtre pas si moins de 2 caractères
    }

    $query = bovin::withCount(['sanitaires', 'vaccinations', 'traitements'])
                  ->orderByDesc('created_at');

    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->whereRaw('LOWER(nom) LIKE ?', ['%' . strtolower($search) . '%'])
              ->orWhereRaw('LOWER(numero_identification) LIKE ?', ['%' . strtolower($search) . '%'])
              ->orWhereRaw('LOWER(sexe) LIKE ?', ['%' . strtolower($search) . '%']); // facultatif
        });
    }

    $bovins = $query->paginate(10)->appends($request->only('search'));

    if ($request->ajax()) {
        return response()->json([
            'datapart'   => view('pages.sanitaires.datapart', compact('bovins'))->render(),
            'pagination' => $bovins->links('pagination.custom')->render(),
        ]);
    }

    return view('pages.sanitaires.index', compact('bovins'));
}




    public function store(Request $request)
    {
        $request->validate([
            'bovin_id' => 'required|exists:bovins,id',
            'maladie' => 'required|string|max:255',
        ]);

        // Crée la nouvelle maladie
        Sanitaire::create([
            'bovin_id' => $request->bovin_id,
            'maladie' => $request->maladie,
        ]);

        return redirect()
    ->route('pages.sanitaires.index')
    ->with('alert', [
        'type' => 'success',
        'message' => 'Maladie declarée avec succès'
    ]);
    }

   public function maladies($id)
{
    // Cherche le bovin par ID
    $bovin = bovin::findOrFail($id);

    // Récupère les maladies avec pagination
    $maladies = $bovin->sanitaires()->orderBy('created_at', 'desc')->paginate(5);

    return view('pages.sanitaires.maladies', compact('bovin', 'maladies'));
}

public function vaccinations($id)
{
    $bovin = bovin::findOrFail($id);
    $vaccinations = $bovin->vaccinations()->orderBy('date_vaccination', 'desc')->paginate(5);
    return view('pages.sanitaires.vaccinations', compact('bovin', 'vaccinations'));
}

public function traitements($id)
{
    $bovin = bovin::findOrFail($id);
    $traitements = $bovin->traitements()->orderBy('date_traitement', 'desc')->paginate(5);
    return view('pages.sanitaires.traitements', compact('bovin', 'traitements'));
}



}

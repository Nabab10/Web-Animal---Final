<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Boeuf;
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

    $query = Boeuf::withCount(['sanitaires', 'vaccinations', 'traitements'])
                  ->orderByDesc('created_at');

    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->whereRaw('LOWER(nom) LIKE ?', ['%' . strtolower($search) . '%'])
              ->orWhereRaw('LOWER(numero_identification) LIKE ?', ['%' . strtolower($search) . '%'])
              ->orWhereRaw('LOWER(sexe) LIKE ?', ['%' . strtolower($search) . '%']); // facultatif
        });
    }

    $boeufs = $query->paginate(10)->appends($request->only('search'));

    if ($request->ajax()) {
        return response()->json([
            'datapart'   => view('pages.sanitaires.datapart', compact('boeufs'))->render(),
            'pagination' => $boeufs->links('pagination.custom')->render(),
        ]);
    }

    return view('pages.sanitaires.index', compact('boeufs'));
}




    public function store(Request $request)
    {
        $request->validate([
            'boeuf_id' => 'required|exists:boeufs,id',
            'maladie' => 'required|string|max:255',
        ]);

        // Crée la nouvelle maladie
        Sanitaire::create([
            'boeuf_id' => $request->boeuf_id,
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
    $boeuf = Boeuf::findOrFail($id);

    // Récupère les maladies avec pagination
    $maladies = $boeuf->sanitaires()->orderBy('created_at', 'desc')->paginate(5);

    return view('pages.sanitaires.maladies', compact('boeuf', 'maladies'));
}

public function vaccinations($id)
{
    $boeuf = Boeuf::findOrFail($id);
    $vaccinations = $boeuf->vaccinations()->orderBy('date_vaccination', 'desc')->paginate(5);
    return view('pages.sanitaires.vaccinations', compact('boeuf', 'vaccinations'));
}

public function traitements($id)
{
    $boeuf = Boeuf::findOrFail($id);
    $traitements = $boeuf->traitements()->orderBy('date_traitement', 'desc')->paginate(5);
    return view('pages.sanitaires.traitements', compact('boeuf', 'traitements'));
}



}

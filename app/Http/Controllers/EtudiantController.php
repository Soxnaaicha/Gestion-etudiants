<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    // Lister
    public function index()
    {
        $etudiants = Etudiant::all();
        return view('etudiants.index', compact('etudiants'));
    }

    // Formulaire d'ajout
    public function create()
    {
        return view('etudiants.create');
    }

    // Enregistrer
    public function store(Request $request)
    {
        Etudiant::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
        ]);

        return redirect()->route('etudiants.index');
    }

    // Supprimer
    public function destroy($id)
    {
        Etudiant::findOrFail($id)->delete();
        return redirect()->route('etudiants.index');
    }
}
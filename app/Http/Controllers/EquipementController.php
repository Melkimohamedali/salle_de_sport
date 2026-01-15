<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipement;

class EquipementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $equipements = Equipement::all();
        return view('admin.equipements.index', compact('equipements'));
    }

    public function create()
    {
        return view('admin.equipements.create');
    }

    public function store(Request $request)
    {
        // Validation des champs
        $request->validate([
            'nom' => 'required|string|max:255',
            'etat' => 'required|string',
            'nombre_equipements' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Validation pour l'image
        ]);
    
        // Vérifier si une image a été téléchargée et la déplacer
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $imagePath = $request->file('image')->move(public_path('images'), $request->file('image')->getClientOriginalName());
            $imagePath = 'images/' . $request->file('image')->getClientOriginalName();
        } else {
            $imagePath = null; // Si aucune image, on peut mettre null
        }
    
        // Création de l'équipement dans la base de données
        Equipement::create([
            'nom' => $request->nom,
            'etat' => $request->etat,
            'nombre_equipements' => $request->nombre_equipements,
            'image' => $imagePath,
        ]);
    
        return redirect()->route('equipements.index')->with('success', 'Équipement ajouté.');
    }
    
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

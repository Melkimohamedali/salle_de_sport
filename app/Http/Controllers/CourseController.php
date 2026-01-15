<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Salle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Liste des cours pour le coach
        $courses = Course::where('user_id', Auth::id())->with('salle')->get();
        return view('coach.courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {    
        $salles = Salle::all(); // Récupérer les salles
        return view('coach.courses.create', compact('salles'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation des données de création du cours
        $request->validate([
            'salle_id' => 'required|exists:salles,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
            'capacite'=> 'required',
        ]);

        /* Vérification des conflits de temps
        if (Course::checkConflict($request->start_time, $request->end_time, $request->salle_id)) {
            return back()->withErrors(['start_time' => 'Il y a un conflit avec un autre cours dans cette salle.']);
        }*/

        // Création du cours
        Course::create([
            'user_id' => Auth::id(),  // Remplace 'coach_id' par 'user_id'
            'salle_id' => $request->salle_id,  // Remplace 'room_id' par 'salle_id'
            'title' => $request->title,
            'description' => $request->description,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'capacite' => $request->capacite,
            'status' => 'pending',
        ]);

        return redirect()->route('courses.index')->with('success', 'Cours ajouté. En attente de validation.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $course = Course::with(['salle', 'coach'])->findOrFail($id);
        return view('coach.courses.show', compact('course'));
    }
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $course = Course::where('user_id', Auth::id())->findOrFail($id);
        $salles = Salle::all();
    
        return view('coach.courses.edit', compact('course', 'salles'));
    }
    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $course = Course::where('user_id', Auth::id())->findOrFail($id);
    
        $request->validate([
            'salle_id' => 'required|exists:salles,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
            'capacite' => 'required|integer|min:1',
        ]);
    
        $course->update([
            'salle_id' => $request->salle_id,
            'title' => $request->title,
            'description' => $request->description,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'capacite' => $request->capacite,
            'status' => 'pending', // repasser à validation après modification
        ]);
    
        return redirect()->route('courses.index')->with('success', 'Cours mis à jour et renvoyé pour validation.');
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    $course = Course::where('user_id', Auth::id())->findOrFail($id);
    $course->delete();

    return redirect()->route('courses.index')->with('success', 'Cours supprimé avec succès.');
}

}

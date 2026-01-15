<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Notifications\CourseStatusUpdated;

class CourseValidationController extends Controller
{
    
    
    
    
    public function index()
    {
        $courses = Course::with(['salle', 'coach'])->get();
        return view('admin.cours.index', compact('courses'));
    }

    public function updateStatus(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        $request->validate([
            'status' => 'required|in:accepted,rejected',
            'message' => 'required|string|max:255',
        ]);

        $course->status = $request->status;
        $course->save();

        $course->coach->notify(new CourseStatusUpdated($request->message, $request->status,$course->id,));

        return redirect()->back()->with('success', 'Statut mis à jour avec succès.');
    }
    
    
   
    public function show($id)
    {
        $course = Course::with(['salle', 'coach'])->findOrFail($id);
        return view('admin.cours.show', compact('course'));
    }
    
    
    
    /*
    public function index()
    {
        $courses = Course::with(['coach', 'salle'])->get(); // sans filtre sur 'status'

        return view('admin.cours.index', compact('courses'));
    }

    public function accept(Course $course)
    {
        $course->update([
            'status' => Course::STATUS_ACCEPTED
        ]);
        $course->save();
        $course->coach->notify(new CourseStatusUpdated($course));

        return redirect()->back()->with('success', 'Cours accepté avec succès.');
    }

    public function refuse(Course $course)
    {
        $course->update([
            'status' => Course::STATUS_REFUSED
        ]);
        $course->save();
        $course->coach->notify(new CourseStatusUpdated($course));

        return redirect()->back()->with('success', 'Cours refusé avec succès.');
    }*/
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class UserCourseController extends Controller
{   


    
    
    public function index()
    {
        $courses = Course::where('status', 'accepted')
            ->withCount('participants')
            ->get()
            ->filter(fn($course) => $course->participants_count < $course->capacite);

        return view('user.course', compact('courses'));
    }


    public function show($id)
    {
        $course = Course::with('participants')->findOrFail($id);
        return view('user.course_details', compact('course'));
    }


    public function join($id)
    {
        $course = Course::withCount('participants')->findOrFail($id);
    
        if ($course->participants_count >= $course->capacite) {
            return redirect()->back()->with('error', 'Ce cours est complet.');
        }
    
        if ($course->participants()->where('user_id', Auth::id())->exists()) {
            return redirect()->back()->with('info', 'Vous êtes déjà inscrit.');
        }
    
        $course->participants()->attach(Auth::id());
      



        return redirect()->back()->with('success', 'Inscription réussie.');
    }
}

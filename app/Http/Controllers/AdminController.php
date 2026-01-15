<?php

namespace App\Http\Controllers;


use App\Models\User;

use App\Models\Specialite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
class AdminController extends Controller
{
   
    public function create()
    {
        $specialites = Specialite::all();
        return view('admin.coach.create', compact('specialites'));
    }

    
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
           // 'specialite_id' => 'nullable|exists:specialites,id',
        ]);
    
        if ($validator->fails()) {
            return redirect()->route('admin.coach.create')
                ->withErrors($validator)
                ->withInput();
        }
    
        
         
    
      
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'manager',
            'specialite_id' => $request->specialite_id,
        ]);
    
        return redirect()->route('admin.coach.index')->with('success', 'Coach créé avec succès !');
    }

    
    public function showManagers()
    {
        $coachs = User::where('role', 'manager')->with('specialite')->get();
        return view('admin.coach.index', compact('coachs'));
    }

    public function showusers()
    {
        $users = User::where('role', 'user')->get(); 
        return view('admin.users.index', compact('users'));
    }
}
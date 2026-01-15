<?php

namespace App\Http\Controllers;

use App\Models\Specialite;
use App\Models\Equipement;
use App\Models\User;
use App\Models\Subscription;
use App\Models\Course;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function statistiques()
    {
        $labels = ['Spécialités', 'Équipements', 'Utilisateurs', 'Abonnements actifs', 'Cours'];
    
        $counts = [
            \App\Models\Specialite::count(),
            \App\Models\Equipement::count(),
            \App\Models\User::count(),
            \App\Models\Subscription::whereDate('end_date', '>=', now())->count(),
            \App\Models\Course::count(),
        ];
    
        return view('admin.dashboard', compact('labels', 'counts'));
    }
}    
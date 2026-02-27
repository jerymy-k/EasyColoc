<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Colocation; 
class AdminController extends Controller
{
    public function statistic() {
        return view('admin.statistic' , [
            'users_count' => User::count(),
            'colocations_count' => Colocation::count(),
            'bannished_count' => User::where('status', 'banned')->count(),
            'users' => User::all()
        ]);
    }
    public function banUser($id) {
        $user = User::find($id);
        if($user->status === 'active') {
            $user->status = 'banned';
        } else {
            $user->status = 'active';
        }
        $user->save();

        return redirect()->route('admin.statistic')->with('success', 'Statut de l\'utilisateur mis à jour avec succès.');
    }
}

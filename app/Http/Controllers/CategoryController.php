<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Colocation;

class CategoryController extends Controller
{
    public function addCategory(Request $request, Colocation $colocation)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $colocation->category()->create([
            'name' => $validatedData['name'],
        ]);

        return redirect()->route('colocations.show', $colocation)
            ->with('success', 'Catégorie ajoutée avec succès !');
    }
}

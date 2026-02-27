<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Http\Controllers\QuiDoitAQuiController;
class ExpenseController extends Controller
{
    public function addExpense(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'category_id' => 'required|exists:categories,id',
        ]);

        Expense::create([
            'title' => $validatedData['title'],
            'montant' => $validatedData['amount'],
            'category_id' => $validatedData['category_id'],
            'colocation_id' => $request->route('colocation'),
            'payer_id' => auth()->id(),
        ]);
        $quiDoitAQuiController = new QuiDoitAQuiController();
        $quiDoitAQuiController->count($request->route('colocation'), auth()->id(), $validatedData['amount']);
        return back()->with('success', 'Dépense ajoutée avec succès !');
    }
}

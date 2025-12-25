<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{

    public function index($monthId)
{
    $month = \App\Models\Month::with('categories.expenses')->findOrFail($monthId);

    return view('expenses.index', compact('month'));
}

    /**
     * Formulaire ajout dépense
     */
    public function create($categoryId)
    {
        $category = Category::with('month')->findOrFail($categoryId);

        // Sécurité mois
        if ($category->month->status === 'closed') {
            return back()->with('error', 'Mois clôturé');
        }

        return view('expenses.create', compact('category'));
    }

    /**
     * Enregistrer dépense
     */
    public function store(Request $request, $categoryId)
    {
        $request->validate([
            'amount' => 'required|integer|min:1',
            'date'   => 'required|date',
            'note'   => 'nullable|string'
        ]);

        $category = Category::with('month')->findOrFail($categoryId);

        if ($category->month->status === 'closed') {
            return back()->with('error', 'Mois clôturé');
        }

        Expense::create([
            'category_id' => $category->id,
            'amount'      => $request->amount,
            'date'        => $request->date,
            'note'        => $request->note,
        ]);

        return redirect()
            ->route('categories.index', $category->month_id)
            ->with('success', 'Dépense ajoutée');
    }

    /**
     * Formulaire édition dépense
     */
    public function edit($id)
{
    $expense = Expense::findOrFail($id);
    return view('expenses.edit', compact('expense'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'amount' => 'required|integer|min:1',
        'date'   => 'required|date',
        'note'   => 'nullable|string',
    ]);

    $expense = Expense::findOrFail($id);
    $expense->update([
        'amount' => $request->amount,
        'date'   => $request->date,
        'note'   => $request->note,
    ]);

    return back()->with('success', 'Dépense modifiée avec succès');
}

public function destroy($id)
{
    $expense = Expense::findOrFail($id);
    $expense->delete();

    return back()->with('success', 'Dépense supprimée avec succès');
}

}

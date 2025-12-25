<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Month;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Afficher les catégories d'un mois
     */
    public function index($monthId)
    {
        $month = Month::with('categories.expenses')
            ->findOrFail($monthId);

        return view('categories.index', compact('month'));
    }

    /**
     * Ajouter une catégorie
     */
    public function store(Request $request, $monthId)
    {
        $request->validate([
            'name'   => 'required|string',
            'budget' => 'required|integer|min:1',
        ]);

        Category::create([
            'month_id' => $monthId,
            'name'     => $request->name,
            'budget'   => $request->budget,
        ]);

        return back()->with('success', 'Catégorie ajoutée avec succès');
    }

    /**
     * Ajouter le reste à l’épargne
     */
    public function addToSavings($id)
    {
        $category = Category::with('expenses', 'month')
            ->findOrFail($id);

        $spent = $category->expenses->sum('amount');
        $remaining = $category->budget - $spent;

        if ($remaining <= 0) {
            return back()->with('error', 'Aucun montant à ajouter à l’épargne');
        }

        $month = $category->month;
        $month->savings += $remaining;
        $month->save();

        return back()->with('success', 'Montant ajouté à l’épargne');
    }

    /**
     * Marquer la catégorie comme dette
     */
    public function markDebt($id)
    {
        $category = Category::with('expenses')->findOrFail($id);

        $spent = $category->expenses->sum('amount');
        $remaining = $category->budget - $spent;

        if ($remaining >= 0) {
            return back()->with('error', 'Cette catégorie n’est pas en dépassement');
        }

        // Plus tard : table debts
        return back()->with('success', 'Catégorie marquée comme dette');
    }

    public function edit(Category $category)
{
    return view('categories.edit', compact('category'));
}

public function update(Request $request, Category $category)
{
    $request->validate([
        'name' => 'required',
        'budget' => 'required|numeric|min:0',
    ]);

    $category->update($request->only('name', 'budget'));

    return redirect()
        ->route('months.show', $category->month_id)
        ->with('success', 'Catégorie modifiée avec succès');
}
public function destroy(Category $category)
{
    $category->delete();

    return back()->with('success', 'Catégorie supprimée');
}

}

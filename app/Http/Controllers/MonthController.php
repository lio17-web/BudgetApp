<?php

namespace App\Http\Controllers;

use App\Models\Month;
use Illuminate\Http\Request;

class MonthController extends Controller
{
    public function create()
    {
        return view('months.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'salary' => 'required|integer|min:1',
        'month'  => 'required|integer|between:1,12',
        'year'   => 'required|integer'
    ]);

    $exists = Month::where('user_id', auth()->id())
        ->where('month', $request->month)
        ->where('year', $request->year)
        ->exists();

    if ($exists) {
        return back()->with('error', 'Le salaire de ce mois est déjà enregistré.');
    }

    Month::create([
        'user_id' => auth()->id(),
        'salary' => $request->salary,
        'month' => $request->month,
        'year' => $request->year,
    ]);

    return redirect()->route('dashboard')->with('success','Salaire enregistré avec succès');
}
public function dashboard()
{
    $month = Month::with('categories.expenses')->latest()->first(); // dernier mois
    $categories = $month->categories;

    $labels = $categories->pluck('name'); // noms des catégories
    $budgetData = $categories->pluck('budget'); // budget prévu
    $spentData = $categories->map(function($cat){
        return $cat->expenses->sum('amount'); // total dépensé
    });

    return view('dashboard.index', compact('month', 'labels', 'budgetData', 'spentData'));
}


public function history()
{
    return view('months.history'); // formulaire pour choisir mois/année
}

public function search(Request $request)
{
    $request->validate([
        'month' => 'required|integer|min:1|max:12',
        'year'  => 'required|integer|min:2000',
    ]);

    $month = Month::whereMonth('created_at', $request->month)
                  ->whereYear('created_at', $request->year)
                  ->with('categories.expenses')
                  ->first();

    if(!$month){
        return back()->with('error','Aucune donnée pour ce mois/année');
    }

    return view('months.history', compact('month'));
}
public function correctSavings(Request $request, $monthId)
{
    $request->validate([
        'amount' => 'required|integer',
    ]);

    $month = Month::findOrFail($monthId);

    $month->savings -= $request->amount; // enlever l'argent ajouté par erreur
    if($month->savings < 0) $month->savings = 0;

    $month->save();

    return back()->with('success', 'Épargne corrigée avec succès');
}


public function editSavings($id)
    {
        $month = Month::findOrFail($id);
        return view('months.editSavings', compact('month'));
    }

    // Mettre à jour l'épargne
    public function updateSavings(Request $request, $id)
    {
        $request->validate([
            'savings' => 'required|integer|min:0',
        ]);

        $month = Month::findOrFail($id);
        $month->savings = $request->savings;
        $month->save();

        return redirect()->route('categories.index', $month->id)
                         ->with('success', 'Épargne mise à jour avec succès.');
    }

}

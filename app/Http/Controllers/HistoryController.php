<?php

namespace App\Http\Controllers;

use App\Models\Month;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        // On peut filtrer par année et mois
        $query = Month::with('categories.expenses')->orderBy('created_at', 'desc');

        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }

        $months = $query->get();

        return view('history.index', compact('months'));
    }
}

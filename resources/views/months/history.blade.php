<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-indigo-700">
            Historique des budgets
        </h2>
    </x-slot>

    <div class="max-w-6xl mx-auto p-6 bg-gray-50 min-h-screen">

        {{-- Messages --}}
        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-3 rounded-lg shadow mb-4">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded-lg shadow mb-4">{{ session('success') }}</div>
        @endif

        {{-- Formulaire recherche mois/année --}}
        <div class="bg-white p-6 rounded-2xl shadow-md mb-6 flex flex-wrap gap-3 items-end">
            <form method="POST" action="{{ route('months.search') }}" class="flex flex-wrap gap-3 items-end">
                @csrf
                <div>
                    <label class="block text-gray-700 font-semibold">Mois</label>
                    <select name="month" class="border rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        @for($m=1; $m<=12; $m++)
                            <option value="{{ $m }}" @if(isset($month) && $month->created_at->month == $m) selected @endif>{{ $m }}</option>
                        @endfor
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold">Année</label>
                    <input type="number" name="year" class="border rounded-lg p-2 w-24 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                           value="{{ old('year', isset($month) ? $month->created_at->year : now()->year) }}">
                </div>

                <button class="bg-indigo-500 text-white px-4 py-2 rounded-lg hover:bg-indigo-600 transition">Rechercher</button>
            </form>
        </div>

        {{-- Tableau du mois --}}
        @isset($month)
        <div class="bg-white p-6 rounded-2xl shadow-md">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Mois : {{ $month->created_at->format('F Y') }} – Salaire : <span class="text-indigo-600">{{ $month->salary }} DA</span></h3>

            @foreach($month->categories as $cat)
                @php
                    $spent = $cat->expenses->sum('amount');
                    $remaining = $cat->budget - $spent;
                @endphp

                <div class="bg-gradient-to-tr from-white via-gray-100 to-gray-50 p-5 rounded-2xl shadow mb-4 hover:shadow-lg transition">
                    <div class="flex justify-between items-center mb-3">
                        <h4 class="text-lg font-bold text-gray-900">{{ $cat->name }}</h4>
                        <span class="font-semibold {{ $remaining < 0 ? 'text-red-600' : 'text-green-600' }}">
                            Reste : {{ $remaining }} DA
                        </span>
                    </div>

                    <p class="text-gray-700 mb-1">Budget : <strong>{{ $cat->budget }} DA</strong></p>
                    <p class="text-gray-700 mb-3">Dépensé : <strong>{{ $spent }} DA</strong></p>

                    @if($cat->expenses->count())
                        <h5 class="text-gray-800 font-semibold mb-2">Dépenses :</h5>
                        <ul class="space-y-1">
                            @foreach($cat->expenses as $exp)
                                <li class="flex justify-between items-center bg-gray-50 p-2 rounded shadow-sm">
                                    <span class="text-gray-800">{{ $exp->date }} – {{ $exp->note ?? '-' }}</span>
                                    <span class="font-semibold text-gray-900">{{ $exp->amount }} DA</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-500 text-sm">Aucune dépense pour cette catégorie</p>
                    @endif
                </div>
            @endforeach

            <div class="mt-6 flex justify-end space-x-6">
                <p class="text-gray-900 font-semibold text-lg">Total budgets : <span class="text-indigo-600">{{ $month->categories->sum('budget') }} DA</span></p>
                <p class="text-gray-900 font-semibold text-lg">Épargne accumulée : <span class="text-green-600">{{ $month->savings }} DA</span></p>
            </div>
        </div>
        @endisset

    </div>
</x-app-layout>

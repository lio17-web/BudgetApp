<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-white bg-red-500 px-4 py-2 rounded-lg shadow-lg">
                BudgetApp – Salaire : <span class="text-yellow-400">{{ $month->salary }} DA</span>
            </h2>

            <div class="flex space-x-3">
                <a href="{{ route('dashboard') }}" class="bg-green-400 text-white px-3 py-2 rounded-lg hover:bg-green-500 transition shadow">Dashboard</a>
                <a href="{{ route('month.create') }}" class="bg-pink-400 text-white px-3 py-2 rounded-lg hover:bg-pink-500 transition shadow">Nouveau Mois</a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto p-6 bg-yellow-50 min-h-screen">

        {{-- Messages --}}
        @if(session('error'))
            <div class="bg-red-600 text-white p-3 rounded-lg shadow mb-4">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="bg-green-600 text-white p-3 rounded-lg shadow mb-4">{{ session('success') }}</div>
        @endif

        {{-- Formulaire ajout catégorie --}}
        <div class="bg-purple-200 p-6 rounded-2xl shadow-md mb-6">
            <h3 class="text-lg font-bold text-purple-800 mb-4">Ajouter une nouvelle catégorie</h3>
            <form method="POST" action="{{ route('categories.store', $month->id) }}" class="grid grid-cols-1 md:grid-cols-3 gap-3">
                @csrf
                <input type="text" name="name" placeholder="Nom catégorie" class="border-2 border-purple-400 rounded-lg p-3 w-full focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                <input type="number" name="budget" placeholder="Budget DA" class="border-2 border-purple-400 rounded-lg p-3 w-full focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                <button class="bg-purple-500 text-white px-4 py-2 rounded-lg hover:bg-purple-600 transition w-full shadow">Ajouter</button>
            </form>
        </div>

        {{-- Liste des catégories --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($month->categories as $cat)
                @php
                    $spent = $cat->expenses->sum('amount');
                    $remaining = $cat->budget - $spent;
                @endphp

                <div class="bg-green-100 p-5 rounded-2xl shadow-md hover:shadow-xl transition">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="text-lg font-bold text-green-900">{{ $cat->name }}</h3>
                        <span class="text-sm font-semibold {{ $remaining < 0 ? 'text-red-700' : 'text-blue-700' }}">
                            Reste : {{ $remaining }} DA
                        </span>
                    </div>

                    <p class="text-green-800 mb-1">Budget : <strong>{{ $cat->budget }} DA</strong></p>
                    <p class="text-green-800 mb-3">Dépensé : <strong>{{ $spent }} DA</strong></p>

                    {{-- Boutons --}}
                    <div class="flex flex-wrap gap-2 mb-3">
                        <a href="{{ route('expenses.create', $cat->id) }}" 
                           class="bg-orange-400 text-white px-3 py-1 rounded-lg hover:bg-orange-500 transition text-sm shadow">
                            Ajouter dépense
                        </a>

                        @if($remaining > 0)
                            <form method="POST" action="{{ route('categories.addToSavings',$cat->id) }}">
                                @csrf
                                <button class="bg-blue-400 text-white px-3 py-1 rounded-lg hover:bg-blue-500 transition text-sm shadow">
                                    Ajouter à l'épargne
                                </button>
                            </form>
                        @elseif($remaining < 0)
                            <form method="POST" action="{{ route('categories.markDebt',$cat->id) }}">
                                @csrf
                                <button class="bg-red-500 text-white px-3 py-1 rounded-lg hover:bg-red-600 transition text-sm shadow">
                                    Marquer comme dette
                                </button>
                            </form>
                        @endif
                    </div>

                    {{-- Liste des dépenses --}}
                    <div class="mt-3 border-t border-gray-300 pt-3">
                        @if($cat->expenses->count())
                            <h4 class="text-green-900 font-semibold mb-2">Dépenses :</h4>
                            <ul class="space-y-1">
                                @foreach($cat->expenses as $exp)
                                    <li class="flex justify-between items-center bg-pink-200 p-2 rounded shadow-sm">
                                        <span class="text-pink-900">{{ $exp->date }} – {{ $exp->note ?? '-' }}</span>
                                        <div class="flex gap-2">
                                            <span class="font-semibold text-pink-900">{{ $exp->amount }} DA</span>

                                            <a href="{{ route('expenses.edit',$exp->id) }}"
                                               class="text-blue-600 hover:text-blue-800 transition">✏️</a>

                                            <form method="POST" action="{{ route('expenses.destroy',$exp->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-red-600 hover:text-red-800 transition">🗑</button>
                                            </form>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-purple-900 text-sm">Aucune dépense pour cette catégorie</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Total budget et épargne --}}
        <div class="mt-6 flex flex-col md:flex-row justify-between items-center space-y-3 md:space-y-0 md:space-x-6">
            <p class="text-gray-900 font-bold text-lg">Total budgets : <span class="text-blue-600">{{ $month->categories->sum('budget') }} DA</span></p>
            <p class="text-gray-900 font-bold text-lg">Épargne accumulée : <span class="text-green-600">{{ $month->savings }} DA</span></p>
        </div>
<a href="{{ route('months.editSavings', $month->id) }}" 
   class="bg-yellow-400 text-white px-3 py-1 rounded-lg hover:bg-yellow-500 transition text-sm mt-4 inline-block">
   Corriger l'épargne
</a>

    </div>
</x-app-layout>
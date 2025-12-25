<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800">
            Ajouter une dépense – {{ $category->name }}
        </h2>
        <p class="text-sm text-gray-500">
            Budget : {{ $category->budget }} DA
        </p>
    </x-slot>

    <div class="max-w-md mx-auto bg-white rounded-xl shadow p-6 mt-6">

        {{-- Messages --}}
        @if(session('error'))
            <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- Formulaire ajout dépense --}}
        <form method="POST" action="{{ route('expenses.store', $category->id) }}">
            @csrf

            <div class="mb-4">
                <label class="block font-medium text-gray-700 mb-1">Montant (DA)</label>
                <input type="number" name="amount"
                       class="w-full border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500"
                       required>
            </div>

            <div class="mb-4">
                <label class="block font-medium text-gray-700 mb-1">Date</label>
                <input type="date" name="date"
                       class="w-full border-gray-300 rounded-lg p-2"
                       required>
            </div>

            <div class="mb-4">
                <label class="block font-medium text-gray-700 mb-1">Note (optionnel)</label>
                <input type="text" name="note"
                       class="w-full border-gray-300 rounded-lg p-2">
            </div>

            <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 rounded-lg">
                Ajouter la dépense
            </button>
        </form>

        <div class="mt-4 text-center">
            <a href="{{ route('categories.index', $category->month_id) }}"
               class="text-sm text-indigo-600 hover:underline">
                ← Retour aux catégories
            </a>
        </div>

    </div>
</x-app-layout>

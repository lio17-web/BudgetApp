<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Modifier dépense – {{ $expense->category->name }}</h2>
    </x-slot>

    <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
        <form method="POST" action="{{ route('expenses.update', $expense->id) }}">
            @csrf
            @method('PUT')

            <label>Montant (DA)</label>
            <input type="number" name="amount" value="{{ $expense->amount }}" class="w-full border rounded p-2 mb-2" required>

            <label>Date</label>
            <input type="date" name="date" value="{{ $expense->date }}" class="w-full border rounded p-2 mb-2" required>

            <label>Note</label>
            <input type="text" name="note" value="{{ $expense->note }}" class="w-full border rounded p-2 mb-2">

            <button class="bg-indigo-600 text-white px-4 py-2 rounded">Modifier</button>
        </form>
    </div>
</x-app-layout>

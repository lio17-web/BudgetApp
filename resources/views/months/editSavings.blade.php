<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900">
            Modifier l'épargne – Salaire : <span class="text-indigo-600">{{ $month->salary }} DA</span>
        </h2>
    </x-slot>

    <div class="max-w-md mx-auto bg-white p-6 rounded-xl shadow-lg mt-6">
        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-3 rounded mb-3">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-3">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('months.updateSavings', $month->id) }}">
            @csrf
            <div class="mb-4">
                <label class="block font-semibold mb-1">Épargne actuelle (DA)</label>
                <input type="number" name="savings" value="{{ $month->savings }}" class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-indigo-400" required>
            </div>

            <button class="bg-indigo-500 text-white px-4 py-2 rounded hover:bg-indigo-600 transition w-full">
                Mettre à jour
            </button>
        </form>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900">Historique des mois</h2>
    </x-slot>

    <div class="max-w-6xl mx-auto p-6 bg-gray-50 min-h-screen">

        {{-- Formulaire filtre année/mois --}}
        <form method="GET" class="flex gap-3 mb-6">
            <input type="number" name="year" placeholder="Année" class="border rounded p-2">
            <input type="number" name="month" placeholder="Mois (1-12)" class="border rounded p-2">
            <button class="bg-indigo-500 text-white px-4 py-2 rounded hover:bg-indigo-600 transition">Rechercher</button>
        </form>

        @foreach($months as $month)
            <div class="bg-white p-5 rounded-2xl shadow mb-4">
                <h3 class="font-bold text-lg mb-2">{{ $month->name ?? 'Mois ' . $month->id }} – Salaire : {{ $month->salary }} DA</h3>
                <p>Épargne : <strong>{{ $month->savings }} DA</strong></p>

                @foreach($month->categories as $cat)
                    <div class="mt-2 p-3 bg-gray-50 rounded shadow-sm">
                        <h4 class="font-semibold">{{ $cat->name }} (Budget : {{ $cat->budget }} DA)</h4>
                        <ul>
                            @foreach($cat->expenses as $exp)
                                <li class="flex justify-between py-1">
                                    <span>{{ $exp->date }} – {{ $exp->note ?? '-' }}</span>
                                    <strong>{{ $exp->amount }} DA</strong>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        @endforeach

    </div>
</x-app-layout>

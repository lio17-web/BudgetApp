<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900">
            Dépenses – Salaire du mois : <span class="text-indigo-600">{{ $month->salary }} DA</span>
        </h2>
    </x-slot>

    <div class="max-w-6xl mx-auto p-6 bg-gray-50 min-h-screen">
        @foreach($month->categories as $cat)
            <div class="bg-white p-5 rounded-2xl shadow mb-4">
                <h3 class="font-bold text-lg mb-2">{{ $cat->name }} (Budget: {{ $cat->budget }} DA)</h3>
                <ul>
                    @foreach($cat->expenses as $exp)
                        <li class="flex justify-between border-b py-1">
                            <span>{{ $exp->date }} – {{ $exp->note ?? '-' }}</span>
                            <strong>{{ $exp->amount }} DA</strong>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</x-app-layout>


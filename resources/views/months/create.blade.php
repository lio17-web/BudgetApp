<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl">Configurer mon mois</h2>
    </x-slot>

    <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
        <form method="POST" action="{{ route('month.store') }}">
            @csrf

            <div class="mb-4">
                <label class="block">Salaire (DA)</label>
                <input type="number" name="salary" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label>Mois</label>
                <select name="month" class="w-full border rounded p-2">
                    @for($i=1;$i<=12;$i++)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
            </div>

            <div class="mb-4">
                <label>Année</label>
                <input type="number" name="year" value="{{ date('Y') }}" class="w-full border rounded p-2">
            </div>

            <button class="bg-indigo-600 text-white px-4 py-2 rounded">
                Enregistrer
            </button>
        </form>
    </div>
</x-app-layout>

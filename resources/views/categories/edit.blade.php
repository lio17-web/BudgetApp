<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Modifier catégorie</h2>
    </x-slot>

    <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
        <form method="POST" action="{{ route('categories.update',$category->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nom</label>
                <input type="text" name="name"
                       value="{{ $category->name }}"
                       class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-3">
                <label>Budget (DA)</label>
                <input type="number" name="budget"
                       value="{{ $category->budget }}"
                       class="w-full border p-2 rounded" required>
            </div>

            <button class="bg-indigo-600 text-white px-4 py-2 rounded">
                Enregistrer
            </button>
        </form>
    </div>
</x-app-layout>

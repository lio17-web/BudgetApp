<nav class="bg-indigo-600 text-white p-4 flex justify-between items-center">
    <div class="font-bold text-xl">BudgetApp</div>
    <div class="flex space-x-2">
        <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded hover:bg-indigo-500 transition">Dashboard</a>
        <a href="{{ route('month.create') }}" class="px-3 py-2 rounded hover:bg-green-500 transition">Nouveau Mois</a>
        <a href="{{ route('categories.index', $currentMonthId ?? 1) }}" class="px-3 py-2 rounded hover:bg-blue-500 transition">Catégories</a>
        <a href="{{ route('history.index') }}" class="px-3 py-2 rounded hover:bg-pink-500 transition">Historique</a>
        <a href="{{ route('months.editSavings', $currentMonthId ?? 1) }}" class="px-3 py-2 rounded hover:bg-orange-500 transition">Modifier Épargne</a>
    </div>
</nav>

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900">
            Dashboard – Salaire : <span class="text-indigo-600">{{ $month->salary }} DA</span>
        </h2>
    </x-slot>

    <div class="max-w-6xl mx-auto p-6 bg-gray-50 min-h-screen">

        <div class="bg-white p-6 rounded-2xl shadow mb-6">
            <h3 class="text-lg font-semibold mb-4">Budget vs Dépenses par catégorie</h3>
            <canvas id="budgetChart" class="w-full h-64"></canvas>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('budgetChart').getContext('2d');
        const budgetChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($labels),
                datasets: [
                    {
                        label: 'Budget prévu (DA)',
                        data: @json($budgetData),
                        backgroundColor: 'rgba(34, 197, 94, 0.7)', // vert
                        borderColor: 'rgba(34, 197, 94, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Montant dépensé (DA)',
                        data: @json($spentData),
                        backgroundColor: 'rgba(239, 68, 68, 0.7)', // rouge
                        borderColor: 'rgba(239, 68, 68, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</x-app-layout>

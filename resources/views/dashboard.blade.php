<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Dashboard – {{ $month->month }}/{{ $month->year }}</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">

        <p class="mb-4 font-bold">
            Salaire : {{ $month->salary }} DA | Épargne : {{ $month->savings }} DA
        </p>

        <canvas id="budgetChart" height="150"></canvas>

        <ul class="mt-6">
            @foreach($categories as $cat)
                @php
                    $spentAmount = $cat->expenses->sum('amount');
                    $remaining = $cat->budget - $spentAmount;
                    $status = $remaining>0?'🟢':($remaining==0?'🟠':'🔴');
                @endphp
                <li class="flex justify-between border-b py-2">
                    <span>{{ $cat->name }}</span>
                    <span>
                        Budget: {{ $cat->budget }} DA |
                        Dépensé: {{ $spentAmount }} DA |
                        Reste: {{ $remaining }} DA |
                        Statut: {{ $status }}
                    </span>
                </li>
            @endforeach
        </ul>
    </div>

    <script>
        const ctx = document.getElementById('budgetChart').getContext('2d');
        const budgetChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($labels),
                datasets: [
                    {
                        label: 'Budget',
                        data: @json($budgets),
                        backgroundColor: 'rgba(54, 162, 235, 0.5)'
                    },
                    {
                        label: 'Dépensé',
                        data: @json($spent),
                        backgroundColor: 'rgba(255, 99, 132, 0.5)'
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Budget vs Dépenses'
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

@extends('layouts.app')

@section('content')
<div class="p-8 space-y-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Admin Dashboard</h1>

    {{-- KPI-Kacheln --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="p-6 rounded-2xl shadow bg-gradient-to-r from-blue-500 to-blue-400 text-white">
            <div class="text-4xl font-extrabold">{{ $merchantCount }}</div>
            <div class="text-lg">Händler</div>
        </div>

        <div class="p-6 rounded-2xl shadow bg-gradient-to-r from-green-500 to-green-400 text-white">
            <div class="text-4xl font-extrabold">{{ $voucherCount }}</div>
            <div class="text-lg">Gutscheine</div>
        </div>

        <div class="p-6 rounded-2xl shadow bg-gradient-to-r from-indigo-500 to-indigo-400 text-white">
            <div class="text-4xl font-extrabold">{{ number_format($redeemedSum, 2, ',', '.') }} €</div>
            <div class="text-lg">Eingelöst</div>
        </div>

        <div class="p-6 rounded-2xl shadow bg-gradient-to-r from-orange-500 to-orange-400 text-white">
            <div class="text-4xl font-extrabold">{{ $openSettlements }}</div>
            <div class="text-lg">Offene Abrechnungen</div>
        </div>
    </div>

    {{-- Umsatzentwicklung Chart --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <h2 class="text-xl font-semibold mb-4">Umsatz letzte 7 Tage</h2>
        <canvas id="redeemChart" class="w-full h-64"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('redeemChart');
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartData->pluck('date')),
            datasets: [{
                label: 'Eingelöst (€)',
                data: @json($chartData->pluck('total')),
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79,70,229,0.2)',
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endpush

<!-- resources/views/admin/statistics.blade.php -->
@extends('layouts.app')
@section('title', 'Statistiques - Port Autonome de Lomé')
@section('content')
<div class="container py-4">
    <!-- Vue d'ensemble -->
    <div class="row mb-4">
        <div class="col-md-2 col-6 mb-2">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <div class="h2 mb-0">{{ $totalRequests }}</div>
                    <div class="text-muted">Total demandes</div>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6 mb-2">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <div class="h2 mb-0 text-warning">{{ $pendingRequests }}</div>
                    <div class="text-muted">En attente</div>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6 mb-2">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <div class="h2 mb-0 text-success">{{ $validatedRequests }}</div>
                    <div class="text-muted">Validées</div>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6 mb-2">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <div class="h2 mb-0">{{ $averagePerDay }}</div>
                    <div class="text-muted">Moyenne/jour</div>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6 mb-2">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <div class="h2 mb-0">{{ $typeStats['chargement'] }}</div>
                    <div class="text-muted">Chargements</div>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6 mb-2">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <div class="h2 mb-0">{{ $typeStats['dechargement'] }}</div>
                    <div class="text-muted">Déchargements</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphique principal + circulaire -->
    <div class="row mb-4">
        <div class="col-md-8 mb-3">
            <div class="card shadow-sm p-3">
                <h5 class="fw-bold mb-3"><i class="fas fa-chart-line me-2"></i>Évolution quotidienne par type et statut (30 jours)</h5>
                <canvas id="mainChart" height="300"></canvas>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm p-3">
                <h5 class="fw-bold mb-3"><i class="fas fa-chart-pie me-2"></i>Répartition par type</h5>
                <canvas id="pieChart" height="300"></canvas>
            </div>
        </div>
    </div>

    <!-- Top clients -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm p-3">
                <h5 class="fw-bold mb-3"><i class="fas fa-users me-2"></i>Top 5 des clients</h5>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Demandes validées</th>
                            <th>%</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topClients as $client)
                        <tr>
                            <td>{{ $client->name }}</td>
                            <td>{{ $client->request_count }}</td>
                            <td>{{ $totalRequests > 0 ? number_format(($client->request_count / $totalRequests) * 100, 1) : 0 }}%</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted">Aucun client</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <!-- Activité récente -->
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm p-3">
                <h5 class="fw-bold mb-3"><i class="fas fa-history me-2"></i>Activité récente</h5>
                <ul class="list-group list-group-flush">
                    @forelse($recentActivity as $activity)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>
                            <strong>#{{ $activity->id }}</strong> - {{ $activity->user->name }}<br>
                            <small class="text-muted">{{ ucfirst($activity->type) }} • {{ $activity->status == 'validated' ? 'Validée' : 'En attente' }} • {{ $activity->created_at->diffForHumans() }}</small>
                        </span>
                        <a href="{{ route('admin.show-request', $activity->id) }}" class="btn btn-sm btn-outline-primary">Voir</a>
                    </li>
                    @empty
                    <li class="list-group-item text-muted text-center">Aucune activité récente</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@push('scripts')
<script>
const stats = @json($dailyStats);
const labels = stats.map(item => item.date);
const chargementPending = stats.map(item => item.chargement_pending);
const chargementValidated = stats.map(item => item.chargement_validated);
const dechargementPending = stats.map(item => item.dechargement_pending);
const dechargementValidated = stats.map(item => item.dechargement_validated);

// Graphique multi-lignes
new Chart(document.getElementById('mainChart').getContext('2d'), {
    type: 'line',
    data: {
        labels: labels,
        datasets: [
            {
                label: 'Chargement en attente',
                data: chargementPending,
                borderColor: 'orange',
                backgroundColor: 'rgba(245, 158, 11, 0.1)',
                fill: false,
                tension: 0.3,
            },
            {
                label: 'Chargement validé',
                data: chargementValidated,
                borderColor: 'green',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                fill: false,
                tension: 0.3,
            },
            {
                label: 'Déchargement en attente',
                data: dechargementPending,
                borderColor: 'red',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                fill: false,
                tension: 0.3,
            },
            {
                label: 'Déchargement validé',
                data: dechargementValidated,
                borderColor: 'blue',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                fill: false,
                tension: 0.3,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' },
            title: { display: true, text: 'Évolution quotidienne des demandes' }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});

// Graphique circulaire
const typeData = @json($typeStats);
new Chart(document.getElementById('pieChart').getContext('2d'), {
    type: 'doughnut',
        data: {
        labels: ['Chargement', 'Déchargement'],
            datasets: [{
            data: [typeData.chargement, typeData.dechargement],
            backgroundColor: [
                'rgba(59, 130, 246, 0.8)',
                'rgba(16, 185, 129, 0.8)'
            ],
            borderColor: [
                'rgba(59, 130, 246, 1)',
                'rgba(16, 185, 129, 1)'
            ],
            borderWidth: 2
            }]
        },
        options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    font: {
                        size: 12
                    }
                }
            }
        }
    }
});
</script>
@endpush
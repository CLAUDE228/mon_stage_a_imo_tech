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
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="fas fa-chart-line me-2"></i>Évolution quotidienne par type et statut</h5>
                    <div class="d-flex align-items-center">
                        <label for="mainChartMonthFilter" class="me-2 fw-bold">Filtrer par mois :</label>
                        <select id="mainChartMonthFilter" class="form-select form-select-sm" style="width: auto;">
                            @php
                                $currentYear = now()->year;
                                $currentMonth = now()->month;
                                for ($i = 0; $i < 12; $i++) {
                                    $month = $currentMonth - $i;
                                    $year = $currentYear;
                                    if ($month <= 0) {
                                        $month += 12;
                                        $year--;
                                    }
                                    $date = \Carbon\Carbon::createFromDate($year, $month, 1);
                                    $selected = ($i === 0) ? 'selected' : '';
                                    echo "<option value='{$date->format('Y-m')}' {$selected}>{$date->format('F Y')}</option>";
                                }
                            @endphp
                        </select>
                    </div>
                </div>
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

    <!-- Activité au parking -->
    <div class="row mb-4">
        <div class="col-md-8 mb-3">
            <div class="card shadow-sm p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="fas fa-truck me-2"></i>Activité au parking des camions</h5>
                    <div class="d-flex align-items-center">
                        <label for="parkingMonthFilter" class="me-2 fw-bold">Filtrer par mois :</label>
                        <select id="parkingMonthFilter" class="form-select form-select-sm" style="width: auto;">
                            @php
                                $currentYear = now()->year;
                                $currentMonth = now()->month;
                                for ($i = 0; $i < 12; $i++) {
                                    $month = $currentMonth - $i;
                                    $year = $currentYear;
                                    if ($month <= 0) {
                                        $month += 12;
                                        $year--;
                                    }
                                    $date = \Carbon\Carbon::createFromDate($year, $month, 1);
                                    $selected = ($i === 0) ? 'selected' : '';
                                    echo "<option value='{$date->format('Y-m')}' {$selected}>{$date->format('F Y')}</option>";
                                }
                            @endphp
                        </select>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <div class="text-center">
                            <div class="h3 text-primary" id="parkingTotal">{{ $parkingStats['total'] ?? 0 }}</div>
                            <small class="text-muted">Total camions</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <div class="h3 text-success" id="parkingIn">{{ $parkingStats['in_parking'] ?? 0 }}</div>
                            <small class="text-muted">Au parking</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <div class="h3 text-info" id="parkingExited">{{ $parkingStats['exited'] ?? 0 }}</div>
                            <small class="text-muted">Sortis</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <div class="h3 text-warning" id="parkingAvg">{{ $parkingStats['avg_per_day'] ?? 0 }}</div>
                            <small class="text-muted">Moyenne/jour</small>
                        </div>
                    </div>
                </div>
                <canvas id="parkingChart" height="200"></canvas>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm p-3">
                <h5 class="fw-bold mb-3"><i class="fas fa-chart-pie me-2"></i>Répartition parking</h5>
                <canvas id="parkingPieChart" height="200"></canvas>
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
                            <td>{{ $client->requests_count }}</td>
                            <td>{{ $totalRequests > 0 ? number_format(($client->requests_count / $totalRequests) * 100, 1) : 0 }}%</td>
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

    <!-- Top 5 des camions les plus actifs -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm p-3">
                <h5 class="fw-bold mb-3"><i class="fas fa-truck me-2"></i>Top 5 des camions les plus actifs au parking</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Camion</th>
                                <th>Chauffeur</th>
                                <th>Total visites</th>
                                <th>Total sorties</th>
                                <th>Statut actuel</th>
                                <th>Dernières activités</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topTrucks as $index => $truck)
                                <tr>
                                    <td class="fw-bold">{{ $index + 1 }}</td>
                                    <td>
                                        <span class="badge bg-primary">{{ $truck['truck_registration'] }}</span>
                                    </td>
                                    <td>{{ $truck['driver_name'] }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $truck['total_visits'] }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">{{ $truck['total_exits'] }}</span>
                                    </td>
                                    <td>
                                        @if($truck['current_status'] === 'Au parking')
                                            <span class="badge bg-warning">Au parking</span>
                                        @else
                                            <span class="badge bg-secondary">Sorti</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" type="button" 
                                                data-bs-toggle="collapse" 
                                                data-bs-target="#truckDetails{{ $index }}" 
                                                aria-expanded="false">
                                            <i class="fas fa-eye me-1"></i>Voir détails
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="7" class="p-0">
                                        <div class="collapse" id="truckDetails{{ $index }}">
                                            <div class="card card-body m-2 bg-light">
                                                <h6 class="fw-bold mb-2">Historique des entrées/sorties :</h6>
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-bordered">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th>Date/Heure entrée</th>
                                                                <th>Date/Heure sortie</th>
                                                                <th>Durée</th>
                                                                <th>Chauffeur</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse($truck['entries'] as $entry)
                                                                <tr>
                                                                    <td>
                                                                        @if($entry['entry_time'])
                                                                            <span class="text-success">
                                                                                <i class="fas fa-sign-in-alt me-1"></i>
                                                                                {{ $entry['entry_time'] }}
                                                                            </span>
                                                                        @else
                                                                            <span class="text-muted">N/A</span>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        @if($entry['exit_time'])
                                                                            <span class="text-danger">
                                                                                <i class="fas fa-sign-out-alt me-1"></i>
                                                                                {{ $entry['exit_time'] }}
                                                                            </span>
                                                                        @else
                                                                            <span class="text-warning">
                                                                                <i class="fas fa-clock me-1"></i>
                                                                                En cours
                                                                            </span>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        <span class="badge bg-info">{{ $entry['duration'] }}</span>
                                                                    </td>
                                                                    <td>{{ $entry['driver_name'] }}</td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="4" class="text-center text-muted">
                                                                        Aucune activité enregistrée
                                                                    </td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Aucun camion n'a encore utilisé le parking
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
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

// Graphiques du parking
const parkingStats = @json($parkingStats ?? []);
const parkingData = @json($parkingDailyStats ?? []);

// Variables pour les graphiques du parking
let parkingChart = null;
let parkingPieChart = null;

// Fonction pour mettre à jour les statistiques du parking
function updateParkingStats(monthData) {
    document.getElementById('parkingTotal').textContent = monthData.total || 0;
    document.getElementById('parkingIn').textContent = monthData.in_parking || 0;
    document.getElementById('parkingExited').textContent = monthData.exited || 0;
    document.getElementById('parkingAvg').textContent = monthData.avg_per_day || 0;
}

// Fonction pour mettre à jour les graphiques du parking
function updateParkingCharts(monthData) {
    // Mettre à jour le graphique linéaire
    if (parkingChart) {
        parkingChart.destroy();
    }
    
    if (monthData.daily_data && monthData.daily_data.length > 0) {
        const parkingLabels = monthData.daily_data.map(item => item.date);
        const parkingIn = monthData.daily_data.map(item => item.in_parking);
        const parkingExited = monthData.daily_data.map(item => item.exited);

        parkingChart = new Chart(document.getElementById('parkingChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: parkingLabels,
                datasets: [
                    {
                        label: 'Camions au parking',
                        data: parkingIn,
                        borderColor: 'green',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        fill: false,
                        tension: 0.3,
                    },
                    {
                        label: 'Camions sortis',
                        data: parkingExited,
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
                    title: { display: true, text: 'Évolution quotidienne du parking' }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }
    
    // Mettre à jour le graphique circulaire
    if (parkingPieChart) {
        parkingPieChart.destroy();
    }
    
    if (monthData.total > 0) {
        parkingPieChart = new Chart(document.getElementById('parkingPieChart').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Au parking', 'Sortis'],
                datasets: [{
                    data: [monthData.in_parking, monthData.exited],
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(59, 130, 246, 0.8)'
                    ],
                    borderColor: [
                        'rgba(16, 185, 129, 1)',
                        'rgba(59, 130, 246, 1)'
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
    }
}

// Événement pour le changement de mois
document.getElementById('parkingMonthFilter').addEventListener('change', function() {
    const selectedMonth = this.value;
    console.log('Mois sélectionné:', selectedMonth);
    
    // Afficher un indicateur de chargement
    document.getElementById('parkingTotal').textContent = '...';
    document.getElementById('parkingIn').textContent = '...';
    document.getElementById('parkingExited').textContent = '...';
    document.getElementById('parkingAvg').textContent = '...';
    
    // Appel AJAX pour récupérer les données du mois sélectionné
    fetch(`/admin/parking-stats?month=${selectedMonth}`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        }
    })
    .then(response => {
        console.log('Réponse reçue:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Données reçues:', data);
        if (data.success) {
            updateParkingStats(data.data);
            updateParkingCharts(data.data);
        } else {
            console.error('Erreur lors de la récupération des données:', data.message);
            // Restaurer les données par défaut en cas d'erreur
            updateParkingStats(parkingStats);
            updateParkingCharts(parkingStats);
        }
    })
    .catch(error => {
        console.error('Erreur AJAX:', error);
        // Restaurer les données par défaut en cas d'erreur
        updateParkingStats(parkingStats);
        updateParkingCharts(parkingStats);
    });
});

// Initialisation des graphiques du parking
if (parkingData.length > 0) {
    const parkingLabels = parkingData.map(item => item.date);
    const parkingIn = parkingData.map(item => item.in_parking);
    const parkingExited = parkingData.map(item => item.exited);

    parkingChart = new Chart(document.getElementById('parkingChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: parkingLabels,
            datasets: [
                {
                    label: 'Camions au parking',
                    data: parkingIn,
                    borderColor: 'green',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    fill: false,
                    tension: 0.3,
                },
                {
                    label: 'Camions sortis',
                    data: parkingExited,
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
                title: { display: true, text: 'Évolution quotidienne du parking' }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
}

// Graphique circulaire du parking
if (parkingStats.total > 0) {
    parkingPieChart = new Chart(document.getElementById('parkingPieChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Au parking', 'Sortis'],
            datasets: [{
                data: [parkingStats.in_parking, parkingStats.exited],
                backgroundColor: [
                    'rgba(16, 185, 129, 0.8)',
                    'rgba(59, 130, 246, 0.8)'
                ],
                borderColor: [
                    'rgba(16, 185, 129, 1)',
                    'rgba(59, 130, 246, 1)'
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
}

// Filtre par mois pour le graphique principal
document.getElementById('mainChartMonthFilter').addEventListener('change', function() {
    const selectedMonth = this.value;
    console.log('Mois sélectionné:', selectedMonth);
    
    // Charger les données pour le mois sélectionné
    fetch(`/admin/statistics/monthly-data?month=${selectedMonth}`)
        .then(response => response.json())
        .then(data => {
            console.log('Données mensuelles reçues:', data);
            if (data.success) {
                updateMainChart(data.data);
            } else {
                console.error('Erreur lors de la récupération des données mensuelles:', data.message);
            }
        })
        .catch(error => {
            console.error('Erreur AJAX pour les données mensuelles:', error);
        });
});

// Fonction pour mettre à jour le graphique principal
function updateMainChart(monthData) {
    if (mainChart) {
        mainChart.destroy();
    }
    
    if (monthData.labels && monthData.labels.length > 0) {
        mainChart = new Chart(document.getElementById('mainChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: monthData.labels,
                datasets: [
                    {
                        label: 'Chargements en attente',
                        data: monthData.chargement_pending || [],
                        borderColor: 'rgba(239, 68, 68, 1)',
                        backgroundColor: 'rgba(239, 68, 68, 0.1)',
                        fill: false,
                        tension: 0.3,
                    },
                    {
                        label: 'Chargements validés',
                        data: monthData.chargement_validated || [],
                        borderColor: 'rgba(16, 185, 129, 1)',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        fill: false,
                        tension: 0.3,
                    },
                    {
                        label: 'Déchargements en attente',
                        data: monthData.dechargement_pending || [],
                        borderColor: 'rgba(245, 158, 11, 1)',
                        backgroundColor: 'rgba(245, 158, 11, 0.1)',
                        fill: false,
                        tension: 0.3,
                    },
                    {
                        label: 'Déchargements validés',
                        data: monthData.dechargement_validated || [],
                        borderColor: 'rgba(59, 130, 246, 1)',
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
                    title: { display: true, text: 'Évolution quotidienne par type et statut' }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }
}
</script>
@endpush
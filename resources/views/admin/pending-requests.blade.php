<!-- resources/views/admin/pending-requests.blade.php -->
@extends('layouts.app')

@section('title', 'Demandes en attente - Port Autonome de Lomé')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card-custom p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold mb-0">
                        <i class="fas fa-clock me-2"></i>Demandes en attente
                    </h2>
                    <a href="{{ route('admin.dashboard') }}" class="btn-custom btn-primary-custom">
                        <i class="fas fa-arrow-left me-2"></i>Retour au tableau de bord
                    </a>
                </div>
                
                @if($requests->isEmpty())
                    <div class="alert alert-info">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle me-3 fa-2x"></i>
                            <div>
                                <h6 class="mb-1">Aucune demande en attente</h6>
                                <p class="mb-0">Toutes les demandes ont été traitées ou il n'y a pas de nouvelles demandes.</p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Client</th>
                                    <th>Type</th>
                                    <th>Chauffeur</th>
                                    <th>Immatriculation</th>
                                    <th>Marchandise</th>
                                    <th>Poids/Volume</th>
                                    <th>Date d'opération</th>
                                    <th>Date de soumission</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($requests as $request)
                                    <tr>
                                        <td><strong>#{{ $request->id }}</strong></td>
                                        <td>{{ $request->user->name }}</td>
                                        <td>
                                            @if($request->type === 'chargement')
                                                <span class="badge bg-primary">Chargement</span>
                                            @else
                                                <span class="badge bg-success">Déchargement</span>
                                            @endif
                                        </td>
                                        <td>{{ $request->driver_name }}</td>
                                        <td><code>{{ $request->truck_registration }}</code></td>
                                        <td>{{ $request->cargo_type }}</td>
                                        <td>{{ $request->cargo_weight_volume }}</td>
                                        <td>{{ $request->operation_date }}</td>
                                        <td>{{ $request->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.show-request', $request->id) }}" 
                                                   class="btn btn-sm btn-outline-info">
                                                    <i class="fas fa-eye me-1"></i>Voir
                                                </a>
                                                <form action="{{ route('admin.validate-request', $request->id) }}" 
                                                      method="POST" 
                                                      class="d-inline">
                                                    @csrf
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-outline-success"
                                                            onclick="return confirm('Êtes-vous sûr de vouloir valider cette demande ?')">
                                                        <i class="fas fa-check me-1"></i>Valider
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-4">
                        {{ $requests->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

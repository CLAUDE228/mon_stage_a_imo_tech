@extends('layouts.app')

@section('title', 'Détail de la demande - Port Autonome de Lomé')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card-custom p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold mb-0">
                        <i class="fas fa-file-alt me-2"></i>Demande #{{ $request->id }}
                    </h2>
                    <a href="{{ route('client.dashboard') }}" class="btn-custom btn-primary-custom">
                        <i class="fas fa-arrow-left me-2"></i>Retour
                    </a>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <h4 class="fw-bold mb-3">Informations de la demande</h4>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Type :</strong></td>
                                <td>
                                    @if($request->type === 'chargement')
                                        <span class="badge bg-primary">Chargement</span>
                                    @else
                                        <span class="badge bg-success">Déchargement</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Statut :</strong></td>
                                <td>
                                    @if($request->status === 'pending')
                                        <span class="badge bg-warning">En attente</span>
                                    @else
                                        <span class="badge bg-success">Validée</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Date de soumission :</strong></td>
                                <td>{{ $request->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            @if($request->passage_number)
                            <tr>
                                <td><strong>Numéro de passage :</strong></td>
                                <td><strong>{{ $request->passage_number }}</strong></td>
                            </tr>
                            @endif
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h4 class="fw-bold mb-3">Détails de l'opération</h4>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Nom du chauffeur :</strong></td>
                                <td>{{ $request->driver_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Immatriculation :</strong></td>
                                <td>{{ $request->truck_registration }}</td>
                            </tr>
                            <tr>
                                <td><strong>Type de marchandise :</strong></td>
                                <td>{{ $request->cargo_type }}</td>
                            </tr>
                            <tr>
                                <td><strong>Poids/Volume :</strong></td>
                                <td>{{ $request->cargo_weight_volume }}</td>
                            </tr>
                            <tr>
                                <td><strong>Date de l'opération :</strong></td>
                                <td>{{ $request->operation_date }}</td>
                            </tr>
                            <tr>
                                <td><strong>Heure de l'opération :</strong></td>
                                <td>{{ $request->operation_time }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <hr class="my-4">

                <div class="row">
                    <div class="col-12">
                        <h4 class="fw-bold mb-3">
                            <i class="fas fa-file-alt me-2"></i>Documents joints
                        </h4>
                        @if($documents->count())
                        <ul class="list-group mb-3">
                            @foreach($documents as $document)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>
                                    <i class="fas fa-file-pdf text-danger me-2"></i>{{ $document->file_name }}
                                </span>
                                <div>
                                    <a href="{{ asset('storage/' . $document->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-external-link-alt me-1"></i>Ouvrir
                                    </a>
                                    <a href="{{ asset('storage/' . $document->file_path) }}" download="{{ $document->file_name }}" class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-download me-1"></i>Télécharger
                                    </a>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                        @else
                        <div class="alert alert-info">
                            Aucun document joint à cette demande.
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 
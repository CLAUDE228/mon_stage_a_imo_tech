<!-- resources/views/auth/login.blade.php -->
@extends('layouts.app')

@section('title', 'Authentification')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #0077b6 0%, #48cae4 100%);
        min-height: 100vh;
        background-image: url('/images/port-lome-bg.jpg');
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;
    }
    .auth-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .auth-card {
        background: rgba(255,255,255,0.95);
        border-radius: 1.5rem;
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(10px);
        width: 100%;
        max-width: 500px;
        animation: slideInUp 0.6s ease-out;
    }
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .auth-header {
        background: linear-gradient(135deg, #0077b6, #48cae4);
        color: white;
        padding: 2rem;
        border-radius: 1.5rem 1.5rem 0 0;
        text-align: center;
    }
    .auth-header h2 {
        margin: 0;
        font-size: 1.8rem;
        font-weight: 600;
    }
    .auth-header p {
        margin: 0.5rem 0 0 0;
        opacity: 0.9;
    }
    .auth-body {
        padding: 2rem;
    }
    .nav-tabs {
        border: none;
        margin-bottom: 2rem;
        background: #f8f9fa;
        border-radius: 0.75rem;
        padding: 0.25rem;
    }
    .nav-tabs .nav-link {
        border: none;
        border-radius: 0.5rem;
        color: #6c757d;
        font-weight: 500;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
    }
    .nav-tabs .nav-link.active {
        background: linear-gradient(135deg, #0077b6, #48cae4);
        color: white;
        box-shadow: 0 4px 15px rgba(0, 119, 182, 0.3);
    }
    .form-group {
        margin-bottom: 1.5rem;
    }
    .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.5rem;
        display: block;
    }
    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 0.75rem;
        padding: 0.75rem 1rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #fff;
    }
    .form-control:focus {
        border-color: #0077b6;
        box-shadow: 0 0 0 0.2rem rgba(0, 119, 182, 0.25);
        outline: none;
    }
    .form-control.is-invalid {
        border-color: #dc3545;
    }
    .invalid-feedback {
        color: #dc3545;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
    .btn-primary {
        background: linear-gradient(135deg, #0077b6, #48cae4);
        border: none;
        border-radius: 0.75rem;
        padding: 0.875rem 2rem;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        width: 100%;
        margin-top: 1rem;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 119, 182, 0.3);
    }
    .btn-secondary {
        background: #6c757d;
        border: none;
        border-radius: 0.75rem;
        padding: 0.875rem 2rem;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        width: 100%;
        margin-top: 1rem;
    }
    .btn-secondary:hover {
        background: #5a6268;
        transform: translateY(-2px);
    }
    .form-check {
        margin: 1rem 0;
    }
    .form-check-input:checked {
        background-color: #0077b6;
        border-color: #0077b6;
    }
    .alert {
        border-radius: 0.75rem;
        border: none;
        padding: 1rem;
        margin-bottom: 1.5rem;
    }
    .alert-success {
        background: #d4edda;
        color: #155724;
    }
    .alert-danger {
        background: #f8d7da;
        color: #721c24;
    }
    .role-selector {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .role-option {
        flex: 1;
        padding: 1rem;
        border: 2px solid #e9ecef;
        border-radius: 0.75rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: #fff;
    }
    .role-option:hover {
        border-color: #0077b6;
        background: #f8f9ff;
    }
    .role-option.selected {
        border-color: #0077b6;
        background: linear-gradient(135deg, #0077b6, #48cae4);
        color: white;
    }
    .role-option input[type="radio"] {
        display: none;
    }
    .role-option h5 {
        margin: 0 0 0.5rem 0;
        font-size: 1rem;
    }
    .role-option p {
        margin: 0;
        font-size: 0.875rem;
        opacity: 0.8;
    }
    @media (max-width: 768px) {
        .auth-card {
            margin: 10px;
            border-radius: 1rem;
        }
        .auth-header {
            padding: 1.5rem;
            border-radius: 1rem 1rem 0 0;
        }
        .auth-body {
            padding: 1.5rem;
        }
        .role-selector {
            flex-direction: column;
        }
        .nav-tabs .nav-link {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
    }
</style>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h2>Port Autonome de Lomé</h2>
            <p>Système de Gestion Portuaire</p>
        </div>
        
        <div class="auth-body">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <ul class="nav nav-tabs" id="authTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button" role="tab">
                        <i class="fas fa-sign-in-alt me-2"></i>Connexion
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register" type="button" role="tab">
                        <i class="fas fa-user-plus me-2"></i>Inscription
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="authTabsContent">
                <!-- Onglet Connexion -->
                <div class="tab-pane fade show active" id="login" role="tabpanel">
                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                        <div class="form-group">
                            <label for="login_email" class="form-label">Adresse e-mail</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="login_email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                        <div class="form-group">
                            <label for="login_password" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                   id="login_password" name="password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                        <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Se souvenir de moi</label>
                    </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                        </button>
                    </form>
                </div>

                <!-- Onglet Inscription -->
                <div class="tab-pane fade" id="register" role="tabpanel">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        
                        <!-- Sélection du rôle -->
                        <div class="form-group">
                            <label class="form-label">Type de compte</label>
                            <div class="role-selector">
                                <div class="role-option selected" onclick="selectRole('client')">
                                    <input type="radio" name="role" value="client" checked>
                                    <h5><i class="fas fa-truck me-2"></i>Client/Chauffeur</h5>
                                    <p>Accès aux demandes</p>
                                </div>
                                <div class="role-option" onclick="selectRole('admin')">
                                    <input type="radio" name="role" value="admin">
                                    <h5><i class="fas fa-user-shield me-2"></i>Administrateur</h5>
                                    <p>Gestion complète</p>
                                </div>
                            </div>
                            @error('role')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="register_name" class="form-label">Nom complet</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="register_name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="register_email" class="form-label">Adresse e-mail</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="register_email" name="email" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="register_phone" class="form-label">Numéro de téléphone</label>
                            <input type="tel" class="form-control @error('phone_number') is-invalid @enderror" 
                                   id="register_phone" name="phone_number" value="{{ old('phone_number') }}" required>
                            @error('phone_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="register_password" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                   id="register_password" name="password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="register_password_confirmation" class="form-label">Confirmer le mot de passe</label>
                            <input type="password" class="form-control" 
                                   id="register_password_confirmation" name="password_confirmation" required>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-user-plus me-2"></i>Créer mon compte
                        </button>
                </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function selectRole(role) {
    // Retirer la sélection de tous les rôles
    document.querySelectorAll('.role-option').forEach(option => {
        option.classList.remove('selected');
    });
    
    // Sélectionner le rôle cliqué
    event.currentTarget.classList.add('selected');
    
    // Mettre à jour le radio button
    document.querySelector(`input[value="${role}"]`).checked = true;
}

// Initialiser les onglets Bootstrap
document.addEventListener('DOMContentLoaded', function() {
    var triggerTabList = [].slice.call(document.querySelectorAll('#authTabs button'))
    triggerTabList.forEach(function (triggerEl) {
        var tabTrigger = new bootstrap.Tab(triggerEl)
        triggerEl.addEventListener('click', function (event) {
            event.preventDefault()
            tabTrigger.show()
        })
    })
});
</script>
@endsection
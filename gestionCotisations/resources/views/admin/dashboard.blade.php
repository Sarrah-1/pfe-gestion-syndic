@section('content')
<div class="dashboard-section active" id="dashboard-section">
    <div class="welcome-message">
        <h2>Bienvenue dans votre espace administrateur</h2>
        <p>Supervisez l'ensemble du système de gestion des immeubles et des copropriétés.</p>
    </div>

    <div class="data-section">
        <h2>Statistiques Globales</h2>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Utilisateurs</h3>
                <div class="value">{{ $userCount }}</div>
            </div>
            <div class="stat-card">
                <h3>Immeubles</h3>
                <div class="value">{{ $immeubleCount }}</div>
            </div>
            <div class="stat-card">
                <h3>Cotisations Mensuelles</h3>
                <div class="value">{{ number_format($cotisationsMensuelles, 0, ',', ' ') }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
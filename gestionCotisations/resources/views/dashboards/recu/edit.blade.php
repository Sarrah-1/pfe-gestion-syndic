<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Reçu - Système de Gestion Copropriété</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2980b9;
            --success-color: #2ecc71;
            --danger-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
            --border-color: #dfe6e9;
            --shadow-color: rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8fafc;
            color: var(--dark-color);
            line-height: 1.6;
            padding: 0;
            margin: 0;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px var(--shadow-color);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .card-header {
            background-color: var(--primary-color);
            color: white;
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .card-header h1 {
            font-size: 1.8rem;
            font-weight: 600;
            margin: 0;
        }

        .card-body {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-color);
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }

        .form-control[readonly] {
            background-color: #f5f7fa;
            color: #64748b;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px var(--shadow-color);
        }

        .btn-block {
            display: block;
            width: 100%;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 6px;
        }

        .alert-danger {
            background-color: #fee2e2;
            color: #b91c1c;
            border-left: 4px solid #ef4444;
        }

        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }

        .form-col {
            flex: 1;
            padding: 0 10px;
            min-width: 250px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 15px;
            }
            
            .card-body {
                padding: 20px;
            }
            
            .form-row {
                flex-direction: column;
            }
            
            .form-col {
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1>Modifier Reçu </h1>
            </div>
            
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul style="margin-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('recus.update', $recu->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="immeuble">Immeuble</label>
                                <select class="form-control" name="immeuble" id="immeuble" required>
                                    <option value="">Sélectionner un immeuble</option>
                                    @foreach($immeubles as $immeuble)
                                        <option value="{{ $immeuble->id }}" {{ $immeuble->id == $recu->appartement->immeuble_id ? 'selected' : '' }}>
                                            {{ $immeuble->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-col">
                            <div class="form-group">
                                <label for="appartement">Appartement</label>
                                <select class="form-control" name="appartement_id" id="appartement" required>
                                    <option value="">Sélectionner un appartement</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="coproprietaire">Copropriétaire</label>
                                <input type="text" class="form-control" id="coproprietaire" value="{{ $recu->coproprietaire->name ?? '' }}" readonly>
                                <input type="hidden" name="coproprietaire_id" id="coproprietaire_id" value="{{ $recu->coproprietaire_id }}">
                            </div>
                        </div>
                        
                        <div class="form-col">
                            <div class="form-group">
                                <label for="versement_montant">Montant du versement</label>
                                <input type="text" class="form-control" name="versement_montant" id="versement_montant" value="{{ old('versement_montant', $recu->versement->montant) }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="charge_collect">Chargé de collecte</label>
                                <input type="text" class="form-control" name="charge_collect" id="charge_collect" value="{{ old('charge_collect', $recu->chargeCollect->username) }}">
                            </div>
                        </div>
                        
                        <div class="form-col">
                            <div class="form-group">
                                <label for="mode_paiement">Mode de paiement</label>
                                <input type="text" class="form-control" name="mode_paiement" id="mode_paiement" value="{{ old('mode_paiement', $recu->mode_paiement) }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="date_recu">Date du reçu</label>
                        <input type="date" class="form-control" name="date_recu" id="date_recu" value="{{ old('date_recu', \Carbon\Carbon::parse($recu->date_recu)->format('Y-m-d')) }}">
                    </div>

                    <input type="hidden" name="versement_id" id="versement_id" value="{{ old('versement_id', $recu->versement_id) }}">

                    <div class="form-group" style="margin-top: 30px;">
                        <button type="submit" class="btn btn-primary btn-block" >
                            Enregistrer les modifications
                        </button> <br>
                        <button type="button" class="btn btn-secondary btn-block" onclick="window.history.back();">
                         Retour
                        </button>

                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const immeubleSelect = document.getElementById('immeuble');
        const appartementSelect = document.getElementById('appartement');
        const coproprietaireInput = document.getElementById('coproprietaire');
        const coproprietaireIdInput = document.getElementById('coproprietaire_id');

        let appartementData = [];

        function loadAppartements(immeubleId, selectedAppartementId = null) {
            fetch(`/immeuble/appartement/${immeubleId}`)
                .then(response => response.json())
                .then(data => {
                    appartementData = data;
                    appartementSelect.innerHTML = '<option value="">Sélectionner un appartement</option>';

                    data.forEach(appartement => {
                        const option = document.createElement('option');
                        option.value = appartement.id;
                        option.textContent = `Appartement ${appartement.num_appartement}`;

                        if (appartement.id === selectedAppartementId) {
                            option.selected = true;
                            coproprietaireInput.value = appartement.coproprietaire?.name || '';
                            coproprietaireIdInput.value = appartement.coproprietaire?.id || '';
                        }

                        appartementSelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Erreur AJAX:', error);
                    alert('Impossible de charger les appartements pour cet immeuble.');
                });
        }

        immeubleSelect.addEventListener('change', function () {
            const immeubleId = parseInt(this.value);
            coproprietaireInput.value = '';
            coproprietaireIdInput.value = '';
            appartementSelect.innerHTML = '<option value="">Sélectionner un appartement</option>';

            if (immeubleId) {
                loadAppartements(immeubleId);
            }
        });

        appartementSelect.addEventListener('change', function () {
            const selectedId = parseInt(this.value);
            const selectedAppartement = appartementData.find(app => app.id === selectedId);

            if (selectedAppartement && selectedAppartement.coproprietaire) {
                coproprietaireInput.value = selectedAppartement.coproprietaire.name;
                coproprietaireIdInput.value = selectedAppartement.coproprietaire.id;
            } else {
                coproprietaireInput.value = '';
                coproprietaireIdInput.value = '';
            }
        });

        // Précharger appartements si immeuble déjà sélectionné
        const initialImmeubleId = parseInt(immeubleSelect.value);
        const initialAppartementId = parseInt({{ $recu->appartement_id }});

        if (initialImmeubleId) {
            loadAppartements(initialImmeubleId, initialAppartementId);
        }
    });

    document.querySelector('form').addEventListener('submit', function(event) {
    if (!confirm("Êtes-vous sûr de vouloir enregistrer les modifications ?")) {
        event.preventDefault(); // إلغاء الإرسال إذا اختار المستخدم "إلغاء"
    }
});
    </script>
</body>
</html>
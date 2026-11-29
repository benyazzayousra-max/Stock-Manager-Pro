@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h1 class="page-title mb-1">Tableau des Produits</h1>
        <div class="small-muted">Gestion professionnelle du stock de l’entreprise</div>
    </div>
    <a href="/produits/create" class="btn btn-success btn-custom">
        <i class="bi bi-plus-circle me-1"></i>Ajouter un produit
    </a>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stats-card bg-stat-1">
            <div class="icon-circle"><i class="bi bi-box"></i></div>
            <h6>Total Produits</h6>
            <h2>{{ $produits->count() }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card bg-stat-2">
            <div class="icon-circle"><i class="bi bi-layers"></i></div>
            <h6>Quantité Totale</h6>
            <h2>{{ $produits->sum('quantite') }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card bg-stat-3">
            <div class="icon-circle"><i class="bi bi-exclamation-triangle"></i></div>
            <h6>Stock Faible</h6>
            <h2>{{ $produits->filter(fn($p) => $p->quantite <= $p->seuil_alerte)->count() }}</h2>
        </div>
    </div>
</div>

<div class="card card-custom mb-4">
    <div class="card-body p-4">
        <form method="GET" action="/produits" class="row g-3 align-items-center">
            <div class="col-md-8">
                <input type="text" name="search" class="form-control search-box" placeholder="Rechercher par nom ou référence..." value="{{ $search ?? '' }}">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-custom">
                    <i class="bi bi-search me-1"></i>Rechercher
                </button>
                <a href="/produits" class="btn btn-outline-light btn-custom">
                    <i class="bi bi-arrow-clockwise me-1"></i>Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card card-custom">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Référence</th>
                        <th>Prix Achat</th>
                        <th>Prix Vente</th>
                        <th>Quantité</th>
                        <th>Seuil</th>
                        <th>État</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produits as $p)
                        <tr>
                            <td class="fw-semibold">{{ $p->nom_produit }}</td>
                            <td>{{ $p->reference }}</td>
                            <td>{{ number_format($p->prix_achat, 2) }} DH</td>
                            <td>{{ number_format($p->prix_vente, 2) }} DH</td>
                            <td>{{ $p->quantite }}</td>
                            <td>{{ $p->seuil_alerte }}</td>
                            <td>
                                @if($p->quantite <= $p->seuil_alerte)
                                    <span class="badge-stock-low">Stock faible</span>
                                @else
                                    <span class="badge-stock-ok">Disponible</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('produits.edit', $p->id) }}" class="btn btn-primary btn-sm action-btn">
                                        <i class="bi bi-pencil-square me-1"></i>Modifier
                                    </a>

                                    <form action="{{ route('produits.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Supprimer ce produit ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm action-btn">
                                            <i class="bi bi-trash me-1"></i>Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">Aucun produit trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
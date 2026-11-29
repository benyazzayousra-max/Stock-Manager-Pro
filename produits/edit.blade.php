@extends('layouts.app')

@section('content')
<div class="mb-4 text-center">
    <h1 class="page-title">Modifier un produit</h1>
    <div class="small-muted">Mettez à jour les informations du produit</div>
</div>

<div class="card card-custom form-card">
    <div class="card-body p-4">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('produits.update', $produit->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nom du produit</label>
                <input type="text" name="nom_produit" class="form-control" value="{{ old('nom_produit', $produit->nom_produit) }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Référence</label>
                <input type="text" name="reference" class="form-control" value="{{ old('reference', $produit->reference) }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Prix achat</label>
                <input type="number" step="0.01" name="prix_achat" class="form-control" value="{{ old('prix_achat', $produit->prix_achat) }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Prix vente</label>
                <input type="number" step="0.01" name="prix_vente" class="form-control" value="{{ old('prix_vente', $produit->prix_vente) }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Quantité</label>
                <input type="number" name="quantite" class="form-control" value="{{ old('quantite', $produit->quantite) }}">
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Seuil d’alerte</label>
                <input type="number" name="seuil_alerte" class="form-control" value="{{ old('seuil_alerte', $produit->seuil_alerte) }}">
            </div>

            <div class="d-flex justify-content-between">
                <a href="/produits" class="btn btn-outline-secondary btn-custom">Retour</a>
                <button type="submit" class="btn btn-primary btn-custom">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>
@endsection
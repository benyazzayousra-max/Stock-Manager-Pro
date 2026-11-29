<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des produits</title>
</head>
<body>
    <h1>Liste des produits</h1>

    <a href="/produits/create">Ajouter un produit</a>

    @forelse($produits as $p)
        <p>{{ $p->nom_produit }} - {{ $p->quantite }}</p>
    @empty
        <p>Aucun produit trouvé.</p>
    @endforelse
</body>
</html>
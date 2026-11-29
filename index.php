<?php
require_once 'config.php';

$sql = "SELECT produits.*, categories.nom_categorie, fournisseurs.nom_fournisseur
        FROM produits
        LEFT JOIN categories ON produits.categorie_id = categories.id
        LEFT JOIN fournisseurs ON produits.fournisseur_id = fournisseurs.id
        ORDER BY produits.id DESC";
$stmt = $pdo->query($sql);
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion de Stock</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Application de Gestion de Stock</h1>

    <a href="ajouter_produit.php" class="btn">+ Ajouter un produit</a>

    <div class="card">
        <h2>Liste des produits</h2>

        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Référence</th>
                    <th>Prix Achat</th>
                    <th>Prix Vente</th>
                    <th>Quantité</th>
                    <th>Seuil</th>
                    <th>Catégorie</th>
                    <th>Fournisseur</th>
                    <th>État</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($produits) > 0): ?>
                    <?php foreach($produits as $produit): ?>
                        <tr>
                            <td><?= htmlspecialchars($produit['nom_produit']) ?></td>
                            <td><?= htmlspecialchars($produit['reference_produit']) ?></td>
                            <td><?= htmlspecialchars($produit['prix_achat']) ?></td>
                            <td><?= htmlspecialchars($produit['prix_vente']) ?></td>
                            <td><?= htmlspecialchars($produit['quantite']) ?></td>
                            <td><?= htmlspecialchars($produit['seuil_alerte']) ?></td>
                            <td><?= htmlspecialchars($produit['nom_categorie'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($produit['nom_fournisseur'] ?? '-') ?></td>
                            <td>
                                <?php if($produit['quantite'] <= $produit['seuil_alerte']): ?>
                                    <span style="color:red;font-weight:bold;">Stock faible</span>
                                <?php else: ?>
                                    <span style="color:green;font-weight:bold;">Disponible</span>
                                <?php endif; ?>
                            </td>
                            <td class="actions">
                                <a href="modifier_produit.php?id=<?= $produit['id'] ?>">Modifier</a>
                                <a href="supprimer_produit.php?id=<?= $produit['id'] ?>" onclick="return confirmerSuppression()">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10">Aucun produit trouvé.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>
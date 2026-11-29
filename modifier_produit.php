<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    die("ID produit manquant.");
}

$id = $_GET['id'];

$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
$fournisseurs = $pdo->query("SELECT * FROM fournisseurs")->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit) {
    die("Produit introuvable.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom_produit = $_POST['nom_produit'];
    $reference_produit = $_POST['reference_produit'];
    $prix_achat = $_POST['prix_achat'];
    $prix_vente = $_POST['prix_vente'];
    $quantite = $_POST['quantite'];
    $seuil_alerte = $_POST['seuil_alerte'];
    $categorie_id = !empty($_POST['categorie_id']) ? $_POST['categorie_id'] : null;
    $fournisseur_id = !empty($_POST['fournisseur_id']) ? $_POST['fournisseur_id'] : null;

    $sql = "UPDATE produits 
            SET nom_produit = ?, reference_produit = ?, prix_achat = ?, prix_vente = ?, quantite = ?, seuil_alerte = ?, categorie_id = ?, fournisseur_id = ?
            WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $nom_produit,
        $reference_produit,
        $prix_achat,
        $prix_vente,
        $quantite,
        $seuil_alerte,
        $categorie_id,
        $fournisseur_id,
        $id
    ]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Produit</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h2>Modifier un produit</h2>

        <form method="POST">
            <label>Nom du produit</label>
            <input type="text" name="nom_produit" value="<?= htmlspecialchars($produit['nom_produit']) ?>" required>

            <label>Référence</label>
            <input type="text" name="reference_produit" value="<?= htmlspecialchars($produit['reference_produit']) ?>" required>

            <label>Prix achat</label>
            <input type="number" step="0.01" name="prix_achat" value="<?= $produit['prix_achat'] ?>" required>

            <label>Prix vente</label>
            <input type="number" step="0.01" name="prix_vente" value="<?= $produit['prix_vente'] ?>" required>

            <label>Quantité</label>
            <input type="number" name="quantite" value="<?= $produit['quantite'] ?>" required>

            <label>Seuil alerte</label>
            <input type="number" name="seuil_alerte" value="<?= $produit['seuil_alerte'] ?>" required>

            <label>Catégorie</label>
            <select name="categorie_id">
                <option value="">-- Choisir --</option>
                <?php foreach($categories as $categorie): ?>
                    <option value="<?= $categorie['id'] ?>" <?= ($produit['categorie_id'] == $categorie['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($categorie['nom_categorie']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Fournisseur</label>
            <select name="fournisseur_id">
                <option value="">-- Choisir --</option>
                <?php foreach($fournisseurs as $fournisseur): ?>
                    <option value="<?= $fournisseur['id'] ?>" <?= ($produit['fournisseur_id'] == $fournisseur['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($fournisseur['nom_fournisseur']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Mettre à jour</button>
        </form>
    </div>
</div>
</body>
</html>
<?php
/**
 * admin/produit-form.php — ajouter OU modifier un produit
 * -----------------------------------------------------------
 * Sans ?id= dans l'URL : mode "ajout"
 * Avec ?id=X : mode "modification" du produit n°X
 * -----------------------------------------------------------
 */

require '../config/database.php';
require 'includes/verif-connexion.php';

$categories = $pdo->query('SELECT * FROM categories ORDER BY nom ASC')->fetchAll();

$produitId    = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$modeEdition  = $produitId > 0;

$produit = [
    'nom' => '', 'categorie_id' => '', 'description' => '',
    'ingredients' => '', 'prix' => '', 'stock' => 0, 'badge' => '', 'image' => null,
];

if ($modeEdition) {
    $stmt = $pdo->prepare('SELECT * FROM produits WHERE id = ?');
    $stmt->execute([$produitId]);
    $produitExistant = $stmt->fetch();

    if (!$produitExistant) {
        header('Location: produits.php');
        exit;
    }
    $produit = $produitExistant;
}

$erreurs = [];
$nomFichierImage = $produit['image']; // on garde l'image existante par défaut

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierTokenCSRF()) {
        die('Requête invalide, merci de recharger la page et réessayer.');
    }

    $produit['nom']          = trim($_POST['nom'] ?? '');
    $produit['categorie_id'] = (int)($_POST['categorie_id'] ?? 0);
    $produit['description']  = trim($_POST['description'] ?? '');
    $produit['ingredients']  = trim($_POST['ingredients'] ?? '');
    $produit['prix']         = $_POST['prix'] ?? '';
    $produit['stock']        = $_POST['stock'] ?? '';
    $produit['badge']        = trim($_POST['badge'] ?? '');

    $dossierUploads = __DIR__ . '/../uploads/produits/';

    // 1) Suppression de la photo actuelle, si demandée
    if (!empty($_POST['supprimer_image']) && !empty($nomFichierImage)) {
        $ancienFichier = $dossierUploads . $nomFichierImage;
        if (file_exists($ancienFichier)) {
            unlink($ancienFichier);
        }
        $nomFichierImage = null;
    }

    // 2) Upload d'une nouvelle photo, si un fichier a été choisi
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $extensionsAutorisees = ['jpg', 'jpeg', 'png', 'webp'];
        $tailleMaxOctets      = 2 * 1024 * 1024; // 2 Mo
        $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $extensionsAutorisees, true)) {
            $erreurs[] = 'Format de photo non autorisé (JPG, PNG ou WebP uniquement).';
        } elseif ($_FILES['image']['size'] > $tailleMaxOctets) {
            $erreurs[] = 'La photo dépasse la taille maximale de 2 Mo.';
        } else {
            // Nom de fichier unique : deux produits ne peuvent jamais s'écraser
            $nouveauNom = uniqid('produit_', true) . '.' . $extension;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $dossierUploads . $nouveauNom)) {
                // On supprime l'ancienne photo remplacée, si elle existe
                if (!empty($nomFichierImage) && file_exists($dossierUploads . $nomFichierImage)) {
                    unlink($dossierUploads . $nomFichierImage);
                }
                $nomFichierImage = $nouveauNom;
            } else {
                $erreurs[] = "L'envoi de la photo a échoué, merci de réessayer.";
            }
        }
    }

    if ($produit['nom'] === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if ($produit['categorie_id'] <= 0) {
        $erreurs[] = 'Choisis une catégorie.';
    }
    if (!is_numeric($produit['prix']) || (float)$produit['prix'] < 0) {
        $erreurs[] = 'Le prix doit être un nombre positif.';
    }
    if (!is_numeric($produit['stock']) || (int)$produit['stock'] < 0) {
        $erreurs[] = 'Le stock doit être un nombre entier positif.';
    }

    if (empty($erreurs)) {
        // On génère un "slug" (version url du nom) automatiquement.
        // Ex: "Sérum Vitamine C" -> "s-rum-vitamine-c"
        $slug = strtolower(trim((string)preg_replace('/[^a-zA-Z0-9]+/', '-', $produit['nom']), '-'));
        $badge = $produit['badge'] !== '' ? $produit['badge'] : null;

        try {
            if ($modeEdition) {
                $stmt = $pdo->prepare(
                    'UPDATE produits
                     SET nom = ?, slug = ?, categorie_id = ?, description = ?, ingredients = ?, prix = ?, stock = ?, badge = ?, image = ?
                     WHERE id = ?'
                );
                $stmt->execute([
                    $produit['nom'], $slug, $produit['categorie_id'], $produit['description'],
                    $produit['ingredients'], $produit['prix'], $produit['stock'], $badge, $nomFichierImage, $produitId,
                ]);
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO produits (nom, slug, categorie_id, description, ingredients, prix, stock, badge, image)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([
                    $produit['nom'], $slug, $produit['categorie_id'], $produit['description'],
                    $produit['ingredients'], $produit['prix'], $produit['stock'], $badge, $nomFichierImage,
                ]);
            }

            header('Location: produits.php');
            exit;
        } catch (PDOException $e) {
            // Cas le plus probable : un produit avec un nom très proche existe déjà (slug en double)
            $erreurs[] = 'Un produit avec un nom très similaire existe déjà.';
        }
    }
}

$pageTitle = ($modeEdition ? 'Modifier' : 'Ajouter') . ' un produit — Admin Matine';
include 'includes/admin-header.php';
?>

      <h1><?= $modeEdition ? 'Modifier le produit' : 'Ajouter un produit' ?></h1>

      <?php if (!empty($erreurs)): ?>
        <div class="admin-banner admin-banner-error">
          <ul>
            <?php foreach ($erreurs as $erreur): ?>
              <li><?= htmlspecialchars($erreur) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" action="" enctype="multipart/form-data" class="admin-form">
        <?= champCSRF() ?>
        <label for="nom">Nom du produit</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($produit['nom']) ?>" required>

        <label for="categorie_id">Catégorie</label>
        <select id="categorie_id" name="categorie_id" required>
          <option value="">— Choisir —</option>
          <?php foreach ($categories as $categorie): ?>
            <option value="<?= (int)$categorie['id'] ?>" <?= (int)$produit['categorie_id'] === (int)$categorie['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($categorie['nom']) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"><?= htmlspecialchars($produit['description']) ?></textarea>

        <label for="ingredients">Ingrédients (INCI)</label>
        <textarea id="ingredients" name="ingredients" rows="3"><?= htmlspecialchars($produit['ingredients']) ?></textarea>

        <div class="admin-form-row">
          <div>
            <label for="prix">Prix (DA)</label>
            <input type="number" id="prix" name="prix" step="0.01" min="0" value="<?= htmlspecialchars((string)$produit['prix']) ?>" required>
          </div>
          <div>
            <label for="stock">Stock</label>
            <input type="number" id="stock" name="stock" min="0" value="<?= htmlspecialchars((string)$produit['stock']) ?>" required>
          </div>
        </div>

        <label for="badge">Badge (optionnel)</label>
        <input type="text" id="badge" name="badge" placeholder="Ex : Bestseller, Nouveau, Bio" value="<?= htmlspecialchars($produit['badge'] ?? '') ?>">

        <label for="image">Photo du produit</label>
        <?php $imageActuelle = cheminImageProduit($produit, '../'); ?>
        <?php if ($imageActuelle): ?>
          <div class="admin-current-image">
            <img src="<?= htmlspecialchars($imageActuelle) ?>" alt="Photo actuelle de <?= htmlspecialchars($produit['nom']) ?>">
            <label class="admin-checkbox">
              <input type="checkbox" name="supprimer_image" value="1"> Supprimer cette photo
            </label>
          </div>
        <?php endif; ?>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
        <p class="admin-help-text">JPG, PNG ou WebP — 2 Mo maximum. Sans photo, le flacon générique s'affiche à la place.</p>

        <button type="submit" class="btn btn-primary">
          <?= $modeEdition ? 'Enregistrer les modifications' : 'Créer le produit' ?>
        </button>
      </form>

<?php include 'includes/admin-footer.php'; ?>

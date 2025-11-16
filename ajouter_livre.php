<?php
require_once 'config.php';

$message = '';
$error = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = trim($_POST['titre']);
    $auteur = trim($_POST['auteur']);
    $description = trim($_POST['description']);
    $maison_edition = trim($_POST['maison_edition']);
    $nombre_exemplaire = intval($_POST['nombre_exemplaire']);
    
    // Validation
    if (empty($titre) || empty($auteur) || empty($maison_edition)) {
        $error = 'Veuillez remplir tous les champs obligatoires.';
    } else {
        // Gestion de l'upload de l'image
        $image_path = NULL;
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $max_size = 5 * 1024 * 1024; // 5 MB
            
            if (!in_array($_FILES['image']['type'], $allowed_types)) {
                $error = 'Type de fichier non autorisé. Utilisez JPG, PNG ou GIF.';
            } elseif ($_FILES['image']['size'] > $max_size) {
                $error = 'Le fichier est trop volumineux (max 5 MB).';
            } else {
                // Créer le dossier images s'il n'existe pas
                if (!file_exists('images')) {
                    mkdir('images', 0777, true);
                }
                
                // Générer un nom unique pour l'image
                $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = uniqid('livre_') . '.' . $extension;
                $image_path = 'images/' . $filename;
                
                if (!move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {
                    $error = 'Erreur lors de l\'upload de l\'image.';
                    $image_path = NULL;
                }
            }
        }
        
        // Insérer le livre dans la base de données si pas d'erreur
        if (empty($error)) {
            $sql = "INSERT INTO livres (titre, auteur, description, maison_edition, nombre_exemplaire, image) 
                    VALUES (:titre, :auteur, :description, :maison_edition, :nombre_exemplaire, :image)";
            $stmt = $pdo->prepare($sql);
            
            if ($stmt->execute([
                'titre' => $titre,
                'auteur' => $auteur,
                'description' => $description,
                'maison_edition' => $maison_edition,
                'nombre_exemplaire' => $nombre_exemplaire,
                'image' => $image_path
            ])) {
                $message = 'Le livre a été ajouté avec succès !';
                // Réinitialiser le formulaire
                $_POST = array();
            } else {
                $error = 'Une erreur est survenue lors de l\'ajout du livre.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="style.css">
   <style>
       .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        </style>
    <title>Ajouter un Livre - Bibliothèque</title>
</head>
<body>
    <div class="container">
        <header>
            <h1>➕ Ajouter un Livre</h1>
            <p>Enrichissez la collection de la bibliothèque</p>
        </header>
        
        <nav>
            <a href="index.php">Accueil</a>
            <a href="results.php">Rechercher</a>
            <a href="wishlist.php">Ma Liste de Lecture</a>
            <a href="ajouter_livre.php" class="active">Ajouter un Livre</a>
        </nav>
        
        <div class="content">
            <?php if ($message): ?>
                <div class="alert alert-success">✓ <?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error">✗ <?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data" id="bookForm">
                <div class="form-group">
                    <label for="titre">Titre du livre <span class="required">*</span></label>
                    <input 
                        type="text" 
                        id="titre" 
                        name="titre" 
                        placeholder="Ex: Le Petit Prince"
                        value="<?php echo isset($_POST['titre']) ? htmlspecialchars($_POST['titre']) : ''; ?>"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="auteur">Auteur <span class="required">*</span></label>
                    <input 
                        type="text" 
                        id="auteur" 
                        name="auteur" 
                        placeholder="Ex: Antoine de Saint-Exupéry"
                        value="<?php echo isset($_POST['auteur']) ? htmlspecialchars($_POST['auteur']) : ''; ?>"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="maison_edition">Maison d'édition <span class="required">*</span></label>
                    <input 
                        type="text" 
                        id="maison_edition" 
                        name="maison_edition" 
                        placeholder="Ex: Gallimard"
                        value="<?php echo isset($_POST['maison_edition']) ? htmlspecialchars($_POST['maison_edition']) : ''; ?>"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="nombre_exemplaire">Nombre d'exemplaires <span class="required">*</span></label>
                    <input 
                        type="number" 
                        id="nombre_exemplaire" 
                        name="nombre_exemplaire" 
                        min="0" 
                        value="<?php echo isset($_POST['nombre_exemplaire']) ? htmlspecialchars($_POST['nombre_exemplaire']) : '1'; ?>"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea 
                        id="description" 
                        name="description" 
                        placeholder="Décrivez brièvement le livre..."
                    ><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="image">Image de couverture</label>
                    <input 
                        type="file" 
                        id="image" 
                        name="image" 
                        accept="image/*"
                        onchange="previewImage(this)"
                    >
                    <div class="file-info">
                        📷 Formats acceptés : JPG, PNG, GIF (Max 5 MB)
                    </div>
                    <div class="preview-container" id="imagePreview"></div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        ✓ Ajouter le livre
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        ✗ Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            preview.innerHTML = '';
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    preview.appendChild(img);
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
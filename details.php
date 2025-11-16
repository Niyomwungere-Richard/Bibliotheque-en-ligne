<?php
require_once 'config.php';

$message = '';
$error = '';

// Récupérer l'ID du livre
$livre_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($livre_id == 0) {
    header('Location: index.php');
    exit;
}

// Récupérer les informations du livre
$sql = "SELECT * FROM livres WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $livre_id]);
$livre = $stmt->fetch();

if (!$livre) {
    header('Location: index.php');
    exit;
}

// Vérifier si le livre est déjà dans la liste de lecture
$sql_check = "SELECT * FROM liste_lecture WHERE id_livre = :livre_id AND id_lecteur = :lecteur_id";
$stmt_check = $pdo->prepare($sql_check);
$stmt_check->execute([
    'livre_id' => $livre_id,
    'lecteur_id' => $_SESSION['lecteur_id']
]);
$deja_dans_liste = $stmt_check->fetch();

// Traitement de l'ajout à la liste de lecture
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'ajouter') {
        if ($deja_dans_liste) {
            $error = 'Ce livre est déjà dans votre liste de lecture.';
        } elseif ($livre['nombre_exemplaire'] == 0) {
            $error = 'Désolé, ce livre n\'est plus disponible.';
        } else {
            // Ajouter à la liste de lecture
            $date_emprunt = date('Y-m-d');
            $date_retour = date('Y-m-d', strtotime('+14 days'));
            
            $sql_insert = "INSERT INTO liste_lecture (id_livre, id_lecteur, date_emprunt, date_retour) 
                          VALUES (:livre_id, :lecteur_id, :date_emprunt, :date_retour)";
            $stmt_insert = $pdo->prepare($sql_insert);
            
            if ($stmt_insert->execute([
                'livre_id' => $livre_id,
                'lecteur_id' => $_SESSION['lecteur_id'],
                'date_emprunt' => $date_emprunt,
                'date_retour' => $date_retour
            ])) {
                // Diminuer le nombre d'exemplaires
                $sql_update = "UPDATE livres SET nombre_exemplaire = nombre_exemplaire - 1 WHERE id = :id";
                $stmt_update = $pdo->prepare($sql_update);
                $stmt_update->execute(['id' => $livre_id]);
                
                $message = 'Le livre a été ajouté à votre liste de lecture avec succès !';
                
                // Recharger les infos du livre
                $stmt->execute(['id' => $livre_id]);
                $livre = $stmt->fetch();
                $deja_dans_liste = true;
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
    <title><?php echo htmlspecialchars($livre['titre']); ?> - Bibliothèque</title>
   
</head>
<body>
    <div class="container">
        <header>
            <h1>📖 Détails du Livre</h1>
        </header>
        
        <nav>
            <a href="index.php">Accueil</a>
            <a href="results.php">Rechercher</a>
            <a href="wishlist.php">Ma Liste de Lecture</a>
            <a href="ajouter_livre.php">Ajouter un Livre</a>
        </nav>
        
        <div class="content">
            <?php if ($message): ?>
                <div class="alert alert-success">✓ <?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error">✗ <?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="book-details">
                <div class="book-cover-container">
                    <?php if ($livre['image'] && file_exists($livre['image'])): ?>
                        <img src="<?php echo htmlspecialchars($livre['image']); ?>" 
                             alt="<?php echo htmlspecialchars($livre['titre']); ?>" 
                             class="book-cover">
                    <?php else: ?>
                        <div class="book-cover placeholder">📚</div>
                    <?php endif; ?>
                </div>
                
                <div class="book-info">
                    <h2><?php echo htmlspecialchars($livre['titre']); ?></h2>
                    
                    <div class="info-row">
                        <span class="label">✍️ Auteur :</span>
                        <span class="value"><?php echo htmlspecialchars($livre['auteur']); ?></span>
                    </div>
                    
                    <div class="info-row">
                        <span class="label">🏢 Maison d'édition :</span>
                        <span class="value"><?php echo htmlspecialchars($livre['maison_edition']); ?></span>
                    </div>
                    
                    <div class="info-row">
                        <span class="label">📦 Disponibilité :</span>
                        <?php 
                        $stock_class = '';
                        $stock_text = '';
                        if ($livre['nombre_exemplaire'] == 0) {
                            $stock_class = 'out';
                            $stock_text = 'Indisponible';
                        } elseif ($livre['nombre_exemplaire'] <= 2) {
                            $stock_class = 'low';
                            $stock_text = $livre['nombre_exemplaire'] . ' exemplaire(s)';
                        } else {
                            $stock_class = 'available';
                            $stock_text = $livre['nombre_exemplaire'] . ' exemplaires';
                        }
                        ?>
                        <span class="stock-badge <?php echo $stock_class; ?>">
                            <?php echo $stock_text; ?>
                        </span>
                    </div>
                    
                    <div class="actions">
                        <?php if ($deja_dans_liste): ?>
                            <button class="btn btn-success" disabled>
                                ✓ Déjà dans votre liste
                            </button>
                            <a href="wishlist.php" class="btn btn-secondary">
                                Voir ma liste
                            </a>
                        <?php else: ?>
                            <form method="POST" style="display: inline-block;">
                                <input type="hidden" name="action" value="ajouter">
                                <button 
                                    type="submit" 
                                    class="btn btn-primary"
                                    <?php echo ($livre['nombre_exemplaire'] == 0) ? 'disabled' : ''; ?>
                                >
                                    <?php echo ($livre['nombre_exemplaire'] == 0) ? 
                                        '✗ Indisponible' : '+ Ajouter à ma liste'; ?>
                                </button>
                            </form>
                        <?php endif; ?>
                        
                        <a href="results.php" class="btn btn-secondary">
                            ← Retour à la recherche
                        </a>
                    </div>
                    
                    <?php if ($livre['description']): ?>
                        <div class="description-section">
                            <h3>📝 Description</h3>
                            <p><?php echo nl2br(htmlspecialchars($livre['description'])); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
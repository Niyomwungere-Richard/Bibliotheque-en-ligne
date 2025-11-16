<?php
require_once 'config.php';

$message = '';
$error = '';

// Traitement de la suppression
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'retirer') {
    $liste_id = intval($_POST['liste_id']);
    $livre_id = intval($_POST['livre_id']);
    
    // Supprimer de la liste de lecture
    $sql_delete = "DELETE FROM liste_lecture WHERE id = :liste_id AND id_lecteur = :lecteur_id";
    $stmt_delete = $pdo->prepare($sql_delete);
    
    if ($stmt_delete->execute(['liste_id' => $liste_id, 'lecteur_id' => $_SESSION['lecteur_id']])) {
        // Augmenter le nombre d'exemplaires
        $sql_update = "UPDATE livres SET nombre_exemplaire = nombre_exemplaire + 1 WHERE id = :id";
        $stmt_update = $pdo->prepare($sql_update);
        $stmt_update->execute(['id' => $livre_id]);
        
        $message = 'Le livre a été retiré de votre liste de lecture.';
    } else {
        $error = 'Une erreur est survenue lors de la suppression.';
    }
}

// Récupérer la liste de lecture de l'utilisateur
$sql = "SELECT ll.*, l.titre, l.auteur, l.maison_edition, l.description 
        FROM liste_lecture ll
        INNER JOIN livres l ON ll.id_livre = l.id
        WHERE ll.id_lecteur = :lecteur_id
        ORDER BY ll.date_emprunt DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute(['lecteur_id' => $_SESSION['lecteur_id']]);
$liste_lecture = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Ma Liste de Lecture - Bibliothèque</title>
</head>
<body>
    <div class="container">
        <header>
            <h1>📚 Ma Liste de Lecture</h1>
            <p>Gérez vos emprunts et suivez vos lectures</p>
        </header>
        
        <nav>
            <a href="index.php">Accueil</a>
            <a href="results.php">Rechercher</a>
            <a href="wishlist.php" class="active">Ma Liste de Lecture</a>
        </nav>
        
        <div class="content">
            <?php if ($message): ?>
                <div class="alert alert-success">✓ <?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error">✗ <?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if (count($liste_lecture) > 0): ?>
                <div class="stats">
                    <div class="stat-card">
                        <div class="number"><?php echo count($liste_lecture); ?></div>
                        <div class="label">Livre(s) emprunté(s)</div>
                    </div>
                    
                    <?php
                    $en_retard = 0;
                    $date_aujourd_hui = date('Y-m-d');
                    foreach ($liste_lecture as $item) {
                        if ($item['date_retour'] < $date_aujourd_hui) {
                            $en_retard++;
                        }
                    }
                    ?>
                    
                    <div class="stat-card">
                        <div class="number"><?php echo $en_retard; ?></div>
                        <div class="label">En retard</div>
                    </div>
                </div>
                
                <div class="books-list">
                    <?php foreach ($liste_lecture as $item): ?>
                        <?php
                        $date_retour = strtotime($item['date_retour']);
                        $date_today = strtotime(date('Y-m-d'));
                        $en_retard = $date_retour < $date_today;
                        ?>
                        
                        <div class="book-item">
                            <div class="book-icon">📖</div>
                            
                            <div class="book-info">
                                <h3><?php echo htmlspecialchars($item['titre']); ?></h3>
                                <div class="author">✍️ <?php echo htmlspecialchars($item['auteur']); ?></div>
                                <div class="edition">🏢 <?php echo htmlspecialchars($item['maison_edition']); ?></div>
                                
                                <div class="date-info">
                                    <span class="date-badge emprunt">
                                        📅 Emprunté le : <?php echo date('d/m/Y', strtotime($item['date_emprunt'])); ?>
                                    </span>
                                    <span class="date-badge <?php echo $en_retard ? 'retard' : 'retour'; ?>">
                                        <?php echo $en_retard ? '⚠️' : '📅'; ?> 
                                        À retourner le : <?php echo date('d/m/Y', strtotime($item['date_retour'])); ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="book-actions">
                                <a href="details.php?id=<?php echo $item['id_livre']; ?>" class="btn btn-info">
                                    👁️ Détails
                                </a>
                                <form method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir retirer ce livre de votre liste ?');">
                                    <input type="hidden" name="action" value="retirer">
                                    <input type="hidden" name="liste_id" value="<?php echo $item['id']; ?>">
                                    <input type="hidden" name="livre_id" value="<?php echo $item['id_livre']; ?>">
                                    <button type="submit" class="btn btn-danger">
                                        🗑️ Retirer
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="icon">📚</div>
                    <h2>Votre liste est vide</h2>
                    <p>
                        Vous n'avez pas encore ajouté de livres à votre liste de lecture.<br>
                        Parcourez notre collection et trouvez votre prochain livre !
                    </p>
                    <a href="results.php" class="btn btn-primary">
                        🔍 Explorer les livres
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
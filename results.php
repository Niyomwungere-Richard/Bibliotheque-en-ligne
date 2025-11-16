<?php
require_once 'config.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$livres = [];

if ($search) {
    $sql = "SELECT * FROM livres WHERE titre LIKE :search OR auteur LIKE :search ORDER BY titre";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['search' => '%' . $search . '%']);
    $livres = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="Style.css">
      <style>
        
       .book-details {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
       
     </style>
    <title>Résultats de recherche - Bibliothèque</title>
   
</head>
<body>
    <div class="container">
        <header>
            <h1>📚 Résultats de Recherche</h1>
        </header>
        
        <nav>
            <a href="index.php">Accueil</a>
            <a href="results.php" class="active">Rechercher</a>
            <a href="wishlist.php">Ma Liste de Lecture</a>
            <a href="ajouter_livre.php">Ajouter un Livre</a>
        </nav>
        
        <div class="content">
            <div class="search-bar">
                <form action="results.php" method="GET">
                    <input 
                        type="text" 
                        name="search" 
                        placeholder="Rechercher par titre ou auteur..."
                        value="<?php echo htmlspecialchars($search); ?>"
                        required
                    >
                    <button type="submit">🔍 Rechercher</button>
                </form>
            </div>
            
            <?php if ($search): ?>
                <div class="results-info">
                    <p>
                        <strong><?php echo count($livres); ?></strong> 
                        résultat(s) trouvé(s) pour "<strong><?php echo htmlspecialchars($search); ?></strong>"
                    </p>
                </div>
                
                <?php if (count($livres) > 0): ?>
                    <div class="books-grid">
                        <?php foreach ($livres as $livre): ?>
                            <div class="book-card">
                                <?php if ($livre['image'] && file_exists($livre['image'])): ?>
                                    <img src="<?php echo htmlspecialchars($livre['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($livre['titre']); ?>" 
                                         class="book-cover">
                                <?php else: ?>
                                    <div class="book-cover placeholder">📖</div>
                                <?php endif; ?>
                                
                                <div class="book-details">
                                    <h3><?php echo htmlspecialchars($livre['titre']); ?></h3>
                                    <div class="author">✍️ <?php echo htmlspecialchars($livre['auteur']); ?></div>
                                    <div class="edition">🏢 <?php echo htmlspecialchars($livre['maison_edition']); ?></div>
                                    
                                    <?php 
                                    $stock_class = '';
                                    $stock_text = '';
                                    if ($livre['nombre_exemplaire'] == 0) {
                                        $stock_class = 'out';
                                        $stock_text = 'Indisponible';
                                    } elseif ($livre['nombre_exemplaire'] <= 2) {
                                        $stock_class = 'low';
                                        $stock_text = $livre['nombre_exemplaire'] . ' exemplaire(s) disponible(s)';
                                    } else {
                                        $stock_text = $livre['nombre_exemplaire'] . ' exemplaires disponibles';
                                    }
                                    ?>
                                    <div class="stock <?php echo $stock_class; ?>">
                                        📦 <?php echo $stock_text; ?>
                                    </div>
                                    
                                    <?php if ($livre['description']): ?>
                                        <div class="description">
                                            <?php echo htmlspecialchars($livre['description']); ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <a href="details.php?id=<?php echo $livre['id']; ?>" class="btn">
                                        Voir les détails
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="no-results">
                        <div class="icon">🔍</div>
                        <h2>Aucun résultat trouvé</h2>
                        <p>
                            Nous n'avons pas trouvé de livre correspondant à votre recherche.<br>
                            Essayez avec d'autres mots-clés ou vérifiez l'orthographe.
                        </p>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="no-results">
                    <div class="icon">📚</div>
                    <h2>Commencez votre recherche</h2>
                    <p>Utilisez la barre de recherche ci-dessus pour trouver des livres par titre ou auteur.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
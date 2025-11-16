<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="style.css">
    <title>Bibliothèque en Ligne</title>
</head>
<body>
    <div class="container">
        <header>
            <h1>📚 Bibliothèque en Ligne</h1>
            <p>Découvrez, lisez et partagez vos livres préférés</p>
        </header>
        
        <nav>
            <a href="index.php" class="active">Accueil</a>
            <a href="results.php">Rechercher</a>
            <a href="wishlist.php">Ma Liste de Lecture</a>
            <a href="ajouter_livre.php">Ajouter un Livre</a>
        </nav>
        
        <div class="content">
            <div class="welcome-section">
                <h2>Bienvenue dans votre bibliothèque numérique</h2>
                <p>
                    Explorez notre vaste collection de livres, découvrez de nouveaux auteurs 
                    et gérez votre liste de lecture personnelle. Recherchez des livres par 
                    titre ou auteur, consultez les détails complets et ajoutez vos favoris 
                    à votre liste de lecture.
                </p>
            </div>
            
            <div class="search-section">
                <h3>🔍 Rechercher un livre</h3>
                <form class="search-form" action="results.php" method="GET">
                    <div class="form-group">
                        <label for="search">Titre ou Auteur</label>
                        <input 
                            type="text" 
                            id="search" 
                            name="search" 
                            placeholder="Entrez le titre ou l'auteur du livre..."
                            required
                        >
                    </div>
                    <button type="submit">Rechercher</button>
                </form>
            </div>
            
            <div class="add-book-cta">
                <h3>➕ Vous avez un livre à partager ?</h3>
                <p>Contribuez à enrichir notre collection en ajoutant de nouveaux livres</p>
                <a href="ajouter_livre.php" class="btn">Ajouter un livre maintenant</a>
            </div>
            
            <div class="features">
                <div class="feature-card">
                    <div class="icon">📖</div>
                    <h4>Collection Variée</h4>
                    <p>Accédez à une large sélection de livres dans différents genres</p>
                </div>
                
                <div class="feature-card">
                    <div class="icon">🔍</div>
                    <h4>Recherche Facile</h4>
                    <p>Trouvez rapidement vos livres par titre ou auteur</p>
                </div>
                
                <div class="feature-card">
                    <div class="icon">📝</div>
                    <h4>Liste Personnelle</h4>
                    <p>Créez votre liste de lecture et suivez vos emprunts</p>
                </div>
                
                <div class="feature-card">
                    <div class="icon">ℹ️</div>
                    <h4>Détails Complets</h4>
                    <p>Consultez toutes les informations sur chaque livre</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
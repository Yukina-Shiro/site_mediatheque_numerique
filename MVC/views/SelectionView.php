<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notre Sélection 2025 - Coups de Cœur</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/selection.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✨ Notre Sélection 2026 ✨</h1>
            <p>Découvrez nos coups de cœur de l'année</p>
        </div>

        <!-- Section Films -->
        <div class="section">
            <h2 class="section-title">🎬 Films</h2>
            
            <div class="intro-text">
                <?= htmlspecialchars($introTexts['films']) ?>
            </div>

            <?php if (!empty($films)):?>
                <div class="cards-grid">
                    <?php foreach ($films as $film): 
                    $imagePathFilm = BASE_PATH . '/assets/' . $film['image_affiche'];   
                    ?>
                        <div class="card" onclick="window.location.href='index.php?controller=ShowMovieDetails&id=<?= $film['id_film'] ?>'">
                            <div class="card-image">
                                <?php if (!empty($film['image_affiche'])): ?>
                                    <img src="<?= $imagePathFilm ?>" 
                                         alt="<?= htmlspecialchars($film['titre']) ?>">
                                <?php else: ?>
                                    🎬
                                <?php endif; ?>
                            </div>
                            
                            <div class="card-content">
                                <h3 class="card-title"><?= htmlspecialchars($film['titre']) ?></h3>
                                
                                <?php if (!empty($film['realisateurs'])): ?>
                                    <div class="card-subtitle">
                                        Par <?= htmlspecialchars($film['realisateurs']) ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="card-meta">
                                    <?php if (!empty($film['annee_production'])): ?>
                                        <span><?= htmlspecialchars($film['annee_production']) ?></span>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($film['duree'])): ?>
                                        <span><?= htmlspecialchars($film['duree']) ?> min</span>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($film['pays'])): ?>
                                        <span><?= htmlspecialchars($film['pays']) ?></span>
                                    <?php endif; ?>
                                </div>

                                <?php if (!empty($film['genres'])): ?>
                                    <div class="card-genres">
                                        <?php 
                                        $genres = explode(', ', $film['genres']);
                                        foreach (array_slice($genres, 0, 3) as $genre): 
                                        ?>
                                            <span class="genre-badge"><?= htmlspecialchars($genre) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($film['synopsis'])): ?>
                                    <div class="synopsis">
                                        <?= htmlspecialchars($film['synopsis']) ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ($film['note_moyenne'] > 0): ?>
                                    <div class="card-rating">
                                        <span class="stars">
                                            <?php 
                                            $note = round($film['note_moyenne']);
                                            echo str_repeat('★', $note) . str_repeat('☆', 5 - $note);
                                            ?>
                                        </span>
                                        <span class="rating-value"><?= number_format($film['note_moyenne'], 1) ?></span>
                                        <span class="rating-count">(<?= $film['nb_evaluations'] ?> avis)</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-results">
                    Aucun film disponible pour le moment.
                </div>
            <?php endif; ?>
        </div>

        <div class="divider"></div>

        <!-- Section Livres -->
        <div class="section">
            <h2 class="section-title">📚 Livres</h2>
            
            <div class="intro-text">
                <?= htmlspecialchars($introTexts['livres']) ?>
            </div>

            <?php if (!empty($livres)): ?>
                <div class="cards-grid">
                    <?php foreach ($livres as $livre): 
                    $imagePathLivre = BASE_PATH . '/assets/' . $livre['image_couverture'];   
    
                    ?>
                        <div class="card" onclick="window.location.href='index.php?controller=ShowBookDetails&id=<?= $livre['id_livre'] ?>'">
                            <div class="card-image">
                                <?php if (!empty($livre['image_couverture'])): ?>
                                    <img src="<?= htmlspecialchars($imagePathLivre) ?>" 
                                         alt="<?= htmlspecialchars($livre['titre']) ?>">
                                <?php else: ?>
                                    📚
                                <?php endif; ?>
                            </div>
                            
                            <div class="card-content">
                                <h3 class="card-title"><?= htmlspecialchars($livre['titre']) ?></h3>
                                
                                <?php if (!empty($livre['auteurs'])): ?>
                                    <div class="card-subtitle">
                                        Par <?= htmlspecialchars($livre['auteurs']) ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="card-meta">
                                    <?php if (!empty($livre['editeur'])): ?>
                                        <span><?= htmlspecialchars($livre['editeur']) ?></span>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($livre['annee_publication'])): ?>
                                        <span><?= htmlspecialchars($livre['annee_publication']) ?></span>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($livre['nb_pages'])): ?>
                                        <span><?= htmlspecialchars($livre['nb_pages']) ?> pages</span>
                                    <?php endif; ?>
                                </div>

                                <?php if (!empty($livre['genres'])): ?>
                                    <div class="card-genres">
                                        <?php 
                                        $genres = explode(', ', $livre['genres']);
                                        foreach (array_slice($genres, 0, 3) as $genre): 
                                        ?>
                                            <span class="genre-badge"><?= htmlspecialchars($genre) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($livre['theme'])): ?>
                                    <div class="synopsis">
                                        Thème : <?= htmlspecialchars($livre['theme']) ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ($livre['note_moyenne'] > 0): ?>
                                    <div class="card-rating">
                                        <span class="stars">
                                            <?php 
                                            $note = round($livre['note_moyenne']);
                                            echo str_repeat('★', $note) . str_repeat('☆', 5 - $note);
                                            ?>
                                        </span>
                                        <span class="rating-value"><?= number_format($livre['note_moyenne'], 1) ?></span>
                                        <span class="rating-count">(<?= $livre['nb_evaluations'] ?> avis)</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-results">
                    Aucun livre disponible pour le moment.
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
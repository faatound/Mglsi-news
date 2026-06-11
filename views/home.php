<!-- Sidebar Navigation -->
<aside class="sidebar">
    <div class="sidebar-card">
        <h2 class="sidebar-title">Catégories</h2>
        <ul class="category-list" id="category-menu">
            <li>
                <a href="index.php" class="category-link <?php echo $selected_category_id === null ? 'active' : ''; ?>" id="cat-all">
                    <span>Tous les articles</span>
                    <span class="category-indicator"></span>
                </a>
            </li>
            <?php foreach ($categories as $cat): ?>
                <li>
                    <a href="index.php?categorie=<?php echo $cat['id']; ?>" 
                       class="category-link <?php echo $selected_category_id === (int)$cat['id'] ? 'active' : ''; ?>"
                       data-cat="<?php echo $cat['id']; ?>"
                       id="cat-<?php echo $cat['id']; ?>">
                        <span><?php echo htmlspecialchars($cat['libelle']); ?></span>
                        <span class="category-indicator"></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</aside>

<!-- Main Content Area -->
<main class="content-area">
    <div>
        <h1 class="page-title" id="main-title">
            <?php echo htmlspecialchars($selected_category_id !== null ? "Catégorie : " . $selected_category_name : "Dernières actualités"); ?>
        </h1>
        <p class="article-count" id="article-count-label">
            <?php 
            $count = count($articles);
            if ($count === 0) {
                echo "Aucun article disponible.";
            } elseif ($count === 1) {
                echo "1 article disponible.";
            } else {
                echo htmlspecialchars($count) . " articles disponibles.";
            }
            ?>
        </p>
    </div>

    <!-- Article Grid -->
    <div class="article-grid" id="article-grid">
        <?php if (empty($articles)): ?>
            <div class="empty-state" id="empty-state-box">
                <div class="empty-state-title">Aucun article trouvé</div>
                <p>Il n'y a aucun article correspondant à vos critères pour le moment.</p>
            </div>
        <?php else: ?>
            <?php foreach ($articles as $article): ?>
                <article class="article-card" 
                         data-id="<?php echo $article['id']; ?>"
                         data-cat="<?php echo htmlspecialchars($article['categorie_nom'] ?? 'Général'); ?>"
                         data-title="<?php echo htmlspecialchars($article['titre']); ?>"
                         data-date="<?php echo htmlspecialchars(Controller::formatDate($article['dateCreation'])); ?>"
                         id="article-<?php echo $article['id']; ?>">
                    
                    <div>
                        <div class="card-header">
                            <span class="badge <?php echo strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $article['categorie_nom'] ?? 'default')); ?>">
                                <?php echo htmlspecialchars($article['categorie_nom'] ?? 'Général'); ?>
                            </span>
                            <time class="card-date"><?php echo htmlspecialchars(date('d/m/Y', strtotime($article['dateCreation']))); ?></time>
                        </div>
                        
                        <h3 class="card-title"><?php echo htmlspecialchars($article['titre']); ?></h3>
                        <p class="card-preview"><?php echo htmlspecialchars($article['contenu']); ?></p>
                    </div>
                    
                    <div class="card-footer">
                        <span>Lire la suite</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </div>

                    <!-- Hidden div to hold content securely -->
                    <div class="hidden-content" style="display: none;">
                        <?php echo nl2br(htmlspecialchars($article['contenu'])); ?>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

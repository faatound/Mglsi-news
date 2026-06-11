<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <meta name="description" content="Découvrez les dernières actualités sportives, sanitaires, éducatives et politiques en direct du Sénégal et du monde sur MGLSI News.">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header Section -->
    <header>
        <div class="header-container">
            <a href="index.php" class="logo" id="header-logo">
                <div class="logo-icon">M</div>
                <div class="logo-text">MGLSI<span>News</span></div>
            </a>
            
            <div class="search-container">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text" id="search-input" class="search-input" placeholder="Rechercher un article..." aria-label="Rechercher un article">
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <div class="app-container">
        <?php include __DIR__ . '/home.php'; ?>
    </div>

    <!-- Article Modal Overlay -->
    <div class="modal" id="article-modal" role="dialog" aria-modal="true">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-header-meta">
                    <span class="badge default" id="modal-badge">Catégorie</span>
                </div>
                <button class="close-btn" id="modal-close" aria-label="Fermer la fenêtre">&times;</button>
            </div>
            <div class="modal-body">
                <h2 class="modal-title" id="modal-title">Titre de l'article</h2>
                <time class="modal-date" id="modal-date">Date de publication</time>
                <div class="modal-text" id="modal-text">
                    Contenu de l'article...
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; <?php echo date('Y'); ?> MGLSI News. Tous droits réservés. Conçu avec passion en PHP et Vanilla CSS.</p>
    </footer>

    <!-- Interactive Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const cards = document.querySelectorAll('.article-card');
            const modal = document.getElementById('article-modal');
            const modalClose = document.getElementById('modal-close');
            const modalTitle = document.getElementById('modal-title');
            const modalDate = document.getElementById('modal-date');
            const modalText = document.getElementById('modal-text');
            const modalBadge = document.getElementById('modal-badge');
            
            const searchInput = document.getElementById('search-input');
            const articleGrid = document.getElementById('article-grid');
            const articleCountLabel = document.getElementById('article-count-label');

            // Open Modal
            function openArticle(card) {
                const title = card.getAttribute('data-title');
                const date = card.getAttribute('data-date');
                const category = card.getAttribute('data-cat');
                const content = card.querySelector('.hidden-content').innerHTML;
                const id = card.getAttribute('data-id');

                modalTitle.textContent = title;
                modalDate.textContent = date;
                modalText.innerHTML = content;
                modalBadge.textContent = category;
                
                // Add specific category class to modal badge
                modalBadge.className = 'badge ' + category.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[^a-z0-9]/g, '');

                modal.classList.add('active');
                document.body.style.overflow = 'hidden'; // Prevent background scrolling

                // Update URL state (hash-based deep linking)
                history.pushState(null, '', `#article-${id}`);
            }

            // Close Modal
            function closeModal() {
                modal.classList.remove('active');
                document.body.style.overflow = '';
                
                // Remove article hash from URL
                history.pushState(null, '', window.location.pathname + window.location.search);
            }

            // Attach card events
            cards.forEach(card => {
                card.addEventListener('click', () => openArticle(card));
            });

            // Close events
            modalClose.addEventListener('click', closeModal);
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    closeModal();
                }
            });

            // Close with Escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal.classList.contains('active')) {
                    closeModal();
                }
            });

            // Handle URL hash deep linking on load
            function checkHash() {
                const hash = window.location.hash;
                if (hash && hash.startsWith('#article-')) {
                    const id = hash.replace('#article-', '');
                    const card = document.querySelector(`.article-card[data-id="${id}"]`);
                    if (card) {
                        openArticle(card);
                    }
                }
            }

            // Client-side quick search filter
            searchInput.addEventListener('input', (e) => {
                const query = e.target.value.toLowerCase().trim();
                let visibleCount = 0;

                cards.forEach(card => {
                    const title = card.getAttribute('data-title').toLowerCase();
                    const content = card.querySelector('.hidden-content').textContent.toLowerCase();
                    const category = card.getAttribute('data-cat').toLowerCase();

                    if (title.includes(query) || content.includes(query) || category.includes(query)) {
                        card.style.display = 'flex';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                // Update count text
                if (visibleCount === 0) {
                    articleCountLabel.textContent = "Aucun article correspondant.";
                    // If no empty state box is visible, create one or show it
                    let emptyBox = document.getElementById('search-empty-state');
                    if (!emptyBox) {
                        emptyBox = document.createElement('div');
                        emptyBox.id = 'search-empty-state';
                        emptyBox.className = 'empty-state';
                        emptyBox.innerHTML = '<div class="empty-state-title">Aucun résultat</div><p>Aucun article ne correspond à votre recherche.</p>';
                        articleGrid.appendChild(emptyBox);
                    } else {
                        emptyBox.style.display = 'block';
                    }
                } else {
                    const emptyBox = document.getElementById('search-empty-state');
                    if (emptyBox) {
                        emptyBox.style.display = 'none';
                    }

                    if (visibleCount === 1) {
                        articleCountLabel.textContent = "1 article trouvé.";
                    } else {
                        articleCountLabel.textContent = `${visibleCount} articles trouvés.`;
                    }
                }
            });

            // Check URL hash initially
            checkHash();

            // Listen for back/forward navigation
            window.addEventListener('hashchange', checkHash);
        });
    </script>
</body>
</html>

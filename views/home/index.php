<?php
use App\Core\Session;
$isAdmin = Session::isAdmin();
$isClient = Session::isClient();
?>

<!-- Barra de Filtros por Gênero -->
<div class="genres-filter-bar" style="display: flex; gap: 0.5rem; overflow-x: auto; padding: 0.5rem 0 1.5rem 0; margin-bottom: 1rem;">
    <a href="/" class="genre-chip <?= empty($filters['genre_id']) ? 'active' : '' ?>">Todos</a>
    <?php foreach ($genres as $genre): ?>
        <a href="/?genre_id=<?= (int)$genre['id'] ?><?= !empty($filters['search']) ? '&search=' . urlencode($filters['search']) : '' ?>" 
           class="genre-chip <?= ($filters['genre_id'] ?? null) == $genre['id'] ? 'active' : '' ?>">
            <?= htmlspecialchars($genre['name']) ?>
        </a>
    <?php endforeach; ?>
</div>

<div id="album-grid">
    <?php if (empty($albums)): ?>
        <p class="info-message" style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: #888;">
            Nenhum álbum encontrado no catálogo.
        </p>
    <?php else: ?>
        <?php foreach ($albums as $album): ?>
            <?php 
                $artistNames = !empty($album['artists']) ? implode(', ', array_column($album['artists'], 'name')) : 'Artista Desconhecido';
                $genreNames = !empty($album['genres']) ? implode(', ', array_column($album['genres'], 'name')) : 'Gênero Desconhecido';
                
                $coverUrl = 'https://via.placeholder.com/300/1e1e1e/bb86fc?text=Capa';
                if (!empty($album['cover_image']) && file_exists(__DIR__ . '/../../public/' . $album['cover_image'])) {
                    $coverUrl = '/' . ltrim($album['cover_image'], '/');
                }
                
                $year = !empty($album['release_date']) ? date('Y', strtotime($album['release_date'])) : 'N/A';
            ?>
            <div class="album-card" 
                 data-id="<?= (int)$album['id'] ?>"
                 data-titulo="<?= htmlspecialchars($album['title']) ?>"
                 data-artista="<?= htmlspecialchars($artistNames) ?>"
                 data-ano="<?= htmlspecialchars((string)$year) ?>"
                 data-genero="<?= htmlspecialchars($genreNames) ?>"
                 data-gravadora="<?= htmlspecialchars($album['label_name'] ?? 'Independente') ?>"
                 data-duracao="<?= htmlspecialchars($album['duration'] ?? 'N/A') ?>"
                 data-capa="<?= htmlspecialchars($coverUrl) ?>"
                 data-formatos='<?= htmlspecialchars(json_encode($album['formats'] ?? []), ENT_QUOTES, 'UTF-8') ?>'>
                
                <img src="<?= htmlspecialchars($coverUrl) ?>" alt="Capa do álbum <?= htmlspecialchars($album['title']) ?>" loading="lazy">
                
                <div class="album-info">
                    <h3><?= htmlspecialchars($album['title']) ?></h3>
                    <p><?= htmlspecialchars($artistNames) ?></p>
                    
                    <?php if ($isAdmin): ?>
                        <div class="card-actions">
                            <a href="/admin/albuns/editar/<?= (int)$album['id'] ?>" class="edit-link" onclick="event.stopPropagation();">Editar</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<style>
    .genre-chip {
        padding: 0.4rem 0.9rem;
        background: #1f1f1f;
        border: 1px solid #2c2c2c;
        color: #b3b3b3;
        border-radius: 20px;
        text-decoration: none;
        font-size: 0.85rem;
        white-space: nowrap;
        transition: all 0.2s;
    }
    .genre-chip:hover, .genre-chip.active {
        background: var(--cor-primaria, #fcc986);
        color: #121212;
        font-weight: 600;
        border-color: var(--cor-primaria, #fcc986);
    }
</style>

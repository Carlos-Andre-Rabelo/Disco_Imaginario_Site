<?php
$isEdit = $isEdit ?? false;
$album = $album ?? null;
$actionUrl = $isEdit ? "/admin/albuns/editar/{$album['id']}" : "/admin/albuns/novo";

$selectedArtistIds = !empty($album['artists']) ? array_column($album['artists'], 'id') : [];
$selectedGenreIds = !empty($album['genres']) ? array_column($album['genres'], 'id') : [];
$existingFormats = !empty($album['formats']) ? $album['formats'] : [
    ['type' => 'cd', 'price' => '59.90', 'stock_quantity' => 10, 'supplier_cnpj' => '']
];
?>

<div class="admin-form-container">
    <div class="admin-form-header">
        <a href="/" class="btn-back">&larr; Voltar ao Catálogo</a>
        <h2><?= $isEdit ? 'Editar Álbum: ' . htmlspecialchars($album['title']) : 'Cadastrar Novo Álbum' ?></h2>
        <p><?= $isEdit ? 'Atualize as informações, capas e estoque do disco.' : 'Preencha os campos abaixo para adicionar um novo disco ao catálogo.' ?></p>
    </div>

    <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data" class="album-crud-form">
        <div class="form-grid-2">
            <!-- Título do Álbum -->
            <div class="form-group span-2">
                <label for="title">Título do Álbum *</label>
                <input type="text" id="title" name="title" required value="<?= htmlspecialchars($album['title'] ?? '') ?>" placeholder="Ex: Rumours, Renaissance, Blue Banisters">
            </div>

            <!-- Gravadora -->
            <div class="form-group">
                <label for="label_id">
                    Gravadora
                    <button type="button" class="btn-quick-add" onclick="openModal('modal-label')">+ Nova Gravadora</button>
                </label>
                <select id="label_id" name="label_id" class="form-select">
                    <option value="">-- Selecione uma Gravadora --</option>
                    <?php foreach ($labels as $label): ?>
                        <option value="<?= (int)$label['id'] ?>" <?= (($album['label_id'] ?? null) == $label['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($label['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Artista -->
            <div class="form-group">
                <label for="artist_ids">
                    Artista Principal *
                    <button type="button" class="btn-quick-add" onclick="openModal('modal-artist')">+ Novo Artista</button>
                </label>
                <select id="artist_ids" name="artist_ids[]" class="form-select" required>
                    <option value="">-- Selecione o Artista --</option>
                    <?php foreach ($artists as $artist): ?>
                        <option value="<?= (int)$artist['id'] ?>" <?= in_array($artist['id'], $selectedArtistIds) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($artist['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Data de Lançamento -->
            <div class="form-group">
                <label for="release_date">Data de Lançamento</label>
                <input type="date" id="release_date" name="release_date" value="<?= htmlspecialchars($album['release_date'] ?? '') ?>">
            </div>

            <!-- Número de Faixas & Duração -->
            <div class="form-group form-subgrid">
                <div>
                    <label for="track_count">Faixas</label>
                    <input type="number" id="track_count" name="track_count" min="1" value="<?= (int)($album['track_count'] ?? 10) ?>">
                </div>
                <div>
                    <label for="duration">Duração (HH:MM:SS)</label>
                    <input type="text" id="duration" name="duration" placeholder="00:45:00" value="<?= htmlspecialchars($album['duration'] ?? '') ?>">
                </div>
            </div>

            <!-- Gêneros Musicais -->
            <div class="form-group span-2">
                <label>
                    Gêneros Musicais
                    <button type="button" class="btn-quick-add" onclick="openModal('modal-genre')">+ Novo Gênero</button>
                </label>
                <div id="genresCheckboxList" class="checkbox-pills-list">
                    <?php foreach ($genres as $genre): ?>
                        <label class="checkbox-pill">
                            <input type="checkbox" name="genre_ids[]" value="<?= (int)$genre['id'] ?>" <?= in_array($genre['id'], $selectedGenreIds) ? 'checked' : '' ?>>
                            <span><?= htmlspecialchars($genre['name']) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Imagem de Capa -->
            <div class="form-group span-2">
                <label for="cover_image">Imagem da Capa</label>
                <?php if (!empty($album['cover_image'])): ?>
                    <div class="current-cover-preview">
                        <img src="/<?= ltrim($album['cover_image'], '/') ?>" alt="Capa atual">
                        <span>Capa atual. Envie outra imagem caso queira substituir.</span>
                    </div>
                <?php endif; ?>
                <input type="file" id="cover_image" name="cover_image" accept="image/*">
            </div>
        </div>

        <!-- Formatos e Estoque -->
        <div class="formats-section">
            <div class="formats-section-header">
                <h3>Formatos de Mídia, Preço e Estoque</h3>
                <div class="header-btns">
                    <button type="button" class="btn-quick-add" onclick="openModal('modal-supplier')">+ Novo Fornecedor</button>
                    <button type="button" class="btn-add-format-row" onclick="addFormatRow()">+ Adicionar Formato</button>
                </div>
            </div>

            <div id="formatsContainer" class="formats-rows-list">
                <?php foreach ($existingFormats as $index => $fmt): ?>
                    <div class="format-row" id="format-row-<?= $index ?>">
                        <div class="fmt-group">
                            <label>Tipo</label>
                            <select name="formats[<?= $index ?>][type]" class="form-select" required>
                                <option value="cd" <?= ($fmt['type'] === 'cd') ? 'selected' : '' ?>>CD</option>
                                <option value="vinil_7" <?= ($fmt['type'] === 'vinil_7') ? 'selected' : '' ?>>Vinil 7"</option>
                                <option value="vinil_10" <?= ($fmt['type'] === 'vinil_10') ? 'selected' : '' ?>>Vinil 10"</option>
                                <option value="vinil_12" <?= ($fmt['type'] === 'vinil_12') ? 'selected' : '' ?>>Vinil 12"</option>
                            </select>
                        </div>
                        <div class="fmt-group">
                            <label>Preço (R$)</label>
                            <input type="number" step="0.01" name="formats[<?= $index ?>][price]" value="<?= htmlspecialchars((string)$fmt['price']) ?>" required>
                        </div>
                        <div class="fmt-group">
                            <label>Estoque</label>
                            <input type="number" name="formats[<?= $index ?>][stock_quantity]" value="<?= (int)$fmt['stock_quantity'] ?>" required min="0">
                        </div>
                        <div class="fmt-group fmt-grow">
                            <label>Fornecedor</label>
                            <select name="formats[<?= $index ?>][supplier_cnpj]" class="form-select supplier-select">
                                <option value="">-- Selecione o Fornecedor --</option>
                                <?php foreach ($suppliers as $sup): ?>
                                    <option value="<?= htmlspecialchars($sup['cnpj']) ?>" <?= (($fmt['supplier_cnpj'] ?? '') === $sup['cnpj']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($sup['name']) ?> (CNPJ: <?= htmlspecialchars($sup['cnpj']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="button" class="btn-remove-row" onclick="this.closest('.format-row').remove();" title="Remover formato">&times;</button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="form-submit-row">
            <button type="submit" class="btn-save-album">
                <?= $isEdit ? 'Atualizar Álbum' : 'Cadastrar Álbum' ?>
            </button>
            <?php if ($isEdit): ?>
                <button type="button" class="btn-delete-album" onclick="if(confirm('Tem certeza que deseja excluir este álbum?')) { document.getElementById('deleteForm').submit(); }">
                    Excluir Álbum
                </button>
            <?php endif; ?>
        </div>
    </form>

    <?php if ($isEdit): ?>
        <form id="deleteForm" action="/admin/albuns/excluir/<?= (int)$album['id'] ?>" method="POST" style="display:none;"></form>
    <?php endif; ?>
</div>

<!-- MODAIS ON-THE-FLY -->

<!-- Modal Artista -->
<div id="modal-artist" class="admin-modal-overlay" style="display:none;">
    <div class="admin-modal-box">
        <h3>Adicionar Novo Artista</h3>
        <form id="form-quick-artist" onsubmit="handleQuickAdd(event, '/admin/artistas/rapido', 'artist_ids', 'modal-artist')">
            <div class="form-group">
                <label>Nome do Artista *</label>
                <input type="text" name="name" required placeholder="Ex: Arctic Monkeys">
            </div>
            <div class="form-group">
                <label>Data de Nascimento / Formação</label>
                <input type="date" name="birth_date">
            </div>
            <div class="modal-btn-row">
                <button type="button" class="btn-cancel" onclick="closeModal('modal-artist')">Cancelar</button>
                <button type="submit" class="btn-confirm">Salvar Artista</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Gravadora -->
<div id="modal-label" class="admin-modal-overlay" style="display:none;">
    <div class="admin-modal-box">
        <h3>Adicionar Nova Gravadora</h3>
        <form id="form-quick-label" onsubmit="handleQuickAdd(event, '/admin/gravadoras/rapido', 'label_id', 'modal-label')">
            <div class="form-group">
                <label>Nome da Gravadora *</label>
                <input type="text" name="name" required placeholder="Ex: Sony Music, Sub Pop">
            </div>
            <div class="form-group">
                <label>E-mail de Contato</label>
                <input type="email" name="email" placeholder="contato@gravadora.com">
            </div>
            <div class="modal-btn-row">
                <button type="button" class="btn-cancel" onclick="closeModal('modal-label')">Cancelar</button>
                <button type="submit" class="btn-confirm">Salvar Gravadora</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Gênero -->
<div id="modal-genre" class="admin-modal-overlay" style="display:none;">
    <div class="admin-modal-box">
        <h3>Adicionar Novo Gênero Musical</h3>
        <form id="form-quick-genre" onsubmit="handleQuickAddGenre(event)">
            <div class="form-group">
                <label>Nome do Gênero *</label>
                <input type="text" name="name" required placeholder="Ex: Post-Punk, Jazz Fusion">
            </div>
            <div class="modal-btn-row">
                <button type="button" class="btn-cancel" onclick="closeModal('modal-genre')">Cancelar</button>
                <button type="submit" class="btn-confirm">Salvar Gênero</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Fornecedor -->
<div id="modal-supplier" class="admin-modal-overlay" style="display:none;">
    <div class="admin-modal-box">
        <h3>Adicionar Novo Fornecedor</h3>
        <form id="form-quick-supplier" onsubmit="handleQuickAddSupplier(event)">
            <div class="form-group">
                <label>CNPJ * (somente números)</label>
                <input type="text" name="cnpj" required placeholder="Ex: 92384739000131">
            </div>
            <div class="form-group">
                <label>Nome do Fornecedor *</label>
                <input type="text" name="name" required placeholder="Ex: Audio Raiz Distribuidora">
            </div>
            <div class="form-group">
                <label>E-mail</label>
                <input type="email" name="email">
            </div>
            <div class="form-group">
                <label>Telefone</label>
                <input type="text" name="phone">
            </div>
            <div class="modal-btn-row">
                <button type="button" class="btn-cancel" onclick="closeModal('modal-supplier')">Cancelar</button>
                <button type="submit" class="btn-confirm">Salvar Fornecedor</button>
            </div>
        </form>
    </div>
</div>

<script>
let formatRowIndex = <?= count($existingFormats) ?>;

function addFormatRow() {
    const container = document.getElementById('formatsContainer');
    const row = document.createElement('div');
    row.className = 'format-row';
    row.id = `format-row-${formatRowIndex}`;
    
    // Clona as opções de fornecedor do primeiro select
    const firstSupplierSelect = document.querySelector('.supplier-select');
    const supplierOptions = firstSupplierSelect ? firstSupplierSelect.innerHTML : '<option value="">-- Selecione o Fornecedor --</option>';

    row.innerHTML = `
        <div class="fmt-group">
            <label>Tipo</label>
            <select name="formats[${formatRowIndex}][type]" class="form-select" required>
                <option value="cd">CD</option>
                <option value="vinil_7">Vinil 7"</option>
                <option value="vinil_10">Vinil 10"</option>
                <option value="vinil_12">Vinil 12"</option>
            </select>
        </div>
        <div class="fmt-group">
            <label>Preço (R$)</label>
            <input type="number" step="0.01" name="formats[${formatRowIndex}][price]" value="69.90" required>
        </div>
        <div class="fmt-group">
            <label>Estoque</label>
            <input type="number" name="formats[${formatRowIndex}][stock_quantity]" value="5" required min="0">
        </div>
        <div class="fmt-group fmt-grow">
            <label>Fornecedor</label>
            <select name="formats[${formatRowIndex}][supplier_cnpj]" class="form-select supplier-select">
                ${supplierOptions}
            </select>
        </div>
        <button type="button" class="btn-remove-row" onclick="this.closest('.format-row').remove();" title="Remover formato">&times;</button>
    `;
    container.appendChild(row);
    formatRowIndex++;
}

function openModal(id) {
    document.getElementById(id).style.display = 'flex';
}

function closeModal(id) {
    document.getElementById(id).style.display = 'none';
}

async function handleQuickAdd(event, endpoint, targetSelectId, modalId) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);

    try {
        const res = await fetch(endpoint, { method: 'POST', body: formData });
        const data = await res.json();

        if (data.status === 'success') {
            const select = document.getElementById(targetSelectId);
            const opt = document.createElement('option');
            opt.value = data.id;
            opt.textContent = data.name;
            opt.selected = true;
            select.appendChild(opt);
            form.reset();
            closeModal(modalId);
        } else {
            alert(data.message || 'Erro ao cadastrar.');
        }
    } catch (err) {
        console.error(err);
        alert('Erro ao processar requisição.');
    }
}

async function handleQuickAddGenre(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);

    try {
        const res = await fetch('/admin/generos/rapido', { method: 'POST', body: formData });
        const data = await res.json();

        if (data.status === 'success') {
            const container = document.getElementById('genresCheckboxList');
            const label = document.createElement('label');
            label.className = 'checkbox-pill';
            label.innerHTML = `
                <input type="checkbox" name="genre_ids[]" value="${data.id}" checked>
                <span>${data.name}</span>
            `;
            container.appendChild(label);
            form.reset();
            closeModal('modal-genre');
        } else {
            alert(data.message || 'Erro ao cadastrar gênero.');
        }
    } catch (err) {
        console.error(err);
        alert('Erro ao processar requisição.');
    }
}

async function handleQuickAddSupplier(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);

    try {
        const res = await fetch('/admin/fornecedores/rapido', { method: 'POST', body: formData });
        const data = await res.json();

        if (data.status === 'success') {
            const allSupplierSelects = document.querySelectorAll('.supplier-select');
            allSupplierSelects.forEach(select => {
                const opt = document.createElement('option');
                opt.value = data.cnpj;
                opt.textContent = `${data.name} (CNPJ: ${data.cnpj})`;
                select.appendChild(opt);
            });
            form.reset();
            closeModal('modal-supplier');
        } else {
            alert(data.message || 'Erro ao cadastrar fornecedor.');
        }
    } catch (err) {
        console.error(err);
        alert('Erro ao processar requisição.');
    }
}
</script>

<style>
    .admin-form-container {
        padding: 2rem 5%;
        max-width: 960px;
        margin: 0 auto;
    }
    .admin-form-header {
        margin-bottom: 2rem;
    }
    .btn-back {
        color: var(--cor-primaria, #fcc986);
        text-decoration: none;
        font-size: 0.9rem;
        display: inline-block;
        margin-bottom: 0.75rem;
    }
    .admin-form-header h2 {
        color: #fff;
        margin-bottom: 0.25rem;
    }
    .admin-form-header p {
        color: #888;
        font-size: 0.9rem;
    }
    .album-crud-form {
        background: #1e1e1e;
        border: 1px solid #2d2d2d;
        border-radius: 12px;
        padding: 2rem;
    }
    .form-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }
    @media (max-width: 768px) {
        .form-grid-2 { grid-template-columns: 1fr; }
    }
    .span-2 { grid-column: span 2; }
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    .form-group label {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.9rem;
        color: #ddd;
        font-weight: 500;
    }
    .form-group input, .form-select {
        background: #141414;
        border: 1px solid #333;
        color: #fff;
        padding: 0.75rem 1rem;
        border-radius: 8px;
        font-size: 0.95rem;
    }
    .form-subgrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }
    .btn-quick-add {
        background: transparent;
        border: none;
        color: var(--cor-primaria, #fcc986);
        font-size: 0.8rem;
        cursor: pointer;
        font-weight: 600;
    }
    .checkbox-pills-list {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    .checkbox-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background: #141414;
        border: 1px solid #333;
        padding: 0.35rem 0.75rem;
        border-radius: 20px;
        font-size: 0.85rem;
        cursor: pointer;
    }
    .current-cover-preview {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 0.5rem;
    }
    .current-cover-preview img {
        width: 60px;
        height: 60px;
        border-radius: 6px;
        object-fit: cover;
    }
    .formats-section {
        margin-top: 2rem;
        border-top: 1px solid #2d2d2d;
        padding-top: 1.5rem;
    }
    .formats-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.25rem;
    }
    .header-btns {
        display: flex;
        gap: 1rem;
    }
    .btn-add-format-row {
        background: #2a2a2a;
        color: var(--cor-primaria, #fcc986);
        border: 1px solid rgba(252, 201, 134, 0.4);
        padding: 0.4rem 0.8rem;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
    }
    .formats-rows-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .format-row {
        display: flex;
        align-items: flex-end;
        gap: 1rem;
        background: #161616;
        padding: 1rem;
        border-radius: 8px;
        border: 1px solid #2a2a2a;
    }
    .fmt-group {
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
    }
    .fmt-grow { flex: 1; }
    .btn-remove-row {
        background: #b71c1c;
        color: #fff;
        border: none;
        width: 38px;
        height: 38px;
        border-radius: 6px;
        font-size: 1.2rem;
        cursor: pointer;
    }
    .form-submit-row {
        margin-top: 2.5rem;
        display: flex;
        gap: 1rem;
    }
    .btn-save-album {
        background: var(--cor-primaria, #fcc986);
        color: #121212;
        border: none;
        padding: 0.85rem 2rem;
        border-radius: 8px;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
    }
    .btn-delete-album {
        background: #b71c1c;
        color: #fff;
        border: none;
        padding: 0.85rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
    }

    /* Modal Overlay */
    .admin-modal-overlay {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.8);
        z-index: 10000;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 1rem;
    }
    .admin-modal-box {
        background: #1e1e1e;
        border: 1px solid #333;
        border-radius: 12px;
        padding: 2rem;
        width: 100%;
        max-width: 480px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.7);
    }
    .admin-modal-box h3 {
        color: var(--cor-primaria, #fcc986);
        margin-bottom: 1.5rem;
    }
    .admin-modal-box form {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .modal-btn-row {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        margin-top: 1rem;
    }
    .btn-cancel {
        background: #2a2a2a;
        color: #ddd;
        border: none;
        padding: 0.6rem 1.2rem;
        border-radius: 6px;
        cursor: pointer;
    }
    .btn-confirm {
        background: var(--cor-primaria, #fcc986);
        color: #121212;
        border: none;
        padding: 0.6rem 1.2rem;
        border-radius: 6px;
        font-weight: 700;
        cursor: pointer;
    }
</style>

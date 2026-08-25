<div class="cart-page-container">
    <h2 class="cart-title">Meu Carrinho de Compras</h2>

    <?php if (empty($cartItems)): ?>
        <div class="cart-empty-box">
            <div class="empty-cart-icon">🛒</div>
            <h3>Seu carrinho está vazio</h3>
            <p>Descubra novos lançamentos e clássicos em nossa coleção de vinis e CDs.</p>
            <a href="/" class="btn-browse-catalog">Explorar Catálogo</a>
        </div>
    <?php else: ?>
        <div class="cart-layout-grid">
            <!-- Lista de Itens do Carrinho -->
            <div class="cart-items-column">
                <div class="cart-items-card">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Produto</th>
                                <th>Formato</th>
                                <th>Preço Unit.</th>
                                <th>Qtd.</th>
                                <th>Subtotal</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody id="cartTableBody">
                            <?php foreach ($cartItems as $item): ?>
                                <?php 
                                    $coverUrl = !empty($item['cover_image']) ? '/' . ltrim($item['cover_image'], '/') : 'https://via.placeholder.com/80?text=Capa';
                                ?>
                                <tr id="cart-row-<?= $item['album_id'] ?>-<?= $item['format_type'] ?>" class="cart-item-row">
                                    <td class="product-cell">
                                        <img src="<?= htmlspecialchars($coverUrl) ?>" alt="Capa" class="cart-thumb">
                                        <div>
                                            <strong><?= htmlspecialchars($item['album_title']) ?></strong>
                                            <span class="product-artist"><?= htmlspecialchars($item['artist_names']) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge-format"><?= ucfirst(str_replace('_', ' ', (string)$item['format_type'])) ?></span>
                                    </td>
                                    <td>R$ <?= number_format((float)$item['unit_price'], 2, ',', '.') ?></td>
                                    <td>
                                        <div class="qty-control">
                                            <button type="button" class="btn-qty-sub" onclick="updateCartItem(<?= $item['album_id'] ?>, '<?= $item['format_type'] ?>', <?= $item['quantity'] - 1 ?>)">-</button>
                                            <span class="qty-val"><?= (int)$item['quantity'] ?></span>
                                            <button type="button" class="btn-qty-add" onclick="updateCartItem(<?= $item['album_id'] ?>, '<?= $item['format_type'] ?>', <?= $item['quantity'] + 1 ?>)" <?= ($item['quantity'] >= $item['available_stock']) ? 'disabled' : '' ?>>+</button>
                                        </div>
                                    </td>
                                    <td class="subtotal-cell"><strong>R$ <?= number_format((float)$item['subtotal'], 2, ',', '.') ?></strong></td>
                                    <td>
                                        <button type="button" class="btn-remove-item" title="Remover Item" onclick="removeCartItem(<?= $item['album_id'] ?>, '<?= $item['format_type'] ?>')">
                                            🗑️
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Resumo e Endereço de Entrega -->
            <div class="cart-summary-column">
                <!-- Endereço de Entrega -->
                <div class="summary-card address-box">
                    <h3>📍 Endereço de Entrega</h3>
                    <?php if (!empty($user['street']) && !empty($user['number']) && !empty($user['neighborhood'])): ?>
                        <div class="address-preview">
                            <p><strong>Rua/Av:</strong> <?= htmlspecialchars($user['street']) ?>, nº <?= htmlspecialchars($user['number']) ?></p>
                            <p><strong>Bairro:</strong> <?= htmlspecialchars($user['neighborhood']) ?></p>
                            <button type="button" class="btn-toggle-address" onclick="document.getElementById('addressForm').classList.toggle('hidden');">Alterar Endereço</button>
                        </div>
                    <?php else: ?>
                        <p class="address-alert">⚠️ Você ainda não cadastrou um endereço de entrega.</p>
                    <?php endif; ?>

                    <form id="addressForm" action="/carrinho/endereco" method="POST" class="<?= (!empty($user['street'])) ? 'hidden' : '' ?> address-form">
                        <div class="form-group">
                            <label for="street">Logradouro / Rua</label>
                            <input type="text" id="street" name="street" value="<?= htmlspecialchars($user['street'] ?? '') ?>" required placeholder="Ex: Av. Presidente Vargas">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="number">Número</label>
                                <input type="text" id="number" name="number" value="<?= htmlspecialchars($user['number'] ?? '') ?>" required placeholder="Ex: 100">
                            </div>
                            <div class="form-group">
                                <label for="neighborhood">Bairro</label>
                                <input type="text" id="neighborhood" name="neighborhood" value="<?= htmlspecialchars($user['neighborhood'] ?? '') ?>" required placeholder="Ex: Centro">
                            </div>
                        </div>
                        <button type="submit" class="btn-save-address">Salvar Endereço</button>
                    </form>
                </div>

                <!-- Resumo de Valores -->
                <div class="summary-card total-box">
                    <h3>Resumo do Pedido</h3>
                    <div class="summary-line">
                        <span>Subtotal</span>
                        <span id="summarySubtotal">R$ <?= number_format($total, 2, ',', '.') ?></span>
                    </div>
                    <div class="summary-line">
                        <span>Frete</span>
                        <span class="free-shipping">GRÁTIS</span>
                    </div>
                    <hr class="summary-divider">
                    <div class="summary-line total-line">
                        <span>Total</span>
                        <span id="summaryTotal">R$ <?= number_format($total, 2, ',', '.') ?></span>
                    </div>

                    <?php if (!empty($user['street']) && !empty($user['number']) && !empty($user['neighborhood'])): ?>
                        <a href="/checkout" class="btn-proceed-checkout">Avançar para o Pagamento &rarr;</a>
                    <?php else: ?>
                        <button type="button" class="btn-proceed-checkout disabled" onclick="alert('Por favor, informe e salve seu endereço de entrega antes de continuar.');">
                            Avançar para o Pagamento
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
async function updateCartItem(albumId, formatType, quantity) {
    try {
        const formData = new FormData();
        formData.append('album_id', albumId);
        formData.append('format_type', formatType);
        formData.append('quantity', quantity);

        const response = await fetch('/carrinho/atualizar', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();
        if (data.status === 'success') {
            window.location.reload();
        } else {
            alert(data.message || 'Erro ao atualizar quantidade.');
        }
    } catch (err) {
        console.error(err);
        window.location.reload();
    }
}

async function removeCartItem(albumId, formatType) {
    if (!confirm('Deseja realmente remover este item do carrinho?')) return;

    try {
        const formData = new FormData();
        formData.append('album_id', albumId);
        formData.append('format_type', formatType);

        const response = await fetch('/carrinho/remover', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();
        if (data.status === 'success') {
            window.location.reload();
        }
    } catch (err) {
        console.error(err);
        window.location.reload();
    }
}
</script>

<style>
    .cart-page-container {
        padding: 2rem 5%;
        max-width: 1200px;
        margin: 0 auto;
    }
    .cart-title {
        color: var(--cor-primaria, #fcc986);
        margin-bottom: 2rem;
    }
    .cart-empty-box {
        text-align: center;
        background: #1e1e1e;
        border: 1px solid #2d2d2d;
        border-radius: 12px;
        padding: 4rem 2rem;
    }
    .empty-cart-icon {
        font-size: 3.5rem;
        margin-bottom: 1rem;
    }
    .btn-browse-catalog {
        display: inline-block;
        margin-top: 1.5rem;
        background: var(--cor-primaria, #fcc986);
        color: #121212;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
    }
    .cart-layout-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
    }
    @media (max-width: 900px) {
        .cart-layout-grid {
            grid-template-columns: 1fr;
        }
    }
    .cart-items-card, .summary-card {
        background: #1e1e1e;
        border: 1px solid #2d2d2d;
        border-radius: 12px;
        padding: 1.5rem;
    }
    .cart-table {
        width: 100%;
        border-collapse: collapse;
    }
    .cart-table th, .cart-table td {
        padding: 1rem 0.5rem;
        border-bottom: 1px solid #2a2a2a;
        text-align: left;
    }
    .cart-table th {
        color: #aaa;
        font-size: 0.85rem;
        text-transform: uppercase;
    }
    .cart-thumb {
        width: 50px;
        height: 50px;
        border-radius: 6px;
        object-fit: cover;
    }
    .product-cell {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .product-artist {
        display: block;
        font-size: 0.8rem;
        color: #888;
    }
    .badge-format {
        background: #2a2a2a;
        color: var(--cor-primaria, #fcc986);
        padding: 0.2rem 0.5rem;
        border-radius: 4px;
        font-size: 0.8rem;
    }
    .qty-control {
        display: inline-flex;
        align-items: center;
        background: #141414;
        border-radius: 6px;
        border: 1px solid #333;
    }
    .btn-qty-sub, .btn-qty-add {
        background: transparent;
        border: none;
        color: #fff;
        padding: 0.2rem 0.6rem;
        cursor: pointer;
        font-weight: 700;
    }
    .btn-qty-sub:disabled, .btn-qty-add:disabled {
        opacity: 0.3;
        cursor: not-allowed;
    }
    .qty-val {
        padding: 0 0.5rem;
        font-size: 0.9rem;
    }
    .btn-remove-item {
        background: transparent;
        border: none;
        cursor: pointer;
        font-size: 1.1rem;
        opacity: 0.7;
    }
    .btn-remove-item:hover { opacity: 1; }
    .cart-summary-column {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    .summary-card h3 {
        color: #ddd;
        margin-bottom: 1rem;
        font-size: 1.1rem;
    }
    .summary-line {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.75rem;
        color: #aaa;
    }
    .free-shipping {
        color: #4caf50;
        font-weight: 600;
    }
    .summary-divider {
        border: none;
        border-top: 1px solid #2a2a2a;
        margin: 1rem 0;
    }
    .total-line {
        color: #fff;
        font-size: 1.25rem;
        font-weight: 700;
    }
    .btn-proceed-checkout {
        display: block;
        width: 100%;
        text-align: center;
        background: var(--cor-primaria, #fcc986);
        color: #121212;
        padding: 0.85rem;
        border-radius: 8px;
        font-weight: 700;
        text-decoration: none;
        border: none;
        margin-top: 1.5rem;
        cursor: pointer;
    }
    .btn-proceed-checkout.disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    .btn-toggle-address {
        background: transparent;
        color: var(--cor-primaria, #fcc986);
        border: none;
        padding: 0;
        font-size: 0.85rem;
        cursor: pointer;
        text-decoration: underline;
        margin-top: 0.5rem;
    }
    .address-form {
        margin-top: 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }
    .address-form.hidden {
        display: none;
    }
    .form-row {
        display: flex;
        gap: 0.5rem;
    }
    .btn-save-address {
        background: #2a2a2a;
        color: #fff;
        border: 1px solid #444;
        padding: 0.6rem;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
    }
    .btn-save-address:hover { background: #333; }
</style>

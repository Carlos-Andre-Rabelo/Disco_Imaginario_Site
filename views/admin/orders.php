<div class="admin-orders-container">
    <div class="admin-orders-header">
        <a href="/" class="btn-back">&larr; Voltar ao Catálogo</a>
        <h2>Gestão Centralizada de Pedidos</h2>
        <p>Acompanhe e atualize o status dos pedidos dos clientes em tempo real.</p>
    </div>

    <div class="orders-kanban-board">
        <!-- Coluna: Processando -->
        <div class="kanban-column">
            <div class="kanban-column-header header-processing">
                <h3>Processando</h3>
                <span class="count-badge"><?= count($pedidos_processando) ?></span>
            </div>
            <div class="kanban-cards-list">
                <?php if (empty($pedidos_processando)): ?>
                    <div class="empty-column">Nenhum pedido processando.</div>
                <?php else: ?>
                    <?php foreach ($pedidos_processando as $pedido): ?>
                        <div class="kanban-order-card" id="order-card-<?= (int)$pedido['id'] ?>">
                            <div class="card-top">
                                <span class="order-id">#<?= (int)$pedido['id'] ?></span>
                                <span class="order-time"><?= date('d/m/Y H:i', strtotime($pedido['created_at'])) ?></span>
                            </div>
                            <div class="client-detail">
                                <strong><?= htmlspecialchars($pedido['client_name'] ?? 'Cliente') ?></strong>
                                <span><?= htmlspecialchars($pedido['client_email'] ?? '') ?></span>
                            </div>
                            <div class="items-list-snippet">
                                <?php foreach ($pedido['items'] as $item): ?>
                                    <div class="item-line">
                                        <span><?= htmlspecialchars($item['album_title']) ?> (<?= ucfirst($item['format_type']) ?>)</span>
                                        <strong>&times; <?= (int)$item['quantity'] ?></strong>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="shipping-info">
                                📍 <?= htmlspecialchars($pedido['shipping_street'] ?? '') ?>, <?= htmlspecialchars($pedido['shipping_number'] ?? '') ?> - <?= htmlspecialchars($pedido['shipping_neighborhood'] ?? '') ?>
                            </div>
                            <div class="card-bottom">
                                <span class="total-val">R$ <?= number_format((float)$pedido['total_amount'], 2, ',', '.') ?></span>
                                <button type="button" class="btn-status-action btn-prep" onclick="updateOrderStatus(<?= (int)$pedido['id'] ?>, 'em preparação')">
                                    Iniciar Preparação &rarr;
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Coluna: Em Preparação -->
        <div class="kanban-column">
            <div class="kanban-column-header header-prep">
                <h3>Em Preparação</h3>
                <span class="count-badge"><?= count($pedidos_em_preparacao) ?></span>
            </div>
            <div class="kanban-cards-list">
                <?php if (empty($pedidos_em_preparacao)): ?>
                    <div class="empty-column">Nenhum pedido em preparação.</div>
                <?php else: ?>
                    <?php foreach ($pedidos_em_preparacao as $pedido): ?>
                        <div class="kanban-order-card" id="order-card-<?= (int)$pedido['id'] ?>">
                            <div class="card-top">
                                <span class="order-id">#<?= (int)$pedido['id'] ?></span>
                                <span class="order-time"><?= date('d/m/Y H:i', strtotime($pedido['created_at'])) ?></span>
                            </div>
                            <div class="client-detail">
                                <strong><?= htmlspecialchars($pedido['client_name'] ?? 'Cliente') ?></strong>
                                <span><?= htmlspecialchars($pedido['client_email'] ?? '') ?></span>
                            </div>
                            <div class="items-list-snippet">
                                <?php foreach ($pedido['items'] as $item): ?>
                                    <div class="item-line">
                                        <span><?= htmlspecialchars($item['album_title']) ?> (<?= ucfirst($item['format_type']) ?>)</span>
                                        <strong>&times; <?= (int)$item['quantity'] ?></strong>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="shipping-info">
                                📍 <?= htmlspecialchars($pedido['shipping_street'] ?? '') ?>, <?= htmlspecialchars($pedido['shipping_number'] ?? '') ?> - <?= htmlspecialchars($pedido['shipping_neighborhood'] ?? '') ?>
                            </div>
                            <div class="card-bottom">
                                <span class="total-val">R$ <?= number_format((float)$pedido['total_amount'], 2, ',', '.') ?></span>
                                <button type="button" class="btn-status-action btn-ship" onclick="promptTrackingAndShip(<?= (int)$pedido['id'] ?>)">
                                    Despachar Pedido 🚚
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Coluna: Pedido Enviado -->
        <div class="kanban-column">
            <div class="kanban-column-header header-shipped">
                <h3>Enviados</h3>
                <span class="count-badge"><?= count($pedidos_enviados) ?></span>
            </div>
            <div class="kanban-cards-list">
                <?php if (empty($pedidos_enviados)): ?>
                    <div class="empty-column">Nenhum pedido enviado.</div>
                <?php else: ?>
                    <?php foreach ($pedidos_enviados as $pedido): ?>
                        <div class="kanban-order-card card-completed" id="order-card-<?= (int)$pedido['id'] ?>">
                            <div class="card-top">
                                <span class="order-id">#<?= (int)$pedido['id'] ?></span>
                                <span class="order-time"><?= date('d/m/Y H:i', strtotime($pedido['created_at'])) ?></span>
                            </div>
                            <div class="client-detail">
                                <strong><?= htmlspecialchars($pedido['client_name'] ?? 'Cliente') ?></strong>
                                <span><?= htmlspecialchars($pedido['client_email'] ?? '') ?></span>
                            </div>
                            <div class="items-list-snippet">
                                <?php foreach ($pedido['items'] as $item): ?>
                                    <div class="item-line">
                                        <span><?= htmlspecialchars($item['album_title']) ?></span>
                                        <strong>&times; <?= (int)$item['quantity'] ?></strong>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <?php if (!empty($pedido['tracking_code'])): ?>
                                <div class="tracking-tag">
                                    📦 Rastreio: <strong><?= htmlspecialchars($pedido['tracking_code']) ?></strong>
                                </div>
                            <?php endif; ?>
                            <div class="card-bottom">
                                <span class="total-val">R$ <?= number_format((float)$pedido['total_amount'], 2, ',', '.') ?></span>
                                <span class="badge-success-done">✓ Enviado</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
async function updateOrderStatus(orderId, newStatus, trackingCode = null) {
    const formData = new FormData();
    formData.append('order_id', orderId);
    formData.append('status', newStatus);
    if (trackingCode) {
        formData.append('tracking_code', trackingCode);
    }

    try {
        const response = await fetch('/admin/pedidos/status', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();

        if (data.status === 'success') {
            window.location.reload();
        } else {
            alert(data.message || 'Erro ao atualizar status.');
        }
    } catch (err) {
        console.error(err);
        alert('Erro de comunicação com o servidor.');
    }
}

function promptTrackingAndShip(orderId) {
    const code = prompt('Informe o Código de Rastreio dos Correios/Transportadora:');
    if (code && code.trim() !== '') {
        updateOrderStatus(orderId, 'pedido enviado', code.trim());
    } else if (code !== null) {
        alert('O código de rastreio é obrigatório para despachar o pedido.');
    }
}
</script>

<style>
    .admin-orders-container {
        padding: 2rem 5%;
        max-width: 1400px;
        margin: 0 auto;
    }
    .admin-orders-header {
        margin-bottom: 2rem;
    }
    .admin-orders-header h2 {
        color: #fff;
        margin-bottom: 0.25rem;
    }
    .admin-orders-header p {
        color: #888;
        font-size: 0.9rem;
    }
    .orders-kanban-board {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 1.5rem;
    }
    @media (max-width: 1024px) {
        .orders-kanban-board { grid-template-columns: 1fr; }
    }
    .kanban-column {
        background: #181818;
        border: 1px solid #282828;
        border-radius: 12px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .kanban-column-header {
        padding: 1rem 1.25rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid;
    }
    .kanban-column-header h3 {
        font-size: 1.05rem;
        color: #fff;
    }
    .count-badge {
        background: rgba(255,255,255,0.2);
        color: #fff;
        padding: 0.2rem 0.6rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 700;
    }
    .header-processing { border-color: #ff9800; background: rgba(255, 152, 0, 0.1); }
    .header-prep { border-color: #03a9f4; background: rgba(3, 169, 244, 0.1); }
    .header-shipped { border-color: #4caf50; background: rgba(76, 175, 80, 0.1); }

    .kanban-cards-list {
        padding: 1rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
        flex: 1;
    }
    .empty-column {
        text-align: center;
        padding: 3rem 1rem;
        color: #666;
        font-size: 0.9rem;
    }
    .kanban-order-card {
        background: #202020;
        border: 1px solid #303030;
        border-radius: 8px;
        padding: 1.25rem;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }
    .card-completed { opacity: 0.9; }
    .card-top {
        display: flex;
        justify-content: space-between;
        font-size: 0.85rem;
    }
    .order-id {
        font-weight: 700;
        color: var(--cor-primaria, #fcc986);
    }
    .order-time { color: #888; }
    .client-detail {
        display: flex;
        flex-direction: column;
        font-size: 0.9rem;
    }
    .client-detail span { color: #888; font-size: 0.8rem; }
    .items-list-snippet {
        background: #141414;
        padding: 0.6rem;
        border-radius: 6px;
        font-size: 0.8rem;
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }
    .item-line {
        display: flex;
        justify-content: space-between;
        color: #ccc;
    }
    .shipping-info {
        font-size: 0.8rem;
        color: #999;
    }
    .tracking-tag {
        background: rgba(76, 175, 80, 0.15);
        color: #81c784;
        padding: 0.4rem 0.6rem;
        border-radius: 4px;
        font-size: 0.8rem;
    }
    .card-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #2a2a2a;
        padding-top: 0.75rem;
        margin-top: 0.25rem;
    }
    .total-val {
        font-weight: 700;
        color: #fff;
    }
    .btn-status-action {
        border: none;
        padding: 0.4rem 0.8rem;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.8rem;
        cursor: pointer;
        transition: opacity 0.2s;
    }
    .btn-status-action:hover { opacity: 0.9; }
    .btn-prep { background: #0288d1; color: #fff; }
    .btn-ship { background: #2e7d32; color: #fff; }
    .badge-success-done {
        color: #4caf50;
        font-weight: 600;
        font-size: 0.85rem;
    }
</style>

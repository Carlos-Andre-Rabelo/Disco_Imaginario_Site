<div class="orders-page-container">
    <h2 class="orders-title">Meus Pedidos</h2>

    <?php if (empty($orders)): ?>
        <div class="orders-empty-card">
            <p>Você ainda não realizou nenhum pedido.</p>
            <a href="/" class="btn-shop-now">Comprar Discos</a>
        </div>
    <?php else: ?>
        <div class="orders-list">
            <?php foreach ($orders as $order): ?>
                <div class="order-card">
                    <div class="order-card-header">
                        <div>
                            <span class="order-number">Pedido #<?= (int)$order['id'] ?></span>
                            <span class="order-date"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></span>
                        </div>
                        <div>
                            <span class="status-badge status-<?= strtolower(str_replace([' ', 'ç', 'ã'], ['-', 'c', 'a'], $order['status'])) ?>">
                                <?= htmlspecialchars(ucfirst($order['status'])) ?>
                            </span>
                        </div>
                    </div>

                    <div class="order-card-body">
                        <div class="order-items-grid">
                            <?php foreach ($order['items'] as $item): ?>
                                <div class="order-item-row">
                                    <div class="order-item-info">
                                        <strong><?= htmlspecialchars($item['album_title']) ?></strong>
                                        <span class="order-item-format">Formato: <?= ucfirst(str_replace('_', ' ', $item['format_type'])) ?> &times; <?= (int)$item['quantity'] ?></span>
                                    </div>
                                    <div class="order-item-price">
                                        R$ <?= number_format((float)($item['unit_price'] * $item['quantity']), 2, ',', '.') ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <?php if (!empty($order['tracking_code'])): ?>
                            <div class="tracking-info-box">
                                <strong>Código de Rastreio:</strong> 
                                <span class="tracking-code"><?= htmlspecialchars($order['tracking_code']) ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="order-card-footer">
                            <div class="shipping-address-snippet">
                                <strong>Entrega:</strong> <?= htmlspecialchars($order['shipping_street'] ?? '') ?>, nº <?= htmlspecialchars($order['shipping_number'] ?? '') ?> - <?= htmlspecialchars($order['shipping_neighborhood'] ?? '') ?>
                            </div>
                            <div class="order-total-amount">
                                Total: <strong>R$ <?= number_format((float)$order['total_amount'], 2, ',', '.') ?></strong>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
    .orders-page-container {
        padding: 2rem 5%;
        max-width: 900px;
        margin: 0 auto;
    }
    .orders-title {
        color: var(--cor-primaria, #fcc986);
        margin-bottom: 2rem;
    }
    .orders-empty-card {
        text-align: center;
        background: #1e1e1e;
        border: 1px solid #2d2d2d;
        border-radius: 12px;
        padding: 3rem;
        color: #888;
    }
    .btn-shop-now {
        display: inline-block;
        margin-top: 1rem;
        background: var(--cor-primaria, #fcc986);
        color: #121212;
        padding: 0.6rem 1.2rem;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
    }
    .orders-list {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    .order-card {
        background: #1e1e1e;
        border: 1px solid #2d2d2d;
        border-radius: 12px;
        overflow: hidden;
    }
    .order-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #181818;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #282828;
    }
    .order-number {
        font-weight: 700;
        color: #fff;
        margin-right: 1rem;
    }
    .order-date {
        color: #888;
        font-size: 0.85rem;
    }
    .status-badge {
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
    }
    .status-processando { background: #e65100; color: #fff; }
    .status-em-preparacao { background: #0277bd; color: #fff; }
    .status-pedido-enviado { background: #2e7d32; color: #fff; }
    .status-entregue { background: #1565c0; color: #fff; }
    .status-cancelado { background: #c62828; color: #fff; }
    .order-card-body {
        padding: 1.5rem;
    }
    .order-items-grid {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
    }
    .order-item-row {
        display: flex;
        justify-content: space-between;
        border-bottom: 1px solid #252525;
        padding-bottom: 0.5rem;
    }
    .order-item-format {
        display: block;
        font-size: 0.8rem;
        color: #888;
    }
    .tracking-info-box {
        background: rgba(46, 125, 50, 0.15);
        border: 1px solid rgba(46, 125, 50, 0.4);
        padding: 0.75rem 1rem;
        border-radius: 6px;
        margin-bottom: 1rem;
        color: #a5d6a7;
        font-size: 0.9rem;
    }
    .tracking-code {
        font-family: monospace;
        font-weight: 700;
        background: #111;
        padding: 0.2rem 0.5rem;
        border-radius: 4px;
        margin-left: 0.5rem;
    }
    .order-card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #282828;
        padding-top: 1rem;
        font-size: 0.9rem;
        color: #aaa;
    }
    .order-total-amount {
        font-size: 1.1rem;
        color: #fff;
    }
    .order-total-amount strong {
        color: var(--cor-primaria, #fcc986);
    }
</style>

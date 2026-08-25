<div class="checkout-page-container">
    <div class="checkout-card">
        <h2 class="checkout-title">Finalizar Pedido com Stripe</h2>
        <p class="checkout-subtitle">Você será redirecionado para a página segura de pagamento do Stripe Checkout.</p>

        <div class="checkout-items-summary">
            <h3>Itens a pagar:</h3>
            <ul>
                <?php foreach ($cartItems as $item): ?>
                    <li>
                        <span><?= htmlspecialchars($item['album_title']) ?> (<?= ucfirst((string)$item['format_type']) ?>) &times; <?= (int)$item['quantity'] ?></span>
                        <strong>R$ <?= number_format((float)$item['subtotal'], 2, ',', '.') ?></strong>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="checkout-total-line">
                <span>Total a Pagar:</span>
                <strong>R$ <?= number_format($total, 2, ',', '.') ?></strong>
            </div>
        </div>

        <div class="checkout-shipping-summary">
            <h3>Endereço de Entrega:</h3>
            <p><?= htmlspecialchars($user['street']) ?>, nº <?= htmlspecialchars($user['number']) ?> - <?= htmlspecialchars($user['neighborhood']) ?></p>
        </div>

        <form action="/checkout/processar" method="POST">
            <button type="submit" class="btn-pay-stripe">
                💳 Pagar com Cartão (Stripe Sandbox)
            </button>
        </form>

        <div class="sandbox-hints">
            <p><strong>Modo de Demonstração (Sandbox):</strong></p>
            <p>Utilize o cartão de teste: <code>4242 4242 4242 4242</code> | Qualquer data futura | CVC <code>123</code></p>
        </div>
    </div>
</div>

<style>
    .checkout-page-container {
        display: flex;
        justify-content: center;
        padding: 3rem 1rem;
    }
    .checkout-card {
        background: #1e1e1e;
        border: 1px solid #2d2d2d;
        border-radius: 12px;
        padding: 2.5rem;
        width: 100%;
        max-width: 600px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.5);
    }
    .checkout-title {
        color: var(--cor-primaria, #fcc986);
        margin-bottom: 0.5rem;
    }
    .checkout-subtitle {
        color: #aaa;
        font-size: 0.9rem;
        margin-bottom: 2rem;
    }
    .checkout-items-summary, .checkout-shipping-summary {
        background: #141414;
        border-radius: 8px;
        padding: 1.25rem;
        margin-bottom: 1.5rem;
    }
    .checkout-items-summary h3, .checkout-shipping-summary h3 {
        font-size: 1rem;
        color: #ddd;
        margin-bottom: 0.75rem;
    }
    .checkout-items-summary ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .checkout-items-summary li {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        border-bottom: 1px solid #222;
        font-size: 0.9rem;
        color: #bbb;
    }
    .checkout-total-line {
        display: flex;
        justify-content: space-between;
        padding-top: 1rem;
        font-size: 1.2rem;
        color: #fff;
    }
    .checkout-total-line strong {
        color: var(--cor-primaria, #fcc986);
    }
    .btn-pay-stripe {
        width: 100%;
        background: #635bff;
        color: #fff;
        border: none;
        padding: 1rem;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.2s;
    }
    .btn-pay-stripe:hover {
        background: #5348eb;
    }
    .sandbox-hints {
        margin-top: 1.5rem;
        background: #242424;
        padding: 0.75rem 1rem;
        border-radius: 6px;
        font-size: 0.8rem;
        color: #aaa;
    }
    .sandbox-hints code {
        color: var(--cor-primaria, #fcc986);
        background: #181818;
        padding: 0.1rem 0.4rem;
        border-radius: 4px;
    }
</style>

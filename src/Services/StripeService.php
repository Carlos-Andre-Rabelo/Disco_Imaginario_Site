<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Env;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use RuntimeException;

class StripeService
{
    private string $secretKey;

    public function __construct()
    {
        $this->secretKey = Env::get('STRIPE_SECRET_KEY', '');
        if (!empty($this->secretKey)) {
            Stripe::setApiKey($this->secretKey);
        }
    }

    public function createCheckoutSession(int $userId, array $cartItems, string $baseUrl): string
    {
        if (empty($this->secretKey) || str_starts_with($this->secretKey, 'sk_test_mock')) {
            // Modo de demonstração / Mock se nenhuma chave real tiver sido informada
            // Redireciona diretamente para a rota de sucesso para testes de fluxo
            return "{$baseUrl}/checkout/success?session_id=mock_session_" . uniqid();
        }

        $lineItems = [];

        foreach ($cartItems as $item) {
            $precoCentavos = (int)round(((float)$item['unit_price']) * 100);

            $lineItems[] = [
                'price_data' => [
                    'currency' => 'brl',
                    'product_data' => [
                        'name' => $item['album_title'] . ' (' . ucfirst((string)$item['format_type']) . ')',
                    ],
                    'unit_amount' => $precoCentavos,
                ],
                'quantity' => (int)$item['quantity'],
            ];
        }

        $session = StripeSession::create([
            'payment_method_types' => ['card'],
            'line_items' => $lineItems,
            'mode' => 'payment',
            'success_url' => $baseUrl . '/checkout/success?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => $baseUrl . '/carrinho?error=cancelado',
            'metadata' => [
                'user_id' => $userId
            ]
        ]);

        return $session->url;
    }

    public function verifySession(string $sessionId): array
    {
        if (str_starts_with($sessionId, 'mock_session_')) {
            return [
                'payment_status' => 'paid',
                'id' => $sessionId,
                'user_id' => null
            ];
        }

        if (empty($this->secretKey)) {
            throw new RuntimeException("Chave do Stripe não configurada.");
        }

        $session = StripeSession::retrieve($sessionId);
        if ($session->payment_status !== 'paid') {
            throw new RuntimeException("Pagamento não foi confirmado pelo Stripe.");
        }

        return [
            'payment_status' => $session->payment_status,
            'id' => $session->id,
            'user_id' => $session->metadata->user_id ?? null
        ];
    }
}

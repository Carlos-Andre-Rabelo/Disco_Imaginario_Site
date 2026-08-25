<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Env;
use App\Models\Cart;
use App\Models\User;
use App\Models\Order;
use App\Services\StripeService;

class CheckoutController extends Controller
{
    public function index(): void
    {
        $this->requireClient();
        $userId = Session::getUserId();

        $cartItems = Cart::getItems($userId);
        if (empty($cartItems)) {
            Session::setFlash('warning', 'Seu carrinho está vazio.');
            $this->redirect('/carrinho');
        }

        $user = User::findById($userId);
        if (empty($user['street']) || empty($user['number']) || empty($user['neighborhood'])) {
            Session::setFlash('warning', 'Por favor, informe seu endereço de entrega antes de finalizar a compra.');
            $this->redirect('/carrinho');
        }

        $total = Cart::getTotal($userId);

        $this->render('cart.checkout', [
            'title' => 'Revisão do Pedido - ēkhos',
            'cartItems' => $cartItems,
            'total' => $total,
            'user' => $user
        ]);
    }

    public function process(): void
    {
        $this->requireClient();
        $userId = Session::getUserId();

        $cartItems = Cart::getItems($userId);
        if (empty($cartItems)) {
            Session::setFlash('error', 'Seu carrinho está vazio.');
            $this->redirect('/carrinho');
        }

        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8080';
        $baseUrl = Env::get('APP_URL') ?: "{$protocol}://{$host}";

        $stripeService = new StripeService();

        try {
            $checkoutUrl = $stripeService->createCheckoutSession($userId, $cartItems, $baseUrl);
            $this->redirect($checkoutUrl);
        } catch (\Exception $e) {
            Session::setFlash('error', 'Erro ao iniciar pagamento no Stripe: ' . $e->getMessage());
            $this->redirect('/checkout');
        }
    }

    public function success(): void
    {
        $this->requireClient();
        $userId = Session::getUserId();

        $sessionId = $_GET['session_id'] ?? '';
        if (empty($sessionId)) {
            $this->redirect('/');
        }

        $stripeService = new StripeService();

        try {
            $sessionData = $stripeService->verifySession($sessionId);
            $orderId = Order::createFromCart($userId, (string)$sessionData['id']);

            Session::setFlash('success', "Pagamento confirmado via Stripe! Pedido #{$orderId} registrado com sucesso.");
            $this->redirect('/pedidos');

        } catch (\Exception $e) {
            Session::setFlash('error', 'Erro ao confirmar pedido: ' . $e->getMessage());
            $this->redirect('/carrinho');
        }
    }
}

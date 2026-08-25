<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Cart;
use App\Models\User;

class CartController extends Controller
{
    public function index(): void
    {
        $this->requireClient();
        $userId = Session::getUserId();

        $cartItems = Cart::getItems($userId);
        $total = Cart::getTotal($userId);
        $user = User::findById($userId);

        $this->render('cart.index', [
            'title' => 'Carrinho de Compras - ēkhos',
            'cartItems' => $cartItems,
            'total' => $total,
            'user' => $user
        ]);
    }

    public function add(): void
    {
        if (!Session::isLoggedIn() || !Session::isClient()) {
            $this->json(['status' => 'error', 'message' => 'Faça login como cliente para adicionar itens ao carrinho.'], 401);
        }

        $userId = Session::getUserId();
        $albumId = (int)($_POST['album_id'] ?? 0);
        $formatType = trim((string)($_POST['format_type'] ?? ''));
        $quantity = (int)($_POST['quantity'] ?? 1);

        if ($albumId <= 0 || empty($formatType) || $quantity <= 0) {
            $this->json(['status' => 'error', 'message' => 'Dados inválidos para adicionar ao carrinho.'], 400);
        }

        $success = Cart::addItem($userId, $albumId, $formatType, $quantity);

        if ($success) {
            $cartCount = Cart::countItems($userId);
            $this->json([
                'status' => 'success',
                'message' => 'Item adicionado ao carrinho!',
                'cartCount' => $cartCount
            ]);
        } else {
            $this->json(['status' => 'error', 'message' => 'Estoque insuficiente ou formato indisponível.'], 400);
        }
    }

    public function update(): void
    {
        $this->requireClient();
        $userId = Session::getUserId();

        $albumId = (int)($_POST['album_id'] ?? 0);
        $formatType = trim((string)($_POST['format_type'] ?? ''));
        $quantity = (int)($_POST['quantity'] ?? 1);

        $success = Cart::updateQuantity($userId, $albumId, $formatType, $quantity);

        if ($success) {
            $cartItems = Cart::getItems($userId);
            $total = Cart::getTotal($userId);
            $cartCount = Cart::countItems($userId);

            $this->json([
                'status' => 'success',
                'cartItems' => $cartItems,
                'total' => number_format($total, 2, ',', '.'),
                'cartCount' => $cartCount
            ]);
        } else {
            $this->json(['status' => 'error', 'message' => 'Não foi possível atualizar a quantidade.'], 400);
        }
    }

    public function remove(): void
    {
        $this->requireClient();
        $userId = Session::getUserId();

        $albumId = (int)($_POST['album_id'] ?? 0);
        $formatType = trim((string)($_POST['format_type'] ?? ''));

        $success = Cart::removeItem($userId, $albumId, $formatType);

        if ($success) {
            $total = Cart::getTotal($userId);
            $cartCount = Cart::countItems($userId);

            $this->json([
                'status' => 'success',
                'message' => 'Item removido do carrinho.',
                'total' => number_format($total, 2, ',', '.'),
                'cartCount' => $cartCount
            ]);
        } else {
            $this->json(['status' => 'error', 'message' => 'Erro ao remover item.'], 400);
        }
    }

    public function saveAddress(): void
    {
        $this->requireClient();
        $userId = Session::getUserId();

        $street = trim((string)($_POST['street'] ?? ''));
        $number = trim((string)($_POST['number'] ?? ''));
        $neighborhood = trim((string)($_POST['neighborhood'] ?? ''));

        if (empty($street) || empty($number) || empty($neighborhood)) {
            Session::setFlash('error', 'Todos os campos de endereço são obrigatórios.');
            $this->redirect('/carrinho');
        }

        User::updateAddress($userId, $street, $number, $neighborhood);
        Session::setFlash('success', 'Endereço de entrega atualizado!');
        $this->redirect('/carrinho');
    }
}

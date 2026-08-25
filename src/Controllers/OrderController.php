<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Order;

class OrderController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $userId = Session::getUserId();

        if (Session::isAdmin()) {
            $allOrders = Order::all();

            $pedidosProcessando = [];
            $pedidosEmPreparacao = [];
            $pedidosEnviados = [];

            foreach ($allOrders as $order) {
                if ($order['status'] === 'em preparação') {
                    $pedidosEmPreparacao[] = $order;
                } elseif ($order['status'] === 'pedido enviado') {
                    $pedidosEnviados[] = $order;
                } else {
                    $pedidosProcessando[] = $order;
                }
            }

            $this->render('admin.orders', [
                'title' => 'Gestão de Pedidos - Painel Administrativo',
                'pedidos_processando' => $pedidosProcessando,
                'pedidos_em_preparacao' => $pedidosEmPreparacao,
                'pedidos_enviados' => $pedidosEnviados,
                'isAdmin' => true
            ]);
        } else {
            $orders = Order::getByUser($userId);

            $this->render('cart.orders', [
                'title' => 'Meus Pedidos - ēkhos',
                'orders' => $orders,
                'isAdmin' => false
            ]);
        }
    }

    public function updateStatus(): void
    {
        $this->requireAdmin();

        $orderId = (int)($_POST['order_id'] ?? 0);
        $novoStatus = trim((string)($_POST['status'] ?? ''));
        $codigoRastreio = trim((string)($_POST['tracking_code'] ?? ''));

        $validStatuses = ['processando', 'em preparação', 'pedido enviado', 'entregue', 'cancelado'];

        if ($orderId <= 0 || !in_array($novoStatus, $validStatuses)) {
            $this->json(['status' => 'error', 'message' => 'Dados inválidos.'], 400);
        }

        if ($novoStatus === 'pedido enviado' && empty($codigoRastreio)) {
            $this->json(['status' => 'error', 'message' => 'Código de rastreio é obrigatório para enviar o pedido.'], 400);
        }

        $success = Order::updateStatus($orderId, $novoStatus, $codigoRastreio ?: null);

        if ($success) {
            $this->json(['status' => 'success', 'message' => 'Status do pedido atualizado com sucesso!']);
        } else {
            $this->json(['status' => 'error', 'message' => 'Erro ao atualizar pedido no banco de dados.'], 500);
        }
    }
}

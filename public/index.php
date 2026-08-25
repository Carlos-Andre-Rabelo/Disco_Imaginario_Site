<?php
declare(strict_types=1);

// Ponto de entrada único (Front Controller)

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Env;
use App\Core\Session;
use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\CartController;
use App\Controllers\CheckoutController;
use App\Controllers\AdminAlbumController;
use App\Controllers\OrderController;

// Carrega variáveis de ambiente
Env::load(__DIR__ . '/../.env');

// Inicia sessão
Session::start();

// Configura o Router
$router = new Router();

// --- Rotas Públicas & Catálogo ---
$router->get('/', [HomeController::class, 'index']);

// --- Autenticação ---
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);

// --- Carrinho de Compras ---
$router->get('/carrinho', [CartController::class, 'index']);
$router->post('/carrinho/adicionar', [CartController::class, 'add']);
$router->post('/carrinho/atualizar', [CartController::class, 'update']);
$router->post('/carrinho/remover', [CartController::class, 'remove']);
$router->post('/carrinho/endereco', [CartController::class, 'saveAddress']);

// --- Checkout & Pagamento ---
$router->get('/checkout', [CheckoutController::class, 'index']);
$router->post('/checkout/processar', [CheckoutController::class, 'process']);
$router->get('/checkout/success', [CheckoutController::class, 'success']);

// --- Pedidos (Cliente e Admin) ---
$router->get('/pedidos', [OrderController::class, 'index']);
$router->post('/admin/pedidos/status', [OrderController::class, 'updateStatus']);

// --- Painel Administrativo de Álbuns ---
$router->get('/admin/albuns/novo', [AdminAlbumController::class, 'create']);
$router->post('/admin/albuns/novo', [AdminAlbumController::class, 'store']);
$router->get('/admin/albuns/editar/{id}', [AdminAlbumController::class, 'edit']);
$router->post('/admin/albuns/editar/{id}', [AdminAlbumController::class, 'update']);
$router->post('/admin/albuns/excluir/{id}', [AdminAlbumController::class, 'delete']);

// --- Endpoints Modais On-the-Fly (Admin) ---
$router->post('/admin/artistas/rapido', [AdminAlbumController::class, 'quickAddArtist']);
$router->post('/admin/gravadoras/rapido', [AdminAlbumController::class, 'quickAddLabel']);
$router->post('/admin/generos/rapido', [AdminAlbumController::class, 'quickAddGenre']);
$router->post('/admin/fornecedores/rapido', [AdminAlbumController::class, 'quickAddSupplier']);

// Despacha a requisição
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$router->dispatch($requestUri, $requestMethod);

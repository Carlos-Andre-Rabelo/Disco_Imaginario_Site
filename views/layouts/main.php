<?php
use App\Core\Session;
$userRole = Session::isAdmin() ? 'admin' : (Session::isClient() ? 'client' : 'guest');
$cartCount = 0;
if (Session::isClient()) {
    $cartCount = \App\Models\Cart::countItems((int)Session::getUserId());
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'ēkhos - Sua Coleção de Discos') ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS Principal e Módulos -->
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/carrinho.css">
    <link rel="stylesheet" href="/css/pedidos.css">
    <link rel="stylesheet" href="/css/pagamento.css">
</head>
<body data-user-role="<?= $userRole ?>">

    <?php require __DIR__ . '/flash.php'; ?>
    <?php require __DIR__ . '/navbar.php'; ?>

    <main class="main-content">
        <?= $content ?>
    </main>

    <!-- Barra de Navegação para Mobile -->
    <nav class="mobile-nav">
        <a href="/" class="btn-header">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            <span>Início</span>
        </a>
        <?php if ($userRole === 'admin'): ?>
            <a href="/admin/albuns/novo" class="btn-header">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span>Adicionar</span>
            </a>
            <a href="/pedidos" class="btn-header">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg>
                <span>Pedidos</span>
            </a>
        <?php elseif ($userRole === 'client'): ?>
            <a href="/pedidos" class="btn-header">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                <span>Pedidos</span>
            </a>
            <a href="/carrinho" class="btn-header btn-cart">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                <span>Carrinho</span>
            </a>
        <?php else: ?>
            <a href="/login" class="btn-header">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line></svg>
                <span>Login</span>
            </a>
        <?php endif; ?>
    </nav>

    <?php require __DIR__ . '/footer.php'; ?>

    <!-- Modal dos Álbuns (Filho direto de <body> para garantir centralização na viewport e evitar sobreposição de blur) -->
    <div id="album-modal" class="modal-overlay" style="display: none;">
        <div class="modal-content">
            <span class="modal-close" title="Fechar">&times;</span>
            <div class="modal-body-scrollable">
                <div class="modal-body">
                    <img id="modal-capa" src="" alt="Capa do álbum">
                    <div class="modal-details">
                        <h2 id="modal-titulo"></h2>
                        <p id="modal-artista"></p>
                        <div class="modal-meta">
                            <span><strong>Ano:</strong> <span id="modal-ano"></span></span>
                            <span id="modal-genero-display"></span>
                            <span><strong>Gravadora:</strong> <span id="modal-gravadora"></span></span>
                            <span><strong>Duração:</strong> <span id="modal-duracao"></span></span>
                        </div>

                        <h3>Formatos Disponíveis:</h3>
                        <ul id="modal-formatos"></ul>
                        <div id="client-actions" class="client-actions-container"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Container Global para Toasts Flutuantes -->
    <div id="toast-container"></div>

    <!-- JS Principal -->
    <script src="/js/script.js"></script>
</body>
</html>

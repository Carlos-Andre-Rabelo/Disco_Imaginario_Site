<?php
use App\Core\Session;
$isLoggedIn = Session::isLoggedIn();
$isAdmin = Session::isAdmin();
$isClient = Session::isClient();
$userName = Session::getUserName();
?>
<header>
    <div class="header-main">
        <a href="/" class="logo-link" style="text-decoration: none; color: inherit;">
            <h1>ēkhos</h1>
        </a>

        <div class="search-container">
            <input 
                type="search" 
                id="search-bar" 
                placeholder="Buscar por álbum, artista ou gênero..." 
                value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                autocomplete="off"
            >
        </div>
    </div>

    <div class="header-user-actions">
        <?php if ($isLoggedIn): ?>
            <?php if ($isAdmin): ?>
                <a href="/admin/albuns/novo" class="btn-header" style="background-color: var(--cor-primaria); color: var(--cor-fundo); font-weight: 600;">+ Adicionar Álbum</a>
                <a href="/pedidos" class="btn-header">Gerenciar Pedidos</a>
            <?php else: ?>
                <a href="/pedidos" class="btn-header">Meus Pedidos</a>
                <a href="/carrinho" class="btn-header btn-cart">
                    <span>Carrinho</span>
                    <span class="cart-badge" id="cartBadge" style="background: #e53935; color: #fff; border-radius: 10px; padding: 0.1rem 0.5rem; font-size: 0.8rem; margin-left: 0.3rem;"><?= (int)$cartCount ?></span>
                </a>
            <?php endif; ?>

            <div class="user-session">
                <span>Olá, <?= htmlspecialchars($userName ?? 'Usuário') ?>!</span>
                <a href="/logout" class="btn-header btn-logout">Sair</a>
            </div>
        <?php else: ?>
            <a href="/login" class="btn-header">Login</a>
            <a href="/register" class="btn-header" style="background-color: var(--cor-primaria); color: var(--cor-fundo); font-weight: 600;">Cadastrar</a>
        <?php endif; ?>
    </div>
</header>

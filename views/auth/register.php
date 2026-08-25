<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <h2>Criar Conta no ēkhos</h2>
            <p>Junte-se à nossa comunidade de colecionadores de música.</p>
        </div>

        <form action="/register" method="POST" class="auth-form">
            <div class="form-group">
                <label for="name">Nome Completo</label>
                <input type="text" id="name" name="name" required placeholder="Seu nome" autofocus>
            </div>

            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" required placeholder="seu.email@exemplo.com">
            </div>

            <div class="form-group">
                <label for="phone">Telefone (Opcional)</label>
                <input type="tel" id="phone" name="phone" placeholder="(93) 99999-9999">
            </div>

            <div class="form-group">
                <label for="password">Senha</label>
                <input type="password" id="password" name="password" required placeholder="Mínimo 6 caracteres">
            </div>

            <button type="submit" class="btn-auth-submit">Criar Minha Conta</button>
        </form>

        <div class="auth-footer">
            <p>Já possui uma conta? <a href="/login">Entre aqui</a></p>
        </div>
    </div>
</div>

<style>
    .auth-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: calc(100vh - 180px);
        padding: 2rem 1rem;
    }
    .auth-card {
        background: #1e1e1e;
        border: 1px solid #2d2d2d;
        border-radius: 12px;
        padding: 2.5rem 2rem;
        width: 100%;
        max-width: 440px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.5);
    }
    .auth-header {
        text-align: center;
        margin-bottom: 2rem;
    }
    .auth-header h2 {
        color: var(--cor-primaria, #fcc986);
        margin-bottom: 0.5rem;
    }
    .auth-header p {
        color: #aaa;
        font-size: 0.9rem;
    }
    .auth-form {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    .form-group label {
        font-size: 0.9rem;
        color: #ddd;
        font-weight: 500;
    }
    .form-group input {
        background: #141414;
        border: 1px solid #333;
        color: #fff;
        padding: 0.75rem 1rem;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: border-color 0.2s;
    }
    .form-group input:focus {
        outline: none;
        border-color: var(--cor-primaria, #fcc986);
    }
    .btn-auth-submit {
        background: var(--cor-primaria, #fcc986);
        color: #121212;
        border: none;
        padding: 0.85rem;
        border-radius: 8px;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        margin-top: 0.5rem;
        transition: background 0.2s;
    }
    .btn-auth-submit:hover {
        background: #e6b36e;
    }
    .auth-footer {
        text-align: center;
        margin-top: 1.75rem;
        font-size: 0.9rem;
        color: #aaa;
    }
    .auth-footer a {
        color: var(--cor-primaria, #fcc986);
        text-decoration: none;
        font-weight: 600;
    }
</style>

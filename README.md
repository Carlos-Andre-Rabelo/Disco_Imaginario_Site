# ēkhos - Gerenciador de Loja de Discos e CDs
**Desenvolvido por: Carlos André Barroso Rabelo**  
*Universidade Federal do Oeste do Pará (UFOPA) - Ciência da Computação*

---

## 🚀 Sobre o Projeto

**ēkhos** é uma aplicação web moderna para gerenciamento de uma loja de discos e CDs. O sistema conta com arquitetura **MVC (Model-View-Controller)** em PHP orientado a objetos, banco de dados relacional **MySQL com PDO**, isolamento de ambiente com **Docker Compose** e integração completa com **Stripe Sandbox** para simulação de pagamentos.

---

## 🏛️ Nova Arquitetura MVC e Tecnologias

- **Backend**: PHP 8.2+ Orientado a Objetos (PSR-4 Autoloading)
- **Padrão de Projeto**: MVC (Model-View-Controller) com Front Controller único (`public/index.php`) e Router amigável
- **Banco de Dados**: MySQL 8.0 (Relacional com integridade referencial e transações ACID)
- **Containerização**: Docker e Docker Compose (Zero-Config em qualquer SO)
- **Frontend**: HTML5, CSS3 moderno com variáveis customizadas, JavaScript vanilla assíncrono (Fetch/AJAX)
- **Pagamentos**: Stripe Checkout Session API (Modo Sandbox)

### Estrutura do Projeto

```
ekhos/
├── Dockerfile                       # Imagem PHP 8.2 Apache + PDO MySQL + Composer
├── docker-compose.yml               # Orquestração do Servidor Web e MySQL 8.0
├── .env.example                     # Modelo de variáveis de ambiente
├── composer.json                    # Autoload PSR-4 (App\) e dependências
│
├── public/                          # Diretório público raiz do servidor web
│   ├── index.php                    # Front Controller (Ponto de entrada único)
│   ├── .htaccess                    # Regras de reescrita de rotas amigáveis
│   ├── css/                         # Folhas de estilo consolidadas
│   ├── js/                          # Scripts interativos (carrinho AJAX, modais)
│   └── uploads/                     # Imagens e capas dos discos
│
├── src/                             # Código-fonte da aplicação (Namespace App\)
│   ├── Core/                        # Router, Database (PDO), Session, Controller, View, Env
│   ├── Controllers/                 # HomeController, AuthController, CartController, CheckoutController, AdminAlbumController, OrderController
│   ├── Models/                      # User, Album, Artist, Label, Genre, Supplier, Cart, Order
│   └── Services/                    # StripeService
│
├── views/                           # Templates HTML/PHP limpos e organizados
│   ├── layouts/                     # main.php, navbar.php, footer.php, flash.php
│   ├── home/                        # Catálogo e listagem de discos
│   ├── auth/                        # Login e cadastro
│   ├── cart/                        # Carrinho, checkout e meus pedidos
│   └── admin/                       # Cadastro/edição de álbuns e Kanban de pedidos
│
└── database/                        # Migrações e Seeds automáticos
    ├── schema.sql                   # Definição das tabelas relacionais
    ├── migrate.php                  # Criação automatizada das tabelas
    └── seed.php                     # Conversão e importação dos dados existentes
```

---

## ⚡ Como Executar em Qualquer Máquina (1 Comando)

### Pré-requisitos
- Ter o **Docker** e **Docker Desktop** instalados.

### 1. Iniciar os Containers
Na raiz do projeto, execute:
```bash
docker compose up -d --build
```
Isso inicializará automaticamente o servidor Apache na porta `8080` e o banco MySQL na porta `3306`.

### 2. Rodar a Migração e Carga de Dados Inicial
Execute os scripts de migração e sementes dentro do container web:
```bash
# Criação das tabelas relacionais
docker compose exec web php database/migrate.php

# Carga inicial com todos os álbuns, artistas, gravadoras e clientes
docker compose exec web php database/seed.php
```

### 3. Acessar a Aplicação
Abra o navegador e acesse:
👉 **[http://localhost:8080/](http://localhost:8080/)**

---

## 🔑 Credenciais de Acesso

### 👑 Área Administrativa (Admin)
- **E-mail:** `adm@gmail.com`
- **Senha:** `senha123`
*(Permite cadastrar/editar álbuns, gerenciar estoque, criar fornecedores/artistas/gêneros e despachar pedidos com código de rastreio)*.

### 🛒 Área do Cliente
- **E-mail:** `carlosandre@hotmail.com`
- **Senha:** `senha123`
*(Permite adicionar itens ao carrinho, cadastrar endereço de entrega, finalizar compra no Stripe e acompanhar pedidos)*.

---

## 💳 Guia de Teste de Pagamentos (Stripe Sandbox)

Ao clicar em **"Finalizar Pedido"** no carrinho:
1. Você será redirecionado para a página segura de Checkout do Stripe.
2. Utilize o número de cartão de teste:
   - **Cartão:** `4242 4242 4242 4242`
   - **Validade:** Qualquer data futura (ex: `12/30`)
   - **CVC:** `123`
3. Após a confirmação, o pedido é registrado automaticamente no banco MySQL, o estoque é atualizado e o carrinho é esvaziado.

---

## 🛠️ Comandos Úteis do Docker

- **Parar os containers**: `docker compose down`
- **Ver logs da aplicação**: `docker compose logs -f web`
- **Acessar o terminal do container web**: `docker compose exec web bash`
- **Recarregar autoload**: `docker compose exec web composer dump-autoload`
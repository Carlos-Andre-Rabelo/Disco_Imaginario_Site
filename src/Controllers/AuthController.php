<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Session::isLoggedIn()) {
            $this->redirect('/');
        }
        $this->render('auth.login', ['title' => 'Login - ēkhos']);
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            Session::setFlash('error', 'Por favor, preencha todos os campos.');
            $this->redirect('/login');
        }

        $user = User::findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            Session::login($user);
            Session::setFlash('success', 'Bem-vindo de volta, ' . htmlspecialchars($user['name']) . '!');
            $this->redirect('/');
        }

        Session::setFlash('error', 'Email ou senha inválidos.');
        $this->redirect('/login');
    }

    public function showRegister(): void
    {
        if (Session::isLoggedIn()) {
            $this->redirect('/');
        }
        $this->render('auth.register', ['title' => 'Criar Conta - ēkhos']);
    }

    public function register(): void
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $phone = trim($_POST['phone'] ?? '');

        if (empty($name) || empty($email) || empty($password)) {
            Session::setFlash('error', 'Nome, e-mail e senha são obrigatórios.');
            $this->redirect('/register');
        }

        if (User::findByEmail($email)) {
            Session::setFlash('error', 'Este e-mail já está cadastrado.');
            $this->redirect('/register');
        }

        $userId = User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => 'client'
        ]);

        if (!empty($phone)) {
            User::addPhone($userId, $phone);
        }

        $newUser = User::findById($userId);
        Session::login($newUser);
        Session::setFlash('success', 'Conta criada com sucesso! Aproveite a coleção.');
        $this->redirect('/');
    }

    public function logout(): void
    {
        Session::logout();
        Session::setFlash('info', 'Você saiu da sua conta.');
        $this->redirect('/');
    }
}

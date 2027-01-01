<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Models\User;

final class AuthController extends Controller
{
    public function showLogin(): void
    {
        $this->loginForm();
    }

    public function login(): void
    {
        $email = $this->request->input('email');

        if (!Auth::attempt($email, $this->request->raw('password'))) {
            $this->loginForm($email, 'Email atau password salah.', 422);

            return;
        }

        $this->redirect(Session::pull('intended') ?? '/barang', 'Selamat datang, ' . Auth::user()['nama'] . '.');
    }

    public function showRegister(): void
    {
        $this->registerForm();
    }

    public function register(): void
    {
        $old = ['nama' => $this->request->input('nama'), 'email' => $this->request->input('email')];
        $password = $this->request->raw('password');
        $users = new User();

        $validator = (new Validator())
            ->required('nama', $old['nama'], 'Nama')
            ->maxLength('nama', $old['nama'], 100, 'Nama')
            ->required('email', $old['email'], 'Email')
            ->maxLength('email', $old['email'], 150, 'Email')
            ->check('email', filter_var($old['email'], FILTER_VALIDATE_EMAIL) !== false, 'Format email tidak valid.')
            ->minLength('password', $password, 8, 'Password')
            // bcrypt hanya memproses 72 byte pertama.
            ->check('password', strlen($password) <= 72, 'Password terlalu panjang (maksimal 72 karakter).')
            ->check('password_confirmation', $password === $this->request->raw('password_confirmation'), 'Konfirmasi password tidak sama.');

        if (!$validator->has('email')) {
            $validator->check('email', $users->findByEmail($old['email']) === null, 'Email sudah terdaftar.');
        }

        if ($validator->errors() !== []) {
            $this->registerForm($old, $validator->errors(), 422);

            return;
        }

        Auth::login($users->create($old['nama'], $old['email'], $password));
        $this->redirect('/barang', 'Akun berhasil dibuat.');
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('/login', 'Anda sudah logout.');
    }

    private function loginForm(string $email = '', ?string $error = null, int $status = 200): void
    {
        $this->view('auth/login', ['title' => 'Login', 'email' => $email, 'error' => $error], 'guest', $status);
    }

    private function registerForm(array $old = ['nama' => '', 'email' => ''], array $errors = [], int $status = 200): void
    {
        $this->view('auth/register', ['title' => 'Daftar Akun', 'old' => $old, 'errors' => $errors], 'guest', $status);
    }
}

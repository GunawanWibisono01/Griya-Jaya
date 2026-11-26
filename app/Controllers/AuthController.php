<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Models\User;

class AuthController
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            View::redirect(Auth::isStaff() ? '/admin' : '/akun');
        }
        View::render('auth/login', [
            'pageTitle' => 'Masuk Akun — Griya Jaya Realty',
            'redirect' => $_GET['redirect'] ?? '',
            'solidHeader' => true,
        ]);
    }

    public function login(): void
    {
        Auth::verifyCsrf();
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $redirect = trim($_POST['redirect'] ?? '');

        $user = User::findByEmail($email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            View::flash('danger', 'Email atau kata sandi yang Anda masukkan tidak sesuai.');
            View::redirect('/login' . ($redirect !== '' ? '?redirect=' . urlencode($redirect) : ''));
        }

        Auth::login($user);
        View::flash('success', 'Selamat datang kembali, ' . $user['name'] . '.');

        if ($redirect !== '' && str_starts_with($redirect, '/') && !str_starts_with($redirect, '//')) {
            View::redirect($redirect);
        }
        View::redirect(in_array($user['role'], ['admin', 'agent'], true) ? '/admin' : '/akun');
    }

    public function showRegister(): void
    {
        if (Auth::check()) {
            View::redirect('/akun');
        }
        View::render('auth/register', [
            'pageTitle' => 'Registrasi Klien — Griya Jaya Realty',
            'solidHeader' => true,
        ]);
    }

    public function register(): void
    {
        Auth::verifyCsrf();
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            View::flash('danger', 'Mohon isi nama lengkap, email valid, serta kata sandi minimal 6 karakter.');
            View::redirect('/register');
        }
        if ($password !== $confirm) {
            View::flash('danger', 'Konfirmasi kata sandi tidak cocok.');
            View::redirect('/register');
        }
        if (User::findByEmail($email)) {
            View::flash('danger', 'Alamat email tersebut sudah terdaftar. Silakan masuk menggunakan akun Anda.');
            View::redirect('/login');
        }

        $id = User::create([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'password' => $password,
            'role' => 'customer',
        ]);

        $newUser = User::find($id);
        if ($newUser) {
            Auth::login($newUser);
        }

        View::flash('success', 'Akun klien Griya Jaya berhasil dibuat! Anda kini dapat menyimpan favorit dan melacak transaksi properti.');
        View::redirect('/akun');
    }

    public function logout(): void
    {
        Auth::verifyCsrf();
        Auth::logout();
        View::flash('info', 'Anda telah keluar dari sesi akun dengan aman.');
        View::redirect('/');
    }
}

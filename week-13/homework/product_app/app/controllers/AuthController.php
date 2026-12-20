<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 13 - Homework 13: Product Management + Login - AuthController
 *             Register (hashed password), login (username or email, remember me)
 *             and logout.
 */

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\UserModel;

class AuthController extends Controller
{
    private UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    // GET login
    public function showLogin(): void
    {
        $this->render('auth/login', ['pageTitle' => 'Log in', 'login' => '', 'error' => null]);
    }

    // POST login/submit
    public function login(): void
    {
        $this->requirePost('login');

        $login    = trim((string) ($_POST['login'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $remember = isset($_POST['remember']);

        $user = $login !== '' ? $this->users->findByLogin($login) : null;

        // One message for both cases, so nobody can test which usernames exist
        if ($user === null || !password_verify($password, $user['password'])) {
            $this->render('auth/login', [
                'pageTitle' => 'Log in',
                'login'     => $login,
                'error'     => 'Invalid username/email or password.',
            ]);
            return;
        }

        Auth::login($user, $remember);
        $this->redirect('products', 'Welcome back, ' . $user['username'] . '!');
    }

    // GET register
    public function showRegister(): void
    {
        $this->render('auth/register', [
            'pageTitle' => 'Register',
            'old'       => ['username' => '', 'email' => ''],
            'errors'    => [],
        ]);
    }

    // POST register/submit
    public function register(): void
    {
        $this->requirePost('register');

        $username = trim((string) ($_POST['username'] ?? ''));
        $email    = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $confirm  = (string) ($_POST['confirm_password'] ?? '');
        $errors   = [];

        if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
            $errors['username'] = 'Username must be 3–50 letters, numbers or underscores.';
        } elseif ($this->users->usernameExists($username)) {
            $errors['username'] = 'This username is already taken.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
            $errors['email'] = 'Please enter a valid email address.';
        } elseif ($this->users->emailExists($email)) {
            $errors['email'] = 'This email is already registered.';
        }

        if (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }
        if ($password !== $confirm) {
            $errors['confirm_password'] = 'The two passwords do not match.';
        }

        if ($errors) {
            // Passwords are never sent back to the form
            $this->render('auth/register', [
                'pageTitle' => 'Register',
                'old'       => ['username' => $username, 'email' => $email],
                'errors'    => $errors,
            ]);
            return;
        }

        $this->users->create($username, $email, $password);
        $this->redirect('login', 'Account created. Please log in.');
    }

    // POST logout  (a POST form, so a link or an image cannot log you out)
    public function logout(): void
    {
        $this->requirePost('products');

        Auth::logout();
        session_start(); // a fresh session only to carry the flash message
        $this->redirect('login', 'You have been logged out.');
    }
}

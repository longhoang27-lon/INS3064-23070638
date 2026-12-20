<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Homework 14: Secured Product Management - UserController
 *             Profile page (username, email, registration date, change email)
 *             and change password (current password is checked first).
 */

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\UserModel;

class UserController extends Controller
{
    private UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    // GET profile
    public function profile(): void
    {
        $this->render('user/profile', [
            'pageTitle' => 'My profile',
            'user'      => $this->users->find(Auth::id()),
            'email'     => null,
            'error'     => null,
        ]);
    }

    // POST profile/update
    public function updateEmail(): void
    {
        $this->requirePost('profile');

        $user  = $this->users->find(Auth::id());
        $email = trim((string) ($_POST['email'] ?? ''));
        $error = null;

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
            $error = 'Please enter a valid email address.';
        } elseif ($this->users->emailExists($email, Auth::id())) {
            $error = 'This email is already used by another account.';
        }

        if ($error !== null) {
            $this->render('user/profile', ['pageTitle' => 'My profile', 'user' => $user, 'email' => $email, 'error' => $error]);
            return;
        }

        $this->users->updateEmail(Auth::id(), $email);
        $this->redirect('profile', 'Your email was updated.');
    }

    // GET password
    public function showChangePassword(): void
    {
        $this->render('user/change-password', ['pageTitle' => 'Change password', 'errors' => []]);
    }

    // POST password/update
    public function changePassword(): void
    {
        $this->requirePost('password');

        $current = (string) ($_POST['current_password'] ?? '');
        $new     = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');
        $errors  = [];

        if (!password_verify($current, (string) $this->users->passwordHash(Auth::id()))) {
            $errors['current_password'] = 'Your current password is not correct.';
        }
        if (strlen($new) < 8) {
            $errors['new_password'] = 'New password must be at least 8 characters.';
        }
        if ($new !== $confirm) {
            $errors['confirm_password'] = 'The two new passwords do not match.';
        }

        if ($errors) {
            $this->render('user/change-password', ['pageTitle' => 'Change password', 'errors' => $errors]);
            return;
        }

        $this->users->updatePassword(Auth::id(), $new);
        session_regenerate_id(true);
        $this->redirect('profile', 'Your password was changed.');
    }
}

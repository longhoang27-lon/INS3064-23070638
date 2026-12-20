<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Homework 14: Secured Product Management - UserModel
 *             All SQL for users: register, find for login, profile email,
 *             password change and the hashed remember-me token. Prepared statements only.
 */

namespace App\Models;

class UserModel extends Model
{
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, username, email, created_at FROM users WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /**
     * Login accepts the username OR the email.
     */
    public function findByLogin(string $login): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, username, email, password FROM users WHERE username = :username OR email = :email LIMIT 1'
        );
        $stmt->execute([':username' => $login, ':email' => $login]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function passwordHash(int $id): ?string
    {
        $stmt = $this->db->prepare('SELECT password FROM users WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $hash = $stmt->fetchColumn();
        return $hash === false ? null : $hash;
    }

    public function create(string $username, string $email, string $password): int
    {
        $stmt = $this->db->prepare('INSERT INTO users (username, email, password) VALUES (:username, :email, :password)');
        $stmt->execute([
            ':username' => $username,
            ':email'    => $email,
            ':password' => password_hash($password, PASSWORD_DEFAULT), // bcrypt with a random salt
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function usernameExists(string $username): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM users WHERE username = :username');
        $stmt->execute([':username' => $username]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function emailExists(string $email, ?int $ignoreId = null): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM users WHERE email = :email AND id <> :id');
        $stmt->execute([':email' => $email, ':id' => $ignoreId ?? 0]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function updateEmail(int $id, string $email): void
    {
        $stmt = $this->db->prepare('UPDATE users SET email = :email WHERE id = :id');
        $stmt->execute([':email' => $email, ':id' => $id]);
    }

    public function updatePassword(int $id, string $password): void
    {
        $stmt = $this->db->prepare('UPDATE users SET password = :password WHERE id = :id');
        $stmt->execute([':password' => password_hash($password, PASSWORD_DEFAULT), ':id' => $id]);
    }

    /**
     * Store the SHA-256 hash of the token (or NULL to clear it).
     */
    public function setRememberToken(int $id, ?string $tokenHash): void
    {
        $stmt = $this->db->prepare('UPDATE users SET remember_token = :token WHERE id = :id');
        $stmt->execute([':token' => $tokenHash, ':id' => $id]);
    }

    public function findByRememberToken(string $tokenHash): ?array
    {
        $stmt = $this->db->prepare('SELECT id, username, remember_token FROM users WHERE remember_token = :token LIMIT 1');
        $stmt->execute([':token' => $tokenHash]);
        $row = $stmt->fetch();

        // hash_equals compares in constant time (no timing hints for an attacker)
        if ($row === false || !hash_equals((string) $row['remember_token'], $tokenHash)) {
            return null;
        }
        return $row;
    }
}

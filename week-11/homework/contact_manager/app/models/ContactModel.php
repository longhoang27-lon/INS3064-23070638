<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-15
 * Task:       Week 11 - Homework 11: OOP + MVC Contact Manager - ContactModel
 *             All SQL for the contacts table lives here (prepared statements only),
 *             plus the validation rules from Homework 10.
 */

namespace App\Models;

class ContactModel extends Model
{
    // Groups allowed in the dropdown (also used for validation)
    public const GROUPS = ['Family', 'Friends', 'Work', 'Other', 'General'];

    // Columns the list may be sorted by: column => label
    public const SORTABLE = [
        'name'       => 'Name',
        'email'      => 'Email',
        'phone'      => 'Phone',
        'group_name' => 'Group',
        'created_at' => 'Created At',
    ];

    /**
     * List contacts, optionally filtered by name/email and sorted.
     * Column names cannot be bound as parameters, so $sort is checked
     * against the SORTABLE whitelist before it reaches ORDER BY.
     */
    public function all(string $search = '', string $sort = 'name', string $dir = 'ASC'): array
    {
        if (!array_key_exists($sort, self::SORTABLE)) {
            $sort = 'name';
        }
        $dir = $dir === 'DESC' ? 'DESC' : 'ASC';

        $where  = '';
        $params = [];
        if ($search !== '') {
            // Real prepared statements cannot reuse one name, so the value is bound twice
            $where = 'WHERE name LIKE :search_name OR email LIKE :search_email';
            $params[':search_name']  = '%' . $search . '%';
            $params[':search_email'] = '%' . $search . '%';
        }

        $stmt = $this->db->prepare(
            "SELECT id, name, email, phone, group_name, created_at
             FROM contacts
             $where
             ORDER BY $sort $dir, id ASC"
        );
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function count(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM contacts')->fetchColumn();
    }

    /**
     * One contact by id, or null if it does not exist.
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, email, phone, group_name, notes, created_at, updated_at
             FROM contacts WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $contact = $stmt->fetch();
        return $contact === false ? null : $contact;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO contacts (name, email, phone, group_name, notes)
             VALUES (:name, :email, :phone, :group_name, :notes)'
        );
        $stmt->execute($this->toParams($data));
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE contacts
             SET name = :name, email = :email, phone = :phone,
                 group_name = :group_name, notes = :notes
             WHERE id = :id'
        );
        $params        = $this->toParams($data);
        $params[':id'] = $id;
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM contacts WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    /**
     * True if another contact already uses this email.
     * $ignoreId skips the contact being edited.
     */
    public function emailExists(string $email, ?int $ignoreId = null): bool
    {
        $sql    = 'SELECT COUNT(*) FROM contacts WHERE email = :email';
        $params = [':email' => $email];
        if ($ignoreId !== null) {
            $sql .= ' AND id <> :id';
            $params[':id'] = $ignoreId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Validate the add/edit form. Returns [cleanData, errors].
     */
    public function validate(array $input, ?int $ignoreId = null): array
    {
        $data = [
            'name'       => trim($input['name'] ?? ''),
            'email'      => trim($input['email'] ?? ''),
            'phone'      => trim($input['phone'] ?? ''),
            'group_name' => $input['group_name'] ?? 'General',
            'notes'      => trim($input['notes'] ?? ''),
        ];
        $errors = [];

        if ($data['name'] === '') {
            $errors['name'] = 'Name is required.';
        } elseif (mb_strlen($data['name']) > 100) {
            $errors['name'] = 'Name must be 100 characters or fewer.';
        }

        if ($data['email'] === '') {
            $errors['email'] = 'Email is required.';
        } elseif (filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Please enter a valid email address.';
        } elseif (mb_strlen($data['email']) > 150) {
            $errors['email'] = 'Email must be 150 characters or fewer.';
        } elseif ($this->emailExists($data['email'], $ignoreId)) {
            $errors['email'] = 'This email is already used by another contact.';
        }

        if ($data['phone'] !== '' && !preg_match('/^[0-9 +().-]{8,20}$/', $data['phone'])) {
            $errors['phone'] = 'Phone may only contain digits, spaces, +, -, ( ) and must be 8-20 characters.';
        }

        if (!in_array($data['group_name'], self::GROUPS, true)) {
            $errors['group_name'] = 'Please choose a group from the list.';
            $data['group_name']   = 'General';
        }

        return [$data, $errors];
    }

    /**
     * Form data -> named parameters; empty optional fields are stored as NULL.
     */
    private function toParams(array $data): array
    {
        return [
            ':name'       => $data['name'],
            ':email'      => $data['email'],
            ':phone'      => $data['phone'] === '' ? null : $data['phone'],
            ':group_name' => $data['group_name'],
            ':notes'      => $data['notes'] === '' ? null : $data['notes'],
        ];
    }
}

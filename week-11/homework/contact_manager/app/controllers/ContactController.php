<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-15
 * Task:       Week 11 - Homework 11: OOP + MVC Contact Manager - ContactController
 *             Reads the request, asks ContactModel for data, then loads a view.
 *             It contains no SQL and no HTML.
 */

namespace App\Controllers;

use App\Models\ContactModel;

class ContactController
{
    private ContactModel $model;

    public function __construct()
    {
        $this->model = new ContactModel();
    }

    // GET /  - list with search and sorting
    public function index(): void
    {
        $search = trim((string) ($_GET['search'] ?? ''));
        $sort   = $_GET['sort'] ?? 'name';
        if (!array_key_exists($sort, ContactModel::SORTABLE)) {
            $sort = 'name';
        }
        $dir = strtolower($_GET['dir'] ?? 'asc') === 'desc' ? 'DESC' : 'ASC';

        $this->render('contacts/index', [
            'pageTitle' => 'All Contacts',
            'contacts'  => $this->model->all($search, $sort, $dir),
            'total'     => $this->model->count(),
            'search'    => $search,
            'sort'      => $sort,
            'dir'       => $dir,
            'sortable'  => ContactModel::SORTABLE,
        ]);
    }

    // GET /create  - empty form
    public function create(): void
    {
        $this->render('contacts/create', [
            'pageTitle' => 'Add Contact',
            'contact'   => ['name' => '', 'email' => '', 'phone' => '', 'group_name' => 'General', 'notes' => ''],
            'errors'    => [],
            'groups'    => ContactModel::GROUPS,
        ]);
    }

    // POST /store  - validate and insert
    public function store(): void
    {
        $this->requirePost();

        [$contact, $errors] = $this->model->validate($_POST);

        if (!empty($errors)) {
            // Show the form again with the typed values and the errors
            $this->render('contacts/create', [
                'pageTitle' => 'Add Contact',
                'contact'   => $contact,
                'errors'    => $errors,
                'groups'    => ContactModel::GROUPS,
            ]);
            return;
        }

        $this->model->create($contact);
        $this->redirect('index.php', 'Contact added successfully!');
    }

    // GET /edit?id=  - filled form
    public function edit(): void
    {
        $contact = $this->findOrNotFound($this->idFrom($_GET));
        if ($contact === null) {
            return;
        }

        $this->render('contacts/edit', [
            'pageTitle' => 'Edit Contact',
            'contact'   => array_map(fn($value) => $value ?? '', $contact), // NULL -> ''
            'errors'    => [],
            'groups'    => ContactModel::GROUPS,
        ]);
    }

    // POST /update  - validate and update
    public function update(): void
    {
        $this->requirePost();

        $id       = $this->idFrom($_POST);
        $existing = $this->findOrNotFound($id);
        if ($existing === null) {
            return;
        }

        [$contact, $errors] = $this->model->validate($_POST, $id);

        if (!empty($errors)) {
            $this->render('contacts/edit', [
                'pageTitle' => 'Edit Contact',
                'contact'   => $contact + ['id' => $id, 'created_at' => $existing['created_at'], 'updated_at' => $existing['updated_at']],
                'errors'    => $errors,
                'groups'    => ContactModel::GROUPS,
            ]);
            return;
        }

        $this->model->update($id, $contact);
        $this->redirect('index.php', 'Contact updated successfully!');
    }

    // GET /delete?id=  - confirmation page; POST /delete - really delete
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id      = $this->idFrom($_POST);
            $contact = $id !== null ? $this->model->find($id) : null;

            if ($contact === null) {
                $this->redirect('index.php', 'That contact was already deleted.', 'warning');
            }

            $this->model->delete($id);
            $this->redirect('index.php', 'Contact "' . $contact['name'] . '" deleted successfully!');
        }

        // GET: a link alone never deletes data
        $contact = $this->findOrNotFound($this->idFrom($_GET));
        if ($contact === null) {
            return;
        }

        $this->render('contacts/delete', [
            'pageTitle' => 'Delete Contact',
            'contact'   => $contact,
        ]);
    }

    // ---------- small private helpers ----------

    /**
     * Load a view inside the shared layout. Each key of $data becomes a variable.
     */
    private function render(string $view, array $data = []): void
    {
        // Take the one-time flash message out of the session
        $data['flash'] = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        extract($data);
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        require __DIR__ . '/../views/layout.php';
    }

    /**
     * Save a flash message and redirect (Post/Redirect/Get).
     */
    private function redirect(string $url, string $message, string $type = 'success'): never
    {
        $_SESSION['flash'] = ['message' => $message, 'type' => $type];
        header('Location: ' . $url);
        exit;
    }

    /**
     * Read a positive integer id from $_GET or $_POST, or null.
     */
    private function idFrom(array $source): ?int
    {
        $id = filter_var($source['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        return $id === false ? null : $id;
    }

    /**
     * Find a contact or show the "Contact not found" page (returns null).
     */
    private function findOrNotFound(?int $id): ?array
    {
        $contact = $id !== null ? $this->model->find($id) : null;
        if ($contact === null) {
            http_response_code(404);
            $this->render('contacts/not_found', ['pageTitle' => 'Contact not found']);
        }
        return $contact;
    }

    /**
     * store / update only accept POST; anything else goes back to the list.
     */
    private function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php', 'Please use the form.', 'warning');
        }
    }
}

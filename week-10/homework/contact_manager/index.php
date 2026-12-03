<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 10 - Homework 10: Contact Manager - list page
 *             Search by name or email, sort by clicking a column header,
 *             total count, Edit / Delete links for every row.
 */
require 'config.php';

// ---------- Search ----------
$search = trim((string) filter_input(INPUT_GET, 'search', FILTER_UNSAFE_RAW));

// ---------- Sorting ----------
// Column names cannot be bound as parameters, so only names from this
// whitelist can ever reach the ORDER BY clause.
$sortable = [
    'name'       => 'Name',
    'email'      => 'Email',
    'phone'      => 'Phone',
    'group_name' => 'Group',
    'created_at' => 'Created At',
];
$sort = $_GET['sort'] ?? 'name';
if (!array_key_exists($sort, $sortable)) {
    $sort = 'name';
}
$dir = strtolower($_GET['dir'] ?? 'asc') === 'desc' ? 'DESC' : 'ASC';

// ---------- Queries (all prepared) ----------
$where  = '';
$params = [];
if ($search !== '') {
    // The same value is bound twice under two names
    $where = 'WHERE name LIKE :search_name OR email LIKE :search_email';
    $params[':search_name']  = '%' . $search . '%';
    $params[':search_email'] = '%' . $search . '%';
}

// Total number of contacts (whole table)
$total = (int) $pdo->query('SELECT COUNT(*) FROM contacts')->fetchColumn();

$stmt = $pdo->prepare(
    "SELECT id, name, email, phone, group_name, created_at
     FROM contacts
     $where
     ORDER BY $sort $dir, id ASC"
);
$stmt->execute($params);
$contacts = $stmt->fetchAll();

/**
 * Link for a column header: clicking the active column flips the direction.
 */
function sortLink(string $column, string $label, string $currentSort, string $currentDir, string $search): string
{
    $nextDir = ($column === $currentSort && $currentDir === 'ASC') ? 'desc' : 'asc';
    $query   = ['sort' => $column, 'dir' => $nextDir];
    if ($search !== '') {
        $query['search'] = $search;
    }

    $arrow = '';
    if ($column === $currentSort) {
        $arrow = $currentDir === 'ASC' ? ' ▲' : ' ▼';
    }

    return '<a href="index.php?' . e(http_build_query($query)) . '">' . e($label) . $arrow . '</a>';
}

$pageTitle = 'All Contacts';
include 'header.php';
?>

<div class="page-head">
    <h1>Contacts</h1>
    <p class="total">Total contacts: <strong><?= $total ?></strong></p>
</div>

<form method="get" action="index.php" class="search-form">
    <!-- keep the current sort when searching -->
    <input type="hidden" name="sort" value="<?= e($sort) ?>">
    <input type="hidden" name="dir" value="<?= strtolower($dir) ?>">
    <input type="search" name="search" placeholder="Search by name or email..." value="<?= e($search) ?>">
    <button type="submit" class="btn">Search</button>
    <?php if ($search !== ''): ?>
        <a href="index.php" class="btn btn-grey">Clear</a>
    <?php endif; ?>
</form>

<?php if ($search !== ''): ?>
    <p class="muted"><?= count($contacts) ?> result(s) for "<?= e($search) ?>"</p>
<?php endif; ?>

<?php if (empty($contacts)): ?>
    <div class="empty">
        <?= $search !== '' ? 'No contacts match your search.' : 'No contacts yet.' ?>
        <a href="add.php">Add New Contact</a>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table class="contacts">
            <thead>
                <tr>
                    <?php foreach ($sortable as $column => $label): ?>
                        <th><?= sortLink($column, $label, $sort, $dir, $search) ?></th>
                    <?php endforeach; ?>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contacts as $contact): ?>
                    <tr>
                        <td data-label="Name"><?= e($contact['name']) ?></td>
                        <td data-label="Email"><?= e($contact['email'] ?? '') ?></td>
                        <td data-label="Phone"><?= e($contact['phone'] ?? '') ?></td>
                        <td data-label="Group"><span class="tag tag-<?= e(strtolower($contact['group_name'] ?? 'general')) ?>"><?= e($contact['group_name'] ?? 'General') ?></span></td>
                        <td data-label="Created At"><?= e(date('d M Y, H:i', strtotime($contact['created_at']))) ?></td>
                        <td data-label="Actions" class="actions">
                            <a href="edit.php?id=<?= (int) $contact['id'] ?>" class="btn btn-small btn-grey">Edit</a>
                            <a href="delete.php?id=<?= (int) $contact['id'] ?>" class="btn btn-small btn-red">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>

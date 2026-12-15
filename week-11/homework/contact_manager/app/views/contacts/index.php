<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-15
 * Task:       Week 11 - Homework 11: OOP + MVC Contact Manager - list view
 *             Receives: $contacts, $total, $search, $sort, $dir, $sortable
 */

// Header link: clicking the active column flips the direction
$sortLink = function (string $column, string $label) use ($sort, $dir, $search): string {
    $nextDir = ($column === $sort && $dir === 'ASC') ? 'desc' : 'asc';
    $query   = ['sort' => $column, 'dir' => $nextDir];
    if ($search !== '') {
        $query['search'] = $search;
    }
    $arrow = $column === $sort ? ($dir === 'ASC' ? ' ▲' : ' ▼') : '';
    return '<a href="index.php?' . e(http_build_query($query)) . '">' . e($label) . $arrow . '</a>';
};
?>
<div class="page-head">
    <h1>Contacts</h1>
    <p class="total">Total contacts: <strong><?= (int) $total ?></strong></p>
</div>

<form method="get" action="index.php" class="search-form">
    <!-- keep the current sort when searching -->
    <input type="hidden" name="sort" value="<?= e($sort) ?>">
    <input type="hidden" name="dir" value="<?= e(strtolower($dir)) ?>">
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
        <a href="index.php?route=create">Add New Contact</a>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table class="contacts">
            <thead>
                <tr>
                    <?php foreach ($sortable as $column => $label): ?>
                        <th><?= $sortLink($column, $label) ?></th>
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
                            <a href="index.php?route=edit&amp;id=<?= (int) $contact['id'] ?>" class="btn btn-small btn-grey">Edit</a>
                            <a href="index.php?route=delete&amp;id=<?= (int) $contact['id'] ?>" class="btn btn-small btn-red">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

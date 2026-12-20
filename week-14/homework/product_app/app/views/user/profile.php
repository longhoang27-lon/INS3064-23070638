<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Homework 14: Secured Product Management - profile page (details + change email)
 */
?>
<div class="card auth-card">
    <h1>My profile</h1>
    <table class="details">
        <tr><th>Username</th><td><?= e($user['username']) ?></td></tr>
        <tr><th>Email</th><td><?= e($user['email']) ?></td></tr>
        <tr><th>Registered</th><td><?= e(date('d M Y, H:i', strtotime($user['created_at']))) ?></td></tr>
    </table>

    <h2>Change email</h2>
    <form method="post" action="<?= e(url('profile/update')) ?>" novalidate>
        <?= \App\Core\Csrf::field() ?>
        <div class="field">
            <label for="email">New email</label>
            <input type="email" id="email" name="email" maxlength="100" required
                   value="<?= e($email ?? $user['email']) ?>" class="<?= $error ? 'invalid' : '' ?>">
            <?php if ($error): ?><div class="error-text"><?= e($error) ?></div><?php endif; ?>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn">Save email</button>
            <a href="<?= e(url('password')) ?>" class="btn btn-grey">Change password</a>
        </div>
    </form>
</div>

<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Homework 14: Secured Product Management - change password form
 */
?>
<?php $field = fn(string $name): string => isset($errors[$name]) ? 'invalid' : ''; ?>
<div class="card auth-card">
    <h1>Change password</h1>
    <?php if ($errors): ?><div class="flash flash-error">Please fix the errors below.</div><?php endif; ?>

    <form method="post" action="<?= e(url('password/update')) ?>" novalidate>
        <?= \App\Core\Csrf::field() ?>
        <div class="field">
            <label for="current_password">Current password</label>
            <input type="password" id="current_password" name="current_password" required autocomplete="current-password" class="<?= $field('current_password') ?>">
            <?php if (isset($errors['current_password'])): ?><div class="error-text"><?= e($errors['current_password']) ?></div><?php endif; ?>
        </div>
        <div class="field">
            <label for="new_password">New password <span class="muted">(at least 8 characters)</span></label>
            <input type="password" id="new_password" name="new_password" required autocomplete="new-password" class="<?= $field('new_password') ?>">
            <?php if (isset($errors['new_password'])): ?><div class="error-text"><?= e($errors['new_password']) ?></div><?php endif; ?>
        </div>
        <div class="field">
            <label for="confirm_password">Confirm new password</label>
            <input type="password" id="confirm_password" name="confirm_password" required autocomplete="new-password" class="<?= $field('confirm_password') ?>">
            <?php if (isset($errors['confirm_password'])): ?><div class="error-text"><?= e($errors['confirm_password']) ?></div><?php endif; ?>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn">Change password</button>
            <a href="<?= e(url('profile')) ?>" class="btn btn-grey">Cancel</a>
        </div>
    </form>
</div>

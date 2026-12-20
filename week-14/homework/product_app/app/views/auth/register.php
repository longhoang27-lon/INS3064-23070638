<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Homework 14: Secured Product Management - registration form
 */
?>
<?php $field = fn(string $name): string => isset($errors[$name]) ? 'invalid' : ''; ?>
<div class="card auth-card">
    <h1>Create an account</h1>
    <?php if ($errors): ?><div class="flash flash-error">Please fix the errors below.</div><?php endif; ?>

    <form method="post" action="<?= e(url('register/submit')) ?>" novalidate>
        <?= \App\Core\Csrf::field() ?>
        <div class="field">
            <label for="username">Username <span class="required">*</span></label>
            <input type="text" id="username" name="username" maxlength="50" required autocomplete="username"
                   value="<?= e($old['username']) ?>" class="<?= $field('username') ?>">
            <?php if (isset($errors['username'])): ?><div class="error-text"><?= e($errors['username']) ?></div><?php endif; ?>
        </div>
        <div class="field">
            <label for="email">Email <span class="required">*</span></label>
            <input type="email" id="email" name="email" maxlength="100" required autocomplete="email"
                   value="<?= e($old['email']) ?>" class="<?= $field('email') ?>">
            <?php if (isset($errors['email'])): ?><div class="error-text"><?= e($errors['email']) ?></div><?php endif; ?>
        </div>
        <div class="field">
            <label for="password">Password <span class="required">*</span> <span class="muted">(at least 8 characters)</span></label>
            <input type="password" id="password" name="password" required autocomplete="new-password" class="<?= $field('password') ?>">
            <?php if (isset($errors['password'])): ?><div class="error-text"><?= e($errors['password']) ?></div><?php endif; ?>
        </div>
        <div class="field">
            <label for="confirm_password">Confirm password <span class="required">*</span></label>
            <input type="password" id="confirm_password" name="confirm_password" required autocomplete="new-password" class="<?= $field('confirm_password') ?>">
            <?php if (isset($errors['confirm_password'])): ?><div class="error-text"><?= e($errors['confirm_password']) ?></div><?php endif; ?>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn">Register</button>
        </div>
    </form>
    <p class="muted">Already registered? <a href="<?= e(url('login')) ?>">Log in</a></p>
</div>

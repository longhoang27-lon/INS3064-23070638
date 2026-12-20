<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Homework 14: Secured Product Management - login form (username or email, password, remember me)
 */
?>
<div class="card auth-card">
    <h1>Log in</h1>
    <?php if ($error): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?>

    <form method="post" action="<?= e(url('login/submit')) ?>" novalidate>
        <?= \App\Core\Csrf::field() ?>
        <div class="field">
            <label for="login">Username or email</label>
            <input type="text" id="login" name="login" value="<?= e($login) ?>" required autofocus autocomplete="username">
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required autocomplete="current-password">
        </div>
        <label class="checkbox">
            <input type="checkbox" name="remember" value="1"> Remember me for 30 days
        </label>
        <div class="form-actions">
            <button type="submit" class="btn">Log in</button>
        </div>
    </form>
    <p class="muted">No account yet? <a href="<?= e(url('register')) ?>">Register here</a></p>
</div>

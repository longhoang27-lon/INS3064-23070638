<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Homework 14: Secured Product Management - 403 Forbidden page
 *             Shown when a POST request has no valid CSRF token.
 */
?>
<div class="card">
    <h1>403 — Forbidden</h1>
    <p><?= e($message) ?></p>
    <p><a href="<?= e(url('products')) ?>" class="btn">Back to products</a></p>
</div>

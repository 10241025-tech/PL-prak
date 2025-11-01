<?php require_once __DIR__ . '/../../helpers/Csrf.php'; ?>




<div class="auth-page">
    <div class="auth-card">
        <h2>Login</h2>
        <p>Access the royal booking chamber</p>

        <form action="?c=auth&a=authenticate" method="POST">
            <input type="hidden" name="csrf_token" value="<?= Csrf::getToken() ?>">

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter username" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter password" required>
            </div>

            <button type="submit" class="btn btn-royal">Login</button>
            <p>Don't have an account? <a href="?c=auth&a=register">Register here</a></p>
        </form>
    </div>
</div>

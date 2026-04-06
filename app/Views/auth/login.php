<?php
$title      = 'Login';
$hero_badge = 'Welcome Back';
$hero_title = 'Sign in to your<br>dashboard.';
$hero_desc  = 'Access your analytics, manage users, and monitor your application — all from one powerful admin panel.';
?>
<?= $this->extend('layouts/auth') ?>
<?= $this->section('content') ?>

<div class="auth-card-header">
    <h3>Sign in</h3>
    <p class="subtitle">Enter your credentials to continue</p>
</div>

<div class="auth-card-body">

    <?php if (session('error')): ?>
        <div class="auth-alert danger">
            <i class="fas fa-circle-exclamation me-2"></i>
            <?= esc(session('error')) ?>
        </div>
    <?php endif; ?>

    <?php if (session('success')): ?>
        <div class="auth-alert success">
            <i class="fas fa-circle-check me-2"></i>
            <?= esc(session('success')) ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('auth/do-login') ?>" method="post" novalidate>
        <?= csrf_field() ?>

        <div class="form-floating mb-3">
            <input class="form-control <?= session('errors.email') ? 'is-invalid' : '' ?>"
                   id="inputEmail" type="email" name="email"
                   placeholder="name@example.com"
                   value="<?= old('email') ?>"
                   autocomplete="email" />
            <label for="inputEmail">Email address</label>
            <?php if (session('errors.email')): ?>
                <div class="invalid-feedback"><?= esc(session('errors.email')) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-floating mb-2">
            <input class="form-control <?= session('errors.password') ? 'is-invalid' : '' ?>"
                   id="inputPassword" type="password" name="password"
                   placeholder="Password"
                   autocomplete="current-password" />
            <label for="inputPassword">Password</label>
            <?php if (session('errors.password')): ?>
                <div class="invalid-feedback"><?= esc(session('errors.password')) ?></div>
            <?php endif; ?>
        </div>

        <div class="d-flex justify-content-end mb-3">
            <a class="auth-link" href="<?= base_url('auth/forgot-password') ?>">Forgot password?</a>
        </div>

        <button class="btn-auth" type="submit">
            Sign in &nbsp;<i class="fas fa-arrow-right-long"></i>
        </button>
    </form>

</div>

<div class="auth-card-footer">
    <p>Don't have an account? <a href="<?= base_url('auth/register') ?>">Create one</a></p>
</div>

<?= $this->endSection() ?>

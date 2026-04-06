<?php
$title      = 'Password Recovery';
$hero_badge = 'Account Recovery';
$hero_title = 'Reset your<br>password.';
$hero_desc  = 'Enter the email address linked to your account and we will send you a reset link.';
?>
<?= $this->extend('layouts/auth') ?>
<?= $this->section('content') ?>

<div class="auth-card-header">
    <h3>Forgot password?</h3>
    <p class="subtitle">We'll send a reset link to your email</p>
</div>

<div class="auth-card-body">

    <?php if (session('success')): ?>
        <div class="auth-alert success">
            <i class="fas fa-circle-check me-2"></i>
            <?= esc(session('success')) ?>
        </div>
    <?php endif; ?>

    <p style="font-size:14px; color:#6c757d; margin-bottom:20px; line-height:1.6;">
        Enter your email address and we will send you a link to reset your password.
    </p>

    <form action="<?= base_url('auth/do-forgot-password') ?>" method="post" novalidate>
        <?= csrf_field() ?>

        <div class="form-floating mb-3">
            <input class="form-control"
                   id="inputEmail" type="email" name="email"
                   placeholder="name@example.com"
                   value="<?= old('email') ?>"
                   autocomplete="email" />
            <label for="inputEmail">Email address</label>
        </div>

        <button class="btn-auth" type="submit">
            Send reset link &nbsp;<i class="fas fa-paper-plane"></i>
        </button>
    </form>

</div>

<div class="auth-card-footer">
    <p>
        <a href="<?= base_url('auth/login') ?>">
            <i class="fas fa-arrow-left-long me-1"></i> Back to sign in
        </a>
        &nbsp;&middot;&nbsp;
        <a href="<?= base_url('auth/register') ?>">Create account</a>
    </p>
</div>

<?= $this->endSection() ?>

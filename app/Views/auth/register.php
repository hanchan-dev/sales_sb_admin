<?php
$title      = 'Register';
$hero_badge = 'Get Started';
$hero_title = 'Create your<br>admin account.';
$hero_desc  = 'Join and get access to a full-featured admin dashboard with charts, tables, and user management.';
?>
<?= $this->extend('layouts/auth') ?>
<?= $this->section('content') ?>

<style>
    /* Register-specific: wider card */
    @media (min-width: 560px) {
        .auth-panel-right .auth-card { max-width: 500px; }
    }

    /* Password strength bar */
    .strength-bar-wrap {
        height: 3px;
        background: #e9ecef;
        border-radius: 2px;
        margin-top: 6px;
        overflow: hidden;
    }
    .strength-bar {
        height: 100%;
        border-radius: 2px;
        width: 0;
        transition: width .3s, background .3s;
    }
    .strength-text {
        font-size: 11px;
        margin-top: 4px;
        color: #adb5bd;
        min-height: 16px;
    }
</style>

<div class="auth-card-header">
    <h3>Create account</h3>
    <p class="subtitle">Fill in the details below to get started</p>
</div>

<div class="auth-card-body">

    <?php if (session('errors')): ?>
        <div class="auth-alert danger">
            <i class="fas fa-circle-exclamation me-2"></i>
            <strong>Please fix the following:</strong>
            <ul>
                <?php foreach (session('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('auth/do-register') ?>" method="post" novalidate>
        <?= csrf_field() ?>

        <!-- Name row -->
        <p class="form-section-label">Full name</p>
        <div class="row row-cols-gap mb-3">
            <div class="col-md-6">
                <div class="form-floating mb-3 mb-md-0">
                    <input class="form-control <?= session('errors.first_name') ? 'is-invalid' : '' ?>"
                           id="inputFirstName" type="text" name="first_name"
                           placeholder="First name"
                           value="<?= old('first_name') ?>"
                           autocomplete="given-name" />
                    <label for="inputFirstName">First name</label>
                    <?php if (session('errors.first_name')): ?>
                        <div class="invalid-feedback"><?= esc(session('errors.first_name')) ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-floating">
                    <input class="form-control <?= session('errors.last_name') ? 'is-invalid' : '' ?>"
                           id="inputLastName" type="text" name="last_name"
                           placeholder="Last name"
                           value="<?= old('last_name') ?>"
                           autocomplete="family-name" />
                    <label for="inputLastName">Last name</label>
                    <?php if (session('errors.last_name')): ?>
                        <div class="invalid-feedback"><?= esc(session('errors.last_name')) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Email -->
        <p class="form-section-label">Email</p>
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

        <!-- Password row -->
        <p class="form-section-label">Password</p>
        <div class="row row-cols-gap mb-1">
            <div class="col-md-6">
                <div class="form-floating mb-3 mb-md-0">
                    <input class="form-control <?= session('errors.password') ? 'is-invalid' : '' ?>"
                           id="inputPassword" type="password" name="password"
                           placeholder="Create a password"
                           autocomplete="new-password"
                           oninput="checkStrength(this.value)" />
                    <label for="inputPassword">Password</label>
                    <?php if (session('errors.password')): ?>
                        <div class="invalid-feedback"><?= esc(session('errors.password')) ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-floating">
                    <input class="form-control <?= session('errors.password_confirm') ? 'is-invalid' : '' ?>"
                           id="inputPasswordConfirm" type="password" name="password_confirm"
                           placeholder="Confirm password"
                           autocomplete="new-password" />
                    <label for="inputPasswordConfirm">Confirm password</label>
                    <?php if (session('errors.password_confirm')): ?>
                        <div class="invalid-feedback"><?= esc(session('errors.password_confirm')) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Password strength indicator -->
        <div class="strength-bar-wrap mb-3">
            <div class="strength-bar" id="strengthBar"></div>
        </div>
        <p class="strength-text" id="strengthText"></p>

        <button class="btn-auth mt-2" type="submit">
            Create account &nbsp;<i class="fas fa-arrow-right-long"></i>
        </button>
    </form>

</div>

<div class="auth-card-footer">
    <p>Already have an account? <a href="<?= base_url('auth/login') ?>">Sign in</a></p>
</div>

<script>
function checkStrength(val) {
    const bar  = document.getElementById('strengthBar');
    const text = document.getElementById('strengthText');
    if (!val) { bar.style.width = '0'; text.textContent = ''; return; }

    let score = 0;
    if (val.length >= 8)              score++;
    if (/[A-Z]/.test(val))            score++;
    if (/[0-9]/.test(val))            score++;
    if (/[^A-Za-z0-9]/.test(val))     score++;

    const levels = [
        { w: '20%', bg: '#dc3545', label: 'Weak' },
        { w: '45%', bg: '#fd7e14', label: 'Fair' },
        { w: '70%', bg: '#ffc107', label: 'Good' },
        { w: '100%',bg: '#198754', label: 'Strong' },
    ];
    const lvl = levels[Math.min(score - 1, 3)] || levels[0];
    bar.style.width      = lvl.w;
    bar.style.background = lvl.bg;
    text.style.color     = lvl.bg;
    text.textContent     = lvl.label + ' password';
}
</script>

<?= $this->endSection() ?>

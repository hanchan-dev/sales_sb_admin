<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title><?= esc($title ?? 'Auth') ?> - SB Admin</title>
        <link href="<?= base_url('assets/css/styles.css') ?>" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <style>
            *, *::before, *::after { box-sizing: border-box; }
        </style>
    </head>
    <body class="auth-body">
        <div class="auth-wrapper">

            <!-- ── Left Panel ─────────────────────────── -->
            <div class="auth-panel-left">
                <div class="auth-blob-1"></div>
                <div class="auth-blob-2"></div>
                <div class="auth-blob-3"></div>

                <div class="auth-brand">
                    <div class="auth-brand-icon"><i class="fas fa-chart-line"></i></div>
                    <span class="auth-brand-name">SB Admin</span>
                </div>

                <div class="auth-hero">
                    <div class="auth-hero-badge">
                        <i class="fas fa-circle-check"></i>
                        <?= $hero_badge ?? 'Admin Dashboard' ?>
                    </div>
                    <h2><?= $hero_title ?? 'Manage everything<br>in one place.' ?></h2>
                    <p><?= $hero_desc ?? 'A powerful admin panel built on Bootstrap 5 with clean UI, data tables, charts, and full authentication.' ?></p>
                </div>

                <div class="auth-features">
                    <div class="auth-feature-item">
                        <div class="auth-feature-icon"><i class="fas fa-chart-area"></i></div>
                        <span>Real-time analytics dashboard</span>
                    </div>
                    <div class="auth-feature-item">
                        <div class="auth-feature-icon"><i class="fas fa-lock"></i></div>
                        <span>Secure session-based authentication</span>
                    </div>
                    <div class="auth-feature-item">
                        <div class="auth-feature-icon"><i class="fas fa-sliders"></i></div>
                        <span>Flexible and customizable layout</span>
                    </div>
                </div>
            </div>

            <!-- ── Right Panel ────────────────────────── -->
            <div class="auth-panel-right">

                <div class="auth-mobile-brand">
                    <div class="auth-brand-icon"><i class="fas fa-chart-line"></i></div>
                    <span class="auth-brand-name">SB Admin</span>
                </div>

                <div class="auth-card">
                    <?= $this->renderSection('content') ?>
                </div>

                <div class="auth-copyright">
                    &copy; <?= date('Y') ?> SB Admin &nbsp;&middot;&nbsp;
                    <a href="#">Privacy Policy</a> &nbsp;&middot;&nbsp;
                    <a href="#">Terms</a>
                </div>
            </div>

        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="<?= base_url('assets/js/scripts.js') ?>"></script>
    </body>
</html>

<?= $this->extend('layout_clear') ?>
<?= $this->section('content') ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                </ol>
            </nav>

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0 text-white">PROFILE</h5>
                </div>
                <div class="card-body">
                    <h6 class="text-muted">Profil Pengguna</h6>
                    <hr>
                    <p><strong>Username:</strong> <?= $username ?? '-' ?></p>
                    <p><strong>Role:</strong> <?= $role ?? '-' ?></p>
                    <p><strong>Email:</strong> <?= $email ?? '-' ?></p>
                    <p><strong>Waktu Login:</strong> <?= $login_time ?? '-' ?></p>
                    <p><strong>Status Login:</strong> 
                        <span class="badge bg-success"><?= $status_login ?? 'Sudah Login' ?></span>
                    </p>
                </div>
                <div class="card-footer text-center text-muted">
                    © Copyright Toko. All Rights Reserved<br>
                    Designed by BootstrapMade
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
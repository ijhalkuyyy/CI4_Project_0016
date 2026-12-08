<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-4">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <img class="profile-user-img img-fluid img-circle" src="<?= base_url($mhs['foto']) ?>" alt="Foto profil">
                </div>
                <h3 class="profile-username text-center"><?= esc($mhs['nama']) ?></h3>
                <p class="text-muted text-center"><?= esc($mhs['prodi']) ?></p>

                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item"><b>NIM</b> <span class="float-right"><?= esc($mhs['nim']) ?></span></li>
                    <li class="list-group-item"><b>Semester</b> <span class="float-right"><?= esc($mhs['semester']) ?></span></li>
                    <li class="list-group-item"><b>IPK</b> <span class="float-right"><?= esc($mhs['ipk']) ?></span></li>
                    <li class="list-group-item"><b>SKS</b> <span class="float-right"><?= esc($mhs['sks']) ?></span></li>
                </ul>
                <a href="<?= base_url('/') ?>" class="btn btn-primary btn-block"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Biodata</h3></div>
            <div class="card-body">
                <strong><i class="fas fa-university mr-1"></i> Fakultas / Program Studi</strong>
                <p class="text-muted"><?= esc($mhs['fakultas']) ?> &ndash; <?= esc($mhs['prodi']) ?></p>
                <hr>
                <strong><i class="fas fa-calendar mr-1"></i> Angkatan</strong>
                <p class="text-muted"><?= esc($mhs['angkatan']) ?></p>
                <hr>
                <strong><i class="fas fa-envelope mr-1"></i> Email</strong>
                <p class="text-muted"><?= esc($mhs['email']) ?></p>
                <hr>
                <strong><i class="fas fa-phone mr-1"></i> Telepon</strong>
                <p class="text-muted"><?= esc($mhs['telepon']) ?></p>
                <hr>
                <strong><i class="fas fa-map-marker-alt mr-1"></i> Alamat</strong>
                <p class="text-muted"><?= esc($mhs['alamat']) ?></p>
                <hr>
                <strong><i class="fas fa-pencil-alt mr-1"></i> Keahlian</strong>
                <p>
                    <?php foreach ($skills as $s): ?>
                        <span class="badge badge-info"><?= esc($s) ?></span>
                    <?php endforeach; ?>
                </p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

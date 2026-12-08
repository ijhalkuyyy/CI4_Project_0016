<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="small-box bg-info">
            <div class="inner"><h3><?= number_format($total_mhs) ?></h3><p>Total Mahasiswa</p></div>
            <div class="icon"><i class="fas fa-user-graduate"></i></div>
            <a href="<?= base_url('profil') ?>" class="small-box-footer">Lihat profil <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="small-box bg-success">
            <div class="inner"><h3><?= $rata_ipk ?></h3><p>Rata-rata IPK</p></div>
            <div class="icon"><i class="fas fa-chart-line"></i></div>
            <a href="#" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="small-box bg-warning">
            <div class="inner"><h3><?= $total_mk ?></h3><p>Mata Kuliah</p></div>
            <div class="icon"><i class="fas fa-book"></i></div>
            <a href="#" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="small-box bg-danger">
            <div class="inner"><h3><?= $aktif ?><sup style="font-size:20px">%</sup></h3><p>Mahasiswa Aktif</p></div>
            <div class="icon"><i class="fas fa-user-check"></i></div>
            <a href="#" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-calendar-alt mr-1"></i> Jadwal Kuliah Minggu Ini</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr><th>#</th><th>Mata Kuliah</th><th>Dosen</th><th>Hari</th><th>Jam</th><th>Ruang</th></tr>
            </thead>
            <tbody>
                <?php foreach ($jadwal as $i => $j): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= esc($j['mk']) ?></td>
                        <td><?= esc($j['dosen']) ?></td>
                        <td><span class="badge badge-primary"><?= esc($j['hari']) ?></span></td>
                        <td><?= esc($j['jam']) ?></td>
                        <td><?= esc($j['ruang']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

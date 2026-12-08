<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Kiri -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?= base_url('/') ?>" class="nav-link">Home</a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?= base_url('profil') ?>" class="nav-link">Profil</a>
        </li>
    </ul>

    <!-- Kanan -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="far fa-bell"></i>
                <span class="badge badge-warning navbar-badge">3</span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-item dropdown-header">3 Notifikasi</span>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item"><i class="fas fa-book mr-2"></i> Jadwal kuliah baru</a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item"><i class="fas fa-file mr-2"></i> Nilai UTS terbit</a>
            </div>
        </li>
        <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                <img src="<?= base_url('assets/img/WhatsApp Image 2026-12-08 at 14.00.37.jpeg') ?>" class="user-image img-circle elevation-1" alt="User">
                <span class="d-none d-md-inline">Muhammad Afrizal</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <li class="user-header bg-primary">
                    <img src="<?= base_url('assets/img/WhatsApp Image 2026-12-08 at 14.00.37.jpeg') ?>" class="img-circle elevation-2" alt="User">
                    <p>Muhammad Afrizal<small>NIM 25.230.0016</small></p>
                </li>
                <li class="user-footer">
                    <a href="<?= base_url('profil') ?>" class="btn btn-default btn-flat">Profil</a>
                    <a href="#" class="btn btn-default btn-flat float-right">Keluar</a>
                </li>
            </ul>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button"><i class="fas fa-expand-arrows-alt"></i></a>
        </li>
    </ul>
</nav>

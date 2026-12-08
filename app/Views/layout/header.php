<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Dashboard') ?> | CI4 Admin</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css') ?>">
    <!-- OverlayScrollbars -->
    <link rel="stylesheet" href="<?= base_url('assets/vendor/overlayscrollbars/css/OverlayScrollbars.min.css') ?>">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.min.css') ?>">

    <?= $this->renderSection('styles') ?>
</head>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peserta Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 600px;">
    
    
    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white py-3">
            <h5 class="mb-0 fw-semibold">Formulir Tambah Peserta</h5>
        </div>
        <div class="card-body p-4">
            
            
            <form action="<?php echo e(route('pendaftaran.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div class="mb-3">
                    <label for="nama_peserta" class="form-label">Nama Peserta</label>
                    <input type="text" class="form-control" id="nama_peserta" name="nama_peserta" value="<?php echo e(old('nama_peserta')); ?>" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="mb-3">
                    <label for="instansi_kampus" class="form-label">Asal Instansi / Kampus</label>
                    <input type="text" class="form-control" id="instansi_kampus" name="instansi_kampus" value="<?php echo e(old('instansi_kampus')); ?>" placeholder="Contoh: Telkom University" required>
                </div>

                <div class="mb-3">
                    <label for="nomor_kontak" class="form-label">Nomor Kontak (WhatsApp)</label>
                    <input type="tel" class="form-control" id="nomor_kontak" name="nomor_kontak" value="<?php echo e(old('nomor_kontak')); ?>" placeholder="08xxxxxxxxxx" required>
                </div>

                <div class="mb-4">
                    <label for="email_aktif" class="form-label">Email Aktif</label>
                    <input type="email" class="form-control" id="email_aktif" name="email_aktif" value="<?php echo e(old('email_aktif')); ?>" placeholder="nama@email.com" required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="<?php echo e(route('pendaftaran.daftar')); ?>" class="btn btn-secondary">Kembali ke Daftar</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\xampp\htdocs\Kelompok-6-SIUUUUUUU-GG\Eventhub-laravel\resources\views/pendaftaran/tambah.blade.php ENDPATH**/ ?>
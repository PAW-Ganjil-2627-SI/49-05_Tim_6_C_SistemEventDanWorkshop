<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Peserta & Biodata Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">


<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo e(route('pendaftaran.daftar')); ?>">Event & Workshop</a>
        
        <div class="ms-auto">
            <?php if(auth()->guard()->check()): ?>
                
                <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
                    <?php echo csrf_field(); ?>
                    <span class="text-white me-2">Halo, <strong><?php echo e(Auth::user()->username); ?></strong> (<?php echo e(Auth::user()->role); ?>)</span>
                    <button type="submit" class="btn btn-light btn-sm fw-bold text-danger">Logout</button>
                </form>
            <?php else: ?>
                
                <a href="<?php echo e(route('login')); ?>" class="btn btn-light btn-sm fw-bold px-3">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container">
    <h1>Selamat Datang di Website Event & Workshop</h1>
    <p class="text-muted">Berikut adalah data-data dari peserta.</p>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
            <h4 class="mb-0 fs-5 fw-bold">Daftar Peserta Event & Workshop</h4>
            
            
            <a href="<?php echo e(route('pendaftaran.tambah')); ?>" class="btn btn-light btn-sm fw-bold text-primary">+ Tambah Peserta</a>
        </div>
        
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle border">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Nama Peserta</th>
                            <th>Asal Instansi/Kampus</th>
                            <th>Nomor Kontak</th>
                            <th>Email Aktif</th>
                            
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', App\Models\Pendaftaran::class)): ?>
                                <th class="text-center">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $pendaftaran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($index + 1); ?></td>
                            <td><?php echo e($row->nama_peserta); ?></td>
                            <td><?php echo e($row->instansi_kampus); ?></td>
                            <td><?php echo e($row->nomor_kontak); ?></td>
                            <td><?php echo e($row->email_aktif); ?></td>
                            
                            
                            <?php if(auth()->check() && auth()->user()->role === 'admin'): ?>
                            <td class="text-center">
                                <!-- Tombol Edit -->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $row)): ?>
                                    <a href="<?php echo e(route('pendaftaran.edit', $row->id)); ?>" class="btn btn-warning btn-sm me-1">Edit</a>
                                <?php endif; ?>
                                
                                <!-- Tombol Hapus -->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $row)): ?>
                                    <form action="<?php echo e(route('pendaftaran.destroy', $row->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="<?php echo e((auth()->check() && auth()->user()->role === 'admin') ? 6 : 5); ?>" class="text-center text-muted py-4">Belum ada data peserta.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>    
                </table>    
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\xampp\htdocs\Kelompok-6-SIUUUUUUU-GG\Eventhub-laravel\resources\views/pendaftaran/index.blade.php ENDPATH**/ ?>
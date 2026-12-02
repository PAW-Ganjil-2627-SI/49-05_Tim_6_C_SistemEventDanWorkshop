<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku Open Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Katalog Buku — Open Library</h4>
                <span class="badge bg-primary">Total Ditemukan: <?php echo e($totalBuku); ?> buku</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-secondary">
                            <tr>
                                <th width="80">Cover</th>
                                <th>Judul Buku</th>
                                <th>Penulis</th>
                                <th width="140">Tahun Terbit</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $daftarBuku; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="text-center">
                                        <?php if(isset($item['cover_i'])): ?>
                                            <img src="https://covers.openlibrary.org/b/id/<?php echo e($item['cover_i']); ?>-S.jpg" alt="Cover" class="rounded shadow-sm">
                                        <?php else: ?>
                                            <span class="text-muted small">No Cover</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-semibold"><?php echo e($item['title'] ?? '-'); ?></td>
                                    <td>
                                        <?php echo e(isset($item['author_name']) ? implode(', ', $item['author_name']) : 'Tidak diketahui'); ?>

                                    </td>
                                    <td><?php echo e($item['first_publish_year'] ?? '-'); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html><?php /**PATH C:\xampp\htdocs\Kelompok-6-SIUUUUUUU-GG\resources\views/katalog-buku.blade.php ENDPATH**/ ?>
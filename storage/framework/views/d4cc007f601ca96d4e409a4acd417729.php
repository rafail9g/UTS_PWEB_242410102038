<?php $__env->startSection('title', 'Pengelolaan Proyek'); ?>

<?php $__env->startSection('content'); ?>
<h2 class="mb-3">Daftar Proyek Mahasiswa</h2>
<p class="text-muted mb-4">
    Berikut data proyek yang dikerjakan oleh mahasiswa TI, <?php echo e($username ?? 'King'); ?>.
</p>
<div class="table-responsive">
<table class="table align-middle table-hover text-center">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Judul Proyek</th>
            <th>Mata Kuliah</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($index + 1); ?></td>
            <td><?php echo e($item['judul']); ?></td>
            <td><?php echo e($item['matakuliah']); ?></td>
            <td>
                <span class="badge
                    <?php if($item['status'] == 'Selesai'): ?> bg-success
                    <?php elseif($item['status'] == 'Proses'): ?> bg-warning text-dark
                    <?php else: ?> bg-secondary <?php endif; ?>">
                    <?php echo e($item['status']); ?>

                </span>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\UTSPM\resources\views/pengelolaan.blade.php ENDPATH**/ ?>
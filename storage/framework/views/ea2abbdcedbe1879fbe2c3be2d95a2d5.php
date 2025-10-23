<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<h1 class="text-left fw-bold mb-5">Selamat datang, <?php echo e($username ?? ''); ?></h1>
<div class="d-flex flex-wrap justify-content-center gap-4 mt-4">
    <div class="bg-warning text-dark px-5 py-4 rounded-4 text-center fs-4 fw-semibold shadow">
        Total Proyek: <?php echo e($stats['total_proyek']); ?>

    </div>
    <div class="bg-warning text-dark px-5 py-4 rounded-4 text-center fs-4 fw-semibold shadow">
        Total SKS Mata Kuliah: <?php echo e($stats['total_matkul']); ?>

    </div>
        <div class="bg-warning text-dark px-5 py-4 rounded-4 text-center fs-4 fw-semibold shadow">
        Total SKS Mata Kuliah Belum di Tempuh: <?php echo e($stats['total_belum']); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\UTSPM\resources\views/dashboard.blade.php ENDPATH**/ ?>
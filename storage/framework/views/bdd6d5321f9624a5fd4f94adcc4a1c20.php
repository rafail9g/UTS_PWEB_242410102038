<?php $__env->startSection('title', 'Profil Pengguna'); ?>

<?php $__env->startSection('content'); ?>
<h2 class="mb-3">Profil Pengguna</h2>
<p class="text-muted mb-4">Informasi akun yang sedang login:</p>

<table class="table align-middle table-striped table-hover">
    <tr>
        <th>Nama</th>
        <td><?php echo e($user['nama']); ?></td>
    </tr>
    <tr>
        <th>Email</th>
        <td><?php echo e($user['email']); ?></td>
    </tr>
    <tr>
        <th>NIM</th>
        <td><?php echo e($user['nim']); ?></td>
    </tr>
    <tr>
        <th>Program Studi</th>
        <td><?php echo e($user['prodi']); ?></td>
    </tr>
    <tr>
        <th>Universitas</th>
        <td><?php echo e($user['universitas']); ?></td>
    </tr>
</table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\UTSPM\resources\views/profile.blade.php ENDPATH**/ ?>
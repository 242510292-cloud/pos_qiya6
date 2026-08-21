

<?php $__env->startSection('title', 'Edit Jenis Produk'); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="container mt-4">

    <div class="mb-4">
        <h1 class="fw-bold text-primary">
            Edit Jenis Produk
        </h1>

        <p class="text-muted">
            Perbarui informasi jenis produk.
        </p>
    </div>

    <div class="card shadow-sm border-0">

        <div class="card-header bg-info text-white">
            <strong>Form Edit Jenis Produk</strong>
        </div>

        <div class="card-body">

            <form action="<?php echo e(route('jenis-produk.update', $jenisProduk->id)); ?>"
                  method="POST">

                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="mb-3">
                    <label for="nama_jenis" class="form-label fw-bold">
                        Nama Jenis Produk
                    </label>

                    <input
                        type="text"
                        id="nama_jenis"
                        name="nama_jenis"
                        class="form-control <?php $__errorArgs = ['nama_jenis'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        value="<?php echo e(old('nama_jenis', $jenisProduk->nama_jenis)); ?>"
                        required
                    >

                    <?php $__errorArgs = ['nama_jenis'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback">
                            <?php echo e($message); ?>

                        </div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                

                <a href="<?php echo e(route('jenis-produk.index')); ?>"
                   class="btn btn-secondary">
                    Kembali
                </a>

                <button type="submit"
                        class="btn btn-primary">
                    Update
                </button>

            </form>

        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pos_qiya6\resources\views/jenis_produk/edit.blade.php ENDPATH**/ ?>
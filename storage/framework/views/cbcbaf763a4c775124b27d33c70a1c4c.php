

<?php $__env->startSection('title', 'Tambah Jenis Produk'); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="container mt-4">

    <div class="mb-4">
        <h1 class="fw-bold text-primary">
            Tambah Jenis Produk
        </h1>

        <p class="text-muted">
            Tambahkan jenis produk baru ke dalam sistem POS.
        </p>
    </div>

    <div class="card shadow-sm border-0">

        <div class="card-header bg-info text-white">
            <strong>Form Jenis Produk</strong>
        </div>

        <div class="card-body">

            <form action="<?php echo e(route('jenis-produk.store')); ?>" method="POST">

                <?php echo csrf_field(); ?>

                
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
                        placeholder="Contoh: Makanan"
                        value="<?php echo e(old('nama_jenis')); ?>"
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
                    Simpan
                </button>

            </form>

        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pos_qiya5\resources\views/jenis_produk/create.blade.php ENDPATH**/ ?>
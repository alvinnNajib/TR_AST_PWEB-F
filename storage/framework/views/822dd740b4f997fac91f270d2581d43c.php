<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(isset($donation) ? 'Edit Donasi' : 'Donasi Baru'); ?> - Portal Donasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f5; }
        .card { border: 0; border-radius: 14px; box-shadow: 0 2px 10px rgba(0, 0, 0, .06); }
        .card-header-green { background: linear-gradient(135deg, #198754, #0f5132); color: #fff;
                             border-radius: 14px 14px 0 0; padding: 20px 24px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark mb-4" style="background:#0f5132">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="<?php echo e(route('donations.index')); ?>">
                <i class="bi bi-heart-fill me-1"></i> Portal Donasi
            </a>
        </div>
    </nav>

    <div class="container pb-5" style="max-width: 560px;">

        <?php if (! (isset($donation))): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-2"><i class="bi bi-bank me-1"></i> Tujuan Transfer</h6>
                    <p class="small text-muted mb-2">
                        Transfer terlebih dahulu ke salah satu rekening berikut, lalu unggah bukti transfernya pada form di bawah.
                    </p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Bank BCA</span><strong>1234 5678 90</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Bank BRI</span><strong>0987 6543 21</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Bank Mandiri</span><strong>1122 3344 55</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>DANA</span><strong>0812 3456 7890</strong>
                        </li>
                    </ul>
                    <small class="text-muted">a.n. Yayasan Portal Donasi (data contoh)</small>
                </div>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header-green">
                <h5 class="mb-1"><?php echo e(isset($donation) ? 'Edit Donasi' : 'Form Donasi'); ?></h5>
                <small class="opacity-75">Pilih tujuan penyaluran, lalu isi nominal donasi Anda.</small>
            </div>

            <div class="card-body p-4">
                <form action="<?php echo e(isset($donation) ? route('donations.update', $donation) : route('donations.store')); ?>"
                      method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <?php if(isset($donation)): ?>
                        <?php echo method_field('PUT'); ?>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Donatur</label>
                        <input type="text" name="donor_name" value="<?php echo e(old('donor_name', $donation->donor_name ?? '')); ?>"
                               class="form-control <?php $__errorArgs = ['donor_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Nama lengkap">
                        <?php $__errorArgs = ['donor_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Disalurkan Untuk</label>
                        <select name="tujuan" class="form-select <?php $__errorArgs = ['tujuan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <option value="">-- Pilih tujuan --</option>
                            <?php $__currentLoopData = \App\Models\Donation::TUJUAN; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($t); ?>" <?php echo e(old('tujuan', $donation->tujuan ?? '') == $t ? 'selected' : ''); ?>><?php echo e($t); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['tujuan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nominal Donasi</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="amount" value="<?php echo e(old('amount', $donation->amount ?? '')); ?>"
                                   class="form-control <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Minimal 1.000">
                            <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pesan / Doa (opsional)</label>
                        <textarea name="message" rows="3" class="form-control"
                                  placeholder="Tulis pesan untuk penerima donasi"><?php echo e(old('message', $donation->message ?? '')); ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Bukti Transfer</label>
                        <input type="file" name="bukti" accept="image/*"
                               class="form-control <?php $__errorArgs = ['bukti'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['bukti'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <small class="text-muted">
                            Format gambar (JPG/PNG), maksimal 2 MB.
                            <?php if(isset($donation) && $donation->bukti): ?>
                                Bukti saat ini: <a href="<?php echo e(asset('storage/' . $donation->bukti)); ?>" target="_blank">lihat</a>.
                                Kosongkan jika tidak diganti.
                            <?php endif; ?>
                        </small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success flex-grow-1">
                            <i class="bi bi-heart me-1"></i> Simpan
                        </button>
                        <a href="<?php echo e(route('donations.index')); ?>" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html><?php /**PATH C:\xampp\htdocs\TR_AST_PW\TR_AST_PWEB-F\resources\views/donations/form.blade.php ENDPATH**/ ?>
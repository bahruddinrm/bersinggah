<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Coffee Shop</title>
    <link rel="stylesheet" href="/template/pelanggan/style.css">
</head>
<body>
    <div class="container" style="max-width:400px;margin:50px auto;">
        <h2 style="text-align:center;">Register</h2>

        <?php if (session()->getFlashdata('error')): ?>
            <div style="color:red;text-align:center;margin-bottom:10px;">
                <?= session()->getFlashdata('error'); ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div style="color:green;text-align:center;margin-bottom:10px;">
                <?= session()->getFlashdata('success'); ?>
            </div>
        <?php endif; ?>

        <form action="/auth/doRegister" method="post">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" required value="<?= old('nama') ?>">
            </div>
            <br>
            <div class="form-group">
                <label>WA</label>
                <input type="text" name="wa" class="form-control" required value="<?= old('wa') ?>">
            </div>
            <br>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required value="<?= old('email') ?>">
            </div>
            <br>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <br>
            <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="Kasir">Kasir</option>
                    <option value="Dapur">Dapur</option>
                    <option value="Pelanggan">Pelanggan</option>
                </select>
            </div>
            <br>
            <button type="submit" class="btn amado-btn w-100">Register</button>
        </form>

        <div style="text-align:center; margin-top:15px;">
            <p>Sudah punya akun?</p>
            <a href="/login" class="btn amado-btn w-100" style="background:#555;color:#fff;">
                Login
            </a>
        </div>
    </div>
</body>
</html>

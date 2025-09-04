<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Coffee Shop</title>
    <link rel="stylesheet" href="/template/pelanggan/style.css">
</head>

<body>
    <div class="container" style="max-width:400px;margin:50px auto;">
        <h2 style="text-align:center;">Login</h2>

        <?php if (session()->getFlashdata('error')): ?>
            <div style="color:red;text-align:center;margin-bottom:10px;">
                <?= session()->getFlashdata('error'); ?>
            </div>
        <?php endif; ?>

        <form action="/auth/doLogin" method="post">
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
                <label>Login Sebagai</label>
                <select name="role" class="form-control" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="Kasir">Kasir</option>
                    <option value="Dapur">Dapur</option>
                    <option value="Pelanggan">Pelanggan</option>
                </select>
            </div>
            <br>
            <button type="submit" class="btn amado-btn w-100">Login</button>
        </form>
        <div style="text-align:center; margin-top:15px;">
            <p>Belum punya akun?</p>
            <a href="/auth/register" class="btn amado-btn w-100" style="background:#555;color:#fff;">
                Register
            </a>
        </div>
    </div>
</body>

</html>
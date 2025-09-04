<?= $this->extend('layout/layoutLogin'); ?>
<?= $this->section('login'); ?>

<!-- Bootstrap 5 JS (sudah include Popper.js) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="limiter">
    <div class="container-login100">
        <div class="wrap-login100">
            <form class="login100-form validate-form" method="post" action="<?= base_url('auth/doLogin'); ?>">
                <span class="login100-form-title p-b-43">
                    Login to Bersinggah
                </span>
                <?php if (session()->getFlashdata('error')): ?>
                    <div style="color:red;text-align:center;margin-bottom:10px;">
                        <?= session()->getFlashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <div class="wrap-input100 validate-input" data-validate="Valid email is required: ex@abc.xyz">
                    <input class="input100" type="text" name="email">
                    <span class="focus-input100"></span>
                    <span class="label-input100">Email</span>
                </div>

                <div class="wrap-input100 validate-input" data-validate="Password is required">
                    <input class="input100" type="password" name="password">
                    <span class="focus-input100"></span>
                    <span class="label-input100">Password</span>
                </div>

                <select name="role" class="form-control wrap-input100 validate-input" required>
                    <option selected disabled>-- Pilih Role --</option>
                    <option value="Pelanggan">Pelanggan</option>
                    <option value="Kasir">Kasir</option>
                    <option value="Dapur">Dapur</option>
                </select>

                <div class="flex-sb-m w-full p-t-3 p-b-32">
                    <div>
                        <a href="#" class="txt1">
                            Forgot Password?
                        </a>
                    </div>
                    <div>
                        <!-- Trigger Modal -->
                        <a href="#" class="txt1" data-bs-toggle="modal" data-bs-target="#modalRegister">
                            Buat akun untuk login pelanggan
                        </a>
                    </div>
                </div>

                <div class="container-login100-form-btn">
                    <button class="login100-form-btn" type="submit">
                        Login
                    </button>
                </div>

                <div class="text-center p-t-46 p-b-20">
                    <span class="txt2">or sign up using</span>
                </div>

                <div class="login100-form-social flex-c-m">
                    <a href="#" class="login100-form-social-item flex-c-m bg1 m-r-5">
                        <i class="fa fa-facebook-f" aria-hidden="true"></i>
                    </a>
                    <a href="#" class="login100-form-social-item flex-c-m bg2 m-r-5">
                        <i class="fa fa-twitter" aria-hidden="true"></i>
                    </a>
                </div>
            </form>

            <div class="login100-more" style="background-image: url('/template/login/images/bgLogin.jpg');">
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalRegister" tabindex="-1" aria-labelledby="modalRegisterLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="<?= base_url('auth/doRegister'); ?>">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalRegisterLabel">Register Akun Pelanggan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label for="wa" class="form-label">No. WhatsApp</label>
                        <input type="text" class="form-control" id="wa" name="wa" required>
                    </div>
                    <div class="mb-3">
                        <label for="emailReg" class="form-label">Email</label>
                        <input type="email" class="form-control" id="emailReg" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="passwordReg" class="form-label">Password</label>
                        <input type="password" class="form-control" id="passwordReg" name="password" required>
                    </div>
                    <div class="mb-3" hidden>
                        <label for="roleReg" class="form-label">Role</label>
                        <input type="text" class="form-control" id="roleReg" name="role" value="Pelanggan" readonly>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Daftar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const modalEl = document.getElementById("modalRegister");
        const registerForm = modalEl.querySelector("form");

        registerForm.addEventListener("submit", function(e) {
            const nama = registerForm.querySelector("#nama").value.trim();
            const wa = registerForm.querySelector("#wa").value.trim();
            const email = registerForm.querySelector("#emailReg").value.trim();
            const password = registerForm.querySelector("#passwordReg").value.trim();
            const role = registerForm.querySelector("#roleReg").value;

            if (nama === "" || wa === "" || email === "" || password === "" || role === "" || role === null) {
                e.preventDefault();
                alert("Semua field wajib diisi!");
                return false;
            }

            if (isNaN(wa)) {
                e.preventDefault();
                alert("Nomor WhatsApp harus berupa angka!");
                return false;
            }
        });
    });
</script>

<?php if (session()->getFlashdata('success')): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?= session()->getFlashdata('success'); ?>',
            showConfirmButton: false,
            timer: 2000
        });
    </script>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: '<?= session()->getFlashdata('error'); ?>',
            showConfirmButton: true
        });
    </script>
<?php endif; ?>

<?= $this->endsection(); ?>
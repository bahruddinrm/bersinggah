<?= $this->extend('layout/layoutAdmin'); ?>
<?= $this->section('breadcrumb'); ?>
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="page-header-title">
                    <h5 class="m-b-10">Barang</h5>
                    <!-- <p class="m-b-0">Welcome to Mega Able</p> -->
                </div>
            </div>
            <div class="col-md-4">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="barang"> <i class="fa fa-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="#!">Barang</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<?= $this->endsection(); ?>

<?= $this->section('content'); ?>
<div class="card">
    <div class="card-header">
        <h4>Barang</h4>
        <div class="card-header-right">
            <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahBarang">
                <i class="ti-plus"></i> Tambah Barang
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Tampilkan Flash Data -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="table-hover">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Gambar</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1 + (10 * (intval($_GET['page'] ?? 1) - 1));
                    foreach ($barang as $b) : ?>
                        <tr>
                            <th scope="row"><?= $no++; ?></th>
                            <td>
                                <img src="<?= base_url('gambar/' . $b['gambar']); ?>" width="60" class="img-thumbnail">
                            </td>
                            <td><?= esc($b['namaBarang']); ?></td>
                            <td><?= esc($b['kategori']); ?></td>
                            <td><?= esc($b['deskripsi']); ?></td>
                            <td>Rp<?= number_format($b['harga'], 0, ',', '.'); ?></td>
                            <td>
                                <div class="dropdown">
                                    <button style="margin-right: -50px;" class="btn btn-info dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                        Info
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <li><a class="dropdown-item editBarangBtn" href="#"
                                                data-id="<?= $b['idBarang']; ?>"
                                                data-nama="<?= esc($b['namaBarang']); ?>"
                                                data-kategori="<?= esc($b['kategori']); ?>"
                                                data-deskripsi="<?= esc($b['deskripsi']); ?>"
                                                data-harga="<?= $b['harga']; ?>"
                                                data-gambar="<?= base_url('gambar/' . $b['gambar']); ?>">Edit</a></li>
                                        <li>
                                            <a href="<?= base_url('admin/hapusBarang/' . $b['idBarang']); ?>" class="dropdown-item btn-hapus-barang" data-id="<?= $b['idBarang']; ?>" data-nama="<?= esc($b['namaBarang']); ?>">Hapus</a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3">
                <?= $pager->links('default', 'bs_full') ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Barang -->
<div class="modal fade" id="tambahBarang" tabindex="-1" aria-labelledby="addItemModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addItemModalLabel">Tambah Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addItemForm" action="<?= base_url('admin/simpanBarang'); ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field(); ?>
                    <div class="mb-3">
                        <label for="namaBarang" class="form-label">Nama Barang</label>
                        <input type="text" class="form-control" id="namaBarang" name="namaBarang" required>
                    </div>
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select class="form-control" name="kategori" id="kategori" required>
                            <option value="" selected disabled>-- Pilih Kategori ---</option>
                            <option value="Makanan">Makanan</option>
                            <option value="Minuman">Minuman</option>
                            <option value="Snack">Snack</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga</label>
                        <input type="number" class="form-control" id="harga" name="harga" required>
                    </div>
                    <div class="mb-3">
                        <label for="gambar" class="form-label">Gambar</label>
                        <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Barang -->
<div class="modal fade" id="editBarang" tabindex="-1" aria-labelledby="editItemModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editItemModalLabel">Edit Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editItemForm" action="<?= base_url('admin/updateBarang'); ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field(); ?>
                    <input type="hidden" id="editIdBarang" name="idBarang"> <!-- ID Barang (Hidden) -->
                    <div class="mb-3">
                        <label for="editNamaBarang" class="form-label">Nama Barang</label>
                        <input type="text" class="form-control" id="editNamaBarang" name="namaBarang" required>
                    </div>
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select class="form-control" name="kategori" id="editKategori" required>
                            <option value="" selected disabled>-- Pilih Kategori ---</option>
                            <option value="Makanan">Makanan</option>
                            <option value="Minuman">Minuman</option>
                            <option value="Snack">Snack</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="editDeskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="editDeskripsi" name="deskripsi" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editHarga" class="form-label">Harga</label>
                        <input type="number" class="form-control" id="editHarga" name="harga" required>
                    </div>
                    <div class="mb-3">
                        <label for="editGambar" class="form-label">Gambar</label>
                        <input type="file" class="form-control" id="editGambar" name="gambar" accept="image/*">
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar.</small>
                        <div class="mt-2">
                            <img id="editPreviewGambar" src="" width="100" class="img-thumbnail">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Barang -->
<script>
    // Jika ada error, buka modal otomatis
    <?php if (session()->getFlashdata('error')): ?>
        var modalTambahBarang = new bootstrap.Modal(document.getElementById('tambahBarang'));
        modalTambahBarang.show();
    <?php endif; ?>
</script>
<!-- Dropdown Aksi -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var dropdown = document.querySelector("#dropdownMenuButton");
        console.log(dropdown); // Cek apakah elemen ditemukan
        if (dropdown) {
            new bootstrap.Dropdown(dropdown);
        } else {
            console.error("Dropdown button tidak ditemukan di DOM!");
        }
    });
</script>
<!-- Modal Edit Barang -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Ketika tombol edit diklik
        document.querySelectorAll(".editBarangBtn").forEach(button => {
            button.addEventListener("click", function() {
                let id = this.getAttribute("data-id");
                let nama = this.getAttribute("data-nama");
                let kategori = this.getAttribute("data-kategori");
                let deskripsi = this.getAttribute("data-deskripsi");
                let harga = this.getAttribute("data-harga");
                let gambar = this.getAttribute("data-gambar");

                // Masukkan data ke modal edit
                document.getElementById("editIdBarang").value = id;
                document.getElementById("editNamaBarang").value = nama;
                document.getElementById("editKategori").value = kategori;
                document.getElementById("editDeskripsi").value = deskripsi;
                document.getElementById("editHarga").value = harga;
                document.getElementById("editPreviewGambar").src = gambar;

                // Tampilkan modal edit
                var editModal = new bootstrap.Modal(document.getElementById("editBarang"));
                editModal.show();
            });
        });
    });
</script>
<!-- Sweet Alert -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const hapusButtons = document.querySelectorAll('.btn-hapus-barang');

        hapusButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const id = this.dataset.id;
                const nama = this.dataset.nama;

                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: `Barang "${nama}" akan dihapus permanen!`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Redirect ke controller hapus
                        window.location.href = "<?= base_url('admin/hapusBarang/') ?>" + id;
                    }
                });
            });
        });
    });
</script>

<?php if (session()->getFlashdata('success')): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "<?= session()->getFlashdata('success'); ?>",
                showConfirmButton: false,
                timer: 2000
            });
        });
    </script>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: "<?= esc(session()->getFlashdata('error')) ?>",
            });
        });
    </script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->endsection(); ?>
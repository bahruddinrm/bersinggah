<?= $this->extend("layout/layoutPelanggan"); ?>
<?= $this->section('content'); ?>

<style>
    .cart-area {
        width: 100%;
        padding: 50px 30px;
    }

    .cart-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
    }

    .cart-table th,
    .cart-table td {
        padding: 15px;
        text-align: center;
        border-bottom: 1px solid #f0f0f0;
    }

    .cart-table th {
        background: #f7f7f7;
        font-weight: 600;
    }

    .cart-table img {
        width: 70px;
        border-radius: 10px;
    }

    .cart-total {
        text-align: right;
        font-size: 20px;
        font-weight: bold;
        margin-top: 20px;
    }

    .btn-checkout {
        background: #ff4c4c;
        color: #fff;
        padding: 12px 30px;
        border-radius: 25px;
        font-weight: bold;
        text-decoration: none;
        transition: 0.3s;
        cursor: pointer;
        border: none;
    }

    .btn-checkout:hover {
        background: #e63939;
    }

    /* Pastikan modal selalu berada paling depan */
    .modal {
        z-index: 9999 !important;
    }

    .modal-backdrop {
        z-index: 9998 !important;
    }

    /* Matikan z-index dari wrapper bawaan template */
    .main-content-wrapper,
    .cart-area,
    .newsletter-area,
    .search-wrapper-area {
        position: relative !important;
        z-index: auto !important;
    }
</style>

<div class="cart-area">
    <h2 class="mb-4">🛒 Keranjang Belanja</h2>

    <?php if (!empty($keranjang) && count($keranjang) > 0): ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                foreach ($keranjang as $item):
                    $subtotal = $item['harga'] * $item['qty'];
                    $total += $subtotal;
                ?>
                    <tr>
                        <td><img src="/gambar/<?= esc($item['gambar']) ?>" alt="<?= esc($item['namaBarang']) ?>"></td>
                        <td><?= esc($item['namaBarang']) ?></td>
                        <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                        <td><?= esc($item['qty']) ?></td>
                        <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                        <td>
                            <a href="#"
                                data-id-keranjang="<?= esc($item['idKeranjang'], 'attr') ?>"
                                data-nama-barang="<?= esc($item['namaBarang'], 'attr') ?>"
                                class="btn btn-sm btn-danger btn-hapus-item"
                                aria-label="Hapus <?= esc($item['namaBarang'], 'attr') ?>">
                                Hapus
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="cart-total">
            Total: Rp <?= number_format($total, 0, ',', '.') ?>
        </div>

        <div class="text-right mt-4">
            <!-- Tombol Checkout buka modal -->
            <button type="button" class="btn-checkout" data-bs-toggle="modal" data-bs-target="#checkoutModal">
                Checkout
            </button>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            Keranjang masih kosong. Yuk belanja dulu 😊
        </div>
    <?php endif; ?>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deleteUrlBase = "<?= base_url('daftarmenu/hapusKeranjang/'); ?>";

        document.body.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-hapus-item');
            if (!btn) return;

            e.preventDefault();

            const id = btn.dataset.idKeranjang;
            const nama = btn.dataset.namaBarang || 'Item';

            Swal.fire({
                title: 'Hapus item ini?',
                text: `Barang "${nama}" akan dihapus permanen!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = deleteUrlBase + encodeURIComponent(id);
                }
            });
        });
    });
</script>

<?php if (session()->getFlashdata('success')): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: "<?= session()->getFlashdata('success'); ?>",
                showCancelButton: false,
                timer: 2000,
            });
        });
    </script>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: "<?= esc(session()->getFlashdata('error')); ?>",
            });
        });
    </script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Modal Checkout (letakkan di luar .cart-area) -->
<?php if (!empty($keranjang) && count($keranjang) > 0): ?>
    <div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-4 shadow">
                <div class="modal-header">
                    <h5 class="modal-title" id="checkoutModalLabel">Konfirmasi Checkout</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p>Berikut adalah ringkasan pesanan Anda:</p>
                    <ul class="list-group mb-3">
                        <?php foreach ($keranjang as $item): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?= esc($item['namaBarang']) ?></strong> <br>
                                    <small><?= esc($item['qty']) ?> x Rp <?= number_format($item['harga'], 0, ',', '.') ?></small>
                                </div>
                                <span>Rp <?= number_format($item['harga'] * $item['qty'], 0, ',', '.') ?></span>
                            </li>
                        <?php endforeach; ?>
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>Total</strong>
                            <strong>Rp <?= number_format($total, 0, ',', '.') ?></strong>
                        </li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <form action="<?= base_url('daftarmenu/prosesCheckout'); ?>" method="post">
                        <button type="submit" class="btn btn-success">Konfirmasi Checkout</button>
                    </form>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?= $this->endsection(); ?>
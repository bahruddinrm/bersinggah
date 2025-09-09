<?= $this->extend('layout/layoutPelanggan'); ?>
<?= $this->section('content'); ?>

<div class="container mt-4">
    <h3>Riwayat Pesanan <?= esc($namaPelanggan) ?></h3>

    <?php if (!empty($pesanan)): ?>
        <?php foreach ($pesanan as $p): ?>
            <div class="card mb-3 shadow-sm">
                <div class="card-header bg-primary text-white">
                    Pesanan #<?= $p['idPesanan']; ?> - <?= date('d M Y H:i', strtotime($p['tanggal'])); ?>
                    <span class="badge bg-warning text-dark float-end"><?= esc($p['status']); ?></span>
                </div>
                <div class="card-body">
                    <p><strong>Total:</strong> Rp<?= number_format($p['total'], 0, ',', '.'); ?></p>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($p['detail'] as $d): ?>
                                <tr>
                                    <td><?= esc($d['namaBarang']); ?></td>
                                    <td><?= esc($d['jumlah']); ?></td>
                                    <td>Rp<?= number_format($d['harga'], 0, ',', '.'); ?></td>
                                    <td>Rp<?= number_format($d['subTotal'], 0, ',', '.'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="alert alert-info">Belum ada pesanan.</div>
    <?php endif; ?>
</div>

<?= $this->endsection(); ?>
<?= $this->extend('layout/layoutAdmin'); ?>
<?= $this->section('breadcrumb'); ?>
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="page-header-title">
                    <h5 class="m-b-10">Detail Pesanan</h5>
                </div>
            </div>
            <div class="col-md-4">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="detailPesanan"> <i class="fa fa-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="#!">Detail Pesanan</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<?= $this->endsection(); ?>

<?= $this->section('content'); ?>
<div class="container mt-4">
    <h3>Detail Pesanan #<?= $pesanan['idPesanan']; ?></h3>
    <p><strong>Pelanggan:</strong> <?= esc($pesanan['namaPelanggan']); ?></p>
    <p><strong>Tanggal:</strong> <?= date('d M Y H:i', strtotime($pesanan['tanggal'])); ?></p>
    <p><strong>Status:</strong> <?= esc($pesanan['status']); ?></p>
    <p><strong>Total:</strong> Rp<?= number_format($pesanan['total'], 0, ',', '.'); ?></p>

    <h5>Daftar Barang</h5>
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
            <?php foreach ($detail as $d): ?>
                <tr>
                    <td><?= esc($d['namaBarang']); ?></td>
                    <td><?= esc($d['jumlah']); ?></td>
                    <td>Rp<?= number_format($d['harga'], 0, ',', '.'); ?></td>
                    <td>Rp<?= number_format($d['subTotal'], 0, ',', '.'); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <form action="<?= site_url('admin/pesanan/updateStatus/' . $pesanan['idPesanan']); ?>" method="post" class="mt-3">
        <div class="row">
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="Pending" <?= $pesanan['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="Diproses" <?= $pesanan['status'] == 'Diproses' ? 'selected' : ''; ?>>Diproses</option>
                    <option value="Selesai" <?= $pesanan['status'] == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-success">Update Status</button>
            </div>
        </div>
    </form>
</div>
<?= $this->endsection(); ?>
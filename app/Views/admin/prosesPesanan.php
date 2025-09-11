<?= $this->extend('layout/layoutAdmin'); ?>
<?= $this->section('breadcrumb'); ?>
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="page-header-title">
                    <h5 class="m-b-10">Pesanan</h5>
                </div>
            </div>
            <div class="col-md-4">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="pesanan"> <i class="fa fa-home"></i> </a>
                    </li>
                    <li class="breadcrumb-item"><a href="#!">Pesanan</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<?= $this->endsection(); ?>

<?= $this->section('content'); ?>
<div class="container mt-4">
    <h3>Daftar Pesanan</h3>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success'); ?></div>
    <?php endif; ?>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID Pesanan</th>
                <th>Nama Pelanggan</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($pesanan as $p): ?>
            <tr>
                <td><?= $p['idPesanan']; ?></td>
                <td><?= esc($p['namaPelanggan']); ?></td>
                <td><?= date('d M Y H:i', strtotime($p['tanggal'])); ?></td>
                <td>Rp<?= number_format($p['total'], 0, ',', '.'); ?></td>
                <td>
                    <?php 
                        $status = strtolower($p['status']);
                        $badgeClass = 'bg-secondary'; // default

                        if ($status === 'pending') {
                            $badgeClass = 'bg-warning text-dark';
                        } elseif ($status === 'proses') {
                            $badgeClass = 'bg-success';
                        } elseif ($status === 'selesai') {
                            $badgeClass = 'bg-primary';
                        } elseif ($status === 'batal') {
                            $badgeClass = 'bg-danger';
                        }
                    ?>
                    <span class="badge <?= $badgeClass; ?>"><?= esc($p['status']); ?></span>
                </td>
                <td>
                    <a href="<?= site_url('admin/detailPesanan/' . $p['idPesanan']); ?>" class="btn btn-info btn-sm">
                        Detail
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endsection(); ?>
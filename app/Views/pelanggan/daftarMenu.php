<?= $this->extend('layout/layoutPelanggan'); ?>
<?= $this->section('content'); ?>

<style>
    .modal-backdrop {
        z-index: 1040;
    }

    .modal {
        z-index: 1050;
    }

    .modal-content {
        max-height: 80vh;
        overflow-y: auto;
    }

    .menu-area {
        width: 100%;
        padding: 30px;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 20px;
    }

    .product-card {
        background: #fff;
        border-radius: 12px;
        padding: 15px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        text-align: center;
        transition: transform 0.2s;
    }

    .product-card:hover {
        transform: translateY(-5px);
    }

    .product-card img {
        max-width: 100%;
        height: 150px;
        object-fit: contain;
        margin-bottom: 10px;
        border-radius: 10px;
    }

    .product-card h5 {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .product-card p {
        font-size: 16px;
        color: #555;
        margin-bottom: 12px;
    }

    .btn-add {
        background: #ff4c4c;
        color: #fff;
        padding: 8px 20px;
        border-radius: 20px;
        font-weight: bold;
        text-decoration: none;
        transition: 0.3s;
    }

    .btn-add:hover {
        background: #e63939;
    }
</style>

<div class="menu-area">
    <!-- PERUBAHAN: ganti struktur daftar produk -->
    <div class="product-grid">
        <?php foreach ($barang as $b) : ?>
            <div class="product-card">
                <a href="javascript:void(0)"
                    data-toggle="modal"
                    data-target="#detailModal"
                    data-id="<?= $b['idBarang']; ?>"
                    data-nama="<?= $b['namaBarang']; ?>"
                    data-harga="<?= $b['harga']; ?>"
                    data-gambar="/gambar/<?= $b['gambar']; ?>"
                    data-deskripsi="<?= $b['deskripsi']; ?>">
                    <img src="/gambar/<?= $b['gambar']; ?>" alt="<?= $b['namaBarang']; ?>">
                    <h5><?= $b['namaBarang']; ?></h5>
                    <p>Rp<?= number_format($b['harga'], 0, ',', '.'); ?></p>
                </a>
                <a href="javascript:void(0)"
                    class="btn-add"
                    data-toggle="modal"
                    data-target="#detailModal"
                    data-id="<?= $b['idBarang']; ?>"
                    data-nama="<?= $b['namaBarang']; ?>"
                    data-harga="<?= $b['harga']; ?>"
                    data-gambar="/gambar/<?= $b['gambar']; ?>"
                    data-deskripsi="<?= $b['deskripsi']; ?>">
                    + Keranjang
                </a>
            </div>
        <?php endforeach ?>
    </div>

    <div class="d-flex justify-content-center mt-3">
        <?= $pager->links('default', 'bs_full') ?>
    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="detailModal" tabindex="-1" role="dialog" data-backdrop="false">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modalNama" class="modal-title"></h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body row">
                <div class="col-md-5">
                    <img id="modalGambar" src="" class="img-fluid rounded">
                </div>
                <div class="col-md-7">
                    <h4 id="modalHarga"></h4>
                    <p id="modalDeskripsi"></p>
                    <form id="formKeranjang">
                        <input type="hidden" name="idBarang" id="modalId">
                        <div class="form-group">
                            <label>Jumlah</label>
                            <input type="number" name="qty" class="form-control" value="1" min="1">
                        </div>
                        <button type="submit" class="btn btn-primary">Tambah ke Keranjang</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- tambahkan SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).on("click", "[data-target='#detailModal']", function() {
        let id = $(this).data("id");
        let nama = $(this).data("nama");
        let harga = $(this).data("harga");
        let gambar = $(this).data("gambar");
        let deskripsi = $(this).data("deskripsi");

        $("#modalId").val(id);
        $("#modalNama").text(nama);
        $("#modalHarga").text("Rp" + new Intl.NumberFormat('id-ID').format(harga));
        $("#modalGambar").attr("src", gambar);
        $("#modalDeskripsi").text(deskripsi);
    });

    $("#formKeranjang").on("submit", function(e) {
        e.preventDefault();

        $.ajax({
            url: "<?= site_url('daftarmenu/tambahKeranjang') ?>",
            method: "POST",
            data: $(this).serialize(),
            success: function(res) {
                // gunakan SweetAlert2
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Barang berhasil ditambahkan ke keranjang.',
                    timer: 2000,
                    showConfirmButton: false
                });

                $("#detailModal").modal("hide");
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Barang gagal ditambahkan ke keranjang.'
                });
            }
        });
    });
</script>

<?= $this->endsection(); ?>
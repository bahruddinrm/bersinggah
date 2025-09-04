<?= $this->extend('layout/layoutPelanggan'); ?>
<?= $this->section('daftarMenu'); ?>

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
</style>

<div class="products-catagories-area clearfix">
    <div class="amado-pro-catagory clearfix">
        <?php foreach ($barang as $b) : ?>
            <div class="single-products-catagory clearfix">
                <a href="javascript:void(0)"
                    data-toggle="modal"
                    data-target="#detailModal"
                    data-id="<?= $b['idBarang']; ?>"
                    data-nama="<?= $b['namaBarang']; ?>"
                    data-harga="<?= $b['harga']; ?>"
                    data-gambar="/gambar/<?= $b['gambar']; ?>"
                    data-deskripsi="<?= $b['deskripsi']; ?>">
                    <img src="/gambar/<?= $b['gambar']; ?>" alt="">
                    <div class="hover-content">
                        <div class="line"></div>
                        <p>Rp<?= number_format($b['harga'], 0, ',', '.'); ?></p>
                        <h4><?= $b['namaBarang']; ?></h4>
                    </div>
                </a>
            </div>
        <?php endforeach ?>
    </div>

    <div class="d-flex justify-content-center mt-3">
        <?= $pager->links('default', 'bs_full') ?>
    </div>
</div>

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
                alert("Barang berhasil ditambahkan ke keranjang!");
                $("#detailModal").modal("hide");
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert("Gagal menambahkan ke keranjang.");
            }
        });

        // $.ajax({
        //     url: "< ?= site_url('daftarmenu/tambahKeranjang') ?>", // pakai site_url biar aman
        //     method: "POST",
        //     data: $(this).serialize(),
        //     dataType: "json",
        //     success: function(res) {
        //         if (res.status === 'success') {
        //             alert(res.message);
        //             $("#detailModal").modal("hide");
        //         } else {
        //             alert(res.message);
        //         }
        //     },
        //     error: function() {
        //         alert("Gagal menambahkan ke keranjang.");
        //     }
        // });
    });
</script>

<?= $this->endsection(); ?>
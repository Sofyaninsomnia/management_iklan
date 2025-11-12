<?php $this->load->view('layouts/header'); ?>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            <?php $this->load->view('layouts/menu'); ?>

            <!-- Layout container -->
            <div class="layout-page">

                <?php $this->load->view('layouts/navbar'); ?>

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->

                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">

                            <div class="col-lg-12 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between mb-2">
                                            <h3 class="card-title">Daftar Iklan</h3>
                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal"><i class="bx bx-plus"></i></button>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <div class="button-group mb-3" id="filter-buttons">
                                                <button class="btn btn-outline-primary filter-btn" data-tol-id="Semua">Semua</button>

                                                <?php foreach ($daftar_tol as $tol) : ?>
                                                    <button class="btn btn-outline-primary filter-btn" data-tol-id="<?php echo $tol->id ?>"><?php echo $tol->jalur_tol ?></button>
                                                <?php endforeach; ?>
                                            </div>
                                            <div class="d-flex">
                                                <form action="<?= base_url('index.php/iklan/search'); ?>" method="POST">
                                                    <div class="nav-item d-flex align-items-center">
                                                        <i class=""></i>
                                                        <input
                                                            type="text"
                                                            name="keyword"
                                                            class="form-control shadow-none"
                                                            placeholder="Search..."
                                                            aria-label="Search..." />
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th rowspan="2" class="text-center align-middle">No.</th>
                                                        <th rowspan="2" class="text-center align-middle" style="min-width: 150px;">Mitra</th>
                                                        <th rowspan="2" class="text-center align-middle">No. SPK/BAK</th>
                                                        <th rowspan="2" class="text-center align-middle">Lokasi/KM</th>
                                                        <th rowspan="2" class="text-center align-middle">Jalur</th>
                                                        <th rowspan="2" class="text-center align-middle">Letak</th>
                                                        <th rowspan="2" class="text-center align-middle" style="min-width: 150px;">Nilai Kontrak</th>

                                                        <th colspan="2" class="text-center">Jangka Waktu</th>

                                                        <th rowspan="2" class="text-center align-middle">View</th>
                                                        <th rowspan="2" class="text-center align-middle">Status</th>
                                                        <th rowspan="2" class="text-center align-middle">Status Amandemen</th>
                                                        <th rowspan="2" class="text-center align-middle">Keterangan</th>
                                                        <th rowspan="2" class="text-center align-middle">Aksi</th>
                                                    </tr>
                                                    <tr>
                                                        <th class="text-center" style="min-width: 200px;">Tanggal Awal</th>
                                                        <th class="text-center" style="min-width: 200px;">Tanggal Akhir</th>
                                                    </tr>
                                                </thead>

                                                <tbody id="iklan-table-body">
                                                    <?php $this->load->view('iklan/table', array('iklan' => $iklan)); ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="exampleModalLabel">Form Input</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="<?= base_url('index.php/iklan/tambah'); ?>" method="POST">
                                                <div class="mb-1">
                                                    <label for="mitra" class="col-form-label">Mitra</label>
                                                    <input type="text" name="mitra" class="form-control" placeholder="Kemitraan...">
                                                </div>
                                                <div class="mb-1">
                                                    <label for="jalurTolSelect" class="col-form-label">Jalur Tol</label>
                                                    <select name="tol_id" id="jalurTolSelect" class="form-select">
                                                        <option value="" disabled selected>-- Pilih Jalur Tol --</option>
                                                        <?php foreach ($daftar_tol as $i) : ?>
                                                            <option value="<?php echo $i->id ?>"><?php echo $i->jalur_tol ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="mb-1">
                                                    <label for="spk" class="col-form-label">Nomor SPK/BAK</label>
                                                    <input type="text" name="spk" class="form-control" placeholder="Nomor SPK/BAK"></input>
                                                </div>
                                                <div class="row g-3">
                                                    <div class="col mb-1">
                                                        <label for="lokasi" class="col-form-label">Lokasi/KM</label>
                                                        <input type="text" name="lokasi" class="form-control" placeholder="Lokasi/KM">
                                                    </div>
                                                    <div class="col mb-1">
                                                        <label for="lokasi" class="col-form-label">Jalur</label>
                                                        <select name="jalur" class="form-select">
                                                            <option value="" disabled selected>-- Jalur mana yang akan dipilih --</option>
                                                            <option value="A">A</option>
                                                            <option value="B">B</option>
                                                            <option value="A/B">A/B</option>
                                                        </select>
                                                    </div>
                                                    <div class="col mb-1">
                                                        <label for="lokasi" class="col-form-label">Letak</label>
                                                        <input type="text" name="letak" class="form-control" placeholder="Letak">
                                                    </div>
                                                </div>
                                                <div class="row g-3">
                                                    <div class="col mb-1">
                                                        <label for="awal" class="col-form-label">Jangka Waktu Awal</label>
                                                        <input type="date" name="awal" class="form-control">
                                                    </div>
                                                    <div class="col mb-1">
                                                        <label for="akhir" class="col-form-label">Jangka Waktu Akhir</label>
                                                        <input type="date" name="akhir" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="mb-1">
                                                    <label for="nilai" class="col-form-label">Nilai Kontrak</label>
                                                    <input type="text" name="nilai_kontrak" class="form-control" placeholder="Nilai Kontrak"></input>
                                                </div>
                                                <div class="mb-1">
                                                    <label for="view" class="col-form-label">View</label>
                                                    <input type="text" name="view" class="form-control" placeholder="View"></input>
                                                </div>
                                                <div class="mb-1">
                                                    <label for="status" class="col-form-label">Status Amandemen</label>
                                                    <input type="text" name="status_amandemen" class="form-control" placeholder="Status Amandemen"></input>
                                                </div>
                                                <div class="mb-1">
                                                    <label for="file" class="col-form-label">File</label><small class="text-danger"> maximal 10mb</small>
                                                    <input type="file" name="file" class="form-control">
                                                </div>
                                                <div class="mb-1">
                                                    <label for="keterangan" class="col-form-label">Keterangan</label>
                                                    <textarea rows="5" name="keterangan" class="form-control" placeholder="Opsional"></textarea>
                                                </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                        </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                            <script>
                                $(document).ready(function() {
                                    $('.filter-btn').on('click', function() {
                                        // 1. Ambil nilai dari data-tol-id
                                        var tolId = $(this).data('tol-id');
                                        var $button = $(this);

                                        // ... (Kode untuk mengganti class tombol) ...

                                        // 2. Panggil AJAX
                                        $.ajax({
                                            // Pastikan URL ke controller sudah benar!
                                            url: '<?php echo base_url('index.php/Iklan/filter_data'); ?>',
                                            method: 'POST',
                                            data: {
                                                // Kunci harus SAMA dengan yang ditangkap Controller ($this->input->post('tol_id'))
                                                tol_id: tolId
                                            },
                                            success: function(response) {
                                                // Ganti isi <tbody> dengan response
                                                $('#iklan-table-body').html(response);
                                            },
                                            error: function(xhr, status, error) {
                                                console.error("AJAX ERROR:", status, error);
                                                alert("Filter Gagal! Cek konsol browser (F12) untuk detail.");
                                            }
                                        });
                                    });
                                });
                            </script>
                            <!-- / Content -->

                            <?php $this->load->view('layouts/footer'); ?>
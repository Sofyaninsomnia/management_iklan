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
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <h3 class="card-title">Jalur Tol</h3>
                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal"><i class="bx bx-plus"></i></button>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-bordeered table-striped">
                                                <thead>
                                                    <th>No</th>
                                                    <th>Jalur</th>
                                                    <th>Aksi</th>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $no = 1;
                                                    if (empty($jalur)) { ?>
                                                        <tr>
                                                            <td colspan="3" class="text-center">Tidak Ada Data</td>
                                                        </tr>
                                                        <?php } else {
                                                        foreach ($jalur as $j): ?>
                                                            <tr>
                                                                <td><?php echo $no++; ?></td>
                                                                <td><?php echo $j->jalur_tol; ?></td>
                                                                <td class="d-flex gap-2">
                                                                    <form action="<?= base_url('index.php/Tol/hapus/' . $j->id); ?>" method="POST" class="delete-form"> 
                                                                        <button class="btn btn-danger"><i class="bx bx-trash"></i></button>
                                                                    </form>
                                                                    <a class="btn btn-info" href="<?= base_url('index.php/Tol/edit/' . $j->id); ?>"><i class="bx bx-edit"></i></a>
                                                                </td>
                                                            </tr>
                                                    <?php endforeach;
                                                    } ?>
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
                                            <form action="<?= base_url('index.php/Tol/tambah'); ?>" method="POST">
                                                <div class="mb-1">
                                                    <label for="jalur_tol" class="col-form-label">Jalur Tol</label>
                                                    <input type="text" name="jalur_tol" class="form-control" placeholder="Jalur Tol">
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
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    const deleteForms = document.querySelectorAll('.delete-form');
                                    deleteForms.forEach(form => {
                                        form.addEventListener('submit', function(event) {
                                            event.preventDefault();

                                            Swal.fire({
                                                title: "Apa kamu yakin?",
                                                text: "Data ini akan dihapus secara permanen!!",
                                                icon: "warning",
                                                showCancelButton: true,
                                                confirmButtonColor: "#3085d6",
                                                cancelButtonColor: "#d33",
                                                confirmButtonText: "Ya, saya yakin!"
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    this.submit();
                                                }
                                            });
                                        });
                                    });
                                });
                            </script>
                            <?php $this->load->view('layouts/footer'); ?>
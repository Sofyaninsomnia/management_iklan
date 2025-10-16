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
                                        <h3 class="card-title">Update Jalan tol</h3>
                                        <form action="<?= base_url('index.php/tol/update'); ?>" method="POST">
                                            <input type="hidden" name="id" value="<?php echo $jalur->id ?>">
                                            <div class="group-input mb-2">
                                                <label for="jalur_tol">Jalan Tol</label>
                                                <input type="text" class="form-control" value="<?php echo $jalur->jalur_tol ?>" name="jalur_tol">
                                            </div>

                                            <div class="d-flex gap-2">
                                                <button class="btn btn-primary">Submit</button>
                                                <a href="<?= base_url('index.php/tol'); ?>" class="btn btn-secondary">Kembali</a>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <?php $this->load->view('layouts/footer'); ?>
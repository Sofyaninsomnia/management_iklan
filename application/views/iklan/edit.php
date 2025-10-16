\<?php $this->load->view('layouts/header'); ?>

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
                                        <h3 class="card-title">Update Iklan <b><?php echo $iklan->mitra ?></b></h3>
                                        <form action="<?= base_url('index.php/iklan/update'); ?>" method="POST">
                                            <input type="hidden" name="id" value="<?php echo $iklan->id ?>">
                                            <div class=" mb-2">
                                                <label for="mitra" class="col form-label">Mitra</label>
                                                <input type="text" class="form-control" value="<?php echo $iklan->mitra ?>" name="mitra">
                                            </div>
                                            <div class="mb-2">
                                                <label for="tol_id" class="col form-label">Jalur Tol</label>
                                                <select name="tol_id" id="tol_id" class="form-select">
                                                    <?php foreach ($daftar_tol as $tol_item): ?>
                                                        <?php
                                                        $selected = ($tol_item->id == $iklan->tol_id) ? 'selected' : '';
                                                        ?>
                                                        <option 
                                                            value="<?= $tol_item->id ?>"
                                                            <?= $selected ?>>
                                                            <?= $tol_item->jalur_tol ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="mb-2">
                                                <label for="nomor" class="col form-label">Nomor SPK/BAK</label>
                                                <input type="text" name="spk" class="form-control" value="<?php echo $iklan->spk ?>">
                                            </div>
                                            <div class="row g-3 mb-2">
                                                <div class="col">
                                                    <label for="lokasi" class="col form-label">Lokasi/KM</label>
                                                    <input type="text" name="lokasi" class="form-control" value="<?php echo $iklan->lokasi ?>">
                                                </div>
                                                <div class="col">
                                                    <label for="jalur" class="col form-label">Jalur</label>
                                                    <select name="jalur" class="form-select">
                                                        <option value="A" <?php if ($iklan->jalur == 'A') { echo 'selected'; } ?>>A</option>
                                                        <option value="B" <?php if ($iklan->jalur == 'B') { echo 'selected'; } ?>>B</option>
                                                        <option value="A/B" <?php if ($iklan->jalur == 'A/B') { echo 'selected'; } ?>>A/B</option>
                                                    </select>
                                                </div>
                                                <div class="col">
                                                    <label for="letak" class="col form-label">Letak</label>
                                                    <input type="text" name="letak" class="form-control" value="<?php echo $iklan->letak ?>">
                                                </div>
                                            </div>
                                            <div class="row g-2 mb-2">
                                                <div class="col">
                                                    <label for="awal" class="form-label">Jangka Waktu Awal</label>
                                                    <input type="date" class="form-control" name="awal" value="<?php echo $iklan->awal ?>">
                                                </div>
                                                <div class="col">
                                                    <label for="akhir" class="form-label">Jangka Waktu Akhir</label>
                                                    <input type="date" class="form-control" name="akhir" value="<?php echo $iklan->akhir ?>">
                                                </div>
                                            </div>
                                            <div class="mb-2">
                                                <label for="nilai_kontrak" class="col form-label">Nilai Kontrak</label>
                                                <input type="number" class="form-control" name="nilai_kontrak" value="<?php echo $iklan->nilai_kontrak ?>">
                                            </div>
                                            <div class="mb-2">
                                                <label for="view" class="col form-label">View</label>
                                                <input type="text" class="form-control" name="view" value="<?php echo $iklan->view ?>">
                                            </div>
                                            <div class="mb-2">
                                                <label for="status_amandemen" class="col form-label">Status Amandemen</label>
                                                <input type="text" class="form-control" name="status_amandemen" value="<?php echo $iklan->status_amandemen ?>">
                                            </div>
                                            <div class="mb-2">
                                                <label for="keterangan" class="col form-label">Keterangan</label>
                                                <textarea name="keterangan" class="form-control" rows="5"><?php echo $iklan->keterangan ?></textarea>
                                            </div>

                                            <div class="d-flex gap-2">
                                                <button class="btn btn-primary">Submit</button>
                                                <a href="<?= base_url('index.php/iklan'); ?>" class="btn btn-secondary">Kembali</a>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <?php $this->load->view('layouts/footer'); ?>
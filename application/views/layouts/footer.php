<!-- Footer -->
<footer class="content-footer footer bg-footer-theme">
  <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
</footer>
<!-- / Footer -->

<div class="content-backdrop fade"></div>
</div>
</div>
<!-- / Layout page -->
</div>

<!-- Overlay -->
<div class="layout-overlay layout-menu-toggle"></div>
</div>
<!-- / Layout wrapper -->


<!-- Core JS -->
<!-- build:js assets/vendor/js/core.js -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.0/dist/sweetalert2.all.min.js"></script>
<script>
  $(document).ready(function() {
    const login = "<?= $this->session->flashdata('login'); ?>";

    if (login) {
      Swal.fire({
        title: 'Login Sukses!',
        text: login,
        icon: 'success',
        confirmButtonText: 'OK'
      });
    }
  });
</script>
<script>
  $(document).ready(function() {
    const successMessage = "<?= $this->session->flashdata('success'); ?>";

    if (successMessage) {
      Swal.fire({
        title: 'Berhasil!',
        text: successMessage,
        icon: 'success',
        confirmButtonText: 'OK'
      });
    }
  });
</script>
<script>
  $(document).ready(function() {
    const errorMessage = "<?= $this->session->flashdata('error'); ?>";

    if (errorMessage) {
      Swal.fire({
        title: 'Error!',
        html: errorMessage,
        icon: 'error',
        confirmButtonText: 'OK'
      });
    }
  });
</script>
<link href="<?= base_url(); ?>assets/vendor/simple-datatables/simple-datatables.js" rel="stylesheet">
<script src="<?= base_url(); ?>assets/vendor/libs/jquery/jquery.js"></script>
<script src="<?= base_url(); ?>assets/vendor/libs/popper/popper.js"></script>
<script src="<?= base_url(); ?>assets/vendor/js/bootstrap.js"></script>
<script src="<?= base_url(); ?>assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

<script src="<?= base_url(); ?>assets/vendor/js/menu.js"></script>
<!-- endbuild -->

<!-- Vendors JS -->
<script src="<?= base_url(); ?>assets/vendor/libs/apex-charts/apexcharts.js"></script>

<!-- Main JS -->
<script src="<?= base_url(); ?>assets/js/main.js"></script>

<!-- Page JS -->
<script src="<?= base_url(); ?>assets/js/dashboards-analytics.js"></script>

<!-- Place this tag in your head or just before your close body tag. -->
<script async defer src="https://buttons.github.io/buttons.js"></script>
</body>

</html>
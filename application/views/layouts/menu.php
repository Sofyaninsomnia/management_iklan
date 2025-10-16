<!-- Menu -->

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="<?= base_url(); ?>" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="<?= base_url('assets/img/JMB.jpg'); ?>" alt="Logo" width="25">
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">Iklan</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>
    <?php $current_url = trim(
        $this->uri->segment(1) . '/' . $this->uri->segment(2) . '/' . $this->uri->segment(3),
        '/'
    ); ?>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item <?= ($current_url == '') ? 'active' : '' ?>">
            <a href="<?= base_url('') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Main menu</span>
        </li>

        <li class="menu-item <?= ($current_url == 'tol') ? 'active' : '' ?>">
            <a href="<?= base_url('index.php/tol') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-slider"></i>
                <div data-i18n="Account Settings">Jalur Tol</div>
            </a>
        </li>
        <li class="menu-item <?= ($current_url == 'iklan') ? 'active' : '' ?> ">
            <a href="<?= base_url('index.php/iklan') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bxs-megaphone"></i>
                <div data-i18n="Authentications">Daftar Iklan</div>
            </a>
        </li>
</aside>
<!-- / Menu -->
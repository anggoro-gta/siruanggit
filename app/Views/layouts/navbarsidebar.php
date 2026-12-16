<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="/home" class="app-brand-link">

            <img src="<?= base_url(); ?>/assets/img/icons/logo.png" class="circle-img" alt="logo">

            <span class="app-brand-text menu-text fw-bolder ms-1">SiRuang</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item lidashboard">
            <a href="/home" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Master Data</span>
        </li>
        <li class="menu-item active-menu-user">
            <a href="<?= base_url('master-user') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <div data-i18n="Analytics">User</div>
            </a>
        </li> 
        <li class="menu-item active-menu-slider">
            <a href="<?= base_url('master-slider') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bxs-image"></i>
                <div data-i18n="Analytics">Slider</div>
            </a>
        </li>   
        <li class="menu-item active-menu-ruang">
            <a href="<?= base_url('master-ruang') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bxs-building-house"></i>
                <div data-i18n="Analytics">Ruang</div>
            </a>
        </li>
        <li class="menu-item active-menu-ketentuan">
            <a href="<?= base_url('master-ketentuan') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-cog"></i>
                <div data-i18n="Analytics">Ketentuan</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Transaksi</span>
        </li>
        <?php $jumlahBelumVerifikasi = (new \App\Models\PeminjamanRuang())->countBelumVerifikasi(); ?>
        <li class="menu-item active-menu-verifikasi-peminjaman-ruang">
            <a href="<?= base_url('verifikasi-peminjaman-ruang') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-pencil"></i>
                <div data-i18n="Analytics">Verif. Pinjam Ruang</div>
                <?php if ($jumlahBelumVerifikasi > 0) : ?>
                    <span class="flex-shrink-0 badge rounded-pill bg-danger ms-1 badge-menu-count" title="<?= $jumlahBelumVerifikasi ?> transaksi belum diverifikasi">
                        <?= $jumlahBelumVerifikasi > 99 ? '99+' : $jumlahBelumVerifikasi ?>
                    </span>
                <?php endif; ?>
            </a>
        </li> 
        
        <?php $jumlahBelumVerifikasiBayar = (new \App\Models\PeminjamanRuang())->countBelumVerifikasiBayar(); ?>
        <li class="menu-item active-menu-verifikasi-pembayaran">
            <a href="<?= base_url('verifikasi-pembayaran') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-money"></i>
                <div data-i18n="Analytics">Verif. Pembayaran</div>
                <?php if ($jumlahBelumVerifikasiBayar > 0) : ?>
                    <span class="flex-shrink-0 badge rounded-pill bg-danger ms-1 badge-menu-count" title="<?= $jumlahBelumVerifikasiBayar ?> transaksi belum diverifikasi pembayaran">
                        <?= $jumlahBelumVerifikasiBayar > 99 ? '99+' : $jumlahBelumVerifikasiBayar ?>
                    </span>
                <?php endif; ?>
            </a>
        </li> 
        <li class="menu-item active-menu-kalender-pinjam-ruang">
            <a href="<?= base_url('kalender-pinjam-ruang') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-calendar"></i>
                <div data-i18n="Analytics">Kalender Pinjam Ruang</div>
            </a>
        </li>
        <li class="menu-item active-menu-peminjaman-ruang-admin">
            <a href="<?= base_url('peminjaman-ruang-admin') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-pencil"></i>
                <div data-i18n="Analytics">Peminjaman Ruang</div>
            </a>
        </li>
        <!-- <li class="menu-item">
            <a href="/" class="menu-link">
                <i class="menu-icon tf-icons bx bx-stop-circle"></i>
                <div data-i18n="Analytics">Pembatalan</div>
            </a>
        </li> -->

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Laporan</span>
        </li>
        <li class="menu-item">
            <a href="/" class="menu-link">
                <i class="menu-icon tf-icons bx bx-chart"></i>
                <div data-i18n="Analytics">Lap. Peminjaman Ruang</div>
            </a>
        </li> 
        <li class="menu-item">
            <a href="/" class="menu-link">
                <i class="menu-icon tf-icons bx bx-line-chart"></i>
                <div data-i18n="Analytics">Lap. Penggunaan Ruang</div>
            </a>
        </li>   
        <li class="menu-item">
            <a href="/" class="menu-link">
                <i class="menu-icon tf-icons bx bx-list-check"></i>
                <div data-i18n="Analytics">Lap. Peminjam Ruang</div>
            </a>
        </li>        

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Setting</span>
        </li>
        <li class="menu-item active-menu-tentang-kami">
            <a href="<?= base_url('setting-tentang-kami') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-info-circle"></i>
                <div data-i18n="Analytics">Tentang Kami</div>
            </a>
        </li> 
        <li class="menu-item active-menu-pertanyaan">
            <a href="<?= base_url('setting-pertanyaan') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-question-mark"></i>
                <div data-i18n="Analytics">Pertanyaan Umum</div>
            </a>
        </li>   
        <li class="menu-item active-menu-kontak-kami">
            <a href="<?= base_url('setting-kontak-kami') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-phone-call"></i>
                <div data-i18n="Analytics">Kontak Kami</div>
            </a>
        </li>        

        <!--
        Forms & Tables
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Forms &amp; Tables</span></li>
        Forms
        <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-detail"></i>
                <div data-i18n="Form Elements">Form Elements</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="forms-basic-inputs.html" class="menu-link">
                        <div data-i18n="Basic Inputs">Basic Inputs</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="forms-input-groups.html" class="menu-link">
                        <div data-i18n="Input groups">Input groups</div>
                    </a>
                </li>
            </ul>
        </li>
        -->

    </ul>
</aside>
<!-- / Menu -->

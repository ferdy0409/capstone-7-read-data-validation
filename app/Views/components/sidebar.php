<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">
    <?php if (session()->get('isLoggedIn')): ?>
<li class="nav-item">
    <a class="nav-link <?php echo (uri_string() == 'profile') ? "" : "collapsed" ?>" href="<?= base_url('profile') ?>">
        <i class="bi bi-person-circle"></i>
        <span>Profile</span>
    </a>
</li>
<?php endif; ?>

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link <?php echo (uri_string() == '') ? "" : "collapsed" ?>" href="/">
                <i class="bi bi-grid"></i>
                <span>Home</span>
            </a>
        </li><!-- End Home Nav -->

        <li class="nav-item">
            <a class="nav-link <?php echo (uri_string() == 'keranjang') ? "" : "collapsed" ?>" href="keranjang">
                <i class="bi bi-cart-check"></i>
                <span>Keranjang</span>
            </a>
        </li><!-- End Keranjang Nav -->
         
        <?php
        if (session()->get('role') == 'admin') {
          ?>
        <li class="nav-item">
            <a class="nav-link <?php echo (uri_string() == 'produk') ? "" : "collapsed" ?>" href="produk">
                <i class="bi bi-receipt"></i>
                <span>Produk</span>
            </a>
        </li><!-- End Produk Nav --> 
        <?php
        }
        ?>

        <!-- ========== TAMBAHKAN MENU PROFILE DI SINI ========== -->
        <?php if (session()->get('isLoggedIn')): ?>
        <li class="nav-item">
            <a class="nav-link <?php echo (uri_string() == 'profile') ? "" : "collapsed" ?>" href="<?= base_url('profile') ?>">
                <i class="bi bi-person-circle"></i>
                <span>Profile</span>
            </a>
        </li><!-- End Profile Nav -->
        <?php endif; ?>

    </ul>

</aside><!-- End Sidebar-->
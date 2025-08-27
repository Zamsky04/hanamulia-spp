<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="/dashboard" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="{{ \Storage::url(settings()->get('app_logo')) }}" width="40">
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">{{ Auth::user()->role }}</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item {{ \Route::is('admin.dashboard') ? 'active' : '' }}">
            <a class="menu-link" href="/dashboard">
                <i class="menu-icon tf-icons bx bxs-dashboard"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>
        <li class="menu-item  {{ \Route::is('setting.*') ? 'active' : '' }}">
            <a class="menu-link" href="{{ route('setting.create') }}">
                <i class="menu-icon tf-icons bx bx-cog"></i>
                <span>Pengaturan Sekolah</span>
            </a>
        </li>
        <li class="menu-item  {{ \Route::is('user.*') ? 'active' : '' }}">
            <a class="menu-link" href="/user">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <span>User</span>
            </a>
        </li>
        <li class="menu-item  {{ \Route::is('banksekolah.*') ? 'active' : '' }}">
            <a class="menu-link" href="{{ route('banksekolah.index') }}">
                <i class="menu-icon tf-icons bx bxs-bank"></i>
                <span>Rekening Sekolah</span>
            </a>
        </li>
        <li class="menu-item  {{ \Route::is('wali.*') ? 'active' : '' }}">
            <a class="menu-link" href="/wali">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <span>Data Wali</span>
            </a>
        </li>
        <li class="menu-item {{ \Route::is('siswa.*') ? 'active' : '' }}">
            <a class="menu-link" href="/siswa">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <span>Data Siswa</span>
            </a>
        </li>
        <li class="menu-item {{ \Route::is('biaya.*') ? 'active' : '' }}">
            <a class="menu-link" href="/biaya">
                <i class="menu-icon tf-icons bx bx-purchase-tag"></i>
                <span>Data Biaya</span>
            </a>
        </li>
        <li class="menu-item {{ \Route::is('tagihan.*') ? 'active' : '' }}">
            <a class="menu-link" href="/tagihan">
                <i class="menu-icon tf-icons bx bx-package"></i>
                <span>Data Tagihan</span>
            </a>
        </li>
        <li class="menu-item {{ \Route::is('pembayaran.*') ? 'active' : '' }}">
            <a class="menu-link" href="{{ route('pembayaran.index') }}">
                <i class="menu-icon tf-icons bx bx-money"></i>
                <div class="d-flex align-items-center" data-i18n="Basic">
                    Data Pembayaran
                    <span
                        class="badge rounded-pill bg-danger ms-2">{{ auth()->user()->unreadNotifications->count() }}</span>
                </div>
            </a>
        </li>
        <li class="menu-item {{ \Route::is('laporanform.*') ? 'active' : '' }}">
            <a class="menu-link" href="{{ route('laporanform.create') }}">
                <i class="menu-icon tf-icons bx bxs-report"></i>
                <div class="d-flex align-items-center" data-i18n="Basic">
                    Data Laporan
                </div>
            </a>
        </li>
        <li class="menu-item {{ \Route::is('blog.*') ? 'active' : '' }}">
            <a class="menu-link" href="/blog">
                <i class="menu-icon tf-icons bx bx-news"></i>
                <span>Blog</span>
            </a>
        </li>
        <li class="menu-item {{ \Route::is('photo.*') ? 'active' : '' }}">
            <a class="menu-link" href="/photo">
                <i class="menu-icon tf-icons bx bx-image"></i>
                <span>Photo</span>
            </a>
        </li>
        <li class="menu-item {{ \Route::is('video.*') ? 'active' : '' }}">
            <a class="menu-link" href="/video">
                <i class="menu-icon tf-icons bx bx-video"></i>
                <span>Video</span>
            </a>
        </li>
    </ul>
</aside>

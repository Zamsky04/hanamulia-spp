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
        <li class="menu-item {{ \Route::is('wali.dashboard') ? 'active' : '' }}">
            <a class="menu-link" href="/dashboard-wali">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>
        <li class="menu-item {{ \Route::is('wali.siswa.*') ? 'active' : '' }}">
            <a class="menu-link" href="{{ route('wali.siswa.index') }}">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <span>Data Siswa</span>
            </a>
        </li>
        <li class="menu-item {{ \Route::is('wali.tagihan.*') || \Route::is('wali.pembayaran.*') ? 'active' : '' }}">
            <a class="menu-link" href="{{ route('wali.tagihan.index') }}">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <span>Data Tagihan</span>
            </a>
        </li>
        <li class="menu-item {{ \Route::is('wali.profil.*') ? 'active' : '' }}">
            <a class="menu-link" href="{{ route('wali.profil.create') }}">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <span>Profil</span>
            </a>
        </li>
        {{-- <li class="menu-item {{ \Route::is('wali.pembayaran.*') ? 'active' : '' }}">
            <a class="menu-link" href="{{ route('wali.pembayaran.index') }}">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <span>Data Pembayaran</span>
            </a>
        </li> --}}
    </ul>
</aside>

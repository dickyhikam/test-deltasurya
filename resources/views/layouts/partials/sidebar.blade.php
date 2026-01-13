<aside class="sidebar">
    <button type="button" class="sidebar-close-btn">
        <iconify-icon icon="radix-icons:cross-2"></iconify-icon>
    </button>
    <div>
        <a href="{{ route('dashboard') }}" class="sidebar-logo">
            <img src="{{ asset('assets/images/logo.png') }}" alt="site logo" class="light-logo">
            <img src="{{ asset('assets/images/logo-light.png') }}" alt="site logo" class="dark-logo">
            <img src="{{ asset('assets/images/logo-icon.png') }}" alt="site logo" class="logo-icon">
        </a>
    </div>
    <div class="sidebar-menu-area">
        <ul class="sidebar-menu" id="sidebar-menu">

            <li class="sidebar-menu-group-title">Menu Utama</li>

            <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="menu-icon"></iconify-icon>
                    <span>Dashboard</span>
                </a>
            </li>

            @if(auth()->check() && auth()->user()->role === 'superadmin')
            <li class="sidebar-menu-group-title">Administrator</li>
            <li class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                <a href="{{ route('users.index') }}">
                    <iconify-icon icon="solar:users-group-rounded-bold" class="menu-icon"></iconify-icon>
                    <span>Manajemen User</span>
                </a>
            </li>
            <li class="{{ request()->routeIs('medicines.*') ? 'active' : '' }}">
                <a href="{{ route('medicines.index') }}">
                    <iconify-icon icon="solar:box-bold" class="menu-icon"></iconify-icon>
                    <span>Master Data Obat</span>
                </a>
            </li>
            @endif

            @if(auth()->check() && auth()->user()->role === 'dokter')
            <li class="sidebar-menu-group-title">Dokter Area</li>
            <li class="{{ request()->routeIs('doctor.create') || request()->routeIs('doctor.edit') ? 'active' : '' }}">
                <a href="{{ request()->routeIs('doctor.edit') ? 'javascript:void(0)' : route('doctor.create') }}">
                    <iconify-icon icon="solar:stethoscope-bold" class="menu-icon"></iconify-icon>
                    <span>
                        {{ request()->routeIs('doctor.edit') ? 'Edit Pemeriksaan' : 'Periksa Pasien' }}
                    </span>
                </a>
            </li>
            <li class="{{ request()->routeIs('doctor.history') || request()->routeIs('doctor.edit') ? 'active' : '' }}">
                <a href="{{ route('doctor.history') }}">
                    <iconify-icon icon="solar:history-bold" class="menu-icon"></iconify-icon>
                    <span>Riwayat Pemeriksaan</span>
                </a>
            </li>
            @endif

            @if(auth()->check() && auth()->user()->role === 'apoteker')
            <li class="sidebar-menu-group-title">Farmasi Area</li>
            <li class="{{ request()->routeIs('pharmacist.index') ? 'active' : '' }}">
                <a href="{{ route('pharmacist.index') }}">
                    <iconify-icon icon="solar:pill-bold" class="menu-icon"></iconify-icon>
                    <span>Antrian Resep</span>
                </a>
            </li>
            <li class="{{ request()->routeIs('medicines.*') ? 'active' : '' }}">
                <a href="{{ route('medicines.index') }}">
                    <iconify-icon icon="solar:box-bold" class="menu-icon"></iconify-icon>
                    <span>Master Data Obat</span>
                </a>
            </li>
            @endif

            <li class="sidebar-menu-group-title">Pengaturan</li>
            <li class="{{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                <a href="{{ route('profile.edit') }}">
                    <iconify-icon icon="solar:settings-outline" class="menu-icon"></iconify-icon>
                    <span>Akun Saya</span>
                </a>
            </li>
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="border-0 bg-transparent w-100 text-start px-0">
                        <a href="javascript:void(0)" class="d-flex align-items-center">
                            <iconify-icon icon="solar:logout-2-outline" class="menu-icon"></iconify-icon>
                            <span>Logout</span>
                        </a>
                    </button>
                </form>
            </li>
        </ul>
    </div>
</aside>
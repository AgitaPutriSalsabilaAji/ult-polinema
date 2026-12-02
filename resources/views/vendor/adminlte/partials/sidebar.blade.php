@php
    $items = app('adminlte')->menu('sidebar');
    $sidebarTheme = config('adminlte.sidebar_theme', 'dark');
    $sidebarClasses = config('adminlte.classes_sidebar', 'bg-body-secondary shadow');
    $admin = auth('admin')->user();
    $sidebarNotificationCounts = $sidebarNotificationCounts ?? [];
    $isPengajuanArea = request()->is('admin/pengajuan*');
    $isPengajuanIndex = request()->is('admin/pengajuan');
    $pengajuanTab = request()->query('tab', 'masuk');

    if (! in_array($pengajuanTab, ['masuk', 'diproses', 'selesai'], true)) {
        $pengajuanTab = 'masuk';
    }

    foreach ($items as &$menuItem) {
        if (($menuItem['text'] ?? null) !== 'Data Pengajuan') {
            continue;
        }

        $menuItem['active'] = $isPengajuanArea;

        foreach ($menuItem['submenu'] as &$submenuItem) {
            $tabByMenuText = [
                'Pengajuan Masuk' => 'masuk',
                'Diproses' => 'diproses',
                'Selesai' => 'selesai',
            ];
            $tab = $tabByMenuText[$submenuItem['text'] ?? ''] ?? null;
            $submenuItem['active'] = $isPengajuanIndex
                && $tab !== null
                && $pengajuanTab === $tab;

            if ($tab === 'masuk' || $tab === 'diproses') {
                $count = (int) ($sidebarNotificationCounts[$tab] ?? 0);

                if ($count > 0) {
                    $submenuItem['label'] = $count > 99 ? '99+' : $count;
                    $submenuItem['label_color'] = 'danger';
                } else {
                    unset($submenuItem['label'], $submenuItem['label_color']);
                }
            } else {
                unset($submenuItem['label'], $submenuItem['label_color']);
            }
        }

        unset($submenuItem);
    }

    unset($menuItem);
@endphp
<style>
    .app-sidebar {
        background: #172b4d !important;
    }
    .app-sidebar .sidebar-menu > .nav-item > .nav-link {
        color: #dbe7f5;
    }
    .app-sidebar .sidebar-menu > .nav-item > .nav-link:hover,
    .app-sidebar .sidebar-menu > .nav-item.menu-open > .nav-link,
    .app-sidebar .sidebar-menu .nav-link.active {
        background: rgba(59, 130, 246, .28);
        color: #fff;
    }
    .app-sidebar .nav-treeview {
        margin: 0;
        padding: 4px 0;
        background: #172b4d;
    }
    .app-sidebar .nav-treeview .nav-link {
        padding-left: 9px;
        color: #dbe7f5;
    }
    .app-sidebar .nav-treeview .nav-link.active,
    .app-sidebar .nav-treeview .nav-link:hover {
        background: #2563eb;
        color: #fff;
    }
    .app-sidebar .nav-treeview > .nav-item > .nav-link {
        display: flex;
        align-items: center;
    }
    .app-sidebar .nav-treeview > .nav-item > .nav-link > .nav-icon {
        flex: 0 0 14px;
        width: 14px;
        margin-right: 7px;
        font-size: .55rem;
    }
    .app-sidebar .nav-treeview > .nav-item > .nav-link > p {
        display: flex;
        flex: 1 1 0%;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        min-width: 0;
    }
    .app-sidebar .nav-badge {
        min-width: 1.35rem;
        padding: .2rem .4rem;
        font-size: .7rem;
        line-height: 1;
        text-align: center;
    }
    .app-sidebar .nav-treeview > .nav-item > .nav-link > p > .nav-badge {
        position: static;
        flex: 0 0 auto;
        margin-left: auto;
        margin-right: 0 !important;
        transform: none;
    }
</style>
<aside class="app-sidebar {{ $sidebarClasses }}" @if ($sidebarTheme === 'dark') data-bs-theme="dark" @endif>
    <div class="sidebar-brand {{ config('adminlte.classes_brand') }}">
        <a href="{{ url('/') }}" class="brand-link">
            @if (config('adminlte.logo_img'))
                <img src="{{ asset(config('adminlte.logo_img')) }}"
                     alt="{{ config('adminlte.logo_img_alt', 'Logo') }}"
                     class="{{ config('adminlte.logo_img_class', 'brand-image opacity-75 shadow') }}">
            @endif
            <span class="brand-text {{ config('adminlte.classes_brand_text', 'fw-light') }}">
                {!! config('adminlte.logo', '<b>Admin</b>LTE') !!}
            </span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav aria-label="{{ __('Main navigation') }}">
            <ul class="nav sidebar-menu flex-column {{ config('adminlte.classes_sidebar_nav') }}"
                data-lte-toggle="treeview"
                data-accordion="false"
                role="menu"
                id="navigation">
                @foreach ($items as $item)
                    @include('adminlte::partials.menu-item', ['item' => $item])
                @endforeach
            </ul>
        </nav>
    </div>

    @if ($admin)
        @php
            $role = $admin->peran === 'admin_ult' ? 'Super Admin (ULT)' : 'Admin Unit';
        @endphp
        <div class="sidebar-account">
            <a href="{{ route('admin.profil') }}" class="sidebar-account__profile">
                @if ($admin->avatar)
                    <img src="{{ asset('storage/' . $admin->avatar) }}"
                         alt=""
                         class="sidebar-account__avatar">
                @else
                    <span class="sidebar-account__avatar" aria-hidden="true">
                        <i class="bi bi-person-fill"></i>
                    </span>
                @endif
                <span class="sidebar-account__details">
                    <span class="sidebar-account__name">{{ $admin->nama_lengkap_gelar }}</span>
                    <span class="sidebar-account__role">{{ $role }}</span>
                </span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="sidebar-account__logout"
                        aria-label="{{ __('Log out') }}"
                        title="{{ __('Log out') }}">
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                </button>
            </form>
        </div>
    @endif
</aside>
